<?php use App\Core\Csrf; use App\Services\PublicData; $s = PublicData::settings(); $selectedJob = trim((string)($_GET['job'] ?? '')); ?>
<section class="page-hero">
  <div class="container">
    <h1>Apply For Job</h1>
    <div class="breadcrumb-pill">
      <a href="<?= e(url('/')) ?>">Home</a><span class="breadcrumb-dot"></span>
      <a href="<?= e(url('career')) ?>">Career</a><span class="breadcrumb-dot"></span>
      <span>Apply For Job</span>
    </div>
  </div>
</section>

<!-- 4-Stage Hiring Process -->
<section class="section-pad pb-3">
  <div class="container">
    <div class="text-center mb-4">
      <span class="section-eyebrow">HIRING PROCESS</span>
      <h2 class="section-title mb-0">How We Hire at <?= e($s['site_name']) ?></h2>
    </div>
    <div class="row g-3">
      <?php foreach ([
        ['01', 'bi-file-earmark-text', 'Online Application', 'Submit your profile, experience, and resume securely.'],
        ['02', 'bi-search', 'Profile Review', 'Our team reviews your skills and relevant experience.'],
        ['03', 'bi-laptop', 'Technical Assessment', 'Role-focused evaluation or practical discussion.'],
        ['04', 'bi-handshake', 'HR Discussion & Offer', 'Final alignment conversation and offer confirmation.'],
      ] as $st): ?>
        <div class="col-6 col-lg-3">
          <div class="process-step">
            <div class="process-num"><?= e($st[0]) ?></div>
            <i class="bi <?= e($st[1]) ?> text-danger fs-5 mb-2 d-block"></i>
            <h3 class="h6 fw-bold mb-1"><?= e($st[2]) ?></h3>
            <p class="small text-muted mb-0"><?= e($st[3]) ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Complete 3-Section Job Application Form -->
