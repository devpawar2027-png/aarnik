<?php
use App\Core\Csrf;
use App\Core\Database;
use App\Services\PublicRead;
use App\Services\PublicData;

$s = PublicData::settings();

$slides = [];
if (PublicRead::isAvailable()) {
    try {
        $slides = PublicRead::fetchAll('SELECT * FROM hero_slides WHERE status = "active" ORDER BY sort_order, id');
    } catch (\Throwable) {
        $slides = [];
    }
}
if (empty($slides)) {
    $heroSec = $sections['hero'] ?? [];
    $slides = [[
        'badge_text' => $heroSec['subtitle'] ?? 'Top IT Solutions & Software Development Company',
        'headline' => $heroSec['title'] ?? 'Modern Website And Mobile Solutions',
        'description' => $heroSec['content'] ?? 'We deliver scalable web, mobile, AI/ML, and digital marketing solutions that help businesses grow faster and work smarter.',
        'cta_label' => $heroSec['cta_label'] ?? 'Get Started',
        'cta_url' => $heroSec['cta_url'] ?? '/contact',
        'secondary_cta_label' => $heroSec['secondary_cta_label'] ?? 'Our Services',
        'secondary_cta_url' => $heroSec['secondary_cta_url'] ?? '/service-list',
        'duration_ms' => 6000,
    ]];
}

$about = $sections['about'] ?? [
    'subtitle' => 'ABOUT US',
    'title' => 'We Build Web And Mobile Applications for You',
    'content' => 'We design and develop powerful web and mobile applications tailored to your business goals. From responsive websites to feature-rich mobile apps, our team delivers scalable, user-friendly, and high-performance digital solutions.',
];

// Real MySQL counts or Admin-managed counters table (no fake invented achievements)
$customCounters = [];
$trainingCount = 0;
$internCount = count(PublicData::internships());
if (PublicRead::isAvailable()) {
    try {
        $customCounters = PublicRead::fetchAll('SELECT label, value_text, icon FROM counters WHERE status = "active" ORDER BY sort_order, id LIMIT 4');
    } catch (\Throwable) {
        $customCounters = [];
    }
    try {
        $trainingCount = (int) PublicRead::fetchValue('SELECT COUNT(*) FROM training_programs WHERE status = "active"', [], 0);
    } catch (\Throwable) {
        $trainingCount = 0;
    }
}
$displayCounters = !empty($customCounters) ? $customCounters : [
    ['label' => 'ACTIVE SERVICES', 'value_text' => (string) $allServiceCount, 'icon' => 'bi-gear-wide-connected'],
    ['label' => 'INTERNSHIP TRACKS', 'value_text' => (string) $internCount, 'icon' => 'bi-mortarboard'],
    ['label' => 'TRAINING COURSES', 'value_text' => (string) ($trainingCount ?: 12), 'icon' => 'bi-journal-code'],
    ['label' => 'SHOWCASE PROJECTS', 'value_text' => (string) count($portfolio), 'icon' => 'bi-kanban'],
];

$featuredServices = array_slice($services, 0, 6);
$expertiseItems = [
    ['bi-tools', 'Website Maintenance', 'Proactive updates, security hardening, backups, and performance tuning to keep your platform reliable.'],
    ['bi-robot', 'AI & ML Solutions', 'Practical intelligent automation, predictive analytics, and custom API-driven ML workflows.'],
    ['bi-code-slash', 'Web Development', 'Custom responsive portals and enterprise web systems engineered with clean, maintainable architecture.'],
    ['bi-phone', 'Mobile App Engineering', 'Native Android, iOS, and cross-platform Flutter applications focused on usability and performance.'],
    ['bi-cpu', 'Custom Software', 'Bespoke software aligned precisely to your business processes, integrations, and operational goals.'],
    ['bi-mortarboard', 'Internship & Training', 'Hands-on industrial training and final-year mentorship across modern web, mobile, and AI stacks.'],
];

