<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Database;
use App\Services\PublicRead;
use App\Core\View;
use App\Services\PublicData;

final class PublicController
{
    public function home(): void
    {
        $sections = PublicData::homepageSections();
        $services = array_slice(PublicData::services(true), 0, 9);
        $allServiceCount = count(PublicData::services(true));
        $internships = array_slice(PublicData::internships(), 0, 6);
        $technologies = PublicRead::isAvailable() ? PublicRead::fetchAll('SELECT * FROM technologies WHERE status = "active" ORDER BY sort_order LIMIT 12') : [];
        $portfolio = PublicRead::isAvailable() ? PublicRead::fetchAll('SELECT p.*, c.name AS category_name FROM portfolio_projects p LEFT JOIN portfolio_categories c ON c.id = p.category_id WHERE p.status = "active" ORDER BY p.is_featured DESC, p.sort_order LIMIT 6') : [];
        $clients = PublicRead::isAvailable() ? PublicRead::fetchAll('SELECT * FROM clients WHERE status = "active" ORDER BY sort_order LIMIT 8') : [];
        $testimonials = PublicRead::isAvailable() ? PublicRead::fetchAll('SELECT * FROM testimonials WHERE status = "approved" ORDER BY sort_order LIMIT 6') : [];
        $team = PublicRead::isAvailable() ? PublicRead::fetchAll('SELECT * FROM team_members WHERE status = "active" ORDER BY sort_order LIMIT 4') : [];
        $blogs = PublicRead::isAvailable() ? PublicRead::fetchAll('SELECT b.*, c.name AS category_name FROM blogs b LEFT JOIN blog_categories c ON c.id = b.category_id WHERE b.status = "published" ORDER BY b.published_at DESC, b.id DESC LIMIT 3') : [];

        View::render('public/home', [
            'seo' => PublicData::seo('home'),
            'sections' => $sections,
            'services' => $services,
            'allServiceCount' => $allServiceCount,
            'internships' => $internships,
            'technologies' => $technologies,
            'portfolio' => $portfolio,
            'clients' => $clients,
            'testimonials' => $testimonials,
            'team' => $team,
            'blogs' => $blogs,
        ], 'layouts/public');
    }

    public function about(): void
    {
        $page = PublicRead::isAvailable() ? PublicRead::fetchOne('SELECT * FROM pages WHERE slug = ? AND status = "active" LIMIT 1', ['about']) : null;
        View::render('public/about', [
            'seo' => PublicData::seo('about', ['title' => ($page['title'] ?? 'About Us') . ' | Aarnik Technology', 'description' => $page['excerpt'] ?? 'Learn about Aarnik Technology.']),
            'page' => $page ?? ['title' => 'About Us', 'subtitle' => 'Reliable Engineering, Clear Execution, Long-Term Partnership', 'content' => ''],
        ], 'layouts/public');
    }

    public function ceo(): void
    {
        $page = PublicRead::isAvailable() ? PublicRead::fetchOne('SELECT * FROM pages WHERE slug = ? AND status = "active" LIMIT 1', ['ceo']) : null;
        View::render('public/ceo', [
            'seo' => PublicData::seo('ceo', ['title' => ($page['title'] ?? 'CEO Message') . ' | Aarnik Technology', 'description' => $page['excerpt'] ?? 'Leadership message from Aarnik Technology.']),
            'page' => $page ?? ['title' => 'CEO Message', 'subtitle' => 'Building Trust Through Quality Engineering', 'content' => ''],
        ], 'layouts/public');
    }

    public function internshipAhmedabad(): void
    {
        $page = PublicRead::isAvailable() ? PublicRead::fetchOne('SELECT * FROM pages WHERE slug = ? AND status = "active" LIMIT 1', ['internship-in-ahmedabad']) : null;
        $internships = PublicData::internships();
        View::render('public/internship_ahmedabad', [
            'seo' => PublicData::seo('internship-in-ahmedabad', ['title' => 'IT Internship in Ahmedabad | Aarnik Technology']),
            'page' => $page,
            'internships' => $internships,
        ], 'layouts/public');
    }

    public function privacy(): void
    {
        $this->renderCmsPage('privacy-policy', 'privacy-policy', 'Privacy Policy | Aarnik Technology');
    }

    public function terms(): void
    {
        $this->renderCmsPage('terms-and-conditions', 'terms-and-conditions', 'Terms & Conditions | Aarnik Technology');
    }

