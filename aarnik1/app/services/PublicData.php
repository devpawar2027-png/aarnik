<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\Cache;
use App\Core\Database;

final class PublicData
{
    private static ?array $settingsCache = null;

    /**
     * Unified hybrid fetch helper for active/published public records:
     *   1. Live MySQL (highest priority — refreshes persistent cache if writable)
     *   2. Persistent cache (if present & valid)
     *   3. Bundled read-only public snapshot (storage/fallback/public_catalog.json)
     *   4. Safe empty array fallback
     */
    private static function fetchHybrid(string $cacheKey, string $bundledKey, callable $dbFetcher): array
    {
        if (Database::isAvailable()) {
            try {
                $rows = $dbFetcher();
                if (is_array($rows)) {
                    Cache::put($cacheKey, $rows);
                    return $rows;
                }
            } catch (\Throwable $e) {
                error_log("[PublicData:{$cacheKey}] " . $e->getMessage());
            }
        }
        $fallback = Cache::getWithFallback($cacheKey, $bundledKey);
        return is_array($fallback) ? $fallback : [];
    }

    /**
     * Reset per-request memoized state (helpful after reconnection/tests).
     */
    public static function resetRequestCache(): void
    {
        self::$settingsCache = null;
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
            'support_status_label' => 'Send us an enquiry — we respond during business hours.',
            'footer_about' => 'Aarnik Technology is a premier IT consulting and software development company based in Ahmedabad, Gujarat. We engineer high-performance web, mobile, and custom digital systems that accelerate business transformation.',
            'copyright_text' => 'Aarnik Technology. All Rights Reserved.',
        ];
        if (Database::isAvailable()) {
            try {
                $rows = Database::fetchAll('SELECT setting_key, setting_value FROM website_settings');
                foreach ($rows as $r) {
                    $defaults[$r['setting_key']] = (string) ($r['setting_value'] ?? '');
                }
                Cache::put('website_settings', $defaults);
            } catch (\Throwable $e) {
                error_log('[PublicData:settings] ' . $e->getMessage());
            }
        } else {
            $fallback = Cache::getWithFallback('website_settings', 'website_settings');
            if (is_array($fallback)) {
                foreach ($fallback as $k => $v) {
                    if ($v !== null) {
                        $defaults[$k] = (string) $v;
                    }
                }
            }
        }
        self::$settingsCache = $defaults;
        return $defaults;
    }

    public static function homepageSections(): array
    {
        $rows = self::fetchHybrid(
            'homepage_sections',
            'homepage_sections',
            fn() => Database::fetchAll('SELECT * FROM homepage_sections ORDER BY sort_order')
        );
        $map = [];
        foreach ($rows as $row) {
            if (!empty($row['section_key'])) {
                $map[$row['section_key']] = $row;
            }
        }
        return $map;
    }

    public static function heroSlides(): array
    {
        return self::fetchHybrid(
            'hero_slides_active',
            'hero_slides',
            fn() => Database::fetchAll('SELECT * FROM hero_slides WHERE status = "active" ORDER BY sort_order, id')
        );
    }

    public static function pages(): array
    {
        return self::fetchHybrid(
            'pages_active',
            'pages',
            fn() => Database::fetchAll('SELECT * FROM pages WHERE status = "active" ORDER BY sort_order, id')
        );
    }

    public static function page(string $slug): ?array
    {
        if (Database::isAvailable()) {
            try {
                $row = Database::fetchOne('SELECT * FROM pages WHERE slug = ? AND status = "active" LIMIT 1', [$slug]);
                if ($row) {
                    return $row;
                }
            } catch (\Throwable) {
            }
        }
        foreach (self::pages() as $p) {
            if (($p['slug'] ?? '') === $slug && ($p['status'] ?? 'active') === 'active') {
                return $p;
            }
        }
        return null;
    }

    public static function serviceCategories(): array
    {
        return self::fetchHybrid(
            'service_categories',
            'service_categories',
            fn() => Database::fetchAll('SELECT * FROM service_categories WHERE status = "active" ORDER BY sort_order, name')
        );
    }

    public static function services(bool $onlyActive = true): array
    {
        if ($onlyActive) {
            return self::fetchHybrid(
                'services_active',
                'services',
                fn() => Database::fetchAll(
                    'SELECT s.*, c.name AS category_name, c.slug AS category_slug
                     FROM services s
                     INNER JOIN service_categories c ON c.id = s.category_id
                     WHERE s.status = "active"
                     ORDER BY s.sort_order, s.name'
                )
            );
        }
        if (Database::isAvailable()) {
            return Database::fetchAll(
                'SELECT s.*, c.name AS category_name, c.slug AS category_slug
                 FROM services s
                 INNER JOIN service_categories c ON c.id = s.category_id
                 ORDER BY s.sort_order, s.name'
            );
        }
        return Cache::getWithFallback('services_active', 'services') ?? [];
    }

    public static function serviceBySlug(string $slug): ?array
    {
        if (Database::isAvailable()) {
            try {
                $row = Database::fetchOne(
                    'SELECT s.*, c.name AS category_name, c.slug AS category_slug
                     FROM services s
                     INNER JOIN service_categories c ON c.id = s.category_id
                     WHERE s.slug = ? AND s.status = "active" LIMIT 1',
                    [$slug]
                );
                if ($row) {
                    return $row;
                }
            } catch (\Throwable) {
            }
        }
        foreach (self::services(true) as $s) {
            if (($s['slug'] ?? '') === $slug) {
                return $s;
            }
        }
        return null;
    }

    public static function serviceFeatures(int $serviceId): array
    {
        if (Database::isAvailable()) {
            try {
                return Database::fetchAll('SELECT * FROM service_features WHERE service_id = ? ORDER BY sort_order, id', [$serviceId]);
            } catch (\Throwable) {
            }
        }
        $all = Cache::getWithFallback('service_features_all', 'service_features') ?? [];
        return array_values(array_filter($all, fn($r) => (int) ($r['service_id'] ?? 0) === $serviceId));
    }

    public static function serviceTechnologies(int $serviceId): array
    {
        if (Database::isAvailable()) {
            try {
                return Database::fetchAll('SELECT * FROM service_technologies WHERE service_id = ? ORDER BY sort_order, id', [$serviceId]);
            } catch (\Throwable) {
            }
        }
        $all = Cache::getWithFallback('service_technologies_all', 'service_technologies') ?? [];
        return array_values(array_filter($all, fn($r) => (int) ($r['service_id'] ?? 0) === $serviceId));
    }

    public static function serviceFaqs(int $serviceId): array
    {
        if (Database::isAvailable()) {
            try {
                return Database::fetchAll('SELECT * FROM service_faqs WHERE service_id = ? ORDER BY sort_order, id', [$serviceId]);
            } catch (\Throwable) {
            }
        }
        $all = Cache::getWithFallback('service_faqs_all', 'service_faqs') ?? [];
        return array_values(array_filter($all, fn($r) => (int) ($r['service_id'] ?? 0) === $serviceId));
    }

    public static function relatedServices(int $categoryId, int $excludeId, int $limit = 4): array
    {
        if (Database::isAvailable()) {
            try {
                return Database::fetchAll(
                    'SELECT id, name, slug, short_description, icon, icon_type, icon_ref, icon_alt FROM services WHERE category_id = ? AND id != ? AND status = "active" ORDER BY sort_order LIMIT ' . (int) $limit,
                    [$categoryId, $excludeId]
                );
            } catch (\Throwable) {
            }
        }
        $list = array_values(array_filter(
            self::services(true),
            fn($s) => (int) ($s['category_id'] ?? 0) === $categoryId && (int) ($s['id'] ?? 0) !== $excludeId
        ));
        return array_slice($list, 0, $limit);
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

    public static function internshipCategories(): array
    {
        return self::fetchHybrid(
            'internship_categories',
            'internship_categories',
            fn() => Database::fetchAll('SELECT * FROM internship_categories WHERE status = "active" ORDER BY sort_order')
        );
    }

    public static function internships(): array
    {
        return self::fetchHybrid(
            'internships_active',
            'internships',
            fn() => Database::fetchAll(
                'SELECT i.*, c.name AS category_name
                 FROM internships i
                 LEFT JOIN internship_categories c ON c.id = i.category_id
                 WHERE i.status = "active"
                 ORDER BY i.sort_order, i.title'
            )
        );
    }

    public static function internshipBySlug(string $slug): ?array
    {
        if (Database::isAvailable()) {
            try {
                $row = Database::fetchOne(
                    'SELECT i.*, c.name AS category_name FROM internships i LEFT JOIN internship_categories c ON c.id = i.category_id WHERE i.slug = ? AND i.status = "active" LIMIT 1',
                    [$slug]
                );
                if ($row) {
                    return $row;
                }
            } catch (\Throwable) {
            }
        }
        foreach (self::internships() as $i) {
            if (($i['slug'] ?? '') === $slug) {
                return $i;
            }
        }
        return null;
    }

    public static function relatedInternships(int $excludeId, int $limit = 4): array
    {
        if (Database::isAvailable()) {
            try {
                return Database::fetchAll('SELECT title, slug, duration, eligibility FROM internships WHERE id != ? AND status = "active" ORDER BY sort_order LIMIT ' . (int) $limit, [$excludeId]);
            } catch (\Throwable) {
            }
        }
        $list = array_values(array_filter(self::internships(), fn($i) => (int) ($i['id'] ?? 0) !== $excludeId));
        return array_slice($list, 0, $limit);
    }

    public static function trainingPrograms(): array
    {
        return self::fetchHybrid(
            'training_programs_active',
            'training_programs',
            fn() => Database::fetchAll('SELECT * FROM training_programs WHERE status = "active" ORDER BY sort_order, title')
        );
    }

    public static function trainingBySlug(string $slug): ?array
    {
        if (Database::isAvailable()) {
            try {
                $row = Database::fetchOne('SELECT * FROM training_programs WHERE slug = ? AND status = "active" LIMIT 1', [$slug]);
                if ($row) {
                    return $row;
                }
            } catch (\Throwable) {
            }
        }
        foreach (self::trainingPrograms() as $t) {
            if (($t['slug'] ?? '') === $slug) {
                return $t;
            }
        }
        return null;
    }

    public static function productCategories(): array
    {
        return self::fetchHybrid(
            'product_categories',
            'product_categories',
            fn() => Database::fetchAll('SELECT * FROM product_categories WHERE status = "active" ORDER BY sort_order')
        );
    }

    public static function products(): array
    {
        return self::fetchHybrid(
            'products_active',
            'products',
            fn() => Database::fetchAll(
                'SELECT p.*, c.name AS category_name, c.slug AS category_slug
                 FROM products p
                 LEFT JOIN product_categories c ON c.id = p.category_id
                 WHERE p.status = "active"
                 ORDER BY p.sort_order, p.name'
            )
        );
    }

    public static function productBySlug(string $slug): ?array
    {
        if (Database::isAvailable()) {
            try {
                $row = Database::fetchOne('SELECT p.*, c.name AS category_name FROM products p LEFT JOIN product_categories c ON c.id = p.category_id WHERE p.slug = ? AND p.status = "active" LIMIT 1', [$slug]);
                if ($row) {
                    return $row;
                }
            } catch (\Throwable) {
            }
        }
        foreach (self::products() as $p) {
            if (($p['slug'] ?? '') === $slug) {
                return $p;
            }
        }
        return null;
    }

    public static function relatedProducts(int $excludeId, int $limit = 3): array
    {
        $list = array_values(array_filter(self::products(), fn($p) => (int) ($p['id'] ?? 0) !== $excludeId));
        return array_slice($list, 0, $limit);
    }

    public static function portfolioCategories(): array
    {
        return self::fetchHybrid(
            'portfolio_categories',
            'portfolio_categories',
            fn() => Database::fetchAll('SELECT * FROM portfolio_categories WHERE status = "active" ORDER BY sort_order')
        );
    }

    public static function portfolio(): array
    {
        return self::fetchHybrid(
            'portfolio_active',
            'portfolio_projects',
            fn() => Database::fetchAll(
                'SELECT p.*, c.name AS category_name, c.slug AS category_slug
                 FROM portfolio_projects p
                 LEFT JOIN portfolio_categories c ON c.id = p.category_id
                 WHERE p.status = "active"
                 ORDER BY p.is_featured DESC, p.sort_order, p.title'
            )
        );
    }

    public static function portfolioBySlug(string $slug): ?array
    {
        if (Database::isAvailable()) {
            try {
                $row = Database::fetchOne('SELECT p.*, c.name AS category_name FROM portfolio_projects p LEFT JOIN portfolio_categories c ON c.id = p.category_id WHERE p.slug = ? AND p.status = "active" LIMIT 1', [$slug]);
                if ($row) {
                    return $row;
                }
            } catch (\Throwable) {
            }
        }
        foreach (self::portfolio() as $p) {
            if (($p['slug'] ?? '') === $slug) {
                return $p;
            }
        }
        return null;
    }

    public static function blogCategories(): array
    {
        return self::fetchHybrid(
            'blog_categories',
            'blog_categories',
            fn() => Database::fetchAll('SELECT * FROM blog_categories WHERE status = "active" ORDER BY sort_order')
        );
    }

    public static function blogs(): array
    {
        return self::fetchHybrid(
            'blogs_published',
            'blogs',
            fn() => Database::fetchAll(
                'SELECT b.*, c.name AS category_name, c.slug AS category_slug
                 FROM blogs b
                 LEFT JOIN blog_categories c ON c.id = b.category_id
                 WHERE b.status = "published"
                 ORDER BY b.published_at DESC, b.id DESC'
            )
        );
    }

    public static function blogBySlug(string $slug): ?array
    {
        if (Database::isAvailable()) {
            try {
                $row = Database::fetchOne('SELECT b.*, c.name AS category_name FROM blogs b LEFT JOIN blog_categories c ON c.id = b.category_id WHERE b.slug = ? AND b.status = "published" LIMIT 1', [$slug]);
                if ($row) {
                    return $row;
                }
            } catch (\Throwable) {
            }
        }
        foreach (self::blogs() as $b) {
            if (($b['slug'] ?? '') === $slug) {
                return $b;
            }
        }
        return null;
    }

    public static function blogTags(int $blogId): array
    {
        if (Database::isAvailable()) {
            try {
                return Database::fetchAll('SELECT t.name, t.slug FROM blog_tags t INNER JOIN blog_tag_map m ON m.tag_id = t.id WHERE m.blog_id = ?', [$blogId]);
            } catch (\Throwable) {
            }
        }
        $tags = Cache::getWithFallback('blog_tags_all', 'blog_tags') ?? [];
        $map = Cache::getWithFallback('blog_tag_map_all', 'blog_tag_map') ?? [];
        $ids = array_column(array_filter($map, fn($m) => (int) ($m['blog_id'] ?? 0) === $blogId), 'tag_id');
        return array_values(array_filter($tags, fn($t) => in_array((int) ($t['id'] ?? 0), array_map('intval', $ids), true)));
    }

    public static function recentBlogs(int $excludeId, int $limit = 4): array
    {
        $list = array_values(array_filter(self::blogs(), fn($b) => (int) ($b['id'] ?? 0) !== $excludeId));
        return array_slice($list, 0, $limit);
    }

    public static function infrastructure(): array
    {
        return self::fetchHybrid(
            'infrastructure_active',
            'infrastructure',
            fn() => Database::fetchAll('SELECT * FROM infrastructure WHERE status = "active" ORDER BY sort_order')
        );
    }

    public static function engagementModels(): array
    {
        return self::fetchHybrid(
            'engagement_models_active',
            'engagement_models',
            fn() => Database::fetchAll('SELECT * FROM engagement_models WHERE status = "active" ORDER BY sort_order')
        );
    }

    public static function clients(): array
    {
        return self::fetchHybrid(
            'clients_active',
            'clients',
            fn() => Database::fetchAll('SELECT * FROM clients WHERE status = "active" ORDER BY sort_order')
        );
    }

    public static function technologies(): array
    {
        return self::fetchHybrid(
            'technologies_active',
            'technologies',
            fn() => Database::fetchAll('SELECT * FROM technologies WHERE status = "active" ORDER BY category, sort_order')
        );
    }

    public static function testimonials(): array
    {
        return self::fetchHybrid(
            'testimonials_approved',
            'testimonials',
            fn() => Database::fetchAll('SELECT * FROM testimonials WHERE status = "approved" ORDER BY sort_order')
        );
    }

    public static function team(): array
    {
        return self::fetchHybrid(
            'team_active',
            'team_members',
            fn() => Database::fetchAll('SELECT * FROM team_members WHERE status = "active" ORDER BY sort_order')
        );
    }

    public static function gallery(): array
    {
        return self::fetchHybrid(
            'gallery_active',
            'company_gallery',
            fn() => Database::fetchAll('SELECT * FROM company_gallery WHERE status = "active" ORDER BY sort_order, event_date DESC')
        );
    }

    public static function apps(): array
    {
        return self::fetchHybrid(
            'apps_active',
            'company_apps',
            fn() => Database::fetchAll('SELECT * FROM company_apps WHERE status = "active" ORDER BY sort_order')
        );
    }

    public static function jobs(): array
    {
        return self::fetchHybrid(
            'jobs_active',
            'jobs',
            fn() => Database::fetchAll('SELECT * FROM jobs WHERE status = "active" ORDER BY sort_order, id DESC')
        );
    }

    public static function jobBySlug(string $slug): ?array
    {
        if (Database::isAvailable()) {
            try {
                $row = Database::fetchOne('SELECT * FROM jobs WHERE slug = ? AND status = "active" LIMIT 1', [$slug]);
                if ($row) {
                    return $row;
                }
            } catch (\Throwable) {
            }
        }
        foreach (self::jobs() as $j) {
            if (($j['slug'] ?? '') === $slug) {
                return $j;
            }
        }
        return null;
    }

    public static function faqs(): array
    {
        return self::fetchHybrid(
            'faqs_active',
            'faqs',
            fn() => Database::fetchAll('SELECT * FROM faqs WHERE status = "active" ORDER BY sort_order, id')
        );
    }

    public static function workshops(): array
    {
        return self::fetchHybrid(
            'workshops_active',
            'workshops',
            fn() => Database::fetchAll('SELECT * FROM workshops WHERE status = "active" ORDER BY sort_order, event_date DESC')
        );
    }

    public static function hireRoles(): array
    {
        return self::fetchHybrid(
            'hire_roles_active',
            'hire_roles',
            fn() => Database::fetchAll('SELECT * FROM hire_roles WHERE status = "active" ORDER BY sort_order, id')
        );
    }

    public static function hireRoleBySlug(string $slug): ?array
    {
        if (Database::isAvailable()) {
            try {
                $row = Database::fetchOne('SELECT * FROM hire_roles WHERE slug = ? AND status = "active" LIMIT 1', [$slug]);
                if ($row) {
                    return $row;
                }
            } catch (\Throwable) {
            }
        }
        foreach (self::hireRoles() as $r) {
            if (($r['slug'] ?? '') === $slug) {
                return $r;
            }
        }
        return null;
    }

    public static function counters(): array
    {
        return self::fetchHybrid(
            'counters_active',
            'counters',
            fn() => Database::fetchAll('SELECT label, value_text, icon FROM counters WHERE status = "active" ORDER BY sort_order LIMIT 4')
        );
    }

    public static function navigation(string $location): array
    {
        $rows = self::fetchHybrid(
            'navigation_items',
            'navigation_items',
            fn() => Database::fetchAll('SELECT * FROM navigation_items WHERE status = "active" ORDER BY sort_order, id')
        );
        return array_values(array_filter($rows, fn($r) => ($r['location'] ?? '') === $location));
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
        if (Database::isAvailable()) {
            try {
                $row = Database::fetchOne('SELECT * FROM seo_metadata WHERE page_key = ? LIMIT 1', [$pageKey]);
                if ($row) {
                    foreach ($base as $k => $v) {
                        if (!empty($row[$k])) {
                            $base[$k] = $row[$k];
                        }
                    }
                    return $base;
                }
            } catch (\Throwable) {
            }
        }
        $rows = Cache::getWithFallback('seo_metadata_all', 'seo_metadata') ?? [];
        foreach ($rows as $row) {
            if (($row['page_key'] ?? '') === $pageKey) {
                foreach ($base as $k => $v) {
                    if (!empty($row[$k])) {
                        $base[$k] = $row[$k];
                    }
                }
                break;
            }
        }
        return $base;
    }

    /**
     * Refresh persistent public cache from live MySQL (safe public-only tables).
     * Never writes private tables, admin accounts, passwords, enquiries, or resumes.
     */
    public static function refreshCatalogCache(): void
    {
        if (!Database::isAvailable() || !Cache::isWritable()) {
            return;
        }
        self::resetRequestCache();
        self::settings();
        self::homepageSections();
        self::heroSlides();
        self::pages();
        self::serviceCategories();
        self::services(true);
        self::internshipCategories();
        self::internships();
        self::trainingPrograms();
        self::productCategories();
        self::products();
        self::portfolioCategories();
        self::portfolio();
        self::blogCategories();
        self::blogs();
        self::infrastructure();
        self::engagementModels();
        self::clients();
        self::technologies();
        self::testimonials();
        self::team();
        self::gallery();
        self::apps();
        self::jobs();
        self::faqs();
        self::workshops();
        self::hireRoles();
        self::counters();
        try {
            Cache::put('service_features_all', Database::fetchAll('SELECT * FROM service_features ORDER BY sort_order, id'));
            Cache::put('service_technologies_all', Database::fetchAll('SELECT * FROM service_technologies ORDER BY sort_order, id'));
            Cache::put('service_faqs_all', Database::fetchAll('SELECT * FROM service_faqs ORDER BY sort_order, id'));
            Cache::put('seo_metadata_all', Database::fetchAll('SELECT * FROM seo_metadata'));
            Cache::put('blog_tags_all', Database::fetchAll('SELECT * FROM blog_tags'));
            Cache::put('blog_tag_map_all', Database::fetchAll('SELECT * FROM blog_tag_map'));
        } catch (\Throwable) {
        }
    }
}
