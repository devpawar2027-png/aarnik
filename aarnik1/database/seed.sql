-- Aarnik Technology Corporate Website & CMS
-- Initial Seed Data (Idempotent / No Duplicate Records)
-- Note: Demo records are clearly marked. Admin user is created securely via /install.

USE `aarnik_php_db`;

-- 1. ROLES
INSERT IGNORE INTO `roles` (`id`, `name`, `slug`, `description`, `is_system`, `status`) VALUES
(1, 'Super Admin', 'super_admin', 'Full access to all modules, settings, users, and roles.', 1, 'active'),
(2, 'Content Editor', 'content_editor', 'Manage website pages, services, blogs, portfolio, products, and media.', 1, 'active'),
(3, 'HR Manager', 'hr_manager', 'Manage careers, job applications, internships, and internship applications.', 1, 'active'),
(4, 'Enquiry Manager', 'enquiry_manager', 'View and manage contact, service, and product enquiries.', 1, 'active');

-- 2. PERMISSIONS
INSERT IGNORE INTO `permissions` (`module`, `name`, `slug`) VALUES
('dashboard', 'View Dashboard', 'dashboard.view'),
('homepage', 'Manage Homepage', 'homepage.manage'),
('pages', 'Manage Pages', 'pages.manage'),
('services', 'Manage Services', 'services.manage'),
('internships', 'Manage Internships', 'internships.manage'),
('products', 'Manage Products', 'products.manage'),
('portfolio', 'Manage Portfolio', 'portfolio.manage'),
('blogs', 'Manage Blogs', 'blogs.manage'),
('company', 'Manage Company Info', 'company.manage'),
('careers', 'Manage Careers', 'careers.manage'),
('enquiries', 'Manage Enquiries', 'enquiries.manage'),
('media', 'Manage Media', 'media.manage'),
('seo', 'Manage SEO', 'seo.manage'),
('navigation', 'Manage Navigation', 'navigation.manage'),
('settings', 'Manage Settings', 'settings.manage'),
('users', 'Manage Admin Users', 'users.manage'),
('roles', 'Manage Roles', 'roles.manage'),
('logs', 'View Activity Logs', 'logs.view');

-- Super Admin gets all permissions
INSERT IGNORE INTO `role_permissions` (`role_id`, `permission_id`)
SELECT 1, `id` FROM `permissions`;

-- Content Editor permissions
INSERT IGNORE INTO `role_permissions` (`role_id`, `permission_id`)
SELECT 2, `id` FROM `permissions` WHERE `slug` IN (
  'dashboard.view','homepage.manage','pages.manage','services.manage','products.manage',
  'portfolio.manage','blogs.manage','company.manage','media.manage','seo.manage','navigation.manage'
);

-- HR Manager permissions
INSERT IGNORE INTO `role_permissions` (`role_id`, `permission_id`)
SELECT 3, `id` FROM `permissions` WHERE `slug` IN (
  'dashboard.view','internships.manage','careers.manage','company.manage','media.manage'
);

-- Enquiry Manager permissions
INSERT IGNORE INTO `role_permissions` (`role_id`, `permission_id`)
SELECT 4, `id` FROM `permissions` WHERE `slug` IN (
  'dashboard.view','enquiries.manage'
);

-- 3. WEBSITE SETTINGS
INSERT IGNORE INTO `website_settings` (`setting_key`, `setting_group`, `setting_label`, `setting_value`, `field_type`, `sort_order`) VALUES
('site_name', 'general', 'Company Name', 'Aarnik Technology', 'text', 1),
('site_tagline', 'general', 'Company Tagline', 'Engineering Reliable Digital Solutions for Growing Businesses', 'text', 2),
('site_description', 'general', 'Default Site Description', 'Aarnik Technology is an IT solutions and software development company delivering web applications, mobile apps, digital marketing, and practical industry internships.', 'textarea', 3),
('contact_email', 'contact', 'Primary Email', 'info@aarniktechnology.com', 'email', 10),
('contact_phone', 'contact', 'Primary Phone', '+91 9586248516', 'text', 11),
('contact_whatsapp', 'contact', 'WhatsApp Number', '+91 9586248516', 'text', 12),
('contact_address', 'contact', 'Office Address', 'K8 Shree Krishna Center, Navrangpura, Ahmedabad, Gujarat 380009', 'textarea', 13),
('office_hours', 'contact', 'Working Hours', 'Mon - Sat: 10:00 AM - 7:00 PM IST', 'text', 14),
('brand_blue', 'branding', 'Corporate Blue (Logo)', '#2C4E84', 'color', 20),
('brand_red', 'branding', 'Brand Red (Logo)', '#ED3237', 'color', 21),
('social_linkedin', 'social', 'LinkedIn URL', 'https://www.linkedin.com/company/aarnik-technology', 'url', 30),
('social_facebook', 'social', 'Facebook URL', 'https://www.facebook.com/aarniktechnology', 'url', 31),
('social_instagram', 'social', 'Instagram URL', 'https://www.instagram.com/aarniktechnology', 'url', 32),
('social_twitter', 'social', 'X / Twitter URL', 'https://twitter.com/aarniktech', 'url', 33),
('social_youtube', 'social', 'YouTube URL', '', 'url', 34),
('footer_about', 'footer', 'Footer About Text', 'Aarnik Technology builds scalable web applications, mobile experiences, and data-driven marketing systems while mentoring emerging IT talent through structured industrial training.', 'textarea', 40),
('copyright_text', 'footer', 'Copyright Text', 'Aarnik Technology. All rights reserved.', 'text', 41);

-- 4. HOMEPAGE SECTIONS
INSERT IGNORE INTO `homepage_sections` (`section_key`, `title`, `subtitle`, `content`, `cta_label`, `cta_url`, `secondary_cta_label`, `secondary_cta_url`, `sort_order`, `status`) VALUES
('hero', 'Modern Software, Web & Mobile Solutions Built for Scale', 'Welcome to Aarnik Technology', 'We partner with businesses to design, engineer, and maintain dependable web platforms, mobile applications, AI solutions, and digital growth strategies.', 'Explore Services', '/services', 'Get a Quote', '/contact?type=quote', 1, 'active'),
('about', 'Technology That Aligns With Your Business Goals', 'About Aarnik Technology', 'Aarnik Technology combines clean engineering practices, modern frameworks, and transparent communication to deliver maintainable software products. From custom web applications and mobile solutions to practical industrial training, we focus on measurable quality and long-term partnership.', 'Read More About Us', '/about', 'CEO Message', '/ceo', 2, 'active'),
('services', 'End-to-End IT Services & Engineering Expertise', 'Our Services', 'Explore our complete catalogue of web development, mobile app development, and digital marketing services tailored for modern enterprises.', 'View All Services', '/services', NULL, NULL, 3, 'active'),
('technologies', 'Technologies & Platforms We Work With', 'Tools & Stack', 'We select proven, maintainable technologies suited to your product architecture, performance requirements, and team workflow.', 'Explore Tech Stack', '/tool-technologies', NULL, NULL, 4, 'active'),
('internships', 'Industrial Training & Internship Programs', 'Skill-Based Learning', 'Structured online and offline internship programs designed for Diploma, BTech, BCA, BSc IT, MCA, and MSc IT students with hands-on mentorship and live project experience.', 'Browse Internships', '/internship-list', 'Internship in Ahmedabad', '/internship-in-ahmedabad', 5, 'active'),
('why_choose_us', 'Why Organizations Choose Aarnik Technology', 'Our Capabilities', 'Clear engineering standards, structured delivery milestones, responsive support, and security-first development across every engagement.', 'View Engagement Models', '/engagement-model', NULL, NULL, 6, 'active'),
('process', 'Our Proven Development Process', 'How We Work', 'Every project follows a structured seven-stage delivery lifecycle so scope, quality, and timelines remain transparent.', 'Start a Project', '/contact?type=project', NULL, NULL, 7, 'active'),
('portfolio', 'Featured Demonstration Projects', 'Portfolio Showcase', 'Sample architecture and interface demonstrations across web, mobile, and business software domains. Replace with live case studies via Admin.', 'View Full Portfolio', '/portfolio', NULL, NULL, 8, 'active'),
('clients', 'Industries & Organizations We Serve', 'Our Clients', 'Replace placeholder client profiles with your verified client logos directly from the Admin Panel.', 'View Clients', '/our-clients', NULL, NULL, 9, 'active'),
('testimonials', 'Client & Trainee Feedback', 'Testimonials', 'Approved testimonials managed through the admin panel appear here. Placeholder entries are marked as demo.', 'Read All Testimonials', '/testimonials', NULL, NULL, 10, 'active'),
('team', 'Meet Our Leadership & Engineering Team', 'Our Team', 'Demo profiles ready to be replaced with your actual leadership and engineering team members.', 'Meet Full Team', '/team', NULL, NULL, 11, 'active'),
('blogs', 'Insights, Guides & Engineering Articles', 'Latest Blogs', 'Stay updated with practical articles on software engineering, mobile development, AI/ML, and digital marketing.', 'Read All Articles', '/blogs', NULL, NULL, 12, 'active'),
('contact', 'Have a Project Idea or Training Enquiry?', 'Get In Touch', 'Share your requirements with our team and we will get back to you with a structured consultation and estimate.', 'Contact Us', '/contact', NULL, NULL, 13, 'active');