    private function renderCmsPage(string $slug, string $seoKey, string $fallbackTitle = 'Aarnik Technology'): void
    {
        $page = PublicRead::isAvailable() ? PublicRead::fetchOne('SELECT * FROM pages WHERE slug = ? AND status = "active" LIMIT 1', [$slug]) : null;
        if (!$page) {
            http_response_code(404);
            View::render('errors/404', ['pageTitle' => 'Page Not Found | Aarnik Technology'], 'layouts/public');
            return;
        }
        View::render('public/page', [
            'seo' => PublicData::seo($seoKey, ['title' => $page['title'] . ' | Aarnik Technology', 'description' => $page['excerpt'] ?? $fallbackTitle]),
            'page' => $page,
        ], 'layouts/public');
    }

    public function services(): void
    {
        $categories = PublicData::serviceCategories();
        $services = PublicData::services(true);
        View::render('public/services', [
            'seo' => PublicData::seo('services', ['title' => 'IT Services | Aarnik Technology']),
            'categories' => $categories,
            'services' => $services,
        ], 'layouts/public');
    }

    public function serviceDetail(string $slug): void
    {
        $service = PublicRead::isAvailable()
            ? PublicRead::fetchOne(
                'SELECT s.*, c.name AS category_name, c.slug AS category_slug
                 FROM services s
                 INNER JOIN service_categories c ON c.id = s.category_id
                 WHERE s.slug = ? AND s.status = "active" LIMIT 1',
                [$slug]
            )
            : null;

        if (!$service && !PublicRead::isAvailable()) {
            foreach (PublicData::services(true) as $cached) {
                if ($cached['slug'] === $slug) {
                    $service = $cached;
                    break;
                }
            }
        }
        if (!$service) {
            http_response_code(404);
            View::render('errors/404', ['pageTitle' => 'Service Not Found | Aarnik Technology'], 'layouts/public');
            return;
        }

        $features = PublicRead::isAvailable() ? PublicRead::fetchAll('SELECT * FROM service_features WHERE service_id = ? ORDER BY sort_order, id', [(int) $service['id']]) : [];
        $technologies = PublicRead::isAvailable() ? PublicRead::fetchAll('SELECT * FROM service_technologies WHERE service_id = ? ORDER BY sort_order, id', [(int) $service['id']]) : [];
        $faqs = PublicRead::isAvailable() ? PublicRead::fetchAll('SELECT * FROM service_faqs WHERE service_id = ? ORDER BY sort_order, id', [(int) $service['id']]) : [];
        $related = PublicRead::isAvailable()
            ? PublicRead::fetchAll('SELECT id, name, slug, short_description, icon FROM services WHERE category_id = ? AND id != ? AND status = "active" ORDER BY sort_order LIMIT 4', [(int) $service['category_id'], (int) $service['id']])
            : [];

        View::render('public/service_detail', [
            'seo' => [
                'meta_title' => $service['meta_title'] ?: ($service['name'] . ' | Aarnik Technology'),
                'meta_description' => $service['meta_description'] ?: $service['short_description'],
            ],
            'service' => $service,
            'features' => $features,
            'technologies' => $technologies,
            'faqs' => $faqs,
            'related' => $related,
        ], 'layouts/public');
    }

    public function internships(): void
    {
        $categories = PublicRead::isAvailable() ? PublicRead::fetchAll('SELECT * FROM internship_categories WHERE status = "active" ORDER BY sort_order') : [];
        $internships = PublicData::internships();
        View::render('public/internships', [
            'seo' => PublicData::seo('internship-list', ['title' => 'Internship Programs | Aarnik Technology']),
            'categories' => $categories,
            'internships' => $internships,
        ], 'layouts/public');
    }

    public function internshipDetail(string $slug): void
    {
        $internship = PublicRead::isAvailable()
            ? PublicRead::fetchOne(
                'SELECT i.*, c.name AS category_name FROM internships i LEFT JOIN internship_categories c ON c.id = i.category_id WHERE i.slug = ? AND i.status = "active" LIMIT 1',
                [$slug]
            )
            : null;
        if (!$internship) {
            http_response_code(404);
            View::render('errors/404', ['pageTitle' => 'Internship Not Found | Aarnik Technology'], 'layouts/public');
            return;
        }
        $related = PublicRead::fetchAll('SELECT title, slug, duration, eligibility FROM internships WHERE id != ? AND status = "active" ORDER BY sort_order LIMIT 4', [(int) $internship['id']]);
        View::render('public/internship_detail', [
            'seo' => [
                'meta_title' => $internship['meta_title'] ?: ($internship['title'] . ' | Aarnik Technology'),
                'meta_description' => $internship['meta_description'] ?: $internship['short_description'],
            ],
            'internship' => $internship,
            'related' => $related,
        ], 'layouts/public');
    }

