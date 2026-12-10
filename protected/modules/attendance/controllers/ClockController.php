<?php

/**
 * Employee facing page: take a selfie, verify the face, record GPS + time for clock in / clock out.
 */
class ClockController extends AttendanceController {

    public $layout = 'mobile';

    public function filters() {
        return array(
            'postOnly + submit',
        );
    }

    public function actionIndex() {
        $employee = $this->module->getCurrentEmployee();
        $profile = null;
        $nextType = EmployeeAttendanceLog::TYPE_IN;
        $recentLogs = array();

        if ($employee !== null) {
            $profile = EmployeeFaceProfile::model()->findByAttributes(array('employee_id' => $employee->id));
            $nextType = EmployeeAttendanceLog::nextTypeFor($employee->id);
            $recentLogs = EmployeeAttendanceLog::model()->findAll(array(
                'condition' => 'employee_id = :employee_id AND log_date >= :since',
                'params' => array(':employee_id' => $employee->id, ':since' => date('Y-m-d', strtotime('-6 days'))),
                'order' => 'log_datetime DESC, id DESC',
                'limit' => 20,
            ));
        }

        $this->pageTitle = 'Absensi';
        $this->render('index', array(
            'employee' => $employee,
            'profile' => $profile,
            'nextType' => $nextType,
            'recentLogs' => $recentLogs,
        ));
    }

    /**
     * Receives: log_type, latitude, longitude, accuracy, device_datetime, descriptor (JSON), photo (file).
     */
    public function actionSubmit() {
        $module = $this->module;
        $employee = $module->getCurrentEmployee();
        if ($employee === null) {
            $this->renderJson(array('ok' => false, 'message' => 'Akun Anda belum terhubung dengan data karyawan. Hubungi HRD.'), 422);
        }

        $profile = EmployeeFaceProfile::model()->findByAttributes(array('employee_id' => $employee->id));
        $references = $profile === null ? array() : $profile->getDescriptorList();
        if (empty($references)) {
            $this->renderJson(array('ok' => false, 'message' => 'Wajah Anda belum didaftarkan. Minta HRD untuk mendaftarkan foto wajah Anda.'), 422);
        }

        $logType = Yii::app()->request->getPost('log_type');
        if (!in_array($logType, array(EmployeeAttendanceLog::TYPE_IN, EmployeeAttendanceLog::TYPE_OUT), true)) {
            $this->renderJson(array('ok' => false, 'message' => 'Jenis absensi tidak valid.'), 422);
        }

        $expectedType = EmployeeAttendanceLog::nextTypeFor($employee->id);
        if ($logType !== $expectedType) {
            $message = $logType === EmployeeAttendanceLog::TYPE_IN
                ? 'Anda sudah absen masuk. Silakan absen pulang terlebih dahulu.'
                : 'Anda belum absen masuk.';
            $this->renderJson(array('ok' => false, 'message' => $message, 'next_type' => $expectedType), 422);
        }

        $latitude = Yii::app()->request->getPost('latitude');
        $longitude = Yii::app()->request->getPost('longitude');
        $accuracy = Yii::app()->request->getPost('accuracy');
        if (!is_numeric($latitude) || !is_numeric($longitude) || abs($latitude) > 90 || abs($longitude) > 180) {
            $this->renderJson(array('ok' => false, 'message' => 'Lokasi GPS tidak tersedia. Aktifkan GPS dan izinkan akses lokasi.'), 422);
        }
        if ($module->maxLocationAccuracy > 0 && is_numeric($accuracy) && (float) $accuracy > $module->maxLocationAccuracy) {
            $this->renderJson(array('ok' => false, 'message' => sprintf('Akurasi GPS terlalu rendah (%d m). Coba lagi di area terbuka.', round($accuracy))), 422);
        }

        $descriptor = FaceMatcher::parseDescriptor(Yii::app()->request->getPost('descriptor'));
        if ($descriptor === null) {
            $this->renderJson(array('ok' => false, 'message' => 'Wajah tidak terdeteksi. Pastikan wajah terlihat jelas di kamera.'), 422);
        }

        $store = $this->getPhotoStore();
        $photoFile = $store->saveUploadedPhoto(CUploadedFile::getInstanceByName('photo'), 'log/' . date('Y-m'), $module->maxPhotoSize);
        if ($photoFile === null) {
            $this->renderJson(array('ok' => false, 'message' => 'Foto tidak valid. Silakan ambil foto ulang.'), 422);
        }

        $distance = FaceMatcher::bestDistance($descriptor, $references);
        $verified = $distance !== null && $distance <= $module->matchThreshold;

        $now = time();
        $log = new EmployeeAttendanceLog;
        $log->employee_id = $employee->id;
        $log->user_id = Yii::app()->user->id;
        $log->branch_id = $employee->branch_id;
        $log->log_type = $logType;
        $log->log_date = date('Y-m-d', $now);
        $log->log_datetime = date('Y-m-d H:i:s', $now);
        $log->device_datetime = substr((string) Yii::app()->request->getPost('device_datetime'), 0, 40);
        $log->latitude = round((float) $latitude, 7);
        $log->longitude = round((float) $longitude, 7);
        $log->location_accuracy = is_numeric($accuracy) ? round((float) $accuracy, 2) : null;
        $log->photo_file = $photoFile;
        $log->face_distance = round($distance, 4);
        $log->verification_status = $verified ? EmployeeAttendanceLog::STATUS_VERIFIED : EmployeeAttendanceLog::STATUS_REJECTED;
        $log->ip_address = Yii::app()->request->userHostAddress;
        $log->user_agent = substr((string) Yii::app()->request->userAgent, 0, 255);

        if (!$log->save()) {
            $store->delete($photoFile);
            Yii::log('Attendance log not saved: ' . CJSON::encode($log->getErrors()), CLogger::LEVEL_ERROR, 'attendance');
            $this->renderJson(array('ok' => false, 'message' => 'Gagal menyimpan absensi. Silakan coba lagi.'), 500);
        }

        if (!$verified) {
            $this->renderJson(array(
                'ok' => false,
                'message' => 'Wajah tidak cocok dengan data karyawan. Absensi ditolak, silakan coba lagi dengan pencahayaan yang baik.',
                'distance' => $log->face_distance,
            ), 422);
        }

        $this->renderJson(array(
            'ok' => true,
            'message' => sprintf('Absen %s berhasil pada %s.', strtolower($log->getTypeLabel()), date('H:i', $now)),
            'next_type' => EmployeeAttendanceLog::nextTypeFor($employee->id),
            'log' => array(
                'type' => $log->getTypeLabel(),
                'time' => date('d/m/Y H:i:s', $now),
                'distance' => $log->face_distance,
            ),
        ));
    }

    /**
     * Streams a clock in/out photo to its owner or to HR.
     */
    public function actionPhoto($id) {
        $log = EmployeeAttendanceLog::model()->findByPk((int) $id);
        if ($log === null) {
            throw new CHttpException(404, 'Data tidak ditemukan.');
        }
        if ((int) $log->user_id !== (int) Yii::app()->user->id && !$this->module->isAdmin()) {
            throw new CHttpException(403, 'Anda tidak memiliki akses ke foto ini.');
        }

        $this->getPhotoStore()->stream($log->photo_file);
    }

}
