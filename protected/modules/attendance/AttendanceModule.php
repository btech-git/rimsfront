<?php

/**
 * Employee attendance: photo + face verification + GPS clock in/out.
 *
 * Configure in protected/config/main.php, for example:
 *   'attendance' => array(
 *       'matchThreshold' => 0.5,
 *       'maxLocationAccuracy' => 0,
 *   ),
 */
class AttendanceModule extends CWebModule {

    /** @var float maximum Euclidean descriptor distance that counts as the same person (face-api default is 0.6; lower is stricter). */
    public $matchThreshold = 0.5;

    /**
     * @var integer reject a clock in/out whose GPS accuracy is worse than this many meters. 0 (default) never rejects:
     * laptops and phones indoors often report Wi-Fi/IP location with an accuracy of 1-5 km.
     */
    public $maxLocationAccuracy = 0;

    /** @var integer accuracy (meters) above which a location is flagged as approximate to the employee and in HR reports. */
    public $warnLocationAccuracy = 300;

    /**
     * @var float when identifying who is in the photo, the best match must be at least this much closer
     * than the closest other employee, otherwise the attempt is rejected as ambiguous.
     */
    public $identifyMargin = 0.06;

    /** @var integer ignore a repeat clock in/out by the same employee within this many minutes. */
    public $repeatWindowMinutes = 2;

    /**
     * @var string optional secret that locks the public clock page to approved devices.
     * When set, open attendance/clock/index&key=<secret> once on each device (it is remembered in a cookie).
     */
    public $kioskKey = '';

    /** @var integer maximum accepted photo size in bytes. */
    public $maxPhotoSize = 2097152;

    /** @var integer maximum number of face samples stored per employee. */
    public $maxEnrollmentSamples = 5;

    /** @var array RBAC items that may enroll faces and read reports (superusers always can). */
    public $adminRoles = array('director', 'attendanceAdmin');

    /** @var string folder for photos. Defaults to protected/runtime/attendance (not web-served). */
    public $storagePath;

    /** @var string URL of the face-api models folder. Defaults to the bundled js/vendor/face-api/model. */
    public $modelUrl;

    public function init() {
        $this->setImport(array(
            'attendance.models.*',
            'attendance.components.*',
        ));

        if (empty($this->storagePath)) {
            $this->storagePath = Yii::app()->runtimePath . DIRECTORY_SEPARATOR . 'attendance';
        }
    }

    public function beforeControllerAction($controller, $action) {
        if (parent::beforeControllerAction($controller, $action)) {
            // The clock in/out page is public: the employee is identified from the photo.
            if (Yii::app()->user->isGuest && $controller->id !== 'clock') {
                Yii::app()->user->loginRequired();
                return false;
            }
            return true;
        }

        return false;
    }

    /**
     * @return boolean whether the logged in user may manage attendance (enroll faces, view reports).
     */
    public function isAdmin() {
        $webUser = Yii::app()->user;
        if ($webUser->isGuest) {
            return false;
        }

        $user = Users::model()->findByPk($webUser->id);
        if ($user !== null && (int) $user->superuser === 1) {
            return true;
        }

        foreach ($this->adminRoles as $role) {
            if ($webUser->checkAccess($role)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @return integer|null id of the login linked to the employee, if any.
     */
    public function findUserIdForEmployee($employee) {
        $user = Users::model()->findByAttributes(array('employee_id' => $employee->id));
        if ($user !== null) {
            return (int) $user->id;
        }

        return empty($employee->user_id) ? null : (int) $employee->user_id;
    }

    public function getModelBaseUrl() {
        if (!empty($this->modelUrl)) {
            return rtrim($this->modelUrl, '/');
        }

        return Yii::app()->request->baseUrl . '/js/vendor/face-api/model';
    }

}
