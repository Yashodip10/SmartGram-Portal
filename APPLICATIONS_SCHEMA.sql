-- Unified Applications Table
-- Consolidates all service-specific tables into one

CREATE TABLE IF NOT EXISTS `applications` (
  `id` INT PRIMARY KEY AUTO_INCREMENT,
  `user_id` INT NOT NULL,
  `service_type` ENUM('birth', 'death', 'marriage', 'noc', 'senior_citizen') NOT NULL,
  `full_name` VARCHAR(255) NOT NULL,
  `details` LONGTEXT DEFAULT NULL COMMENT 'JSON-encoded service-specific details',
  `status` ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_user_id (user_id),
  INDEX idx_service_type (service_type),
  INDEX idx_status (status),
  INDEX idx_created_at (created_at),
  UNIQUE KEY unique_app (user_id, service_type, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Migration: Copy data from separate tables (if they exist)
-- Uncomment and run after creating the applications table

-- INSERT INTO applications (user_id, service_type, full_name, details, status, created_at)
-- SELECT sr, 'birth', child_name, JSON_OBJECT(
--   'child_name', child_name,
--   'sex', sex,
--   'date_of_birth', date_of_birth,
--   'name_of_father', name_of_father,
--   'name_of_mother', name_of_mother,
--   'place_of_birth', place_of_birth,
--   'permanent_address', permanent_address,
--   'pin_code', pin_code
-- ), status, created_at
-- FROM birth_certificates WHERE sr NOT IN (SELECT id FROM applications);
--
-- INSERT INTO applications (user_id, service_type, full_name, details, status, created_at)
-- SELECT sr, 'death', name, JSON_OBJECT(
--   'name', name,
--   'gender', gender,
--   'age', age,
--   'date_of_death', date_of_death,
--   'place_of_death', place_of_death,
--   'permanent_address', permanent_address
-- ), status, created_at
-- FROM death_certificates WHERE sr NOT IN (SELECT id FROM applications);
--
-- INSERT INTO applications (user_id, service_type, full_name, details, status, created_at)
-- SELECT sr, 'marriage', husband_name, JSON_OBJECT(
--   'husband_name', husband_name,
--   'husband_father_name', husband_father_name,
--   'wife_name', wife_name,
--   'wife_father_name', wife_father_name,
--   'solemnized_date', solemnized_date,
--   'place', place
-- ), status, created_at
-- FROM marriage_certificates WHERE sr NOT IN (SELECT id FROM applications);
--
-- INSERT INTO applications (user_id, service_type, full_name, details, status, created_at)
-- SELECT sr, 'noc', full_name, JSON_OBJECT(
--   'full_name', full_name,
--   'aadhaar_number', aadhaar_number,
--   'village', village,
--   'full_address', full_address,
--   'pin_code', pin_code
-- ), status, created_at
-- FROM noc_certificates WHERE sr NOT IN (SELECT id FROM applications);
--
-- INSERT INTO applications (user_id, service_type, full_name, details, status, created_at)
-- SELECT sr, 'senior_citizen', full_name, JSON_OBJECT(
--   'full_name', full_name,
--   'date_of_birth', date_of_birth,
--   'gender', gender,
--   'aadhaar_number', aadhaar_number,
--   'village', village,
--   'full_address', full_address,
--   'pin_code', pin_code
-- ), status, created_at
-- FROM senior_citizen_certificates WHERE sr NOT IN (SELECT id FROM applications);