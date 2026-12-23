<?php
use App\Core\Csrf;
use App\Services\PublicData;
$s = PublicData::settings();
$waDigits = preg_replace('/\D+/', '', $s['contact_whatsapp'] ?? $s['contact_phone']) ?? '';
$selectedProgram = trim((string)($_GET['program'] ?? ''));
?>
<section class="page-hero">
  <div class="container">
    <h1>Apply For Internship</h1>
    <div class="breadcrumb-pill">
      <a href="<?= e(url('/')) ?>">Home</a><span class="breadcrumb-dot"></span>
      <a href="<?= e(url('internship-list')) ?>">Internship</a><span class="breadcrumb-dot"></span>
      <span>Apply For Internship</span>
    </div>
  </div>
</section>

<section class="section-pad">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-8">
        <div class="form-card">
          <h2 class="h4 mb-3">Internship Application Form</h2>
          <form method="POST" action="<?= e(url('forms/internship-apply')) ?>" enctype="multipart/form-data" data-ajax-form>
            <?= Csrf::field() ?>
            <input type="text" name="website_url_hp" class="d-none" tabindex="-1" autocomplete="off">
            <input type="hidden" name="program_name" value="<?= e($selectedProgram ?: 'General Internship') ?>">
            <div class="form-feedback"></div>
            <div class="row g-3">
              <!-- 1. Student Full Name -->
              <div class="col-md-6"><label class="form-label small fw-semibold">Full Name *</label><input type="text" name="full_name" class="form-control" required></div>
              <!-- 2. Email -->
              <div class="col-md-6"><label class="form-label small fw-semibold">Email *</label><input type="email" name="email" class="form-control" required></div>
              <!-- 3. Contact Number -->
              <div class="col-md-6"><label class="form-label small fw-semibold">Contact Number *</label><input type="text" name="phone" class="form-control" required></div>
              <!-- 4. Gender -->
              <div class="col-md-6"><label class="form-label small fw-semibold">Gender *</label>
                <select name="gender" class="form-select" required>
                  <option value="">Select gender</option><option>Male</option><option>Female</option><option>Other</option><option>Prefer not to say</option>
                </select>
              </div>
              <!-- 5. Internship Domain -->
              <div class="col-md-4"><label class="form-label small fw-semibold">Internship Domain *</label>
                <select name="domain" class="form-select" required>
                  <option value="">Select domain</option>
                  <?php foreach (['Python','Django','PHP','Laravel','React JS','Node JS','MERN Stack','AI & ML','Flutter','Data Science','Data Analytics','Cybersecurity'] as $d): ?><option><?= e($d) ?></option><?php endforeach; ?>
                </select>
              </div>
              <!-- 6. Internship Duration -->
              <div class="col-md-4"><label class="form-label small fw-semibold">Duration *</label>
                <select name="duration" class="form-select" required>
                  <option value="">Select duration</option><option>120 Hours</option><option>3 Months</option><option>6 Months</option>
                </select>
              </div>
              <!-- 7. Internship Mode -->
              <div class="col-md-4"><label class="form-label small fw-semibold">Mode *</label>
                <select name="mode" class="form-select" required>
                  <option value="">Select mode</option><option>Offline</option><option>Online</option><option>Hybrid</option>
                </select>
              </div>
              <!-- 8. City -->
              <div class="col-md-6"><label class="form-label small fw-semibold">City *</label><input type="text" name="city" class="form-control" placeholder="e.g. Ahmedabad" required></div>
              <!-- 9. College Name -->
              <div class="col-md-6"><label class="form-label small fw-semibold">College Name *</label><input type="text" name="college" class="form-control" required></div>
              <!-- 10. College Degree -->
              <div class="col-md-6"><label class="form-label small fw-semibold">College Degree *</label>
                <select name="qualification" class="form-select" required>
                  <option value="">Select degree</option>
                  <?php foreach (['Diploma','BE','BTech','BCA','BSc IT','BBA','MBA','MCA','MSc IT'] as $q): ?><option><?= e($q) ?></option><?php endforeach; ?>
                </select>
              </div>
              <!-- 11. College Semester -->
              <div class="col-md-6"><label class="form-label small fw-semibold">College Semester *</label><input type="text" name="semester" class="form-control" placeholder="e.g. 6th / Last Semester" required></div>
              <!-- 12. GitHub Profile Link (Optional) -->
              <div class="col-12"><label class="form-label small fw-semibold">GitHub Profile Link (Optional)</label><input type="url" name="github_url" class="form-control" placeholder="https://github.com/yourusername"></div>
              <!-- 13. Resume Upload (Required) -->
              <div class="col-12"><label class="form-label small fw-semibold">Resume Upload (PDF, DOC, DOCX, JPG, PNG — Max 5 MB) *</label><input type="file" name="resume" class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" required></div>
              <!-- 14. Message (Required) -->
              <div class="col-12"><label class="form-label small fw-semibold">Message *</label><textarea name="message" class="form-control" rows="4" placeholder="Share your learning goals and preferred batch timing..." required></textarea></div>
              <div class="col-12"><button type="submit" class="btn btn-brand-red btn-lg w-100">Send Message <span class="ms-1">&rarr;</span></button></div>
            </div>
          </form>
        </div>
      </div>

      <!-- Internship Contact Card -->
      <div class="col-lg-4">
        <div class="home-contact-dark h-auto">
          <span class="home-dark-eyebrow mb-3">INTERNSHIP SUPPORT</span>
          <h3 class="h5 text-white mb-2">Have Questions?</h3>
          <p class="small text-white-50 mb-4">Contact <?= e($s['site_name']) ?> for internship batches, college letters, and final-year project guidance.</p>
          <div class="home-contact-item mb-3">
            <small class="d-block text-white-50">EMAIL US</small>
            <a href="mailto:<?= e($s['contact_email']) ?>" class="text-white fw-bold small"><?= e($s['contact_email']) ?></a>
          </div>
          <div class="home-contact-item mb-3">
            <small class="d-block text-white-50">CALL / WHATSAPP</small>
            <a href="tel:<?= e(preg_replace('/\s+/', '', $s['contact_phone'])) ?>" class="text-white fw-bold small d-block mb-2"><?= e($s['contact_phone']) ?></a>
            <?php if (strlen($waDigits) >= 8): ?>
              <a href="https://wa.me/<?= e($waDigits) ?>?text=<?= rawurlencode('Hello Aarnik Technology, I want to enquire about your Internship program.') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-success w-100">
                <i class="bi bi-whatsapp me-1"></i>Message on WhatsApp
              </a>
            <?php endif; ?>
          </div>
          <div class="home-contact-item">
            <small class="d-block text-white-50">OFFICE</small>
            <div class="small text-white"><?= e($s['contact_address']) ?></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
