<section class="section-pad text-center">
  <div class="container py-4">
    <div class="display-1 fw-bold" style="color: var(--brand-blue);">404</div>
    <h1 class="h2 mb-3">Page Not Found</h1>
    <p class="text-muted mx-auto mb-4" style="max-width: 520px;">The page you are looking for may have been moved, renamed, or does not exist.</p>
    <div class="d-flex justify-content-center gap-3 flex-wrap">
      <a href="<?= e(url('/')) ?>" class="btn btn-brand-blue"><i class="bi bi-house me-1"></i>Back to Home</a>
      <a href="<?= e(url('services')) ?>" class="btn btn-outline-brand">Explore Services</a>
      <a href="<?= e(url('contact')) ?>" class="btn btn-brand-red">Contact Us</a>
    </div>
  </div>
</section>