    public function products(): void
    {
        $categories = PublicRead::isAvailable() ? PublicRead::fetchAll('SELECT * FROM product_categories WHERE status = "active" ORDER BY sort_order') : [];
        $products = PublicRead::isAvailable() ? PublicRead::fetchAll('SELECT p.*, c.name AS category_name, c.slug AS category_slug FROM products p LEFT JOIN product_categories c ON c.id = p.category_id WHERE p.status = "active" ORDER BY p.sort_order, p.name') : [];
        View::render('public/products', [
            'seo' => PublicData::seo('products', ['title' => 'Products | Aarnik Technology']),
            'categories' => $categories,
            'products' => $products,
        ], 'layouts/public');
    }

    public function productDetail(string $slug): void
    {
        $product = PublicRead::isAvailable()
            ? PublicRead::fetchOne('SELECT p.*, c.name AS category_name FROM products p LEFT JOIN product_categories c ON c.id = p.category_id WHERE p.slug = ? AND p.status = "active" LIMIT 1', [$slug])
            : null;
        if (!$product) {
            http_response_code(404);
            View::render('errors/404', ['pageTitle' => 'Product Not Found | Aarnik Technology'], 'layouts/public');
            return;
        }
        $related = PublicRead::fetchAll('SELECT name, slug, short_description, is_demo FROM products WHERE id != ? AND status = "active" ORDER BY sort_order LIMIT 3', [(int) $product['id']]);
        View::render('public/product_detail', [
            'seo' => ['meta_title' => $product['meta_title'] ?: ($product['name'] . ' | Aarnik Technology'), 'meta_description' => $product['short_description']],
            'product' => $product,
            'related' => $related,
        ], 'layouts/public');
    }

    public function portfolio(): void
    {
        $categories = PublicRead::isAvailable() ? PublicRead::fetchAll('SELECT * FROM portfolio_categories WHERE status = "active" ORDER BY sort_order') : [];
        $projects = PublicRead::isAvailable() ? PublicRead::fetchAll('SELECT p.*, c.name AS category_name, c.slug AS category_slug FROM portfolio_projects p LEFT JOIN portfolio_categories c ON c.id = p.category_id WHERE p.status = "active" ORDER BY p.sort_order, p.title') : [];
        View::render('public/portfolio', [
            'seo' => PublicData::seo('portfolio', ['title' => 'Portfolio | Aarnik Technology']),
            'categories' => $categories,
            'projects' => $projects,
        ], 'layouts/public');
    }

    public function portfolioDetail(string $slug): void
    {
        $project = PublicRead::isAvailable()
            ? PublicRead::fetchOne('SELECT p.*, c.name AS category_name FROM portfolio_projects p LEFT JOIN portfolio_categories c ON c.id = p.category_id WHERE p.slug = ? AND p.status = "active" LIMIT 1', [$slug])
            : null;
        if (!$project) {
            http_response_code(404);
            View::render('errors/404', ['pageTitle' => 'Project Not Found | Aarnik Technology'], 'layouts/public');
            return;
        }
        View::render('public/portfolio_detail', [
            'seo' => ['meta_title' => $project['meta_title'] ?: ($project['title'] . ' | Aarnik Technology'), 'meta_description' => $project['short_description']],
            'project' => $project,
        ], 'layouts/public');
    }

