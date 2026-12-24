<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\Cache;
use App\Core\Database;

/**
 * Dual-Mode Public Data Provider:
 *  - Database Connected Mode: queries live MySQL and reflects Admin updates immediately.
 *  - Database Unavailable Mode: falls back seamlessly to the persistent, deployment-bundled
 *    public-only snapshot at app/data/public_snapshot.php (never relies solely on Vercel's
 *    ephemeral filesystem cache).
 */
final class PublicData
{
    private static ?array $settingsCache = null;
    private static ?array $snapshotCache = null;

    private static function snapshot(): array
    {
        if (self::$snapshotCache !== null) {
            return self::$snapshotCache;
        }
        $file = APP_PATH . '/data/public_snapshot.php';
        if (is_file($file)) {
            $loaded = require $file;
            if (is_array($loaded)) {
                self::$snapshotCache = $loaded;
                return self::$snapshotCache;
            }
        }
        self::$snapshotCache = [];
        return [];
    }

    private static function snapshotTable(string $key): array
    {
        $snap = self::snapshot();
        return isset($snap[$key]) && is_array($snap[$key]) ? $snap[$key] : [];
    }

    public static function isDatabaseConnected(): bool
    {
        return Database::isAvailable();
    }

    public static function isSnapshotMode(): bool
    {
        return !Database::isAvailable();
    }

    private static function tryQueryAll(string $sql, array $params = [], ?string $cacheKey = null): ?array
    {
        if (!Database::isAvailable()) {
            return null;
        }
        try {
            $rows = Database::fetchAll($sql, $params);
            if ($cacheKey !== null) {
                Cache::put($cacheKey, $rows);
            }
            return $rows;
        } catch (\Throwable $e) {
            error_log('[PublicData Query Fallback] ' . $e->getMessage());
            return null;
        }
    }

