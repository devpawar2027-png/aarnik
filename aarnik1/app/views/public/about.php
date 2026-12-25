<?php
use App\Services\PublicData;

$s = PublicData::settings();
$serviceCount = count(PublicData::services(true));
$internCount = count(PublicData::internships());
$trainingCount = count(PublicData::trainingPrograms());
$portfolioCount = count(PublicData::portfolio());
$customCounters = PublicData::counters(4);

$displayCounters = !empty($customCounters) ? $customCounters : [
    ['label' => 'ACTIVE SERVICES', 'value_text' => (string) $serviceCount, 'icon' => 'bi-gear-wide-connected'],
    ['label' => 'INTERNSHIP TRACKS', 'value_text' => (string) $internCount, 'icon' => 'bi-mortarboard'],
    ['label' => 'TRAINING COURSES', 'value_text' => (string) ($trainingCount ?: 12), 'icon' => 'bi-journal-code'],
    ['label' => 'SHOWCASE PROJECTS', 'value_text' => (string) $portfolioCount, 'icon' => 'bi-kanban'],
];
?>

<!-- Scoped CSS ONLY for the About Overview split section -->
<style>
.about-overview-section {
    padding: 64px 0;
    background: #ffffff;
}
.about-overview-grid {
    display: grid;
    grid-template-columns: 1.05fr 1fr;
    gap: 44px;
    align-items: stretch;
}
.about-img-col {
    display: flex;
    flex-direction: column;
}
.about-img-wrapper {
    position: relative;
    flex: 1;
    width: 100%;
    min-height: 28rem;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 18px 40px rgba(15, 28, 46, 0.12);
    background: #f4f7fc;
}
.about-main-img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    display: block;
    object-fit: cover;
    object-position: center 20%;
    border-radius: 14px;
    transition: transform 0.3s ease;
}
.about-img-wrapper:hover .about-main-img { transform: scale(1.02); }
.about-floating-badge {
    position: absolute;
    bottom: 22px;
    left: 22px;
    z-index: 2;
    max-width: calc(100% - 44px);
    background: rgba(15, 28, 46, 0.92);
    backdrop-filter: blur(8px);
    color: #ffffff;
    padding: 12px 20px;
    border-radius: 8px;
    border: 1px solid rgba(255, 255, 255, 0.15);
    display: flex;
    align-items: center;
    gap: 12px;
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.25);
}
.about-floating-badge i { color: var(--brand-red, #ED3237); font-size: 1.6rem; }
.about-badge-text strong { display: block; font-size: 1.05rem; font-weight: 800; line-height: 1.2; }
.about-badge-text span { font-size: 0.82rem; color: #cbd5e1; }
.about-overview-content h2 {
    font-size: 2.25rem;
    font-weight: 800;
    color: #1e293b;
    margin: 0 0 12px 0;
    line-height: 1.25;
}
.about-title-bar {
    width: 65px;
    height: 3.5px;
    background-color: var(--brand-red, #ED3237);
    border-radius: 2px;
    margin-bottom: 18px;
}
.about-overview-lead {
    font-size: 1.03rem;
    line-height: 1.68;
    color: #334155;
    margin-bottom: 14px;
    font-weight: 500;
}
.about-overview-body {
    font-size: 0.95rem;
    line-height: 1.65;
    color: #64748b;
    margin-bottom: 20px;
}
.about-highlights-list { margin-bottom: 24px; }
.about-highlight-item {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    margin-bottom: 10px;
    font-size: 0.95rem;
    font-weight: 600;
    color: #1e293b;
}
.about-highlight-item i { color: #22c55e; font-size: 1.15rem; margin-top: 2px; flex-shrink: 0; }
@media (max-width: 991px) {
    .about-overview-grid { grid-template-columns: 1fr; gap: 36px; }
    .about-img-wrapper { flex: none; min-height: 0; aspect-ratio: 16 / 9; }
}
@media (max-width: 640px) {
    .about-overview-content h2 { font-size: 1.85rem; }
}
</style>

<!-- 1. Standard Aarnik Page Hero Banner -->
<section class="page-hero">
  <div class="container">
    <h1><?= e($page['title'] ?? 'About Us') ?></h1>
    <div class="breadcrumb-pill">
      <a href="<?= e(url('/')) ?>">Home</a>
      <span class="breadcrumb-dot"></span>
      <span>About Us</span>
    </div>
  </div>
</section>

<!-- 2. Reference-Matched Overview Split Section (ONLY this section uses the reference layout) -->
<section class="about-overview-section">
  <div class="container">
    <div class="about-overview-grid">
      <div class="about-img-col">
        <div class="about-img-wrapper">
          <?php if (!empty($page['hero_image'])): ?>
            <img src="<?= e(upload_url($page['hero_image'])) ?>" alt="<?= e($s['site_name']) ?> Team" class="about-main-img">
          <?php else: ?>
            <img src="<?= e(asset('images/about/aarnik-team-about.jpg')) ?>" alt="<?= e($s['site_name']) ?> Team" width="1672" height="941" class="about-main-img">
          <?php endif; ?>

          <div class="about-floating-badge">
            <i class="bi bi-award-fill"></i>
            <div class="about-badge-text">
              <strong><?= e($s['site_name']) ?></strong>
              <span>Ahmedabad &bull; India</span>
            </div>
          </div>
        </div>
      </div>

      <div class="about-overview-content">
        <h2>All-In-One Professional Solution <span style="color: var(--brand-red, #ED3237);">for Your Business</span></h2>
        <div class="about-title-bar"></div>

        <p class="about-overview-lead">
          <?= e(!empty($page['excerpt']) ? $page['excerpt'] : ($s['site_name'] . ' delivers dependable web engineering, mobile app development, AI/ML solutions, and digital marketing services focused on measurable quality and long-term partnership.')) ?>
        </p>

        <p class="about-overview-body">
          Headquartered at <?= e($s['contact_address']) ?>, <?= e($s['site_name']) ?> partners with startups, growing businesses, and enterprises to turn technical requirements into scalable, maintainable digital products — alongside structured industrial training and internships for emerging engineers.
        </p>

        <div class="about-highlights-list">
          <div class="about-highlight-item">
            <i class="bi bi-check-circle-fill"></i>
            <span>End-to-end IT engineering across web, mobile, AI/ML &amp; digital marketing</span>
          </div>
          <div class="about-highlight-item">
            <i class="bi bi-check-circle-fill"></i>
            <span>Agile delivery with transparent milestones and regular client demos</span>
          </div>
          <div class="about-highlight-item">
            <i class="bi bi-check-circle-fill"></i>
            <span>Clean, documented codebase with security and privacy built in</span>
          </div>
          <div class="about-highlight-item">
            <i class="bi bi-check-circle-fill"></i>
            <span>Scalable architectures designed for reliability and maintainability</span>
          </div>
        </div>

        <div class="d-flex flex-wrap gap-3">
          <a href="<?= e(url('contact?type=quote')) ?>" class="btn btn-brand-red btn-lg px-4">
            <span>Discuss Your Project</span> <i class="bi bi-arrow-right ms-1"></i>
          </a>
          <a href="<?= e(url('service-list')) ?>" class="btn btn-outline-dark btn-lg px-4 bg-white">
            <i class="bi bi-layers me-1"></i> <span>Explore Our Services</span>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 3. Existing Aarnik Animated Stats Strip -->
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

<!-- 4. Existing Aarnik What We Do Split Section -->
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
              <div class="p-2 px-3 bg-light rounded border small fw-semibold"><i class="bi bi-check2-circle text-danger me-2"></i><?= e($cap) ?></div>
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

<!-- 5. Existing Aarnik Mission, Vision & Core Values Cards -->
<section class="section-pad section-light">
  <div class="container">
    <div class="text-center mb-5">
      <span class="section-eyebrow">OUR PURPOSE</span>
      <h2 class="section-title mb-0">Mission, Vision &amp; Core Values</h2>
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

<!-- 6. Existing Aarnik Industries We Serve Split Section -->
<section class="section-pad">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <div class="p-3 bg-white rounded-4 border shadow-sm text-center">
          <img src="<?= e(asset('images/about/industry-serve-illustration.svg')) ?>" alt="Industries Served by Aarnik Technology" class="img-fluid rounded-3" loading="lazy">
        </div>
      </div>
      <div class="col-lg-6">
        <span class="section-eyebrow">INDUSTRIES</span>
        <h2 class="section-title mb-3">Serving Diverse Business Sectors</h2>
        <p class="text-muted mb-4">From startups and education institutes to retail, healthcare, manufacturing, logistics, and professional services, we adapt every solution to your domain requirements.</p>
        <div class="d-flex flex-wrap gap-2 mb-4">
          <?php foreach (['Startups', 'Education', 'Healthcare', 'Retail & E-Commerce', 'Manufacturing', 'Logistics', 'Real Estate', 'Travel & Hospitality', 'Media & Entertainment'] as $ind): ?>
            <span class="badge bg-light text-dark border px-3 py-2 fw-semibold"><?= e($ind) ?></span>
          <?php endforeach; ?>
        </div>
        <a href="<?= e(url('portfolio-list')) ?>" class="btn btn-brand-blue px-4">Explore Portfolio &rarr;</a>
      </div>
    </div>
  </div>
</section>

<!-- 7. Existing Aarnik CTA Band -->
<section class="section-pad pt-0">
  <div class="container">
    <div class="cta-band text-center">
      <h2 class="mb-3">Ready to Discuss Your Project or Training Goals?</h2>
      <p class="text-white-50 mx-auto mb-4" style="max-width:600px;">Connect with <?= e($s['site_name']) ?> for software development, mobile apps, digital marketing, or structured IT training.</p>
      <div class="d-flex justify-content-center gap-3 flex-wrap">
        <a href="<?= e(url('contact?type=quote')) ?>" class="btn btn-brand-red btn-lg px-4">Get Free Quote &rarr;</a>
        <a href="<?= e(url('internship-in-ahmedabad')) ?>" class="btn btn-outline-light btn-lg px-4">Explore Internships</a>
      </div>
    </div>
  </div>
</section>