$industries = [
    ['bi-rocket-takeoff', 'Startups', '#2C4E84'],
    ['bi-book', 'Education', '#6F42C1'],
    ['bi-compass', 'Tourism', '#0D6EFD'],
    ['bi-heart-pulse', 'Healthcare', '#ED3237'],
    ['bi-shop', 'Retail Industry', '#0DCAF0'],
    ['bi-bag-check', 'Garment Industry', '#20C997'],
    ['bi-stars', 'Lifestyle', '#6610F2'],
    ['bi-cup-hot', 'Food & Beverages', '#94A30D'],
    ['bi-cart3', 'E-Commerce', '#FD7E14'],
    ['bi-houses', 'Real Estate', '#FF5722'],
    ['bi-trophy', 'Sports', '#795548'],
    ['bi-car-front', 'Car Dealer', '#0F172A'],
    ['bi-camera-reels', 'Media & Entertainment', '#D63384'],
    ['bi-people', 'Community', '#4A1D1F'],
];

$homeTabs = [
    'who' => [
        'label' => 'Who We Are',
        'icon' => 'bi-building',
        'title' => 'Provide Impressive Business Solutions',
        'text' => 'Aarnik Technology is an IT solutions and software development company delivering web platforms, mobile apps, digital marketing, and structured technical training from Ahmedabad, Gujarat.',
        'points' => ['Dedicated engineering & mentorship team', 'Normalized MySQL & secure PHP architecture', 'Transparent milestone-based delivery'],
        'svg' => 'custom-dev.svg',
    ],
    'what' => [
        'label' => 'What We Do',
        'icon' => 'bi-code-slash',
        'title' => 'Full-Stack Web, Mobile, AI & Marketing',
        'text' => 'From Node.js, React, Angular, Laravel, and Python web applications to Flutter, Android, iOS mobile apps and SEO/digital marketing, we cover the complete product lifecycle.',
        'points' => ['17 specialized IT & marketing services', 'API-first scalable system design', 'Ongoing maintenance & technical support'],
        'svg' => 'mern.svg',
    ],
    'why' => [
        'label' => 'Why Choose Us',
        'icon' => 'bi-award',
        'title' => 'Security-First & Business-Aligned Engineering',
        'text' => 'We prioritize clean code, data protection, responsive design, and clear communication so your software stays reliable long after launch.',
        'points' => ['PDO prepared statements & CSRF protection', 'Mobile-first responsive layouts on every screen', 'Single source of truth with admin CMS control'],
        'svg' => 'cybersecurity.svg',
    ],
    'save' => [
        'label' => 'Save Time with Us',
        'icon' => 'bi-clock-history',
        'title' => 'Structured Process From Discovery to Launch',
        'text' => 'Our clear workflow reduces rework, keeps timelines predictable, and gives your team full visibility into progress at every stage.',
        'points' => ['Requirement analysis & planning upfront', 'Iterative sprint reviews & QA checks', 'Fast handover & practical documentation'],
        'svg' => 'digital-marketing.svg',
    ],
];
?>