-- 5. CMS PAGES
INSERT IGNORE INTO `pages` (`slug`, `title`, `subtitle`, `excerpt`, `content`, `status`, `sort_order`) VALUES
('about', 'About Aarnik Technology', 'Reliable Engineering, Clear Execution, Long-Term Partnership', 'Aarnik Technology is a full-service IT company focused on web engineering, mobile apps, AI/ML development, digital marketing, and industry-ready technical training.',
'<p>Aarnik Technology is dedicated to helping businesses transform operational challenges into clean, maintainable, and scalable software products. Our team works across modern web stacks, mobile ecosystems, cloud architectures, and digital marketing channels.</p><h3>Our Mission</h3><p>To deliver dependable, secure, and user-focused digital solutions while empowering aspiring engineers with practical, hands-on industry training.</p><h3>Our Vision</h3><p>To be a trusted technology partner recognized for engineering quality, transparent collaboration, and lasting business impact.</p><h3>Core Values</h3><ul><li><strong>Engineering Integrity:</strong> Clean code, documented architecture, and realistic commitments.</li><li><strong>Security First:</strong> Privacy, data protection, and secure coding built into every layer.</li><li><strong>Continuous Learning:</strong> Staying current with modern frameworks, AI tooling, and best practices.</li><li><strong>Client Partnership:</strong> Clear milestones, proactive communication, and long-term maintainability.</li></ul>', 'active', 1),
('ceo', 'Message from Leadership', 'Building Trust Through Quality Engineering', 'A note on our philosophy, engineering standards, and commitment to every client and trainee.',
'<p>Welcome to Aarnik Technology. In a rapidly evolving digital landscape, businesses need more than just software—they need a dependable technology partner who understands their objectives and builds systems engineered to last.</p><p>At Aarnik Technology, we emphasize clarity over complexity, disciplined execution over shortcuts, and long-term maintainability over short-lived trends. Whether we are architecting an enterprise web platform, launching a cross-platform mobile app, supporting digital growth, or mentoring final-year students through structured internships, our focus remains the same: practical outcomes backed by genuine technical rigor.</p><p>Update this page with your CEO name, photograph, and personal message directly from the Admin Panel under <strong>CEO Page Management</strong>.</p>', 'active', 2),
('internship-in-ahmedabad', 'Internship in Ahmedabad', 'Practical IT Training & Final-Year Project Mentorship in Ahmedabad', 'Join hands-on online and offline internship programs in Python, Django, PHP, Laravel, React, Node.js, MERN, Flutter, AI/ML, Data Science, and Cybersecurity.',
'<p>Aarnik Technology offers structured industrial training and internship programs in Ahmedabad tailored for college students preparing for modern software engineering careers.</p><h3>Who Can Apply?</h3><p>Students pursuing Diploma, BE, BTech, BCA, BSc IT, BBA, MBA, MCA, and MSc IT programs seeking NEP 120-hour internships, winter/summer training, or final-year live project mentorship.</p><h3>Training Highlights</h3><ul><li>Online and offline classroom/lab sessions in Ahmedabad</li><li>Hands-on practical assignments with code reviews</li><li>Live project workflow including Git, databases, APIs, and deployment</li><li>Guided mentorship from experienced developers</li><li>Internship joining letter and completion certificate upon successful evaluation</li></ul>', 'active', 3),
('privacy-policy', 'Privacy Policy', 'How Aarnik Technology handles information submitted on this website', 'We respect your privacy and protect personal information submitted through enquiry, internship, and career forms.',
'<p>This Privacy Policy describes how Aarnik Technology collects, uses, and safeguards information submitted through our website forms, including contact enquiries, quote requests, internship applications, and job applications.</p><h3>Information We Collect</h3><p>We collect only the information you voluntarily submit, such as your name, email address, mobile number, organization or college details, message content, and uploaded resume files when applying for internships or careers.</p><h3>How We Use Information</h3><p>Submitted information is used solely to respond to your enquiry, evaluate internship or job applications, provide requested service information, and maintain internal communication records.</p><h3>Data Protection</h3><p>We store submitted records securely in our database using access controls and prepared queries. Private documents such as resumes are stored outside public web directories and accessible only to authorized administrators.</p><h3>Contact</h3><p>For privacy requests or data removal inquiries, please contact us through our Contact page.</p>', 'active', 4),
('terms-and-conditions', 'Terms and Conditions', 'Terms governing use of the Aarnik Technology website and services', 'Please read these terms carefully before using our website or submitting an enquiry.',
'<p>By accessing and using the Aarnik Technology website, you agree to comply with these Terms and Conditions and applicable laws.</p><h3>Intellectual Property</h3><p>The Aarnik Technology name, logo, original copy, and custom layout assets are protected corporate property and may not be reproduced or modified without written authorization.</p><h3>Demonstration Content</h3><p>Sample portfolio entries, products, or client/team placeholders clearly marked as demonstration content are illustrative and may be updated by the website administrator.</p><h3>Service & Internship Enquiries</h3><p>Submitting an enquiry or application form does not constitute a binding service agreement or guaranteed offer of employment or internship placement. Official terms are issued separately in written agreements or offer letters.</p><h3>Limitation of Liability</h3><p>While we strive to keep website information accurate and available, Aarnik Technology is not liable for indirect losses arising from temporary technical interruptions or reliance on general informational content.</p>', 'active', 5);

-- 6. SERVICE CATEGORIES (3 Verified Reference Categories)
INSERT IGNORE INTO `service_categories` (`id`, `name`, `slug`, `icon`, `description`, `sort_order`, `status`) VALUES
(1, 'Web Development', 'web-development', 'bi-code-square', 'Scalable web applications, APIs, e-commerce platforms, custom software, and AI/ML solutions.', 1, 'active'),
(2, 'Mobile Development', 'mobile-development', 'bi-phone', 'Native and cross-platform mobile applications engineered for performance and usability.', 2, 'active'),
(3, 'Marketing', 'marketing', 'bi-graph-up-arrow', 'Data-driven SEO, social media marketing, and digital growth strategies.', 3, 'active');

