<?php
use App\Core\Csrf;
use App\Services\PublicData;

$s = PublicData::settings();
$serviceName = (string) ($service['name'] ?? 'Service');
$serviceSlug = (string) ($service['slug'] ?? '');
$catName = (string) ($service['category_name'] ?? 'IT Services');
$waDigits = preg_replace('/\D+/', '', $s['contact_whatsapp'] ?? ($s['contact_phone'] ?? '')) ?? '';
$phoneHref = 'tel:' . preg_replace('/\s+/', '', $s['contact_phone'] ?? '');

// Verified social links (only configured URLs, GitHub excluded per footer preference)
$socialItems = [];
$socialMap = [
    ['linkedin_url', 'bi-linkedin', 'LinkedIn'],
    ['twitter_url', 'bi-twitter-x', 'Twitter / X'],
    ['facebook_url', 'bi-facebook', 'Facebook'],
    ['instagram_url', 'bi-instagram', 'Instagram'],
    ['youtube_url', 'bi-youtube', 'YouTube'],
];
foreach ($socialMap as $sm) {
    $u = trim((string) ($s[$sm[0]] ?? ''));
    if ($u !== '' && filter_var($u, FILTER_VALIDATE_URL)) {
        $socialItems[] = ['url' => $u, 'icon' => $sm[1], 'label' => $sm[2]];
    }
}

// Service banner image fallback
$detailBannerRel = 'images/services/' . $serviceSlug . '.jpg';
$bannerUrl = '';
if (!empty($service['image'])) {
    $bannerUrl = upload_url($service['image']);
} elseif ($serviceSlug !== '' && is_file(PUBLIC_PATH . '/assets/' . $detailBannerRel)) {
    $bannerUrl = asset($detailBannerRel);
}

// Feature items (from service_features table, with clean service-aware fallback)
$featureBullets = [];
if (!empty($features)) {
    foreach ($features as $f) {
        $line = trim((string) ($f['title'] ?? ''));
        $desc = trim((string) ($f['description'] ?? ''));
        if ($line !== '') {
            $featureBullets[] = $desc !== '' ? ($line . ' — ' . $desc) : $line;
        }
    }
}
if (empty($featureBullets)) {
    $featureBullets = [
        'Clean, maintainable architecture aligned to ' . $serviceName,
        'Responsive layouts and smooth cross-device experience',
        'Performance-optimized implementation and caching basics',
        'Security-focused coding and validated input handling',
        'Scalable structure ready for future integrations',
        'Clear documentation and structured code handoff',
    ];
}

// "Our {Service} services" list (derived from DB process_steps / category-specific offerings)
$offeringBullets = lines_to_array($service['process_steps'] ?? '');
if (empty($offeringBullets)) {
    $slugLower = strtolower($serviceSlug . ' ' . $catName);
    if (str_contains($slugLower, 'marketing') || str_contains($slugLower, 'seo') || str_contains($slugLower, 'social')) {
        $offeringBullets = [
            'Campaign strategy & audience research',
            'On-page, technical & content optimization',
            'Conversion-focused creatives & landing guidance',
            'Analytics tracking & monthly performance reporting',
            'Continuous optimization & growth reviews',
            'Dedicated consultation & support',
        ];
    } elseif (str_contains($slugLower, 'mobile') || str_contains($slugLower, 'flutter') || str_contains($slugLower, 'android') || str_contains($slugLower, 'ios')) {
        $offeringBullets = [
            'API development & backend integration',
            'UI/UX design for smooth mobile workflows',
            'Native & cross-platform app development',
            'Testing across screen sizes & OS versions',
            'Store readiness, deployment & updates',
            'Ongoing maintenance & technical support',
        ];
    } else {
        $offeringBullets = [
            'API development & third-party integration',
            'Responsive UI/UX design & implementation',
            $serviceName . ' consultation & architecture',
            'Database modeling & performance tuning',
            'Quality assurance, testing & deployment',
            'Ongoing maintenance & technical support',
        ];
    }
}

