<?php use App\Core\Csrf; ?>
<section class="page-hero"><div class="container">
  <nav aria-label="breadcrumb"><ol class="breadcrumb mb-2"><li class="breadcrumb-item"><a href="<?= e(url('/')) ?>">Home</a></li><li class="breadcrumb-item"><a href="<?= e(url('careers')) ?>">Careers</a></li><li class="breadcrumb-item active"><?= e($job['title']) ?></li></ol></nav>
  <h1><?= e($job['title']) ?></h1>
  <p class="text-white-50 mb-0"><?= e($job['department']) ?> &middot; <?= e($job['location']) ?> &middot; <?= e($job['employment_type']) ?></p>
</div></section>
<section class="section-pad"><div class="container"><div class="row g-5">
  <div class="col-lg-7">
    <h2 class="h4 mb-3">Job Description</h2>
    <div><?= sanitize_html($job['description']) ?></div>
    <p class="mt-3"><strong>Experience:</strong> <?= e($job['experience']) ?></p>
    <?php if (!empty($job['required_skills'])): ?><p><strong>Required Skills:</strong> <?= e($job['required_skills']) ?></p><?php endif; ?>
    <?php $resps = lines_to_array($job['responsibilities'] ?? ''); if ($resps): ?>
      <h3 class="h5 mt-4">Responsibilities</h3><ul><?php foreach ($resps as $r): ?><li><?= e($r) ?></li><?php endforeach; ?></ul>
    <?php endif; ?>
  </div>
  <div class="col-lg-5">
    <div class="form-card">
      <h3 class="h5 mb-3">Apply for This Position</h3>
      <form method="POST" action="<?= e(url('forms/job-apply')) ?>" enctype="multipart/form-data" data-ajax-form>
        <?= Csrf::field() ?>
        <input type="text" name="website_url_hp" class="d-none" tabindex="-1" autocomplete="off">
        <input type="hidden" name="job_id" value="<?= (int)$job['id'] ?>">
        <input type="hidden" name="position_title" value="<?= e($job['title']) ?>">
        <div class="form-feedback"></div>
        <div class="mb-2"><input type="text" name="full_name" class="form-control" placeholder="Full Name *" required></div>
        <div class="mb-2"><input type="email" name="email" class="form-control" placeholder="Email Address *" required></div>
        <div class="mb-2"><input type="text" name="phone" class="form-control" placeholder="Mobile Number *" required></div>
        <div class="mb-2"><input type="text" name="qualification" class="form-control" placeholder="Qualification *" required></div>
        <div class="mb-2"><input type="text" name="experience" class="form-control" placeholder="Experience (e.g. 1.5 Years) *" required></div>
        <div class="mb-2"><input type="text" name="skills" class="form-control" placeholder="Key Skills *" required></div>
        <div class="mb-2"><label class="form-label small mb-1">Resume (PDF/DOC/DOCX) *</label><input type="file" name="resume" class="form-control form-control-sm" accept=".pdf,.doc,.docx" required></div>
        <div class="mb-3"><textarea name="cover_letter" class="form-control" rows="3" placeholder="Cover letter (optional)"></textarea></div>
        <button type="submit" class="btn btn-brand-red w-100">Submit Application</button>
      </form>
    </div>
  </div>
</div></div></section>
