<?php
use App\Services\PublicData;
$s = PublicData::settings();
$fbPool = ['custom-development.jpg', 'react-js-development.jpg', 'ai-ml-development.jpg', 'laravel-development.jpg', 'android-app-development.jpg', 'social-media-marketing.jpg', 'node-js-development.jpg', 'python-development.jpg', 'mern-stack-development.jpg'];
?>
<section class="page-hero">
  <div class="container">
    <h1><?= e($heroTitle) ?></h1>
    <div class="breadcrumb-pill">
      <a href="<?= e(url('/')) ?>">Home</a>
      <span class="breadcrumb-dot"></span>
      <span><?= e($heroTitle) ?></span>
    </div>
  </div>
</section>

<?php if ($mode === 'apps'):
  // Exact 12-app showcase layout matching uploaded screenshot (6 columns desktop)
  $refApps = [
      ['name' => 'Fast Hanuman Chalisa Player', 'bg' => 'linear-gradient(135deg,#FF7A00,#FF4500)', 'fg' => '#1A1A1A', 'icon' => 'bi-music-note-beamed', 'play' => true, 'ios' => true],
      ['name' => 'Whats Us', 'bg' => 'linear-gradient(135deg,#00BFA5,#00897B)', 'fg' => '#FFFFFF', 'label' => 'W', 'play' => true, 'ios' => true],
      ['name' => 'Camilleri Berries', 'bg' => '#FFFFFF', 'fg' => '#D32F2F', 'label' => 'CB', 'border' => true, 'play' => true, 'ios' => true],
      ['name' => 'Ambe Aarti & Stuti', 'bg' => 'linear-gradient(135deg,#FF5252,#D50000)', 'fg' => '#FFE082', 'icon' => 'bi-brightness-high-fill', 'play' => true, 'ios' => true],
      ['name' => 'Quotes & Status App', 'bg' => 'linear-gradient(135deg,#7C4DFF,#6200EA)', 'fg' => '#FFFFFF', 'label' => 'QS', 'play' => true, 'ios' => true],
      ['name' => 'Fast Hanuman Chalisa Player', 'bg' => 'linear-gradient(135deg,#0E6278,#8D3B5E)', 'fg' => '#FFFFFF', 'icon' => 'bi-disc-fill', 'play' => true, 'ios' => true],
      ['name' => 'Expense Record', 'bg' => 'linear-gradient(135deg,#2196F3,#1565C0)', 'fg' => '#FFFFFF', 'icon' => 'bi-wallet2', 'play' => true, 'ios' => true],
      ['name' => 'Status Saver', 'bg' => 'linear-gradient(135deg,#25D366,#00C853)', 'fg' => '#FFFFFF', 'icon' => 'bi-arrow-down-circle-fill', 'play' => true, 'ios' => false],
      ['name' => 'We Design', 'bg' => '#FFFFFF', 'fg' => '#111827', 'label' => 'WE', 'border' => true, 'play' => true, 'ios' => false],
      ['name' => 'Sip Calculator', 'bg' => 'linear-gradient(135deg,#0D7C5F,#064E3B)', 'fg' => '#FFFFFF', 'label' => 'SIP', 'play' => false, 'ios' => true],
      ['name' => 'Fun With Game', 'bg' => '#FDF2F8', 'fg' => '#BE185D', 'label' => 'FW', 'border' => true, 'play' => false, 'ios' => true],
      ['name' => 'Birthday Manager', 'bg' => 'linear-gradient(135deg,#AD1457,#6A1B9A)', 'fg' => '#FFFFFF', 'icon' => 'bi-gift-fill', 'play' => false, 'ios' => true],
  ];
