-- Aarnik Technology Incremental Migration 002
-- Official Verified Business Information & Social Media Links (copied from user's Next.js repo lib/data.ts)
-- SAFE: Preserves all existing records, admin_users, services, icons, and pages.

USE `aarnik_php_db`;

-- Update official contact info
UPDATE `website_settings` SET `setting_value` = 'info@aarniktechnology.com'
  WHERE `setting_key` = 'contact_email' AND (`setting_value` LIKE '%.example%' OR `setting_value` = '' OR `setting_value` IS NULL);

UPDATE `website_settings` SET `setting_value` = '+91 95862 48516'
  WHERE `setting_key` = 'contact_phone' AND (`setting_value` LIKE '%0000 0000%' OR `setting_value` = '' OR `setting_value` IS NULL);

UPDATE `website_settings` SET `setting_value` = '+91 95862 48516'
  WHERE `setting_key` = 'contact_whatsapp' AND (`setting_value` LIKE '%00000%' OR `setting_value` = '' OR `setting_value` IS NULL);

UPDATE `website_settings` SET `setting_value` = 'K8 Shree Krishna Center, Navrangpura, Ahmedabad, Gujarat 380009'
  WHERE `setting_key` = 'contact_address' AND (`setting_value` LIKE '%Update in Admin%' OR `setting_value` = '' OR `setting_value` IS NULL);

-- Add additional business & social settings keys (idempotent)
INSERT IGNORE INTO `website_settings` (`setting_key`, `setting_group`, `setting_label`, `setting_value`, `field_type`, `sort_order`) VALUES
('secondary_phone', 'contact', 'Secondary Phone Number', '', 'text', 12),
('country', 'contact', 'Country', 'India', 'text', 14),
('website_url', 'general', 'Official Website URL', 'https://www.aarniktechnology.com/', 'url', 4),
('google_maps_url', 'contact', 'Google Maps Directions URL', 'https://www.google.com/maps/search/?api=1&query=K8+Shree+Krishna+Center+Navrangpura+Ahmedabad+Gujarat+380009', 'url', 15),
('social_instagram', 'social', 'Instagram URL', 'https://www.instagram.com/aarniktechnology', 'url', 30),
('social_facebook', 'social', 'Facebook URL', 'https://www.facebook.com/aarniktechnology', 'url', 31),
('social_linkedin', 'social', 'LinkedIn URL', 'https://www.linkedin.com/company/aarnik-technology', 'url', 32),
('social_youtube', 'social', 'YouTube URL', '', 'url', 33),
('social_twitter', 'social', 'X / Twitter URL', 'https://twitter.com/aarniktech', 'url', 34),
('social_github', 'social', 'GitHub URL', 'https://github.com/aarniktechnology', 'url', 35);

-- Fill empty social URLs with verified links from user's Next.js repo
UPDATE `website_settings` SET `setting_value` = 'https://www.instagram.com/aarniktechnology' WHERE `setting_key` = 'social_instagram' AND (`setting_value` = '' OR `setting_value` IS NULL);
UPDATE `website_settings` SET `setting_value` = 'https://www.facebook.com/aarniktechnology'  WHERE `setting_key` = 'social_facebook'  AND (`setting_value` = '' OR `setting_value` IS NULL);
UPDATE `website_settings` SET `setting_value` = 'https://www.linkedin.com/company/aarnik-technology' WHERE `setting_key` = 'social_linkedin' AND (`setting_value` = '' OR `setting_value` IS NULL);
UPDATE `website_settings` SET `setting_value` = 'https://twitter.com/aarniktech' WHERE `setting_key` = 'social_twitter' AND (`setting_value` = '' OR `setting_value` IS NULL);
UPDATE `website_settings` SET `setting_value` = 'https://github.com/aarniktechnology' WHERE `setting_key` = 'social_github' AND (`setting_value` = '' OR `setting_value` IS NULL);