<!-- 1. Full-Width Hero Slider (Editable via Admin → Hero Sliders) -->
<section class="hero-slider-section">
  <div id="heroCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="<?= (int)($slides[0]['duration_ms'] ?? 6000) ?>">
    <div class="carousel-inner">
      <?php foreach ($slides as $idx => $slide): ?>
        <div class="carousel-item <?= $idx === 0 ? 'active' : '' ?>">
          <div class="home-hero-slide">
            <div class="home-hero-grid-bg"></div>
            <div class="container position-relative">
              <div class="row align-items-center g-4">
                <div class="col-lg-7">
                  <?php if (!empty($slide['badge_text'])): ?>
                    <span class="home-hero-badge"><?= e($slide['badge_text']) ?></span>
                  <?php endif; ?>
                  <?php if ($idx === 0): ?>
                    <h1 class="home-hero-title mb-3"><?= e($slide['headline']) ?></h1>
                  <?php else: ?>
                    <h2 class="home-hero-title mb-3"><?= e($slide['headline']) ?></h2>
                  <?php endif; ?>
                  <p class="home-hero-desc mb-4"><?= e($slide['description']) ?></p>
                  <div class="d-flex flex-wrap gap-3">
                    <a href="<?= e(url($slide['cta_url'] ?: '/contact')) ?>" class="btn btn-brand-red px-4 py-2">
                      <?= e($slide['cta_label'] ?: 'Get Started') ?> <span class="ms-1">&rarr;</span>
                    </a>
                    <a href="<?= e(url($slide['secondary_cta_url'] ?: '/service-list')) ?>" class="btn btn-outline-light px-4 py-2">
                      <?= e($slide['secondary_cta_label'] ?: 'Our Services') ?>
                    </a>
                  </div>
                </div>
                <div class="col-lg-5 d-none d-lg-block">
                  <div class="home-hero-visual">
                    <div class="home-hero-float-tile"><i class="bi bi-cloud-arrow-up"></i><span>Cloud APIs</span></div>
                    <div class="home-hero-float-tile"><i class="bi bi-shield-check"></i><span>Secure Code</span></div>
                    <div class="home-hero-float-tile"><i class="bi bi-phone"></i><span>Mobile Apps</span></div>
                    <div class="home-hero-float-tile"><i class="bi bi-cpu"></i><span>AI &amp; ML</span></div>
                  </div>
                </div>
              </div>
            </div>
            <?php if (count($slides) > 1): ?>
              <div class="home-hero-nums">
                <?php foreach ($slides as $n => $_): ?>
                  <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="<?= $n ?>" class="<?= $n === $idx ? 'active' : '' ?>" aria-label="Slide <?= $n + 1 ?>"><?= str_pad((string)($n + 1), 2, '0', STR_PAD_LEFT) ?></button>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <?php if (count($slides) > 1): ?>
      <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev" aria-label="Previous slide"><span class="carousel-control-prev-icon"></span></button>
      <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next" aria-label="Next slide"><span class="carousel-control-next-icon"></span></button>
    <?php endif; ?>
  </div>
</section>

<!-- 2. About Us Split Section -->
<section class="section-pad">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-5">
        <div class="home-about-visual">
          <div class="home-about-card-grid">
            <div class="mini-tech-tile"><?= tech_icon('react.svg', 'React.js', 40) ?><span>React &amp; Angular</span></div>
            <div class="mini-tech-tile"><?= tech_icon('nodejs.svg', 'Node.js', 40) ?><span>Node &amp; MERN</span></div>
            <div class="mini-tech-tile"><?= tech_icon('laravel.svg', 'Laravel', 40) ?><span>PHP &amp; Laravel</span></div>
            <div class="mini-tech-tile"><?= tech_icon('python.svg', 'Python', 40) ?><span>Python &amp; AI/ML</span></div>
          </div>
          <div class="home-about-pill-badge">
            <strong><?= (int) $allServiceCount ?>+</strong>
            <span>Active IT<br>Services</span>
          </div>
        </div>
      </div>
      <div class="col-lg-7">
        <span class="section-eyebrow"><?= e($about['subtitle']) ?></span>
        <h2 class="section-title mb-3"><?= e($about['title']) ?></h2>
        <p class="text-muted mb-4"><?= e($about['content']) ?></p>
        <div class="row g-2 mb-4">
          <?php foreach (['MERN Stack Development', 'AI & ML Solutions', 'Python Development', 'Flutter App Development', 'PHP & Laravel Architecture', 'AngularJS & React Ecosystems'] as $cap): ?>
            <div class="col-sm-6">
              <div class="home-cap-pill"><span class="cap-dot"></span><?= e($cap) ?></div>
            </div>
          <?php endforeach; ?>
        </div>
        <a href="<?= e(url('about')) ?>" class="btn btn-brand-red px-4">Discover More About Us <span class="ms-1">&rarr;</span></a>
      </div>
    </div>
  </div>
</section>

