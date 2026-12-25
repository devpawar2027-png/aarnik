<?php
use App\Core\Database;
use App\Services\PublicData;

$s = PublicData::settings();
$serviceCount = count(PublicData::services(true));
$internCount = count(PublicData::internships());
$trainingCount = 0;
$portfolioCount = 0;
$customCounters = [];

if (Database::isAvailable()) {
    try {
        $customCounters = Database::fetchAll('SELECT label, value_text, icon FROM counters WHERE status = "active" ORDER BY sort_order, id LIMIT 4');
    } catch (\Throwable) {
        $customCounters = [];
    }
    try {
        $trainingCount = (int) Database::fetchValue('SELECT COUNT(*) FROM training_programs WHERE status = "active"', [], 0);
    } catch (\Throwable) {
        $trainingCount = 0;
    }
    try {
        $portfolioCount = (int) Database::fetchValue('SELECT COUNT(*) FROM portfolio_projects WHERE status = "active"', [], 0);
    } catch (\Throwable) {
        $portfolioCount = 0;
    }
}

$displayCounters = !empty($customCounters) ? $customCounters : [
    ['label' => 'ACTIVE SERVICES', 'value_text' => (string) $serviceCount, 'icon' => 'bi-gear-wide-connected'],
    ['label' => 'INTERNSHIP TRACKS', 'value_text' => (string) $internCount, 'icon' => 'bi-mortarboard'],
    ['label' => 'TRAINING COURSES', 'value_text' => (string) ($trainingCount ?: 12), 'icon' => 'bi-journal-code'],
    ['label' => 'SHOWCASE PROJECTS', 'value_text' => (string) $portfolioCount, 'icon' => 'bi-kanban'],
];
?>
<!-- 1. Full-Width About Banner (Centered to match reference at 50% / 100% / 110% zoom) -->
<section class="page-hero text-center" style="background:linear-gradient(125deg,#0B1A2E 0%,#162A45 100%);">
  <div class="container">
    <h1 class="mb-2"><?= e($page['title'] ?? 'About Us') ?></h1>
    <div class="small fw-semibold text-white-50">
      <a href="<?= e(url('/')) ?>" class="text-white-50 text-decoration-none">Home</a>
      <span class="mx-2">/</span>
      <span>Company</span>
      <span class="mx-2">/</span>
      <span style="color:var(--brand-red);">About Us</span>
    </div>
  </div>
</section>

