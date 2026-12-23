<section class="page-hero">
  <div class="container">
    <h1><?= e($heroTitle) ?></h1>
    <div class="breadcrumb-pill">
      <a href="<?= e(url('/')) ?>">Home</a>
      <span class="breadcrumb-dot"></span>
      <span><?= e($heroTitle) ?></span>
    </div>
  </div>
</section>

<section class="section-pad">
  <div class="container">
    <?php if ($mode === 'gallery' && !empty($items)):
      $galCats = array_values(array_unique(array_filter(array_column($items, 'category'))));
      if (count($galCats) > 1):
    ?>
      <div class="d-flex justify-content-center flex-wrap gap-2 mb-4">
        <button type="button" class="filter-btn active" data-filter-btn="all">All</button>
        <?php foreach ($galCats as $gc): ?>
          <button type="button" class="filter-btn" data-filter-btn="<?= e(slugify($gc)) ?>"><?= e($gc) ?></button>
        <?php endforeach; ?>
      </div>
    <?php endif; endif; ?>

    <div class="row g-4">
      <?php
      $fallbackPool = ['custom-development.jpg', 'react-js-development.jpg', 'ai-ml-development.jpg', 'laravel-development.jpg', 'android-app-development.jpg', 'social-media-marketing.jpg'];
      foreach ($items as $idx => $item):
        $catAttr = ($mode === 'gallery') ? slugify((string)($item['category'] ?? '')) : '';
        $fbImg = asset('images/services/' . $fallbackPool[$idx % count($fallbackPool)]);
      ?>
        <div class="col-md-6 col-lg-4" <?= $mode === 'gallery' ? 'data-filter-item data-category="' . e($catAttr) . '"' : '' ?>>
          <div class="corp-card">
            <?php if ($mode === 'infrastructure'):
              $infImg = !empty($item['image']) ? upload_url($item['image']) : $fbImg;
            ?>
              <img src="<?= e($infImg) ?>" alt="<?= e($item['title']) ?>" class="card-thumb" style="cursor:pointer;" data-lightbox-src="<?= e($infImg) ?>" data-lightbox-title="<?= e($item['title']) ?>" loading="lazy">
              <span class="small text-danger fw-semibold mb-1"><?= e($item['category'] ?? '') ?></span>
              <h2 class="h5 mb-2"><?= e($item['title']) ?></h2>
              <p class="small text-muted mb-0"><?= e($item['description']) ?></p>

            <?php elseif ($mode === 'clients'): ?>
              <div class="d-flex justify-content-between align-items-center mb-3">
                <?php if (!empty($item['logo'])): ?>
                  <img src="<?= e(upload_url($item['logo'])) ?>" alt="<?= e($item['name']) ?>" style="max-height:48px;max-width:140px;object-fit:contain;" loading="lazy">
                <?php else: ?>
                  <div class="icon-box mb-0"><i class="bi bi-briefcase"></i></div>
                <?php endif; ?>
                <?php if (!empty($item['is_demo'])): ?><span class="demo-badge">Demo</span><?php endif; ?>
              </div>
              <h2 class="h5 mb-1"><?= e($item['name']) ?></h2>
              <div class="small text-primary fw-semibold mb-2"><?= e($item['industry'] ?? '') ?></div>
              <p class="small text-muted flex-grow-1 mb-2"><?= e($item['description'] ?? '') ?></p>
              <?php if (!empty($item['website_url']) && filter_var($item['website_url'], FILTER_VALIDATE_URL)): ?>
                <a href="<?= e($item['website_url']) ?>" target="_blank" rel="noopener noreferrer" class="small fw-semibold">Visit Website &rarr;</a>
              <?php endif; ?>

            <?php elseif ($mode === 'testimonials'): ?>
              <div class="d-flex align-items-center gap-3 mb-3">
                <?php if (!empty($item['avatar'])): ?>
                  <img src="<?= e(upload_url($item['avatar'])) ?>" alt="<?= e($item['author_name']) ?>" class="rounded-circle" style="width:52px;height:52px;object-fit:cover;" loading="lazy">
                <?php else: ?>
                  <div class="icon-box rounded-circle mb-0" style="width:48px;height:48px;font-size:1.25rem;"><i class="bi bi-person"></i></div>
                <?php endif; ?>
                <div>
                  <strong class="d-block small"><?= e($item['author_name']) ?></strong>
                  <small class="text-muted"><?= e($item['role_company'] ?? '') ?></small>
                </div>
              </div>
              <?php if (!empty($item['rating'])): ?>
                <div class="text-warning small mb-2">
                  <?php for ($r = 0; $r < min(5, (int)$item['rating']); $r++): ?><i class="bi bi-star-fill"></i><?php endfor; ?>
                </div>
              <?php endif; ?>
              <p class="flex-grow-1 small text-muted fst-italic mb-2">&ldquo;<?= e($item['quote']) ?>&rdquo;</p>
              <?php if (!empty($item['is_demo'])): ?><span class="demo-badge align-self-start">Demo</span><?php endif; ?>

            <?php elseif ($mode === 'team'): ?>
              <div class="text-center">
                <?php if (!empty($item['photo'])): ?>
                  <img src="<?= e(upload_url($item['photo'])) ?>" alt="<?= e($item['name']) ?>" class="rounded-circle mb-3" style="width:96px;height:96px;object-fit:cover;" loading="lazy">
                <?php else: ?>
                  <div class="icon-box rounded-circle mx-auto mb-3" style="width:80px;height:80px;font-size:2rem;"><i class="bi bi-person"></i></div>
                <?php endif; ?>
                <h2 class="h5 mb-1"><?= e($item['name']) ?></h2>
                <div class="small text-danger fw-semibold mb-1"><?= e($item['designation']) ?></div>
                <?php if (!empty($item['department'])): ?><div class="small text-muted mb-2"><?= e($item['department']) ?></div><?php endif; ?>
                <p class="small text-muted mb-2"><?= e($item['bio'] ?? '') ?></p>
                <div class="d-flex justify-content-center gap-2">
                  <?php if (!empty($item['linkedin_url']) && filter_var($item['linkedin_url'], FILTER_VALIDATE_URL)): ?>
                    <a href="<?= e($item['linkedin_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary"><i class="bi bi-linkedin"></i></a>
                  <?php endif; ?>
                  <?php if (!empty($item['is_demo'])): ?><span class="demo-badge align-self-center">Demo Profile</span><?php endif; ?>
                </div>
              </div>

            <?php elseif ($mode === 'gallery'):
              $galImg = !empty($item['image']) ? upload_url($item['image']) : $fbImg;
            ?>
              <img src="<?= e($galImg) ?>" alt="<?= e($item['title']) ?>" class="card-thumb" style="cursor:pointer;" data-lightbox-src="<?= e($galImg) ?>" data-lightbox-title="<?= e($item['title']) ?>" loading="lazy">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <span class="small text-danger fw-semibold"><?= e($item['category']) ?></span>
                <?php if (!empty($item['is_demo'])): ?><span class="demo-badge">Demo</span><?php endif; ?>
              </div>
              <h2 class="h5 mb-1"><?= e($item['title']) ?></h2>
              <p class="small text-muted mb-0"><?= e($item['caption'] ?? '') ?></p>

            <?php elseif ($mode === 'apps'): ?>
              <div class="d-flex justify-content-between align-items-center mb-3">
                <?php if (!empty($item['image'])): ?>
                  <img src="<?= e(upload_url($item['image'])) ?>" alt="<?= e($item['name']) ?>" class="rounded" style="width:56px;height:56px;object-fit:cover;" loading="lazy">
                <?php else: ?>
                  <div class="icon-box mb-0"><i class="bi bi-phone"></i></div>
                <?php endif; ?>
                <?php if (!empty($item['is_demo'])): ?><span class="demo-badge">Demo</span><?php endif; ?>
              </div>
              <span class="small text-primary fw-semibold mb-1"><?= e($item['platform']) ?></span>
              <h2 class="h5 mb-2"><?= e($item['name']) ?></h2>
              <p class="small text-muted flex-grow-1 mb-3"><?= e($item['short_description']) ?></p>
              <?php if (!empty($item['store_url']) && filter_var($item['store_url'], FILTER_VALIDATE_URL)): ?>
                <a href="<?= e($item['store_url']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-brand-blue align-self-start"><i class="bi bi-box-arrow-up-right me-1"></i>Open App Link</a>
              <?php endif; ?>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
      <?php if (empty($items)): ?>
        <div class="col-12 text-center py-5 text-muted">No records available yet.</div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- Reusable Lightbox Modal for Infrastructure & Life @ Aarnik Galleries -->
<?php if (in_array($mode, ['infrastructure', 'gallery'], true)): ?>
<div class="modal fade" id="galleryLightbox" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content bg-dark border-0">
      <div class="modal-header border-0 py-2">
        <h6 class="modal-title text-white mb-0" id="lightboxTitle"></h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center p-2">
        <img src="" alt="" id="lightboxImg" class="img-fluid rounded" style="max-height:78vh;object-fit:contain;">
      </div>
    </div>
  </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', () => {
  const modalEl = document.getElementById('galleryLightbox');
  if (!modalEl || !window.bootstrap) return;
  const modal = new bootstrap.Modal(modalEl);
  const img = document.getElementById('lightboxImg');
  const title = document.getElementById('lightboxTitle');
  document.querySelectorAll('[data-lightbox-src]').forEach(el => {
    el.addEventListener('click', () => {
      img.src = el.getAttribute('data-lightbox-src') || '';
      img.alt = el.getAttribute('data-lightbox-title') || '';
      title.textContent = el.getAttribute('data-lightbox-title') || '';
      modal.show();
    });
  });
});
</script>
<?php endif; ?>
