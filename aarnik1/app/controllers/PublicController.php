<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Database;
use App\Core\View;
use App\Services\PublicData;

final class PublicController
{
    public function home(): void
    {
        $sections = PublicData::homepageSections();
        $allServices = PublicData::services(true);
        $services = array_slice($allServices, 0, 9);
        $allServiceCount = count($allServices);
        $internships = array_slice(PublicData::internships(), 0, 6);
        $technologies = PublicData::technologies(12);
        $portfolio = PublicData::portfolio(6);
        $clients = PublicData::clients(8);
        $testimonials = PublicData::testimonials(6);
        $team = PublicData::team(4);
        $blogs = PublicData::blogs(3);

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
        $page = PublicData::pageBySlug('about');
        View::render('public/about', [
            'seo' => PublicData::seo('about', ['title' => ($page['title'] ?? 'About Us') . ' | Aarnik Technology', 'description' => $page['excerpt'] ?? 'Learn about Aarnik Technology.']),
            'page' => $page ?? ['title' => 'About Us', 'subtitle' => 'Reliable Engineering, Clear Execution, Long-Term Partnership', 'content' => ''],
        ], 'layouts/public');
    }

    public function ceo(): void
    {
        $page = PublicData::pageBySlug('ceo');
        View::render('public/ceo', [
            'seo' => PublicData::seo('ceo', ['title' => ($page['title'] ?? 'CEO Message') . ' | Aarnik Technology', 'description' => $page['excerpt'] ?? 'Leadership message from Aarnik Technology.']),
            'page' => $page ?? ['title' => 'CEO Message', 'subtitle' => 'Building Trust Through Quality Engineering', 'content' => ''],
        ], 'layouts/public');
    }