<!-- 2. Company Introduction Split Section (Reference-matched 2-column layout) -->
<section class="section-pad">
  <div class="container">
    <div class="row align-items-center g-4 g-lg-5">
      <div class="col-lg-6">
        <div class="position-relative overflow-hidden shadow-sm" style="border-radius:16px;background:#F4F7FC;">
          <?php if (!empty($page['hero_image'])): ?>
            <img src="<?= e(upload_url($page['hero_image'])) ?>" alt="<?= e($page['title'] ?? 'About Aarnik Technology') ?>" class="w-100 d-block" style="aspect-ratio:4/3;object-fit:cover;object-position:top center;" loading="lazy">
          <?php else: ?>
            <img src="<?= e(asset('images/about/about-team-collage.jpg')) ?>" alt="About Aarnik Technology" class="w-100 d-block" style="aspect-ratio:4/3;object-fit:cover;object-position:top center;" loading="lazy">
          <?php endif; ?>
          <div class="position-absolute d-inline-flex align-items-center gap-2 px-3 py-2 text-white shadow" style="left:16px;bottom:16px;background:rgba(16,30,50,0.92);border:1px solid rgba(255,255,255,0.14);border-radius:10px;backdrop-filter:blur(6px);">
            <i class="bi bi-award-fill fs-5" style="color:var(--brand-red);"></i>
            <div class="lh-sm">
              <div class="fw-bold" style="font-size:.82rem;"><?= e($s['site_name']) ?></div>
              <div class="text-white-50" style="font-size:.68rem;">Ahmedabad &bull; India</div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-6">
        <h2 class="fw-extrabold text-dark mb-2" style="font-size:clamp(1.75rem,2.6vw,2.35rem);line-height:1.2;">
          All-In-One Professional Solution <span style="color:var(--brand-red);">for Your Business</span>
        </h2>
        <div style="width:48px;height:3px;background:var(--brand-red);border-radius:2px;margin-bottom:18px;"></div>

        <div class="text-muted mb-3" style="font-size:.94rem;line-height:1.72;">
          <?php if (!empty($page['excerpt'])): ?>
            <p class="text-dark fw-medium mb-3"><?= e($page['excerpt']) ?></p>
          <?php endif; ?>
          <p class="mb-0">Headquartered in Navrangpura, Ahmedabad, <?= e($s['site_name']) ?> partners with startups, growing businesses, and enterprises to engineer dependable web applications, REST APIs, mobile apps, and practical digital growth solutions built for long-term scalability.</p>
        </div>

        <ul class="list-unstyled d-flex flex-column gap-2 mb-4" style="font-size:.9rem;">
          <li class="d-flex align-items-start gap-2">
            <i class="bi bi-check-circle-fill mt-1 flex-shrink-0" style="color:#16A34A;"></i>
            <span class="text-dark">End-to-end IT engineering across web, mobile, AI/ML &amp; digital marketing</span>
          </li>
          <li class="d-flex align-items-start gap-2">
            <i class="bi bi-check-circle-fill mt-1 flex-shrink-0" style="color:#16A34A;"></i>
            <span class="text-dark">Agile delivery with transparent milestones and regular client demos</span>
          </li>
          <li class="d-flex align-items-start gap-2">
            <i class="bi bi-check-circle-fill mt-1 flex-shrink-0" style="color:#16A34A;"></i>
            <span class="text-dark">Clean, documented codebase with security and privacy built in</span>
          </li>
          <li class="d-flex align-items-start gap-2">
            <i class="bi bi-check-circle-fill mt-1 flex-shrink-0" style="color:#16A34A;"></i>
            <span class="text-dark">Scalable architectures designed for reliability and maintainability</span>
          </li>
        </ul>

        <div class="d-flex flex-wrap gap-3">
          <a href="<?= e(url('contact?type=quote')) ?>" class="btn btn-brand-red rounded-pill px-4 py-2 fw-semibold">
            Discuss Your Project <span class="ms-1">&rarr;</span>
          </a>
          <a href="<?= e(url('service-list')) ?>" class="btn btn-outline-dark rounded-pill px-4 py-2 fw-semibold bg-white">
            <i class="bi bi-layers me-1"></i> Explore Our Services
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 3. Animated Live Database Stats Strip -->
<section class="py-4 section-light">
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

<!-- 4. What We Do Split Section -->
<section class="section-pad">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6 order-2 order-lg-1">
        <span class="section-eyebrow">WHAT WE DO</span>
        <h2 class="section-title mb-3">End-to-End Web, Mobile, AI &amp; Digital Solutions</h2>
        <p class="text-muted mb-4">We combine disciplined engineering standards, modern frameworks, and clear communication to deliver dependable digital products tailored to real business workflows.</p>
        <div class="row g-2 mb-4">
          <?php foreach (['Web & API Engineering', 'Mobile App Development', 'AI & ML Automation', 'E-Commerce Solutions', 'SEO & Digital Marketing', 'Industrial IT Training'] as $cap): ?>
            <div class="col-sm-6">
              <div class="home-cap-pill"><span class="cap-dot"></span><?= e($cap) ?></div>
            </div>
          <?php endforeach; ?>
        </div>
        <a href="<?= e(url('engagement-model')) ?>" class="btn btn-brand-blue px-4">View Engagement Models</a>
      </div>
      <div class="col-lg-6 order-1 order-lg-2">
        <div class="p-3 bg-white rounded-4 border shadow-sm text-center">
          <img src="<?= e(asset('images/about/what-we-do-illustration.svg')) ?>" alt="What We Do at Aarnik Technology" class="img-fluid rounded-3" loading="lazy">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 5. Mission, Vision & Core Values Cards -->
