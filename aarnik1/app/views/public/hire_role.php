<?php use App\Core\Csrf; ?>
<section class="page-hero">
  <div class="container">
    <h1>Hire <?= e($role['title']) ?></h1>
    <div class="breadcrumb-pill"><a href="<?= e(url('/')) ?>">Home</a><span class="breadcrumb-dot"></span><a href="<?= e(url('hiring')) ?>">Careers</a><span class="breadcrumb-dot"></span><span><?= e($role['title']) ?></span></div>
  </div>
</section>
<section class="section-pad">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-7">
        <h2 class="h4 mb-3">Hire Dedicated <?= e($role['title']) ?></h2>
        <p class="lead fs-6 text-muted"><?= e($role['short_description']) ?></p>
        <?php if (!empty($role['skills'])): ?>
          <p class="mt-3"><strong>Core Skills:</strong> <?= e($role['skills']) ?></p>
        <?php endif; ?>
        <?php $hl = lines_to_array($role['highlights'] ?? ''); if ($hl): ?>
          <h3 class="h5 mt-4 mb-2">Why Hire From Aarnik Technology</h3>
          <ul><?php foreach ($hl as $h): ?><li class="mb-1"><?= e($h) ?></li><?php endforeach; ?></ul>
        <?php endif; ?>
      </div>
      <div class="col-lg-5">
        <div class="form-card">
          <h3 class="h5 mb-3">Request <?= e($role['title']) ?></h3>
          <form method="POST" action="<?= e(url('forms/contact')) ?>" data-ajax-form>
            <?= Csrf::field() ?>
            <input type="text" name="website_url_hp" class="d-none" tabindex="-1" autocomplete="off">
            <input type="hidden" name="enquiry_type" value="quote">
            <input type="hidden" name="subject" value="Hire <?= e($role['title']) ?>">
            <div class="form-feedback"></div>
            <div class="mb-2"><input type="text" name="full_name" class="form-control" placeholder="Your Name *" required></div>
            <div class="mb-2"><input type="email" name="email" class="form-control" placeholder="Email Address *" required></div>
            <div class="mb-2"><input type="text" name="phone" class="form-control" placeholder="Phone Number *" required></div>
            <div class="mb-3"><textarea name="message" class="form-control" rows="4" placeholder="Project scope, duration & requirements *" required></textarea></div>
            <button type="submit" class="btn btn-brand-red w-100">Submit Hiring Request</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>
