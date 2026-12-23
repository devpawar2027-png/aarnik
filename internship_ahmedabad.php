<?php
use App\Core\Csrf;
use App\Core\Database;
use App\Services\PublicRead;
use App\Services\PublicData;

$s = PublicData::settings();
$waDigits = preg_replace('/\D+/', '', $s['contact_whatsapp'] ?? $s['contact_phone']) ?? '';

$galleryItems = [];
if (PublicRead::isAvailable()) {
    try {
        $galleryItems = PublicRead::fetchAll('SELECT title, image FROM company_gallery WHERE status = "active" ORDER BY sort_order, id LIMIT 8');
    } catch (\Throwable) {
        $galleryItems = [];
    }
}

$whyCards = [
    ['01', 'bi-code-square', 'Real-Time Live Projects', 'Hands-on exposure to industry-style web, mobile, and database architectures with clean Git workflows.', 'Live Project Experience', '#E8F0FE', '#2C4E84'],
    ['02', 'bi-people', 'Experienced Mentors', 'Guided mentorship, practical code reviews, and direct debugging support from working developers.', '1-on-1 Guidance & Reviews', '#FFF4E5', '#D97706'],
    ['03', 'bi-cpu', 'Trending Technologies', 'Build practical skills in Python, Django, PHP, Laravel, React, Node.js, MERN, Flutter, AI/ML, and Cybersecurity.', 'Modern Industry Stack', '#E6F9F0', '#059669'],
    ['04', 'bi-calendar-range', 'Flexible Durations & Modes', 'Choose 120 Hours, 3 Months, or 6 Months across Online, Offline, and Hybrid schedules.', '120 Hrs / 3 / 6 Months', '#F3E8FF', '#7C3AED'],
    ['05', 'bi-award', 'Certificate & College Letters', 'Receive internship joining letters, progress support, and completion certificates upon evaluation.', 'Verified Completion Docs', '#FDECEC', '#ED3237'],
    ['06', 'bi-building', 'Corporate IT Environment', 'Learn agile tasks, documentation, communication, and quality assurance in a professional office setting.', 'Real Engineering Culture', '#E0F2FE', '#0284C7'],
];

$programTypes = [
    ['bi-sun', 'Summer Internship 2026', 'Make the most of your summer break with practical labs, guided mini-projects, and certificate evaluation.', 'NOW OPEN', true],
    ['bi-mortarboard', 'Final Year Project Internship', 'Complete your final-year academic project end-to-end with schema design, clean coding, and viva prep.', '', false],
    ['bi-briefcase', 'Career Based Internship', 'Structured skill-based track covering full-stack development, Git, testing, and interview readiness.', '', false],
    ['bi-snow', 'Winter Internship', 'Short-term intensive winter training program focused on hands-on coding fundamentals.', '', false],
    ['bi-laptop', 'Industrial Training (6 Months)', 'Comprehensive 6-month training tailored for final-semester Diploma, BE, BTech, BCA, MCA, and MSc IT students.', '', false],
    ['bi-globe', 'Online Internship Gujarat', 'Join live mentored sessions remotely with the same project reviews, assignments, and certification.', '', false],
];

$techGrid16 = [
    ['python.svg', 'Python Internship'],
    ['custom-dev.svg', 'Full Stack Internship'],
    ['mern.svg', 'MERN Stack Internship'],
    ['flutter.svg', 'Flutter Internship'],
    ['ai-ml.svg', 'AI & ML Internship'],
    ['data-science.svg', 'Data Analytics'],
    ['data-science.svg', 'Data Science Internship'],
    ['php.svg', 'PHP Internship'],
    ['laravel.svg', 'Laravel Internship'],
    ['nodejs.svg', 'Node JS Internship'],
    ['react.svg', 'React JS Internship'],
    ['android.svg', 'Android App Internship'],
    ['ios.svg', 'iOS App Internship'],
    ['custom-dev.svg', 'Web Development'],
    ['maintenance.svg', 'Web Design Internship'],
    ['digital-marketing.svg', 'Digital Marketing'],
];

