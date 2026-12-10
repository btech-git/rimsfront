<?php

/**
 * Employee attendance: photo + face verification + GPS clock in/out.
 *
 * Configure in protected/config/main.php, for example:
 *   'attendance' => array(
 *       'matchThreshold' => 0.5,
 *       'maxLocationAccuracy' => 300,
 *   ),
 */
class AttendanceModule extends CWebModule {

    /** @var float maximum Euclidean descriptor distance that counts as the same person (face-api default is 0.6; lower is stricter). */
    public $matchThreshold = 0.5;

    /** @var integer reject a clock in/out whose GPS accuracy is worse than this many meters. 0 disables the check. */
    public $maxLocationAccuracy = 300;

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
            if (Yii::app()->user->isGuest) {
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
     * @return Employee|null the employee linked to the logged in user.
     */
    public function getCurrentEmployee() {
        $userId = Yii::app()->user->id;
        $user = Users::model()->findByPk($userId);

        if ($user !== null && !empty($user->employee_id)) {
            $employee = Employee::model()->findByPk($user->employee_id);
            if ($employee !== null) {
                return $employee;
            }
        }

        return Employee::model()->findByAttributes(array('user_id' => $userId));
    }

    public function getModelBaseUrl() {
        if (!empty($this->modelUrl)) {
            return rtrim($this->modelUrl, '/');
        }

        return Yii::app()->request->baseUrl . '/js/vendor/face-api/model';
    }

}