?>
<section class="section-pad">
  <div class="container">
    <div class="row g-3 row-cols-2 row-cols-sm-3 row-cols-lg-6">
      <?php foreach ($refApps as $app): ?>
        <div class="col">
          <div class="app-showcase-card">
            <div class="app-icon-tile<?= !empty($app['border']) ? ' border' : '' ?>" style="background:<?= e($app['bg']) ?>;color:<?= e($app['fg']) ?>;">
              <?php if (!empty($app['icon'])): ?>
                <i class="bi <?= e($app['icon']) ?>" style="font-size:1.85rem;"></i>
              <?php else: ?>
                <span><?= e($app['label']) ?></span>
              <?php endif; ?>
            </div>
            <h2 class="fw-bold text-primary mb-3" style="font-size:.76rem;line-height:1.3;min-height:2.1rem;display:flex;align-items:center;justify-content:center;">
              <?= e($app['name']) ?>
            </h2>
            <div class="d-flex flex-column gap-2 mt-auto">
              <?php if ($app['play']): ?>
                <a href="<?= e(url('contact?type=quote&subject=' . urlencode('App Enquiry: ' . $app['name']))) ?>" class="app-store-badge">
                  <i class="bi bi-google-play fs-6"></i>
                  <span><small>GET IT ON</small><span class="b-title">Google Play</span></span>
                </a>
              <?php endif; ?>
              <?php if ($app['ios']): ?>
                <a href="<?= e(url('contact?type=quote&subject=' . urlencode('App Enquiry: ' . $app['name']))) ?>" class="app-store-badge">
                  <i class="bi bi-apple fs-6"></i>
                  <span><small>Download on the</small><span class="b-title">App Store</span></span>
                </a>
              <?php endif; ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php elseif ($mode === 'testimonials'):
  // Exact 3-column speech-bubble layout matching uploaded screenshot
  $refTestimonials = [
      ['author' => 'Jigar Shah', 'company' => 'Best Voyage Pvt. Ltd.', 'logo' => 'BEST', 'color' => '#0D6EFD', 'quote' => 'I have been working with the team for past 10 years. They have been looking after our company website. I am very satisfied with their services, timely delivery, and design execution.'],
      ['author' => 'Chintal Patel', 'company' => 'Saras Detergent', 'logo' => 'SARAS', 'color' => '#ED3237', 'quote' => 'I have a very good experience with the team. I am very satisfied with their work. They developed an awesome application for my business work that helps manage work orders efficiently.'],
      ['author' => 'Bharat Prajapati', 'company' => 'Oshin Fresh', 'logo' => 'OSHIN', 'color' => '#16A34A', 'quote' => 'In the era of e-commerce, it was tough to sustain with technology. They understood my business and delivered a reliable e-commerce solution application for our growth.'],
  ];
?>
<section class="section-pad">
  <div class="container">
    <div class="row g-4">
      <?php foreach ($refTestimonials as $t): ?>
        <div class="col-md-6 col-lg-4">
          <div class="testi-bubble-wrap">
            <div class="testi-bubble">
              <span class="testi-quote-mark">&ldquo;</span>
              <p class="small text-dark mb-0" style="line-height:1.75;"><?= e($t['quote']) ?></p>
            </div>
            <div class="d-flex align-items-center gap-3 ps-1">
              <div class="testi-author-logo" style="border-color:<?= e($t['color']) ?>;color:<?= e($t['color']) ?>;">
                <?= e($t['logo']) ?>
              </div>
              <div>
                <div class="fw-bold text-dark" style="font-size:.95rem;"><?= e($t['author']) ?></div>
                <div class="small text-muted"><?= e($t['company']) ?></div>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php elseif ($mode === 'clients'):
  // Exact 6-column logo grid + dark navy Collaborate banner matching uploaded screenshot
  $refClients = [
      'Best Voyage', 'Saras Detergent', 'Oshin Fresh', 'Sofor', 'M.S. Co.', 'Krupa Art',
      'RPizza', 'Gautam Lab', 'M.Z. Jewels', 'Krishna Care', 'Future Tech', 'The Blue Shop',
      'Birla', 'Camilleri Berries', 'Krupa Yogi', 'Kaveri', 'Blue H2O', 'Karachinath',
      'Ankur', 'Madhukar',
  ];
