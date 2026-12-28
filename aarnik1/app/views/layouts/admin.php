<?php
use App\Core\Csrf;
use App\Core\Session;
use App\Services\Auth;

$adminUser = Auth::user();
$flashOk = Session::flash('success');
$flashErr = Session::flash('error');
$activeKey = $activeNav ?? 'dashboard';

// Exact collapsible accordion structure matching Next.js AdminSidebar.tsx
$sidebarGroups = [
    [
        'title' => null,
        'items' => [
            ['label' => 'Dashboard', 'icon' => 'bi-speedometer2', 'url' => 'admin', 'key' => 'dashboard'],
            [
                'label' => 'Inquiry', 'icon' => 'bi-info-circle',
                'children' => [
                    ['label' => 'Contact / Quote Inquiry', 'url' => 'admin/m/contact_enquiries', 'key' => 'contact_enquiries'],
                    ['label' => 'Service Inquiry', 'url' => 'admin/m/service_enquiries', 'key' => 'service_enquiries'],
                    ['label' => 'Product Inquiry', 'url' => 'admin/m/product_enquiries', 'key' => 'product_enquiries'],
                    ['label' => 'Internship Inquiry', 'url' => 'admin/m/internship_applications', 'key' => 'internship_applications'],
                    ['label' => 'Training Inquiry', 'url' => 'admin/m/training_applications', 'key' => 'training_applications'],
                ],
            ],
            [
                'label' => 'Services', 'icon' => 'bi-wrench',
                'children' => [
                    ['label' => 'Category', 'url' => 'admin/m/service_categories', 'key' => 'service_categories'],
                    ['label' => 'Services & Icons', 'url' => 'admin/m/services', 'key' => 'services'],
                ],
            ],
            [
                'label' => 'Internship & Training', 'icon' => 'bi-mortarboard',
                'children' => [
                    ['label' => 'Internship Programs', 'url' => 'admin/m/internships', 'key' => 'internships'],
                    ['label' => 'Internship Applications', 'url' => 'admin/m/internship_applications', 'key' => 'internship_applications'],
                    ['label' => 'Training Courses', 'url' => 'admin/m/training_programs', 'key' => 'training_programs'],
                    ['label' => 'Training Applications', 'url' => 'admin/m/training_applications', 'key' => 'training_applications'],
                ],
            ],
            ['label' => 'Products', 'icon' => 'bi-box-seam', 'url' => 'admin/m/products', 'key' => 'products'],
            ['label' => 'Portfolio', 'icon' => 'bi-briefcase', 'url' => 'admin/m/portfolio', 'key' => 'portfolio'],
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
                    ['label' => 'Positions', 'url' => 'admin/m/jobs', 'key' => 'jobs'],
                    ['label' => 'View Applications', 'url' => 'admin/m/job_applications', 'key' => 'job_applications'],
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
            ['label' => 'Our App', 'icon' => 'bi-phone', 'url' => 'admin/m/company_apps', 'key' => 'company_apps'],
            ['label' => 'Uploads Directory', 'icon' => 'bi-folder-symlink', 'url' => 'admin/media', 'key' => 'media'],
            ['label' => 'Testimonial', 'icon' => 'bi-chat-quote', 'url' => 'admin/m/testimonials', 'key' => 'testimonials'],
            ['label' => 'QR Codes', 'icon' => 'bi-qr-code', 'url' => 'admin/m/qr_codes', 'key' => 'qr_codes'],
            ['label' => 'Workshop', 'icon' => 'bi-easel', 'url' => 'admin/m/workshops', 'key' => 'workshops'],
            ['label' => 'Client', 'icon' => 'bi-building', 'url' => 'admin/m/clients', 'key' => 'clients'],
            [
                'label' => 'Pages', 'icon' => 'bi-file-earmark-text',
                'children' => [
                    ['label' => 'Homepage', 'url' => 'admin/m/homepage', 'key' => 'homepage'],
                    ['label' => 'About / CEO / Legal', 'url' => 'admin/m/pages', 'key' => 'pages'],
                    ['label' => 'Infrastructure', 'url' => 'admin/m/infrastructure', 'key' => 'infrastructure'],
                    ['label' => 'Engagement Model', 'url' => 'admin/m/engagement_models', 'key' => 'engagement_models'],
                    ['label' => 'Team', 'url' => 'admin/m/team_members', 'key' => 'team_members'],
                    ['label' => "FAQ's", 'url' => 'admin/m/faqs', 'key' => 'faqs'],
                    ['label' => 'University', 'url' => 'admin/m/universities', 'key' => 'universities'],
                    ['label' => 'Technology', 'url' => 'admin/m/technologies', 'key' => 'technologies'],
                ],
            ],
            [
                'label' => 'Setting', 'icon' => 'bi-gear',
                'children' => [
                    ['label' => 'Website & Social Media', 'url' => 'admin/m/website_settings', 'key' => 'website_settings'],
                    ['label' => 'Counter', 'url' => 'admin/m/counters', 'key' => 'counters'],
                    ['label' => 'Meta & SEO', 'url' => 'admin/m/seo_metadata', 'key' => 'seo_metadata'],
                    ['label' => 'Project Scripts', 'url' => 'admin/m/project_scripts', 'key' => 'project_scripts'],
                    ['label' => 'Header & Footer Nav', 'url' => 'admin/m/navigation_items', 'key' => 'navigation_items'],
                    ['label' => 'Help / Problems', 'url' => 'admin/m/help_problems', 'key' => 'help_problems'],
                    ['label' => 'Activity Logs', 'url' => 'admin/m/activity_logs', 'key' => 'activity_logs'],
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
                    ['label' => 'User Type (Roles)', 'url' => 'admin/roles', 'key' => 'roles'],
                    ['label' => 'Users', 'url' => 'admin/users', 'key' => 'users'],
                    ['label' => 'Profile & Password', 'url' => 'admin/profile', 'key' => 'profile'],
                ],
            ],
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
  <link rel="icon" type="image/png" href="<?= e(logo_url()) ?>">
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
      <?php
      $lastLogin = null;
      $newEnqCount = 0;
      $newIntCount = 0;
      $newJobCount = 0;
      if (\App\Core\Database::isAvailable()) {
          try {
              $lastLogin = \App\Core\Database::fetchOne('SELECT admin_name, ip_address, created_at FROM activity_logs WHERE action = "login" ORDER BY id DESC LIMIT 1');
              $newEnqCount = (int) \App\Core\Database::fetchValue('SELECT COUNT(*) FROM contact_enquiries WHERE status = "new"', [], 0);
              $newIntCount = (int) \App\Core\Database::fetchValue('SELECT COUNT(*) FROM internship_applications WHERE status = "new"', [], 0);
              $newJobCount = (int) \App\Core\Database::fetchValue('SELECT COUNT(*) FROM job_applications WHERE status = "new"', [], 0);
          } catch (\Throwable) {}
      }
      $totalAlerts = $newEnqCount + $newIntCount + $newJobCount;
      ?>
      <div class="d-flex align-items-center gap-3 flex-wrap">
        <button class="btn btn-sm btn-outline-secondary d-lg-none" id="sidebarToggle" aria-label="Toggle sidebar"><i class="bi bi-list fs-5"></i></button>
        <h6 class="mb-0 fw-bold text-dark"><?= e($heading ?? 'Dashboard') ?></h6>
        <div class="d-none d-xl-flex align-items-center gap-3 small text-muted border-start ps-3">
          <span><i class="bi bi-calendar3 me-1"></i><?= e(date('d M, Y (D)')) ?></span>
          <span><i class="bi bi-clock me-1"></i><span id="adminLiveClock"><?= e(date('h:i:s A')) ?></span></span>
          <?php if ($lastLogin): ?>
            <span><strong>Last Login:</strong> <?= e($lastLogin['admin_name']) ?> &middot; <?= e(date('d M, y h:i A', strtotime($lastLogin['created_at']))) ?> &middot; IP: <?= e($lastLogin['ip_address'] ?? '—') ?></span>
          <?php endif; ?>
        </div>
      </div>
      <div class="d-flex align-items-center gap-2">
        <div class="dropdown">
          <button class="btn btn-sm btn-light border position-relative" data-bs-toggle="dropdown" aria-label="Notifications">
            <i class="bi bi-bell"></i>
            <?php if ($totalAlerts > 0): ?>
              <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:.6rem;"><?= $totalAlerts ?></span>
            <?php endif; ?>
          </button>
          <ul class="dropdown-menu dropdown-menu-end" style="min-width:220px;">
            <li class="px-3 py-1 small fw-bold text-muted">New Submissions</li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item d-flex justify-content-between small" href="<?= e(url('admin/m/contact_enquiries')) ?>"><span>Contact Enquiries</span><span class="badge bg-primary-subtle text-primary"><?= $newEnqCount ?></span></a></li>
            <li><a class="dropdown-item d-flex justify-content-between small" href="<?= e(url('admin/m/internship_applications')) ?>"><span>Internship Apps</span><span class="badge bg-danger-subtle text-danger"><?= $newIntCount ?></span></a></li>
            <li><a class="dropdown-item d-flex justify-content-between small" href="<?= e(url('admin/m/job_applications')) ?>"><span>Career Apps</span><span class="badge bg-secondary-subtle text-secondary"><?= $newJobCount ?></span></a></li>
          </ul>
        </div>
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
<script src="<?= e(asset('js/admin.js')) ?>"></script>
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
  const clockEl = document.getElementById('adminLiveClock');
  if (clockEl) {
    setInterval(() => {
      clockEl.textContent = new Date().toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit', second: '2-digit', hour12: true });
    }, 1000);
  }
});
</script>
</body>
</html>
