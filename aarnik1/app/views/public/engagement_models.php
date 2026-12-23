<section class="page-hero"><div class="container">
  <nav aria-label="breadcrumb"><ol class="breadcrumb mb-2"><li class="breadcrumb-item"><a href="<?= e(url('/')) ?>">Home</a></li><li class="breadcrumb-item active">Engagement Model</li></ol></nav>
  <h1>Engagement Models</h1>
  <p class="text-white-50 mb-0">Flexible collaboration structures matched to your scope, timeline, and roadmap.</p>
</div></section>
<section class="section-pad"><div class="container"><div class="row g-4">
  <?php foreach ($items as $em): ?>
    <div class="col-lg-4">
      <div class="corp-card">
        <div class="icon-box"><i class="bi <?= e($em['icon'] ?: 'bi-people') ?>"></i></div>
        <h2 class="h5 mb-1"><?= e($em['title']) ?></h2>
        <div class="small text-danger fw-semibold mb-2"><?= e($em['subtitle'] ?? '') ?></div>
        <p class="small text-muted mb-3"><?= e($em['description']) ?></p>
        <ul class="small flex-grow-1 mb-3">
          <?php foreach (lines_to_array($em['features'] ?? '') as $f): ?><li><?= e($f) ?></li><?php endforeach; ?>
        </ul>
        <div class="small text-muted border-top pt-2 mb-3"><strong>Best for:</strong> <?= e($em['best_for'] ?? '') ?></div>
        <a href="<?= e(url('contact?type=quote')) ?>" class="btn btn-sm btn-brand-red align-self-start">Enquire Now &rarr;</a>
      </div>
    </div>
  <?php endforeach; ?>
</div></div></section>
