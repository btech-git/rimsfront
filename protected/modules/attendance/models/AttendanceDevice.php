<?php

/**
 * This is the model class for table "rims_attendance_device": a phone or tablet registered by HR as a clock device for one branch.
 *
 * @property integer $id
 * @property string $name
 * @property integer $branch_id
 * @property string $token_hash
 * @property integer $is_active
 * @property string $created_datetime
 * @property integer $created_user_id
 * @property string $last_used_datetime
 *
 * @property Branch $branch
 */
class AttendanceDevice extends CActiveRecord {

    const COOKIE_NAME = 'rims_attendance_device';

    public function tableName() {
        return 'rims_attendance_device';
    }

    public function rules() {
        return array(
            array('name, branch_id', 'required'),
            array('name', 'length', 'max' => 60),
            array('branch_id', 'numerical', 'integerOnly' => true),
            array('branch_id', 'exist', 'className' => 'Branch', 'attributeName' => 'id'),
        );
    }

    public function relations() {
        return array(
            'branch' => array(self::BELONGS_TO, 'Branch', 'branch_id'),
        );
    }

    public function attributeLabels() {
        return array(
            'name' => 'Nama Perangkat',
            'branch_id' => 'Cabang',
            'is_active' => 'Aktif',
            'created_datetime' => 'Didaftarkan',
            'last_used_datetime' => 'Terakhir Dipakai',
        );
    }

    /**
     * Creates the device record and stores its secret token in this browser's cookie.
     * @return boolean
     */
    public function register($userId) {
        $token = self::randomToken();
        $this->token_hash = hash('sha256', $token);
        $this->is_active = 1;
        $this->created_datetime = date('Y-m-d H:i:s');
        $this->created_user_id = $userId;

        if (!$this->save()) {
            return false;
        }

        $request = Yii::app()->request;
        $cookie = new CHttpCookie(self::COOKIE_NAME, $token);
        $cookie->expire = time() + 3600 * 24 * 365 * 5;
        $cookie->httpOnly = true;
        $cookie->secure = $request->isSecureConnection;
        $request->cookies[self::COOKIE_NAME] = $cookie;

        return true;
    }

    /**
     * @return AttendanceDevice|null the active device registered in this browser.
     */
    public static function findCurrent() {
        $cookies = Yii::app()->request->cookies;
        if (!isset($cookies[self::COOKIE_NAME])) {
            return null;
        }

        $token = (string) $cookies[self::COOKIE_NAME]->value;
        if (strlen($token) < 32) {
            return null;
        }

        return self::model()->with('branch')->findByAttributes(array('token_hash' => hash('sha256', $token), 'is_active' => 1));
    }

    public static function forgetCurrent() {
        unset(Yii::app()->request->cookies[self::COOKIE_NAME]);
    }

    public function touch() {
        $this->last_used_datetime = date('Y-m-d H:i:s');
        $this->saveAttributes(array('last_used_datetime'));
    }

    public function getBranchName() {
        return $this->branch !== null ? $this->branch->name : '#' . $this->branch_id;
    }

    private static function randomToken() {
        if (function_exists('openssl_random_pseudo_bytes')) {
            return bin2hex(openssl_random_pseudo_bytes(32));
        }

        return hash('sha256', uniqid(mt_rand(), true) . microtime());
    }

    public static function model($className = __CLASS__) {
        return parent::model($className);
    }

}
