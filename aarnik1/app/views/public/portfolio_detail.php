<section class="page-hero"><div class="container">
  <nav aria-label="breadcrumb"><ol class="breadcrumb mb-2"><li class="breadcrumb-item"><a href="<?= e(url('/')) ?>">Home</a></li><li class="breadcrumb-item"><a href="<?= e(url('portfolio')) ?>">Portfolio</a></li><li class="breadcrumb-item active"><?= e($project['title']) ?></li></ol></nav>
  <h1><?= e($project['title']) ?></h1>
  <p class="text-white-50 mb-0"><?= e($project['short_description']) ?></p>
</div></section>
<section class="section-pad"><div class="container"><div class="row g-5">
  <div class="col-lg-8">
    <?php if ((int)$project['is_demo'] === 1): ?><div class="alert alert-warning"><i class="bi bi-info-circle me-2"></i><strong>Demonstration Project:</strong> No real client relationship is implied. Replace via Admin Panel.</div><?php endif; ?>
    <h2 class="h4">Project Overview</h2>
    <div><?= sanitize_html($project['overview']) ?></div>
    <?php $reqs = lines_to_array($project['requirements'] ?? ''); if ($reqs): ?>
      <h3 class="h5 mt-4">Requirements</h3><ul><?php foreach ($reqs as $r): ?><li><?= e($r) ?></li><?php endforeach; ?></ul>
    <?php endif; ?>
    <?php $feats = lines_to_array($project['implemented_features'] ?? ''); if ($feats): ?>
      <h3 class="h5 mt-4">Implemented Features</h3><ul><?php foreach ($feats as $f): ?><li><?= e($f) ?></li><?php endforeach; ?></ul>
    <?php endif; ?>
    <?php if (!empty($project['outcomes'])): ?>
      <h3 class="h5 mt-4">Outcomes</h3><p><?= e($project['outcomes']) ?></p>
    <?php endif; ?>
  </div>
  <div class="col-lg-4">
    <div class="corp-card h-auto">
      <h3 class="h6 text-uppercase text-muted mb-3">Project Summary</h3>
      <p class="mb-2"><strong>Category:</strong> <?= e($project['category_name'] ?? 'General') ?></p>
      <p class="mb-3"><strong>Tech Stack:</strong> <?= e($project['technology_stack']) ?></p>
      <a href="<?= e(url('contact?type=project')) ?>" class="btn btn-brand-blue w-100">Discuss a Similar Project</a>
    </div>
  </div>
</div></div></section>
