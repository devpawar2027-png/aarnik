<?php
declare(strict_types=1);

use App\Controllers\AdminAuthController;
use App\Controllers\AdminCrudController;
use App\Controllers\AdminDashboardController;
use App\Controllers\ApiController;
use App\Controllers\FormController;
use App\Controllers\InstallController;
use App\Controllers\PublicController;
use App\Controllers\SeoController;
use App\Core\Router;

$router = new Router();

// Installer (locks itself after setup)
$router->get('/install', [InstallController::class, 'show']);
$router->post('/install', [InstallController::class, 'run']);

// SEO
$router->get('/sitemap.xml', [SeoController::class, 'sitemap']);
$router->get('/robots.txt', [SeoController::class, 'robots']);

// Public Pages (all 28 routes + slug pages)
$router->get('/', [PublicController::class, 'home']);
$router->get('/about', [PublicController::class, 'about']);
$router->get('/ceo', [PublicController::class, 'ceo']);
$router->get('/aarnik-technology-ceo', [PublicController::class, 'ceo']);
$router->get('/services', [PublicController::class, 'services']);
$router->get('/service-list', [PublicController::class, 'services']);
$router->get('/services/{slug}', [PublicController::class, 'serviceDetail']);
$router->get('/internship-list', [PublicController::class, 'internships']);
$router->get('/internship', [PublicController::class, 'internships']);
$router->get('/apply-for-internship', [PublicController::class, 'applyForInternship']);
$router->get('/internship/{slug}/apply', [PublicController::class, 'applyForInternship']);
$router->get('/internship/{slug}', [PublicController::class, 'internshipDetail']);
$router->get('/internship-in-ahmedabad', [PublicController::class, 'internshipAhmedabad']);
$router->get('/products', [PublicController::class, 'products']);
$router->get('/products-list', [PublicController::class, 'products']);
$router->get('/products/{slug}', [PublicController::class, 'productDetail']);
$router->get('/portfolio', [PublicController::class, 'portfolio']);
$router->get('/portfolio-list', [PublicController::class, 'portfolio']);
$router->get('/portfolio/{slug}', [PublicController::class, 'portfolioDetail']);
$router->get('/blogs', [PublicController::class, 'blogs']);
$router->get('/blogs/{slug}', [PublicController::class, 'blogDetail']);
$router->get('/infrastructure', [PublicController::class, 'infrastructure']);
$router->get('/engagement-model', [PublicController::class, 'engagementModel']);
$router->get('/our-clients', [PublicController::class, 'clients']);
$router->get('/tool-technologies', [PublicController::class, 'technologies']);
$router->get('/testimonials', [PublicController::class, 'testimonials']);
$router->get('/team', [PublicController::class, 'team']);
$router->get('/life-at-aarnik-technology', [PublicController::class, 'life']);
$router->get('/our-apps', [PublicController::class, 'apps']);
$router->get('/careers', [PublicController::class, 'careers']);
$router->get('/hiring', [PublicController::class, 'careers']);
$router->get('/apply-for-job', [PublicController::class, 'applyForJob']);
$router->get('/careers/{slug}', [PublicController::class, 'jobDetail']);
$router->get('/training', [PublicController::class, 'training']);
$router->get('/training-in-ahmedabad', [PublicController::class, 'training']);
$router->get('/training/courses', [PublicController::class, 'training']);
$router->get('/training/{slug}', [PublicController::class, 'trainingDetail']);
$router->get('/faq', [PublicController::class, 'faqs']);
$router->get('/faqs', [PublicController::class, 'faqs']);
$router->get('/workshops', [PublicController::class, 'workshops']);
$router->get('/hire/{role}', [PublicController::class, 'hireRole']);
// Additional Next.js route aliases (zero 404s)
$router->get('/blog', [PublicController::class, 'blogs']);
$router->get('/blog/{slug}', [PublicController::class, 'blogDetail']);
$router->get('/career', [PublicController::class, 'careers']);
$router->get('/clients', [PublicController::class, 'clients']);
$router->get('/company/ceo', [PublicController::class, 'ceo']);
$router->get('/company/engagement-model', [PublicController::class, 'engagementModel']);
$router->get('/company/infrastructure', [PublicController::class, 'infrastructure']);
$router->get('/company/life-at-aarnik', [PublicController::class, 'life']);
$router->get('/company/team', [PublicController::class, 'team']);
$router->get('/gallery', [PublicController::class, 'life']);
$router->get('/get-a-quote', [PublicController::class, 'contact']);
$router->get('/quote', [PublicController::class, 'contact']);
$router->get('/internships', [PublicController::class, 'internships']);
$router->get('/life-at-company', [PublicController::class, 'life']);
$router->get('/apps', [PublicController::class, 'apps']);
$router->get('/our-team', [PublicController::class, 'team']);
$router->get('/privacy', [PublicController::class, 'privacy']);
$router->get('/terms', [PublicController::class, 'terms']);
$router->get('/technologies', [PublicController::class, 'technologies']);
$router->get('/tools-technology', [PublicController::class, 'technologies']);
$router->get('/contact', [PublicController::class, 'contact']);
$router->get('/privacy-policy', [PublicController::class, 'privacy']);
$router->get('/terms-and-conditions', [PublicController::class, 'terms']);

