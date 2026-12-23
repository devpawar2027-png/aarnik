<section class="page-hero">
  <div class="container">
    <nav aria-label="breadcrumb"><ol class="breadcrumb mb-2"><li class="breadcrumb-item"><a href="<?= e(url('/')) ?>">Home</a></li><li class="breadcrumb-item active"><?= e($page['title']) ?></li></ol></nav>
    <h1><?= e($page['title']) ?></h1>
    <?php if (!empty($page['subtitle'])): ?><p class="text-white-50 mb-0"><?= e($page['subtitle']) ?></p><?php endif; ?>
  </div>
</section>
<section class="section-pad">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-9">
        <div class="corp-card p-4 p-md-5">
          <?= sanitize_html($page['content']) ?>
        </div>
      </div>
    </div>
  </div>
</section>
