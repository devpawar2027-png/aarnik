<section class="page-hero"><div class="container">
  <nav aria-label="breadcrumb"><ol class="breadcrumb mb-2"><li class="breadcrumb-item"><a href="<?= e(url('/')) ?>">Home</a></li><li class="breadcrumb-item"><a href="<?= e(url('blogs')) ?>">Blogs</a></li><li class="breadcrumb-item active">Article</li></ol></nav>
  <span class="badge bg-danger mb-2"><?= e($blog['category_name'] ?? 'Blog') ?></span>
  <h1><?= e($blog['title']) ?></h1>
  <p class="text-white-50 mb-0">By <?= e($blog['author_name']) ?> &middot; <?= e($blog['published_at'] ?? '') ?></p>
</div></section>
<section class="section-pad"><div class="container"><div class="row g-5">
  <div class="col-lg-8">
    <div class="corp-card p-4 p-md-5 h-auto">
      <?php
      $bdCat = strtolower((string)($blog['category_name'] ?? ''));
      $bdImg = !empty($blog['image']) ? upload_url($blog['image'])
          : asset('images/services/' . (str_contains($bdCat, 'mobile') ? 'android-app-development.jpg' : (str_contains($bdCat, 'career') || str_contains($bdCat, 'intern') ? 'python-development.jpg' : 'laravel-development.jpg')));
      ?>
      <img src="<?= e($bdImg) ?>" alt="<?= e($blog['title']) ?>" class="img-fluid rounded-3 mb-4 w-100" style="max-height:360px;object-fit:cover;">
      <div><?= sanitize_html($blog['content']) ?></div>
      <?php if (!empty($tags)): ?>
        <div class="mt-4 pt-3 border-top d-flex flex-wrap gap-2">
          <?php foreach ($tags as $t): ?><span class="badge bg-light text-dark border">#<?= e($t['name']) ?></span><?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="corp-card h-auto">
      <h3 class="h6 text-uppercase text-muted mb-3">Recent Posts</h3>
      <ul class="list-unstyled mb-0">
        <?php foreach ($recent as $r): ?>
          <li class="mb-3 pb-2 border-bottom">
            <a href="<?= e(url('blogs/' . $r['slug'])) ?>" class="fw-semibold d-block"><?= e($r['title']) ?></a>
            <small class="text-muted"><?= e($r['published_at'] ?? '') ?></small>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </div>
</div></div></section>