// Public Form Submissions (CSRF + PDO + Validation)
$router->post('/forms/contact', [FormController::class, 'contact']);
$router->post('/forms/service-enquiry', [FormController::class, 'serviceEnquiry']);
$router->post('/forms/product-enquiry', [FormController::class, 'productEnquiry']);
$router->post('/forms/internship-apply', [FormController::class, 'internshipApply']);
$router->post('/forms/job-apply', [FormController::class, 'jobApply']);
$router->post('/forms/training-apply', [FormController::class, 'trainingApply']);

// REST-compatible JSON API Endpoints (parity with nextjs_ref /api/*)
$router->get('/api/admin/health', [ApiController::class, 'health']);
$router->get('/api/services', [ApiController::class, 'services']);
$router->get('/api/internships', [ApiController::class, 'internships']);
$router->get('/api/training/courses', [ApiController::class, 'trainingCourses']);
$router->post('/api/contact', [FormController::class, 'contact']);
$router->post('/api/quote', [FormController::class, 'contact']);
$router->post('/api/careers/apply', [FormController::class, 'jobApply']);
$router->post('/api/internships/apply', [FormController::class, 'internshipApply']);
$router->post('/api/inquiries/internship', [FormController::class, 'internshipApply']);
$router->post('/api/training/inquiry', [FormController::class, 'trainingApply']);

// Admin Auth
$router->get('/admin/login', [AdminAuthController::class, 'showLogin']);
$router->post('/admin/login', [AdminAuthController::class, 'login']);
$router->post('/admin/logout', [AdminAuthController::class, 'logout']);
$router->get('/admin/forgot-password', [AdminAuthController::class, 'showForgot']);
$router->post('/admin/forgot-password', [AdminAuthController::class, 'sendReset']);
$router->get('/admin/reset-password', [AdminAuthController::class, 'showReset']);
$router->post('/admin/reset-password', [AdminAuthController::class, 'resetPassword']);

// Admin Dashboard, Profile, Media, Users, Roles, Private Downloads
$router->get('/admin', [AdminDashboardController::class, 'index']);
$router->get('/admin/reports/inquiry', [\App\Controllers\AdminReportController::class, 'inquiry']);
$router->get('/admin/reports/inquiry/export', [\App\Controllers\AdminReportController::class, 'export']);
$router->get('/admin/reports/inquiry/{category}', [\App\Controllers\AdminReportController::class, 'categoryReport']);
$router->get('/admin/profile', [AdminAuthController::class, 'profile']);
$router->post('/admin/profile', [AdminAuthController::class, 'updateProfile']);
$router->post('/admin/profile/password', [AdminAuthController::class, 'changePassword']);

$router->get('/admin/media', [AdminDashboardController::class, 'media']);
$router->post('/admin/media/upload', [AdminDashboardController::class, 'mediaUpload']);
$router->post('/admin/media/folder/create', [AdminDashboardController::class, 'mediaCreateFolder']);
$router->post('/admin/media/item/delete', [AdminDashboardController::class, 'mediaDeleteItem']);
$router->post('/admin/media/{id}/delete', [AdminDashboardController::class, 'mediaDelete']);
$router->get('/admin/download/{type}/{id}', [AdminDashboardController::class, 'downloadPrivate']);

$router->get('/admin/users', [AdminDashboardController::class, 'users']);
$router->post('/admin/users/store', [AdminDashboardController::class, 'storeUser']);
$router->get('/admin/roles', [AdminDashboardController::class, 'roles']);
$router->post('/admin/roles/{id}/permissions', [AdminDashboardController::class, 'saveRolePermissions']);

// Generic Secure Admin CRUD Modules (all CMS, Company, Career, Submission & System modules)
$router->get('/admin/m/{key}', [AdminCrudController::class, 'index']);
$router->get('/admin/m/{key}/create', [AdminCrudController::class, 'create']);
$router->post('/admin/m/{key}/store', [AdminCrudController::class, 'store']);
$router->get('/admin/m/{key}/export', [AdminCrudController::class, 'exportCsv']);
$router->get('/admin/m/{key}/{id}/edit', [AdminCrudController::class, 'edit']);
$router->post('/admin/m/{key}/{id}/update', [AdminCrudController::class, 'update']);
$router->post('/admin/m/{key}/{id}/status', [AdminCrudController::class, 'updateStatus']);
$router->post('/admin/m/{key}/{id}/toggle', [AdminCrudController::class, 'toggleStatus']);
$router->post('/admin/m/{key}/{id}/sequence', [AdminCrudController::class, 'updateSequence']);
$router->get('/admin/m/{key}/{id}/faq', [AdminCrudController::class, 'faqs']);
$router->post('/admin/m/{key}/{id}/faq/save', [AdminCrudController::class, 'saveFaqs']);
$router->post('/admin/m/{key}/{id}/delete', [AdminCrudController::class, 'delete']);

return $router;