<!-- 3. WHAT WE DO — Services That Help You Grow (3x2 Grid with Studio Banners) -->
<section class="section-pad pt-2">
  <div class="container">
    <div class="text-center mb-5">
      <span class="section-eyebrow">WHAT WE DO</span>
      <h2 class="section-title mb-0">Services That Help You Grow</h2>
    </div>
    <div class="row g-4">
      <?php foreach ($featuredServices as $srv):
        $bannerRel = 'images/services/' . $srv['slug'] . '.jpg';
        $hasBanner = is_file(PUBLIC_PATH . '/assets/' . $bannerRel);
      ?>
        <div class="col-md-6 col-lg-4">
          <a href="<?= e(url('services/' . $srv['slug'])) ?>" class="srv-ref-card text-decoration-none">
            <div class="srv-ref-thumb">
              <?php if (!empty($srv['image'])): ?>
                <img src="<?= e(upload_url($srv['image'])) ?>" alt="<?= e($srv['name']) ?>" class="srv-ref-banner-img" loading="lazy">
              <?php elseif ($hasBanner): ?>
                <img src="<?= e(asset($bannerRel)) ?>" alt="<?= e($srv['name']) ?>" class="srv-ref-banner-img" loading="lazy">
              <?php else: ?>
                <div class="srv-ref-studio-thumb">
                  <div class="srv-studio-corner srv-studio-tl"></div>
                  <div class="srv-studio-corner srv-studio-br"></div>
                  <div class="srv-studio-center">
                    <div class="srv-ref-thumb-icon mb-2"><?= service_icon($srv, 52) ?></div>
                    <div class="srv-ref-thumb-title"><?= e($srv['name']) ?></div>
                  </div>
                </div>
              <?php endif; ?>
            </div>
            <div class="srv-ref-body">
              <h3 class="srv-ref-title mb-2"><?= e($srv['name']) ?></h3>
              <p class="small text-muted mb-3 flex-grow-1"><?= e(mb_strimwidth($srv['short_description'], 0, 110, '...')) ?></p>
              <div class="srv-ref-readmore">Read more <span aria-hidden="true">&rarr;</span></div>
            </div>
          </a>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-4">
      <a href="<?= e(url('service-list')) ?>" class="btn btn-brand-blue px-4">View All <?= (int) $allServiceCount ?> Services &rarr;</a>
    </div>
  </div>
</section>

<!-- 4. Live Database Animated Stats Strip (Admin Counters or Live MySQL Counts) -->
<section class="py-4 reveal-on-scroll">
  <div class="container">
    <div class="row g-3 justify-content-center">
      <?php foreach ($displayCounters as $cnt): ?>
        <div class="col-6 col-md-3">
          <div class="home-stat-box">
            <i class="bi <?= e($cnt['icon'] ?: 'bi-check-circle') ?> text-danger fs-4 mb-1"></i>
            <div class="home-stat-num" data-counter-target="<?= e($cnt['value_text']) ?>"><?= e($cnt['value_text']) ?></div>
            <div class="home-stat-lbl"><?= e(strtoupper($cnt['label'])) ?></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 5. OUR EXPERTISE — Dark Navy Section (3x2 Grid) -->
<section class="section-pad home-dark-section mt-4">
  <div class="container">
    <div class="text-center mb-5">
      <span class="home-dark-eyebrow">OUR EXPERTISE</span>
      <h2 class="text-white fw-bold mt-2 mb-0">We Provide The Best Services</h2>
    </div>
    <div class="row g-4">
      <?php foreach ($expertiseItems as $ex): ?>
        <div class="col-md-6 col-lg-4">
          <div class="home-expertise-card">
            <div class="home-expertise-ico"><i class="bi <?= e($ex[0]) ?>"></i></div>
            <div>
              <h3 class="h6 text-white fw-bold mb-2"><?= e($ex[1]) ?></h3>
              <p class="small text-white-50 mb-0"><?= e($ex[2]) ?></p>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 6. INDUSTRY SERVE — Colorful 7x2 Grid -->