-- 7. ALL 17 VERIFIED REFERENCE SERVICES (Exact Names, Zero Duplicates)
INSERT IGNORE INTO `services` (`id`, `category_id`, `name`, `slug`, `short_description`, `overview`, `description`, `benefits`, `industries`, `process_steps`, `icon`, `is_featured`, `meta_title`, `meta_description`, `sort_order`, `status`) VALUES
-- Web Development (1 - 11)
(1, 1, 'Node JS Development', 'node-js-development', 'Fast, event-driven backend APIs, microservices, and real-time web applications built with Node.js.', 'Aarnik Technology builds scalable, high-concurrency server applications and REST/GraphQL APIs using Node.js and modern JavaScript/TypeScript ecosystems.', '<p>Node.js enables non-blocking, event-driven architectures ideal for real-time collaboration tools, API gateways, enterprise portals, and SaaS backends. Our engineers design clean modular services with automated testing, structured logging, and secure authentication.</p>', 'High throughput and low latency\nScalable microservices architecture\nShared JavaScript ecosystem across stack\nSecure JWT/session-based APIs', 'SaaS & Startups\nFintech\nLogistics\nE-Commerce\nEducation', 'Requirement Analysis\nAPI & Data Modeling\nBackend Implementation\nSecurity & Load Testing\nDeployment & Monitoring', 'bi-hdd-stack', 1, 'Node JS Development | Aarnik Technology', 'Custom Node.js backend, REST API, and real-time application development services by Aarnik Technology.', 1, 'active'),
(2, 1, 'Angular JS Development', 'angular-js-development', 'Structured, enterprise-ready single-page web applications powered by Angular.', 'We engineer maintainable enterprise dashboards, ERP portals, and interactive web applications using Angular and component-driven architecture.', '<p>Angular provides strong architectural discipline, dependency injection, and robust form handling for complex business workflows. We build responsive frontends that integrate seamlessly with REST and GraphQL backends.</p>', 'Enterprise-grade code structure\nReusable modular UI components\nStrong client-side validation\nLong-term maintainability', 'Enterprise Operations\nHealthcare\nManufacturing\nFinance', 'UX & Architecture Planning\nComponent System Setup\nFeature Integration\nAutomated QA Testing\nProduction Release', 'bi-layers', 0, 'Angular JS Development | Aarnik Technology', 'Enterprise Angular web application development services by Aarnik Technology.', 2, 'active'),
(3, 1, 'React JS Development', 'react-js-development', 'Interactive, responsive, and high-performance user interfaces built with React.js.', 'Our frontend team delivers dynamic SaaS interfaces, customer portals, and design-system-driven web applications using React.js.', '<p>With component reusability, predictable state management, and fast rendering, React.js accelerates development of modern web products while delivering smooth user experiences across desktop and mobile browsers.</p>', 'Reusable component architecture\nFast and responsive user experience\nSeamless REST/API integration\nClean accessibility practices', 'SaaS\nEdTech\nRetail\nMedia\nBusiness Portals', 'Wireframing & UX Review\nComponent Architecture\nState & API Integration\nPerformance Optimization\nRelease & Support', 'bi-filetype-jsx', 1, 'React JS Development | Aarnik Technology', 'Modern React.js frontend and SPA development services by Aarnik Technology.', 3, 'active'),
(4, 1, 'Laravel Development', 'laravel-development', 'Secure, elegant, and scalable PHP web applications and CMS platforms built with Laravel.', 'We develop robust business portals, CRM platforms, multi-tenant SaaS products, and API backends using the Laravel PHP framework.', '<p>Laravel combines expressive syntax with built-in security features such as CSRF protection, ORM query parameterization, queue processing, and role-based authorization—making it ideal for dependable business software.</p>', 'Rapid yet secure MVC development\nClean Eloquent ORM & migrations\nBuilt-in queue, mail & caching support\nCost-effective PHP hosting compatibility', 'Business Automation\nE-Commerce\nEducation\nReal Estate\nLogistics', 'Discovery & Schema Design\nCore MVC Development\nAdmin & API Integration\nSecurity & QA Audit\nDeployment & Maintenance', 'bi-braces', 1, 'Laravel Development | Aarnik Technology', 'Custom Laravel PHP web application and API development by Aarnik Technology.', 4, 'active'),
(5, 1, 'Python Development', 'python-development', 'Versatile Python web backends, automation pipelines, and data-centric applications.', 'From Django and FastAPI services to workflow automation scripts and analytics backends, we craft clean Python software tailored to your operations.', '<p>Python enables rapid iteration, readable codebases, and effortless integration with AI, machine learning, and data processing libraries. We deliver secure, well-documented Python services ready for production workloads.</p>', 'Clean readable codebase\nStrong ecosystem for APIs & data\nRapid prototyping to production\nReliable task automation', 'Data & Analytics\nEdTech\nHealthcare\nFintech\nEnterprise Automation', 'Scope & Tech Selection\nDatabase & Service Architecture\nImplementation & Unit Tests\nIntegration & Security Check\nDeployment & Handover', 'bi-filetype-py', 1, 'Python Development | Aarnik Technology', 'Python web backend, Django, FastAPI, and automation development services.', 5, 'active'),
(6, 1, 'Custom Development', 'custom-development', 'Tailor-made software systems engineered precisely around your business processes.', 'When off-the-shelf software falls short, Aarnik Technology designs and builds bespoke web, desktop, and enterprise systems aligned with your exact workflows.', '<p>Every custom software project starts with deep process discovery so we eliminate manual bottlenecks, integrate seamlessly with existing tools, and create intuitive interfaces your team will enjoy using daily.</p>', '100% aligned with your workflows\nFull ownership of custom logic\nSeamless third-party integrations\nScalable architecture for growth', 'Manufacturing\nRetail\nHealthcare\nEducation\nProfessional Services', 'Process Discovery\nSolution Architecture\nIterative Sprint Builds\nUser Acceptance Testing\nRollout & Ongoing Support', 'bi-cpu', 0, 'Custom Development | Aarnik Technology', 'Bespoke custom software and enterprise application development by Aarnik Technology.', 6, 'active'),
(7, 1, 'AI ML Development', 'ai-ml-development', 'Practical artificial intelligence, machine learning, and intelligent automation solutions.', 'We help organizations adopt AI practically—building predictive analytics, intelligent document processing, recommendation engines, and conversational assistants.', '<p>Our AI/ML engineering focuses on real business outcomes: data preparation, model evaluation, secure API serving, and human-in-the-loop workflows that improve operational accuracy and decision speed.</p>', 'Automated repetitive workflows\nActionable predictive insights\nCustom LLM & chatbot integration\nMeasured model evaluation', 'Analytics\nCustomer Support\nE-Commerce\nHealthcare\nFinance', 'Data Assessment & Feasibility\nModel Prototyping\nEvaluation & Tuning\nAPI Integration\nMonitoring & Iteration', 'bi-robot', 1, 'AI ML Development | Aarnik Technology', 'Applied AI, machine learning, and intelligent automation development services.', 7, 'active'),
(8, 1, 'Website Maintenance Development', 'website-maintenance-development', 'Proactive updates, security hardening, performance tuning, and ongoing web support.', 'Keep your website fast, secure, and up-to-date with structured maintenance plans covering bug fixes, backups, monitoring, and incremental enhancements.', '<p>A launched website requires consistent care to remain secure and reliable. We provide dependable technical stewardship including dependency updates, uptime checks, database optimization, and content updates.</p>', 'Reduced downtime risk\nTimely security patching\nImproved page load speed\nDedicated support workflow', 'All Industries\nSmall & Medium Businesses\nE-Commerce\nCorporate Sites', 'Health & Security Audit\nBackup & Staging Setup\nScheduled Maintenance\nPerformance Tuning\nMonthly Reporting', 'bi-tools', 0, 'Website Maintenance Development | Aarnik Technology', 'Ongoing website maintenance, security updates, and performance support services.', 8, 'active'),
(9, 1, 'Ecommerce Development', 'ecommerce-development', 'Conversion-focused online stores with secure checkout, catalog, and inventory management.', 'We build fast, mobile-friendly e-commerce platforms featuring product search, cart workflows, payment gateway integration, order tracking, and admin analytics.', '<p>Whether you need a custom online storefront or tailored marketplace functionality, our e-commerce solutions are engineered for smooth buyer journeys, reliable inventory control, and search visibility.</p>', 'Mobile-first shopping experience\nSecure payment gateway integration\nInventory & order management\nSEO-ready product architecture', 'Retail\nFashion & Lifestyle\nElectronics\nB2B Wholesale\nDirect-to-Consumer', 'Catalog & UX Planning\nStorefront & Admin Build\nPayment & Shipping Setup\nTesting & Security Review\nLaunch & Optimization', 'bi-cart-check', 1, 'Ecommerce Development | Aarnik Technology', 'Custom e-commerce website and online store development services by Aarnik Technology.', 9, 'active'),
(10, 1, 'MERN Stack Development', 'mern-stack-development', 'Full-stack web applications using MongoDB, Express.js, React.js, and Node.js.', 'Deliver unified, high-performance full-stack applications with JavaScript across the database layer, API server, and reactive user interface.', '<p>The MERN stack is ideal for modern SaaS products, interactive marketplaces, and scalable customer portals requiring rapid feature velocity and seamless real-time updates.</p>', 'Unified JavaScript stack\nFlexible document data modeling\nFast responsive SPA interface\nCloud-ready deployment', 'Startups & SaaS\nMarketplaces\nEdTech\nSocial Platforms', 'Architecture & Schema Design\nBackend API & Auth\nReact Frontend Build\nEnd-to-End Testing\nCloud Deployment', 'bi-stack', 0, 'MERN Stack Development | Aarnik Technology', 'Full-stack MERN web application development services by Aarnik Technology.', 10, 'active'),
(11, 1, 'Cross Platform App Development', 'cross-platform-app-development', 'Unified applications that deliver consistent experiences across web, Android, and iOS.', 'Reach users across multiple platforms efficiently with shared codebases, native-grade performance, and consistent visual branding.', '<p>Cross-platform development reduces duplicated effort and speeds up time-to-market while maintaining smooth animations, offline readiness, and reliable API synchronization across devices.</p>', 'Single codebase, wider reach\nFaster release cycles\nConsistent UI across devices\nLower long-term maintenance cost', 'Startups\nRetail\nField Services\nEdTech\nHealthcare', 'Platform Strategy\nUI/UX Design System\nCross-Platform Build\nDevice Compatibility QA\nStore & Web Launch', 'bi-window-stack', 0, 'Cross Platform App Development | Aarnik Technology', 'Cross-platform web and mobile application development by Aarnik Technology.', 11, 'active'),
-- Mobile Development (12 - 14)
(12, 2, 'Flutter App Development', 'flutter-app-development', 'Beautiful, fast native-compiled mobile apps for Android and iOS using Flutter.', 'Aarnik Technology creates expressive, high-performance Flutter mobile apps from a single Dart codebase with smooth 60fps interfaces.', '<p>Flutter enables rapid mobile product delivery without sacrificing visual polish or platform responsiveness. We integrate push notifications, secure storage, maps, payments, and analytics seamlessly.</p>', 'Single codebase for Android & iOS\nNative-like UI performance\nFaster prototyping & updates\nConsistent brand identity', 'E-Commerce\nFinTech\nEdTech\nHealthcare\nOn-Demand Services', 'Discovery & Wireframes\nUI Design & Prototyping\nFlutter App Engineering\nMulti-Device Testing\nPlay Store & App Store Release', 'bi-phone-flip', 1, 'Flutter App Development | Aarnik Technology', 'Cross-platform Flutter mobile app development for Android and iOS.', 12, 'active'),
(13, 2, 'Android App Development', 'android-app-development', 'Reliable, scalable native Android applications built with Kotlin and modern Jetpack tools.', 'We engineer custom Android applications optimized for battery efficiency, diverse screen sizes, offline resilience, and Google Play compliance.', '<p>From consumer utility apps to enterprise field-operations tools, our Android team builds clean, modular applications designed for stability and smooth usability.</p>', 'Full native Android capability\nOptimized performance & security\nBroad device compatibility\nGoogle Play ready architecture', 'Logistics\nRetail\nEducation\nHealthcare\nUtility Apps', 'Requirement Mapping\nMaterial Design UI\nKotlin Development\nDevice & QA Testing\nPlay Store Deployment', 'bi-android2', 1, 'Android App Development | Aarnik Technology', 'Custom native Android app development services by Aarnik Technology.', 13, 'active'),
(14, 2, 'iOS App Development', 'ios-app-development', 'Polished native iOS applications engineered with Swift and Apple Human Interface standards.', 'We build secure, intuitive iPhone and iPad applications delivering fluid animations, reliable data sync, and App Store readiness.', '<p>Our iOS engineering emphasizes responsive design, data privacy, biometric authentication support, and seamless backend connectivity for modern Apple users.</p>', 'Refined native iOS experience\nStrong platform privacy & security\nSmooth Swift performance\nApp Store compliance', 'Enterprise\nFinTech\nLifestyle\nHealth & Fitness\nSaaS', 'UX Concept & Flow\niOS Interface Design\nSwift Implementation\nQA & TestFlight Review\nApp Store Publishing', 'bi-apple', 0, 'iOS App Development | Aarnik Technology', 'Native iOS app development for iPhone and iPad by Aarnik Technology.', 14, 'active'),
-- Marketing (15 - 17)
(15, 3, 'SEO Services', 'seo-services', 'Technical, on-page, and content-driven SEO strategies for sustainable organic visibility.', 'Improve search engine discoverability through structured technical audits, keyword architecture, metadata optimization, and clean performance improvements.', '<p>We focus on ethical, white-hat search engine optimization that improves crawlability, page speed, content relevance, and long-term organic traffic without manipulative shortcuts.</p>', 'Higher organic discoverability\nClean technical site health\nBetter Core Web Vitals\nMeasurable ranking progress', 'Local Businesses\nE-Commerce\nB2B Services\nEdTech\nSaaS', 'Technical & Content Audit\nKeyword & Topic Mapping\nOn-Page Optimization\nPerformance & Schema Fixes\nMonthly Reporting', 'bi-search', 1, 'SEO Services | Aarnik Technology', 'Technical and on-page SEO services to improve organic search visibility.', 15, 'active'),
(16, 3, 'Social Media Marketing', 'social-media-marketing', 'Strategic content planning, audience engagement, and brand consistency across social platforms.', 'Build recognizable digital presence across LinkedIn, Instagram, Facebook, and YouTube with structured content calendars and performance tracking.', '<p>We align creative messaging with clear campaign objectives—helping businesses communicate value, engage relevant audiences, and drive qualified visits to their web properties.</p>', 'Consistent brand voice\nTargeted audience engagement\nStructured content calendar\nActionable campaign insights', 'Retail & D2C\nEducation\nTechnology\nHospitality\nProfessional Services', 'Audience & Channel Audit\nContent Strategy\nCreative Production\nPublishing & Community\nAnalytics & Optimization', 'bi-share', 0, 'Social Media Marketing | Aarnik Technology', 'Social media marketing and brand engagement services by Aarnik Technology.', 16, 'active'),
(17, 3, 'Digital Marketing Services', 'digital-marketing-services', 'Integrated digital campaigns combining search, content, analytics, and conversion optimization.', 'Connect every digital touchpoint into a measurable growth funnel that attracts relevant prospects, nurtures enquiries, and improves conversion rates.', '<p>Our digital marketing approach pairs strategic campaign execution with clean analytics tracking so your team sees what channels generate meaningful business enquiries.</p>', 'Unified multi-channel strategy\nTransparent conversion tracking\nTargeted lead generation\nContinuous campaign refinement', 'All Industries\nB2B & Enterprise\nE-Commerce\nStartups\nEducation', 'Goal & Funnel Definition\nChannel & Asset Setup\nCampaign Execution\nConversion Optimization\nPerformance Reporting', 'bi-bullseye', 1, 'Digital Marketing Services | Aarnik Technology', 'Integrated digital marketing and lead generation services by Aarnik Technology.', 17, 'active');

