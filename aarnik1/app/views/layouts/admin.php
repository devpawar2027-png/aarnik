<?php
use App\Core\Csrf;
use App\Core\Session;
use App\Services\Auth;

$adminUser = Auth::user();
$flashOk = Session::flash('success');
$flashErr = Session::flash('error');
$activeKey = $activeNav ?? 'dashboard';

// Exact sidebar menu hierarchy matching reference at-panel (every link wired to working PHP MVC CRUD)
$sidebarGroups = [
    [
        'title' => null,
        'items' => [
            ['label' => 'Dashboard', 'icon' => 'bi-speedometer2', 'url' => 'admin', 'key' => 'dashboard'],
            [
                'label' => 'Inquiry', 'icon' => 'bi-info-circle',
                'children' => [
                    ['label' => 'Inquiry', 'url' => 'admin/m/contact_enquiries', 'key' => 'contact_enquiries'],
                    ['label' => 'Internship Inquiry', 'url' => 'admin/m/internship_applications', 'key' => 'internship_applications'],
                    ['label' => 'Service Inquiry', 'url' => 'admin/m/service_enquiries', 'key' => 'service_enquiries'],
                    ['label' => 'Free Quote Inquiry', 'url' => 'admin/m/free_quote_enquiries', 'key' => 'free_quote_enquiries'],
                    ['label' => 'Product Inquiry', 'url' => 'admin/m/product_enquiries', 'key' => 'product_enquiries'],
                    ['label' => 'Training Inquiry', 'url' => 'admin/m/training_applications', 'key' => 'training_applications'],
                    ['label' => 'Inquiry Reports', 'url' => 'admin/reports/inquiry', 'key' => 'inquiry_reports'],
                ],
            ],
            [
                'label' => 'Services', 'icon' => 'bi-wrench',
                'children' => [
                    ['label' => 'Category', 'url' => 'admin/m/service_categories', 'key' => 'service_categories'],
                    ['label' => 'Services', 'url' => 'admin/m/services', 'key' => 'services'],
                ],
            ],
            [
                'label' => 'Internship', 'icon' => 'bi-handshake',
                'children' => [
                    ['label' => 'Category', 'url' => 'admin/m/internship_categories', 'key' => 'internship_categories'],
                    ['label' => 'Internship', 'url' => 'admin/m/internships', 'key' => 'internships'],
                    ['label' => 'Training Courses', 'url' => 'admin/m/training_programs', 'key' => 'training_programs'],
                ],
            ],
            ['label' => 'Products', 'icon' => 'bi-globe2', 'url' => 'admin/m/products', 'key' => 'products'],
            [
                'label' => 'Portfolio', 'icon' => 'bi-briefcase',
                'children' => [
                    ['label' => 'Category', 'url' => 'admin/m/portfolio_categories', 'key' => 'portfolio_categories'],
                    ['label' => 'Portfolio', 'url' => 'admin/m/portfolio', 'key' => 'portfolio'],
                ],
            ],
            [
                'label' => 'Blog', 'icon' => 'bi-rss',
                'children' => [
                    ['label' => 'Category', 'url' => 'admin/m/blog_categories', 'key' => 'blog_categories'],
                    ['label' => 'Blog', 'url' => 'admin/m/blogs', 'key' => 'blogs'],
                ],
            ],
            [
                'label' => 'Hiring', 'icon' => 'bi-people',
                'children' => [
                    ['label' => 'Position', 'url' => 'admin/m/jobs', 'key' => 'jobs'],
                    ['label' => 'View Application', 'url' => 'admin/m/job_applications', 'key' => 'job_applications'],
                    ['label' => 'Hire Dedicated Roles', 'url' => 'admin/m/hire_roles', 'key' => 'hire_roles'],
                ],
            ],
            [
                'label' => 'Gallery', 'icon' => 'bi-images',
                'children' => [
                    ['label' => 'Category', 'url' => 'admin/m/gallery_categories', 'key' => 'gallery_categories'],
                    ['label' => 'Gallery', 'url' => 'admin/m/company_gallery', 'key' => 'company_gallery'],
                ],
            ],
            ['label' => 'Slider', 'icon' => 'bi-sliders2', 'url' => 'admin/m/hero_slides', 'key' => 'hero_slides'],
            ['label' => 'Our App', 'icon' => 'bi-shop', 'url' => 'admin/m/company_apps', 'key' => 'company_apps'],
            ['label' => 'Uploads Directory', 'icon' => 'bi-folder-symlink', 'url' => 'admin/media', 'key' => 'media'],
            ['label' => 'Testimonial', 'icon' => 'bi-chat-quote', 'url' => 'admin/m/testimonials', 'key' => 'testimonials'],
            ['label' => 'QR Codes', 'icon' => 'bi-qr-code', 'url' => 'admin/m/qr_codes', 'key' => 'qr_codes'],
            ['label' => 'Workshop', 'icon' => 'bi-easel', 'url' => 'admin/m/workshops', 'key' => 'workshops'],
            ['label' => 'Client', 'icon' => 'bi-building', 'url' => 'admin/m/clients', 'key' => 'clients'],
            [
                'label' => 'Pages', 'icon' => 'bi-list-ul',
                'children' => [
                    ['label' => 'About', 'url' => 'admin/m/pages', 'key' => 'pages'],
                    ['label' => "FAQ's", 'url' => 'admin/m/faqs', 'key' => 'faqs'],
                    ['label' => 'University', 'url' => 'admin/m/universities', 'key' => 'universities'],
                    ['label' => 'Technology', 'url' => 'admin/m/technologies', 'key' => 'technologies'],
                    ['label' => 'Homepage', 'url' => 'admin/m/homepage', 'key' => 'homepage'],
                    ['label' => 'Infrastructure', 'url' => 'admin/m/infrastructure', 'key' => 'infrastructure'],
                    ['label' => 'Engagement Model', 'url' => 'admin/m/engagement_models', 'key' => 'engagement_models'],
                    ['label' => 'Team', 'url' => 'admin/m/team_members', 'key' => 'team_members'],
                ],
            ],
            [
                'label' => 'Setting', 'icon' => 'bi-gear',
                'children' => [
                    ['label' => 'Project', 'url' => 'admin/m/website_settings', 'key' => 'website_settings'],
                    ['label' => 'Social Media', 'url' => 'admin/m/website_settings?q=social', 'key' => 'settings_social'],
                    ['label' => 'Counter', 'url' => 'admin/m/counters', 'key' => 'counters'],
                    ['label' => 'Receive Mail', 'url' => 'admin/m/website_settings?q=email', 'key' => 'settings_mail'],
                    ['label' => 'Meta & Banner', 'url' => 'admin/m/seo_metadata', 'key' => 'seo_metadata'],
                    ['label' => 'Project Scripts', 'url' => 'admin/m/project_scripts', 'key' => 'project_scripts'],
                    ['label' => 'SMTP Setting', 'url' => 'admin/m/website_settings?q=smtp', 'key' => 'settings_smtp'],
                    ['label' => 'Theme Color', 'url' => 'admin/m/website_settings?q=brand', 'key' => 'settings_theme'],
                    ['label' => 'Database Logs', 'url' => 'admin/m/activity_logs', 'key' => 'activity_logs'],
                    ['label' => 'Header & Footer Nav', 'url' => 'admin/m/navigation_items', 'key' => 'navigation_items'],
                    ['label' => 'Help / Problems', 'url' => 'admin/m/help_problems', 'key' => 'help_problems'],
                ],
            ],
        ],
    ],
    [
        'title' => 'Role',
        'items' => [
            [
                'label' => 'Users', 'icon' => 'bi-person-gear',
                'children' => [
                    ['label' => 'User Type', 'url' => 'admin/roles', 'key' => 'roles'],
                    ['label' => 'User', 'url' => 'admin/users', 'key' => 'users'],
                    ['label' => 'Profile & Password', 'url' => 'admin/profile', 'key' => 'profile'],
                ],
            ],
            ['label' => 'Pages', 'icon' => 'bi-file-earmark-text', 'url' => 'admin/m/pages', 'key' => 'pages_role'],
            [
                'label' => 'Location', 'icon' => 'bi-geo-alt',
                'children' => [
                    ['label' => 'Country', 'url' => 'admin/m/countries', 'key' => 'countries'],
                    ['label' => 'State', 'url' => 'admin/m/states', 'key' => 'states'],
                    ['label' => 'City', 'url' => 'admin/m/cities', 'key' => 'cities'],
                ],
            ],
        ],
    ],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle ?? 'Admin Panel | Aarnik Technology') ?></title>
  <link rel="icon" type="image/png" sizes="32x32" href="<?= e(asset('branding/favicon-32.png')) ?>?v=2">
  <link rel="icon" type="image/png" sizes="64x64" href="<?= e(asset('branding/favicon-64.png')) ?>?v=2">
  <link rel="shortcut icon" href="<?= e(asset('branding/favicon.ico')) ?>?v=2">
  <link rel="apple-touch-icon" sizes="192x192" href="<?= e(asset('branding/favicon-192.png')) ?>?v=2">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= e(asset('css/admin.css')) ?>?v=2.0" rel="stylesheet">