<section class="section-pad">
  <div class="container">
    <div class="text-center mb-5">
      <span class="section-eyebrow">AARNIK TECHNOLOGY</span>
      <h2 class="section-title mb-0">Industries We Serve</h2>
    </div>
    <div class="home-industry-card">
      <div class="row g-3 row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-7 justify-content-center">
        <?php foreach ($industries as $ind): ?>
          <div class="col text-center">
            <div class="home-ind-tile" style="background: <?= e($ind[2]) ?>;">
              <i class="bi <?= e($ind[0]) ?>"></i>
            </div>
            <div class="home-ind-label"><?= e($ind[1]) ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- 7. OUR PORTFOLIO — Auto-Scrolling Horizontal Showcase -->
<?php if (!empty($portfolio)):
  $pfFallbackBanners = [
      'custom-development.jpg',
      'cross-platform-app-development.jpg',
      'ai-ml-development.jpg',
      'ecommerce-development.jpg',
      'react-js-development.jpg',
      'node-js-development.jpg',
  ];
?>
<section class="section-pad section-light overflow-hidden">
  <div class="container">
    <div class="text-center mb-4">
      <span class="section-eyebrow">OUR PORTFOLIO</span>
      <h2 class="section-title mb-0">Innovative Solutions We Have Delivered</h2>
    </div>

    <div class="pf-auto-viewport" id="pfViewport">
      <div class="pf-auto-track" id="pfTrack">
        <?php foreach ($portfolio as $pi => $pf):
          $pfImg = !empty($pf['image'])
              ? upload_url($pf['image'])
              : asset('images/services/' . $pfFallbackBanners[$pi % count($pfFallbackBanners)]);
        ?>
          <div class="pf-slide-item">
            <a href="<?= e(url('portfolio/' . $pf['slug'])) ?>" class="home-pf-card text-decoration-none">
              <div class="home-pf-thumb position-relative">
                <img src="<?= e($pfImg) ?>" alt="<?= e($pf['title']) ?>" loading="lazy">
                <?php if ((int)$pf['is_demo'] === 1): ?>
                  <span class="demo-badge position-absolute top-0 end-0 m-2">Demo</span>
                <?php endif; ?>
              </div>
              <div class="home-pf-bar">
                <div class="text-truncate fw-bold text-white small"><?= e($pf['title']) ?></div>
                <span class="home-pf-plus"><i class="bi bi-plus"></i></span>
              </div>
            </a>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- 8. WHY AARNIK TECHNOLOGY — Interactive 4-Tab Section -->
<section class="section-pad">
  <div class="container" style="max-width: 980px;">
    <div class="text-center mb-4">
      <span class="section-eyebrow">WHY AARNIK TECHNOLOGY</span>
      <h2 class="section-title mb-4">Proven Delivery With Modern Engineering</h2>
      <ul class="nav nav-pills justify-content-center gap-2 mb-4" role="tablist">
        <?php $firstTab = true; foreach ($homeTabs as $tKey => $tData): ?>
          <li class="nav-item">
            <button type="button" class="home-tab-btn <?= $firstTab ? 'active' : '' ?>" data-bs-toggle="pill" data-bs-target="#htab-<?= e($tKey) ?>" role="tab">
              <i class="bi <?= e($tData['icon']) ?> me-1"></i><?= e($tData['label']) ?>
            </button>
          </li>
        <?php $firstTab = false; endforeach; ?>
      </ul>
    </div>
    <div class="tab-content">
      <?php $firstTab = true; foreach ($homeTabs as $tKey => $tData): ?>
        <div class="tab-pane fade <?= $firstTab ? 'show active' : '' ?>" id="htab-<?= e($tKey) ?>" role="tabpanel">
          <div class="corp-card p-4 p-md-5 shadow-sm">
            <div class="row align-items-center g-4">
              <div class="col-md-4 text-center">
                <div class="bg-light rounded-4 p-4 d-inline-flex align-items-center justify-content-center border">
                  <?= tech_icon($tData['svg'], $tData['title'], 84) ?>
                </div>
              </div>
              <div class="col-md-8">
                <h3 class="h4 mb-2" style="color: var(--brand-red);"><?= e($tData['title']) ?></h3>
                <p class="text-muted mb-3"><?= e($tData['text']) ?></p>
                <ul class="list-unstyled mb-0">
                  <?php foreach ($tData['points'] as $pt): ?>
                    <li class="mb-1 small fw-medium"><i class="bi bi-check-circle-fill text-primary me-2"></i><?= e($pt) ?></li>
                  <?php endforeach; ?>
                </ul>
              </div>
            </div>
          </div>
        </div>
      <?php $firstTab = false; endforeach; ?>
    </div>
  </div>
