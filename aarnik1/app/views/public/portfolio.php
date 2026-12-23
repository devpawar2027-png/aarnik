<section class="page-hero"><div class="container">
  <nav aria-label="breadcrumb"><ol class="breadcrumb mb-2"><li class="breadcrumb-item"><a href="<?= e(url('/')) ?>">Home</a></li><li class="breadcrumb-item active">Portfolio</li></ol></nav>
  <h1>Portfolio Showcase</h1>
  <p class="text-white-50 mb-0">Demonstration projects illustrating our architecture, UI craft, and engineering standards.</p>
</div></section>
<section class="section-pad"><div class="container">
  <div class="d-flex flex-wrap gap-2 mb-4">
    <button class="filter-btn active" data-filter-btn="all">All</button>
    <?php foreach ($categories as $c): ?><button class="filter-btn" data-filter-btn="<?= e($c['slug']) ?>"><?= e($c['name']) ?></button><?php endforeach; ?>
  </div>
  <div class="row g-4">
    <?php
    $pfFallbacks = ['custom-development.jpg','cross-platform-app-development.jpg','ai-ml-development.jpg','ecommerce-development.jpg','react-js-development.jpg'];
    foreach ($projects as $pi => $pf):
      $pfImg = !empty($pf['image']) ? upload_url($pf['image']) : asset('images/services/' . $pfFallbacks[$pi % count($pfFallbacks)]);
    ?>
      <div class="col-md-6 col-lg-4" data-filter-item data-category="<?= e($pf['category_slug'] ?? '') ?>">
        <div class="corp-card">
          <img src="<?= e($pfImg) ?>" alt="<?= e($pf['title']) ?>" class="card-thumb" loading="lazy">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="small fw-semibold text-primary"><?= e($pf['category_name'] ?? 'Showcase') ?></span>
            <?php if ((int)$pf['is_demo'] === 1): ?><span class="demo-badge">Demo Project</span><?php endif; ?>
          </div>
          <h2 class="h5 mb-2"><?= e($pf['title']) ?></h2>
          <p class="small text-muted flex-grow-1 mb-2"><?= e($pf['short_description']) ?></p>
          <div class="small text-muted mb-3"><i class="bi bi-stack me-1"></i><?= e($pf['technology_stack']) ?></div>
          <a href="<?= e(url('portfolio/' . $pf['slug'])) ?>" class="btn btn-sm btn-outline-brand align-self-start">View Project</a>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div></section>