    public function internshipAhmedabad(): void
    {
        $page = PublicData::pageBySlug('internship-in-ahmedabad');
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
        $page = PublicData::pageBySlug($slug);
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
        $service = PublicData::serviceBySlug($slug);
        if (!$service) {
            http_response_code(404);
            View::render('errors/404', ['pageTitle' => 'Service Not Found | Aarnik Technology'], 'layouts/public');
            return;
        }

        $sid = (int) $service['id'];
        $features = PublicData::serviceFeatures($sid);
        $technologies = PublicData::serviceTechnologies($sid);
        $faqs = PublicData::serviceFaqs($sid);
        $related = PublicData::relatedServices((int) ($service['category_id'] ?? 0), $sid, 4);

        View::render('public/service_detail', [
            'seo' => [
                'meta_title' => ($service['meta_title'] ?? '') ?: ($service['name'] . ' | Aarnik Technology'),
                'meta_description' => ($service['meta_description'] ?? '') ?: ($service['short_description'] ?? ''),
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
        $categories = PublicData::internshipCategories();
        $internships = PublicData::internships();
        View::render('public/internships', [
            'seo' => PublicData::seo('internship-list', ['title' => 'Internship Programs | Aarnik Technology']),
            'categories' => $categories,
            'internships' => $internships,
        ], 'layouts/public');
    }

    public function internshipDetail(string $slug): void
    {
        $internship = PublicData::internshipBySlug($slug);
        if (!$internship) {
            http_response_code(404);
            View::render('errors/404', ['pageTitle' => 'Internship Not Found | Aarnik Technology'], 'layouts/public');
            return;
        }
        $related = PublicData::relatedInternships((int) $internship['id'], 4);
        View::render('public/internship_detail', [
            'seo' => [
                'meta_title' => ($internship['meta_title'] ?? '') ?: ($internship['title'] . ' | Aarnik Technology'),
                'meta_description' => ($internship['meta_description'] ?? '') ?: ($internship['short_description'] ?? ''),
            ],
            'internship' => $internship,
            'related' => $related,
        ], 'layouts/public');
    }

    public function products(): void
    {
        $categories = PublicData::productCategories();
        $products = PublicData::products();
        View::render('public/products', [
            'seo' => PublicData::seo('products', ['title' => 'Products | Aarnik Technology']),
            'categories' => $categories,
            'products' => $products,
        ], 'layouts/public');
    }

    public function productDetail(string $slug): void
    {
        $product = PublicData::productBySlug($slug);
        if (!$product) {
            http_response_code(404);
            View::render('errors/404', ['pageTitle' => 'Product Not Found | Aarnik Technology'], 'layouts/public');
            return;
        }
        $related = PublicData::relatedProducts((int) $product['id'], 3);
        View::render('public/product_detail', [
            'seo' => [
                'meta_title' => ($product['meta_title'] ?? '') ?: ($product['name'] . ' | Aarnik Technology'),
                'meta_description' => $product['short_description'] ?? '',
            ],
            'product' => $product,
            'related' => $related,
        ], 'layouts/public');
    }

    public function portfolio(): void
    {
        $categories = PublicData::portfolioCategories();
        $projects = PublicData::portfolio();
        View::render('public/portfolio', [
            'seo' => PublicData::seo('portfolio', ['title' => 'Portfolio | Aarnik Technology']),
            'categories' => $categories,
            'projects' => $projects,
        ], 'layouts/public');
    }

    public function portfolioDetail(string $slug): void
    {
        $project = PublicData::portfolioBySlug($slug);
        if (!$project) {
            http_response_code(404);
            View::render('errors/404', ['pageTitle' => 'Project Not Found | Aarnik Technology'], 'layouts/public');
            return;
        }
        View::render('public/portfolio_detail', [
            'seo' => [
                'meta_title' => ($project['meta_title'] ?? '') ?: ($project['title'] . ' | Aarnik Technology'),
                'meta_description' => $project['short_description'] ?? '',
            ],
            'project' => $project,
        ], 'layouts/public');
    }

    public function blogs(): void
    {
        $q = trim((string) ($_GET['q'] ?? ''));
        $catSlug = trim((string) ($_GET['category'] ?? ''));
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 6;

        $categories = PublicData::blogCategories();
        $blogs = [];
        $total = 0;

        if (Database::isAvailable()) {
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
            try {
                $total = (int) Database::fetchValue("SELECT COUNT(*) FROM blogs b LEFT JOIN blog_categories c ON c.id = b.category_id WHERE {$whereSql}", $params, 0);
                $offset = ($page - 1) * $perPage;
                $blogs = Database::fetchAll(
                    "SELECT b.*, c.name AS category_name, c.slug AS category_slug
                     FROM blogs b
                     LEFT JOIN blog_categories c ON c.id = b.category_id
                     WHERE {$whereSql}
                     ORDER BY b.published_at DESC, b.id DESC
                     LIMIT {$perPage} OFFSET {$offset}",
                    $params
                );
            } catch (\Throwable) {
                $blogs = [];
            }
        } else {
            $all = PublicData::blogs();
            if ($q !== '') {
                $ql = mb_strtolower($q);
                $all = array_values(array_filter(
                    $all,
                    fn($b) => str_contains(mb_strtolower($b['title'] ?? ''), $ql) || str_contains(mb_strtolower($b['short_description'] ?? ''), $ql)
                ));
            }
            if ($catSlug !== '') {
                $all = array_values(array_filter($all, fn($b) => ($b['category_slug'] ?? '') === $catSlug));
            }
            $total = count($all);
            $blogs = array_slice($all, ($page - 1) * $perPage, $perPage);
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
        $blog = PublicData::blogBySlug($slug);
        if (!$blog) {
            http_response_code(404);
            View::render('errors/404', ['pageTitle' => 'Article Not Found | Aarnik Technology'], 'layouts/public');
            return;
        }
        if (Database::isAvailable()) {
            try {
                Database::query('UPDATE blogs SET views = views + 1 WHERE id = ?', [(int) $blog['id']]);
            } catch (\Throwable) {
            }
        }
        $tags = PublicData::blogTags((int) $blog['id']);
        $recent = PublicData::recentBlogs((int) $blog['id'], 4);

        View::render('public/blog_detail', [
            'seo' => [
                'meta_title' => ($blog['meta_title'] ?? '') ?: ($blog['title'] . ' | Aarnik Technology'),
                'meta_description' => $blog['short_description'] ?? '',
            ],
            'blog' => $blog,
            'tags' => $tags,
            'recent' => $recent,
        ], 'layouts/public');
    }

    public function infrastructure(): void
    {
        View::render('public/simple_grid', [
            'seo' => PublicData::seo('infrastructure', ['title' => 'Infrastructure | Aarnik Technology']),
            'heroTitle' => 'Infrastructure & Environment',
            'heroSubtitle' => 'Built around modern development workstations, security discipline, and collaborative mentorship.',
            'items' => PublicData::infrastructure(),
            'mode' => 'infrastructure',
        ], 'layouts/public');
    }

    public function engagementModel(): void
    {
        View::render('public/engagement_models', [
            'seo' => PublicData::seo('engagement-model', ['title' => 'Engagement Models | Aarnik Technology']),
            'items' => PublicData::engagementModels(),
        ], 'layouts/public');
    }

    public function clients(): void
    {
        View::render('public/simple_grid', [
            'seo' => PublicData::seo('our-clients', ['title' => 'Our Clients | Aarnik Technology']),
            'heroTitle' => 'Our Clients',
            'heroSubtitle' => 'Organizations and industries served by Aarnik Technology.',
            'items' => PublicData::clients(),
            'mode' => 'clients',
        ], 'layouts/public');
    }

    public function technologies(): void
    {
        $items = PublicData::technologies();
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
        View::render('public/simple_grid', [
            'seo' => PublicData::seo('testimonials', ['title' => 'Testimonials | Aarnik Technology']),
            'heroTitle' => 'Testimonials',
            'heroSubtitle' => 'Approved feedback from clients and internship participants.',
            'items' => PublicData::testimonials(),
            'mode' => 'testimonials',
        ], 'layouts/public');
    }

    public function team(): void
    {
        View::render('public/simple_grid', [
            'seo' => PublicData::seo('team', ['title' => 'Our Team | Aarnik Technology']),
            'heroTitle' => 'Our Team',
            'heroSubtitle' => 'Leadership, engineers, and mentors powering Aarnik Technology.',
            'items' => PublicData::team(),
            'mode' => 'team',
        ], 'layouts/public');
    }

    public function life(): void
    {
        View::render('public/simple_grid', [
            'seo' => PublicData::seo('life-at-aarnik-technology', ['title' => 'Life at Aarnik Technology']),
            'heroTitle' => 'Life at Aarnik Technology',
            'heroSubtitle' => 'Workshops, training milestones, and collaborative moments.',
            'items' => PublicData::gallery(),
            'mode' => 'gallery',
        ], 'layouts/public');
    }

    public function apps(): void
    {
        View::render('public/simple_grid', [
            'seo' => PublicData::seo('our-apps', ['title' => 'Our Apps | Aarnik Technology']),
            'heroTitle' => 'Our Apps',
            'heroSubtitle' => 'Mobile applications and demonstration utilities built by Aarnik Technology.',
            'items' => PublicData::apps(),
            'mode' => 'apps',
        ], 'layouts/public');
    }

    public function careers(): void
    {
        View::render('public/careers', [
            'seo' => PublicData::seo('careers', ['title' => 'Careers | Aarnik Technology']),
            'jobs' => PublicData::jobs(),
        ], 'layouts/public');
    }

    public function jobDetail(string $slug): void
    {
        $job = PublicData::jobBySlug($slug);
        if (!$job) {
            http_response_code(404);
            View::render('errors/404', ['pageTitle' => 'Position Not Found | Aarnik Technology'], 'layouts/public');
            return;
        }
        View::render('public/job_detail', [
            'seo' => ['meta_title' => $job['title'] . ' | Careers | Aarnik Technology', 'meta_description' => strip_tags((string) ($job['description'] ?? ''))],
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
        View::render('public/apply_job', [
            'seo' => PublicData::seo('careers', ['title' => 'Apply For Job | Aarnik Technology']),
            'jobs' => PublicData::jobs(),
        ], 'layouts/public');
    }

    public function applyForInternship(): void
    {
        View::render('public/apply_internship', [
            'seo' => PublicData::seo('internship-list', ['title' => 'Apply For Internship | Aarnik Technology']),
            'internships' => PublicData::internships(),
        ], 'layouts/public');
    }

    public function training(): void
    {
        View::render('public/training', [
            'seo' => ['meta_title' => 'Training Programs | Aarnik Technology', 'meta_description' => 'Hands-on IT training courses in Python, Django, PHP, Laravel, React, Node.js, MERN, Flutter, AI/ML, Data Science, and Cybersecurity.'],
            'programs' => PublicData::trainingPrograms(),
        ], 'layouts/public');
    }

    public function trainingDetail(string $slug): void
    {
        $program = PublicData::trainingBySlug($slug);
        if (!$program) {
            http_response_code(404);
            View::render('errors/404', ['pageTitle' => 'Training Course Not Found | Aarnik Technology'], 'layouts/public');
            return;
        }
        View::render('public/training_detail', [
            'seo' => ['meta_title' => $program['title'] . ' Training | Aarnik Technology', 'meta_description' => $program['short_description'] ?? ''],
            'program' => $program,
        ], 'layouts/public');
    }

    public function faqs(): void
    {
        View::render('public/faqs', [
            'seo' => ['meta_title' => 'FAQs | Aarnik Technology', 'meta_description' => 'Frequently asked questions about Aarnik Technology services, internships, and training.'],
            'faqs' => PublicData::faqs(),
        ], 'layouts/public');
    }

    public function workshops(): void
    {
        View::render('public/workshops', [
            'seo' => ['meta_title' => 'Workshops & Seminars | Aarnik Technology', 'meta_description' => 'Technical workshops, seminars, and hands-on sessions by Aarnik Technology.'],
            'workshops' => PublicData::workshops(),
        ], 'layouts/public');
    }

    public function hireRole(string $role): void
    {
        $row = PublicData::hireRoleBySlug($role);
        if (!$row) {
            http_response_code(404);
            View::render('errors/404', ['pageTitle' => 'Role Not Found | Aarnik Technology'], 'layouts/public');
            return;
        }
        View::render('public/hire_role', [
            'seo' => ['meta_title' => 'Hire ' . $row['title'] . ' | Aarnik Technology', 'meta_description' => $row['short_description'] ?? ''],
            'role' => $row,
        ], 'layouts/public');
    }
}