-- Service Features (for core visibility across all 17)
INSERT IGNORE INTO `service_features` (`service_id`, `title`, `description`, `icon`, `sort_order`) VALUES
(1, 'REST & GraphQL APIs', 'Clean, versioned API contracts with structured validation.', 'bi-plug', 1),
(1, 'Real-Time Capabilities', 'WebSocket support for live notifications and dashboards.', 'bi-lightning-charge', 2),
(1, 'Security Hardening', 'Prepared queries, rate limiting, and secure token auth.', 'bi-shield-check', 3),
(2, 'Modular Architecture', 'Reusable feature modules built for large team collaboration.', 'bi-grid-3x3-gap', 1),
(2, 'Enterprise Forms', 'Complex reactive forms with robust client-side validation.', 'bi-ui-checks', 2),
(3, 'Component Libraries', 'Consistent reusable UI blocks with clean state management.', 'bi-boxes', 1),
(3, 'Performance Tuning', 'Code splitting and optimized rendering pipelines.', 'bi-speedometer2', 2),
(4, 'MVC & Clean Architecture', 'Structured Laravel apps with Eloquent ORM and migrations.', 'bi-diagram-3', 1),
(4, 'Built-in Security', 'CSRF protection, hashed passwords, and RBAC authorization.', 'bi-shield-lock', 2),
(5, 'API & Automation', 'FastAPI, Django, and scheduled background processing.', 'bi-gear-wide-connected', 1),
(5, 'Data Pipelines', 'Structured ingestion, transformation, and reporting scripts.', 'bi-database-gear', 2),
(6, 'Tailored Workflows', 'Custom modules designed around your internal operations.', 'bi-sliders', 1),
(6, 'Third-Party Integration', 'Connect ERPs, payment gateways, CRMs, and external APIs.', 'bi-link-45deg', 2),
(7, 'Predictive Modeling', 'Supervised and unsupervised ML workflows with validation.', 'bi-graph-up', 1),
(7, 'Intelligent Assistants', 'Context-aware chat and document workflow automation.', 'bi-chat-square-text', 2),
(8, 'Security Patching', 'Regular CMS, framework, and dependency updates.', 'bi-shield-plus', 1),
(8, 'Backup & Recovery', 'Scheduled backups and verified rollback procedures.', 'bi-cloud-arrow-up', 2),
(9, 'Payment Gateways', 'Smooth, secure checkout integration and order states.', 'bi-credit-card', 1),
(9, 'Catalog Management', 'Flexible variants, categories, filters, and stock tracking.', 'bi-box-seam', 2),
(10, 'Unified JS Codebase', 'Seamless data flow across MongoDB, Express, React, and Node.', 'bi-arrow-repeat', 1),
(10, 'Cloud Ready', 'Container-friendly APIs prepared for horizontal scaling.', 'bi-cloud', 2),
(11, 'Shared Codebase', 'Deliver web and mobile experiences efficiently.', 'bi-devices', 1),
(11, 'Consistent UX', 'Unified branding and responsive layouts on every screen.', 'bi-aspect-ratio', 2),
(12, 'Single Dart Codebase', 'High-performance Android & iOS builds from one project.', 'bi-code-slash', 1),
(12, 'Fluid UI Widgets', 'Smooth animations and customized branded components.', 'bi-palette', 2),
(13, 'Native Kotlin Build', 'Modern Android architecture with Jetpack best practices.', 'bi-cpu', 1),
(13, 'Offline Resilience', 'Local caching and reliable sync for mobile networks.', 'bi-wifi-off', 2),
(14, 'Native Swift Apps', 'Clean iOS development tailored to Apple design guidelines.', 'bi-phone', 1),
(14, 'Privacy & Auth', 'Keychain, biometric support, and secure API transport.', 'bi-fingerprint', 2),
(15, 'Technical SEO Audit', 'Crawlability, canonical tags, sitemap, and Core Web Vitals.', 'bi-check2-all', 1),
(15, 'On-Page Optimization', 'Semantic structure, metadata, and internal linking.', 'bi-file-earmark-code', 2),
(16, 'Content Calendars', 'Planned social campaigns aligned with brand messaging.', 'bi-calendar-week', 1),
(16, 'Engagement Tracking', 'Monthly metrics on reach, engagement, and referrals.', 'bi-bar-chart', 2),
(17, 'Conversion Tracking', 'Analytics setup for forms, calls, and key milestones.', 'bi-funnel', 1),
(17, 'Multi-Channel Alignment', 'Coordinated SEO, content, social, and landing pages.', 'bi-diagram-2', 2);

