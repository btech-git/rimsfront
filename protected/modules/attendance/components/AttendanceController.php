<?php

/**
 * Base controller for the attendance module.
 */
class AttendanceController extends Controller {

    public $layout = 'column';

    /**
     * Pager labels, set here so they don't depend on each server's protected/config/main.php.
     */
    public function init() {
        parent::init();
        Yii::app()->widgetFactory->widgets['CLinkPager'] = array(
            'maxButtonCount' => 7,
            'firstPageLabel' => '&laquo;',
            'prevPageLabel' => '&lsaquo; Sebelumnya',
            'nextPageLabel' => 'Berikutnya &rsaquo;',
            'lastPageLabel' => '&raquo;',
        );
    }

    /**
     * @return AttendancePhotoStore
     */
    protected function getPhotoStore() {
        return new AttendancePhotoStore($this->module->storagePath);
    }

    protected function requireAdmin() {
        if (!$this->module->isAdmin()) {
            throw new CHttpException(403, 'Anda tidak memiliki akses ke halaman ini.');
        }
    }

    protected function renderJson($data, $statusCode = 200) {
        if ($statusCode !== 200) {
            header('HTTP/1.1 ' . $statusCode . ' ' . ($statusCode === 422 ? 'Unprocessable Entity' : 'Error'));
        }
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        echo CJSON::encode($data);
        Yii::app()->end();
    }

}
