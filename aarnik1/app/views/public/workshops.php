<section class="page-hero">
  <div class="container">
    <h1>Workshops &amp; Seminars</h1>
    <div class="breadcrumb-pill"><a href="<?= e(url('/')) ?>">Home</a><span class="breadcrumb-dot"></span><span>Workshops</span></div>
  </div>
</section>
<section class="section-pad">
  <div class="container">
    <div class="row g-4">
      <?php
      $wsBanners = ['react-js-development.jpg', 'ai-ml-development.jpg', 'node-js-development.jpg', 'python-development.jpg'];
      foreach ($workshops as $wi => $w):
        $wImg = !empty($w['image']) ? upload_url($w['image']) : asset('images/services/' . $wsBanners[$wi % count($wsBanners)]);
      ?>
        <div class="col-md-6 col-lg-4">
          <div class="corp-card">
            <img src="<?= e($wImg) ?>" alt="<?= e($w['title']) ?>" class="card-thumb" loading="lazy">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <span class="small fw-semibold text-danger"><?= e($w['topic'] ?? 'Workshop') ?></span>
              <?php if ((int)($w['is_demo'] ?? 0) === 1): ?><span class="demo-badge">Demo</span><?php endif; ?>
            </div>
            <h2 class="h5 mb-2"><?= e($w['title']) ?></h2>
            <p class="small text-muted flex-grow-1 mb-2"><?= e($w['description'] ?? '') ?></p>
            <div class="small text-muted border-top pt-2 mt-2">
              <?php if (!empty($w['college_or_venue'])): ?><i class="bi bi-geo-alt me-1 text-danger"></i><?= e($w['college_or_venue']) ?><?php endif; ?>
              <?php if (!empty($w['event_date'])): ?> &middot; <?= e($w['event_date']) ?><?php endif; ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
      <?php if (empty($workshops)): ?><div class="col-12 text-center py-5 text-muted">No workshops added yet. Manage them in Admin &rarr; Workshops.</div><?php endif; ?>
    </div>
  </div>
</section>
