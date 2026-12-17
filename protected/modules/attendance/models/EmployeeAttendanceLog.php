<?php

/**
 * This is the model class for table "rims_employee_attendance_log".
 *
 * @property integer $id
 * @property integer $employee_id null when the photo matched no enrolled employee
 * @property integer $user_id login of the identified employee, if any
 * @property integer $branch_id branch of the clock device
 * @property integer $device_id
 * @property string $log_type in | out
 * @property string $log_date
 * @property string $log_datetime
 * @property string $device_datetime
 * @property string $latitude
 * @property string $longitude
 * @property string $location_accuracy
 * @property string $photo_file
 * @property string $face_distance
 * @property string $verification_status verified | rejected
 * @property string $ip_address
 * @property string $user_agent
 *
 * @property Employee $employee
 * @property Branch $branch
 */
class EmployeeAttendanceLog extends CActiveRecord {

    const TYPE_IN = 'in';
    const TYPE_OUT = 'out';
    const STATUS_VERIFIED = 'verified';
    const STATUS_REJECTED = 'rejected';

    /** @var string search filters */
    public $employee_name;
    public $start_date;
    public $end_date;

    public function tableName() {
        return 'rims_employee_attendance_log';
    }

    public function rules() {
        return array(
            array('log_date, log_datetime, latitude, longitude, photo_file, verification_status', 'required'),
            array('employee_id, user_id, branch_id, device_id', 'numerical', 'integerOnly' => true),
            array('log_type', 'in', 'range' => array(self::TYPE_IN, self::TYPE_OUT), 'allowEmpty' => true),
            array('employee_id, log_type', 'required', 'on' => 'verified'),
            array('verification_status', 'in', 'range' => array(self::STATUS_VERIFIED, self::STATUS_REJECTED)),
            array('latitude', 'numerical', 'min' => -90, 'max' => 90),
            array('longitude', 'numerical', 'min' => -180, 'max' => 180),
            array('location_accuracy, face_distance', 'numerical', 'min' => 0),
            array('device_datetime', 'length', 'max' => 40),
            array('ip_address', 'length', 'max' => 45),
            array('user_agent', 'length', 'max' => 255),
            array('photo_file', 'length', 'max' => 100),
            array('employee_id, branch_id, log_type, verification_status, employee_name, start_date, end_date', 'safe', 'on' => 'search'),
        );
    }

    public function relations() {
        return array(
            'employee' => array(self::BELONGS_TO, 'Employee', 'employee_id'),
            'branch' => array(self::BELONGS_TO, 'Branch', 'branch_id'),
            'device' => array(self::BELONGS_TO, 'AttendanceDevice', 'device_id'),
        );
    }

    public function attributeLabels() {
        return array(
            'employee_id' => 'Karyawan',
            'branch_id' => 'Cabang',
            'log_type' => 'Jenis',
            'log_date' => 'Tanggal',
            'log_datetime' => 'Waktu',
            'latitude' => 'Latitude',
            'longitude' => 'Longitude',
            'location_accuracy' => 'Akurasi (m)',
            'face_distance' => 'Jarak Wajah',
            'verification_status' => 'Verifikasi',
        );
    }

    public static function typeLabels() {
        return array(self::TYPE_IN => 'Masuk', self::TYPE_OUT => 'Pulang');
    }

    public static function statusLabels() {
        return array(self::STATUS_VERIFIED => 'Terverifikasi', self::STATUS_REJECTED => 'Ditolak');
    }

    public function getTypeLabel() {
        $labels = self::typeLabels();
        if (empty($this->log_type)) {
            return '-';
        }

        return isset($labels[$this->log_type]) ? $labels[$this->log_type] : $this->log_type;
    }

    public function getStatusLabel() {
        $labels = self::statusLabels();
        return isset($labels[$this->verification_status]) ? $labels[$this->verification_status] : $this->verification_status;
    }

    public function getEmployeeName() {
        if ($this->employee !== null) {
            return $this->employee->name;
        }

        return empty($this->employee_id) ? 'Tidak dikenal' : '#' . $this->employee_id;
    }

    public function getMapUrl() {
        return 'https://www.google.com/maps?q=' . rawurlencode($this->latitude . ',' . $this->longitude);
    }

