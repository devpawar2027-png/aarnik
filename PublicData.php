<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\Cache;

final class PublicData
{
    private static ?array $settingsCache = null;

    public static function settings(): array
    {
        if (self::$settingsCache !== null) {
            return self::$settingsCache;
        }
        $defaults = [
            'site_name' => 'Aarnik Technology',
            'site_tagline' => 'Engineering Reliable Digital Solutions for Growing Businesses',
            'website_url' => 'https://www.aarniktechnology.com/',
            'contact_email' => 'info@aarniktechnology.com',
            'contact_phone' => '+91 9586248516',
            'secondary_phone' => '',
            'contact_whatsapp' => '+91 9586248516',
            'whatsapp_default_message' => 'Hello Aarnik Technology, I would like to enquire about your services.',
            'contact_address' => 'K8 Shree Krishna Center, Navrangpura, Ahmedabad, Gujarat 380009',
            'country' => 'India',
            'google_maps_url' => 'https://www.google.com/maps/search/?api=1&query=K8+Shree+Krishna+Center+Navrangpura+Ahmedabad+Gujarat+380009',
            'google_maps_embed' => '',
            'office_hours' => 'Mon - Sat: 10:00 AM - 7:00 PM IST',
            'brand_blue' => '#2C4E84',
            'brand_red' => '#ED3237',
            'social_instagram' => 'https://www.instagram.com/aarniktechnology',
            'social_facebook' => 'https://www.facebook.com/aarniktechnology',
            'social_linkedin' => 'https://www.linkedin.com/company/aarnik-technology',
            'social_youtube' => '',
            'social_twitter' => 'https://twitter.com/aarniktech',
            'social_github' => 'https://github.com/aarniktechnology',
            'support_status_label' => 'Send us an enquiry — we respond during business hours.',
            'footer_about' => 'Aarnik Technology is a premier IT consulting and software development company based in Ahmedabad, Gujarat. We engineer high-performance web, mobile, and custom digital systems that accelerate business transformation.',
            'copyright_text' => 'Aarnik Technology. All Rights Reserved.',
        ];
        if (PublicRead::isAvailable()) {
            $rows = PublicRead::fetchAll('SELECT setting_key, setting_value FROM website_settings');
            foreach ($rows as $r) {
                $defaults[$r['setting_key']] = (string) ($r['setting_value'] ?? '');
            }
            if (PublicRead::live()) Cache::put('website_settings', $defaults);
        } else {
            $cached = Cache::get('website_settings');
            if (is_array($cached)) {
                $defaults = array_merge($defaults, $cached);
            }
        }
        self::$settingsCache = $defaults;
        return $defaults;
    }

    public static function serviceCategories(): array
    {
        if (PublicRead::isAvailable()) {
            $rows = PublicRead::fetchAll('SELECT * FROM service_categories WHERE status = "active" ORDER BY sort_order, name');
            if (PublicRead::live()) Cache::put('service_categories', $rows);
            return $rows;
        }
        return Cache::get('service_categories') ?? [];
    }

    public static function services(bool $onlyActive = true): array
    {
        if (PublicRead::isAvailable()) {
            $where = $onlyActive ? 'WHERE s.status = "active"' : '';
            $rows = PublicRead::fetchAll(
                "SELECT s.*, c.name AS category_name, c.slug AS category_slug
                 FROM services s
                 INNER JOIN service_categories c ON c.id = s.category_id
                 {$where}
                 ORDER BY s.sort_order, s.name"
            );
            if ($onlyActive) {
                if (PublicRead::live()) Cache::put('services_active', $rows);
            }
            return $rows;
        }
        return Cache::get('services_active') ?? [];
    }

    public static function groupedServices(): array
    {
        $categories = self::serviceCategories();
        $services = self::services(true);
        $grouped = [];
        foreach ($categories as $cat) {
            $grouped[$cat['slug']] = [
                'category' => $cat,
                'services' => array_values(array_filter($services, fn($s) => (int) $s['category_id'] === (int) $cat['id'])),
            ];
        }
        return $grouped;
    }

    public static function internships(): array
    {
        if (PublicRead::isAvailable()) {
            $rows = PublicRead::fetchAll(
                'SELECT i.*, c.name AS category_name
                 FROM internships i
                 LEFT JOIN internship_categories c ON c.id = i.category_id
                 WHERE i.status = "active"
                 ORDER BY i.sort_order, i.title'
            );
            if (PublicRead::live()) Cache::put('internships_active', $rows);
            return $rows;
        }
        return Cache::get('internships_active') ?? [];
    }

    public static function homepageSections(): array
    {
        $map = [];
        if (PublicRead::isAvailable()) {
            $rows = PublicRead::fetchAll('SELECT * FROM homepage_sections ORDER BY sort_order');
            foreach ($rows as $row) {
                $map[$row['section_key']] = $row;
            }
        }
        return $map;
    }

    public static function navigation(string $location): array
    {
        if (PublicRead::isAvailable()) {
            return PublicRead::fetchAll(
                'SELECT * FROM navigation_items WHERE location = ? AND status = "active" ORDER BY sort_order, id',
                [$location]
            );
        }
        return [];
    }

    public static function seo(string $pageKey, array $fallback = []): array
    {
        $base = [
            'meta_title' => $fallback['title'] ?? 'Aarnik Technology',
            'meta_description' => $fallback['description'] ?? 'Aarnik Technology builds secure web, mobile, AI/ML solutions and IT internships.',
            'meta_keywords' => '',
            'canonical_url' => '',
            'og_title' => $fallback['title'] ?? 'Aarnik Technology',
            'og_description' => $fallback['description'] ?? '',
            'og_image' => '',
            'robots' => 'index,follow',
        ];
        if (PublicRead::isAvailable()) {
            $row = PublicRead::fetchOne('SELECT * FROM seo_metadata WHERE page_key = ? LIMIT 1', [$pageKey]);
            if ($row) {
                foreach ($base as $k => $v) {
                    if (!empty($row[$k])) {
                        $base[$k] = $row[$k];
                    }
                }
            }
        }
        return $base;
    }
}
