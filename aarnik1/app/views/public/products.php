<section class="page-hero"><div class="container">
  <nav aria-label="breadcrumb"><ol class="breadcrumb mb-2"><li class="breadcrumb-item"><a href="<?= e(url('/')) ?>">Home</a></li><li class="breadcrumb-item active">Products</li></ol></nav>
  <h1>Our Products</h1>
  <p class="text-white-50 mb-0">Software products and demonstration platforms managed via the Admin Panel.</p>
</div></section>
<section class="section-pad"><div class="container">
  <div class="row g-4">
    <?php
    $prodBanners = ['custom-development.jpg', 'ecommerce-development.jpg', 'mern-stack-development.jpg', 'cross-platform-app-development.jpg', 'node-js-development.jpg'];
    foreach ($products as $pi => $p):
      $pImg = !empty($p['image']) ? upload_url($p['image']) : asset('images/services/' . $prodBanners[$pi % count($prodBanners)]);
    ?>
      <div class="col-md-6 col-lg-4">
        <div class="corp-card">
          <img src="<?= e($pImg) ?>" alt="<?= e($p['name']) ?>" class="card-thumb" loading="lazy">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="small fw-semibold text-primary"><?= e($p['category_name'] ?? 'Product') ?></span>
            <?php if ((int)$p['is_demo'] === 1): ?><span class="demo-badge">Demo</span><?php endif; ?>
          </div>
          <h2 class="h5 mb-2"><?= e($p['name']) ?></h2>
          <p class="small text-muted flex-grow-1 mb-3"><?= e($p['short_description']) ?></p>
          <a href="<?= e(url('products/' . $p['slug'])) ?>" class="btn btn-sm btn-outline-brand align-self-start">View Details</a>
        </div>
      </div>
    <?php endforeach; ?>
    <?php if (empty($products)): ?><div class="col-12 text-center py-5 text-muted">No active products available yet.</div><?php endif; ?>
  </div>
</div></section>
