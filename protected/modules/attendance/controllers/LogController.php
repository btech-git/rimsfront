<?php

/**
 * HR report: every clock in/out with photo, face match, GPS and time, plus a daily recap.
 */
class LogController extends AttendanceController {

    protected function beforeAction($action) {
        $this->requireAdmin();
        return parent::beforeAction($action);
    }

    public function actionIndex() {
        $model = $this->buildFilter();

        $this->pageTitle = 'Log Absensi';
        $this->render('index', array(
            'model' => $model,
            'dataProvider' => $model->search(),
            'branches' => $this->branchOptions(),
        ));
    }

    public function actionSummary() {
        $model = $this->buildFilter();

        $this->pageTitle = 'Rekap Absensi Harian';
        $this->render('summary', array(
            'model' => $model,
            'rows' => $model->dailySummary(),
            'branches' => $this->branchOptions(),
        ));
    }

    public function actionView($id) {
        $log = EmployeeAttendanceLog::model()->with('employee', 'branch', 'device')->findByPk((int) $id);
        if ($log === null) {
            throw new CHttpException(404, 'Data tidak ditemukan.');
        }

        $this->pageTitle = 'Detail Absensi';
        $this->render('view', array(
            'log' => $log,
            'threshold' => $this->module->matchThreshold,
        ));
    }

    /**
     * Streams a clock in/out photo.
     */
    public function actionPhoto($id) {
        $log = EmployeeAttendanceLog::model()->findByPk((int) $id);
        if ($log === null) {
            throw new CHttpException(404, 'Data tidak ditemukan.');
        }

        $this->getPhotoStore()->stream($log->photo_file);
    }

    /**
     * @return EmployeeAttendanceLog
     */
    private function buildFilter() {
        $model = new EmployeeAttendanceLog('search');
        $model->unsetAttributes();
        $model->start_date = date('Y-m-d');
        $model->end_date = date('Y-m-d');

        if (isset($_GET['EmployeeAttendanceLog'])) {
            $model->attributes = $_GET['EmployeeAttendanceLog'];
        }
        foreach (array('start_date', 'end_date') as $attribute) {
            if (!empty($model->$attribute) && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $model->$attribute)) {
                $model->$attribute = date('Y-m-d');
            }
        }

        return $model;
    }

    private function branchOptions() {
        return CHtml::listData(Branch::model()->findAll(array('order' => 'name')), 'id', 'name');
    }

}