-- Service Technologies
INSERT IGNORE INTO `service_technologies` (`service_id`, `name`, `sort_order`) VALUES
(1, 'Node.js', 1), (1, 'Express.js', 2), (1, 'REST API', 3), (1, 'PostgreSQL / MySQL', 4), (1, 'Redis', 5),
(2, 'Angular', 1), (2, 'TypeScript', 2), (2, 'RxJS', 3), (2, 'Bootstrap / Material', 4),
(3, 'React.js', 1), (3, 'JavaScript ES6+', 2), (3, 'Redux / Context', 3), (3, 'REST / GraphQL', 4),
(4, 'PHP 8', 1), (4, 'Laravel', 2), (4, 'MySQL', 3), (4, 'Eloquent ORM', 4), (4, 'Blade', 5),
(5, 'Python 3', 1), (5, 'Django', 2), (5, 'FastAPI', 3), (5, 'PostgreSQL', 4), (5, 'Pandas', 5),
(6, 'PHP / Laravel', 1), (6, 'Python', 2), (6, 'Node.js', 3), (6, 'MySQL', 4), (6, 'REST APIs', 5),
(7, 'Python', 1), (7, 'scikit-learn', 2), (7, 'PyTorch / TensorFlow', 3), (7, 'NLP / LLMs', 4),
(8, 'PHP / MySQL', 1), (8, 'Linux / Apache', 2), (8, 'SSL / Security Headers', 3), (8, 'Git', 4),
(9, 'Laravel / PHP', 1), (9, 'React / Vue', 2), (9, 'MySQL', 3), (9, 'Payment APIs', 4),
(10, 'MongoDB', 1), (10, 'Express.js', 2), (10, 'React.js', 3), (10, 'Node.js', 4),
(11, 'Flutter', 1), (11, 'React Native', 2), (11, 'REST APIs', 3), (11, 'PWA', 4),
(12, 'Flutter', 1), (12, 'Dart', 2), (12, 'Firebase', 3), (12, 'REST APIs', 4),
(13, 'Kotlin', 1), (13, 'Jetpack', 2), (13, 'Room DB', 3), (13, 'Retrofit', 4),
(14, 'Swift', 1), (14, 'SwiftUI / UIKit', 2), (14, 'Core Data', 3), (14, 'URLSession', 4),
(15, 'Search Console', 1), (15, 'GA4', 2), (15, 'Schema.org', 3), (15, 'Lighthouse', 4),
(16, 'Meta Business Suite', 1), (16, 'LinkedIn', 2), (16, 'Instagram', 3), (16, 'YouTube', 4),
(17, 'GA4', 1), (17, 'Google Tag Manager', 2), (17, 'SEO & Content', 3), (17, 'Social Ads', 4);

-- Service FAQs
INSERT IGNORE INTO `service_faqs` (`service_id`, `question`, `answer`, `sort_order`) VALUES
(1, 'Can you integrate Node.js APIs with our existing SQL database?', 'Yes. We design Node.js backends compatible with MySQL, PostgreSQL, and MongoDB depending on your data model.', 1),
(1, 'How do you handle API security?', 'We implement input validation, parameterized queries, rate limiting, proper CORS policies, and secure token handling.', 2),
(3, 'Can React be integrated into an existing backend?', 'Yes. React works seamlessly with PHP, Laravel, Python, Node.js, or any REST/GraphQL backend.', 1),
(4, 'Do you build custom admin panels with Laravel?', 'Yes. We routinely build role-based admin dashboards, reporting modules, and CMS workflows in Laravel.', 1),
(5, 'Do you support both Django and FastAPI?', 'Yes. We recommend Django for full-featured portals and FastAPI for lightweight, high-speed microservices.', 1),
(7, 'Can AI features integrate with our existing software?', 'Yes. We expose AI/ML workflows through secure REST APIs that integrate cleanly with your web or mobile apps.', 1),
(9, 'Will the e-commerce store be mobile responsive?', 'Yes. Every storefront and checkout flow is designed mobile-first and tested across common phone and tablet viewports.', 1),
(12, 'Can one Flutter project target both Android and iOS?', 'Yes. Flutter compiles to native ARM code for both Android and iOS from a single well-structured codebase.', 1),
(15, 'How soon can SEO improvements be evaluated?', 'Technical fixes take effect quickly once re-crawled, while sustainable organic ranking growth builds steadily over several months.', 1);

-- 8. INTERNSHIP CATEGORIES & 9 PROGRAMS
INSERT IGNORE INTO `internship_categories` (`id`, `name`, `slug`, `description`, `sort_order`, `status`) VALUES
(1, 'Academic & Semester Internships', 'academic-semester', 'Credit-bearing semester internships for Diploma, UG, and PG IT students.', 1, 'active'),
(2, 'Seasonal Training Programs', 'seasonal-training', 'Focused winter and summer practical skill-building programs.', 2, 'active'),
(3, 'Final Year Project Training', 'final-year-project', 'Guided end-to-end live project development and documentation.', 3, 'active');

INSERT IGNORE INTO `internships` (`id`, `category_id`, `title`, `slug`, `short_description`, `overview`, `eligibility`, `duration`, `technology_domain`, `training_mode`, `learning_outcomes`, `training_features`, `is_featured`, `sort_order`, `status`) VALUES
(1, 1, 'NEP 120 Hour Internship', 'nep-120-hour-internship', 'Structured 120-hour practical internship aligned with NEP academic requirements.', 'Designed to help students fulfill the NEP 120-hour internship requirement with real hands-on coding assignments, guided mentorship, and project evaluation.', 'Diploma, BE, BTech, BCA, BSc IT, BBA, MBA, MCA, MSc IT', '120 Hours', 'Python, Django, PHP, Laravel, React.js, Node.js, MERN Stack, Flutter, AI & ML, Data Science, Data Analytics, Cybersecurity', 'Online & Offline', 'Core technology fundamentals\nHands-on mini project implementation\nCode review and debugging practice\nStructured presentation & report readiness', 'Online and Offline Training\nHands-on Practical Training\nLive Project Work\nExpert Industry Mentorship\nSkill-Based Training\nInternship Letter\nCompletion Certificate', 1, 1, 'active'),
(2, 1, 'Diploma Last Semester Internship', 'diploma-last-semester-internship', 'Practical final-semester industrial training for Diploma engineering and IT students.', 'Build real-world web or mobile applications under mentor supervision while completing academic project documentation.', 'Diploma (Final Semester)', '3 Months / 6 Months', 'PHP, Laravel, Python, Django, React.js, Flutter, Data Analytics', 'Online & Offline', 'End-to-end application lifecycle\nDatabase schema design\nResponsive UI implementation\nDeployment fundamentals', 'Online and Offline Training\nHands-on Practical Training\nLive Project Work\nExpert Industry Mentorship\nSkill-Based Training\nInternship Letter\nCompletion Certificate', 1, 2, 'active'),
(3, 1, 'BTech Last Semester Internship', 'btech-last-semester-internship', 'Industry-aligned final semester internship for BE/BTech Computer & IT students.', 'Work on production-style architectures, Git workflows, API integrations, testing, and deployment to bridge the gap between campus and industry.', 'BE / BTech (Final Semester)', '6 Months', 'Python, Django, React.js, Node.js, MERN Stack, Flutter, AI & ML, Data Science, Cybersecurity', 'Online & Offline', 'Modular full-stack engineering\nAPI design and security practices\nVersion control with Git\nTesting and deployment readiness', 'Online and Offline Training\nHands-on Practical Training\nLive Project Work\nExpert Industry Mentorship\nSkill-Based Training\nInternship Letter\nCompletion Certificate', 1, 3, 'active'),
(4, 1, 'BCA Internship', 'bca-internship', 'Skill-based software development internship tailored for BCA students.', 'Strengthen programming, database, and web development fundamentals through practical guided modules and a portfolio-ready project.', 'BCA', '120 Hours / 3 Months / 6 Months', 'PHP, Laravel, Python, Django, React.js, MERN Stack, Flutter, Data Analytics', 'Online & Offline', 'Clean frontend and backend coding\nSQL database CRUD operations\nForm validation and security basics\nPortfolio project delivery', 'Online and Offline Training\nHands-on Practical Training\nLive Project Work\nExpert Industry Mentorship\nSkill-Based Training\nInternship Letter\nCompletion Certificate', 1, 4, 'active'),
(5, 1, 'MCA Last Semester Internship', 'mca-last-semester-internship', 'Comprehensive final-semester project internship for MCA students.', 'Deep dive into scalable system design, backend APIs, automated testing, and real-world software engineering workflows.', 'MCA (Final Semester)', '6 Months', 'Python, Django, Node.js, React.js, MERN Stack, Laravel, AI & ML, Data Science, Cybersecurity', 'Online & Offline', 'System architecture & normalization\nSecure authentication & RBAC\nAPI integration & optimization\nProduction documentation & viva prep', 'Online and Offline Training\nHands-on Practical Training\nLive Project Work\nExpert Industry Mentorship\nSkill-Based Training\nInternship Letter\nCompletion Certificate', 1, 5, 'active'),
(6, 1, 'MSc IT Internship', 'msc-it-internship', 'Practical enterprise application and data engineering internship for MSc IT students.', 'Combine software engineering discipline with modern frameworks, analytics, or AI/ML workflows in a mentored training environment.', 'MSc IT', '3 Months / 6 Months', 'Python, Django, Laravel, MERN Stack, Flutter, AI & ML, Data Science, Data Analytics, Cybersecurity', 'Online & Offline', 'Structured application development\nData modeling & querying\nAutomated QA mindset\nTechnical reporting skills', 'Online and Offline Training\nHands-on Practical Training\nLive Project Work\nExpert Industry Mentorship\nSkill-Based Training\nInternship Letter\nCompletion Certificate', 0, 6, 'active'),
(7, 2, 'Winter Internship', 'winter-internship', 'Short-term intensive winter training focused on practical coding skills.', 'Use your winter break to master a modern technology track through daily hands-on labs and a guided mini-project.', 'Diploma, BE, BTech, BCA, BSc IT, MCA, MSc IT', '120 Hours / 3 Months', 'Python, Django, PHP, Laravel, React.js, Flutter, AI & ML, Cybersecurity', 'Online & Offline', 'Focused technology immersion\nDaily practical lab exercises\nMini project completion\nCertificate of completion', 'Online and Offline Training\nHands-on Practical Training\nLive Project Work\nExpert Industry Mentorship\nSkill-Based Training\nInternship Letter\nCompletion Certificate', 0, 7, 'active'),
(8, 2, 'Summer Internship', 'summer-internship', 'Intensive summer industrial training program with live project exposure.', 'Accelerate your technical foundation during the summer term with structured mentorship, practical assignments, and portfolio building.', 'Diploma, BE, BTech, BCA, BSc IT, BBA, MBA, MCA, MSc IT', '120 Hours / 3 Months', 'Python, Django, PHP, Laravel, React.js, Node.js, MERN Stack, Flutter, Data Analytics', 'Online & Offline', 'Hands-on framework mastery\nReal-world problem solving\nTeam collaboration workflow\nVerified project submission', 'Online and Offline Training\nHands-on Practical Training\nLive Project Work\nExpert Industry Mentorship\nSkill-Based Training\nInternship Letter\nCompletion Certificate', 0, 8, 'active'),
(9, 3, 'Final Year Project Training and Internship', 'final-year-project-training-and-internship', 'End-to-end mentorship for final-year academic projects from design to deployment.', 'From topic selection and database design to coding, testing, and viva preparation, our mentors guide your final-year software project.', 'Diploma, BE, BTech, BCA, BSc IT, MCA, MSc IT', '3 Months / 6 Months', 'Python, Django, PHP, Laravel, React.js, Node.js, MERN Stack, Flutter, AI & ML, Data Science, Data Analytics, Cybersecurity', 'Online & Offline', 'Requirement & UML planning\nFull-stack implementation\nSecurity & functional testing\nDocumentation & demo readiness', 'Online and Offline Training\nHands-on Practical Training\nLive Project Work\nExpert Industry Mentorship\nSkill-Based Training\nInternship Letter\nCompletion Certificate', 1, 9, 'active');

