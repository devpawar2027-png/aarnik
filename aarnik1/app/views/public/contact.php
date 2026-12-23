<?php use App\Core\Csrf; use App\Services\PublicData; $s = PublicData::settings(); ?>
<!-- Full-width Contact Us Banner matching reference screenshot -->
<section class="page-hero">
  <div class="container">
    <h1>Contact Us</h1>
    <div class="breadcrumb-pill">
      <a href="<?= e(url('/')) ?>">Home</a>
      <span class="breadcrumb-dot"></span>
      <span>Contact Us</span>
    </div>
  </div>
</section>

<!-- Three Floating Corporate Contact Cards (Navy / Red / Navy top accent bars) -->
<section class="section-pad pb-4">
  <div class="container">
    <div class="row g-4">
      <div class="col-md-4">
        <div class="contact-info-card">
          <div class="contact-icon-box"><i class="bi bi-telephone-fill"></i></div>
          <h2 class="h5 mb-2">Phone Number</h2>
          <a href="tel:<?= e(preg_replace('/\s+/', '', $s['contact_phone'])) ?>" class="text-muted fw-medium"><?= e($s['contact_phone']) ?></a>
        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-info-card accent-red">
          <div class="contact-icon-box"><i class="bi bi-geo-alt-fill"></i></div>
          <h2 class="h5 mb-2">Our Location</h2>
          <div class="text-muted fw-medium mb-2"><?= e($s['contact_address']) ?></div>
          <?php if (!empty($s['google_maps_url']) && filter_var($s['google_maps_url'], FILTER_VALIDATE_URL)): ?>
            <a href="<?= e($s['google_maps_url']) ?>" target="_blank" rel="noopener noreferrer" class="small fw-semibold text-danger">
              <i class="bi bi-map me-1"></i>Get Directions &rarr;
            </a>
          <?php endif; ?>
        </div>
      </div>
      <div class="col-md-4">
        <div class="contact-info-card">
          <div class="contact-icon-box"><i class="bi bi-envelope-fill"></i></div>
          <h2 class="h5 mb-2">Email Address</h2>
          <a href="mailto:<?= e($s['contact_email']) ?>" class="text-muted fw-medium"><?= e($s['contact_email']) ?></a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Contact Form & Map -->
<section class="section-pad pt-4">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-7">
        <div class="form-card">
          <h2 class="h4 mb-1">Send Us a Message</h2>
          <p class="small text-muted mb-4">Fields marked with * are required. All enquiries are stored permanently in MySQL.</p>
          <form method="POST" action="<?= e(url('forms/contact')) ?>" data-ajax-form>
            <?= Csrf::field() ?>
            <input type="text" name="website_url_hp" class="d-none" tabindex="-1" autocomplete="off">
            <input type="hidden" name="enquiry_type" value="<?= e($type ?? 'contact') ?>">
            <div class="form-feedback"></div>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label small fw-semibold">Your Name *</label>
                <input type="text" name="full_name" class="form-control" placeholder="Enter your name" required>
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-semibold">Your Email *</label>
                <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-semibold">Your Contact Number *</label>
                <input type="text" name="phone" class="form-control" placeholder="+91 98XXXXXXXX" required>
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-semibold">Your Subject</label>
                <input type="text" name="subject" class="form-control" placeholder="Subject (optional)">
              </div>
              <div class="col-12">
                <label class="form-label small fw-semibold">Message *</label>
                <textarea name="message" class="form-control" rows="5" placeholder="Write your message here..." required></textarea>
              </div>
              <div class="col-12">
                <button type="submit" class="btn btn-brand-red px-4 py-2">Send Message <i class="bi bi-send ms-1"></i></button>
              </div>
            </div>
          </form>
        </div>
      </div>

      <div class="col-lg-5">
        <div class="corp-card h-100">
          <h3 class="h5 mb-3">Business Hours &amp; Location</h3>
          <p class="text-muted small mb-3"><i class="bi bi-clock text-danger me-2"></i><?= e($s['office_hours']) ?></p>
          <?php if (!empty($s['google_maps_embed'])): ?>
            <div class="ratio ratio-4x3 rounded overflow-hidden border">
              <iframe src="<?= e($s['google_maps_embed']) ?>" style="border:0;" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Office Map"></iframe>
            </div>
          <?php else: ?>
            <div class="bg-light border rounded-3 p-4 text-center text-muted flex-grow-1 d-flex flex-column justify-content-center">
              <i class="bi bi-map fs-1 mb-2 text-primary opacity-50"></i>
              <div class="small fw-semibold mb-1">Google Maps Embed Not Configured</div>
              <small>Set <code>google_maps_embed</code> in Admin &rarr; Website Settings to display your verified office map.</small>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</section>