// Business benefits (dynamic DB column or clean fallback)
$benefitBullets = lines_to_array($service['benefits'] ?? '');
if (empty($benefitBullets)) {
    $benefitBullets = [
        'Faster, more reliable delivery aligned to real business workflows',
        'Cost-effective development using modern, well-supported tooling',
        'Scalable foundation capable of handling growing user demand',
        'Improved user engagement, accessibility, and operational efficiency',
    ];
}

// Service-specific Why Choose Us points (never unrelated technology names)
$whyChooseBullets = [
    'We understand current industry standards and deliver practical, maintainable ' . $serviceName . ' solutions.',
    'We follow structured development, version control, and QA practices for dependable delivery.',
    'Our engineers prioritize clean UX, security, and clear milestone communication.',
    'We tailor every ' . $serviceName . ' engagement to your specific business goals and timeline.',
];

// Industries Serve 7x2 colorful grid (matching homepage & reference screenshot)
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

// Dynamic FAQs (from service_faqs table, or clean service-aware fallback)
$faqItems = [];
if (!empty($faqs)) {
    foreach ($faqs as $f) {
        if (!empty($f['question']) && !empty($f['answer'])) {
            $faqItems[] = ['q' => $f['question'], 'a' => $f['answer']];
        }
    }
}
if (empty($faqItems)) {
    $faqItems = [
        [
            'q' => 'What is included in your ' . $serviceName . '?',
            'a' => 'Our ' . $serviceName . ' engagement covers discovery, planning, architecture, implementation, quality testing, deployment support, and optional ongoing maintenance tailored to your scope.',
        ],
        [
            'q' => 'How long does a typical ' . $serviceName . ' project take?',
            'a' => 'Timelines depend on feature complexity, integrations, and approvals. After reviewing your requirements, we share a clear milestone schedule before starting development.',
        ],
        [
            'q' => 'Can you integrate ' . $serviceName . ' with our existing systems?',
            'a' => 'Yes. We design clean APIs and database integrations so new solutions work smoothly with your existing websites, mobile apps, or internal tools.',
        ],
        [
            'q' => 'Do you provide ongoing support after launch?',
            'a' => 'Yes. We offer maintenance, updates, monitoring, bug fixes, and feature enhancements to keep your platform reliable after deployment.',
        ],
    ];
}
$faqLeft = [];
$faqRight = [];
foreach ($faqItems as $i => $item) {
    if ($i % 2 === 0) {
        $faqLeft[] = $item;
    } else {
        $faqRight[] = $item;
    }
}
?>

<!-- 1. Page Banner & Pill Breadcrumb -->
<section class="page-hero">
  <div class="container">
    <h1><?= e($serviceName) ?></h1>
    <div class="breadcrumb-pill">
      <a href="<?= e(url('/')) ?>">Home</a>
      <span class="breadcrumb-dot"></span>
      <a href="<?= e(url('service-list')) ?>">Services</a>
      <span class="breadcrumb-dot"></span>
      <span><?= e($serviceName) ?></span>
    </div>
  </div>
</section>

