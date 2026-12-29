-- Non-destructive migration 007: Ensure 5 rich-text sections across all core content modules
-- Safe to run multiple times on MariaDB/XAMPP.

ALTER TABLE `products`
  ADD COLUMN IF NOT EXISTS `section_4` LONGTEXT NULL,
  ADD COLUMN IF NOT EXISTS `section_5` LONGTEXT NULL;

ALTER TABLE `portfolio_projects`
  ADD COLUMN IF NOT EXISTS `section_5` LONGTEXT NULL;

ALTER TABLE `blogs`
  ADD COLUMN IF NOT EXISTS `section_2` LONGTEXT NULL,
  ADD COLUMN IF NOT EXISTS `section_3` LONGTEXT NULL,
  ADD COLUMN IF NOT EXISTS `section_4` LONGTEXT NULL,
  ADD COLUMN IF NOT EXISTS `section_5` LONGTEXT NULL;

ALTER TABLE `pages`
  ADD COLUMN IF NOT EXISTS `section_2` LONGTEXT NULL,
  ADD COLUMN IF NOT EXISTS `section_3` LONGTEXT NULL,
  ADD COLUMN IF NOT EXISTS `section_4` LONGTEXT NULL,
  ADD COLUMN IF NOT EXISTS `section_5` LONGTEXT NULL;