<section class="section-pad section-light">
  <div class="container">
    <div class="text-center mb-5">
      <span class="section-eyebrow"><i class="bi bi-compass me-1"></i>Our Founding Principles</span>
      <h2 class="section-title mb-0">Guiding Principles Behind Every Solution</h2>
    </div>
    <div class="row g-4">
      <div class="col-lg-4">
        <div class="corp-card text-center" style="border-top: 4px solid var(--brand-blue);">
          <img src="<?= e(asset('images/about/mission-illustration.svg')) ?>" alt="Our Mission" class="img-fluid mx-auto mb-3" style="max-height:170px;object-fit:contain;" loading="lazy">
          <h3 class="h5 mb-2">Our Mission</h3>
          <p class="small text-muted mb-0">To deliver dependable, secure, and user-focused digital solutions while empowering aspiring engineers with practical, hands-on industry training.</p>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="corp-card text-center" style="border-top: 4px solid var(--brand-red);">
          <img src="<?= e(asset('images/about/vision-illustration.svg')) ?>" alt="Our Vision" class="img-fluid mx-auto mb-3" style="max-height:170px;object-fit:contain;" loading="lazy">
          <h3 class="h5 mb-2">Our Vision</h3>
          <p class="small text-muted mb-0">To be a trusted technology partner recognized for engineering quality, transparent collaboration, and lasting business impact.</p>
        </div>
      </div>
      <div class="col-lg-4">
        <div class="corp-card text-center" style="border-top: 4px solid var(--dark-navy);">
          <img src="<?= e(asset('images/about/values-illustration.svg')) ?>" alt="Core Values" class="img-fluid mx-auto mb-3" style="max-height:170px;object-fit:contain;" loading="lazy">
          <h3 class="h5 mb-2">Core Values</h3>
          <p class="small text-muted mb-0">Engineering integrity, security-first design, continuous learning, realistic commitments, and responsive long-term partnership.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 6. Industries We Serve Split Section -->
<section class="section-pad">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <div class="p-3 bg-white rounded-4 border shadow-sm text-center">
          <img src="<?= e(asset('images/about/industry-serve-illustration.svg')) ?>" alt="Industries Served" class="img-fluid rounded-3" loading="lazy">
        </div>
      </div>
      <div class="col-lg-6">
        <span class="section-eyebrow">INDUSTRIES</span>
        <h2 class="section-title mb-3">Serving Diverse Business Sectors</h2>
        <p class="text-muted mb-4">From startups and education institutes to retail, healthcare, manufacturing, logistics, and professional services, we adapt every solution to your domain requirements.</p>
        <div class="d-flex flex-wrap gap-2 mb-4">
          <?php foreach (['Startups', 'Education', 'Healthcare', 'Retail & E-Commerce', 'Manufacturing', 'Logistics', 'Real Estate', 'Travel & Hospitality'] as $ind): ?>
            <span class="badge bg-light text-dark border px-3 py-2"><?= e($ind) ?></span>
          <?php endforeach; ?>
        </div>
        <a href="<?= e(url('portfolio-list')) ?>" class="btn btn-outline-brand px-4">Explore Portfolio</a>
      </div>
    </div>
  </div>
</section>

<!-- 7. CTA Band -->
<section class="section-pad pt-0">
  <div class="container">
    <div class="cta-band text-center">
      <h2 class="mb-3">Let&rsquo;s Build Something Reliable Together</h2>
      <p class="text-white-50 mx-auto mb-4" style="max-width:600px;">Connect with <?= e($s['site_name']) ?> for software development, mobile apps, digital marketing, or structured IT training.</p>
      <div class="d-flex justify-content-center flex-wrap gap-3">
        <a href="<?= e(url('contact?type=quote')) ?>" class="btn btn-brand-red btn-lg">Get Free Quote &rarr;</a>
        <a href="<?= e(url('contact')) ?>" class="btn btn-outline-light btn-lg">Contact Us</a>
      </div>
    </div>
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const counters = document.querySelectorAll('[data-counter-target]');
  if (counters.length && 'IntersectionObserver' in window) {
    const cObs = new IntersectionObserver((entries, obs) => {
      entries.forEach(entry => {
        if (!entry.isIntersecting) return;
        const el = entry.target;
        const raw = (el.getAttribute('data-counter-target') || '').trim();
        const m = raw.match(/^(\d+)(.*)$/);
        if (m) {
          const end = parseInt(m[1], 10);
          const suffix = m[2] || '';
          const t0 = performance.now();
          const tick = (now) => {
            const p = Math.min(1, (now - t0) / 900);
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
});
</script>