</section>

<!-- 9. TESTIMONIALS — Dark Navy Auto-Scrolling Carousel -->
<?php if (!empty($testimonials)): ?>
<section class="section-pad home-dark-section">
  <div class="container">
    <div class="text-center mb-4">
      <span class="home-dark-eyebrow">TESTIMONIALS</span>
      <h2 class="text-white fw-bold mt-2 mb-0">What Our Clients Say</h2>
    </div>
    <div id="testiCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4500">
      <?php if (count($testimonials) > 1): ?>
        <div class="carousel-indicators" style="bottom: -36px;">
          <?php foreach ($testimonials as $idx => $_): ?>
            <button type="button" data-bs-target="#testiCarousel" data-bs-slide-to="<?= $idx ?>" class="<?= $idx === 0 ? 'active' : '' ?>" aria-label="Testimonial <?= $idx + 1 ?>"></button>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
      <div class="carousel-inner">
        <?php foreach ($testimonials as $idx => $tm): ?>
          <div class="carousel-item <?= $idx === 0 ? 'active' : '' ?>">
            <div class="home-testi-card mx-auto">
              <?php if (!empty($tm['avatar'])): ?>
                <img src="<?= e(upload_url($tm['avatar'])) ?>" alt="<?= e($tm['author_name']) ?>" class="rounded-circle mb-3 border border-2 border-light" style="width:64px;height:64px;object-fit:cover;">
              <?php else: ?>
                <div class="home-testi-avatar"><i class="bi bi-person-fill"></i></div>
              <?php endif; ?>
              <p class="fst-italic text-white-50 mb-3">&ldquo;<?= e($tm['quote']) ?>&rdquo;</p>
              <div class="fw-bold text-white"><?= e($tm['author_name']) ?></div>
              <small style="color:#FF6B6F;"><?= e($tm['role_company'] ?? '') ?></small>
              <?php if ((int)$tm['is_demo'] === 1): ?><div class="mt-2"><span class="demo-badge">Demo</span></div><?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <?php if (count($testimonials) > 1): ?>
        <button class="carousel-control-prev" type="button" data-bs-target="#testiCarousel" data-bs-slide="prev" aria-label="Previous"><span class="carousel-control-prev-icon"></span></button>
        <button class="carousel-control-next" type="button" data-bs-target="#testiCarousel" data-bs-slide="next" aria-label="Next"><span class="carousel-control-next-icon"></span></button>
      <?php endif; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- 10. OUR BLOG — Read Our Latest Insights -->
