-- Attendance module (photo + face identification + GPS clock in/out)
-- Clock in/out needs no login: the employee is identified by matching the photo against enrolled faces.
-- Run once against the RIMS database (raperind_db).

CREATE TABLE IF NOT EXISTS `rims_employee_face_profile` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `employee_id` INT(11) NOT NULL,
    `descriptors` MEDIUMTEXT NOT NULL COMMENT 'JSON array of 128-float face descriptors',
    `photo_file` VARCHAR(100) NOT NULL COMMENT 'Reference photo file name in the attendance storage folder',
    `created_datetime` DATETIME NOT NULL,
    `created_user_id` INT(11) NOT NULL,
    `updated_datetime` DATETIME NULL DEFAULT NULL,
    `updated_user_id` INT(11) NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_face_profile_employee` (`employee_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS `rims_attendance_device` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(60) NOT NULL COMMENT 'e.g. Tablet lobi Jakarta Pusat',
    `branch_id` INT(11) NOT NULL COMMENT 'Office branch where this clock device is placed',
    `token_hash` CHAR(64) NOT NULL COMMENT 'SHA-256 of the secret kept in the device cookie',
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_datetime` DATETIME NOT NULL,
    `created_user_id` INT(11) NOT NULL,
    `last_used_datetime` DATETIME NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_attendance_device_token` (`token_hash`),
    KEY `idx_attendance_device_branch` (`branch_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

CREATE TABLE IF NOT EXISTS `rims_employee_attendance_log` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `employee_id` INT(11) NULL DEFAULT NULL COMMENT 'Employee identified from the photo; NULL when no enrolled face matched',
    `user_id` INT(11) NULL DEFAULT NULL COMMENT 'Login of the identified employee, if they have one',
    `branch_id` INT(11) NULL DEFAULT NULL COMMENT 'Branch of the clock device used',
    `device_id` INT(11) NULL DEFAULT NULL COMMENT 'rims_attendance_device.id',
    `log_type` VARCHAR(3) NULL DEFAULT NULL COMMENT 'in | out, chosen from the employee''s last clock event; NULL for unrecognised faces',
    `log_date` DATE NOT NULL,
    `log_datetime` DATETIME NOT NULL COMMENT 'Server time (Asia/Jakarta)',
    `device_datetime` VARCHAR(40) NULL DEFAULT NULL COMMENT 'Time reported by the phone, for audit only',
    `latitude` DECIMAL(10,7) NOT NULL,
    `longitude` DECIMAL(10,7) NOT NULL,
    `location_accuracy` DECIMAL(10,2) NULL DEFAULT NULL COMMENT 'Meters',
    `photo_file` VARCHAR(100) NOT NULL,
    `face_distance` DECIMAL(6,4) NULL DEFAULT NULL COMMENT 'Euclidean distance to the enrolled face, lower is closer',
    `verification_status` VARCHAR(20) NOT NULL COMMENT 'verified | rejected',
    `ip_address` VARCHAR(45) NULL DEFAULT NULL,
    `user_agent` VARCHAR(255) NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `idx_attendance_employee_datetime` (`employee_id`, `log_datetime`),
    KEY `idx_attendance_date` (`log_date`),
    KEY `idx_attendance_branch_date` (`branch_id`, `log_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- Optional: an RBAC role for HR staff who enroll faces and read attendance reports.
-- Users with the 'director' role or the superuser flag already have access.
INSERT IGNORE INTO `AuthItem2` (`name`, `type`, `description`, `bizrule`, `data`)
VALUES ('attendanceAdmin', 2, 'Kelola absensi karyawan (daftar wajah, laporan)', NULL, 'N;');

-- Upgrade from the first version of this module (login-based clock in/out):
-- ALTER TABLE `rims_employee_attendance_log`
--     MODIFY `employee_id` INT(11) NULL DEFAULT NULL,
--     MODIFY `user_id` INT(11) NULL DEFAULT NULL,
--     MODIFY `log_type` VARCHAR(3) NULL DEFAULT NULL,
--     ADD COLUMN `device_id` INT(11) NULL DEFAULT NULL AFTER `branch_id`;
-- (and run the CREATE TABLE `rims_attendance_device` above)