<!-- 2. Service Overview Card -->
<section class="section-pad pb-3">
  <div class="container detail-container">
    <div class="detail-panel">
      <div class="row g-4 align-items-center">
        <div class="<?= $bannerUrl !== '' ? 'col-lg-8' : 'col-12' ?>">
          <span class="detail-eyebrow-pill mb-2">SERVICE OVERVIEW</span>
          <h2 class="h4 fw-bold text-dark mb-3"><?= e($serviceName) ?></h2>
          <p class="small text-muted mb-3" style="line-height:1.7;">
            <?= e($service['overview'] ?: $service['short_description']) ?>
          </p>
          <?php if (!empty($service['description'])): ?>
            <div class="small text-muted mb-0" style="line-height:1.7;">
              <?= sanitize_html($service['description']) ?>
            </div>
          <?php endif; ?>
          <?php if (!empty($technologies)): ?>
            <div class="d-flex flex-wrap gap-2 mt-3">
              <?php foreach ($technologies as $t): ?>
                <span class="badge bg-light text-dark border px-3 py-2 fw-semibold"><?= e($t['name']) ?></span>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
        <?php if ($bannerUrl !== ''): ?>
          <div class="col-lg-4">
            <div class="rounded-3 overflow-hidden border shadow-sm">
              <img src="<?= e($bannerUrl) ?>" alt="<?= e($serviceName) ?>" class="w-100" style="aspect-ratio:16/10;object-fit:cover;display:block;">
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<!-- 3. 4-Icon Capability Strip -->
<section class="py-3">
  <div class="container detail-container">
    <div class="detail-cap-strip">
      <div class="row g-3 justify-content-center">
        <div class="col-6 col-md-3">
          <div class="detail-cap-item">
            <div class="detail-cap-icon"><i class="bi bi-window-sidebar"></i></div>
            <div class="detail-cap-title">Clean &amp; Modern<br>Design</div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="detail-cap-item">
            <div class="detail-cap-icon"><i class="bi bi-code-square"></i></div>
            <div class="detail-cap-title">Useful<br>Shortcodes</div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="detail-cap-item">
            <div class="detail-cap-icon"><i class="bi bi-grid-1x2"></i></div>
            <div class="detail-cap-title">Multipurpose<br>Concept</div>
          </div>
        </div>
        <div class="col-6 col-md-3">
          <div class="detail-cap-item">
            <div class="detail-cap-icon"><i class="bi bi-phone"></i></div>
            <div class="detail-cap-title">Responsive<br>Layout</div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 4. Split 2-Column Cards: Features vs Our Services -->
<section class="py-3">
  <div class="container detail-container">
    <div class="row g-4 align-items-stretch">
      <div class="col-lg-6">
        <div class="detail-panel detail-panel-red h-100">
          <h2 class="h6 fw-bold text-dark mb-2"><?= e($serviceName) ?> Features</h2>
          <p class="small text-muted mb-3">Key capabilities that make <?= e($serviceName) ?> dependable for modern digital products:</p>
          <ul class="detail-check-list">
            <?php foreach ($featureBullets as $item): ?>
              <li><i class="bi bi-check-circle"></i><span><?= e($item) ?></span></li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="detail-panel detail-panel-navy h-100">
          <h2 class="h6 fw-bold text-dark mb-2">Our <?= e($serviceName) ?> Solutions</h2>
          <p class="small text-muted mb-3">We offer a focused range of solutions under <?= e($serviceName) ?>:</p>
          <ul class="detail-check-list">
            <?php foreach ($offeringBullets as $item): ?>
              <li><i class="bi bi-check-circle"></i><span><?= e($item) ?></span></li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 5. How {Service} Will Help You Grow Your Business? -->
<section class="py-3">
  <div class="container detail-container">
    <div class="detail-panel">
      <h2 class="h6 fw-bold text-dark mb-2">How <?= e($serviceName) ?> will help you grow your business?</h2>
      <p class="small text-muted mb-3">At <?= e($s['site_name']) ?>, we build practical, goal-driven <?= e($serviceName) ?> solutions designed to support measurable business outcomes:</p>
      <ul class="detail-check-list">
        <?php foreach ($benefitBullets as $item): ?>
          <li><i class="bi bi-check-circle"></i><span><?= e($item) ?></span></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</section>

<!-- 6. Why Choose Us for {Service}? -->
<section class="py-3 pb-4">
  <div class="container detail-container">
    <div class="detail-panel">
      <h2 class="h6 fw-bold text-dark mb-2">Why Choose us for <?= e($serviceName) ?>?</h2>
      <p class="small text-muted mb-3"><?= e($s['site_name']) ?> delivers reliable, scalable, and user-focused solutions aligned to your project requirements.</p>
      <ul class="detail-check-list">
        <?php foreach ($whyChooseBullets as $item): ?>
          <li><i class="bi bi-check-circle"></i><span><?= e($item) ?></span></li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</section>

