<section class="page-hero"><div class="container">
  <nav aria-label="breadcrumb"><ol class="breadcrumb mb-2"><li class="breadcrumb-item"><a href="<?= e(url('/')) ?>">Home</a></li><li class="breadcrumb-item active">Blogs</li></ol></nav>
  <h1>Blogs &amp; Technical Insights</h1>
  <p class="text-white-50 mb-0">Articles on web engineering, mobile development, security, and IT careers.</p>
</div></section>
<section class="section-pad"><div class="container">
  <form method="GET" action="<?= e(url('blogs')) ?>" class="row g-2 mb-4">
    <div class="col-md-6"><input type="search" name="q" value="<?= e($q) ?>" class="form-control" placeholder="Search articles..."></div>
    <div class="col-md-4">
      <select name="category" class="form-select">
        <option value="">All Categories</option>
        <?php foreach ($categories as $c): ?><option value="<?= e($c['slug']) ?>" <?= $catSlug === $c['slug'] ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-2"><button type="submit" class="btn btn-brand-blue w-100">Filter</button></div>
  </form>
  <div class="row g-4">
    <?php
    $blogBanners = ['laravel-development.jpg', 'android-app-development.jpg', 'python-development.jpg', 'react-js-development.jpg', 'ai-ml-development.jpg', 'seo-services.jpg'];
    foreach ($blogs as $bi => $b):
      $bCat = strtolower((string)($b['category_name'] ?? ''));
      if (!empty($b['image'])) {
          $bImg = upload_url($b['image']);
      } elseif (str_contains($bCat, 'mobile')) {
          $bImg = asset('images/services/android-app-development.jpg');
      } elseif (str_contains($bCat, 'career') || str_contains($bCat, 'intern')) {
          $bImg = asset('images/services/python-development.jpg');
      } elseif (str_contains($bCat, 'web')) {
          $bImg = asset('images/services/laravel-development.jpg');
      } else {
          $bImg = asset('images/services/' . $blogBanners[$bi % count($blogBanners)]);
      }
    ?>
      <div class="col-md-6 col-lg-4">
        <div class="corp-card p-0 overflow-hidden">
          <div style="aspect-ratio:16/10;overflow:hidden;background:#F4F7FC;">
            <img src="<?= e($bImg) ?>" alt="<?= e($b['title']) ?>" class="w-100 h-100" style="object-fit:cover;display:block;" loading="lazy">
          </div>
          <div class="p-4 d-flex flex-column flex-grow-1">
          <div class="d-flex justify-content-between small text-muted mb-2">
            <span class="text-danger fw-semibold"><?= e($b['category_name'] ?? 'Blog') ?></span>
            <span><?= e($b['published_at'] ?? '') ?></span>
          </div>
          <h2 class="h5 mb-2"><?= e($b['title']) ?></h2>
          <p class="small text-muted flex-grow-1 mb-3"><?= e($b['short_description']) ?></p>
          <a href="<?= e(url('blogs/' . $b['slug'])) ?>" class="fw-semibold small">Read Article <i class="bi bi-arrow-right ms-1"></i></a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
    <?php if (empty($blogs)): ?><div class="col-12 text-center py-5 text-muted">No published blog articles match your filter.</div><?php endif; ?>
  </div>
  <?php if ($totalPages > 1): ?>
    <nav class="mt-4"><ul class="pagination justify-content-center">
      <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <li class="page-item <?= $i === $page ? 'active' : '' ?>"><a class="page-link" href="<?= e(url('blogs?page=' . $i . '&q=' . urlencode($q) . '&category=' . urlencode($catSlug))) ?>"><?= $i ?></a></li>
      <?php endfor; ?>
    </ul></nav>
  <?php endif; ?>
</div></section>