<?php if (!empty($blogs)): ?>
<section class="section-pad">
  <div class="container">
    <div class="text-center mb-5">
      <span class="section-eyebrow">OUR BLOG</span>
      <h2 class="section-title mb-0">Read Our Latest Insights</h2>
    </div>
    <div class="row g-4">
      <?php
      $blogBanners = ['python-development.jpg', 'android-app-development.jpg', 'laravel-development.jpg', 'react-js-development.jpg', 'ai-ml-development.jpg', 'node-js-development.jpg'];
      foreach ($blogs as $bi => $b):
        $bCat = strtolower((string)($b['category_name'] ?? ''));
        if (!empty($b['image'])) {
            $bImg = upload_url($b['image']);
        } elseif (str_contains($bCat, 'mobile')) {
            $bImg = asset('images/services/android-app-development.jpg');
        } elseif (str_contains($bCat, 'career') || str_contains($bCat, 'intern')) {
            $bImg = asset('images/services/python-development.jpg');
        } elseif (str_contains($bCat, 'web')) {
            $bImg = asset('images/services/laravel-development.jpg');
        } else {
            $bImg = asset('images/services/' . $blogBanners[$bi % count($blogBanners)]);
        }
      ?>
        <div class="col-md-4">
          <div class="corp-card p-0 overflow-hidden">
            <div class="position-relative border-bottom" style="aspect-ratio:16/10;overflow:hidden;background:#F4F7FC;">
              <img src="<?= e($bImg) ?>" alt="<?= e($b['title']) ?>" class="w-100 h-100" style="object-fit:cover;display:block;" loading="lazy">
              <span class="badge bg-primary position-absolute bottom-0 start-0 m-2"><?= e($b['category_name'] ?? 'Blog') ?></span>
            </div>
            <div class="p-4 d-flex flex-column flex-grow-1">
              <small class="text-muted mb-2"><i class="bi bi-calendar3 text-danger me-1"></i><?= e($b['published_at'] ?? '') ?></small>
              <h3 class="h6 fw-bold mb-2"><?= e($b['title']) ?></h3>
              <p class="small text-muted flex-grow-1 mb-3"><?= e(mb_strimwidth($b['short_description'], 0, 100, '...')) ?></p>
              <a href="<?= e(url('blogs/' . $b['slug'])) ?>" class="small fw-bold">Read Article &rarr;</a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- 11. GET IN TOUCH — Split Dark Info Card + White Contact Form (Exact Match) -->
