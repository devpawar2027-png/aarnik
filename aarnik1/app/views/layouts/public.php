<?php
use App\Core\Csrf;
use App\Core\Database;
use App\Services\PublicData;

$settings = PublicData::settings();
$groupedServices = PublicData::groupedServices();
$dbUp = Database::isAvailable();
$brandBlue = $settings['brand_blue'] ?? '#2C4E84';
$brandRed = $settings['brand_red'] ?? '#ED3237';
$seoTitle = $seo['meta_title'] ?? ($pageTitle ?? ($settings['site_name'] . ' | IT Solutions & Training'));
$seoDesc = $seo['meta_description'] ?? ($settings['site_description'] ?? '');
$seoRobots = $seo['robots'] ?? 'index,follow';
$canonical = !empty($seo['canonical_url']) ? $seo['canonical_url'] : url(current_path());
$waDigits = preg_replace('/\D+/', '', $settings['contact_whatsapp'] ?? ($settings['contact_phone'] ?? '')) ?? '';
$waMsg = rawurlencode($settings['whatsapp_default_message'] ?? 'Hello Aarnik Technology, I would like to enquire about your services.');
$supportStatus = $settings['support_status_label'] ?? 'Send us an enquiry — we respond during business hours.';
$companyActive = is_active('/about') || is_active('/ceo') || is_active('/infrastructure') || is_active('/engagement-model') || is_active('/our-clients') || is_active('/tool-technologies') || is_active('/testimonials') || is_active('/team') || is_active('/life-at-aarnik-technology') || is_active('/our-apps');
$careerActive = is_active('/hiring') || is_active('/apply-for-job') || is_active('/internship') || is_active('/apply-for-internship') || is_active('/careers') || is_active('/internship-list');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($seoTitle) ?></title>
  <meta name="description" content="<?= e($seoDesc) ?>">
  <meta name="robots" content="<?= e($seoRobots) ?>">
  <link rel="canonical" href="<?= e($canonical) ?>">
  <meta property="og:title" content="<?= e($seo['og_title'] ?? $seoTitle) ?>">
  <meta property="og:description" content="<?= e($seo['og_description'] ?? $seoDesc) ?>">
  <meta property="og:type" content="website">
  <meta property="og:url" content="<?= e($canonical) ?>">
  <meta property="og:image" content="<?= e(!empty($seo['og_image']) ? upload_url($seo['og_image']) : logo_url()) ?>">
  <link rel="icon" type="image/png" sizes="32x32" href="<?= e(asset('branding/favicon-32.png')) ?>?v=2">
  <link rel="icon" type="image/png" sizes="64x64" href="<?= e(asset('branding/favicon-64.png')) ?>?v=2">
  <link rel="shortcut icon" href="<?= e(asset('branding/favicon.ico')) ?>?v=2">
  <link rel="apple-touch-icon" sizes="192x192" href="<?= e(asset('branding/favicon-192.png')) ?>?v=2">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= e(asset('css/site.css')) ?>?v=3.8" rel="stylesheet">
  <style>:root { --brand-blue: <?= e($brandBlue) ?>; --brand-red: <?= e($brandRed) ?>; }</style>
  <?php
  $orgSchema = [
      '@context' => 'https://schema.org',
      '@type' => 'Organization',
      'name' => $settings['site_name'],
      'url' => $settings['website_url'] ?: 'https://www.aarniktechnology.com/',
      'logo' => logo_url(),
      'email' => $settings['contact_email'],
      'telephone' => preg_replace('/\s+/', '', $settings['contact_phone']),
      'address' => [
          '@type' => 'PostalAddress',
          'streetAddress' => $settings['contact_address'],
          'addressLocality' => 'Ahmedabad',
          'addressRegion' => 'Gujarat',
          'postalCode' => '380009',
          'addressCountry' => 'IN',
      ],
  ];
  $validSocials = [];
  foreach (['social_instagram', 'social_facebook', 'social_linkedin', 'social_youtube', 'social_twitter'] as $sk) {
      $sv = trim((string) ($settings[$sk] ?? ''));
      if ($sv !== '' && filter_var($sv, FILTER_VALIDATE_URL)) {
          $validSocials[] = $sv;
      }
  }
  if (!empty($validSocials)) {
      $orgSchema['sameAs'] = $validSocials;
  }
  ?>
  <script type="application/ld+json"><?= json_encode($orgSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
</head>
<body>
<?php
$isVercelDeployment = getenv('VERCEL') === '1' || ($_ENV['VERCEL'] ?? '') === '1' || ($_SERVER['VERCEL'] ?? '') === '1';
if (!$dbUp && !$isVercelDeployment): ?>
  <div class="outage-banner text-center">
    <div class="container">
      <i class="bi bi-exclamation-triangle-fill me-1"></i>
      Database connection is temporarily unavailable. Showing read-only cached catalogue where available. Form submissions are paused until MySQL resumes.
    </div>
  </div>
<?php endif; ?>

<!-- Header: Dark Navy Top Bar (#0C1628) + Compact White Main Navigation -->
<header class="site-header">
  <!-- Section A: Dark Navy Top Bar (~36px) -->
  <div class="aarnik-topbar d-none d-lg-block">
    <div class="container-fluid px-xl-5 d-flex justify-content-between align-items-center gap-3 h-100">
      <div class="topbar-left d-flex align-items-center gap-3 min-w-0">
        <a href="tel:<?= e(preg_replace('/\s+/', '', $settings['contact_phone'])) ?>" class="topbar-item text-nowrap">
          <i class="bi bi-telephone topbar-ico-red"></i>
          <span><?= e($settings['contact_phone']) ?></span>
        </a>
        <a href="mailto:<?= e($settings['contact_email']) ?>" class="topbar-item text-nowrap">
          <i class="bi bi-envelope topbar-ico-red"></i>
          <span><?= e($settings['contact_email']) ?></span>
        </a>
        <?php $mapsUrl = trim((string) ($settings['google_maps_url'] ?? '')); ?>
        <?php if ($mapsUrl !== '' && filter_var($mapsUrl, FILTER_VALIDATE_URL)): ?>
          <a href="<?= e($mapsUrl) ?>" target="_blank" rel="noopener noreferrer" class="topbar-item topbar-address" title="<?= e($settings['contact_address']) ?>">
            <i class="bi bi-geo-alt topbar-ico-blue"></i>
            <span class="text-truncate"><?= e($settings['contact_address']) ?></span>
          </a>
        <?php else: ?>
          <span class="topbar-item topbar-address" title="<?= e($settings['contact_address']) ?>">
            <i class="bi bi-geo-alt topbar-ico-blue"></i>
            <span class="text-truncate"><?= e($settings['contact_address']) ?></span>
          </span>
        <?php endif; ?>
      </div>

      <div class="topbar-right d-flex align-items-center gap-2 flex-shrink-0">
        <?php
        $topSocials = [
            'social_linkedin'  => ['icon' => 'bi-linkedin',  'label' => 'LinkedIn',    'default' => 'https://www.linkedin.com/company/aarnik-technology'],
            'social_twitter'   => ['icon' => 'bi-twitter-x', 'label' => 'Twitter / X', 'default' => 'https://twitter.com/aarniktech'],
            'social_facebook'  => ['icon' => 'bi-facebook',  'label' => 'Facebook',    'default' => 'https://www.facebook.com/aarniktechnology'],
            'social_instagram' => ['icon' => 'bi-instagram', 'label' => 'Instagram',   'default' => 'https://www.instagram.com/aarniktechnology'],
        ];
        foreach ($topSocials as $sk => $sm):
            $su = trim((string) ($settings[$sk] ?? ''));
            if ($su === '' || !filter_var($su, FILTER_VALIDATE_URL)) {
                $su = $sm['default'];
            }
        ?>
          <a href="<?= e($su) ?>" target="_blank" rel="noopener noreferrer" class="topbar-social" aria-label="<?= e($sm['label']) ?>" title="<?= e($sm['label']) ?>">
            <i class="bi <?= e($sm['icon']) ?>"></i>
          </a>
        <?php endforeach; ?>
        <span class="topbar-sep" aria-hidden="true"></span>
        <a href="<?= e(url('contact?type=quote')) ?>" class="topbar-quote-link text-nowrap">
          Get Free Quote <span aria-hidden="true">&rarr;</span>
        </a>
      </div>
    </div>
  </div>

  <!-- Section B: White Main Navigation (~74px) -->
  <nav class="navbar navbar-expand-xl site-navbar position-relative" aria-label="Main navigation">
    <div class="container-fluid px-xl-5">
      <a class="navbar-brand py-1 me-xl-4" href="<?= e(url('/')) ?>" aria-label="<?= e($settings['site_name']) ?> Home">
        <img src="<?= e(logo_url()) ?>" alt="<?= e($settings['site_name']) ?> Logo" class="aarnik-logo-img">
      </a>

      <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="mainNav">
        <ul class="navbar-nav mx-auto align-items-xl-center gap-xl-1">
          <li class="nav-item">
            <a class="nav-link <?= is_active('/') ? 'active' : '' ?>" href="<?= e(url('/')) ?>">HOME</a>
          </li>

          <!-- COMPANY Dropdown (Exact 10 items) -->
          <li class="nav-item dropdown">
            <a class="nav-link <?= $companyActive ? 'active' : '' ?>" href="<?= e(url('about')) ?>" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              COMPANY <i class="bi bi-chevron-down nav-caret"></i>
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="<?= e(url('about')) ?>">About Us</a></li>
              <li><a class="dropdown-item" href="<?= e(url('ceo')) ?>">CEO</a></li>
              <li><a class="dropdown-item" href="<?= e(url('infrastructure')) ?>">Infrastructure</a></li>
              <li><a class="dropdown-item" href="<?= e(url('engagement-model')) ?>">Engagement Model</a></li>
              <li><a class="dropdown-item" href="<?= e(url('our-clients')) ?>">Our Clients</a></li>
              <li><a class="dropdown-item" href="<?= e(url('tool-technologies')) ?>">Tools &amp; Technology</a></li>
              <li><a class="dropdown-item" href="<?= e(url('testimonials')) ?>">Testimonials</a></li>
              <li><a class="dropdown-item" href="<?= e(url('team')) ?>">Team</a></li>
              <li><a class="dropdown-item" href="<?= e(url('life-at-aarnik-technology')) ?>">Life @ Aarnik</a></li>
              <li><a class="dropdown-item" href="<?= e(url('our-apps')) ?>">Our App</a></li>
            </ul>
          </li>

          <!-- SERVICES Compact 3-Column Balanced Mega Menu (Click SERVICES -> /service-list; Hover/Arrow -> Mega Menu) -->
          <li class="nav-item dropdown dropdown-mega">
            <div class="nav-link-split">
              <a class="nav-link <?= (is_active('/service-list') || is_active('/services')) ? 'active' : '' ?>" href="<?= e(url('service-list')) ?>">SERVICES</a>
              <button type="button" class="nav-caret-btn" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Toggle Services Menu">
                <i class="bi bi-chevron-down nav-caret"></i>
              </button>
            </div>
            <?php
            $filterNav = static fn(array $list): array => array_values(array_filter(
                $list,
                static fn(array $s): bool => !isset($s['show_in_nav']) || (int) $s['show_in_nav'] !== 0
            ));
            $webList = $filterNav($groupedServices['web-development']['services'] ?? []);
            $mobileList = $filterNav($groupedServices['mobile-development']['services'] ?? []);
            $marketingList = $filterNav($groupedServices['marketing']['services'] ?? []);
            $extraCategories = [];
            foreach ($groupedServices as $catSlug => $bundle) {
                if (in_array($catSlug, ['web-development', 'mobile-development', 'marketing'], true)) {
                    continue;
                }
                $extraItems = $filterNav($bundle['services'] ?? []);
                if (!empty($extraItems)) {
                    $extraCategories[] = [
                        'name' => strtoupper((string) ($bundle['category']['name'] ?? $catSlug)),
                        'services' => $extraItems,
                    ];
                }
            }
            $webSplit = count($webList) > 0 ? (int) ceil(count($webList) / 2) : 0;
            $webCol1 = array_slice($webList, 0, $webSplit);
            $webCol2 = array_slice($webList, $webSplit);
            ?>
            <div class="dropdown-menu dropdown-menu-mega">
              <div class="mega-inner">
                <div class="mega-grid">
                  <!-- Column 1: WEB (single heading spanning both Web columns) -->
                  <?php if (!empty($webCol1)): ?>
                  <div class="mega-col">
                    <div class="mega-col-title">WEB</div>
                    <div class="mega-list">
                      <?php foreach ($webCol1 as $srv): ?>
                        <a class="mega-service-link" href="<?= e(url('services/' . $srv['slug'])) ?>">
                          <?= service_icon($srv, 22) ?>
                          <span><?= e($srv['name']) ?></span>
                        </a>
                      <?php endforeach; ?>
                    </div>
                  </div>
                  <?php endif; ?>

                  <!-- Column 2: WEB Continued (spacer aligns cleanly without duplicate WEB text) -->
                  <?php if (!empty($webCol2)): ?>
                  <div class="mega-col">
                    <div class="mega-col-title mega-col-title-spacer d-none d-xl-block" aria-hidden="true">&nbsp;</div>
                    <div class="mega-list">
                      <?php foreach ($webCol2 as $srv): ?>
                        <a class="mega-service-link" href="<?= e(url('services/' . $srv['slug'])) ?>">
                          <?= service_icon($srv, 22) ?>
                          <span><?= e($srv['name']) ?></span>
                        </a>
                      <?php endforeach; ?>
                    </div>
                  </div>
                  <?php endif; ?>

                  <!-- Column 3: MOBILE, MARKETING & any extra categories -->
                  <div class="mega-col">
                    <?php if (!empty($mobileList)): ?>
                      <div class="mega-col-title">MOBILE</div>
                      <div class="mega-list mb-3">
                        <?php foreach ($mobileList as $srv): ?>
                          <a class="mega-service-link" href="<?= e(url('services/' . $srv['slug'])) ?>">
                            <?= service_icon($srv, 22) ?>
                            <span><?= e($srv['name']) ?></span>
                          </a>
                        <?php endforeach; ?>
                      </div>
                    <?php endif; ?>

                    <?php if (!empty($marketingList)): ?>
                      <div class="mega-col-title">MARKETING</div>
                      <div class="mega-list<?= !empty($extraCategories) ? ' mb-3' : '' ?>">
                        <?php foreach ($marketingList as $srv): ?>
                          <a class="mega-service-link" href="<?= e(url('services/' . $srv['slug'])) ?>">
                            <?= service_icon($srv, 22) ?>
                            <span><?= e($srv['name']) ?></span>
                          </a>
                        <?php endforeach; ?>
                      </div>
                    <?php endif; ?>

                    <?php foreach ($extraCategories as $ec): ?>
                      <div class="mega-col-title"><?= e($ec['name']) ?></div>
                      <div class="mega-list mb-2">
                        <?php foreach ($ec['services'] as $srv): ?>
                          <a class="mega-service-link" href="<?= e(url('services/' . $srv['slug'])) ?>">
                            <?= service_icon($srv, 22) ?>
                            <span><?= e($srv['name']) ?></span>
                          </a>
                        <?php endforeach; ?>
                      </div>
                    <?php endforeach; ?>
                  </div>
                </div>

                <div class="mega-compact-action">
                  <a href="<?= e(url('service-list')) ?>" class="mega-view-all-link">View All Services <i class="bi bi-arrow-right ms-1"></i></a>
                </div>
              </div>
            </div>
          </li>

          <li class="nav-item">
            <a class="nav-link <?= (is_active('/products-list') || is_active('/products')) ? 'active' : '' ?>" href="<?= e(url('products-list')) ?>">PRODUCTS</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= (is_active('/portfolio-list') || is_active('/portfolio')) ? 'active' : '' ?>" href="<?= e(url('portfolio-list')) ?>">PORTFOLIO</a>
          </li>

          <!-- CAREER Dropdown (Exact 4 items) -->
          <li class="nav-item dropdown">
            <a class="nav-link <?= $careerActive ? 'active' : '' ?>" href="<?= e(url('hiring')) ?>" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              CAREER <i class="bi bi-chevron-down nav-caret"></i>
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="<?= e(url('hiring')) ?>">Hiring</a></li>
              <li><a class="dropdown-item" href="<?= e(url('apply-for-job')) ?>">Apply For Job</a></li>
              <li><a class="dropdown-item" href="<?= e(url('internship')) ?>">Internship</a></li>
              <li><a class="dropdown-item" href="<?= e(url('apply-for-internship')) ?>">Apply For Internship</a></li>
            </ul>
          </li>

          <li class="nav-item">
            <a class="nav-link <?= is_active('/blogs') ? 'active' : '' ?>" href="<?= e(url('blogs')) ?>">BLOGS</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= is_active('/contact') ? 'active' : '' ?>" href="<?= e(url('contact')) ?>">CONTACT</a>
          </li>
        </ul>

        <!-- Right Dual CTA Buttons: Red Internship -> /internship-in-ahmedabad | Navy Training -> /training-in-ahmedabad -->
        <div class="d-flex flex-column flex-xl-row gap-2 ms-xl-2 mt-3 mt-xl-0">
          <a href="<?= e(url('internship-in-ahmedabad')) ?>" class="nav-cta-btn nav-cta-internship"><?= e($settings['nav_internship_label'] ?? 'Internship') ?></a>
          <a href="<?= e(url('training-in-ahmedabad')) ?>" class="nav-cta-btn nav-cta-training"><?= e($settings['nav_training_label'] ?? 'Training') ?></a>
        </div>
      </div>
    </div>
  </nav>
</header>

<main>
  <?= $content ?? '' ?>
</main>

<!-- Global Footer (matched to Next.js Footer.tsx) -->
<footer class="site-footer mt-5" style="background:#0B1528;">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-4">
        <a href="<?= e(url('/')) ?>" class="d-inline-block mb-3">
          <img src="<?= e(logo_url()) ?>" alt="<?= e($settings['site_name']) ?> Logo" class="aarnik-logo-footer">
        </a>
        <p class="mb-3 small"><?= e($settings['footer_about']) ?></p>
        <ul class="list-unstyled footer-links small mb-3">
          <li class="d-flex align-items-center gap-2"><i class="bi bi-telephone text-danger"></i><a href="tel:<?= e(preg_replace('/\s+/', '', $settings['contact_phone'])) ?>"><?= e($settings['contact_phone']) ?></a></li>
          <li class="d-flex align-items-center gap-2"><i class="bi bi-envelope text-danger"></i><a href="mailto:<?= e($settings['contact_email']) ?>"><?= e($settings['contact_email']) ?></a></li>
          <li class="d-flex align-items-start gap-2"><i class="bi bi-geo-alt text-primary mt-1"></i><span><?= e($settings['contact_address']) ?></span></li>
        </ul>
        <div class="d-flex flex-wrap gap-2">
          <?php
          $socialDefs = [
              'social_linkedin'  => ['icon' => 'bi-linkedin',  'label' => 'LinkedIn',    'bg' => '#0A66C2', 'default' => 'https://www.linkedin.com/company/aarnik-technology'],
              'social_twitter'   => ['icon' => 'bi-twitter-x', 'label' => 'Twitter / X', 'bg' => '#111111', 'default' => 'https://twitter.com/aarniktech'],
              'social_facebook'  => ['icon' => 'bi-facebook',  'label' => 'Facebook',    'bg' => '#1877F2', 'default' => 'https://www.facebook.com/aarniktechnology'],
              'social_instagram' => ['icon' => 'bi-instagram', 'label' => 'Instagram',   'bg' => '#E4405F', 'default' => 'https://www.instagram.com/aarniktechnology'],
          ];
          foreach ($socialDefs as $sKey => $sMeta):
              $sUrl = trim((string) ($settings[$sKey] ?? ''));
              if ($sUrl === '' || !filter_var($sUrl, FILTER_VALIDATE_URL)) $sUrl = $sMeta['default'];
          ?>
            <a href="<?= e($sUrl) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= e($sMeta['label']) ?>"
               class="btn btn-sm text-white d-inline-flex align-items-center justify-content-center"
               style="background:<?= e($sMeta['bg']) ?>;width:34px;height:34px;border-radius:8px;border:none;">
              <i class="bi <?= e($sMeta['icon']) ?>"></i>
            </a>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="col-6 col-lg-3">
        <h5>Our Services</h5>
        <ul class="list-unstyled footer-links small">
          <?php foreach (array_slice(PublicData::services(true), 0, 8) as $fs): ?>
            <li><a href="<?= e(url('services/' . $fs['slug'])) ?>"><?= e($fs['name']) ?></a></li>
          <?php endforeach; ?>
          <li><a href="<?= e(url('service-list')) ?>" class="fw-semibold text-white">All Services &rarr;</a></li>
        </ul>
      </div>

      <div class="col-6 col-lg-2">
        <h5>Quick Links</h5>
        <ul class="list-unstyled footer-links small">
          <li><a href="<?= e(url('about')) ?>">About Company</a></li>
          <li><a href="<?= e(url('ceo')) ?>">CEO &amp; Leadership</a></li>
          <li><a href="<?= e(url('products-list')) ?>">Our Products</a></li>
          <li><a href="<?= e(url('portfolio-list')) ?>">Portfolio</a></li>
          <li><a href="<?= e(url('hiring')) ?>">Careers</a></li>
          <li><a href="<?= e(url('internship')) ?>">Internships</a></li>
          <li><a href="<?= e(url('training')) ?>">IT Training</a></li>
          <li><a href="<?= e(url('workshops')) ?>">Workshops</a></li>
          <li><a href="<?= e(url('faq')) ?>">FAQs</a></li>
          <li><a href="<?= e(url('testimonials')) ?>">Testimonials</a></li>
          <li><a href="<?= e(url('blogs')) ?>">Blogs</a></li>
          <li><a href="<?= e(url('contact')) ?>">Contact Us</a></li>
        </ul>
      </div>

      <div class="col-lg-3">
        <h5>Hire Dedicated</h5>
        <ul class="list-unstyled footer-links small mb-3">
          <li><a href="<?= e(url('hire/php-laravel-developer')) ?>">Hire PHP / Laravel Developer</a></li>
          <li><a href="<?= e(url('hire/graphic-designer')) ?>">Hire Graphic Designer</a></li>
          <li><a href="<?= e(url('hire/content-writer')) ?>">Hire Content Writer</a></li>
          <li><a href="<?= e(url('hire/social-media-manager')) ?>">Hire Social Media Manager</a></li>
          <li><a href="<?= e(url('hire/business-development-executive')) ?>">Hire Business Development</a></li>
        </ul>
        <a href="<?= e(url('contact?type=quote')) ?>" class="btn btn-brand-red btn-sm px-3">Get a Free Quote &rarr;</a>
      </div>
    </div>

    <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
      <div>&copy; <?= date('Y') ?> <?= e($settings['copyright_text']) ?></div>
      <div class="d-flex gap-3">
        <a href="<?= e(url('privacy-policy')) ?>">Privacy Policy</a>
        <a href="<?= e(url('terms-and-conditions')) ?>">Terms &amp; Conditions</a>
        <a href="<?= e(url('sitemap.xml')) ?>">Sitemap</a>
        <a href="<?= e(url('admin')) ?>">Admin</a>
      </div>
    </div>
  </div>
</footer>

<!-- Floating WhatsApp Button (only uses configured Aarnik number) -->
<?php if (strlen($waDigits) >= 8): ?>
<a href="https://wa.me/<?= e($waDigits) ?>?text=<?= $waMsg ?>" target="_blank" rel="noopener" class="wa-float" aria-label="Chat on WhatsApp">
  <i class="bi bi-whatsapp"></i>
</a>
<?php endif; ?>

<!-- Support Enquiry Launcher (Honest enquiry widget — no fake live agent) -->
<button type="button" class="support-float-btn" data-bs-toggle="modal" data-bs-target="#supportEnquiryModal" aria-label="Quick Enquiry Support">
  <i class="bi bi-chat-dots-fill"></i><span class="d-none d-sm-inline">Quick Enquiry</span>
</button>

<div class="modal fade" id="supportEnquiryModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header" style="background: var(--dark-navy); color: #fff;">
        <div>
          <h5 class="modal-title text-white mb-0">Aarnik Technology Support</h5>
          <small class="text-white-50"><?= e($supportStatus) ?></small>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form method="POST" action="<?= e(url('forms/contact')) ?>" data-ajax-form>
          <?= Csrf::field() ?>
          <input type="text" name="website_url_hp" class="d-none" tabindex="-1" autocomplete="off">
          <input type="hidden" name="enquiry_type" value="contact">
          <input type="hidden" name="subject" value="Quick Support Widget Enquiry">
          <div class="form-feedback"></div>
          <div class="mb-2"><input type="text" name="full_name" class="form-control" placeholder="Your Name *" required></div>
          <div class="mb-2"><input type="email" name="email" class="form-control" placeholder="Your Email *" required></div>
          <div class="mb-2"><input type="text" name="phone" class="form-control" placeholder="Your Contact Number *" required></div>
          <div class="mb-3"><textarea name="message" class="form-control" rows="3" placeholder="How can we help you? *" required></textarea></div>
          <button type="submit" class="btn btn-brand-red w-100">Send Enquiry</button>
        </form>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e(asset('js/site.js')) ?>"></script>
</body>
</html>
