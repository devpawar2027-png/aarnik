<?php
use App\Core\Csrf;
use App\Services\PublicData;

$s = PublicData::settings();
$title = (string) ($internship['title'] ?? 'Internship Program');
$slug = (string) ($internship['slug'] ?? '');
$domain = trim((string) ($internship['technology_domain'] ?? ''));
$duration = trim((string) ($internship['duration'] ?? ''));
$mode = trim((string) ($internship['training_mode'] ?? 'Offline / Online'));
$eligibility = trim((string) ($internship['eligibility'] ?? ''));
$phoneHref = 'tel:' . preg_replace('/\s+/', '', $s['contact_phone'] ?? '');
$waDigits = preg_replace('/\D+/', '', $s['contact_whatsapp'] ?? ($s['contact_phone'] ?? '')) ?? '';
$applyUrl = url('apply-for-internship?program=' . urlencode($title));

// Verified social links (only configured URLs, GitHub excluded)
$socialItems = [];
$socialMap = [
    ['linkedin_url', 'bi-linkedin', 'LinkedIn'],
    ['twitter_url', 'bi-twitter-x', 'Twitter / X'],
    ['facebook_url', 'bi-facebook', 'Facebook'],
    ['instagram_url', 'bi-instagram', 'Instagram'],
    ['youtube_url', 'bi-youtube', 'YouTube'],
];
foreach ($socialMap as $sm) {
    $u = trim((string) ($s[$sm[0]] ?? ''));
    if ($u !== '' && filter_var($u, FILTER_VALIDATE_URL)) {
        $socialItems[] = ['url' => $u, 'icon' => $sm[1], 'label' => $sm[2]];
    }
}

// Optional studio banner
$bannerUrl = '';
if (!empty($internship['image'])) {
    $bannerUrl = upload_url($internship['image']);
}

// Learning outcomes (from DB column, or domain-aware fallback)
$outcomes = lines_to_array($internship['learning_outcomes'] ?? '');
$featuresList = lines_to_array($internship['training_features'] ?? '');
$keyLower = strtolower($title . ' ' . $domain . ' ' . $slug);

if (empty($outcomes)) {
    if (str_contains($keyLower, 'ai') || str_contains($keyLower, 'ml') || str_contains($keyLower, 'machine')) {
        $outcomes = [
            'Python programming fundamentals for AI and machine learning',
            'Data collection, preprocessing, and exploratory data analysis',
            'NumPy, Pandas, and data visualization using Python',
            'Core statistics and mathematics for machine learning',
            'Supervised and unsupervised machine learning workflows',
            'Model training, evaluation, and practical prediction tasks',
            'Guided mini-projects and real-world problem solving',
        ];
    } elseif (str_contains($keyLower, 'python') || str_contains($keyLower, 'django')) {
        $outcomes = [
            'Core Python syntax, functions, OOP, and file handling',
            'Database connectivity and SQL schema fundamentals',
            'Web backend development and REST API workflows',
            'Authentication, form validation, and security basics',
            'Git version control and collaborative project structure',
            'Guided practical projects and code reviews',
        ];
    } elseif (str_contains($keyLower, 'react') || str_contains($keyLower, 'mern') || str_contains($keyLower, 'node')) {
        $outcomes = [
            'Modern JavaScript (ES6+), async patterns, and tooling',
            'Component architecture, state management, and routing',
            'REST API development and database integration',
            'Responsive UI design and validation workflows',
            'Debugging, Git workflows, and deployment basics',
            'Hands-on full-stack mini-project experience',
        ];
    } elseif (str_contains($keyLower, 'flutter') || str_contains($keyLower, 'android') || str_contains($keyLower, 'ios') || str_contains($keyLower, 'mobile')) {
        $outcomes = [
            'Mobile UI layouts, navigation, and responsive screens',
            'State management and local storage fundamentals',
            'REST API integration and JSON data parsing',
            'Form validation, error states, and debugging',
            'Testing across screen sizes and build workflows',
            'Guided end-to-end mobile app project',
        ];
    } else {
        $outcomes = [
            'Strong core programming and web/software engineering fundamentals',
            'Database design, queries, and structured backend logic',
            'Frontend responsiveness, UI polish, and form validation',
            'REST APIs, integration basics, and security hygiene',
            'Git version control, testing, and debugging workflows',
            'Guided practical project aligned to ' . $title,
        ];
    }
}