</head>
<body>
<div class="admin-wrapper">
  <!-- Collapsible Accordion Sidebar (matched to Next.js AdminSidebar.tsx) -->
  <aside class="admin-sidebar" id="adminSidebar">
    <div class="admin-sidebar-header">
      <a href="<?= e(url('admin')) ?>">
        <img src="<?= e(logo_url()) ?>" alt="Aarnik Technology Logo" class="admin-logo-img">
      </a>
    </div>

    <div class="px-3 pt-3 pb-2">
      <div class="position-relative">
        <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-2 text-white-50 small"></i>
        <input type="search" id="adminSidebarSearch" class="form-control form-control-sm ps-4 bg-white bg-opacity-10 text-white border-0 sidebar-search-input" placeholder="Search menu...">
      </div>
    </div>

    <nav class="pb-4" id="adminSidebarNav">
      <?php foreach ($sidebarGroups as $group): ?>
        <?php if (!empty($group['title'])): ?>
          <div class="sidebar-section-label"><?= e($group['title']) ?></div>
        <?php endif; ?>
        <?php foreach ($group['items'] as $idx => $item):
          $hasChildren = !empty($item['children']);
          if ($hasChildren):
            $isOpen = false;
            foreach ($item['children'] as $ch) {
                if ($ch['key'] === $activeKey) { $isOpen = true; break; }
            }
            $collapseId = 'navGrp_' . preg_replace('/[^a-zA-Z0-9]/', '', $item['label']) . $idx;
        ?>
          <div class="sidebar-group-block" data-sidebar-group>
            <button type="button"
                    class="admin-nav-link w-100 border-0 bg-transparent justify-content-between <?= $isOpen ? 'group-active' : '' ?>"
                    data-bs-toggle="collapse"
                    data-bs-target="#<?= e($collapseId) ?>"
                    aria-expanded="<?= $isOpen ? 'true' : 'false' ?>">
              <span class="d-inline-flex align-items-center gap-2"><i class="bi <?= e($item['icon']) ?>"></i><span><?= e($item['label']) ?></span></span>
              <i class="bi bi-chevron-down small sidebar-caret"></i>
            </button>
            <div class="collapse <?= $isOpen ? 'show' : '' ?>" id="<?= e($collapseId) ?>">
              <?php foreach ($item['children'] as $ch): ?>
                <a href="<?= e(url($ch['url'])) ?>"
                   class="admin-nav-sublink <?= $activeKey === $ch['key'] ? 'active' : '' ?>"
                   data-sidebar-label="<?= e(strtolower($item['label'] . ' ' . $ch['label'])) ?>">
                  <i class="bi bi-circle-fill" style="font-size:.35rem;"></i>
                  <span><?= e($ch['label']) ?></span>
                </a>
              <?php endforeach; ?>
            </div>
          </div>
        <?php else: ?>
          <a href="<?= e(url($item['url'])) ?>"
             class="admin-nav-link <?= $activeKey === $item['key'] ? 'active' : '' ?>"
             data-sidebar-label="<?= e(strtolower($item['label'])) ?>">
            <i class="bi <?= e($item['icon']) ?>"></i>
            <span><?= e($item['label']) ?></span>
          </a>
        <?php endif; endforeach; ?>
      <?php endforeach; ?>
    </nav>
  </aside>

  <div class="admin-main">
    <header class="admin-topbar">
      <div class="d-flex align-items-center gap-3">
        <button class="btn btn-sm btn-outline-secondary d-lg-none" id="sidebarToggle" aria-label="Toggle sidebar"><i class="bi bi-list fs-5"></i></button>
        <h6 class="mb-0 fw-bold text-dark"><?= e($heading ?? 'Dashboard') ?></h6>
        <span class="d-none d-xl-inline-flex align-items-center gap-2 small text-muted border-start ps-3">
          <span><i class="bi bi-calendar3 me-1"></i><?= e(date('d M, Y (D)')) ?></span>
          <?php if (!empty($adminUser['last_login_at'])): ?>
            <span class="border-start ps-2"><i class="bi bi-clock-history me-1"></i>Last Login: <?= e(date('d M, y h:i A', strtotime($adminUser['last_login_at']))) ?></span>
          <?php endif; ?>
        </span>
      </div>
      <div class="d-flex align-items-center gap-2">
        <a href="<?= e(url('/')) ?>" target="_blank" class="btn btn-sm btn-outline-primary"><i class="bi bi-box-arrow-up-right me-1"></i><span class="d-none d-sm-inline">View Site</span></a>
        <div class="dropdown">
          <button class="btn btn-sm btn-light border dropdown-toggle" data-bs-toggle="dropdown">
            <i class="bi bi-person-fill me-1 text-primary"></i><?= e($adminUser['full_name'] ?? 'Admin') ?>
          </button>
          <ul class="dropdown-menu dropdown-menu-end">
            <li class="px-3 py-1"><small class="text-muted"><?= e($adminUser['role_name'] ?? '') ?></small></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="<?= e(url('admin/profile')) ?>"><i class="bi bi-person me-2"></i>Profile &amp; Password</a></li>
            <li>
              <form method="POST" action="<?= e(url('admin/logout')) ?>">
                <?= Csrf::field() ?>
                <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
              </form>
            </li>
          </ul>
        </div>
      </div>
    </header>

    <main class="admin-content">
      <?php if ($flashOk): ?>
        <div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle me-2"></i><?= e($flashOk) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
      <?php endif; ?>
      <?php if ($flashErr): ?>
        <div class="alert alert-danger alert-dismissible fade show"><i class="bi bi-exclamation-triangle me-2"></i><?= e($flashErr) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
      <?php endif; ?>
      <?= $content ?? '' ?>
    </main>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script src="<?= e(asset('js/admin.js')) ?>?v=3"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
  const input = document.getElementById('adminSidebarSearch');
  if (!input) return;
  input.addEventListener('input', () => {
    const q = input.value.trim().toLowerCase();
    document.querySelectorAll('#adminSidebarNav [data-sidebar-label]').forEach(el => {
      const match = q === '' || (el.getAttribute('data-sidebar-label') || '').includes(q);
      el.classList.toggle('d-none', !match);
    });
    document.querySelectorAll('#adminSidebarNav [data-sidebar-group]').forEach(grp => {
      const visibleSubs = grp.querySelectorAll('.admin-nav-sublink:not(.d-none)').length;
      const col = grp.querySelector('.collapse');
      grp.classList.toggle('d-none', q !== '' && visibleSubs === 0);
      if (q !== '' && visibleSubs > 0 && col) col.classList.add('show');
    });
  });
});
</script>
</body>
</html>