    public function blogs(): void
    {
        $q = trim((string) ($_GET['q'] ?? ''));
        $catSlug = trim((string) ($_GET['category'] ?? ''));
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 6;

        $categories = PublicRead::isAvailable() ? PublicRead::fetchAll('SELECT * FROM blog_categories WHERE status = "active" ORDER BY sort_order') : [];
        $blogs = [];
        $total = 0;

        if (PublicRead::live()) {
            $where = ['b.status = "published"'];
            $params = [];
            if ($q !== '') {
                $where[] = '(b.title LIKE ? OR b.short_description LIKE ?)';
                $params[] = "%{$q}%";
                $params[] = "%{$q}%";
            }
            if ($catSlug !== '') {
                $where[] = 'c.slug = ?';
                $params[] = $catSlug;
            }
            $whereSql = implode(' AND ', $where);
            $total = (int) PublicRead::fetchValue("SELECT COUNT(*) FROM blogs b LEFT JOIN blog_categories c ON c.id = b.category_id WHERE {$whereSql}", $params, 0);
            $offset = ($page - 1) * $perPage;
            $blogs = PublicRead::fetchAll(
                "SELECT b.*, c.name AS category_name, c.slug AS category_slug
                 FROM blogs b
                 LEFT JOIN blog_categories c ON c.id = b.category_id
                 WHERE {$whereSql}
                 ORDER BY b.published_at DESC, b.id DESC
                 LIMIT {$perPage} OFFSET {$offset}",
                $params
            );
        } else {
            [$blogs, $total] = PublicRead::blogPage($q, $catSlug, $page, $perPage);
        }

        View::render('public/blogs', [
            'seo' => PublicData::seo('blogs', ['title' => 'Blogs | Aarnik Technology']),
            'categories' => $categories,
            'blogs' => $blogs,
            'q' => $q,
            'catSlug' => $catSlug,
            'page' => $page,
            'totalPages' => max(1, (int) ceil($total / $perPage)),
        ], 'layouts/public');
    }

    public function blogDetail(string $slug): void
    {
        $blog = PublicRead::isAvailable()
            ? PublicRead::fetchOne('SELECT b.*, c.name AS category_name FROM blogs b LEFT JOIN blog_categories c ON c.id = b.category_id WHERE b.slug = ? AND b.status = "published" LIMIT 1', [$slug])
            : null;
        if (!$blog) {
            http_response_code(404);
            View::render('errors/404', ['pageTitle' => 'Article Not Found | Aarnik Technology'], 'layouts/public');
            return;
        }
        try {
            if (PublicRead::live()) {
                Database::query('UPDATE blogs SET views = views + 1 WHERE id = ?', [(int) $blog['id']]);
            }
        } catch (\Throwable) {
        }
        $tags = PublicRead::fetchAll('SELECT t.name, t.slug FROM blog_tags t INNER JOIN blog_tag_map m ON m.tag_id = t.id WHERE m.blog_id = ?', [(int) $blog['id']]);
        $recent = PublicRead::fetchAll('SELECT title, slug, published_at FROM blogs WHERE id != ? AND status = "published" ORDER BY published_at DESC LIMIT 4', [(int) $blog['id']]);

        View::render('public/blog_detail', [
            'seo' => ['meta_title' => $blog['meta_title'] ?: ($blog['title'] . ' | Aarnik Technology'), 'meta_description' => $blog['short_description']],
            'blog' => $blog,
            'tags' => $tags,
            'recent' => $recent,
        ], 'layouts/public');
    }

    public function infrastructure(): void
    {
        $items = PublicRead::isAvailable() ? PublicRead::fetchAll('SELECT * FROM infrastructure WHERE status = "active" ORDER BY sort_order') : [];
        View::render('public/simple_grid', [
            'seo' => PublicData::seo('infrastructure', ['title' => 'Infrastructure | Aarnik Technology']),
            'heroTitle' => 'Infrastructure & Environment',
            'heroSubtitle' => 'Built around modern development workstations, security discipline, and collaborative mentorship.',
            'items' => $items,
            'mode' => 'infrastructure',
        ], 'layouts/public');
    }

    public function engagementModel(): void
    {
        $items = PublicRead::isAvailable() ? PublicRead::fetchAll('SELECT * FROM engagement_models WHERE status = "active" ORDER BY sort_order') : [];
        View::render('public/engagement_models', [
            'seo' => PublicData::seo('engagement-model', ['title' => 'Engagement Models | Aarnik Technology']),
            'items' => $items,
        ], 'layouts/public');
    }

    public function clients(): void
    {
        $items = PublicRead::isAvailable() ? PublicRead::fetchAll('SELECT * FROM clients WHERE status = "active" ORDER BY sort_order') : [];
        View::render('public/simple_grid', [
            'seo' => PublicData::seo('our-clients', ['title' => 'Our Clients | Aarnik Technology']),
            'heroTitle' => 'Our Clients',
            'heroSubtitle' => 'Manage verified client profiles and logos from the Admin Panel.',
            'items' => $items,
            'mode' => 'clients',
        ], 'layouts/public');
    }