<section class="section-pad pt-4">
  <div class="container" style="max-width: 920px;">
    <div class="form-card">
      <form method="POST" action="<?= e(url('forms/job-apply')) ?>" enctype="multipart/form-data" data-ajax-form id="jobApplyForm">
        <?= Csrf::field() ?>
        <input type="text" name="website_url_hp" class="d-none" tabindex="-1" autocomplete="off">
        <div class="form-feedback"></div>

        <!-- Section 01: Position & Contact Information -->
        <h3 class="h5 fw-bold text-primary border-bottom pb-2 mb-3">01. Position &amp; Contact Information</h3>
        <div class="row g-3 mb-4">
          <div class="col-md-6">
            <label class="form-label small fw-semibold">Job Position *</label>
            <select name="position_title" class="form-select" required>
              <option value="">Select position</option>
              <?php foreach ($jobs as $j):
                $sel = ($selectedJob !== '' && strcasecmp($selectedJob, $j['title']) === 0) ? 'selected' : '';
              ?>
                <option value="<?= e($j['title']) ?>" <?= $sel ?>><?= e($j['title']) ?> (<?= e($j['department']) ?>)</option>
              <?php endforeach; ?>
              <option value="General Application">General Application</option>
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label small fw-semibold">Full Name *</label>
            <input type="text" name="full_name" class="form-control" placeholder="Enter your full name" required>
          </div>
          <div class="col-md-6">
            <label class="form-label small fw-semibold">Email Address *</label>
            <input type="email" name="email" class="form-control" placeholder="you@example.com" required>
          </div>
          <div class="col-md-6">
            <label class="form-label small fw-semibold">Mobile / WhatsApp Number *</label>
            <input type="text" name="phone" class="form-control" placeholder="+91 98XXXXXXXX" required>
          </div>
        </div>

        <!-- Section 02: Employment Information (Conditional Fresher vs Experienced) -->
        <h3 class="h5 fw-bold text-primary border-bottom pb-2 mb-3">02. Employment Information</h3>
        <div class="row g-3 mb-4">
          <div class="col-md-6">
            <label class="form-label small fw-semibold">Total Professional Experience *</label>
            <select name="experience" id="jobExperienceSelect" class="form-select" required>
              <option value="">Select experience</option>
              <option value="Fresher">Fresher (0 Years)</option>
              <option value="0 - 1 Year">Less than 1 Year</option>
              <option value="1 - 2 Years">1 – 2 Years</option>
              <option value="2 - 4 Years">2 – 4 Years</option>
              <option value="4+ Years">4+ Years</option>
            </select>
          </div>
          <div class="col-md-6">
            <label class="form-label small fw-semibold">Highest Qualification *</label>
            <input type="text" name="qualification" class="form-control" placeholder="e.g. BTech, BCA, MCA, MBA" required>
          </div>
          <div class="col-12">
            <label class="form-label small fw-semibold">Key Skills *</label>
            <input type="text" name="skills" class="form-control" placeholder="e.g. PHP, Laravel, MySQL, Sales, Excel" required>
          </div>
        </div>

        <!-- Conditional Experienced Fields (hidden when Fresher is selected) -->
        <div class="row g-3 mb-4 d-none" id="experiencedFieldsWrap">
          <div class="col-md-6">
            <label class="form-label small fw-semibold">Previous / Current Employer</label>
            <input type="text" name="previous_employer" class="form-control" placeholder="Company name">
          </div>
          <div class="col-md-6">
            <label class="form-label small fw-semibold">Notice Period</label>
            <input type="text" name="notice_period" class="form-control" placeholder="e.g. Immediate / 30 Days">
          </div>
          <div class="col-md-4">
            <label class="form-label small fw-semibold">Current Compensation</label>
            <input type="text" name="current_ctc" class="form-control" placeholder="Optional">
          </div>
          <div class="col-md-4">
            <label class="form-label small fw-semibold">Expected Compensation</label>
            <input type="text" name="expected_ctc" class="form-control" placeholder="Optional">
          </div>
          <div class="col-md-4">
            <label class="form-label small fw-semibold">Reason for Change</label>
            <input type="text" name="reason_for_change" class="form-control" placeholder="Optional">
          </div>
        </div>

        <!-- Section 03: Drag-and-Drop Resume Upload & Cover Note -->
        <h3 class="h5 fw-bold text-primary border-bottom pb-2 mb-3">03. Resume &amp; Additional Information</h3>
        <div class="mb-3">
          <label class="form-label small fw-semibold">Resume Upload (PDF, DOC, DOCX, JPG, PNG — Max 5 MB) *</label>
          <div id="resumeDropZone" class="border border-2 border-dashed rounded-3 p-4 text-center bg-light" style="cursor:pointer;">
            <i class="bi bi-cloud-arrow-up fs-2 text-primary d-block mb-1"></i>
            <div class="small fw-semibold">Drag &amp; drop your resume here, or click to browse</div>
            <div class="small text-muted" id="resumeFileName">No file selected</div>
            <input type="file" name="resume" id="resumeFileInput" class="d-none" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" required>
            <button type="button" id="resumeRemoveBtn" class="btn btn-sm btn-outline-danger mt-2 d-none">Remove File</button>
          </div>
        </div>
        <div class="mb-4">
          <label class="form-label small fw-semibold">Cover Note / Additional Message (Optional)</label>
          <textarea name="cover_letter" class="form-control" rows="4" placeholder="Briefly tell us about yourself and why you fit this role..."></textarea>
        </div>

        <button type="submit" class="btn btn-brand-red btn-lg w-100">Submit Job Application <span class="ms-1">&rarr;</span></button>
      </form>

      <div class="d-flex justify-content-center flex-wrap gap-3 mt-4 pt-3 border-top small">
        <a href="<?= e(url('career')) ?>"><i class="bi bi-briefcase me-1"></i>View Open Positions</a>
        <a href="<?= e(url('life-at-aarnik-technology')) ?>"><i class="bi bi-images me-1"></i>Life @ Aarnik</a>
        <a href="mailto:<?= e($s['contact_email']) ?>"><i class="bi bi-envelope me-1"></i><?= e($s['contact_email']) ?></a>
      </div>
    </div>
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
  // Conditional Fresher vs Experienced fields
  const expSel = document.getElementById('jobExperienceSelect');
  const expWrap = document.getElementById('experiencedFieldsWrap');
  function syncExp() {
    const isExp = expSel && expSel.value !== '' && expSel.value !== 'Fresher';
    if (expWrap) expWrap.classList.toggle('d-none', !isExp);
  }
  if (expSel) { expSel.addEventListener('change', syncExp); syncExp(); }

  // Drag & Drop Resume Upload
  const zone = document.getElementById('resumeDropZone');
  const input = document.getElementById('resumeFileInput');
  const label = document.getElementById('resumeFileName');
  const remBtn = document.getElementById('resumeRemoveBtn');
  if (zone && input) {
    const showFile = () => {
      if (input.files && input.files[0]) {
        const f = input.files[0];
        label.textContent = f.name + ' (' + Math.round(f.size / 1024) + ' KB)';
        remBtn.classList.remove('d-none');
      } else {
        label.textContent = 'No file selected';
        remBtn.classList.add('d-none');
      }
    };
    zone.addEventListener('click', (e) => { if (e.target !== remBtn) input.click(); });
    input.addEventListener('change', showFile);
    remBtn.addEventListener('click', (e) => { e.stopPropagation(); input.value = ''; showFile(); });
    zone.addEventListener('dragover', (e) => { e.preventDefault(); zone.classList.add('border-primary'); });
    zone.addEventListener('dragleave', () => zone.classList.remove('border-primary'));
    zone.addEventListener('drop', (e) => {
      e.preventDefault();
      zone.classList.remove('border-primary');
      if (e.dataTransfer.files && e.dataTransfer.files.length) {
        input.files = e.dataTransfer.files;
        showFile();
      }
    });
  }
});
</script>