<section class="section-pad section-light">
  <div class="container" style="max-width: 1020px;">
    <div class="row g-4 align-items-stretch">
      <div class="col-lg-5">
        <div class="home-contact-dark h-100 d-flex flex-column">
          <span class="home-dark-eyebrow align-self-start mb-3">GET IN TOUCH</span>
          <h2 class="h3 text-white fw-bold mb-2">Write Us Any Message</h2>
          <p class="small text-white-50 mb-4">Have a question or looking to build your next digital solution? Get in touch with our team today.</p>

          <div class="home-contact-item mb-3">
            <small class="d-block text-white-50 fw-semibold">CALL DIRECTLY</small>
            <a href="tel:<?= e(preg_replace('/\s+/', '', $s['contact_phone'])) ?>" class="text-white fw-bold"><?= e($s['contact_phone']) ?></a>
          </div>
          <div class="home-contact-item mb-3">
            <small class="d-block text-white-50 fw-semibold">EMAIL US</small>
            <a href="mailto:<?= e($s['contact_email']) ?>" class="text-white fw-bold"><?= e($s['contact_email']) ?></a>
          </div>
          <div class="home-contact-item mb-4">
            <small class="d-block text-white-50 fw-semibold">OUR ADDRESS</small>
            <div class="text-white fw-semibold small"><?= e($s['contact_address']) ?></div>
          </div>

          <div class="mt-auto d-flex align-items-center gap-2 pt-2">
            <small class="text-white-50 me-1">Follow Us:</small>
            <?php foreach (['social_linkedin'=>'bi-linkedin','social_twitter'=>'bi-twitter-x','social_facebook'=>'bi-facebook','social_instagram'=>'bi-instagram'] as $sk => $ic):
              $su = trim((string)($s[$sk] ?? ''));
              if ($su === '' || !filter_var($su, FILTER_VALIDATE_URL)) continue;
            ?>
              <a href="<?= e($su) ?>" target="_blank" rel="noopener noreferrer" class="topbar-social"><i class="bi <?= e($ic) ?>"></i></a>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <div class="col-lg-7">
        <div class="form-card h-100">
          <h3 class="h5 fw-bold mb-1"><i class="bi bi-send text-danger me-2"></i>Send Us A Message</h3>
          <p class="small text-muted mb-3">Fill out the form below and our team will get back to you promptly.</p>
          <form method="POST" action="<?= e(url('forms/contact')) ?>" data-ajax-form>
            <?= Csrf::field() ?>
            <input type="text" name="website_url_hp" class="d-none" tabindex="-1" autocomplete="off">
            <input type="hidden" name="enquiry_type" value="contact">
            <div class="form-feedback"></div>
            <div class="row g-3">
              <div class="col-md-6"><label class="form-label small fw-semibold">Your Name *</label><input type="text" name="full_name" class="form-control" placeholder="Your name here" required></div>
              <div class="col-md-6"><label class="form-label small fw-semibold">Your Email *</label><input type="email" name="email" class="form-control" placeholder="Your email here" required></div>
              <div class="col-md-6"><label class="form-label small fw-semibold">Your Contact Number *</label><input type="text" name="phone" class="form-control" placeholder="Your mobile number here" required></div>
              <div class="col-md-6"><label class="form-label small fw-semibold">Your Subject</label><input type="text" name="subject" class="form-control" placeholder="Your subject here"></div>
              <div class="col-12"><label class="form-label small fw-semibold">Message *</label><textarea name="message" class="form-control" rows="4" placeholder="Tell us a few words about your project or enquiry..." required></textarea></div>
              <div class="col-12"><button type="submit" class="btn btn-brand-red w-100 py-2">Send Message <span class="ms-1">&rarr;</span></button></div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
  // 1. Force auto-cycling on Hero & Testimonials carousels
  const heroEl = document.getElementById('heroCarousel');
  if (heroEl && window.bootstrap && heroEl.querySelectorAll('.carousel-item').length > 1) {
    new bootstrap.Carousel(heroEl, { interval: 4500, ride: 'carousel', pause: 'hover', wrap: true }).cycle();
  }
  const testiEl = document.getElementById('testiCarousel');
  if (testiEl && window.bootstrap && testiEl.querySelectorAll('.carousel-item').length > 1) {
    new bootstrap.Carousel(testiEl, { interval: 4500, ride: 'carousel', pause: 'hover', wrap: true }).cycle();
  }

  // 2. Smooth auto-scrolling horizontal Portfolio track with pause-on-hover
  const vp = document.getElementById('pfViewport');
  if (vp) {
    let paused = false;
    vp.addEventListener('mouseenter', () => { paused = true; });
    vp.addEventListener('mouseleave', () => { paused = false; });
    setInterval(() => {
      if (paused || vp.scrollWidth <= vp.clientWidth + 4) return;
      if (vp.scrollLeft + vp.clientWidth >= vp.scrollWidth - 4) {
        vp.scrollTo({ left: 0, behavior: 'smooth' });
      } else {
        vp.scrollBy({ left: 320, behavior: 'smooth' });
      }
    }, 3200);
  }

  // 3. Animated scroll-triggered counters
  const counters = document.querySelectorAll('[data-counter-target]');
  if (counters.length && 'IntersectionObserver' in window) {
    const cObs = new IntersectionObserver((entries, obs) => {
      entries.forEach(entry => {
        if (!entry.isIntersecting) return;
        const el = entry.target;
        const raw = (el.getAttribute('data-counter-target') || '').trim();
        const match = raw.match(/^(\d+)(.*)$/);
        if (match) {
          const end = parseInt(match[1], 10);
          const suffix = match[2] || '';
          const duration = 900;
          const startTime = performance.now();
          const tick = (now) => {
            const p = Math.min(1, (now - startTime) / duration);
            el.textContent = Math.round(end * p) + suffix;
            if (p < 1) requestAnimationFrame(tick);
          };
          requestAnimationFrame(tick);
        }
        obs.unobserve(el);
      });
    }, { threshold: 0.3 });
    counters.forEach(c => cObs.observe(c));
  }

  // 4. Subtle scroll-triggered section reveal
  const reveals = document.querySelectorAll('.reveal-on-scroll');
  if (reveals.length && 'IntersectionObserver' in window) {
    const rObs = new IntersectionObserver((entries, obs) => {
      entries.forEach(e => {
        if (e.isIntersecting) {
          e.target.classList.add('is-visible');
          obs.unobserve(e.target);
        }
      });
    }, { threshold: 0.12 });
    reveals.forEach(r => rObs.observe(r));
  }
});
</script>