<!-- 7. Industry Serve Colorful 7x2 Grid -->
<section class="section-pad">
  <div class="container detail-container">
    <div class="text-center mb-4">
      <span class="section-eyebrow"><?= e(strtoupper($s['site_name'])) ?></span>
      <h2 class="section-title mb-0">Industry Serve</h2>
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

<!-- 8. Frequently Asked Questions (2-Column Accordion + Help Bar) -->
<section class="section-pad section-light">
  <div class="container detail-container">
    <div class="text-center mb-4">
      <span class="section-eyebrow">GOT QUESTIONS?</span>
      <h2 class="section-title mb-1">Frequently Asked Questions</h2>
      <p class="small text-muted mb-0">Everything you need to know about our <?= e($serviceName) ?> services and process.</p>
    </div>
    <div class="row g-3">
      <div class="col-md-6">
        <div class="accordion detail-faq-accordion" id="srvFaqLeft">
          <?php foreach ($faqLeft as $idx => $faq): ?>
            <div class="accordion-item">
              <h3 class="accordion-header">
                <button class="accordion-button <?= $idx > 0 ? 'collapsed' : '' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#srvfl<?= $idx ?>">
                  <?= e($faq['q']) ?>
                </button>
              </h3>
              <div id="srvfl<?= $idx ?>" class="accordion-collapse collapse <?= $idx === 0 ? 'show' : '' ?>" data-bs-parent="#srvFaqLeft">
                <div class="accordion-body"><?= e($faq['a']) ?></div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="col-md-6">
        <div class="accordion detail-faq-accordion" id="srvFaqRight">
          <?php foreach ($faqRight as $idx => $faq): ?>
            <div class="accordion-item">
              <h3 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#srvfr<?= $idx ?>">
                  <?= e($faq['q']) ?>
                </button>
              </h3>
              <div id="srvfr<?= $idx ?>" class="accordion-collapse collapse" data-bs-parent="#srvFaqRight">
                <div class="accordion-body"><?= e($faq['a']) ?></div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <div class="bg-white border rounded-3 shadow-sm p-3 mt-4 d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
      <div class="d-flex align-items-center gap-3">
        <div class="icon-box mb-0 rounded-circle" style="width:42px;height:42px;font-size:1.1rem;background:var(--brand-red-light);color:var(--brand-red);">
          <i class="bi bi-headset"></i>
        </div>
        <div>
          <div class="fw-bold small">Have more questions about our <?= e($serviceName) ?> services?</div>
          <small class="text-muted">Speak directly with our technical team to discuss your requirements and timeline.</small>
        </div>
      </div>
      <div class="d-flex flex-wrap gap-2">
        <a href="<?= e($phoneHref) ?>" class="btn btn-sm btn-outline-dark rounded-pill px-3"><i class="bi bi-telephone me-1"></i><?= e($s['contact_phone']) ?></a>
        <?php if (strlen($waDigits) >= 8): ?>
          <a href="https://wa.me/<?= e($waDigits) ?>?text=<?= rawurlencode('Hello Aarnik Technology, I would like to enquire about ' . $serviceName . '.') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-success rounded-pill px-3"><i class="bi bi-whatsapp me-1"></i>WhatsApp Us</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<!-- 9. Get In Touch + Service Inquiry Form -->
