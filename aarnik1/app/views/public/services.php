<?php
$catLabelMap = [
    'web-development' => 'WEB',
    'mobile-development' => 'MOBILE',
    'marketing' => 'MARKETING',
];
?>
<!-- Full-Width Services Banner (matches reference screenshot) -->
<section class="page-hero">
  <div class="container">
    <h1>Services</h1>
    <div class="breadcrumb-pill">
      <a href="<?= e(url('/')) ?>">Home</a>
      <span class="breadcrumb-dot"></span>
      <span>Services</span>
    </div>
  </div>
</section>

<!-- Category Filter Pills + 3x3 Paginated Service Grid -->
<section class="section-pad">
  <div class="container" style="max-width: 1120px;">
    <!-- Centered Pill Filters: ALL | WEB | MOBILE | MARKETING -->
    <div class="srv-filter-bar d-flex justify-content-center flex-wrap gap-2 mb-5">
      <button type="button" class="srv-pill-btn active" data-srv-filter="all">ALL</button>
      <?php foreach ($categories as $cat):
        $shortLabel = $catLabelMap[$cat['slug']] ?? strtoupper($cat['name']);
      ?>
        <button type="button" class="srv-pill-btn" data-srv-filter="<?= e($cat['slug']) ?>"><?= e($shortLabel) ?></button>
      <?php endforeach; ?>
    </div>

    <!-- Service Card Grid (9 per page on desktop 3x3) -->
    <div class="row g-4" id="serviceListGrid">
      <?php foreach ($services as $srv):
        $catShort = $catLabelMap[$srv['category_slug']] ?? strtoupper($srv['category_name']);
      ?>
        <div class="col-md-6 col-lg-4 srv-grid-col"
             data-srv-cat="<?= e($srv['category_slug']) ?>">
          <a href="<?= e(url('services/' . $srv['slug'])) ?>" class="srv-ref-card text-decoration-none">
            <div class="srv-ref-thumb">
              <?php
              $localBannerRel = 'images/services/' . $srv['slug'] . '.jpg';
              $hasLocalBanner = is_file(PUBLIC_PATH . '/assets/' . $localBannerRel);
              ?>
              <?php if (!empty($srv['image'])): ?>
                <img src="<?= e(upload_url($srv['image'])) ?>" alt="<?= e($srv['name']) ?>" class="srv-ref-banner-img" loading="lazy">
              <?php elseif ($hasLocalBanner): ?>
                <img src="<?= e(asset($localBannerRel)) ?>" alt="<?= e($srv['name']) ?>" class="srv-ref-banner-img" loading="lazy">
              <?php else: ?>
                <div class="srv-ref-studio-thumb">
                  <div class="srv-studio-corner srv-studio-tl"></div>
                  <div class="srv-studio-corner srv-studio-br"></div>
                  <div class="srv-studio-left">
                    <span class="srv-studio-pill"><?= e($catShort) ?></span>
                    <span class="srv-studio-pill">Scalable</span>
                    <span class="srv-studio-pill">Secure</span>
                    <span class="srv-studio-pill">Responsive</span>
                  </div>
                  <div class="srv-studio-center">
                    <div class="srv-ref-thumb-icon mb-2">
                      <?= service_icon($srv, 56) ?>
                    </div>
                    <div class="srv-ref-thumb-title"><?= e($srv['name']) ?></div>
                  </div>
                </div>
              <?php endif; ?>
            </div>
            <div class="srv-ref-body">
              <div class="srv-ref-cat"><?= e($catShort) ?></div>
              <h2 class="srv-ref-title"><?= e($srv['name']) ?></h2>
              <div class="srv-ref-readmore">Read more <span aria-hidden="true">&rarr;</span></div>
            </div>
          </a>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="text-center py-5 d-none" id="srvEmptyState">
      <i class="bi bi-grid fs-1 text-muted d-block mb-2"></i>
      <h5>No services found in this category.</h5>
    </div>

    <!-- Pagination Controls (Red active square, white bordered inactive squares) -->
    <nav class="d-flex justify-content-center align-items-center gap-2 mt-5" id="srvPagination" aria-label="Services pagination"></nav>
  </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const PER_PAGE = 9;
  const cols = Array.from(document.querySelectorAll('.srv-grid-col'));
  const filterBtns = Array.from(document.querySelectorAll('[data-srv-filter]'));
  const pagWrap = document.getElementById('srvPagination');
  const emptyEl = document.getElementById('srvEmptyState');

  const params = new URLSearchParams(window.location.search);
  let activeCat = params.get('category') || 'all';
  let currentPage = Math.max(1, parseInt(params.get('page') || '1', 10) || 1);

  if (!filterBtns.some(b => b.getAttribute('data-srv-filter') === activeCat)) {
    activeCat = 'all';
  }

  function getFiltered() {
    return cols.filter(c => activeCat === 'all' || c.getAttribute('data-srv-cat') === activeCat);
  }

  function updateUrl() {
    const u = new URL(window.location.href);
    if (activeCat === 'all') u.searchParams.delete('category'); else u.searchParams.set('category', activeCat);
    if (currentPage <= 1) u.searchParams.delete('page'); else u.searchParams.set('page', String(currentPage));
    window.history.replaceState({}, '', u.toString());
  }

  function render() {
    filterBtns.forEach(b => b.classList.toggle('active', b.getAttribute('data-srv-filter') === activeCat));

    const matched = getFiltered();
    const totalPages = Math.max(1, Math.ceil(matched.length / PER_PAGE));
    if (currentPage > totalPages) currentPage = totalPages;

    const start = (currentPage - 1) * PER_PAGE;
    const pageSet = new Set(matched.slice(start, start + PER_PAGE));

    cols.forEach(c => c.classList.toggle('d-none', !pageSet.has(c)));
    if (emptyEl) emptyEl.classList.toggle('d-none', matched.length > 0);

    if (pagWrap) {
      pagWrap.innerHTML = '';
      if (totalPages > 1) {
        if (currentPage > 1) {
          pagWrap.appendChild(makePageBtn('←', currentPage - 1, false, 'Previous page'));
        }
        for (let p = 1; p <= totalPages; p++) {
          pagWrap.appendChild(makePageBtn(String(p), p, p === currentPage, 'Page ' + p));
        }
        if (currentPage < totalPages) {
          pagWrap.appendChild(makePageBtn('→', currentPage + 1, false, 'Next page'));
        }
      }
    }
    updateUrl();
  }

  function makePageBtn(label, pageNum, isActive, ariaLabel) {
    const btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'srv-page-btn' + (isActive ? ' active' : '');
    btn.textContent = label;
    btn.setAttribute('aria-label', ariaLabel);
    if (isActive) btn.setAttribute('aria-current', 'page');
    btn.addEventListener('click', () => {
      currentPage = pageNum;
      render();
      document.getElementById('serviceListGrid')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
    return btn;
  }

  filterBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      activeCat = btn.getAttribute('data-srv-filter') || 'all';
      currentPage = 1;
      render();
    });
  });

  render();
});
</script>
