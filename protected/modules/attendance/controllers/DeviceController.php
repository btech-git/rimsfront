<?php

/**
 * HR page: register phones/tablets as clock devices for a branch, and revoke them.
 * To register, HR logs in on the device itself, opens "Daftarkan perangkat ini", picks the branch, then can log out.
 */
class DeviceController extends AttendanceController {

    public function filters() {
        return array(
            'postOnly + revoke',
        );
    }

    protected function beforeAction($action) {
        $this->requireAdmin();
        return parent::beforeAction($action);
    }

    public function actionIndex() {
        $this->pageTitle = 'Perangkat Absensi';
        $this->render('index', array(
            'devices' => AttendanceDevice::model()->with('branch')->findAll(array('order' => 't.is_active DESC, branch.name ASC, t.name ASC')),
            'current' => AttendanceDevice::findCurrent(),
        ));
    }

    /**
     * Registers the browser this page is opened in as a clock device for the chosen branch.
     */
    public function actionRegister() {
        $device = new AttendanceDevice;
        $current = AttendanceDevice::findCurrent();

        if (isset($_POST['AttendanceDevice'])) {
            $device->attributes = $_POST['AttendanceDevice'];
            if ($device->validate()) {
                if ($current !== null) {
                    $current->is_active = 0;
                    $current->saveAttributes(array('is_active'));
                }
                if ($device->register(Yii::app()->user->id)) {
                    Yii::app()->user->setFlash('success', 'Perangkat "' . $device->name . '" terdaftar untuk cabang ' . $device->getBranchName() . '. Anda bisa logout; halaman absen tetap aktif di perangkat ini.');
                    $this->redirect(array('index'));
                }
            }
        }

        $this->pageTitle = 'Daftarkan Perangkat';
        $this->render('register', array(
            'device' => $device,
            'current' => $current,
            'branches' => CHtml::listData(Branch::model()->findAll(array('order' => 'name')), 'id', 'name'),
        ));
    }

    public function actionRevoke($id) {
        $device = AttendanceDevice::model()->findByPk((int) $id);
        if ($device === null) {
            throw new CHttpException(404, 'Perangkat tidak ditemukan.');
        }

        $device->is_active = 0;
        $device->saveAttributes(array('is_active'));
        Yii::app()->user->setFlash('success', 'Perangkat "' . $device->name . '" dinonaktifkan.');
        $this->redirect(array('index'));
    }

}
