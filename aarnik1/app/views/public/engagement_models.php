<?php
$models = [
    [
        'num' => '01',
        'title' => 'Fixed Cost Model',
        'description' => 'When your company has fixed requirements for a project, we execute under a Fixed Cost Model. We ensure quality delivery of the final product within the agreed time frame and fixed mutual budget.',
        'svg' => 'about/mission-illustration.svg',
    ],
    [
        'num' => '02',
        'title' => 'Project Based Model',
        'description' => 'The Project Based Model is ideal when your project spans technologies where our team holds deep expertise. Our team leads and project managers track modules, milestones, and testing criteria through final delivery.',
        'svg' => 'about/what-we-do-illustration.svg',
    ],
    [
        'num' => '03',
        'title' => 'Hourly Based Model',
        'description' => 'Under this model, work is billed at the agreed hourly rate of the assigned developer. You receive dedicated focus during hired hours with transparent time tracking and clear control over project costs.',
        'svg' => 'about/values-illustration.svg',
    ],
    [
        'num' => '04',
        'title' => 'Partner With Us',
        'description' => 'We collaborate as a long-term technology partner based on your requirements, providing experienced developers and structured engineering support so we can define and drive growth together.',
        'svg' => 'about/vision-illustration.svg',
    ],
];
?>
<section class="page-hero">
  <div class="container">
    <h1>Engagement Model</h1>
    <div class="breadcrumb-pill">
      <a href="<?= e(url('/')) ?>">Home</a>
      <span class="breadcrumb-dot"></span>
      <span>Engagement Model</span>
    </div>
  </div>
</section>

<section class="section-pad">
  <div class="container">
    <div class="row g-4">
      <?php foreach ($models as $m): ?>
        <div class="col-md-6">
          <div class="eng-ref-card">
            <span class="eng-ref-num"><?= e($m['num']) ?></span>
            <div class="eng-ref-art">
              <img src="<?= e(asset('images/' . $m['svg'])) ?>" alt="<?= e($m['title']) ?>" class="img-fluid" style="max-height:118px;object-fit:contain;" loading="lazy">
            </div>
            <h2 class="h6 fw-bold text-dark mb-2"><?= e($m['title']) ?></h2>
            <p class="small text-muted mb-3" style="line-height:1.65;"><?= e($m['description']) ?></p>
            <a href="<?= e(url('contact?type=quote&subject=' . urlencode($m['title']))) ?>" class="small fw-bold text-danger">Enquire Now &rarr;</a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