$keyPoints = [
    ['bi-code-slash', 'Real-Time Project Experience', 'Build real database-driven modules and responsive interfaces.', '#E8F0FE', '#2C4E84'],
    ['bi-person-check', 'Expert Mentor Guidance', 'Learn directly from engineers with structured code feedback.', '#FFF4E5', '#D97706'],
    ['bi-clock', 'Flexible Internship Duration', '120-hour NEP, 3-month, and 6-month tracks available.', '#F3E8FF', '#7C3AED'],
    ['bi-display', 'Online & Offline Modes', 'Attend in Ahmedabad or join live online batches.', '#E6F9F0', '#059669'],
    ['bi-layers', 'Full-Stack Foundations', 'Master frontend, backend, SQL, APIs, and security basics.', '#E0F2FE', '#0284C7'],
    ['bi-patch-check', 'Certificates & Letters', 'Structured joining letter and completion certificate.', '#FDECEC', '#ED3237'],
    ['bi-building-check', 'Professional Environment', 'Practice version control, task planning, and QA.', '#EEF2FF', '#4F46E5'],
    ['bi-graph-up', 'Career-Oriented Growth', 'Strengthen your technical portfolio and problem-solving skills.', '#ECFDF5', '#0D9488'],
];

$faqLeft = [
    ['Who can apply for an IT internship at Aarnik Technology?', 'Students pursuing Diploma, BE, BTech, BCA, BSc IT, BBA, MBA, MCA, or MSc IT can apply. Freshers and beginners seeking structured hands-on learning are welcome.'],
    ['Is the internship certificate valid for university submissions?', 'Yes. We provide joining letters and completion certificates documenting your training domain, duration, and project work.'],
    ['What durations are available for internship programs?', 'We offer NEP 120-hour internships, 3-month tracks, and 6-month final-semester industrial training programs.'],
    ['I have no prior coding experience. Can I still join?', 'Yes. Mentors start from core fundamentals before guiding you into structured practical projects.'],
];
$faqRight = [
    ['Is training available in both online and offline modes?', 'Yes. Students can attend offline sessions at our Navrangpura, Ahmedabad center or join live online batches.'],
    ['Do you support final-year academic project documentation?', 'Yes. We help you structure your database schema, modules, testing notes, and viva presentation.'],
    ['What technology domains can I choose from?', 'Python, Django, PHP, Laravel, React JS, Node JS, MERN Stack, Flutter, AI & ML, Data Science, Data Analytics, and Cybersecurity.'],
    ['How do I register for the upcoming batch?', 'Click Apply For Internship or submit the advisor enquiry form at the bottom of this page.'],
];

$intBanners = ['ai-ml-development.jpg', 'python-development.jpg', 'mern-stack-development.jpg', 'react-js-development.jpg', 'laravel-development.jpg', 'node-js-development.jpg', 'android-app-development.jpg', 'cross-platform-app-development.jpg'];
$trendingList = array_slice($internships, 0, 8);
?>

<!-- 1. Full-Width Banner -->
<section class="page-hero">
  <div class="container">
    <h1>Internship In Ahmedabad</h1>
    <div class="breadcrumb-pill">
      <a href="<?= e(url('/')) ?>">Home</a>
      <span class="breadcrumb-dot"></span>
      <span>Internship In Ahmedabad</span>
    </div>
  </div>
</section>

<!-- 2. Intro Heading -->
<section class="section-pad pb-3">
  <div class="container text-center" style="max-width: 820px;">
    <h2 class="h4 fw-bold mb-2"><span class="text-danger">&#x1F680;</span> Internship-Based Learning Opportunity at <?= e($s['site_name']) ?></h2>
    <p class="small text-muted mb-0">Practical training across Node.js, React.js, Angular, Flutter, Android, iOS, Python, Django, PHP, Laravel, MERN Stack, AI/ML, Data Science, and Cybersecurity — focused on hands-on engineering skills and live project mentorship.</p>
  </div>