// Structured numbered curriculum modules — matched dynamically to the internship's domain
$modules = [];
if (str_contains($keyLower, 'ai') || str_contains($keyLower, 'ml') || str_contains($keyLower, 'machine')) {
    $modules = [
        ['1. Python Programming Fundamentals', ['Introduction to Python programming', 'Variables, data types, operators, and expressions', 'Conditional statements and loops', 'Functions, modules, and packages', 'Data structures: lists, tuples, sets, dictionaries', 'Object-oriented programming fundamentals']],
        ['2. Introduction to Artificial Intelligence & ML', ['Understanding AI and real-world applications', 'Supervised, unsupervised, and reinforcement learning', 'Difference between AI, ML, and Deep Learning', 'Features, labels, training data, and evaluation workflows', 'Responsible AI and data privacy fundamentals']],
        ['3. Data Analysis & Visualization', ['Working with NumPy arrays and Pandas DataFrames', 'Loading and processing CSV and structured datasets', 'Handling missing values and duplicate records', 'Exploratory data analysis (EDA)', 'Data visualization using Matplotlib and Seaborn']],
        ['4. Statistics & Model Evaluation', ['Mean, median, mode, variance, and standard deviation', 'Probability basics, vectors, and matrices', 'Train/test split and cross-validation', 'Accuracy, precision, recall, F1, and error metrics', 'Hands-on guided mini-project and presentation']],
    ];
} elseif (str_contains($keyLower, 'python') || str_contains($keyLower, 'django')) {
    $modules = [
        ['1. Core Python Foundations', ['Environment setup, syntax, and data types', 'Control flow, loops, and functions', 'Lists, tuples, sets, and dictionaries', 'OOP concepts and error handling']],
        ['2. Databases & SQL', ['Relational schema design and normalization', 'CRUD queries, joins, and indexing basics', 'Connecting Python applications to databases', 'Safe parameterized query practices']],
        ['3. Web Framework & REST APIs', ['Routing, templates, and MVC/MVT patterns', 'Form handling and server-side validation', 'Building structured REST API endpoints', 'Authentication and session security basics']],
        ['4. Project & Deployment Workflow', ['Git branching, commits, and code reviews', 'Testing, debugging, and documentation', 'Guided capstone project aligned to your degree', 'Project demonstration and viva preparation']],
    ];
} elseif (str_contains($keyLower, 'flutter') || str_contains($keyLower, 'android') || str_contains($keyLower, 'ios') || str_contains($keyLower, 'mobile')) {
    $modules = [
        ['1. Mobile Development Foundations', ['SDK setup, tooling, and project structure', 'Core language basics and OOP concepts', 'Layouts, widgets/components, and styling', 'Navigation and multi-screen workflows']],
        ['2. State & User Interaction', ['Forms, input validation, and feedback states', 'State management patterns', 'Local storage and user preferences', 'Reusable UI components']],
        ['3. API & Backend Integration', ['HTTP networking and JSON parsing', 'Loading, empty, and error state handling', 'Authentication flows and token handling', 'Integrating third-party packages safely']],
        ['4. Testing & Release Basics', ['Debugging and performance profiling', 'Responsive checks across device sizes', 'App build packaging basics', 'Guided mobile application project']],
    ];
} elseif (str_contains($keyLower, 'react') || str_contains($keyLower, 'node') || str_contains($keyLower, 'mern')) {
    $modules = [
        ['1. Modern JavaScript & Tooling', ['ES6+ syntax, modules, and promises', 'DOM, events, and Fetch API basics', 'Package management and project setup', 'Git version control workflows']],
        ['2. Frontend Component Architecture', ['Reusable components, props, and state', 'Routing, forms, and client validation', 'Responsive layout design with CSS/Bootstrap', 'API integration and UI state handling']],
        ['3. Backend APIs & Databases', ['Server routing, middleware, and controllers', 'Database schemas and CRUD operations', 'Validation, authentication, and security basics', 'Structured error handling and logging']],
        ['4. Full-Stack Project & Deployment', ['Connecting frontend and backend cleanly', 'Environment configuration and testing', 'Guided end-to-end project review', 'Documentation and presentation prep']],
    ];
} else {
    $modules = [
        ['1. Core Fundamentals', ['Development environment setup and workflow', 'Core language and logic building', 'Data structures and problem solving', 'Clean coding conventions and debugging']],
        ['2. Database & Backend Development', ['Relational database design and SQL basics', 'CRUD operations and validation', 'Authentication and access control basics', 'Prepared statements and security hygiene']],
        ['3. Frontend & API Integration', ['Responsive HTML, CSS, and JavaScript fundamentals', 'Forms, validation, and user feedback', 'Working with APIs and JSON data', 'Cross-device usability checks']],
        ['4. Live-Style Project & Review', ['Git version control and collaborative workflow', 'Milestone-based project implementation', 'Testing, bug fixing, and documentation', 'Evaluation and completion certificate prep']],
    ];
}

