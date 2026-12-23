<?php
use App\Services\PublicData;
$s = PublicData::settings();
$strengths = [
    ['bi-phone', 'App Development', 'Guiding reliable Android, iOS, and cross-platform mobile software delivery.'],
    ['bi-graph-up-arrow', 'Digital Marketing', 'Aligning technical SEO, content, and analytics with measurable business growth.'],
    ['bi-mic', 'Expert Talk & Mentorship', 'Mentoring students and engineering teams through structured practical sessions.'],
    ['bi-people', 'Team Building', 'Fostering disciplined engineering habits, clean reviews, and collaborative execution.'],
];
?>
<!-- Full-Width CEO Banner -->
<section class="page-hero">
  <div class="container">
    <h1><?= e($page['title'] ?? 'CEO Message') ?></h1>
    <div class="breadcrumb-pill">
      <a href="<?= e(url('/')) ?>">Home</a>
      <span class="breadcrumb-dot"></span>
      <span>CEO</span>
    </div>
  </div>
</section>

<!-- CEO Profile & Biography Split -->
<section class="section-pad">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-5 text-center">
        <div class="p-3 bg-white rounded-4 border shadow-sm d-inline-block w-100" style="max-width:380px;">
          <?php if (!empty($page['hero_image'])): ?>
            <img src="<?= e(upload_url($page['hero_image'])) ?>" alt="<?= e($page['title'] ?? 'CEO') ?>" class="img-fluid rounded-3 w-100" style="object-fit:cover;max-height:380px;">
          <?php else: ?>
            <div class="bg-light rounded-3 d-flex flex-column align-items-center justify-content-center py-5">
              <div class="icon-box rounded-circle mb-3" style="width:92px;height:92px;font-size:2.5rem;"><i class="bi bi-person-badge"></i></div>
              <div class="fw-bold text-dark"><?= e($s['site_name']) ?> Leadership</div>
              <small class="text-muted px-3">Upload CEO photograph in Admin &rarr; Pages &rarr; About / CEO</small>
            </div>
          <?php endif; ?>
        </div>
      </div>
      <div class="col-lg-7">
        <span class="section-eyebrow">LEADERSHIP</span>
        <h2 class="section-title mb-2"><?= e($page['subtitle'] ?? 'Building Trust Through Quality Engineering') ?></h2>
        <?php if (!empty($page['excerpt'])): ?>
          <p class="lead fs-6 text-muted mb-3"><?= e($page['excerpt']) ?></p>
        <?php endif; ?>
        <div class="text-muted mb-4">
          <?= sanitize_html($page['content'] ?? '<p>Update your leadership biography and message directly from Admin &rarr; Pages &rarr; About / CEO / Legal.</p>') ?>
        </div>
        <div class="d-flex flex-wrap gap-3">
          <a href="#ceo-strengths" class="btn btn-brand-blue px-4">Know More</a>
          <a href="<?= e(url('contact')) ?>" class="btn btn-brand-red px-4">Contact Leadership</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Key Strengths -->
<section class="section-pad section-light" id="ceo-strengths">
  <div class="container">
    <div class="text-center mb-5">
      <span class="section-eyebrow">KEY STRENGTHS</span>
      <h2 class="section-title mb-0">Core Areas of Focus</h2>
    </div>
    <div class="row g-4">
      <?php foreach ($strengths as $st): ?>
        <div class="col-md-6 col-lg-3">
          <div class="corp-card text-center">
            <div class="icon-box mx-auto"><i class="bi <?= e($st[0]) ?>"></i></div>
            <h3 class="h6 fw-bold mb-2"><?= e($st[1]) ?></h3>
            <p class="small text-muted mb-0"><?= e($st[2]) ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Technology Expertise Strip -->
<section class="section-pad">
  <div class="container">
    <div class="text-center mb-4">
      <span class="section-eyebrow">TECHNOLOGICAL EXPERTISE</span>
      <h2 class="section-title mb-0">Core Engineering Stack</h2>
    </div>
    <div class="d-flex flex-wrap justify-content-center gap-3">
      <?php foreach (['nodejs.svg'=>'Node.js','react.svg'=>'React.js','angular.svg'=>'AngularJS','laravel.svg'=>'Laravel','python.svg'=>'Python','flutter.svg'=>'Flutter','android.svg'=>'Android','ios.svg'=>'iOS','ai-ml.svg'=>'AI & ML','seo.svg'=>'SEO'] as $svg => $lbl): ?>
        <div class="bg-white border rounded-3 px-4 py-3 text-center shadow-sm d-flex flex-column align-items-center gap-2" style="min-width:108px;">
          <?= tech_icon($svg, $lbl, 40) ?>
          <span class="small fw-semibold"><?= e($lbl) ?></span>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="section-pad pt-0">
  <div class="container">
    <div class="cta-band text-center">
      <h2 class="mb-3">Start a Conversation With <?= e($s['site_name']) ?></h2>
      <p class="text-white-50 mx-auto mb-4" style="max-width:560px;">Reach out for custom software, mobile apps, digital marketing, or academic training collaborations.</p>
      <a href="<?= e(url('contact?type=quote')) ?>" class="btn btn-brand-red btn-lg">Get Free Quote &rarr;</a>
    </div>
  </div>
</section>