</section>

<!-- 3. Why Choose Us (3x2 Grid) -->
<section class="section-pad pt-3 pb-4">
  <div class="container">
    <div class="text-center mb-4">
      <span class="section-eyebrow">WHY CHOOSE US</span>
      <h2 class="section-title mb-1">Why Join <?= e($s['site_name']) ?>?</h2>
      <p class="small text-muted mb-0">Gain practical engineering exposure with structured mentorship and modern workflows.</p>
    </div>
    <div class="row g-4">
      <?php foreach ($whyCards as $wc): ?>
        <div class="col-md-6 col-lg-4">
          <div class="corp-card p-4 position-relative">
            <span class="position-absolute top-0 end-0 m-3 fw-bold text-muted opacity-25 fs-5"><?= e($wc[0]) ?></span>
            <div class="d-inline-flex align-items-center justify-content-center rounded-3 mb-3" style="width:44px;height:44px;background:<?= e($wc[5]) ?>;color:<?= e($wc[6]) ?>;font-size:1.25rem;">
              <i class="bi <?= e($wc[1]) ?>"></i>
            </div>
            <h3 class="h6 fw-bold mb-2"><?= e($wc[2]) ?></h3>
            <p class="small text-muted flex-grow-1 mb-3"><?= e($wc[3]) ?></p>
            <div class="small fw-semibold" style="font-size:.74rem;color:var(--brand-blue);"><span class="cap-dot d-inline-block me-1"></span><?= e($wc[4]) ?></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-4">
      <a href="<?= e(url('internship-list')) ?>" class="btn btn-brand-red px-4">View All Internships &rarr;</a>
    </div>
  </div>
</section>

<!-- 4. Live Program Stats Strip -->
<section class="py-3">
  <div class="container" style="max-width: 900px;">
    <div class="bg-white border rounded-3 shadow-sm p-3">
      <div class="row g-3 text-center">
        <div class="col-6 col-md-3 border-end"><div class="fw-extrabold fs-4" style="color:var(--brand-red);"><?= count($internships) ?></div><div class="small fw-bold text-muted" style="font-size:.68rem;">INTERNSHIP PROGRAMS</div></div>
        <div class="col-6 col-md-3 border-end"><div class="fw-extrabold fs-4" style="color:var(--brand-red);">16</div><div class="small fw-bold text-muted" style="font-size:.68rem;">TECH TRACKS</div></div>
        <div class="col-6 col-md-3 border-end"><div class="fw-extrabold fs-4" style="color:var(--brand-red);">3</div><div class="small fw-bold text-muted" style="font-size:.68rem;">DURATION OPTIONS</div></div>
        <div class="col-6 col-md-3"><div class="fw-extrabold fs-4" style="color:var(--brand-red);">2</div><div class="small fw-bold text-muted" style="font-size:.68rem;">MODES (ONLINE/OFFLINE)</div></div>
      </div>
    </div>
  </div>
</section>

<!-- 5. Internship Types Available (3x2 Grid) -->
<section class="section-pad">
  <div class="container" style="max-width: 1060px;">
    <div class="text-center mb-4">
      <span class="section-eyebrow">CHOOSE YOUR PROGRAM</span>
      <h2 class="section-title mb-1">Internship Types Available in 2026</h2>
      <p class="small text-muted mb-0">Select the program format that matches your academic timeline and goals.</p>
    </div>
    <div class="row g-4">
      <?php foreach ($programTypes as $pt): ?>
        <div class="col-md-6 col-lg-4">
          <div class="corp-card p-4" <?= $pt[4] ? 'style="border-color: var(--brand-red);"' : '' ?>>
            <div class="d-flex justify-content-between align-items-start mb-3">
              <div class="icon-box mb-0" style="width:42px;height:42px;font-size:1.2rem;<?= $pt[4] ? 'background:var(--brand-red-light);color:var(--brand-red);' : '' ?>">
                <i class="bi <?= e($pt[0]) ?>"></i>
              </div>
              <?php if ($pt[3] !== ''): ?><span class="badge bg-danger rounded-pill"><?= e($pt[3]) ?></span><?php endif; ?>
            </div>
            <h3 class="h6 fw-bold mb-2 <?= $pt[4] ? 'text-danger' : '' ?>"><?= e($pt[1]) ?></h3>
            <p class="small text-muted flex-grow-1 mb-3"><?= e($pt[2]) ?></p>
            <a href="<?= e(url('apply-for-internship?program=' . urlencode($pt[1]))) ?>" class="small fw-bold text-danger">Apply Now &rarr;</a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 6. 16 Technologies Grid (4x4 Compact Pills with Official SVG Icons) -->