$whyChooseRight = !empty($featuresList) ? $featuresList : [
    'Practical Learning Approach — coding exercises, guided assignments, and hands-on development.',
    'Industry-Oriented Skills — structured workflows reflecting modern engineering practices.',
    'Hands-On Project Experience — apply concepts inside a complete database-driven project.',
    'Expert Mentor Guidance — feedback and debugging support from experienced developers.',
    'Problem-Solving Focus — build confidence reading requirements and shipping clean modules.',
    'Career-Oriented Development — strengthen your technical portfolio for future opportunities.',
];

$whyJoinList = [
    ['01. Practical Project Experience', 'Build real modules with structured reviews and version-controlled workflows.'],
    ['02. Experienced Mentors', 'Learn from working developers who guide you through concepts and debugging.'],
    ['03. Modern Technologies', 'Explore current tools and frameworks relevant to ' . $title . '.'],
    ['04. Flexible Durations & Modes', 'Available in structured durations across online and offline learning modes.'],
    ['05. Certification & Documentation', 'Receive joining letters and completion certificates upon evaluation.'],
    ['06. Professional IT Environment', 'Develop communication, teamwork, and disciplined engineering habits.'],
];

$whyCards = [
    ['01', 'bi-code-square', 'Real-Time Live Projects', 'Hands-on exposure to industry-style web, mobile, and database architectures with clean Git workflows.', 'Live Project Experience', '#E8F0FE', '#2C4E84'],
    ['02', 'bi-people', 'Experienced Mentors', 'Guided mentorship, practical code reviews, and direct debugging support from working developers.', '1-on-1 Guidance & Reviews', '#FFF4E5', '#D97706'],
    ['03', 'bi-cpu', 'Trending Technologies', 'Build practical skills across Python, Django, PHP, Laravel, React, Node.js, MERN, Flutter, and AI/ML.', 'Modern Industry Stack', '#E6F9F0', '#059669'],
    ['04', 'bi-calendar-range', 'Flexible Durations & Modes', 'Choose 120 Hours, 3 Months, or 6 Months across Online, Offline, and Hybrid schedules.', '120 Hrs / 3 / 6 Months', '#F3E8FF', '#7C3AED'],
    ['05', 'bi-award', 'Certificate & College Letters', 'Receive internship joining letters, progress support, and completion certificates upon evaluation.', 'Verified Completion Docs', '#FDECEC', '#ED3237'],
    ['06', 'bi-building', 'Corporate IT Environment', 'Learn agile tasks, documentation, communication, and quality assurance in a professional office setting.', 'Real Engineering Culture', '#E0F2FE', '#0284C7'],
];

