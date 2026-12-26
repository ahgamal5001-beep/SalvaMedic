-- ============================================================
-- SalvaMedic - consultation3 Database
-- Fixed Schema:
--   - Renamed 'Full Name' -> 'full_name' in doctors table
--   - appointment_date stored as DATE (not datetime string)
--   - imaging/radiology renamed to imaging_radiology (no slash)
--   - Added sample doctors for all specialties
--   - Removed dangling FK columns from users table
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS `consultation3`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE `consultation3`;

-- --------------------------------------------------------
-- users
-- --------------------------------------------------------
CREATE TABLE `users` (
  `user_id`    int(11)      NOT NULL AUTO_INCREMENT,
  `full_name`  varchar(150) NOT NULL,
  `email`      varchar(150) NOT NULL,
  `password`   varchar(255) NOT NULL,
  `role`       enum('admin','doctor','patient') NOT NULL DEFAULT 'patient',
  `status`     enum('active','inactive','banned') DEFAULT 'active',
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- doctors  (FIXED: full_name instead of `Full Name`)
-- --------------------------------------------------------
CREATE TABLE `doctors` (
  `doctor_id`          int(11)       NOT NULL AUTO_INCREMENT,
  `full_name`          varchar(150)  NOT NULL,
  `specialty`          varchar(200)  NOT NULL,
  `experience_years`   int(11)       DEFAULT NULL,
  `clinic_address`     varchar(255)  DEFAULT NULL,
  `consultation_fee`   decimal(10,2) DEFAULT NULL,
  `working_days`       varchar(200)  NOT NULL DEFAULT '',
  `working_hours_from` time          NOT NULL DEFAULT '09:00:00',
  `working_hours_to`   time          NOT NULL DEFAULT '17:00:00',
  `rating`             decimal(3,1)  NOT NULL DEFAULT 0.0,
  PRIMARY KEY (`doctor_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `doctors`
  (`full_name`, `specialty`, `experience_years`, `clinic_address`, `consultation_fee`, `working_days`, `working_hours_from`, `working_hours_to`, `rating`)
VALUES
  ('Dr. Ahmed Mohamed', 'Cardiology',    5,  'Giza',  350.00, 'Sunday to Thursday', '09:00:00', '12:00:00', 9.5),
  ('Dr. Sara Hassan',   'Dermatology',   8,  'Cairo', 300.00, 'Monday to Friday',   '10:00:00', '14:00:00', 9.0),
  ('Dr. Omar Khaled',   'Neurology',     12, 'Giza',  400.00, 'Sunday to Thursday', '08:00:00', '12:00:00', 9.8),
  ('Dr. Mona Saeed',    'Pediatrics',    6,  'Cairo', 250.00, 'Monday to Saturday', '09:00:00', '13:00:00', 9.2),
  ('Dr. Karim Tarek',   'Orthopedics',   10, 'Alex',  380.00, 'Sunday to Thursday', '11:00:00', '15:00:00', 9.4),
  ('Dr. Nadia Ali',     'Ophthalmology', 7,  'Cairo', 320.00, 'Monday to Friday',   '09:00:00', '12:00:00', 9.1),
  ('Dr. Youssef Nour',  'Dentistry',     4,  'Giza',  200.00, 'Sunday to Thursday', '10:00:00', '14:00:00', 8.9),
  ('Dr. Hana Wael',     'Surgery',       15, 'Cairo', 500.00, 'Monday to Thursday', '08:00:00', '11:00:00', 9.7);

-- --------------------------------------------------------
-- patients
-- --------------------------------------------------------
CREATE TABLE `patients` (
  `patient_id`       int(11) NOT NULL AUTO_INCREMENT,
  `user_id`          int(11) NOT NULL,
  `age`              int(11)             DEFAULT NULL,
  `gender`           enum('male','female') DEFAULT NULL,
  `chronic_diseases` text                DEFAULT NULL,
  `smoking`          enum('yes','no')    DEFAULT NULL,
  PRIMARY KEY (`patient_id`),
  KEY `fk_patient_user` (`user_id`),
  CONSTRAINT `fk_patient_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- appointments  (FIXED: appointment_date is DATE)
-- --------------------------------------------------------
CREATE TABLE `appointments` (
  `appointment_id`   int(11)      NOT NULL AUTO_INCREMENT,
  `patient_id`       int(11)      NOT NULL,
  `doctor_id`        int(11)      NOT NULL,
  `department`       varchar(150) NOT NULL,
  `doctor`           varchar(150) NOT NULL,
  `patient_name`     varchar(150) NOT NULL,
  `phone`            varchar(20)  NOT NULL,
  `appointment_date` date         NOT NULL,
  `created_at`       timestamp    NOT NULL DEFAULT current_timestamp(),
  `updated_at`       timestamp    NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`appointment_id`),
  KEY `fk_appt_patient` (`patient_id`),
  KEY `fk_appt_doctor`  (`doctor_id`),
  CONSTRAINT `fk_appt_patient` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`patient_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_appt_doctor`  FOREIGN KEY (`doctor_id`)  REFERENCES `doctors`  (`doctor_id`)  ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- diagnosis
-- --------------------------------------------------------
CREATE TABLE `diagnosis` (
  `diagnosis_id`           int(11)  NOT NULL AUTO_INCREMENT,
  `patient_id`             int(11)  NOT NULL,
  `doctor_id`              int(11)  NOT NULL,
  `diagnosis_result`       text     DEFAULT NULL,
  `prescribed_medications` text     DEFAULT NULL,
  `symptoms_list`          text     NOT NULL,
  `required_tests`         text     NOT NULL,
  `diagnosis_date`         datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`diagnosis_id`),
  KEY `fk_diag_patient` (`patient_id`),
  KEY `fk_diag_doctor`  (`doctor_id`),
  CONSTRAINT `fk_diag_patient` FOREIGN KEY (`patient_id`) REFERENCES `patients` (`patient_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_diag_doctor`  FOREIGN KEY (`doctor_id`)  REFERENCES `doctors`  (`doctor_id`)  ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- medical_records  (FIXED: imaging_radiology no slash)
-- --------------------------------------------------------
CREATE TABLE `medical_records` (
  `record_id`         int(11) NOT NULL AUTO_INCREMENT,
  `patient_id`        int(11) NOT NULL,
  `doctor_id`         int(11) NOT NULL,
  `diagnosis_id`      int(11) DEFAULT NULL,
  `test_results`      text    DEFAULT NULL,
  `imaging_radiology` text    DEFAULT NULL,
  `analysis`          text    DEFAULT NULL,
  `record_date`       datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`record_id`),
  KEY `fk_rec_patient`  (`patient_id`),
  KEY `fk_rec_doctor`   (`doctor_id`),
  KEY `fk_rec_diagnosis`(`diagnosis_id`),
  CONSTRAINT `fk_rec_patient`   FOREIGN KEY (`patient_id`)   REFERENCES `patients`  (`patient_id`)   ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_rec_doctor`    FOREIGN KEY (`doctor_id`)    REFERENCES `doctors`   (`doctor_id`)    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_rec_diagnosis` FOREIGN KEY (`diagnosis_id`) REFERENCES `diagnosis` (`diagnosis_id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

COMMIT;