<section class="section-pad section-light">
  <div class="container" style="max-width: 1060px;">
    <div class="text-center mb-4">
      <span class="section-eyebrow">ALL PROGRAMS</span>
      <h2 class="section-title mb-1">16 Technologies — Choose What You Want to Learn</h2>
      <p class="small text-muted mb-0">Practical mentored tracks with flexible timing and project evaluations.</p>
    </div>
    <div class="row g-3">
      <?php foreach ($techGrid16 as $tg): ?>
        <div class="col-6 col-md-4 col-lg-3">
          <a href="<?= e(url('apply-for-internship?program=' . urlencode($tg[1]))) ?>" class="bg-white border rounded-3 p-3 d-flex align-items-center gap-2 text-decoration-none text-dark shadow-sm h-100">
            <?= tech_icon($tg[0], $tg[1], 28) ?>
            <span class="small fw-semibold"><?= e($tg[1]) ?></span>
          </a>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-4">
      <a href="<?= e(url('apply-for-internship')) ?>" class="btn btn-brand-red px-4">Apply For Internship &rarr;</a>
    </div>
  </div>
</section>

<!-- 7. Internships Key Points (4x2 Grid) -->
<section class="section-pad">
  <div class="container" style="max-width: 1060px;">
    <div class="text-center mb-4">
      <span class="section-eyebrow">AARNIK TECHNOLOGY</span>
      <h2 class="section-title mb-1">Internships Key Points</h2>
      <p class="small text-muted mb-0">Highlights that make our industrial training practical and career-focused.</p>
    </div>
    <div class="row g-3">
      <?php foreach ($keyPoints as $kp): ?>
        <div class="col-6 col-md-4 col-lg-3">
          <div class="corp-card text-center p-4">
            <div class="d-inline-flex align-items-center justify-content-center rounded-3 mx-auto mb-3" style="width:48px;height:48px;background:<?= e($kp[3]) ?>;color:<?= e($kp[4]) ?>;font-size:1.3rem;">
              <i class="bi <?= e($kp[0]) ?>"></i>
            </div>
            <h3 class="h6 fw-bold mb-1" style="font-size:.88rem;"><?= e($kp[1]) ?></h3>
            <p class="small text-muted mb-0" style="font-size:.76rem;"><?= e($kp[2]) ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 8. Trending Internships (4x2 Grid with Studio Banners) -->
<?php if (!empty($trendingList)): ?>
<section class="section-pad section-light">
  <div class="container" style="max-width: 1120px;">
    <div class="text-center mb-4">
      <span class="section-eyebrow">AARNIK TECHNOLOGY</span>
      <h2 class="section-title mb-1">Trending Internship</h2>
      <p class="small text-muted mb-0">Explore our active internship programs available directly from MySQL.</p>
    </div>
    <div class="row g-4">
      <?php foreach ($trendingList as $ti => $item):
        $imgUrl = !empty($item['image']) ? upload_url($item['image']) : asset('images/services/' . $intBanners[$ti % count($intBanners)]);
      ?>
        <div class="col-sm-6 col-lg-3">
          <a href="<?= e(url('internship/' . $item['slug'])) ?>" class="srv-ref-card text-decoration-none">
            <div class="srv-ref-thumb position-relative">
              <img src="<?= e($imgUrl) ?>" alt="<?= e($item['title']) ?>" class="srv-ref-banner-img" loading="lazy">
            </div>
            <div class="srv-ref-body p-3">
              <h3 class="fw-bold text-dark mb-2" style="font-size:.9rem;"><?= e($item['title']) ?></h3>
              <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center small fw-semibold text-danger">
                <span>Explore Program</span><span>&rarr;</span>
              </div>
            </div>
          </a>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-4">
      <a href="<?= e(url('internship-list')) ?>" class="btn btn-brand-red px-4">View All Internships &rarr;</a>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- 9. Life & Culture Gallery Strip -->