    public function technologies(): void
    {
        $items = PublicRead::isAvailable() ? PublicRead::fetchAll('SELECT * FROM technologies WHERE status = "active" ORDER BY category, sort_order') : [];
        $grouped = [];
        foreach ($items as $t) {
            $grouped[$t['category']][] = $t;
        }
        View::render('public/technologies', [
            'seo' => PublicData::seo('tool-technologies', ['title' => 'Tools & Technologies | Aarnik Technology']),
            'grouped' => $grouped,
        ], 'layouts/public');
    }

    public function testimonials(): void
    {
        $items = PublicRead::isAvailable() ? PublicRead::fetchAll('SELECT * FROM testimonials WHERE status = "approved" ORDER BY sort_order') : [];
        View::render('public/simple_grid', [
            'seo' => PublicData::seo('testimonials', ['title' => 'Testimonials | Aarnik Technology']),
            'heroTitle' => 'Testimonials',
            'heroSubtitle' => 'Approved feedback from clients and internship participants.',
            'items' => $items,
            'mode' => 'testimonials',
        ], 'layouts/public');
    }

    public function team(): void
    {
        $items = PublicRead::isAvailable() ? PublicRead::fetchAll('SELECT * FROM team_members WHERE status = "active" ORDER BY sort_order') : [];
        View::render('public/simple_grid', [
            'seo' => PublicData::seo('team', ['title' => 'Our Team | Aarnik Technology']),
            'heroTitle' => 'Our Team',
            'heroSubtitle' => 'Leadership, engineers, and mentors powering Aarnik Technology.',
            'items' => $items,
            'mode' => 'team',
        ], 'layouts/public');
    }

    public function life(): void
    {
        $items = PublicRead::isAvailable() ? PublicRead::fetchAll('SELECT * FROM company_gallery WHERE status = "active" ORDER BY sort_order, event_date DESC') : [];
        View::render('public/simple_grid', [
            'seo' => PublicData::seo('life-at-aarnik-technology', ['title' => 'Life at Aarnik Technology']),
            'heroTitle' => 'Life at Aarnik Technology',
            'heroSubtitle' => 'Workshops, training milestones, and collaborative moments.',
            'items' => $items,
            'mode' => 'gallery',
        ], 'layouts/public');
    }

    public function apps(): void
    {
        $items = PublicRead::isAvailable() ? PublicRead::fetchAll('SELECT * FROM company_apps WHERE status = "active" ORDER BY sort_order') : [];
        View::render('public/simple_grid', [
            'seo' => PublicData::seo('our-apps', ['title' => 'Our Apps | Aarnik Technology']),
            'heroTitle' => 'Our Apps',
            'heroSubtitle' => 'Mobile applications and demonstration utilities built by Aarnik Technology.',
            'items' => $items,
            'mode' => 'apps',
        ], 'layouts/public');
    }

    public function careers(): void
    {
        $jobs = PublicRead::isAvailable() ? PublicRead::fetchAll('SELECT * FROM jobs WHERE status = "active" ORDER BY sort_order, id DESC') : [];
        View::render('public/careers', [
            'seo' => PublicData::seo('careers', ['title' => 'Careers | Aarnik Technology']),
            'jobs' => $jobs,
        ], 'layouts/public');
    }

    public function jobDetail(string $slug): void
    {
        $job = PublicRead::isAvailable() ? PublicRead::fetchOne('SELECT * FROM jobs WHERE slug = ? AND status = "active" LIMIT 1', [$slug]) : null;
        if (!$job) {
            http_response_code(404);
            View::render('errors/404', ['pageTitle' => 'Position Not Found | Aarnik Technology'], 'layouts/public');
            return;
        }
        View::render('public/job_detail', [
            'seo' => ['meta_title' => $job['title'] . ' | Careers | Aarnik Technology', 'meta_description' => strip_tags((string) $job['description'])],
            'job' => $job,
        ], 'layouts/public');
    }

