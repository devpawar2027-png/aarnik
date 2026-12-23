-- Aarnik Technology Incremental Migration 004
-- Career & Internship Form Fields Upgrade
-- SAFE: NO DROP TABLE, NO TRUNCATE, preserves all existing records & Super Admin account.

USE `aarnik_php_db`;

SET @db = DATABASE();

-- job_applications: experienced applicant conditional fields
SET @sql = IF((SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=@db AND TABLE_NAME='job_applications' AND COLUMN_NAME='previous_employer')=0,
  'ALTER TABLE `job_applications` ADD COLUMN `previous_employer` VARCHAR(160) NULL AFTER `experience`', 'SELECT 1');
PREPARE s FROM @sql; EXECUTE s; DEALLOCATE PREPARE s;

SET @sql = IF((SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=@db AND TABLE_NAME='job_applications' AND COLUMN_NAME='notice_period')=0,
  'ALTER TABLE `job_applications` ADD COLUMN `notice_period` VARCHAR(80) NULL AFTER `previous_employer`', 'SELECT 1');
PREPARE s FROM @sql; EXECUTE s; DEALLOCATE PREPARE s;

SET @sql = IF((SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=@db AND TABLE_NAME='job_applications' AND COLUMN_NAME='current_ctc')=0,
  'ALTER TABLE `job_applications` ADD COLUMN `current_ctc` VARCHAR(80) NULL AFTER `notice_period`', 'SELECT 1');
PREPARE s FROM @sql; EXECUTE s; DEALLOCATE PREPARE s;

SET @sql = IF((SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=@db AND TABLE_NAME='job_applications' AND COLUMN_NAME='expected_ctc')=0,
  'ALTER TABLE `job_applications` ADD COLUMN `expected_ctc` VARCHAR(80) NULL AFTER `current_ctc`', 'SELECT 1');
PREPARE s FROM @sql; EXECUTE s; DEALLOCATE PREPARE s;

SET @sql = IF((SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=@db AND TABLE_NAME='job_applications' AND COLUMN_NAME='reason_for_change')=0,
  'ALTER TABLE `job_applications` ADD COLUMN `reason_for_change` VARCHAR(255) NULL AFTER `expected_ctc`', 'SELECT 1');
PREPARE s FROM @sql; EXECUTE s; DEALLOCATE PREPARE s;

-- internship_applications: gender, city, github_url
SET @sql = IF((SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=@db AND TABLE_NAME='internship_applications' AND COLUMN_NAME='gender')=0,
  'ALTER TABLE `internship_applications` ADD COLUMN `gender` VARCHAR(30) NULL AFTER `phone`', 'SELECT 1');
PREPARE s FROM @sql; EXECUTE s; DEALLOCATE PREPARE s;

SET @sql = IF((SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=@db AND TABLE_NAME='internship_applications' AND COLUMN_NAME='city')=0,
  'ALTER TABLE `internship_applications` ADD COLUMN `city` VARCHAR(100) NULL AFTER `mode`', 'SELECT 1');
PREPARE s FROM @sql; EXECUTE s; DEALLOCATE PREPARE s;

SET @sql = IF((SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=@db AND TABLE_NAME='internship_applications' AND COLUMN_NAME='github_url')=0,
  'ALTER TABLE `internship_applications` ADD COLUMN `github_url` VARCHAR(255) NULL AFTER `semester`', 'SELECT 1');
PREPARE s FROM @sql; EXECUTE s; DEALLOCATE PREPARE s;

-- Ensure the 3 reference job openings exist (idempotent INSERT IGNORE)
INSERT IGNORE INTO `jobs` (`title`, `slug`, `department`, `location`, `employment_type`, `experience`, `description`, `required_skills`, `responsibilities`, `sort_order`, `status`) VALUES
('Back Office Executive', 'back-office-executive', 'Operations', 'Ahmedabad, India', 'Full-Time', '0 - 2 Years', '<p>Handle daily administrative coordination, documentation, reporting spreadsheets, and internal communication workflows efficiently.</p>', 'MS Excel, Google Sheets, Documentation, Communication, Data Entry', 'Maintain accurate operational records\nCoordinate between teams and clients\nPrepare daily and weekly status reports', 1, 'active'),
('Business Development Executive', 'business-development-executive', 'Sales & Growth', 'Ahmedabad, India', 'Full-Time', '1 - 3 Years', '<p>Drive IT service enquiries, manage client relationships, prepare proposals, and coordinate project scoping calls.</p>', 'Lead Generation, Client Communication, Proposals, CRM, Follow-ups', 'Identify and qualify software service leads\nConduct discovery calls and follow-ups\nMaintain accurate pipeline updates', 2, 'active');
