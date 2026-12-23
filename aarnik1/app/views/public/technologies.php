<section class="page-hero">
  <div class="container">
    <h1>Tools &amp; Technology</h1>
    <div class="breadcrumb-pill"><a href="<?= e(url('/')) ?>">Home</a><span class="breadcrumb-dot"></span><span>Tools &amp; Technology</span></div>
  </div>
</section>
<section class="section-pad">
  <div class="container">
    <?php if (count($grouped) > 1): ?>
      <div class="d-flex justify-content-center flex-wrap gap-2 mb-4">
        <button type="button" class="filter-btn active" data-filter-btn="all">All</button>
        <?php foreach (array_keys($grouped) as $cat): ?>
          <button type="button" class="filter-btn" data-filter-btn="<?= e(slugify($cat)) ?>"><?= e($cat) ?></button>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
    <div class="row g-3">
      <?php foreach ($grouped as $category => $list): foreach ($list as $t): ?>
        <div class="col-6 col-md-4 col-lg-3" data-filter-item data-category="<?= e(slugify($category)) ?>">
          <div class="tech-card">
            <?= tech_icon($t['icon_ref'] ?? null, $t['name'], 52, slugify($t['name']), $t['icon_type'] ?? null) ?>
            <div class="fw-bold"><?= e($t['name']) ?></div>
            <span class="badge bg-light text-muted border"><?= e($category) ?></span>
            <small class="text-muted"><?= e($t['description'] ?? '') ?></small>
          </div>
        </div>
      <?php endforeach; endforeach; ?>
    </div>
  </div>
</section>