    public function contact(): void
    {
        $type = in_array($_GET['type'] ?? 'contact', ['contact', 'quote', 'project'], true) ? (string) $_GET['type'] : 'contact';
        View::render('public/contact', [
            'seo' => PublicData::seo('contact', ['title' => 'Contact Us | Aarnik Technology']),
            'type' => $type,
        ], 'layouts/public');
    }

    public function applyForJob(): void
    {
        $jobs = PublicRead::isAvailable() ? PublicRead::fetchAll('SELECT id, title, department FROM jobs WHERE status = "active" ORDER BY sort_order, id DESC') : [];
        View::render('public/apply_job', [
            'seo' => PublicData::seo('careers', ['title' => 'Apply For Job | Aarnik Technology']),
            'jobs' => $jobs,
        ], 'layouts/public');
    }

    public function applyForInternship(): void
    {
        $internships = PublicData::internships();
        View::render('public/apply_internship', [
            'seo' => PublicData::seo('internship-list', ['title' => 'Apply For Internship | Aarnik Technology']),
            'internships' => $internships,
        ], 'layouts/public');
    }

    public function training(): void
    {
        $programs = [];
        if (PublicRead::isAvailable()) {
            try {
                $programs = PublicRead::fetchAll('SELECT * FROM training_programs WHERE status = "active" ORDER BY sort_order, title');
            } catch (\Throwable) {
                $programs = [];
            }
        }
        View::render('public/training', [
            'seo' => ['meta_title' => 'Training Programs | Aarnik Technology', 'meta_description' => 'Hands-on IT training courses in Python, Django, PHP, Laravel, React, Node.js, MERN, Flutter, AI/ML, Data Science, and Cybersecurity.'],
            'programs' => $programs,
        ], 'layouts/public');
    }

    public function trainingDetail(string $slug): void
    {
        $program = null;
        if (PublicRead::isAvailable()) {
            try {
                $program = PublicRead::fetchOne('SELECT * FROM training_programs WHERE slug = ? AND status = "active" LIMIT 1', [$slug]);
            } catch (\Throwable) {
                $program = null;
            }
        }
        if (!$program) {
            http_response_code(404);
            View::render('errors/404', ['pageTitle' => 'Training Course Not Found | Aarnik Technology'], 'layouts/public');
            return;
        }
        View::render('public/training_detail', [
            'seo' => ['meta_title' => $program['title'] . ' Training | Aarnik Technology', 'meta_description' => $program['short_description']],
            'program' => $program,
        ], 'layouts/public');
    }

    public function faqs(): void
    {
        $faqs = [];
        if (PublicRead::isAvailable()) {
            try {
                $faqs = PublicRead::fetchAll('SELECT * FROM faqs WHERE status = "active" ORDER BY sort_order, id');
            } catch (\Throwable) {
                $faqs = [];
            }
        }
        View::render('public/faqs', [
            'seo' => ['meta_title' => 'FAQs | Aarnik Technology', 'meta_description' => 'Frequently asked questions about Aarnik Technology services, internships, and training.'],
            'faqs' => $faqs,
        ], 'layouts/public');
    }

    public function workshops(): void
    {
        $workshops = [];
        if (PublicRead::isAvailable()) {
            try {
                $workshops = PublicRead::fetchAll('SELECT * FROM workshops WHERE status = "active" ORDER BY sort_order, event_date DESC');
            } catch (\Throwable) {
                $workshops = [];
            }
        }
        View::render('public/workshops', [
            'seo' => ['meta_title' => 'Workshops & Seminars | Aarnik Technology', 'meta_description' => 'Technical workshops, seminars, and hands-on sessions by Aarnik Technology.'],
            'workshops' => $workshops,
        ], 'layouts/public');
    }

    public function hireRole(string $role): void
    {
        $row = null;
        if (PublicRead::isAvailable()) {
            try {
                $row = PublicRead::fetchOne('SELECT * FROM hire_roles WHERE slug = ? AND status = "active" LIMIT 1', [$role]);
            } catch (\Throwable) {
                $row = null;
            }
        }
        if (!$row) {
            http_response_code(404);
            View::render('errors/404', ['pageTitle' => 'Role Not Found | Aarnik Technology'], 'layouts/public');
            return;
        }
        View::render('public/hire_role', [
            'seo' => ['meta_title' => 'Hire ' . $row['title'] . ' | Aarnik Technology', 'meta_description' => $row['short_description']],
            'role' => $row,
        ], 'layouts/public');
    }
}