<section class="section-pad">
  <div class="container">
    <div class="text-center mb-4">
      <span class="section-eyebrow">OUR CULTURE</span>
      <h2 class="section-title mb-1">Our Life &amp; Culture @ <?= e($s['site_name']) ?></h2>
      <p class="small text-muted mb-0">Workshops, training sessions, and collaborative moments.</p>
    </div>
    <div class="row g-3 justify-content-center">
      <?php
      $stripImgs = !empty($galleryItems)
          ? array_map(fn($g) => !empty($g['image']) ? upload_url($g['image']) : null, $galleryItems)
          : [];
      for ($k = 0; $k < 6; $k++):
          $src = $stripImgs[$k] ?? asset('images/services/' . $intBanners[$k % count($intBanners)]);
      ?>
        <div class="col-6 col-md-4 col-lg-2">
          <div class="rounded-3 overflow-hidden border shadow-sm" style="aspect-ratio:16/10;">
            <img src="<?= e($src) ?>" alt="Aarnik Culture" class="w-100 h-100" style="object-fit:cover;display:block;" loading="lazy">
          </div>
        </div>
      <?php endfor; ?>
    </div>
    <div class="text-center mt-4">
      <a href="<?= e(url('life-at-aarnik-technology')) ?>" class="btn btn-brand-red px-4">Explore Life @ Aarnik &rarr;</a>
    </div>
  </div>
</section>

<!-- 10. 2-Column Frequently Asked Questions -->
<section class="section-pad section-light">
  <div class="container" style="max-width: 1020px;">
    <div class="text-center mb-4">
      <span class="section-eyebrow">GOT QUESTIONS?</span>
      <h2 class="section-title mb-1">Frequently Asked Questions</h2>
    </div>
    <div class="row g-3">
      <div class="col-md-6">
        <div class="accordion" id="intFaqLeft">
          <?php foreach ($faqLeft as $idx => $f): ?>
            <div class="accordion-item mb-2 border rounded overflow-hidden">
              <h3 class="accordion-header"><button class="accordion-button small fw-semibold <?= $idx > 0 ? 'collapsed' : '' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#fl<?= $idx ?>"><?= e($f[0]) ?></button></h3>
              <div id="fl<?= $idx ?>" class="accordion-collapse collapse <?= $idx === 0 ? 'show' : '' ?>" data-bs-parent="#intFaqLeft"><div class="accordion-body small text-muted"><?= e($f[1]) ?></div></div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="col-md-6">
        <div class="accordion" id="intFaqRight">
          <?php foreach ($faqRight as $idx => $f): ?>
            <div class="accordion-item mb-2 border rounded overflow-hidden">
              <h3 class="accordion-header"><button class="accordion-button small fw-semibold collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#fr<?= $idx ?>"><?= e($f[0]) ?></button></h3>
              <div id="fr<?= $idx ?>" class="accordion-collapse collapse" data-bs-parent="#intFaqRight"><div class="accordion-body small text-muted"><?= e($f[1]) ?></div></div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <div class="bg-white border rounded-3 shadow-sm p-3 mt-4 d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
      <div class="d-flex align-items-center gap-3">
        <div class="icon-box mb-0 rounded-circle" style="width:42px;height:42px;font-size:1.1rem;background:var(--brand-red-light);color:var(--brand-red);"><i class="bi bi-headset"></i></div>
        <div><div class="fw-bold small">Have more questions about our internship batches?</div><small class="text-muted">Speak with our advisors for syllabus, batch timing, and project details.</small></div>
      </div>
      <div class="d-flex gap-2">
        <a href="tel:<?= e(preg_replace('/\s+/', '', $s['contact_phone'])) ?>" class="btn btn-sm btn-outline-dark rounded-pill px-3"><i class="bi bi-telephone me-1"></i><?= e($s['contact_phone']) ?></a>
        <?php if (strlen($waDigits) >= 8): ?>
          <a href="https://wa.me/<?= e($waDigits) ?>?text=<?= rawurlencode('Hello Aarnik Technology, I want to enquire about your Internship in Ahmedabad.') ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-success rounded-pill px-3"><i class="bi bi-whatsapp me-1"></i>WhatsApp Us</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<!-- 11. Speak With Our Career Advisors (Split Dark Info Card + Form) -->