?>
<section class="section-pad">
  <div class="container">
    <div class="d-flex justify-content-center flex-wrap gap-2 mb-4">
      <span class="client-stat-pill"><i class="bi bi-people-fill text-danger me-1"></i>Valued Clients</span>
      <span class="client-stat-pill"><i class="bi bi-briefcase-fill text-primary me-1"></i>Projects Delivered</span>
      <span class="client-stat-pill"><i class="bi bi-globe2 text-info me-1"></i>Global Business Reach</span>
      <span class="client-stat-pill"><i class="bi bi-star-fill text-warning me-1"></i>Long-Term Retention</span>
    </div>

    <div class="row g-3 row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-6 justify-content-center mb-5">
      <?php foreach ($refClients as $cName): ?>
        <div class="col">
          <div class="client-logo-box">
            <span class="fw-bold text-secondary small text-center" style="letter-spacing:.02em;"><?= e($cName) ?></span>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="detail-cta-strip d-flex flex-column flex-md-row align-items-center justify-content-between gap-3">
      <div>
        <span class="detail-eyebrow-pill mb-2" style="background:rgba(237,50,55,.22);color:#FFB4B6;border-color:rgba(237,50,55,.4);">COLLABORATE WITH US</span>
        <h2 class="h4 fw-bold text-white mb-1">Ready to Become Our Next Success Story?</h2>
        <p class="small text-white-50 mb-0">Let&rsquo;s build something remarkable together. Speak with our experts today to bring your digital vision to life.</p>
      </div>
      <a href="<?= e(url('contact?type=quote')) ?>" class="btn btn-brand-red px-4 flex-shrink-0">Get In Touch</a>
    </div>
  </div>
</section>

<?php elseif ($mode === 'infrastructure'):
  // Exact 3x2 feature chip strip + Our Culture 3-column photo grid matching uploaded screenshot
  $infraChips = [
      ['bi-code-square', 'Customized Software'],
      ['bi-camera-video', '24/7 CCTV Camera'],
      ['bi-wifi', 'Multiple Internet'],
      ['bi-chat-left-text', 'Client Communication Tool'],
      ['bi-arrow-repeat', 'In 24h New Updates'],
      ['bi-cloud-check', 'Daily Backup of Source Code'],
  ];
  $infraPhotos = !empty($items) ? $items : [];
?>
<section class="section-pad">
  <div class="container">
    <div class="row g-3 mb-5">
      <?php foreach ($infraChips as $ic): ?>
        <div class="col-sm-6 col-lg-4">
          <div class="infra-feature-chip">
            <div class="infra-feature-ico"><i class="bi <?= e($ic[0]) ?>"></i></div>
            <div class="fw-bold text-dark small"><?= e($ic[1]) ?></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="text-center mb-4">
      <h2 class="h3 fw-bold text-dark position-relative d-inline-block pb-2 mb-0">Our Culture</h2>
    </div>

    <div class="row g-3">
      <?php for ($k = 0; $k < 12; $k++):
        $imgUrl = !empty($infraPhotos[$k]['image'])
            ? upload_url($infraPhotos[$k]['image'])
            : asset('images/services/' . $fbPool[$k % count($fbPool)]);
        $title = $infraPhotos[$k]['title'] ?? ('Workspace Gallery #' . ($k + 1));
      ?>
        <div class="col-6 col-md-4">
          <div class="photo-tile-card" data-lightbox-src="<?= e($imgUrl) ?>" data-lightbox-title="<?= e($title) ?>">
            <img src="<?= e($imgUrl) ?>" alt="<?= e($title) ?>" loading="lazy">
            <div class="photo-tile-overlay">
              <span class="photo-tile-zoom"><i class="bi bi-zoom-in"></i></span>
            </div>
          </div>
        </div>
      <?php endfor; ?>
    </div>
  </div>
</section>

<?php elseif ($mode === 'team'):
  // Exact 3-column office team photo gallery matching uploaded screenshot
