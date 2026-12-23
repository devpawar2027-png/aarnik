<section class="page-hero">
  <div class="container">
    <h1>Internship List</h1>
    <div class="breadcrumb-pill">
      <a href="<?= e(url('/')) ?>">Home</a>
      <span class="breadcrumb-dot"></span>
      <span>Internship List</span>
    </div>
  </div>
</section>

<section class="section-pad">
  <div class="container" style="max-width: 1120px;">
    <div class="row g-4" id="intListGrid">
      <?php
      $intBanners = ['ai-ml-development.jpg', 'python-development.jpg', 'mern-stack-development.jpg', 'react-js-development.jpg', 'laravel-development.jpg', 'node-js-development.jpg', 'android-app-development.jpg', 'cross-platform-app-development.jpg', 'custom-development.jpg'];
      foreach ($internships as $ii => $intItem):
        $intImg = !empty($intItem['image']) ? upload_url($intItem['image']) : asset('images/services/' . $intBanners[$ii % count($intBanners)]);
      ?>
        <div class="col-sm-6 col-lg-3 int-grid-col">
          <a href="<?= e(url('internship/' . $intItem['slug'])) ?>" class="srv-ref-card text-decoration-none">
            <div class="srv-ref-thumb">
              <img src="<?= e($intImg) ?>" alt="<?= e($intItem['title']) ?>" class="srv-ref-banner-img" loading="lazy">
            </div>
            <div class="srv-ref-body p-3">
              <h2 class="fw-bold text-dark mb-3" style="font-size:.94rem;line-height:1.35;"><?= e($intItem['title']) ?></h2>
              <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center small fw-semibold text-danger">
                <span>Explore Program</span>
                <span aria-hidden="true">&rarr;</span>
              </div>
            </div>
          </a>
        </div>
      <?php endforeach; ?>
      <?php if (empty($internships)): ?>
        <div class="col-12 text-center py-5 text-muted">No active internship programs available right now.</div>
      <?php endif; ?>
    </div>

    <nav class="d-flex justify-content-center align-items-center gap-2 mt-5" id="intPagination" aria-label="Internship pagination"></nav>
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const PER_PAGE = 8;
  const cols = Array.from(document.querySelectorAll('.int-grid-col'));
  const pag = document.getElementById('intPagination');
  let page = 1;
  const totalPages = Math.max(1, Math.ceil(cols.length / PER_PAGE));

  function render() {
    const start = (page - 1) * PER_PAGE;
    cols.forEach((c, i) => c.classList.toggle('d-none', i < start || i >= start + PER_PAGE));
    if (!pag) return;
    pag.innerHTML = '';
    if (totalPages <= 1) return;
    for (let p = 1; p <= totalPages; p++) {
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'srv-page-btn' + (p === page ? ' active' : '');
      btn.textContent = String(p);
      btn.addEventListener('click', () => { page = p; render(); window.scrollTo({ top: 180, behavior: 'smooth' }); });
      pag.appendChild(btn);
    }
    if (page < totalPages) {
      const next = document.createElement('button');
      next.type = 'button';
      next.className = 'srv-page-btn';
      next.textContent = '→';
      next.addEventListener('click', () => { page++; render(); window.scrollTo({ top: 180, behavior: 'smooth' }); });
      pag.appendChild(next);
    }
  }
  render();
});
</script>
