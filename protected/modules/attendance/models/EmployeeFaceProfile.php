<?php

/**
 * This is the model class for table "rims_employee_face_profile".
 *
 * @property integer $id
 * @property integer $employee_id
 * @property string $descriptors JSON array of descriptors
 * @property string $photo_file
 * @property string $created_datetime
 * @property integer $created_user_id
 * @property string $updated_datetime
 * @property integer $updated_user_id
 *
 * @property Employee $employee
 */
class EmployeeFaceProfile extends CActiveRecord {

    public function tableName() {
        return 'rims_employee_face_profile';
    }

    public function rules() {
        return array(
            array('employee_id, descriptors, photo_file, created_datetime, created_user_id', 'required'),
            array('employee_id, created_user_id, updated_user_id', 'numerical', 'integerOnly' => true),
            array('photo_file', 'length', 'max' => 100),
            array('employee_id', 'unique'),
        );
    }

    public function relations() {
        return array(
            'employee' => array(self::BELONGS_TO, 'Employee', 'employee_id'),
        );
    }

    public function attributeLabels() {
        return array(
            'employee_id' => 'Karyawan',
            'descriptors' => 'Data Wajah',
            'photo_file' => 'Foto Referensi',
            'created_datetime' => 'Didaftarkan',
            'updated_datetime' => 'Diperbarui',
        );
    }

    /**
     * @return array list of validated descriptors.
     */
    public function getDescriptorList() {
        $list = array();
        $decoded = json_decode($this->descriptors, true);
        if (is_array($decoded)) {
            foreach ($decoded as $item) {
                $descriptor = FaceMatcher::parseDescriptor($item);
                if ($descriptor !== null) {
                    $list[] = $descriptor;
                }
            }
        }

        return $list;
    }

    public function getSampleCount() {
        return count($this->getDescriptorList());
    }

    public static function model($className = __CLASS__) {
        return parent::model($className);
    }

}
