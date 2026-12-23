<section class="page-hero"><div class="container">
  <h1>Training Programs</h1>
  <div class="breadcrumb-pill"><a href="<?= e(url('/')) ?>">Home</a><span class="breadcrumb-dot"></span><span>Training</span></div>
</div></section>
<section class="section-pad"><div class="container">
  <div class="row g-4">
    <?php foreach ($programs as $p): ?>
      <div class="col-md-6 col-lg-4">
        <div class="corp-card">
          <div class="service-icon-wrap">
            <?= tech_icon($p['icon_ref'] ?? null, $p['title'], 48, $p['slug'], $p['icon_type'] ?? null) ?>
          </div>
          <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="badge bg-primary-subtle text-primary"><?= e($p['duration']) ?></span>
            <small class="text-muted"><?= e($p['training_mode']) ?></small>
          </div>
          <h2 class="h5 mb-2"><?= e($p['title']) ?> Training</h2>
          <p class="small text-muted flex-grow-1 mb-3"><?= e($p['short_description']) ?></p>
          <a href="<?= e(url('training/' . $p['slug'])) ?>" class="btn btn-sm btn-brand-blue align-self-start">View Curriculum &amp; Apply</a>
        </div>
      </div>
    <?php endforeach; ?>
    <?php if (empty($programs)): ?><div class="col-12 text-center py-5 text-muted">Run the incremental migration <code>database/migrations/001_redesign_upgrade.sql</code> to load the 12 default training courses.</div><?php endif; ?>
  </div>
</div></section>