    /**
     * @param integer $employeeId
     * @return EmployeeAttendanceLog|null the latest verified log of the employee.
     */
    public static function findLastVerified($employeeId) {
        return self::model()->find(array(
            'condition' => 'employee_id = :employee_id AND verification_status = :status',
            'params' => array(':employee_id' => $employeeId, ':status' => self::STATUS_VERIFIED),
            'order' => 'log_datetime DESC, id DESC',
        ));
    }

    /**
     * The clock action the employee is expected to do next.
     * After a clock in, the next action is a clock out for up to $openShiftHours hours (covers night shifts).
     * @return string
     */
    public static function nextTypeFor($employeeId, $openShiftHours = 20) {
        $last = self::findLastVerified($employeeId);
        if ($last !== null && $last->log_type === self::TYPE_IN && strtotime($last->log_datetime) > time() - $openShiftHours * 3600) {
            return self::TYPE_OUT;
        }

        return self::TYPE_IN;
    }

    public function search() {
        $criteria = new CDbCriteria;
        $criteria->with = array('employee', 'branch', 'device');
        $criteria->together = true;

        $criteria->compare('t.employee_id', $this->employee_id);
        $criteria->compare('t.branch_id', $this->branch_id);
        $criteria->compare('t.log_type', $this->log_type);
        $criteria->compare('t.verification_status', $this->verification_status);
        $criteria->compare('employee.name', $this->employee_name, true);
        if (!empty($this->start_date)) {
            $criteria->addCondition('t.log_date >= :start_date');
            $criteria->params[':start_date'] = $this->start_date;
        }
        if (!empty($this->end_date)) {
            $criteria->addCondition('t.log_date <= :end_date');
            $criteria->params[':end_date'] = $this->end_date;
        }

        return new CActiveDataProvider($this, array(
            'criteria' => $criteria,
            'sort' => array('defaultOrder' => 't.log_datetime DESC, t.id DESC'),
            'pagination' => array('pageSize' => 50),
        ));
    }

    /**
     * Daily recap: first verified clock in and last verified clock out per employee per day.
     * @return array rows with employee_id, employee_name, branch_name, log_date, first_in, last_out, scheduled_in
     */
    public function dailySummary() {
        $params = array(':verified' => self::STATUS_VERIFIED, ':in' => self::TYPE_IN, ':out' => self::TYPE_OUT);
        $conditions = array('t.verification_status = :verified');

        if (!empty($this->start_date)) {
            $conditions[] = 't.log_date >= :start_date';
            $params[':start_date'] = $this->start_date;
        }
        if (!empty($this->end_date)) {
            $conditions[] = 't.log_date <= :end_date';
            $params[':end_date'] = $this->end_date;
        }
        if (!empty($this->branch_id)) {
            $conditions[] = 't.branch_id = :branch_id';
            $params[':branch_id'] = (int) $this->branch_id;
        }
        if (!empty($this->employee_name)) {
            $conditions[] = 'e.name LIKE :employee_name';
            $params[':employee_name'] = '%' . strtr($this->employee_name, array('%' => '\%', '_' => '\_')) . '%';
        }

        $sql = 'SELECT t.employee_id, e.name AS employee_name, b.name AS branch_name, t.log_date,
                    MIN(CASE WHEN t.log_type = :in THEN t.log_datetime END) AS first_in,
                    MAX(CASE WHEN t.log_type = :out THEN t.log_datetime END) AS last_out,
                    e.clock_in_time AS scheduled_in, e.clock_out_time AS scheduled_out
                FROM rims_employee_attendance_log t
                INNER JOIN rims_employee e ON e.id = t.employee_id
                LEFT JOIN rims_branch b ON b.id = t.branch_id
                WHERE ' . implode(' AND ', $conditions) . '
                GROUP BY t.employee_id, e.name, b.name, t.log_date, e.clock_in_time, e.clock_out_time
                ORDER BY t.log_date DESC, e.name ASC';

        return Yii::app()->db->createCommand($sql)->queryAll(true, $params);
    }

    public static function model($className = __CLASS__) {
        return parent::model($className);
    }

}
