-- Aarnik Technology Incremental Migration 001
-- SAFE UPGRADE: NO DROP TABLE, NO TRUNCATE, preserves all existing records and admin_users.
-- Target database: aarnik_php_db

USE `aarnik_php_db`;

-- 1. Hero Sliders table (multiple editable homepage hero slides)
CREATE TABLE IF NOT EXISTS `hero_slides` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `badge_text` VARCHAR(120) NULL,
  `headline` VARCHAR(220) NOT NULL,
  `description` TEXT NULL,
  `cta_label` VARCHAR(80) NULL,
  `cta_url` VARCHAR(255) NULL,
  `secondary_cta_label` VARCHAR(80) NULL,
  `secondary_cta_url` VARCHAR(255) NULL,
  `image` VARCHAR(255) NULL,
  `duration_ms` INT UNSIGNED NOT NULL DEFAULT 6000,
  `sort_order` INT NOT NULL DEFAULT 0,
  `status` ENUM('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Training Programs & Applications tables
CREATE TABLE IF NOT EXISTS `training_programs` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(160) NOT NULL,
  `slug` VARCHAR(160) NOT NULL UNIQUE,
  `icon_type` ENUM('library','upload') NOT NULL DEFAULT 'library',
  `icon_ref` VARCHAR(255) NULL,
  `image` VARCHAR(255) NULL,
  `short_description` VARCHAR(500) NOT NULL,
  `curriculum` TEXT NULL,
  `duration` VARCHAR(80) NOT NULL DEFAULT '3 Months',
  `eligibility` VARCHAR(255) NOT NULL DEFAULT 'Students & Beginners',
  `training_mode` VARCHAR(120) NOT NULL DEFAULT 'Online & Offline',
  `fees` VARCHAR(80) NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `status` ENUM('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `training_applications` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `training_id` INT UNSIGNED NULL,
  `course_name` VARCHAR(160) NOT NULL,
  `full_name` VARCHAR(120) NOT NULL,
  `email` VARCHAR(160) NOT NULL,
  `phone` VARCHAR(30) NOT NULL,
  `qualification` VARCHAR(120) NULL,
  `preferred_mode` VARCHAR(60) NOT NULL DEFAULT 'Offline',
  `message` TEXT NULL,
  `status` ENUM('new','under_review','shortlisted','enrolled','closed') NOT NULL DEFAULT 'new',
  `internal_notes` TEXT NULL,
  `ip_address` VARCHAR(45) NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT `fk_ta_training` FOREIGN KEY (`training_id`) REFERENCES `training_programs`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Slug Redirects (301 redirect support when published slugs change)
CREATE TABLE IF NOT EXISTS `slug_redirects` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `entity_type` VARCHAR(60) NOT NULL,
  `old_slug` VARCHAR(220) NOT NULL,
  `new_slug` VARCHAR(220) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY `uniq_entity_old` (`entity_type`, `old_slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Safe column additions for services (icon management + nav visibility)
SET @db = DATABASE();

SET @sql = IF((SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=@db AND TABLE_NAME='services' AND COLUMN_NAME='icon_type')=0,
  'ALTER TABLE `services` ADD COLUMN `icon_type` ENUM(''library'',''upload'') NOT NULL DEFAULT ''library'' AFTER `icon`', 'SELECT 1');
PREPARE s FROM @sql; EXECUTE s; DEALLOCATE PREPARE s;

SET @sql = IF((SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=@db AND TABLE_NAME='services' AND COLUMN_NAME='icon_ref')=0,
  'ALTER TABLE `services` ADD COLUMN `icon_ref` VARCHAR(255) NULL AFTER `icon_type`', 'SELECT 1');
PREPARE s FROM @sql; EXECUTE s; DEALLOCATE PREPARE s;

SET @sql = IF((SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=@db AND TABLE_NAME='services' AND COLUMN_NAME='icon_default')=0,
  'ALTER TABLE `services` ADD COLUMN `icon_default` VARCHAR(255) NULL AFTER `icon_ref`', 'SELECT 1');
PREPARE s FROM @sql; EXECUTE s; DEALLOCATE PREPARE s;

SET @sql = IF((SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=@db AND TABLE_NAME='services' AND COLUMN_NAME='icon_alt')=0,
  'ALTER TABLE `services` ADD COLUMN `icon_alt` VARCHAR(160) NULL AFTER `icon_default`', 'SELECT 1');
PREPARE s FROM @sql; EXECUTE s; DEALLOCATE PREPARE s;

SET @sql = IF((SELECT COUNT(*) FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=@db AND TABLE_NAME='services' AND COLUMN_NAME='show_in_nav')=0,
  'ALTER TABLE `services` ADD COLUMN `show_in_nav` TINYINT(1) NOT NULL DEFAULT 1 AFTER `is_featured`', 'SELECT 1');
PREPARE s FROM @sql; EXECUTE s; DEALLOCATE PREPARE s;

-- 5. Assign official local SVG icons to all 17 verified services (safe UPDATE only)
UPDATE `services` SET `icon_type`='library', `icon_ref`='nodejs.svg', `icon_default`='nodejs.svg', `icon_alt`='Node.js Logo' WHERE `slug`='node-js-development';
UPDATE `services` SET `icon_type`='library', `icon_ref`='angular.svg', `icon_default`='angular.svg', `icon_alt`='AngularJS Logo' WHERE `slug`='angular-js-development';
UPDATE `services` SET `icon_type`='library', `icon_ref`='react.svg', `icon_default`='react.svg', `icon_alt`='React.js Logo' WHERE `slug`='react-js-development';
UPDATE `services` SET `icon_type`='library', `icon_ref`='laravel.svg', `icon_default`='laravel.svg', `icon_alt`='Laravel Logo' WHERE `slug`='laravel-development';
UPDATE `services` SET `icon_type`='library', `icon_ref`='python.svg', `icon_default`='python.svg', `icon_alt`='Python Logo' WHERE `slug`='python-development';
UPDATE `services` SET `icon_type`='library', `icon_ref`='custom-dev.svg', `icon_default`='custom-dev.svg', `icon_alt`='Custom Software Development Icon' WHERE `slug`='custom-development';
UPDATE `services` SET `icon_type`='library', `icon_ref`='ai-ml.svg', `icon_default`='ai-ml.svg', `icon_alt`='AI & ML Icon' WHERE `slug`='ai-ml-development';
UPDATE `services` SET `icon_type`='library', `icon_ref`='maintenance.svg', `icon_default`='maintenance.svg', `icon_alt`='Website Maintenance Icon' WHERE `slug`='website-maintenance-development';
UPDATE `services` SET `icon_type`='library', `icon_ref`='ecommerce.svg', `icon_default`='ecommerce.svg', `icon_alt`='Ecommerce Icon' WHERE `slug`='ecommerce-development';
UPDATE `services` SET `icon_type`='library', `icon_ref`='mern.svg', `icon_default`='mern.svg', `icon_alt`='MERN Stack Logos' WHERE `slug`='mern-stack-development';
UPDATE `services` SET `icon_type`='library', `icon_ref`='cross-platform.svg', `icon_default`='cross-platform.svg', `icon_alt`='Cross Platform App Icon' WHERE `slug`='cross-platform-app-development';
UPDATE `services` SET `icon_type`='library', `icon_ref`='flutter.svg', `icon_default`='flutter.svg', `icon_alt`='Flutter Logo' WHERE `slug`='flutter-app-development';
UPDATE `services` SET `icon_type`='library', `icon_ref`='android.svg', `icon_default`='android.svg', `icon_alt`='Android Logo' WHERE `slug`='android-app-development';
UPDATE `services` SET `icon_type`='library', `icon_ref`='ios.svg', `icon_default`='ios.svg', `icon_alt`='Apple iOS Logo' WHERE `slug`='ios-app-development';
UPDATE `services` SET `icon_type`='library', `icon_ref`='seo.svg', `icon_default`='seo.svg', `icon_alt`='SEO Services Icon' WHERE `slug`='seo-services';
UPDATE `services` SET `icon_type`='library', `icon_ref`='social-media.svg', `icon_default`='social-media.svg', `icon_alt`='Social Media Marketing Icon' WHERE `slug`='social-media-marketing';
UPDATE `services` SET `icon_type`='library', `icon_ref`='digital-marketing.svg', `icon_default`='digital-marketing.svg', `icon_alt`='Digital Marketing Icon' WHERE `slug`='digital-marketing-services';

-- 6. Seed default Hero Slides (idempotent — only if table empty)
INSERT INTO `hero_slides` (`badge_text`, `headline`, `description`, `cta_label`, `cta_url`, `secondary_cta_label`, `secondary_cta_url`, `sort_order`, `status`)
SELECT * FROM (
  SELECT 'Welcome to Aarnik Technology' AS badge_text,
         'Web, Mobile & Enterprise Software Built for Scale' AS headline,
         'We design, engineer, and maintain dependable web platforms, mobile apps, AI/ML solutions, and digital growth strategies.' AS description,
         'Get Started' AS cta_label, '/contact' AS cta_url,
         'Our Services' AS secondary_cta_label, '/service-list' AS secondary_cta_url,
         1 AS sort_order, 'active' AS status
  UNION ALL
  SELECT 'Practical IT Training & Internships',
         'Hands-On Industrial Training & Final-Year Mentorship',
         'Structured online and offline programs across Python, Django, Laravel, React, Node.js, MERN, Flutter, AI/ML, and Cybersecurity.',
         'Apply For Internship', '/apply-for-internship',
         'Explore Training', '/training',
         2, 'active'
) tmp
WHERE NOT EXISTS (SELECT 1 FROM `hero_slides` LIMIT 1);

-- 7. Seed 12 Training Programs (INSERT IGNORE — zero duplicates)
INSERT IGNORE INTO `training_programs` (`title`, `slug`, `icon_type`, `icon_ref`, `short_description`, `curriculum`, `duration`, `eligibility`, `training_mode`, `sort_order`, `status`) VALUES
('Python', 'python', 'library', 'python.svg', 'Master Python programming fundamentals, OOP, file handling, automation, and real-world scripting.', 'Python Syntax & Data Structures\nObject-Oriented Programming\nDatabase Connectivity (MySQL/SQLite)\nMini Project & Code Review', '3 Months', 'Students & Beginners', 'Online & Offline', 1, 'active'),
('Django', 'django', 'library', 'django.svg', 'Build secure, database-driven web applications and REST APIs with Django.', 'MVT Architecture & ORM\nAuthentication & Admin Panel\nDjango REST Framework\nDeployment Basics & Project', '3 Months', 'IT / CS Students', 'Online & Offline', 2, 'active'),
('PHP', 'php', 'library', 'php.svg', 'Learn modern PHP 8 server-side web engineering with PDO, MySQL, sessions, and security.', 'PHP 8 Fundamentals & Forms\nPDO Prepared Statements\nSessions, CSRF & Auth\nComplete CRUD Web App', '3 Months', 'Students & Beginners', 'Online & Offline', 3, 'active'),
('Laravel', 'laravel', 'library', 'laravel.svg', 'Engineer structured MVC applications, APIs, and admin dashboards with Laravel.', 'Routing, Controllers & Blade\nEloquent ORM & Migrations\nAuth, RBAC & Validation\nLive Project Deployment', '3 Months', 'PHP / IT Students', 'Online & Offline', 4, 'active'),
('React JS', 'react-js', 'library', 'react.svg', 'Create responsive single-page applications using modern React hooks and component patterns.', 'JSX, Props & State\nHooks & Routing\nREST API Integration\nResponsive Portfolio Project', '3 Months', 'Frontend Learners', 'Online & Offline', 5, 'active'),
('Node JS', 'node-js', 'library', 'nodejs.svg', 'Build fast, event-driven REST APIs and backend microservices using Node.js and Express.', 'Node Runtime & Modules\nExpress.js Routing & Middleware\nSQL / MongoDB Integration\nJWT Auth & API Security', '3 Months', 'JS / Web Students', 'Online & Offline', 6, 'active'),
('MERN Stack', 'mern-stack', 'library', 'mern.svg', 'Full-stack web development training combining MongoDB, Express.js, React.js, and Node.js.', 'MongoDB Data Modeling\nExpress & Node REST APIs\nReact Frontend Architecture\nEnd-to-End Full-Stack App', '6 Months', 'UG / PG IT Students', 'Online & Offline', 7, 'active'),
('AI & ML', 'ai-ml', 'library', 'ai-ml.svg', 'Applied artificial intelligence and machine learning fundamentals with Python libraries.', 'Data Preprocessing & EDA\nSupervised & Unsupervised ML\nModel Evaluation & Tuning\nAPI Serving & Capstone Project', '3 Months / 6 Months', 'Python / CS Students', 'Online & Offline', 8, 'active'),
('Flutter', 'flutter', 'library', 'flutter.svg', 'Build cross-platform Android and iOS mobile applications from a single Dart codebase.', 'Dart Essentials & Widgets\nLayouts & Navigation\nState Management & APIs\nAPK Build & Testing', '3 Months', 'Mobile Learners', 'Online & Offline', 9, 'active'),
('Data Science', 'data-science', 'library', 'data-science.svg', 'End-to-end data science workflow using Python, Pandas, NumPy, visualization, and modeling.', 'NumPy & Pandas Mastery\nVisualization with Matplotlib\nStatistical Analysis\nPredictive Modeling Project', '3 Months / 6 Months', 'IT / Analytics Students', 'Online & Offline', 10, 'active'),
('Data Analytics', 'data-analytics', 'library', 'data-science.svg', 'Practical analytics training with SQL, Excel, Python, dashboards, and business reporting.', 'SQL Querying & Joins\nData Cleaning Workflows\nKPI & Dashboard Design\nBusiness Case Reporting', '3 Months', 'BBA / MBA / IT Students', 'Online & Offline', 11, 'active'),
('Cybersecurity', 'cybersecurity', 'library', 'cybersecurity.svg', 'Foundational web security, OWASP Top 10 defense, networking, and safe coding practices.', 'Networking & Linux Basics\nOWASP Top 10 Vulnerabilities\nSecure Auth & Hardening\nSecurity Assessment Lab', '3 Months', 'IT / CS Students', 'Online & Offline', 12, 'active');

-- 8. Additional Website Settings (INSERT IGNORE — never overwrites user edits)
INSERT IGNORE INTO `website_settings` (`setting_key`, `setting_group`, `setting_label`, `setting_value`, `field_type`, `sort_order`) VALUES
('whatsapp_default_message', 'contact', 'WhatsApp Default Message', 'Hello Aarnik Technology, I would like to enquire about your services.', 'text', 12),
('google_maps_embed', 'contact', 'Google Maps Embed URL', '', 'url', 15),
('support_status_label', 'contact', 'Support Widget Status Text', 'Send us an enquiry — we respond during business hours.', 'text', 16),
('nav_internship_label', 'navigation', 'Header Internship Button Text', 'Internship', 'text', 50),
('nav_training_label', 'navigation', 'Header Training Button Text', 'Training', 'text', 51);
