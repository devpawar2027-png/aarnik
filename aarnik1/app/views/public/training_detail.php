<?php use App\Core\Csrf; ?>
<section class="page-hero"><div class="container">
  <div class="d-flex align-items-center gap-4 flex-wrap">
    <div class="bg-white rounded-4 p-3 shadow-sm">
      <?= tech_icon($program['icon_ref'] ?? null, $program['title'], 64, $program['slug'], $program['icon_type'] ?? null) ?>
    </div>
    <div>
      <h1><?= e($program['title']) ?> Training</h1>
      <div class="breadcrumb-pill"><a href="<?= e(url('/')) ?>">Home</a><span class="breadcrumb-dot"></span><a href="<?= e(url('training')) ?>">Training</a><span class="breadcrumb-dot"></span><span><?= e($program['title']) ?></span></div>
    </div>
  </div>
</div></section>
<section class="section-pad"><div class="container"><div class="row g-5">
  <div class="col-lg-7">
    <h2 class="h4 mb-3">Course Overview</h2>
    <p><?= e($program['short_description']) ?></p>
    <div class="row g-3 my-4">
      <div class="col-sm-4"><div class="p-3 bg-light rounded border"><strong>Duration</strong><div class="text-muted small"><?= e($program['duration']) ?></div></div></div>
      <div class="col-sm-4"><div class="p-3 bg-light rounded border"><strong>Eligibility</strong><div class="text-muted small"><?= e($program['eligibility']) ?></div></div></div>
      <div class="col-sm-4"><div class="p-3 bg-light rounded border"><strong>Mode</strong><div class="text-muted small"><?= e($program['training_mode']) ?></div></div></div>
    </div>
    <?php $curr = lines_to_array($program['curriculum'] ?? ''); if ($curr): ?>
      <h3 class="h5 mb-3">Curriculum Highlights</h3>
      <ul class="list-group list-group-flush mb-4"><?php foreach ($curr as $c): ?><li class="list-group-item"><i class="bi bi-check-circle-fill text-success me-2"></i><?= e($c) ?></li><?php endforeach; ?></ul>
    <?php endif; ?>
  </div>
  <div class="col-lg-5">
    <div class="form-card">
      <h3 class="h5 mb-3">Apply / Enquire</h3>
      <form method="POST" action="<?= e(url('forms/training-apply')) ?>" data-ajax-form>
        <?= Csrf::field() ?>
        <input type="text" name="website_url_hp" class="d-none" tabindex="-1" autocomplete="off">
        <input type="hidden" name="training_id" value="<?= (int)$program['id'] ?>">
        <input type="hidden" name="course_name" value="<?= e($program['title']) ?>">
        <div class="form-feedback"></div>
        <div class="mb-2"><input type="text" name="full_name" class="form-control" placeholder="Full Name *" required></div>
        <div class="mb-2"><input type="email" name="email" class="form-control" placeholder="Email Address *" required></div>
        <div class="mb-2"><input type="text" name="phone" class="form-control" placeholder="Mobile Number *" required></div>
        <div class="mb-2"><input type="text" name="qualification" class="form-control" placeholder="Qualification / Course"></div>
        <div class="mb-2"><select name="preferred_mode" class="form-select"><option>Offline</option><option>Online</option><option>Hybrid</option></select></div>
        <div class="mb-3"><textarea name="message" class="form-control" rows="3" placeholder="Questions or preferred batch timing"></textarea></div>
        <button type="submit" class="btn btn-brand-blue w-100">Submit Training Application</button>
      </form>
    </div>
  </div>
</div></div></section>
