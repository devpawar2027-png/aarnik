<?php use App\Core\Csrf; ?>
<section class="page-hero"><div class="container">
  <nav aria-label="breadcrumb"><ol class="breadcrumb mb-2"><li class="breadcrumb-item"><a href="<?= e(url('/')) ?>">Home</a></li><li class="breadcrumb-item"><a href="<?= e(url('products')) ?>">Products</a></li><li class="breadcrumb-item active"><?= e($product['name']) ?></li></ol></nav>
  <h1><?= e($product['name']) ?></h1>
  <p class="text-white-50 mb-0"><?= e($product['short_description']) ?></p>
</div></section>
<section class="section-pad"><div class="container"><div class="row g-5">
  <div class="col-lg-7">
    <?php if ((int)$product['is_demo'] === 1): ?><div class="alert alert-warning"><i class="bi bi-info-circle me-2"></i><strong>Demonstration Content:</strong> Replace with live product details in Admin Panel &rarr; Products.</div><?php endif; ?>
    <?php if (!empty($product['image'])): ?><img src="<?= e(upload_url($product['image'])) ?>" alt="<?= e($product['name']) ?>" class="img-fluid rounded-3 mb-4"><?php endif; ?>
    <h2 class="h4 mb-3">Overview</h2>
    <div><?= sanitize_html($product['overview']) ?></div>
    <?php $feats = lines_to_array($product['features'] ?? ''); if ($feats): ?>
      <h3 class="h5 mt-4 mb-2">Features</h3><ul><?php foreach ($feats as $f): ?><li><?= e($f) ?></li><?php endforeach; ?></ul>
    <?php endif; ?>
    <?php $bens = lines_to_array($product['benefits'] ?? ''); if ($bens): ?>
      <h3 class="h5 mt-4 mb-2">Benefits</h3><ul><?php foreach ($bens as $b): ?><li><?= e($b) ?></li><?php endforeach; ?></ul>
    <?php endif; ?>
    <?php if (!empty($product['technology_stack'])): ?>
      <p class="mt-4"><strong>Technologies:</strong> <?= e($product['technology_stack']) ?></p>
    <?php endif; ?>
  </div>
  <div class="col-lg-5">
    <div class="form-card">
      <h3 class="h5 mb-3">Enquire About This Product</h3>
      <form method="POST" action="<?= e(url('forms/product-enquiry')) ?>" data-ajax-form>
        <?= Csrf::field() ?>
        <input type="text" name="website_url_hp" class="d-none" tabindex="-1" autocomplete="off">
        <input type="hidden" name="product_id" value="<?= (int)$product['id'] ?>">
        <input type="hidden" name="product_name" value="<?= e($product['name']) ?>">
        <div class="form-feedback"></div>
        <div class="mb-2"><input type="text" name="full_name" class="form-control" placeholder="Full Name *" required></div>
        <div class="mb-2"><input type="email" name="email" class="form-control" placeholder="Email Address *" required></div>
        <div class="mb-2"><input type="text" name="phone" class="form-control" placeholder="Mobile Number *" required></div>
        <div class="mb-2"><input type="text" name="company" class="form-control" placeholder="Company"></div>
        <div class="mb-3"><textarea name="message" class="form-control" rows="4" placeholder="Your enquiry *" required></textarea></div>
        <button type="submit" class="btn btn-brand-red w-100">Submit Product Enquiry</button>
      </form>
    </div>
  </div>
</div></div></section>