-- 9. SAMPLE PRODUCTS (CLEARLY LABELED DEMO)
INSERT IGNORE INTO `product_categories` (`id`, `name`, `slug`, `sort_order`, `status`) VALUES
(1, 'Business Management', 'business-management', 1, 'active'),
(2, 'Education & Training', 'education-training', 2, 'active');

INSERT IGNORE INTO `products` (`id`, `category_id`, `name`, `slug`, `short_description`, `overview`, `features`, `benefits`, `technology_stack`, `is_demo`, `is_featured`, `sort_order`, `status`) VALUES
(1, 1, 'Aarnik CRM Suite [Demo]', 'aarnik-crm-suite-demo', 'Demonstration lead, pipeline, and customer follow-up management web platform.', '<p><strong>Demonstration Product:</strong> A modular CRM interface showcasing enquiry tracking, status pipelines, follow-up reminders, and role-based dashboards. Replace or customize this record in Admin Panel &rarr; Product Management.</p>', 'Lead & enquiry pipeline tracking\nRole-based user access\nFollow-up reminders & internal notes\nCSV export & dashboard charts', 'Centralized enquiry visibility\nFaster team response cycles\nSimple browser-based access', 'PHP 8, MySQL, Bootstrap 5, JavaScript', 1, 1, 1, 'active'),
(2, 2, 'Campus Internship Portal [Demo]', 'campus-internship-portal-demo', 'Demonstration training portal for batch schedules, applications, and certificates.', '<p><strong>Demonstration Product:</strong> Illustrates how institutes or training centers can manage internship tracks, student applications, mentor assignments, and completion tracking.</p>', 'Online application intake\nBatch & domain tracking\nStatus management workflow\nDocument upload & admin review', 'Paperless admissions workflow\nOrganized trainee records\nFast administrative reporting', 'PHP 8, Laravel / PDO, MySQL, Bootstrap 5', 1, 1, 2, 'active');

-- 10. SAMPLE PORTFOLIO PROJECTS (CLEARLY LABELED DEMO)
INSERT IGNORE INTO `portfolio_categories` (`id`, `name`, `slug`, `sort_order`, `status`) VALUES
(1, 'Web Applications', 'web-applications', 1, 'active'),
(2, 'Mobile Apps', 'mobile-apps', 2, 'active'),
(3, 'AI & Data', 'ai-data', 3, 'active');

INSERT IGNORE INTO `portfolio_projects` (`id`, `category_id`, `title`, `slug`, `short_description`, `overview`, `requirements`, `implemented_features`, `outcomes`, `technology_stack`, `is_demo`, `is_featured`, `sort_order`, `status`) VALUES
(1, 1, 'B2B Inventory & Order Portal [Demo]', 'b2b-inventory-order-portal-demo', 'Demonstration responsive web portal for catalog browsing, stock tracking, and order workflows.', '<p><strong>Demonstration Project:</strong> Created to illustrate Aarnik Technology''s approach to modular web engineering. No real client affiliation is implied.</p>', 'Role-based buyer and admin dashboards\nReal-time stock visibility\nFilterable product catalog', 'Normalized MySQL schema\nSecure PDO backend with CSRF protection\nResponsive Bootstrap 5 interface\nOrder status workflow & CSV export', 'Demonstrates clean MVC separation, fast query indexing, and mobile-first usability.', 'PHP 8, MySQL, Bootstrap 5, AJAX', 1, 1, 1, 'active'),
(2, 2, 'Field Service Companion App [Demo]', 'field-service-companion-app-demo', 'Demonstration cross-platform mobile interface for ticket updates and task checklists.', '<p><strong>Demonstration Project:</strong> Sample mobile application concept for field technicians managing daily service assignments.</p>', 'Offline-friendly task view\nStatus updates and photo notes\nPush notification hooks', 'Clean Flutter UI components\nREST API synchronization pattern\nRole-aware task queue', 'Demonstrates consistent cross-platform UX across Android and iOS screen sizes.', 'Flutter, Dart, REST API, MySQL', 1, 1, 2, 'active'),
(3, 3, 'Analytics & Enquiry Dashboard [Demo]', 'analytics-enquiry-dashboard-demo', 'Demonstration reporting dashboard tracking monthly enquiries and status funnels.', '<p><strong>Demonstration Project:</strong> Illustrates interactive Chart.js visualizations connected directly to relational SQL aggregates.</p>', 'Date-range filtering\nCategory & status breakdowns\nExportable summary views', 'Interactive line and doughnut charts\nServer-side SQL aggregation\nResponsive card layout', 'Showcases transparent, real-time operational reporting without static mock figures.', 'Python / PHP, MySQL, Chart.js', 1, 1, 3, 'active');

-- 11. BLOG CATEGORIES, TAGS & ARTICLES
INSERT IGNORE INTO `blog_categories` (`id`, `name`, `slug`, `description`, `sort_order`, `status`) VALUES
(1, 'Web Engineering', 'web-engineering', 'Articles on modern backend, frontend, and full-stack development.', 1, 'active'),
(2, 'Mobile Development', 'mobile-development', 'Guides for Flutter, Android, and iOS engineering.', 2, 'active'),
(3, 'Career & Internships', 'career-internships', 'Practical guidance for students and aspiring engineers.', 3, 'active');

INSERT IGNORE INTO `blog_tags` (`id`, `name`, `slug`) VALUES
(1, 'PHP', 'php'), (2, 'MySQL', 'mysql'), (3, 'Security', 'security'), (4, 'Flutter', 'flutter'), (5, 'Internship', 'internship');