$keyPoints = [
    ['bi-code-slash', 'Real-Time Project Experience', 'Build database-driven modules and responsive interfaces.', '#E8F0FE', '#2C4E84'],
    ['bi-person-check', 'Expert Mentor Guidance', 'Learn directly from engineers with structured code feedback.', '#FFF4E5', '#D97706'],
    ['bi-clock', 'Flexible Internship Duration', '120-hour NEP, 3-month, and 6-month tracks available.', '#F3E8FF', '#7C3AED'],
    ['bi-display', 'Online & Offline Modes', 'Attend in Ahmedabad or join live online batches.', '#E6F9F0', '#059669'],
    ['bi-layers', 'Full-Stack Foundations', 'Master frontend, backend, SQL, APIs, and security basics.', '#E0F2FE', '#0284C7'],
    ['bi-patch-check', 'Certificates & Letters', 'Structured joining letter and completion certificate.', '#FDECEC', '#ED3237'],
    ['bi-building-check', 'Professional Environment', 'Practice version control, task planning, and QA.', '#EEF2FF', '#4F46E5'],
    ['bi-graph-up', 'Career-Oriented Growth', 'Strengthen your technical portfolio and problem-solving skills.', '#ECFDF5', '#0D9488'],
];

$dbFaqs = [];
if (!empty($internship['faqs_json'])) {
    $decodedFaqs = is_string($internship['faqs_json']) ? json_decode($internship['faqs_json'], true) : $internship['faqs_json'];
    if (is_array($decodedFaqs)) {
        foreach ($decodedFaqs as $df) {
            if (!empty($df['question']) && !empty($df['answer'])) {
                $dbFaqs[] = [(string) $df['question'], (string) $df['answer']];
            }
        }
    }
}
if (empty($dbFaqs)) {
    $dbFaqs = [
        ['What is the ' . $title . '?', 'It is a structured, practical training program at ' . $s['site_name'] . ' focused on hands-on coding, guided assignments, and project-based learning' . ($domain !== '' ? ' in ' . $domain : '') . '.'],
        ['Who can apply for the ' . $title . ' at ' . $s['site_name'] . '?', ($eligibility !== '' ? $eligibility : 'Students pursuing Diploma, BE, BTech, BCA, BSc IT, BBA, MBA, MCA, or MSc IT') . ' as well as beginners eager to learn practical engineering skills can apply.'],
        ['Do I need prior coding experience to join?', 'Basic computer familiarity is enough to start. Mentors guide you through fundamentals before moving into structured project work.'],
        ['Will I receive a completion certificate?', 'Yes. Joining letters and completion certificates are issued upon successful participation and project evaluation.'],
    ];
}
$faqLeft = [];
$faqRight = [];
foreach ($dbFaqs as $i => $fPair) {
    if ($i % 2 === 0) {
        $faqLeft[] = $fPair;
    } else {
        $faqRight[] = $fPair;
    }
}
?>

<!-- 1. Page Banner & Pill Breadcrumb -->
<section class="page-hero">
  <div class="container">
    <h1><?= e($title) ?></h1>
    <div class="breadcrumb-pill">
      <a href="<?= e(url('/')) ?>">Home</a>
      <span class="breadcrumb-dot"></span>
      <a href="<?= e(url('internship-list')) ?>">Internships</a>
      <span class="breadcrumb-dot"></span>
      <span><?= e($title) ?></span>
    </div>
  </div>
</section>