    private static function tryQueryOne(string $sql, array $params = []): ?array
    {
        if (!Database::isAvailable()) {
            return null;
        }
        try {
            return Database::fetchOne($sql, $params);
        } catch (\Throwable $e) {
            error_log('[PublicData Query Fallback] ' . $e->getMessage());
            return null;
        }
    }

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
            'nav_internship_label' => 'Internship',
            'nav_training_label' => 'Training',
        ];

        $snapSettings = self::snapshotTable('settings');
        if (!empty($snapSettings)) {
            $defaults = array_merge($defaults, $snapSettings);
        }

        $rows = self::tryQueryAll('SELECT setting_key, setting_value FROM website_settings');
        if ($rows !== null) {
            foreach ($rows as $r) {
                $defaults[$r['setting_key']] = (string) ($r['setting_value'] ?? '');
            }
            Cache::put('website_settings', $defaults);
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
        $rows = self::tryQueryAll('SELECT * FROM service_categories WHERE status = "active" ORDER BY sort_order, name', [], 'service_categories');
        if ($rows !== null) {
            return $rows;
        }
        $cached = Cache::get('service_categories');
        if (is_array($cached) && !empty($cached)) {
            return $cached;
        }
        return self::snapshotTable('service_categories');
    }

    public static function services(bool $onlyActive = true): array
    {
        $where = $onlyActive ? 'WHERE s.status = "active"' : '';
        $rows = self::tryQueryAll(
            "SELECT s.*, c.name AS category_name, c.slug AS category_slug
             FROM services s
             INNER JOIN service_categories c ON c.id = s.category_id
             {$where}
             ORDER BY s.sort_order, s.name",
            [],
            $onlyActive ? 'services_active' : null
        );
        if ($rows !== null) {
            return $rows;
        }
        if ($onlyActive) {
            $cached = Cache::get('services_active');
            if (is_array($cached) && !empty($cached)) {
                return $cached;
            }
        }
        $snap = self::snapshotTable('services');
        return $onlyActive ? array_values(array_filter($snap, fn($r) => ($r['status'] ?? 'active') === 'active')) : $snap;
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

    public static function serviceBySlug(string $slug): ?array
    {
        if (Database::isAvailable()) {
            $row = self::tryQueryOne(
                'SELECT s.*, c.name AS category_name, c.slug AS category_slug
                 FROM services s
                 INNER JOIN service_categories c ON c.id = s.category_id
                 WHERE s.slug = ? AND s.status = "active" LIMIT 1',
                [$slug]
            );
            if ($row) {
                return $row;
            }
        }
        foreach (self::services(true) as $srv) {
            if (($srv['slug'] ?? '') === $slug) {
                return $srv;
            }
        }
        return null;
    }

    public static function serviceFeatures(int $serviceId): array
    {
        $rows = self::tryQueryAll('SELECT * FROM service_features WHERE service_id = ? ORDER BY sort_order, id', [$serviceId]);
        if ($rows !== null) {
            return $rows;
        }
        return array_values(array_filter(
            self::snapshotTable('service_features'),
            fn($r) => (int) ($r['service_id'] ?? 0) === $serviceId
        ));
    }

    public static function serviceTechnologies(int $serviceId): array
    {
        $rows = self::tryQueryAll('SELECT * FROM service_technologies WHERE service_id = ? ORDER BY sort_order, id', [$serviceId]);
        if ($rows !== null) {
            return $rows;
        }
        return array_values(array_filter(
            self::snapshotTable('service_technologies'),
            fn($r) => (int) ($r['service_id'] ?? 0) === $serviceId
        ));
    }

    public static function serviceFaqs(int $serviceId): array
    {
        $rows = self::tryQueryAll('SELECT * FROM service_faqs WHERE service_id = ? ORDER BY sort_order, id', [$serviceId]);
        if ($rows !== null) {
            return $rows;
        }
        return array_values(array_filter(
            self::snapshotTable('service_faqs'),
            fn($r) => (int) ($r['service_id'] ?? 0) === $serviceId
        ));
    }

    public static function relatedServices(int $categoryId, int $excludeId, int $limit = 4): array
    {
        $rows = self::tryQueryAll(
            'SELECT id, name, slug, short_description, icon, icon_ref, icon_type, icon_alt FROM services WHERE category_id = ? AND id != ? AND status = "active" ORDER BY sort_order LIMIT ' . $limit,
            [$categoryId, $excludeId]
        );
        if ($rows !== null) {
            return $rows;
        }
        $matches = array_values(array_filter(
            self::services(true),
            fn($r) => (int) ($r['category_id'] ?? 0) === $categoryId && (int) ($r['id'] ?? 0) !== $excludeId
        ));
        return array_slice($matches, 0, $limit);
    }

    public static function internshipCategories(): array
    {
        $rows = self::tryQueryAll('SELECT * FROM internship_categories WHERE status = "active" ORDER BY sort_order');
        return $rows !== null ? $rows : self::snapshotTable('internship_categories');
    }

    public static function internships(): array
    {
        $rows = self::tryQueryAll(
            'SELECT i.*, c.name AS category_name
             FROM internships i
             LEFT JOIN internship_categories c ON c.id = i.category_id
             WHERE i.status = "active"
             ORDER BY i.sort_order, i.title',
            [],
            'internships_active'
        );
        if ($rows !== null) {
            return $rows;
        }
        $cached = Cache::get('internships_active');
        if (is_array($cached) && !empty($cached)) {
            return $cached;
        }
        return self::snapshotTable('internships');
    }

    public static function internshipBySlug(string $slug): ?array
    {
        if (Database::isAvailable()) {
            $row = self::tryQueryOne(
                'SELECT i.*, c.name AS category_name FROM internships i LEFT JOIN internship_categories c ON c.id = i.category_id WHERE i.slug = ? AND i.status = "active" LIMIT 1',
                [$slug]
            );
            if ($row) {
                return $row;
            }
        }
        foreach (self::internships() as $item) {
            if (($item['slug'] ?? '') === $slug) {
                return $item;
            }
        }
        return null;
    }

    public static function relatedInternships(int $excludeId, int $limit = 4): array
    {
        $rows = self::tryQueryAll(
            'SELECT title, slug, duration, eligibility FROM internships WHERE id != ? AND status = "active" ORDER BY sort_order LIMIT ' . $limit,
            [$excludeId]
        );
        if ($rows !== null) {
            return $rows;
        }
        $matches = array_values(array_filter(self::internships(), fn($r) => (int) ($r['id'] ?? 0) !== $excludeId));
        return array_slice($matches, 0, $limit);
    }

    public static function trainingPrograms(): array
    {
        $rows = self::tryQueryAll('SELECT * FROM training_programs WHERE status = "active" ORDER BY sort_order, title');
        return $rows !== null ? $rows : self::snapshotTable('training_programs');
    }

    public static function trainingBySlug(string $slug): ?array
    {
        if (Database::isAvailable()) {
            $row = self::tryQueryOne('SELECT * FROM training_programs WHERE slug = ? AND status = "active" LIMIT 1', [$slug]);
            if ($row) {
                return $row;
            }
        }
        foreach (self::trainingPrograms() as $item) {
            if (($item['slug'] ?? '') === $slug) {
                return $item;
            }
        }
        return null;
    }

    public static function productCategories(): array
    {
        $rows = self::tryQueryAll('SELECT * FROM product_categories WHERE status = "active" ORDER BY sort_order');
        return $rows !== null ? $rows : self::snapshotTable('product_categories');
    }

    public static function products(): array
    {
        $rows = self::tryQueryAll(
            'SELECT p.*, c.name AS category_name, c.slug AS category_slug FROM products p LEFT JOIN product_categories c ON c.id = p.category_id WHERE p.status = "active" ORDER BY p.sort_order, p.name'
        );
        return $rows !== null ? $rows : self::snapshotTable('products');
    }

    public static function productBySlug(string $slug): ?array
    {
        if (Database::isAvailable()) {
            $row = self::tryQueryOne('SELECT p.*, c.name AS category_name FROM products p LEFT JOIN product_categories c ON c.id = p.category_id WHERE p.slug = ? AND p.status = "active" LIMIT 1', [$slug]);
            if ($row) {
                return $row;
            }
        }
        foreach (self::products() as $item) {
            if (($item['slug'] ?? '') === $slug) {
                return $item;
            }
        }
        return null;
    }

    public static function relatedProducts(int $excludeId, int $limit = 3): array
    {
        $rows = self::tryQueryAll('SELECT name, slug, short_description, is_demo FROM products WHERE id != ? AND status = "active" ORDER BY sort_order LIMIT ' . $limit, [$excludeId]);
        if ($rows !== null) {
            return $rows;
        }
        return array_slice(array_values(array_filter(self::products(), fn($r) => (int) ($r['id'] ?? 0) !== $excludeId)), 0, $limit);
    }

    public static function portfolioCategories(): array
    {
        $rows = self::tryQueryAll('SELECT * FROM portfolio_categories WHERE status = "active" ORDER BY sort_order');
        return $rows !== null ? $rows : self::snapshotTable('portfolio_categories');
    }

    public static function portfolio(int $limit = 0): array
    {
        $limitSql = $limit > 0 ? ' LIMIT ' . $limit : '';
        $rows = self::tryQueryAll(
            "SELECT p.*, c.name AS category_name, c.slug AS category_slug FROM portfolio_projects p LEFT JOIN portfolio_categories c ON c.id = p.category_id WHERE p.status = \"active\" ORDER BY p.is_featured DESC, p.sort_order, p.title{$limitSql}"
        );
        if ($rows !== null) {
            return $rows;
        }
        $snap = self::snapshotTable('portfolio_projects');
        return $limit > 0 ? array_slice($snap, 0, $limit) : $snap;
    }

    public static function portfolioBySlug(string $slug): ?array
    {
        if (Database::isAvailable()) {
            $row = self::tryQueryOne('SELECT p.*, c.name AS category_name FROM portfolio_projects p LEFT JOIN portfolio_categories c ON c.id = p.category_id WHERE p.slug = ? AND p.status = "active" LIMIT 1', [$slug]);
            if ($row) {
                return $row;
            }
        }
        foreach (self::portfolio() as $item) {
            if (($item['slug'] ?? '') === $slug) {
                return $item;
            }
        }
        return null;
    }

    public static function blogCategories(): array
    {
        $rows = self::tryQueryAll('SELECT * FROM blog_categories WHERE status = "active" ORDER BY sort_order');
        return $rows !== null ? $rows : self::snapshotTable('blog_categories');
    }

    public static function blogs(?int $limit = null): array
    {
        $limitSql = $limit !== null ? ' LIMIT ' . $limit : '';
        $rows = self::tryQueryAll(
            "SELECT b.*, c.name AS category_name, c.slug AS category_slug FROM blogs b LEFT JOIN blog_categories c ON c.id = b.category_id WHERE b.status = \"published\" ORDER BY b.published_at DESC, b.id DESC{$limitSql}"
        );
        if ($rows !== null) {
            return $rows;
        }
        $snap = self::snapshotTable('blogs');
        return $limit !== null ? array_slice($snap, 0, $limit) : $snap;
    }

    public static function blogBySlug(string $slug): ?array
    {
        if (Database::isAvailable()) {
            $row = self::tryQueryOne('SELECT b.*, c.name AS category_name FROM blogs b LEFT JOIN blog_categories c ON c.id = b.category_id WHERE b.slug = ? AND b.status = "published" LIMIT 1', [$slug]);
            if ($row) {
                return $row;
            }
        }
        foreach (self::blogs() as $item) {
            if (($item['slug'] ?? '') === $slug) {
                return $item;
            }
        }
        return null;
    }

    public static function blogTags(int $blogId): array
    {
        $rows = self::tryQueryAll(
            'SELECT t.name, t.slug FROM blog_tags t INNER JOIN blog_tag_map m ON m.tag_id = t.id WHERE m.blog_id = ?',
            [$blogId]
        );
        if ($rows !== null) {
            return $rows;
        }
        $tagMap = self::snapshotTable('blog_tag_map');
        $tags = self::snapshotTable('blog_tags');
        $tagIds = array_map(
            fn($m) => (int) ($m['tag_id'] ?? 0),
            array_filter($tagMap, fn($m) => (int) ($m['blog_id'] ?? 0) === $blogId)
        );
        return array_values(array_filter($tags, fn($t) => in_array((int) ($t['id'] ?? 0), $tagIds, true)));
    }

    public static function recentBlogs(int $excludeId, int $limit = 4): array
    {
        $rows = self::tryQueryAll(
            'SELECT title, slug, published_at FROM blogs WHERE id != ? AND status = "published" ORDER BY published_at DESC LIMIT ' . $limit,
            [$excludeId]
        );
        if ($rows !== null) {
            return $rows;
        }
        return array_slice(array_values(array_filter(self::blogs(), fn($r) => (int) ($r['id'] ?? 0) !== $excludeId)), 0, $limit);
    }

    public static function technologies(?int $limit = null): array
    {
        $limitSql = $limit !== null ? ' LIMIT ' . $limit : '';
        $rows = self::tryQueryAll("SELECT * FROM technologies WHERE status = \"active\" ORDER BY category, sort_order{$limitSql}");
        if ($rows !== null) {
            return $rows;
        }
        $snap = self::snapshotTable('technologies');
        return $limit !== null ? array_slice($snap, 0, $limit) : $snap;
    }

    public static function infrastructure(): array
    {
        $rows = self::tryQueryAll('SELECT * FROM infrastructure WHERE status = "active" ORDER BY sort_order');
        return $rows !== null ? $rows : self::snapshotTable('infrastructure');
    }

    public static function engagementModels(): array
    {
        $rows = self::tryQueryAll('SELECT * FROM engagement_models WHERE status = "active" ORDER BY sort_order');
        return $rows !== null ? $rows : self::snapshotTable('engagement_models');
    }

    public static function clients(?int $limit = null): array
    {
        $limitSql = $limit !== null ? ' LIMIT ' . $limit : '';
        $rows = self::tryQueryAll("SELECT * FROM clients WHERE status = \"active\" ORDER BY sort_order{$limitSql}");
        if ($rows !== null) {
            return $rows;
        }
        $snap = self::snapshotTable('clients');
        return $limit !== null ? array_slice($snap, 0, $limit) : $snap;
    }

    public static function testimonials(?int $limit = null): array
    {
        $limitSql = $limit !== null ? ' LIMIT ' . $limit : '';
        $rows = self::tryQueryAll("SELECT * FROM testimonials WHERE status = \"approved\" ORDER BY sort_order{$limitSql}");
        if ($rows !== null) {
            return $rows;
        }
        $snap = self::snapshotTable('testimonials');
        return $limit !== null ? array_slice($snap, 0, $limit) : $snap;
    }

    public static function team(?int $limit = null): array
    {
        $limitSql = $limit !== null ? ' LIMIT ' . $limit : '';
        $rows = self::tryQueryAll("SELECT * FROM team_members WHERE status = \"active\" ORDER BY sort_order{$limitSql}");
        if ($rows !== null) {
            return $rows;
        }
        $snap = self::snapshotTable('team_members');
        return $limit !== null ? array_slice($snap, 0, $limit) : $snap;
    }

    public static function gallery(?int $limit = null): array
    {
        $limitSql = $limit !== null ? ' LIMIT ' . $limit : '';
        $rows = self::tryQueryAll("SELECT * FROM company_gallery WHERE status = \"active\" ORDER BY sort_order, event_date DESC{$limitSql}");
        if ($rows !== null) {
            return $rows;
        }
        $snap = self::snapshotTable('company_gallery');
        return $limit !== null ? array_slice($snap, 0, $limit) : $snap;
    }

    public static function apps(): array
    {
        $rows = self::tryQueryAll('SELECT * FROM company_apps WHERE status = "active" ORDER BY sort_order');
        return $rows !== null ? $rows : self::snapshotTable('company_apps');
    }

    public static function jobs(): array
    {
        $rows = self::tryQueryAll('SELECT * FROM jobs WHERE status = "active" ORDER BY sort_order, id DESC');
        return $rows !== null ? $rows : self::snapshotTable('jobs');
    }

    public static function jobBySlug(string $slug): ?array
    {
        if (Database::isAvailable()) {
            $row = self::tryQueryOne('SELECT * FROM jobs WHERE slug = ? AND status = "active" LIMIT 1', [$slug]);
            if ($row) {
                return $row;
            }
        }
        foreach (self::jobs() as $item) {
            if (($item['slug'] ?? '') === $slug) {
                return $item;
            }
        }
        return null;
    }

    public static function faqs(): array
    {
        $rows = self::tryQueryAll('SELECT * FROM faqs WHERE status = "active" ORDER BY sort_order, id');
        return $rows !== null ? $rows : self::snapshotTable('faqs');
    }

    public static function workshops(): array
    {
        $rows = self::tryQueryAll('SELECT * FROM workshops WHERE status = "active" ORDER BY sort_order, event_date DESC');
        return $rows !== null ? $rows : self::snapshotTable('workshops');
    }

    public static function hireRoleBySlug(string $slug): ?array
    {
        if (Database::isAvailable()) {
            $row = self::tryQueryOne('SELECT * FROM hire_roles WHERE slug = ? AND status = "active" LIMIT 1', [$slug]);
            if ($row) {
                return $row;
            }
        }
        foreach (self::snapshotTable('hire_roles') as $item) {
            if (($item['slug'] ?? '') === $slug) {
                return $item;
            }
        }
        return null;
    }

    public static function pageBySlug(string $slug): ?array
    {
        if (Database::isAvailable()) {
            $row = self::tryQueryOne('SELECT * FROM pages WHERE slug = ? AND status = "active" LIMIT 1', [$slug]);
            if ($row) {
                return $row;
            }
        }
        $pages = self::snapshotTable('pages');
        return isset($pages[$slug]) && is_array($pages[$slug]) ? $pages[$slug] : null;
    }

    public static function heroSlides(): array
    {
        $rows = self::tryQueryAll('SELECT * FROM hero_slides WHERE status = "active" ORDER BY sort_order, id');
        return ($rows !== null && !empty($rows)) ? $rows : self::snapshotTable('hero_slides');
    }

    public static function counters(int $limit = 4): array
    {
        $rows = self::tryQueryAll('SELECT label, value_text, icon FROM counters WHERE status = "active" ORDER BY sort_order, id LIMIT ' . $limit);
        return $rows !== null ? $rows : [];
    }

    public static function homepageSections(): array
    {
        $rows = self::tryQueryAll('SELECT * FROM homepage_sections ORDER BY sort_order');
        if ($rows !== null) {
            $map = [];
            foreach ($rows as $row) {
                $map[$row['section_key']] = $row;
            }
            return $map;
        }
        return self::snapshotTable('homepage_sections');
    }

    public static function navigation(string $location): array
    {
        $rows = self::tryQueryAll(
            'SELECT * FROM navigation_items WHERE location = ? AND status = "active" ORDER BY sort_order, id',
            [$location]
        );
        if ($rows !== null) {
            return $rows;
        }
        return array_values(array_filter(
            self::snapshotTable('navigation_items'),
            fn($r) => ($r['location'] ?? '') === $location && ($r['status'] ?? 'active') === 'active'
        ));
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
        $row = self::tryQueryOne('SELECT * FROM seo_metadata WHERE page_key = ? LIMIT 1', [$pageKey]);
        if (!$row) {
            $snapSeo = self::snapshotTable('seo_metadata');
            $row = $snapSeo[$pageKey] ?? null;
        }
        if (is_array($row)) {
            foreach ($base as $k => $v) {
                if (!empty($row[$k])) {
                    $base[$k] = $row[$k];
                }
            }
        }
        return $base;
    }
}