INSERT IGNORE INTO `blogs` (`id`, `category_id`, `title`, `slug`, `author_name`, `short_description`, `content`, `published_at`, `is_featured`, `status`) VALUES
(1, 1, 'Practical Security Basics for PHP & MySQL Web Applications', 'practical-security-basics-php-mysql', 'Aarnik Engineering Team', 'A concise checklist covering prepared statements, CSRF tokens, password hashing, safe uploads, and output escaping.', '<p>Building dependable PHP applications requires treating security as part of everyday architecture rather than an afterthought.</p><h3>1. Always Use Prepared Statements</h3><p>Parameterize every query with PDO so untrusted input is never concatenated into SQL strings.</p><h3>2. Escape Output by Default</h3><p>Use <code>htmlspecialchars()</code> with <code>ENT_QUOTES</code> whenever rendering database or user-supplied values in HTML templates.</p><h3>3. Protect State-Changing Forms with CSRF Tokens</h3><p>Verify a session-bound random token on every POST request using <code>hash_equals()</code>.</p><h3>4. Hash Passwords Properly</h3><p>Store passwords exclusively with <code>password_hash()</code> and verify with <code>password_verify()</code>.</p><h3>5. Lock Down File Uploads</h3><p>Validate MIME types using <code>finfo</code>, whitelist extensions, generate random filenames, disable PHP execution in upload folders, and keep private resumes outside the public web root.</p>', '2026-12-01', 1, 'published'),
(2, 2, 'Choosing Between Flutter, Native Android, and Native iOS', 'choosing-between-flutter-android-ios', 'Aarnik Mobile Team', 'How product teams decide between cross-platform velocity and platform-specific native engineering.', '<p>Selecting the right mobile stack depends on your budget, release timeline, hardware integration needs, and team experience.</p><h3>When Flutter Shines</h3><p>Flutter is a strong choice when you need consistent branded UI across both Android and iOS from a single codebase with fast iteration cycles.</p><h3>When Native Kotlin or Swift Fits Best</h3><p>Choose native development when deep OS-level APIs, specialized hardware drivers, or maximum platform-specific fidelity are core requirements.</p>', '2026-12-08', 1, 'published'),
(3, 3, 'How to Get the Most Out of Your Final-Year IT Internship', 'maximize-final-year-it-internship', 'Aarnik Training Team', 'Practical habits—from clean Git commits to real debugging—that turn an academic internship into genuine career readiness.', '<p>A final-year internship is your bridge from classroom theory to production engineering.</p><ul><li><strong>Master Fundamentals First:</strong> Strong SQL, HTTP, Git, and debugging skills transfer across every framework.</li><li><strong>Build One Complete Feature End-to-End:</strong> Database schema, validation, API/controller, UI, and testing.</li><li><strong>Document Your Architecture:</strong> Clear README notes and clean code structure stand out during technical interviews.</li></ul>', '2026-12-15', 1, 'published');

INSERT IGNORE INTO `blog_tag_map` (`blog_id`, `tag_id`) VALUES
(1, 1), (1, 2), (1, 3), (2, 4), (3, 5);

-- 12. TECHNOLOGIES
INSERT IGNORE INTO `technologies` (`category`, `name`, `icon`, `description`, `sort_order`, `status`) VALUES
('Backend', 'PHP 8', 'bi-filetype-php', 'Modern server-side web engineering.', 1, 'active'),
('Backend', 'Laravel', 'bi-braces', 'Structured MVC PHP framework.', 2, 'active'),
('Backend', 'Python', 'bi-filetype-py', 'Backend APIs, automation, and AI.', 3, 'active'),
('Backend', 'Django', 'bi-layers', 'Batteries-included Python web framework.', 4, 'active'),
('Backend', 'Node.js', 'bi-hdd-stack', 'Event-driven JavaScript backend runtime.', 5, 'active'),
('Frontend', 'React.js', 'bi-filetype-jsx', 'Component-driven interactive UIs.', 6, 'active'),
('Frontend', 'Angular', 'bi-hexagon', 'Enterprise TypeScript SPA framework.', 7, 'active'),
('Frontend', 'Bootstrap 5', 'bi-bootstrap', 'Responsive grid & UI system.', 8, 'active'),
('Mobile', 'Flutter', 'bi-phone-flip', 'Cross-platform mobile apps.', 9, 'active'),
('Mobile', 'Android (Kotlin)', 'bi-android2', 'Native Android development.', 10, 'active'),
('Mobile', 'iOS (Swift)', 'bi-apple', 'Native iOS development.', 11, 'active'),
('Database', 'MySQL', 'bi-database', 'Normalized relational database.', 12, 'active'),
('Database', 'PostgreSQL', 'bi-database-check', 'Advanced relational data storage.', 13, 'active'),
('Database', 'MongoDB', 'bi-diagram-3', 'Flexible document database.', 14, 'active'),
('AI & Data', 'Machine Learning', 'bi-robot', 'Applied ML models & analytics.', 15, 'active'),
('AI & Data', 'Data Analytics', 'bi-bar-chart-line', 'Business reporting & insights.', 16, 'active');

-- 13. INFRASTRUCTURE, ENGAGEMENT MODELS, CLIENTS, TESTIMONIALS, TEAM, GALLERY, APPS
INSERT IGNORE INTO `infrastructure` (`title`, `category`, `description`, `icon`, `sort_order`, `status`) VALUES
('Development Workstations & Labs', 'Workspace', 'Modern collaborative workstations equipped for full-stack web, mobile, and AI/ML development workflows.', 'bi-pc-display', 1, 'active'),
('Version Control & CI Workflow', 'Engineering', 'Structured Git repositories, branching standards, code reviews, and repeatable deployment checklists.', 'bi-git', 2, 'active'),
('Security & Data Protection', 'Security', 'Environment-isolated configs, role-based access controls, regular backups, and secure upload handling.', 'bi-shield-check', 3, 'active'),
('Training & Mentorship Rooms', 'Training', 'Dedicated spaces for interactive workshops, code walkthroughs, and final-year internship mentorship.', 'bi-easel', 4, 'active');

INSERT IGNORE INTO `engagement_models` (`title`, `slug`, `subtitle`, `description`, `features`, `best_for`, `icon`, `sort_order`, `status`) VALUES
('Fixed Scope Project', 'fixed-scope-project', 'Clear deliverables, timeline, and budget upfront', 'Ideal when requirements and project milestones are clearly defined before development begins.', 'Detailed scope document\nMilestone-based progress reviews\nPredictable budget and schedule\nStructured handover & QA', 'Small to medium web apps, portals, and defined MVPs', 'bi-clipboard-check', 1, 'active'),
('Dedicated Team', 'dedicated-team', 'Extended engineering capacity aligned to your roadmap', 'Work directly with dedicated developers integrated into your daily standups, task boards, and release cycles.', 'Direct communication with engineers\nFlexible sprint prioritization\nLong-term product continuity\nRegular progress reporting', 'Ongoing SaaS products and enterprise platforms', 'bi-people', 2, 'active'),
('Time & Material', 'time-and-material', 'Adaptive development for evolving requirements', 'Pay for actual engineering effort as your product evolves through discovery, prototyping, and iterative feedback.', 'Agile sprint flexibility\nTransparent effort logs\nEasy scope refinement\nIdeal for R&D and AI exploration', 'Early-stage products and dynamic feature roadmaps', 'bi-clock-history', 3, 'active');

INSERT IGNORE INTO `clients` (`name`, `industry`, `description`, `is_demo`, `sort_order`, `status`) VALUES
('Demo Partner A [Replace in Admin]', 'Manufacturing', 'Placeholder client entry. Update with verified partner details.', 1, 1, 'active'),
('Demo Partner B [Replace in Admin]', 'Education', 'Placeholder client entry. Update with verified partner details.', 1, 2, 'active'),
('Demo Partner C [Replace in Admin]', 'Retail & E-Commerce', 'Placeholder client entry. Update with verified partner details.', 1, 3, 'active'),
('Demo Partner D [Replace in Admin]', 'Healthcare', 'Placeholder client entry. Update with verified partner details.', 1, 4, 'active');

INSERT IGNORE INTO `testimonials` (`author_name`, `role_company`, `quote`, `rating`, `is_demo`, `sort_order`, `status`) VALUES
('Demo Feedback Entry', 'Replace via Admin Panel', 'Placeholder testimonial demonstrating the approved feedback layout. Replace this with verified client or trainee testimonials before public launch.', NULL, 1, 1, 'approved'),
('Sample Trainee Review', 'Internship Program [Demo]', 'Placeholder trainee note showing how internship feedback appears once approved by an administrator.', NULL, 1, 2, 'approved');

INSERT IGNORE INTO `team_members` (`name`, `designation`, `department`, `bio`, `is_demo`, `sort_order`, `status`) VALUES
('Leadership Member [Demo]', 'Managing Director / CEO', 'Leadership', 'Placeholder profile. Replace with actual leadership name, photo, and bio in Admin Panel.', 1, 1, 'active'),
('Engineering Lead [Demo]', 'Lead Full-Stack Developer', 'Engineering', 'Placeholder profile for web and backend architecture leadership.', 1, 2, 'active'),
('Mobile Lead [Demo]', 'Mobile App Architect', 'Mobile', 'Placeholder profile for Flutter, Android, and iOS delivery.', 1, 3, 'active'),
('Training Mentor [Demo]', 'Technical Trainer & Mentor', 'Training', 'Placeholder profile for industrial training and internship mentorship.', 1, 4, 'active');

INSERT IGNORE INTO `company_gallery` (`title`, `category`, `caption`, `event_date`, `is_demo`, `sort_order`, `status`) VALUES
('Tech Workshop Session [Demo]', 'Workshops', 'Placeholder gallery item showcasing technical workshops and knowledge sharing.', '2026-10-15', 1, 1, 'active'),
('Internship Orientation [Demo]', 'Training', 'Placeholder gallery item representing student orientation and onboarding.', '2026-11-05', 1, 2, 'active'),
('Team Collaboration Day [Demo]', 'Culture', 'Placeholder gallery item for team culture highlights.', '2026-11-20', 1, 3, 'active');

