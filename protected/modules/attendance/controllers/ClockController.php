<?php

/**
 * Public clock in / clock out page (no login).
 * The employee takes a selfie; the server identifies who it is by comparing the face with every enrolled
 * face in the employee master data, then stores the attendance with GPS + time under that employee.
 */
class ClockController extends AttendanceController {

    const KIOSK_COOKIE = 'rims_attendance_kiosk';

    public $layout = 'mobile';

    public function filters() {
        return array(
            'postOnly + submit',
        );
    }

    public function actionIndex() {
        $kioskAllowed = $this->checkKioskKey(true);

        $this->pageTitle = 'Absensi';
        $this->render('index', array(
            'kioskAllowed' => $kioskAllowed,
        ));
    }

    /**
     * Receives: latitude, longitude, accuracy, device_datetime, descriptor (JSON), photo (file).
     * Clock in or clock out is decided from the identified employee's last verified clock event.
     */
    public function actionSubmit() {
        if (!$this->checkKioskKey(false)) {
            $this->renderJson(array('ok' => false, 'message' => 'Perangkat ini belum diizinkan untuk absensi. Hubungi HRD.'), 403);
        }

        $module = $this->module;
        $request = Yii::app()->request;

        $latitude = $request->getPost('latitude');
        $longitude = $request->getPost('longitude');
        $accuracy = $request->getPost('accuracy');
        if (!is_numeric($latitude) || !is_numeric($longitude) || abs($latitude) > 90 || abs($longitude) > 180) {
            $this->renderJson(array('ok' => false, 'message' => 'Lokasi GPS tidak tersedia. Aktifkan GPS dan izinkan akses lokasi.'), 422);
        }
        if ($module->maxLocationAccuracy > 0 && is_numeric($accuracy) && (float) $accuracy > $module->maxLocationAccuracy) {
            $this->renderJson(array('ok' => false, 'message' => sprintf('Akurasi GPS terlalu rendah (%d m). Coba lagi di area terbuka.', round($accuracy))), 422);
        }

        $descriptor = FaceMatcher::parseDescriptor($request->getPost('descriptor'));
        if ($descriptor === null) {
            $this->renderJson(array('ok' => false, 'message' => 'Wajah tidak terdeteksi. Pastikan wajah terlihat jelas di kamera.'), 422);
        }

        // Identify the employee from the photo.
        $match = FaceMatcher::identify($descriptor, EmployeeFaceProfile::model()->findAll(), $module->matchThreshold, $module->identifyMargin);
        if ($match['reason'] === 'no_profiles') {
            $this->renderJson(array('ok' => false, 'message' => 'Belum ada wajah karyawan yang terdaftar. Hubungi HRD.'), 422);
        }

        $employee = null;
        $logType = null;
        if ($match['employee_id'] !== null) {
            $employee = Employee::model()->findByPk($match['employee_id']);
            if ($employee === null || (int) $employee->is_deleted === 1) {
                $employee = null;
                $match['reason'] = 'no_match';
            }
        }

        if ($employee !== null) {
            $last = EmployeeAttendanceLog::findLastVerified($employee->id);
            if ($last !== null && $module->repeatWindowMinutes > 0 && strtotime($last->log_datetime) > time() - $module->repeatWindowMinutes * 60) {
                $this->renderJson(array(
                    'ok' => true,
                    'repeat' => true,
                    'message' => sprintf('%s, Anda sudah absen %s pada %s.', $employee->name, strtolower($last->getTypeLabel()), date('H:i', strtotime($last->log_datetime))),
                    'employee' => $employee->name,
                    'type' => $last->getTypeLabel(),
                    'type_code' => $last->log_type,
                    'time' => date('H:i', strtotime($last->log_datetime)),
                ));
            }
            $logType = EmployeeAttendanceLog::nextTypeFor($employee->id);
        }

        $store = $this->getPhotoStore();
        $photoFile = $store->saveUploadedPhoto(CUploadedFile::getInstanceByName('photo'), 'log/' . date('Y-m'), $module->maxPhotoSize);
        if ($photoFile === null) {
            $this->renderJson(array('ok' => false, 'message' => 'Foto tidak valid. Silakan ambil foto ulang.'), 422);
        }

        $now = time();
        $log = new EmployeeAttendanceLog($employee !== null ? 'verified' : 'insert');
        $log->employee_id = $employee !== null ? $employee->id : null;
        $log->user_id = $employee !== null ? $module->findUserIdForEmployee($employee) : null;
        $log->branch_id = $employee !== null ? $employee->branch_id : null;
        $log->log_type = $logType;
        $log->log_date = date('Y-m-d', $now);
        $log->log_datetime = date('Y-m-d H:i:s', $now);
        $log->device_datetime = substr((string) $request->getPost('device_datetime'), 0, 40);
        $log->latitude = round((float) $latitude, 7);
        $log->longitude = round((float) $longitude, 7);
        $log->location_accuracy = is_numeric($accuracy) ? round((float) $accuracy, 2) : null;
        $log->photo_file = $photoFile;
        $log->face_distance = $match['distance'] === null ? null : round($match['distance'], 4);
        $log->verification_status = $employee !== null ? EmployeeAttendanceLog::STATUS_VERIFIED : EmployeeAttendanceLog::STATUS_REJECTED;
        $log->ip_address = $request->userHostAddress;
        $log->user_agent = substr((string) $request->userAgent, 0, 255);

        if (!$log->save()) {
            $store->delete($photoFile);
            Yii::log('Attendance log not saved: ' . CJSON::encode($log->getErrors()), CLogger::LEVEL_ERROR, 'attendance');
            $this->renderJson(array('ok' => false, 'message' => 'Gagal menyimpan absensi. Silakan coba lagi.'), 500);
        }

        if ($employee === null) {
            $message = $match['reason'] === 'ambiguous'
                ? 'Wajah mirip dengan lebih dari satu karyawan. Silakan foto ulang dengan wajah menghadap kamera.'
                : 'Wajah tidak dikenali. Pastikan wajah Anda sudah didaftarkan HRD, lalu coba lagi dengan pencahayaan yang baik.';
            $this->renderJson(array('ok' => false, 'message' => $message), 422);
        }

        $this->renderJson(array(
            'ok' => true,
            'message' => sprintf('Absen %s berhasil: %s, %s.', strtolower($log->getTypeLabel()), $employee->name, date('H:i', $now)),
            'employee' => $employee->name,
            'type' => $log->getTypeLabel(),
            'type_code' => $log->log_type,
            'time' => date('H:i', $now),
        ));
    }

    /**
     * When a kiosk key is configured, only devices that opened the page with ?key=<secret> may clock in/out.
     * @param boolean $acceptQuery whether a key in the URL may register this device.
     */
    private function checkKioskKey($acceptQuery) {
        $secret = (string) $this->module->kioskKey;
        if ($secret === '') {
            return true;
        }

        $expected = hash_hmac('sha256', 'attendance-kiosk', $secret);
        $cookies = Yii::app()->request->cookies;

        if ($acceptQuery) {
            $key = Yii::app()->request->getQuery('key');
            if (is_string($key) && hash_equals($secret, $key)) {
                $cookie = new CHttpCookie(self::KIOSK_COOKIE, $expected);
                $cookie->expire = time() + 3600 * 24 * 365;
                $cookie->httpOnly = true;
                $cookie->secure = Yii::app()->request->isSecureConnection;
                $cookies[self::KIOSK_COOKIE] = $cookie;
                return true;
            }
        }

        return isset($cookies[self::KIOSK_COOKIE]) && hash_equals($expected, (string) $cookies[self::KIOSK_COOKIE]->value);
    }

}