<section class="section-pad">
  <div class="container" style="max-width: 1020px;">
    <div class="row g-4 align-items-stretch">
      <div class="col-lg-5">
        <div class="home-contact-dark h-100 d-flex flex-column">
          <span class="home-dark-eyebrow align-self-start mb-3">GET IN TOUCH</span>
          <h2 class="h3 text-white fw-bold mb-2">Speak With Our Career Advisors</h2>
          <p class="small text-white-50 mb-4">Have questions regarding course modules, internship batches, or project support? Reach out directly.</p>
          <div class="home-contact-item mb-3"><small class="d-block text-white-50">CALL DIRECTLY</small><a href="tel:<?= e(preg_replace('/\s+/', '', $s['contact_phone'])) ?>" class="text-white fw-bold"><?= e($s['contact_phone']) ?></a></div>
          <div class="home-contact-item mb-3"><small class="d-block text-white-50">EMAIL US</small><a href="mailto:<?= e($s['contact_email']) ?>" class="text-white fw-bold"><?= e($s['contact_email']) ?></a></div>
          <div class="home-contact-item mb-4"><small class="d-block text-white-50">OUR ADDRESS</small><div class="text-white small fw-semibold"><?= e($s['contact_address']) ?></div></div>
        </div>
      </div>
      <div class="col-lg-7">
        <div class="form-card h-100">
          <h3 class="h5 fw-bold mb-1"><i class="bi bi-send text-danger me-2"></i>Send Us An Inquiry</h3>
          <p class="small text-muted mb-3">Fill out the form below and our counselor will contact you with batch details.</p>
          <form method="POST" action="<?= e(url('forms/contact')) ?>" data-ajax-form>
            <?= Csrf::field() ?>
            <input type="text" name="website_url_hp" class="d-none" tabindex="-1" autocomplete="off">
            <input type="hidden" name="enquiry_type" value="contact">
            <div class="form-feedback"></div>
            <div class="row g-3">
              <div class="col-md-6"><label class="form-label small fw-semibold">Your Name *</label><input type="text" name="full_name" class="form-control" required></div>
              <div class="col-md-6"><label class="form-label small fw-semibold">Email Address *</label><input type="email" name="email" class="form-control" required></div>
              <div class="col-md-6"><label class="form-label small fw-semibold">Mobile Number *</label><input type="text" name="phone" class="form-control" required></div>
              <div class="col-md-6"><label class="form-label small fw-semibold">Subject / Technology</label><input type="text" name="subject" class="form-control" placeholder="e.g. Python / Full Stack Internship"></div>
              <div class="col-12"><label class="form-label small fw-semibold">Your Message *</label><textarea name="message" class="form-control" rows="4" placeholder="Tell us your question, batch preference, college/degree..." required></textarea></div>
              <div class="col-12"><button type="submit" class="btn btn-brand-red w-100 py-2">Send Message <span class="ms-1">&rarr;</span></button></div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>