INSERT IGNORE INTO `company_apps` (`name`, `platform`, `category`, `short_description`, `is_demo`, `sort_order`, `status`) VALUES
('Aarnik Task Tracker [Demo]', 'Android / Web', 'Productivity', 'Demonstration productivity app concept for internal task checklists and team updates.', 1, 1, 'active'),
('Aarnik Learn Companion [Demo]', 'Android / iOS', 'Education', 'Demonstration companion app concept for internship schedules and learning resources.', 1, 2, 'active');

-- 14. SAMPLE CAREER OPPORTUNITIES
INSERT IGNORE INTO `jobs` (`id`, `title`, `slug`, `department`, `location`, `employment_type`, `experience`, `description`, `required_skills`, `responsibilities`, `deadline`, `sort_order`, `status`) VALUES
(1, 'PHP / Laravel Developer', 'php-laravel-developer', 'Web Development', 'Ahmedabad, India', 'Full-Time', '1 - 3 Years', '<p>We are looking for a motivated PHP / Laravel developer to build secure web applications, APIs, and CMS platforms using clean coding practices.</p>', 'PHP 8.x, Laravel, MySQL, PDO, HTML5, CSS3, JavaScript, Bootstrap 5, Git', 'Develop and maintain scalable web modules\nWrite secure prepared SQL queries\nCollaborate with UI/UX designers and QA\nOptimize database queries and page speed', '2027-03-31', 1, 'active'),
(2, 'Flutter Mobile App Developer', 'flutter-mobile-app-developer', 'Mobile Development', 'Ahmedabad, India', 'Full-Time', '1 - 3 Years', '<p>Join our mobile team to build smooth, responsive Android and iOS applications using Flutter and modern state management.</p>', 'Flutter, Dart, REST APIs, Git, Firebase, Provider / Bloc', 'Implement pixel-accurate mobile interfaces\nIntegrate REST APIs and offline caching\nPerform multi-device testing and debugging\nPrepare release builds for Play Store / App Store', '2027-03-31', 2, 'active'),
(3, 'Python / AI-ML Intern & Trainee Engineer', 'python-ai-ml-trainee', 'AI & Data', 'Ahmedabad, India', 'Full-Time / Internship', '0 - 1 Year', '<p>An opportunity for strong Python enthusiasts to contribute to automation scripts, backend APIs, and applied ML prototypes.</p>', 'Python 3, SQL, FastAPI or Django, Basic ML concepts, Git', 'Assist in data cleaning and prototyping\nBuild clean API wrappers for backend tasks\nDocument experiments and test results\nLearn production engineering standards', '2027-03-31', 3, 'active');

-- 15. NAVIGATION ITEMS (Header & Footer)
INSERT IGNORE INTO `navigation_items` (`id`, `location`, `label`, `url`, `icon`, `is_dynamic`, `sort_order`, `status`) VALUES
(1, 'header', 'Home', '/', NULL, 0, 1, 'active'),
(2, 'header', 'About Us', '/about', NULL, 0, 2, 'active'),
(3, 'header', 'Services', '/services', NULL, 1, 3, 'active'),
(4, 'header', 'Internship', '/internship-list', NULL, 1, 4, 'active'),
(5, 'header', 'Products', '/products', NULL, 0, 5, 'active'),
(6, 'header', 'Portfolio', '/portfolio', NULL, 0, 6, 'active'),
(7, 'header', 'Blogs', '/blogs', NULL, 0, 7, 'active'),
(8, 'header', 'Careers', '/careers', NULL, 0, 8, 'active'),
(9, 'header', 'Contact Us', '/contact', NULL, 0, 9, 'active'),
(10, 'footer_company', 'About Us', '/about', NULL, 0, 1, 'active'),
(11, 'footer_company', 'CEO Message', '/ceo', NULL, 0, 2, 'active'),
(12, 'footer_company', 'Infrastructure', '/infrastructure', NULL, 0, 3, 'active'),
(13, 'footer_company', 'Engagement Model', '/engagement-model', NULL, 0, 4, 'active'),
(14, 'footer_company', 'Our Team', '/team', NULL, 0, 5, 'active'),
(15, 'footer_company', 'Life at Aarnik Technology', '/life-at-aarnik-technology', NULL, 0, 6, 'active'),
(16, 'footer_quick', 'Internship Programs', '/internship-list', NULL, 0, 1, 'active'),
(17, 'footer_quick', 'Internship in Ahmedabad', '/internship-in-ahmedabad', NULL, 0, 2, 'active'),
(18, 'footer_quick', 'Products', '/products', NULL, 0, 3, 'active'),
(19, 'footer_quick', 'Portfolio', '/portfolio', NULL, 0, 4, 'active'),
(20, 'footer_quick', 'Our Clients', '/our-clients', NULL, 0, 5, 'active'),
(21, 'footer_quick', 'Tools & Technologies', '/tool-technologies', NULL, 0, 6, 'active'),
(22, 'footer_quick', 'Testimonials', '/testimonials', NULL, 0, 7, 'active'),
(23, 'footer_quick', 'Our Apps', '/our-apps', NULL, 0, 8, 'active'),
(24, 'footer_quick', 'Blogs', '/blogs', NULL, 0, 9, 'active'),
(25, 'footer_quick', 'Careers', '/careers', NULL, 0, 10, 'active'),
(26, 'footer_legal', 'Privacy Policy', '/privacy-policy', NULL, 0, 1, 'active'),
(27, 'footer_legal', 'Terms & Conditions', '/terms-and-conditions', NULL, 0, 2, 'active');

-- 16. SEO METADATA
INSERT IGNORE INTO `seo_metadata` (`page_key`, `page_label`, `meta_title`, `meta_description`, `robots`) VALUES
('home', 'Homepage', 'Aarnik Technology | Web, Mobile, AI/ML & IT Training Company', 'Aarnik Technology builds secure web applications, mobile apps, AI/ML solutions, digital marketing strategies, and practical industrial internships.', 'index,follow'),
('about', 'About Us', 'About Us | Aarnik Technology', 'Learn about Aarnik Technology, our mission, vision, core values, and engineering philosophy.', 'index,follow'),
('ceo', 'CEO Message', 'CEO Message | Aarnik Technology', 'Leadership message from Aarnik Technology on quality engineering and long-term partnership.', 'index,follow'),
('services', 'Services', 'IT Services | Web, Mobile & Digital Marketing | Aarnik Technology', 'Explore our complete catalogue of 17 web development, mobile app development, and digital marketing services.', 'index,follow'),
('internship-list', 'Internship List', 'Internship & Industrial Training Programs | Aarnik Technology', 'Explore NEP 120-hour, semester, summer, winter, and final-year IT internships in Python, Laravel, React, Node.js, MERN, Flutter, AI/ML, and Cybersecurity.', 'index,follow'),
('internship-in-ahmedabad', 'Internship in Ahmedabad', 'IT Internship in Ahmedabad | Aarnik Technology', 'Practical online and offline IT internships and final-year project training in Ahmedabad.', 'index,follow'),
('products', 'Products', 'Software Products | Aarnik Technology', 'Explore software solutions and demonstration products by Aarnik Technology.', 'index,follow'),
('portfolio', 'Portfolio', 'Portfolio & Showcase | Aarnik Technology', 'Explore demonstration web, mobile, and analytics projects engineered by Aarnik Technology.', 'index,follow'),
('blogs', 'Blogs', 'Blogs & Technical Insights | Aarnik Technology', 'Read practical articles on web development, mobile apps, security, and IT careers.', 'index,follow'),
('infrastructure', 'Infrastructure', 'Infrastructure | Aarnik Technology', 'Overview of our engineering environment, security practices, and training facilities.', 'index,follow'),
('engagement-model', 'Engagement Model', 'Engagement Models | Aarnik Technology', 'Flexible fixed-scope, dedicated team, and time & material engagement models.', 'index,follow'),
('our-clients', 'Our Clients', 'Our Clients | Aarnik Technology', 'Organizations and industries served by Aarnik Technology.', 'index,follow'),
('tool-technologies', 'Tools & Technologies', 'Tools & Technologies | Aarnik Technology', 'Modern programming languages, frameworks, mobile platforms, and databases we work with.', 'index,follow'),
('testimonials', 'Testimonials', 'Testimonials | Aarnik Technology', 'Approved feedback from clients and internship participants.', 'index,follow'),
('team', 'Our Team', 'Our Team | Aarnik Technology', 'Meet the engineers, architects, and mentors behind Aarnik Technology.', 'index,follow'),
('life-at-aarnik-technology', 'Life at Aarnik Technology', 'Life at Aarnik Technology | Culture & Gallery', 'Explore workshops, training moments, and team culture at Aarnik Technology.', 'index,follow'),
('our-apps', 'Our Apps', 'Our Apps | Aarnik Technology', 'Mobile applications and demonstration apps by Aarnik Technology.', 'index,follow'),
('careers', 'Careers', 'Careers & Open Positions | Aarnik Technology', 'Explore open engineering and internship opportunities at Aarnik Technology.', 'index,follow'),
('contact', 'Contact Us', 'Contact Us & Get a Quote | Aarnik Technology', 'Reach Aarnik Technology for web, mobile, AI/ML, digital marketing, or internship enquiries.', 'index,follow');