<!-- 2. Internship Program Overview Card -->
<section class="section-pad pb-3">
  <div class="container detail-container">
    <div class="detail-panel">
      <div class="row g-4 align-items-center">
        <div class="<?= $bannerUrl !== '' ? 'col-lg-8' : 'col-12' ?>">
          <span class="detail-eyebrow-pill mb-2">INTERNSHIP PROGRAM</span>
          <h2 class="h4 fw-bold text-dark mb-1"><?= e($title) ?></h2>
          <div class="small fw-semibold text-primary mb-3"><?= e($title) ?> Program at <?= e($s['site_name']) ?></div>
          <p class="small text-muted mb-3" style="line-height:1.7;">
            <?= e($internship['overview'] ?: $internship['short_description']) ?>
          </p>
          <div class="d-flex flex-wrap gap-2">
            <?php if ($duration !== ''): ?>
              <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2"><i class="bi bi-clock me-1"></i><?= e($duration) ?></span>
            <?php endif; ?>
            <?php if ($mode !== ''): ?>
              <span class="badge bg-light text-dark border px-3 py-2"><i class="bi bi-display me-1"></i><?= e($mode) ?></span>
            <?php endif; ?>
            <?php if ($domain !== ''): ?>
              <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-2"><i class="bi bi-code-slash me-1"></i><?= e($domain) ?></span>
            <?php endif; ?>
          </div>
        </div>
        <?php if ($bannerUrl !== ''): ?>
          <div class="col-lg-4">
            <div class="rounded-3 overflow-hidden border shadow-sm">
              <img src="<?= e($bannerUrl) ?>" alt="<?= e($title) ?>" class="w-100" style="aspect-ratio:16/10;object-fit:cover;display:block;">
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<!-- 3. 2-Column Split Cards: Learning + Curriculum | Why Choose + Eligibility + Skills + Career -->
<section class="py-3">
  <div class="container detail-container">
    <div class="row g-4 align-items-stretch">
      <!-- Left Column -->
      <div class="col-lg-6">
        <div class="detail-panel detail-panel-red h-100">
          <h2 class="h6 fw-bold text-dark mb-2">What Will You Learn?</h2>
          <ul class="detail-check-list mb-3">
            <?php foreach ($outcomes as $o): ?>
              <li><i class="bi bi-check-circle"></i><span><?= e($o) ?></span></li>
            <?php endforeach; ?>
          </ul>
          <p class="small text-muted mb-4">By completing this internship, you will gain practical confidence and structured project experience to support your academic and early-career goals.</p>

          <h2 class="h6 fw-bold text-dark mb-2 pt-2 border-top"><?= e($title) ?> Training Curriculum</h2>
          <p class="small text-muted mb-3">Our curriculum progresses step-by-step from core concepts toward guided, real-world application building.</p>
          <?php foreach ($modules as $mod): ?>
            <div class="mb-3">
              <div class="detail-module-title"><?= e($mod[0]) ?></div>
              <ul class="detail-check-list">
                <?php foreach ($mod[1] as $topic): ?>
                  <li><i class="bi bi-check-circle"></i><span><?= e($topic) ?></span></li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Right Column -->
      <div class="col-lg-6">
        <div class="detail-panel detail-panel-navy h-100">
          <h2 class="h6 fw-bold text-dark mb-2">Why Choose Our <?= e($title) ?>?</h2>
          <p class="small text-muted mb-3">Choosing the right internship helps you build practical habits and understand how modern engineering teams deliver software.</p>
          <ul class="detail-check-list mb-4">
            <?php foreach ($whyChooseRight as $wcr): ?>
              <li><i class="bi bi-check-circle"></i><span><?= e($wcr) ?></span></li>
            <?php endforeach; ?>
          </ul>

          <div class="pt-3 border-top mb-4">
            <h2 class="h6 fw-bold text-dark mb-2">Who Can Apply for the <?= e($title) ?>?</h2>
            <p class="small text-muted mb-2"><strong>Eligible Candidates:</strong> <?= e($eligibility !== '' ? $eligibility : 'Diploma, BE, BTech, BCA, BSc IT, BBA, MBA, MCA, and MSc IT students or recent graduates.') ?></p>
            <ul class="detail-check-list">
              <li><i class="bi bi-check-circle"></i><span>Basic computer and internet knowledge</span></li>
              <li><i class="bi bi-check-circle"></i><span>Interest in programming, problem solving, and modern technology</span></li>
              <li><i class="bi bi-check-circle"></i><span>Willingness to practice regularly and review feedback</span></li>
            </ul>
          </div>

          <div class="pt-3 border-top mb-4">
            <h2 class="h6 fw-bold text-dark mb-2">Skills You Can Develop</h2>
            <ul class="detail-check-list">
              <li><i class="bi bi-check-circle"></i><span>Writing clean, maintainable, and readable code</span></li>
              <li><i class="bi bi-check-circle"></i><span>Debugging, testing, and structured problem solving</span></li>
              <li><i class="bi bi-check-circle"></i><span>Working with Git, databases, and API integrations</span></li>
              <li><i class="bi bi-check-circle"></i><span>Presenting technical work and documentation clearly</span></li>
            </ul>
          </div>

          <div class="pt-3 border-top">
            <h2 class="h6 fw-bold text-dark mb-2">Career Opportunities</h2>
            <p class="small text-muted mb-0">After completing the internship and practicing consistently, learners are better prepared to pursue entry-level roles, academic capstone evaluations, freelance projects, or further specialization related to <strong><?= e($domain !== '' ? $domain : $title) ?></strong>.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 4. Why Join Aarnik Technology? Numbered List Card -->
