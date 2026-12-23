-- Aarnik Technology Incremental Migration 003
-- Full Feature Parity with Next.js Reference Repository (c:\arnik\nextjs_ref)
-- SAFE: NO DROP TABLE, NO TRUNCATE, preserves all existing records & Super Admin account.

USE `aarnik_php_db`;

CREATE TABLE IF NOT EXISTS `faqs` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `category` VARCHAR(80) NOT NULL DEFAULT 'General',
  `question` VARCHAR(300) NOT NULL,
  `answer` TEXT NOT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `status` ENUM('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `workshops` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(180) NOT NULL,
  `slug` VARCHAR(180) NOT NULL UNIQUE,
  `college_or_venue` VARCHAR(200) NULL,
  `event_date` DATE NULL,
  `topic` VARCHAR(160) NULL,
  `description` TEXT NULL,
  `image` VARCHAR(255) NULL,
  `is_demo` TINYINT(1) NOT NULL DEFAULT 1,
  `sort_order` INT NOT NULL DEFAULT 0,
  `status` ENUM('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `universities` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(200) NOT NULL,
  `short_code` VARCHAR(40) NULL,
  `city` VARCHAR(100) NULL,
  `website_url` VARCHAR(255) NULL,
  `logo` VARCHAR(255) NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `status` ENUM('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `gallery_categories` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(120) NOT NULL,
  `slug` VARCHAR(120) NOT NULL UNIQUE,
  `sort_order` INT NOT NULL DEFAULT 0,
  `status` ENUM('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `countries` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(120) NOT NULL UNIQUE,
  `code` VARCHAR(10) NULL,
  `phone_code` VARCHAR(16) NULL,
  `status` ENUM('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `states` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `country_id` INT UNSIGNED NULL,
  `name` VARCHAR(120) NOT NULL,
  `status` ENUM('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_state_country` FOREIGN KEY (`country_id`) REFERENCES `countries`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `cities` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `state_id` INT UNSIGNED NULL,
  `name` VARCHAR(120) NOT NULL,
  `status` ENUM('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_city_state` FOREIGN KEY (`state_id`) REFERENCES `states`(`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `qr_codes` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(160) NOT NULL,
  `content_url` VARCHAR(500) NOT NULL,
  `notes` TEXT NULL,
  `status` ENUM('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `project_scripts` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(160) NOT NULL,
  `location` ENUM('After Head Start','Before Head End','After Body Start','Before Body End') NOT NULL DEFAULT 'Before Head End',
  `script_code` TEXT NOT NULL,
  `status` ENUM('active','inactive') NOT NULL DEFAULT 'inactive',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `counters` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `label` VARCHAR(120) NOT NULL,
  `value_text` VARCHAR(40) NOT NULL,
  `icon` VARCHAR(80) NOT NULL DEFAULT 'bi-check-circle',
  `sort_order` INT NOT NULL DEFAULT 0,
  `status` ENUM('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `help_problems` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(200) NOT NULL,
  `description` TEXT NOT NULL,
  `priority` ENUM('low','medium','high') NOT NULL DEFAULT 'medium',
  `status` ENUM('open','in_progress','resolved') NOT NULL DEFAULT 'open',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `hire_roles` (
  `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(160) NOT NULL,
  `slug` VARCHAR(160) NOT NULL UNIQUE,
  `short_description` VARCHAR(500) NOT NULL,
  `skills` VARCHAR(300) NULL,
  `highlights` TEXT NULL,
  `sort_order` INT NOT NULL DEFAULT 0,
  `status` ENUM('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed initial FAQs (idempotent)
INSERT IGNORE INTO `faqs` (`id`, `category`, `question`, `answer`, `sort_order`, `status`) VALUES
(1, 'Services', 'What web and mobile technologies does Aarnik Technology specialize in?', 'We work with PHP 8, Laravel, Python, Django, Node.js, React.js, AngularJS, MERN Stack, Flutter, Android (Kotlin), iOS (Swift), AI/ML, SEO, and Digital Marketing.', 1, 'active'),
(2, 'Services', 'How do I request a project quote?', 'Click Get Free Quote in the top bar or visit the Contact page to submit your requirements. Every enquiry is saved permanently in our database and reviewed by our team.', 2, 'active'),
(3, 'Internships', 'Which students are eligible for internships?', 'Students pursuing Diploma, BE, BTech, BCA, BSc IT, BBA, MBA, MCA, and MSc IT can apply for NEP 120-hour, 3-month, 6-month, Winter, Summer, or Final-Year internships.', 3, 'active'),
(4, 'Internships', 'Do you provide both online and offline training?', 'Yes. Both online and offline practical training modes are available from our Ahmedabad center.', 4, 'active'),
(5, 'Training', 'Will I receive a completion certificate?', 'Yes. Participants who complete the assigned training curriculum and project evaluation receive a completion certificate.', 5, 'active');

-- Seed sample workshops (clearly labeled demo)
INSERT IGNORE INTO `workshops` (`id`, `title`, `slug`, `college_or_venue`, `event_date`, `topic`, `description`, `is_demo`, `sort_order`, `status`) VALUES
(1, 'Full-Stack Web Engineering Workshop [Demo]', 'full-stack-web-engineering-workshop-demo', 'Ahmedabad Center', '2026-11-12', 'PHP, Laravel & React', 'Hands-on session covering REST APIs, database normalization, and responsive frontend builds.', 1, 1, 'active'),
(2, 'AI & Python Automation Seminar [Demo]', 'ai-python-automation-seminar-demo', 'Online / Hybrid', '2026-12-02', 'Python & Applied AI/ML', 'Practical introduction to Python scripting, data analysis workflows, and applied machine learning.', 1, 2, 'active');

-- Seed hire roles (matches Next.js Footer Hire links)
INSERT IGNORE INTO `hire_roles` (`id`, `title`, `slug`, `short_description`, `skills`, `highlights`, `sort_order`, `status`) VALUES
(1, 'PHP / Laravel Developer', 'php-laravel-developer', 'Hire experienced PHP 8 & Laravel developers for secure web portals, APIs, and custom CMS platforms.', 'PHP 8, Laravel, MySQL, PDO, REST APIs, Bootstrap 5', 'Clean MVC architecture\nSecurity-first PDO queries\nFlexible monthly or project engagement', 1, 'active'),
(2, 'Graphic Designer', 'graphic-designer', 'Hire creative designers for brand identities, social media creatives, UI banners, and marketing collateral.', 'Branding, Figma, Illustrator, Photoshop, Social Creatives', 'Consistent corporate branding\nFast turnaround cycles\nWeb & print ready assets', 2, 'active'),
(3, 'Content Writer', 'content-writer', 'Hire structured technical and marketing writers for blogs, website copy, SEO articles, and product documentation.', 'SEO Copywriting, Technical Blogs, Web Content', 'Original research-backed copy\nSEO-structured headings\nClear brand voice', 3, 'active'),
(4, 'Social Media Manager', 'social-media-manager', 'Hire social specialists to plan calendars, grow brand engagement, and track campaign performance.', 'Instagram, LinkedIn, Facebook, Analytics, Content Strategy', 'Monthly content planning\nAudience engagement workflows\nClear monthly reporting', 4, 'active'),
(5, 'Business Development Executive', 'business-development-executive', 'Hire dedicated client-growth professionals to manage outreach, proposals, and enquiry follow-ups.', 'Lead Generation, Proposals, Client Communication, CRM', 'Structured lead pipelines\nPrompt enquiry response\nTransparent reporting', 5, 'active');

-- Seed basic location & gallery category defaults
INSERT IGNORE INTO `countries` (`id`, `name`, `code`, `phone_code`, `status`) VALUES (1, 'India', 'IN', '+91', 'active');
INSERT IGNORE INTO `states` (`id`, `country_id`, `name`, `status`) VALUES (1, 1, 'Gujarat', 'active');
INSERT IGNORE INTO `cities` (`id`, `state_id`, `name`, `status`) VALUES (1, 1, 'Ahmedabad', 'active');
INSERT IGNORE INTO `gallery_categories` (`id`, `name`, `slug`, `sort_order`, `status`) VALUES
(1, 'Culture', 'culture', 1, 'active'),
(2, 'Workshops', 'workshops', 2, 'active'),
(3, 'Training', 'training', 3, 'active');