?>
<section class="section-pad">
  <div class="container">
    <div class="row g-4">
      <?php
      $teamCount = max(4, count($items));
      for ($k = 0; $k < $teamCount; $k++):
        $row = $items[$k] ?? [];
        $imgUrl = !empty($row['photo'])
            ? upload_url($row['photo'])
            : asset('images/services/' . $fbPool[$k % count($fbPool)]);
        $title = $row['name'] ?? ('Team Photo #' . str_pad((string) ($k + 1), 2, '0', STR_PAD_LEFT));
      ?>
        <div class="col-sm-6 col-lg-4">
          <div class="photo-tile-card" data-lightbox-src="<?= e($imgUrl) ?>" data-lightbox-title="<?= e($title) ?>">
            <img src="<?= e($imgUrl) ?>" alt="<?= e($title) ?>" loading="lazy">
            <div class="photo-tile-overlay">
              <span class="photo-tile-zoom"><i class="bi bi-zoom-in"></i></span>
            </div>
          </div>
        </div>
      <?php endfor; ?>
    </div>
  </div>
</section>

<?php else:
  // Life @ Aarnik / Gallery — Exact 3x3 photo grid using cropped uploaded Life @ photos
  $galItems = !empty($items) ? $items : [];
  $lifeImages = [];
  for ($li = 1; $li <= 9; $li++) {
      $rel = 'images/life/life-' . str_pad((string) $li, 2, '0', STR_PAD_LEFT) . '.jpg';
      if (is_file(PUBLIC_PATH . '/assets/' . $rel)) {
          $lifeImages[] = asset($rel);
      }
  }
  $galCount = max(count($lifeImages), count($galItems), 9);
?>
<section class="section-pad">
  <div class="container">
    <div class="row g-4" id="galGrid">
      <?php for ($k = 0; $k < $galCount; $k++):
        $row = $galItems[$k] ?? [];
        if (!empty($row['image'])) {
            $imgUrl = upload_url($row['image']);
        } elseif (!empty($lifeImages)) {
            $imgUrl = $lifeImages[$k % count($lifeImages)];
        } else {
            $imgUrl = asset('images/services/' . $fbPool[$k % count($fbPool)]);
        }
        $title = $row['title'] ?? ('Life @ ' . $s['site_name'] . ' #' . ($k + 1));
      ?>
        <div class="col-sm-6 col-lg-4">
          <div class="photo-tile-card" data-lightbox-src="<?= e($imgUrl) ?>" data-lightbox-title="<?= e($title) ?>">
            <img src="<?= e($imgUrl) ?>" alt="<?= e($title) ?>" loading="lazy">
            <div class="photo-tile-overlay">
              <span class="photo-tile-zoom"><i class="bi bi-zoom-in"></i></span>
            </div>
          </div>
        </div>
      <?php endfor; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- Reusable Lightbox Modal for Infrastructure, Team & Life @ Aarnik Galleries -->
<?php if (in_array($mode, ['infrastructure', 'team', 'gallery'], true)): ?>
<div class="modal fade" id="galleryLightbox" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content bg-dark border-0">
      <div class="modal-header border-0 py-2">
        <h6 class="modal-title text-white mb-0" id="lightboxTitle"></h6>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center p-2">
        <img src="" alt="" id="lightboxImg" class="img-fluid rounded" style="max-height:78vh;object-fit:contain;">
      </div>
    </div>
  </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', () => {
  const modalEl = document.getElementById('galleryLightbox');
  if (!modalEl || !window.bootstrap) return;
  const modal = new bootstrap.Modal(modalEl);
  const img = document.getElementById('lightboxImg');
  const title = document.getElementById('lightboxTitle');
  document.querySelectorAll('[data-lightbox-src]').forEach(el => {
    el.addEventListener('click', () => {
      img.src = el.getAttribute('data-lightbox-src') || '';
      img.alt = el.getAttribute('data-lightbox-title') || '';
      title.textContent = el.getAttribute('data-lightbox-title') || '';
      modal.show();
    });
  });
});
</script>
<?php endif; ?>