<section class="py-3">
  <div class="container detail-container">
    <div class="detail-panel">
      <h2 class="h6 fw-bold text-dark mb-2">Why Join <?= e($s['site_name']) ?>?</h2>
      <p class="small text-muted mb-3">Gain practical IT exposure through mentor guidance, structured learning, and career-focused skill development.</p>
      <?php foreach ($whyJoinList as $wj): ?>
        <div class="mb-2">
          <div class="small fw-bold text-dark"><?= e($wj[0]) ?></div>
          <ul class="detail-check-list mt-1">
            <li><i class="bi bi-check-circle"></i><span><?= e($wj[1]) ?></span></li>
          </ul>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 5. Dark Navy CTA Strip -->
<section class="py-3">
  <div class="container detail-container">
    <div class="detail-cta-strip d-flex flex-column flex-md-row align-items-center justify-content-between gap-3">
      <div class="d-flex align-items-center gap-3">
        <div class="rounded-3 bg-white bg-opacity-10 d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width:46px;height:46px;font-size:1.3rem;">
          <i class="bi bi-mortarboard text-white"></i>
        </div>
        <div>
          <h2 class="h6 fw-bold text-white mb-1">Ready to Kickstart Your Career with <?= e($title) ?>?</h2>
          <p class="small text-white-50 mb-0">Apply now to join our mentored internship program with guided projects and code reviews.</p>
        </div>
      </div>
      <a href="<?= e($applyUrl) ?>" class="btn btn-brand-red px-4 flex-shrink-0">Apply Now &rarr;</a>
    </div>
  </div>
</section>

<!-- 6. Shared 3x2 Numbered Why Join Cards -->
<section class="section-pad">
  <div class="container detail-container">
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

<!-- 7. Shared 4x2 Internships Key Points -->
<section class="section-pad section-light">
  <div class="container detail-container">
    <div class="text-center mb-4">
      <span class="section-eyebrow"><?= e(strtoupper($s['site_name'])) ?></span>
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

<!-- 8. Frequently Asked Questions (2-Column Accordion) -->
<section class="section-pad">
  <div class="container detail-container">
    <div class="text-center mb-4">
      <span class="section-eyebrow"><?= e(strtoupper($s['site_name'])) ?></span>
      <h2 class="section-title mb-1">Frequently Asked Questions</h2>
      <p class="small text-muted mb-0">Common questions about our <?= e($title) ?> program.</p>
    </div>
    <div class="row g-3">
      <div class="col-md-6">
        <div class="accordion detail-faq-accordion" id="intDetFaqLeft">
          <?php foreach ($faqLeft as $idx => $f): ?>
            <div class="accordion-item">
              <h3 class="accordion-header">
                <button class="accordion-button <?= $idx > 0 ? 'collapsed' : '' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#idfl<?= $idx ?>">
                  <?= e($f[0]) ?>
                </button>
              </h3>
              <div id="idfl<?= $idx ?>" class="accordion-collapse collapse <?= $idx === 0 ? 'show' : '' ?>" data-bs-parent="#intDetFaqLeft">
                <div class="accordion-body"><?= e($f[1]) ?></div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="col-md-6">
        <div class="accordion detail-faq-accordion" id="intDetFaqRight">
          <?php foreach ($faqRight as $idx => $f): ?>
            <div class="accordion-item">
              <h3 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#idfr<?= $idx ?>">
                  <?= e($f[0]) ?>
                </button>
              </h3>
              <div id="idfr<?= $idx ?>" class="accordion-collapse collapse" data-bs-parent="#intDetFaqRight">
                <div class="accordion-body"><?= e($f[1]) ?></div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 9. Get In Touch + Send Us An Inquiry Form -->
