<?php

/**
 * HR page: register an employee's reference face (one or more samples) used to verify clock in/out selfies.
 */
class EnrollController extends AttendanceController {

    public function filters() {
        return array(
            'postOnly + delete',
        );
    }

    protected function beforeAction($action) {
        $this->requireAdmin();
        return parent::beforeAction($action);
    }

    public function actionIndex() {
        $name = trim((string) Yii::app()->request->getQuery('name', ''));
        $branchId = Yii::app()->request->getQuery('branch_id', '');
        $enrolled = Yii::app()->request->getQuery('enrolled', '');

        $criteria = new CDbCriteria;
        $criteria->alias = 't';
        $criteria->join = 'LEFT JOIN rims_employee_face_profile p ON p.employee_id = t.id';
        $criteria->addCondition('t.is_deleted = 0 OR t.is_deleted IS NULL');
        $criteria->compare('t.name', $name, true);
        if ($branchId !== '') {
            $criteria->compare('t.branch_id', (int) $branchId);
        }
        if ($enrolled === '1') {
            $criteria->addCondition('p.id IS NOT NULL');
        } elseif ($enrolled === '0') {
            $criteria->addCondition('p.id IS NULL');
        }

        $dataProvider = new CActiveDataProvider('Employee', array(
            'criteria' => $criteria,
            'sort' => array('defaultOrder' => 't.name ASC'),
            'pagination' => array('pageSize' => 50),
        ));

        $employeeIds = array();
        foreach ($dataProvider->getData() as $employee) {
            $employeeIds[] = (int) $employee->id;
        }
        $profiles = array();
        if (!empty($employeeIds)) {
            foreach (EmployeeFaceProfile::model()->findAllByAttributes(array('employee_id' => $employeeIds)) as $profile) {
                $profiles[$profile->employee_id] = $profile;
            }
        }

        $this->pageTitle = 'Daftar Wajah Karyawan';
        $this->render('index', array(
            'dataProvider' => $dataProvider,
            'profiles' => $profiles,
            'name' => $name,
            'branchId' => $branchId,
            'enrolled' => $enrolled,
            'branches' => CHtml::listData(Branch::model()->findAll(array('order' => 'name')), 'id', 'name'),
        ));
    }

    /**
     * Shows the capture page (GET) or saves the samples (POST, JSON response).
     * POST fields: descriptors (JSON array of 128-float arrays), photo (file: the clearest sample).
     */
    public function actionCreate($employeeId) {
        $employee = $this->loadEmployee($employeeId);
        $profile = EmployeeFaceProfile::model()->findByAttributes(array('employee_id' => $employee->id));

        if (Yii::app()->request->isPostRequest) {
            $this->saveProfile($employee, $profile);
        }

        $this->pageTitle = 'Daftar Wajah: ' . $employee->name;
        $this->render('create', array(
            'employee' => $employee,
            'profile' => $profile,
        ));
    }

    public function actionDelete($employeeId) {
        $employee = $this->loadEmployee($employeeId);
        $profile = EmployeeFaceProfile::model()->findByAttributes(array('employee_id' => $employee->id));
        if ($profile !== null) {
            $photoFile = $profile->photo_file;
            if ($profile->delete()) {
                $this->getPhotoStore()->delete($photoFile);
            }
        }

        Yii::app()->user->setFlash('success', 'Data wajah ' . $employee->name . ' telah dihapus.');
        $this->redirect(array('index'));
    }

    public function actionPhoto($employeeId) {
        $profile = EmployeeFaceProfile::model()->findByAttributes(array('employee_id' => (int) $employeeId));
        if ($profile === null) {
            throw new CHttpException(404, 'Data wajah tidak ditemukan.');
        }

        $this->getPhotoStore()->stream($profile->photo_file);
    }

    private function saveProfile($employee, $profile) {
        $raw = json_decode((string) Yii::app()->request->getPost('descriptors'), true);
        $descriptors = array();
        if (is_array($raw)) {
            foreach ($raw as $item) {
                $descriptor = FaceMatcher::parseDescriptor($item);
                if ($descriptor !== null) {
                    $descriptors[] = $descriptor;
                }
            }
        }

        if (empty($descriptors)) {
            $this->renderJson(array('ok' => false, 'message' => 'Belum ada sampel wajah yang valid.'), 422);
        }
        if (count($descriptors) > $this->module->maxEnrollmentSamples) {
            $descriptors = array_slice($descriptors, 0, $this->module->maxEnrollmentSamples);
        }

        // All samples must belong to the same person.
        $count = count($descriptors);
        for ($i = 0; $i < $count; $i++) {
            for ($j = $i + 1; $j < $count; $j++) {
                if (FaceMatcher::distance($descriptors[$i], $descriptors[$j]) > $this->module->matchThreshold) {
                    $this->renderJson(array('ok' => false, 'message' => 'Sampel wajah tidak konsisten (terlihat seperti orang berbeda). Hapus sampel dan ulangi.'), 422);
                }
            }
        }

        // Clock in/out identifies people by face, so one face must not be enrolled under two employees.
        $others = EmployeeFaceProfile::model()->findAll('t.employee_id <> :employee_id', array(':employee_id' => $employee->id));
        foreach ($descriptors as $descriptor) {
            $match = FaceMatcher::identify($descriptor, $others, $this->module->matchThreshold, 0);
            if ($match['employee_id'] !== null) {
                $other = EmployeeFaceProfile::model()->with('employee')->findByAttributes(array('employee_id' => $match['employee_id']));
                $otherName = $other !== null && $other->employee !== null ? $other->employee->name : '#' . $match['employee_id'];
                $this->renderJson(array('ok' => false, 'message' => 'Wajah ini sangat mirip dengan wajah yang sudah terdaftar atas nama ' . $otherName . '. Periksa kembali karyawan yang dipilih.'), 422);
            }
        }

        $store = $this->getPhotoStore();
        $photoFile = $store->saveUploadedPhoto(CUploadedFile::getInstanceByName('photo'), 'enroll', $this->module->maxPhotoSize * 3);
        if ($photoFile === null) {
            $this->renderJson(array('ok' => false, 'message' => 'Foto referensi tidak valid.'), 422);
        }

        $oldPhoto = null;
        if ($profile === null) {
            $profile = new EmployeeFaceProfile;
            $profile->employee_id = $employee->id;
            $profile->created_datetime = date('Y-m-d H:i:s');
            $profile->created_user_id = Yii::app()->user->id;
        } else {
            $oldPhoto = $profile->photo_file;
            $profile->updated_datetime = date('Y-m-d H:i:s');
            $profile->updated_user_id = Yii::app()->user->id;
        }
        $profile->descriptors = CJSON::encode($descriptors);
        $profile->photo_file = $photoFile;

        if (!$profile->save()) {
            $store->delete($photoFile);
            $this->renderJson(array('ok' => false, 'message' => 'Gagal menyimpan data wajah.', 'errors' => $profile->getErrors()), 500);
        }
        if ($oldPhoto !== null && $oldPhoto !== $photoFile) {
            $store->delete($oldPhoto);
        }

        Yii::app()->user->setFlash('success', 'Wajah ' . $employee->name . ' berhasil didaftarkan (' . count($descriptors) . ' sampel).');
        $this->renderJson(array('ok' => true, 'redirect' => $this->createUrl('index')));
    }

    private function loadEmployee($employeeId) {
        $employee = Employee::model()->findByPk((int) $employeeId);
        if ($employee === null) {
            throw new CHttpException(404, 'Karyawan tidak ditemukan.');
        }

        return $employee;
    }

}