<section class="section-pad" id="enquire">
  <div class="container detail-container">
    <div class="row g-4 align-items-stretch">
      <div class="col-lg-5">
        <div class="home-contact-dark h-100 d-flex flex-column">
          <span class="home-dark-eyebrow align-self-start mb-3">GET IN TOUCH</span>
          <h2 class="h3 text-white fw-bold mb-4">Feel free to get in touch with experts</h2>
          <div class="home-contact-item mb-3">
            <small class="d-block text-white-50">CALL DIRECTLY</small>
            <a href="<?= e($phoneHref) ?>" class="text-white fw-bold"><?= e($s['contact_phone']) ?></a>
          </div>
          <div class="home-contact-item mb-3">
            <small class="d-block text-white-50">EMAIL US</small>
            <a href="mailto:<?= e($s['contact_email']) ?>" class="text-white fw-bold"><?= e($s['contact_email']) ?></a>
          </div>
          <div class="home-contact-item mb-4">
            <small class="d-block text-white-50">OUR ADDRESS</small>
            <div class="text-white small fw-semibold"><?= e($s['contact_address']) ?></div>
          </div>
          <?php if (!empty($socialItems)): ?>
            <div class="mt-auto pt-3 border-top border-secondary border-opacity-25 d-flex align-items-center justify-content-between gap-2">
              <small class="text-white-50 fw-semibold">Follow Us:</small>
              <div class="detail-social-row d-flex gap-2">
                <?php foreach ($socialItems as $soc): ?>
                  <a href="<?= e($soc['url']) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= e($soc['label']) ?>">
                    <i class="bi <?= e($soc['icon']) ?>"></i>
                  </a>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <div class="col-lg-7">
        <div class="form-card h-100">
          <h3 class="h5 fw-bold mb-1"><i class="bi bi-send text-danger me-2"></i>Send Us An Inquiry</h3>
          <p class="small text-muted mb-3">Inquire about <strong><?= e($serviceName) ?></strong> and our team will get back to you promptly.</p>
          <form method="POST" action="<?= e(url('forms/service-enquiry')) ?>" data-ajax-form>
            <?= Csrf::field() ?>
            <input type="text" name="website_url_hp" class="d-none" tabindex="-1" autocomplete="off">
            <input type="hidden" name="service_id" value="<?= (int) $service['id'] ?>">
            <input type="hidden" name="service_name" value="<?= e($serviceName) ?>">
            <div class="form-feedback"></div>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label small fw-semibold">Your Name *</label>
                <input type="text" name="full_name" class="form-control" placeholder="Your name here" required>
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-semibold">Your Email *</label>
                <input type="email" name="email" class="form-control" placeholder="Your email here" required>
              </div>
              <div class="col-12">
                <label class="form-label small fw-semibold">Your Contact Number *</label>
                <input type="text" name="phone" class="form-control" placeholder="Your mobile number here" required>
              </div>
              <div class="col-12">
                <label class="form-label small fw-semibold">Message *</label>
                <textarea name="message" class="form-control" rows="4" placeholder="Tell us a few words about your project or requirement..." required></textarea>
              </div>
              <div class="col-12">
                <button type="submit" class="btn btn-brand-red w-100 py-2">Send Message <span class="ms-1">&rarr;</span></button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Related Services (when available) -->
<?php if (!empty($related)): ?>
<section class="section-pad section-light pt-4">
  <div class="container detail-container">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
      <h2 class="h5 fw-bold mb-0">Related Services</h2>
      <a href="<?= e(url('service-list')) ?>" class="small fw-bold text-danger">View All Services &rarr;</a>
    </div>
    <div class="row g-3">
      <?php foreach ($related as $rel): ?>
        <div class="col-sm-6 col-lg-3">
          <a href="<?= e(url('services/' . $rel['slug'])) ?>" class="corp-card p-3 text-decoration-none h-100">
            <div class="mb-2"><?= service_icon($rel, 32) ?></div>
            <div class="fw-bold small text-dark mb-1"><?= e($rel['name']) ?></div>
            <div class="small text-muted flex-grow-1"><?= e(mb_strimwidth($rel['short_description'] ?? '', 0, 72, '...')) ?></div>
          </a>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>