<section class="section-pad section-light" id="enquire">
  <div class="container detail-container">
    <div class="row g-4 align-items-stretch">
      <div class="col-lg-5">
        <div class="home-contact-dark h-100 d-flex flex-column">
          <span class="home-dark-eyebrow align-self-start mb-3">GET IN TOUCH</span>
          <h2 class="h3 text-white fw-bold mb-4">Feel free to get in touch with experts</h2>
          <div class="home-contact-item mb-3">
            <small class="d-block text-white-50">CALL DIRECTLY</small>
            <a href="<?= e($phoneHref) ?>" class="text-white fw-bold"><?= e($s['contact_phone']) ?></a>
          </div>
          <div class="home-contact-item mb-3">
            <small class="d-block text-white-50">EMAIL US</small>
            <a href="mailto:<?= e($s['contact_email']) ?>" class="text-white fw-bold"><?= e($s['contact_email']) ?></a>
          </div>
          <div class="home-contact-item mb-4">
            <small class="d-block text-white-50">OUR ADDRESS</small>
            <div class="text-white small fw-semibold"><?= e($s['contact_address']) ?></div>
          </div>
          <?php if (!empty($socialItems)): ?>
            <div class="mt-auto pt-3 border-top border-secondary border-opacity-25 d-flex align-items-center justify-content-between gap-2">
              <small class="text-white-50 fw-semibold">Follow Us:</small>
              <div class="detail-social-row d-flex gap-2">
                <?php foreach ($socialItems as $soc): ?>
                  <a href="<?= e($soc['url']) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= e($soc['label']) ?>">
                    <i class="bi <?= e($soc['icon']) ?>"></i>
                  </a>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <div class="col-lg-7">
        <div class="form-card h-100">
          <h3 class="h5 fw-bold mb-1"><i class="bi bi-send text-danger me-2"></i>Send Us An Inquiry</h3>
          <p class="small text-muted mb-3">Inquire about <strong><?= e($title) ?></strong> and our counselors will guide you through syllabus &amp; batch timings.</p>
          <form method="POST" action="<?= e(url('forms/contact')) ?>" data-ajax-form>
            <?= Csrf::field() ?>
            <input type="text" name="website_url_hp" class="d-none" tabindex="-1" autocomplete="off">
            <input type="hidden" name="enquiry_type" value="contact">
            <input type="hidden" name="subject" value="<?= e($title . ' Inquiry') ?>">
            <div class="form-feedback"></div>
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label small fw-semibold">Your Name *</label>
                <input type="text" name="full_name" class="form-control" placeholder="Your name here" required>
              </div>
              <div class="col-md-6">
                <label class="form-label small fw-semibold">Your Email *</label>
                <input type="email" name="email" class="form-control" placeholder="Your email here" required>
              </div>
              <div class="col-12">
                <label class="form-label small fw-semibold">Your Contact Number *</label>
                <input type="text" name="phone" class="form-control" placeholder="Your mobile number here" required>
              </div>
              <div class="col-12">
                <label class="form-label small fw-semibold">Message *</label>
                <textarea name="message" class="form-control" rows="4" placeholder="Tell us your questions, batch preferences, or requirements..." required></textarea>
              </div>
              <div class="col-12">
                <button type="submit" class="btn btn-brand-red w-100 py-2">Send Message <span class="ms-1">&rarr;</span></button>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>
