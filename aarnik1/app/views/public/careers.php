<section class="page-hero"><div class="container">
  <nav aria-label="breadcrumb"><ol class="breadcrumb mb-2"><li class="breadcrumb-item"><a href="<?= e(url('/')) ?>">Home</a></li><li class="breadcrumb-item active">Careers</li></ol></nav>
  <h1>Careers at Aarnik Technology</h1>
  <p class="text-white-50 mb-0">Explore open engineering and internship opportunities.</p>
</div></section>
<section class="section-pad"><div class="container">
  <div class="row g-4">
    <?php
    $jobBanners = ['laravel-development.jpg', 'social-media-marketing.jpg', 'android-app-development.jpg', 'python-development.jpg', 'custom-development.jpg'];
    foreach ($jobs as $ji => $j):
      $jImg = asset('images/services/' . $jobBanners[$ji % count($jobBanners)]);
    ?>
      <div class="col-md-6 col-lg-4">
        <div class="corp-card p-0 overflow-hidden">
          <div style="aspect-ratio:16/10;overflow:hidden;background:#F4F7FC;">
            <img src="<?= e($jImg) ?>" alt="<?= e($j['title']) ?>" class="w-100 h-100" style="object-fit:cover;display:block;" loading="lazy">
          </div>
          <div class="p-4 d-flex flex-column flex-grow-1">
          <div class="d-flex flex-wrap gap-2 mb-2">
            <span class="badge bg-primary-subtle text-primary"><?= e($j['department']) ?></span>
            <span class="badge bg-light text-dark border"><?= e($j['employment_type']) ?></span>
            <span class="badge bg-light text-dark border"><i class="bi bi-geo-alt me-1"></i><?= e($j['location']) ?></span>
          </div>
          <h2 class="h5 mb-2"><?= e($j['title']) ?></h2>
          <p class="small text-muted mb-2"><strong>Experience:</strong> <?= e($j['experience']) ?> <?php if (!empty($j['deadline'])): ?>&middot; <strong>Deadline:</strong> <?= e($j['deadline']) ?><?php endif; ?></p>
          <p class="small text-muted flex-grow-1"><?= e(mb_strimwidth(strip_tags((string)$j['description']), 0, 140, '...')) ?></p>
          <div class="d-flex gap-2 mt-2">
            <a href="<?= e(url('careers/' . $j['slug'])) ?>" class="btn btn-sm btn-outline-brand">Read More</a>
            <a href="<?= e(url('apply-for-job?job=' . urlencode($j['title']))) ?>" class="btn btn-sm btn-brand-red">Apply Now</a>
          </div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
    <?php if (empty($jobs)): ?><div class="col-12 text-center py-5 text-muted">No open positions right now. Check back soon.</div><?php endif; ?>
  </div>
</div></section>
