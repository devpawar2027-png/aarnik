-- Non-destructive migration 005: Meta Details + Internship 5 sections
-- Safe to run multiple times on MariaDB/XAMPP.

ALTER TABLE `internships`
  ADD COLUMN IF NOT EXISTS `meta_author` VARCHAR(120) NULL DEFAULT 'Aarnik Technology',
  ADD COLUMN IF NOT EXISTS `meta_keywords` TEXT NULL,
  ADD COLUMN IF NOT EXISTS `section_4` LONGTEXT NULL,
  ADD COLUMN IF NOT EXISTS `section_5` LONGTEXT NULL;

ALTER TABLE `services`
  ADD COLUMN IF NOT EXISTS `meta_author` VARCHAR(120) NULL DEFAULT 'Aarnik Technology',
  ADD COLUMN IF NOT EXISTS `meta_keywords` TEXT NULL;

ALTER TABLE `service_categories`
  ADD COLUMN IF NOT EXISTS `meta_title` VARCHAR(190) NULL,
  ADD COLUMN IF NOT EXISTS `meta_author` VARCHAR(120) NULL DEFAULT 'Aarnik Technology',
  ADD COLUMN IF NOT EXISTS `meta_keywords` TEXT NULL,
  ADD COLUMN IF NOT EXISTS `meta_description` TEXT NULL;

ALTER TABLE `internship_categories`
  ADD COLUMN IF NOT EXISTS `meta_title` VARCHAR(190) NULL,
  ADD COLUMN IF NOT EXISTS `meta_author` VARCHAR(120) NULL DEFAULT 'Aarnik Technology',
  ADD COLUMN IF NOT EXISTS `meta_keywords` TEXT NULL,
  ADD COLUMN IF NOT EXISTS `meta_description` TEXT NULL;

ALTER TABLE `products`
  ADD COLUMN IF NOT EXISTS `meta_title` VARCHAR(190) NULL,
  ADD COLUMN IF NOT EXISTS `meta_author` VARCHAR(120) NULL DEFAULT 'Aarnik Technology',
  ADD COLUMN IF NOT EXISTS `meta_keywords` TEXT NULL,
  ADD COLUMN IF NOT EXISTS `meta_description` TEXT NULL;

ALTER TABLE `portfolio_projects`
  ADD COLUMN IF NOT EXISTS `meta_title` VARCHAR(190) NULL,
  ADD COLUMN IF NOT EXISTS `meta_author` VARCHAR(120) NULL DEFAULT 'Aarnik Technology',
  ADD COLUMN IF NOT EXISTS `meta_keywords` TEXT NULL,
  ADD COLUMN IF NOT EXISTS `meta_description` TEXT NULL;

ALTER TABLE `blogs`
  ADD COLUMN IF NOT EXISTS `meta_author` VARCHAR(120) NULL DEFAULT 'Aarnik Technology',
  ADD COLUMN IF NOT EXISTS `meta_keywords` TEXT NULL;

ALTER TABLE `pages`
  ADD COLUMN IF NOT EXISTS `meta_title` VARCHAR(190) NULL,
  ADD COLUMN IF NOT EXISTS `meta_author` VARCHAR(120) NULL DEFAULT 'Aarnik Technology',
  ADD COLUMN IF NOT EXISTS `meta_keywords` TEXT NULL,
  ADD COLUMN IF NOT EXISTS `meta_description` TEXT NULL;
