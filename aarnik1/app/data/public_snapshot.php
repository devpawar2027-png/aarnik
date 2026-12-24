<?php
declare(strict_types=1);

/**
 * Persistent Public-Only Fallback Snapshot for Aarnik Technology.
 *
 * Used automatically when MySQL is unavailable (e.g., on Vercel when local
 * XAMPP MySQL is offline). Contains ONLY verified public content from
 * database/seed.sql and database/migrations/001_redesign_upgrade.sql.
 *
 * SECURITY: Never store admin credentials, private enquiries, resumes,
 * applicant records, or database passwords in this file.
 */
return [
    'settings' => [
        'site_name' => 'Aarnik Technology',
        'site_tagline' => 'Engineering Reliable Digital Solutions for Growing Businesses',
        'site_description' => 'Aarnik Technology is an IT solutions and software development company delivering web applications, mobile apps, digital marketing, and practical industry internships.',
        'contact_email' => 'info@aarniktechnology.com',
        'contact_phone' => '+91 9586248516',
        'contact_whatsapp' => '+91 9586248516',
        'contact_address' => 'K8 Shree Krishna Center, Navrangpura, Ahmedabad, Gujarat 380009',
        'office_hours' => 'Mon - Sat: 10:00 AM - 7:00 PM IST',
        'brand_blue' => '#2C4E84',
        'brand_red' => '#ED3237',
        'social_linkedin' => 'https://www.linkedin.com/company/aarnik-technology',
        'social_facebook' => 'https://www.facebook.com/aarniktechnology',
        'social_instagram' => 'https://www.instagram.com/aarniktechnology',
        'social_twitter' => 'https://twitter.com/aarniktech',
        'social_youtube' => '',
        'footer_about' => 'Aarnik Technology builds scalable web applications, mobile experiences, and data-driven marketing systems while mentoring emerging IT talent through structured industrial training.',
        'copyright_text' => 'Aarnik Technology. All rights reserved.',
        'website_url' => 'https://www.aarniktechnology.com/',
        'country' => 'India',
        'google_maps_url' => 'https://www.google.com/maps/search/?api=1&query=K8+Shree+Krishna+Center+Navrangpura+Ahmedabad+Gujarat+380009',
        'whatsapp_default_message' => 'Hello Aarnik Technology, I would like to enquire about your services.',
        'support_status_label' => 'Send us an enquiry — we respond during business hours.',
        'nav_internship_label' => 'Internship',
        'nav_training_label' => 'Training',
    ],
    'homepage_sections' => [
        'hero' => [
            'section_key' => 'hero',
            'title' => 'Modern Software, Web & Mobile Solutions Built for Scale',
            'subtitle' => 'Welcome to Aarnik Technology',
            'content' => 'We partner with businesses to design, engineer, and maintain dependable web platforms, mobile applications, AI solutions, and digital growth strategies.',
            'cta_label' => 'Explore Services',
            'cta_url' => '/services',
            'secondary_cta_label' => 'Get a Quote',
            'secondary_cta_url' => '/contact?type=quote',
            'sort_order' => 1,
            'status' => 'active',
        ],
        'about' => [
            'section_key' => 'about',
            'title' => 'Technology That Aligns With Your Business Goals',
            'subtitle' => 'About Aarnik Technology',
            'content' => 'Aarnik Technology combines clean engineering practices, modern frameworks, and transparent communication to deliver maintainable software products. From custom web applications and mobile solutions to practical industrial training, we focus on measurable quality and long-term partnership.',
            'cta_label' => 'Read More About Us',
            'cta_url' => '/about',
            'secondary_cta_label' => 'CEO Message',
            'secondary_cta_url' => '/ceo',
            'sort_order' => 2,
            'status' => 'active',
        ],
        'services' => [
            'section_key' => 'services',
            'title' => 'End-to-End IT Services & Engineering Expertise',
            'subtitle' => 'Our Services',
            'content' => 'Explore our complete catalogue of web development, mobile app development, and digital marketing services tailored for modern enterprises.',
            'cta_label' => 'View All Services',
            'cta_url' => '/services',
            'secondary_cta_label' => null,
            'secondary_cta_url' => null,
            'sort_order' => 3,
            'status' => 'active',
        ],
        'technologies' => [
            'section_key' => 'technologies',
            'title' => 'Technologies & Platforms We Work With',
            'subtitle' => 'Tools & Stack',
            'content' => 'We select proven, maintainable technologies suited to your product architecture, performance requirements, and team workflow.',
            'cta_label' => 'Explore Tech Stack',
            'cta_url' => '/tool-technologies',
            'secondary_cta_label' => null,
            'secondary_cta_url' => null,
            'sort_order' => 4,
            'status' => 'active',
        ],
        'internships' => [
            'section_key' => 'internships',
            'title' => 'Industrial Training & Internship Programs',
            'subtitle' => 'Skill-Based Learning',
            'content' => 'Structured online and offline internship programs designed for Diploma, BTech, BCA, BSc IT, MCA, and MSc IT students with hands-on mentorship and live project experience.',
            'cta_label' => 'Browse Internships',
            'cta_url' => '/internship-list',
            'secondary_cta_label' => 'Internship in Ahmedabad',
            'secondary_cta_url' => '/internship-in-ahmedabad',
            'sort_order' => 5,
            'status' => 'active',
        ],
        'why_choose_us' => [
            'section_key' => 'why_choose_us',
            'title' => 'Why Organizations Choose Aarnik Technology',
            'subtitle' => 'Our Capabilities',
            'content' => 'Clear engineering standards, structured delivery milestones, responsive support, and security-first development across every engagement.',
            'cta_label' => 'View Engagement Models',
            'cta_url' => '/engagement-model',
            'secondary_cta_label' => null,
            'secondary_cta_url' => null,
            'sort_order' => 6,
            'status' => 'active',
        ],
        'process' => [
            'section_key' => 'process',
            'title' => 'Our Proven Development Process',
            'subtitle' => 'How We Work',
            'content' => 'Every project follows a structured seven-stage delivery lifecycle so scope, quality, and timelines remain transparent.',
            'cta_label' => 'Start a Project',
            'cta_url' => '/contact?type=project',
            'secondary_cta_label' => null,
            'secondary_cta_url' => null,
            'sort_order' => 7,
            'status' => 'active',
        ],
        'portfolio' => [
            'section_key' => 'portfolio',
            'title' => 'Featured Demonstration Projects',
            'subtitle' => 'Portfolio Showcase',
            'content' => 'Sample architecture and interface demonstrations across web, mobile, and business software domains. Replace with live case studies via Admin.',
            'cta_label' => 'View Full Portfolio',
            'cta_url' => '/portfolio',
            'secondary_cta_label' => null,
            'secondary_cta_url' => null,
            'sort_order' => 8,
            'status' => 'active',
        ],
        'clients' => [
            'section_key' => 'clients',
            'title' => 'Industries & Organizations We Serve',
            'subtitle' => 'Our Clients',
            'content' => 'Replace placeholder client profiles with your verified client logos directly from the Admin Panel.',
            'cta_label' => 'View Clients',
            'cta_url' => '/our-clients',
            'secondary_cta_label' => null,
            'secondary_cta_url' => null,
            'sort_order' => 9,
            'status' => 'active',
        ],
        'testimonials' => [
            'section_key' => 'testimonials',
            'title' => 'Client & Trainee Feedback',
            'subtitle' => 'Testimonials',
            'content' => 'Approved testimonials managed through the admin panel appear here. Placeholder entries are marked as demo.',
            'cta_label' => 'Read All Testimonials',
            'cta_url' => '/testimonials',
            'secondary_cta_label' => null,
            'secondary_cta_url' => null,
            'sort_order' => 10,
            'status' => 'active',
        ],
        'team' => [
            'section_key' => 'team',
            'title' => 'Meet Our Leadership & Engineering Team',
            'subtitle' => 'Our Team',
            'content' => 'Demo profiles ready to be replaced with your actual leadership and engineering team members.',
            'cta_label' => 'Meet Full Team',
            'cta_url' => '/team',
            'secondary_cta_label' => null,
            'secondary_cta_url' => null,
            'sort_order' => 11,
            'status' => 'active',
        ],
        'blogs' => [
            'section_key' => 'blogs',
            'title' => 'Insights, Guides & Engineering Articles',
            'subtitle' => 'Latest Blogs',
            'content' => 'Stay updated with practical articles on software engineering, mobile development, AI/ML, and digital marketing.',
            'cta_label' => 'Read All Articles',
            'cta_url' => '/blogs',
            'secondary_cta_label' => null,
            'secondary_cta_url' => null,
            'sort_order' => 12,
            'status' => 'active',
        ],
        'contact' => [
            'section_key' => 'contact',
            'title' => 'Have a Project Idea or Training Enquiry?',
            'subtitle' => 'Get In Touch',
            'content' => 'Share your requirements with our team and we will get back to you with a structured consultation and estimate.',
            'cta_label' => 'Contact Us',
            'cta_url' => '/contact',
            'secondary_cta_label' => null,
            'secondary_cta_url' => null,
            'sort_order' => 13,
            'status' => 'active',
        ],
    ],
    'hero_slides' => [
        [
            'id' => 1,
            'badge_text' => 'Welcome to Aarnik Technology',
            'headline' => 'Web, Mobile & Enterprise Software Built for Scale',
            'description' => 'We design, engineer, and maintain dependable web platforms, mobile apps, AI/ML solutions, and digital growth strategies.',
            'cta_label' => 'Get Started',
            'cta_url' => '/contact',
            'secondary_cta_label' => 'Our Services',
            'secondary_cta_url' => '/service-list',
            'image' => null,
            'duration_ms' => 6000,
            'sort_order' => 1,
            'status' => 'active',
        ],
        [
            'id' => 2,
            'badge_text' => 'Practical IT Training & Internships',
            'headline' => 'Hands-On Industrial Training & Final-Year Mentorship',
            'description' => 'Structured online and offline programs across Python, Django, Laravel, React, Node.js, MERN, Flutter, AI/ML, and Cybersecurity.',
            'cta_label' => 'Apply For Internship',
            'cta_url' => '/apply-for-internship',
            'secondary_cta_label' => 'Explore Training',
            'secondary_cta_url' => '/training',
            'image' => null,
            'duration_ms' => 6000,
            'sort_order' => 2,
            'status' => 'active',
        ],
    ],
    'pages' => [
        'about' => [
            'slug' => 'about',
            'title' => 'About Aarnik Technology',
            'subtitle' => 'Reliable Engineering, Clear Execution, Long-Term Partnership',
            'excerpt' => 'Aarnik Technology is a full-service IT company focused on web engineering, mobile apps, AI/ML development, digital marketing, and industry-ready technical training.',
            'content' => '<p>Aarnik Technology is dedicated to helping businesses transform operational challenges into clean, maintainable, and scalable software products. Our team works across modern web stacks, mobile ecosystems, cloud architectures, and digital marketing channels.</p><h3>Our Mission</h3><p>To deliver dependable, secure, and user-focused digital solutions while empowering aspiring engineers with practical, hands-on industry training.</p><h3>Our Vision</h3><p>To be a trusted technology partner recognized for engineering quality, transparent collaboration, and lasting business impact.</p><h3>Core Values</h3><ul><li><strong>Engineering Integrity:</strong> Clean code, documented architecture, and realistic commitments.</li><li><strong>Security First:</strong> Privacy, data protection, and secure coding built into every layer.</li><li><strong>Continuous Learning:</strong> Staying current with modern frameworks, AI tooling, and best practices.</li><li><strong>Client Partnership:</strong> Clear milestones, proactive communication, and long-term maintainability.</li></ul>',
            'status' => 'active',
            'sort_order' => 1,
        ],
        'ceo' => [
            'slug' => 'ceo',
            'title' => 'Message from Leadership',
            'subtitle' => 'Building Trust Through Quality Engineering',
            'excerpt' => 'A note on our philosophy, engineering standards, and commitment to every client and trainee.',
            'content' => '<p>Welcome to Aarnik Technology. In a rapidly evolving digital landscape, businesses need more than just software—they need a dependable technology partner who understands their objectives and builds systems engineered to last.</p><p>At Aarnik Technology, we emphasize clarity over complexity, disciplined execution over shortcuts, and long-term maintainability over short-lived trends. Whether we are architecting an enterprise web platform, launching a cross-platform mobile app, supporting digital growth, or mentoring final-year students through structured internships, our focus remains the same: practical outcomes backed by genuine technical rigor.</p><p>Update this page with your CEO name, photograph, and personal message directly from the Admin Panel under <strong>CEO Page Management</strong>.</p>',
            'status' => 'active',
            'sort_order' => 2,
        ],
        'internship-in-ahmedabad' => [
            'slug' => 'internship-in-ahmedabad',
            'title' => 'Internship in Ahmedabad',
            'subtitle' => 'Practical IT Training & Final-Year Project Mentorship in Ahmedabad',
            'excerpt' => 'Join hands-on online and offline internship programs in Python, Django, PHP, Laravel, React, Node.js, MERN, Flutter, AI/ML, Data Science, and Cybersecurity.',
            'content' => '<p>Aarnik Technology offers structured industrial training and internship programs in Ahmedabad tailored for college students preparing for modern software engineering careers.</p><h3>Who Can Apply?</h3><p>Students pursuing Diploma, BE, BTech, BCA, BSc IT, BBA, MBA, MCA, and MSc IT programs seeking NEP 120-hour internships, winter/summer training, or final-year live project mentorship.</p><h3>Training Highlights</h3><ul><li>Online and offline classroom/lab sessions in Ahmedabad</li><li>Hands-on practical assignments with code reviews</li><li>Live project workflow including Git, databases, APIs, and deployment</li><li>Guided mentorship from experienced developers</li><li>Internship joining letter and completion certificate upon successful evaluation</li></ul>',
            'status' => 'active',
            'sort_order' => 3,
        ],
        'privacy-policy' => [
            'slug' => 'privacy-policy',
            'title' => 'Privacy Policy',
            'subtitle' => 'How Aarnik Technology handles information submitted on this website',
            'excerpt' => 'We respect your privacy and protect personal information submitted through enquiry, internship, and career forms.',
            'content' => '<p>This Privacy Policy describes how Aarnik Technology collects, uses, and safeguards information submitted through our website forms, including contact enquiries, quote requests, internship applications, and job applications.</p><h3>Information We Collect</h3><p>We collect only the information you voluntarily submit, such as your name, email address, mobile number, organization or college details, message content, and uploaded resume files when applying for internships or careers.</p><h3>How We Use Information</h3><p>Submitted information is used solely to respond to your enquiry, evaluate internship or job applications, provide requested service information, and maintain internal communication records.</p><h3>Data Protection</h3><p>We store submitted records securely in our database using access controls and prepared queries. Private documents such as resumes are stored outside public web directories and accessible only to authorized administrators.</p><h3>Contact</h3><p>For privacy requests or data removal inquiries, please contact us through our Contact page.</p>',
            'status' => 'active',
            'sort_order' => 4,
        ],
        'terms-and-conditions' => [
            'slug' => 'terms-and-conditions',
            'title' => 'Terms and Conditions',
            'subtitle' => 'Terms governing use of the Aarnik Technology website and services',
            'excerpt' => 'Please read these terms carefully before using our website or submitting an enquiry.',
            'content' => '<p>By accessing and using the Aarnik Technology website, you agree to comply with these Terms and Conditions and applicable laws.</p><h3>Intellectual Property</h3><p>The Aarnik Technology name, logo, original copy, and custom layout assets are protected corporate property and may not be reproduced or modified without written authorization.</p><h3>Demonstration Content</h3><p>Sample portfolio entries, products, or client/team placeholders clearly marked as demonstration content are illustrative and may be updated by the website administrator.</p><h3>Service & Internship Enquiries</h3><p>Submitting an enquiry or application form does not constitute a binding service agreement or guaranteed offer of employment or internship placement. Official terms are issued separately in written agreements or offer letters.</p><h3>Limitation of Liability</h3><p>While we strive to keep website information accurate and available, Aarnik Technology is not liable for indirect losses arising from temporary technical interruptions or reliance on general informational content.</p>',
            'status' => 'active',
            'sort_order' => 5,
        ],
    ],
    'service_categories' => [
        [
            'id' => 1,
            'name' => 'Web Development',
            'slug' => 'web-development',
            'icon' => 'bi-code-square',
            'description' => 'Scalable web applications, APIs, e-commerce platforms, custom software, and AI/ML solutions.',
            'sort_order' => 1,
            'status' => 'active',
        ],
        [
            'id' => 2,
            'name' => 'Mobile Development',
            'slug' => 'mobile-development',
            'icon' => 'bi-phone',
            'description' => 'Native and cross-platform mobile applications engineered for performance and usability.',
            'sort_order' => 2,
            'status' => 'active',
        ],
        [
            'id' => 3,
            'name' => 'Marketing',
            'slug' => 'marketing',
            'icon' => 'bi-graph-up-arrow',
            'description' => 'Data-driven SEO, social media marketing, and digital growth strategies.',
            'sort_order' => 3,
            'status' => 'active',
        ],
    ],
    'services' => [
        [
            'id' => 1,
            'category_id' => 1,
            'name' => 'Node JS Development',
            'slug' => 'node-js-development',
            'short_description' => 'Fast, event-driven backend APIs, microservices, and real-time web applications built with Node.js.',
            'overview' => 'Aarnik Technology builds scalable, high-concurrency server applications and REST/GraphQL APIs using Node.js and modern JavaScript/TypeScript ecosystems.',
            'description' => '<p>Node.js enables non-blocking, event-driven architectures ideal for real-time collaboration tools, API gateways, enterprise portals, and SaaS backends. Our engineers design clean modular services with automated testing, structured logging, and secure authentication.</p>',
            'benefits' => 'High throughput and low latency
Scalable microservices architecture
Shared JavaScript ecosystem across stack
Secure JWT/session-based APIs',
            'industries' => 'SaaS & Startups
Fintech
Logistics
E-Commerce
Education',
            'process_steps' => 'Requirement Analysis
API & Data Modeling
Backend Implementation
Security & Load Testing
Deployment & Monitoring',
            'icon' => 'bi-hdd-stack',
            'is_featured' => 1,
            'meta_title' => 'Node JS Development | Aarnik Technology',
            'meta_description' => 'Custom Node.js backend, REST API, and real-time application development services by Aarnik Technology.',
            'sort_order' => 1,
            'status' => 'active',
            'category_name' => 'Web Development',
            'category_slug' => 'web-development',
            'show_in_nav' => 1,
            'icon_type' => 'library',
            'icon_ref' => 'nodejs.svg',
            'icon_default' => 'nodejs.svg',
            'icon_alt' => 'Node.js Logo',
        ],
        [
            'id' => 2,
            'category_id' => 1,
            'name' => 'Angular JS Development',
            'slug' => 'angular-js-development',
            'short_description' => 'Structured, enterprise-ready single-page web applications powered by Angular.',
            'overview' => 'We engineer maintainable enterprise dashboards, ERP portals, and interactive web applications using Angular and component-driven architecture.',
            'description' => '<p>Angular provides strong architectural discipline, dependency injection, and robust form handling for complex business workflows. We build responsive frontends that integrate seamlessly with REST and GraphQL backends.</p>',
            'benefits' => 'Enterprise-grade code structure
Reusable modular UI components
Strong client-side validation
Long-term maintainability',
            'industries' => 'Enterprise Operations
Healthcare
Manufacturing
Finance',
            'process_steps' => 'UX & Architecture Planning
Component System Setup
Feature Integration
Automated QA Testing
Production Release',
            'icon' => 'bi-layers',
            'is_featured' => 0,
            'meta_title' => 'Angular JS Development | Aarnik Technology',
            'meta_description' => 'Enterprise Angular web application development services by Aarnik Technology.',
            'sort_order' => 2,
            'status' => 'active',
            'category_name' => 'Web Development',
            'category_slug' => 'web-development',
            'show_in_nav' => 1,
            'icon_type' => 'library',
            'icon_ref' => 'angular.svg',
            'icon_default' => 'angular.svg',
            'icon_alt' => 'AngularJS Logo',
        ],
        [
            'id' => 3,
            'category_id' => 1,
            'name' => 'React JS Development',
            'slug' => 'react-js-development',
            'short_description' => 'Interactive, responsive, and high-performance user interfaces built with React.js.',
            'overview' => 'Our frontend team delivers dynamic SaaS interfaces, customer portals, and design-system-driven web applications using React.js.',
            'description' => '<p>With component reusability, predictable state management, and fast rendering, React.js accelerates development of modern web products while delivering smooth user experiences across desktop and mobile browsers.</p>',
            'benefits' => 'Reusable component architecture
Fast and responsive user experience
Seamless REST/API integration
Clean accessibility practices',
            'industries' => 'SaaS
EdTech
Retail
Media
Business Portals',
            'process_steps' => 'Wireframing & UX Review
Component Architecture
State & API Integration
Performance Optimization
Release & Support',
            'icon' => 'bi-filetype-jsx',
            'is_featured' => 1,
            'meta_title' => 'React JS Development | Aarnik Technology',
            'meta_description' => 'Modern React.js frontend and SPA development services by Aarnik Technology.',
            'sort_order' => 3,
            'status' => 'active',
            'category_name' => 'Web Development',
            'category_slug' => 'web-development',
            'show_in_nav' => 1,
            'icon_type' => 'library',
            'icon_ref' => 'react.svg',
            'icon_default' => 'react.svg',
            'icon_alt' => 'React.js Logo',
        ],
        [
            'id' => 4,
            'category_id' => 1,
            'name' => 'Laravel Development',
            'slug' => 'laravel-development',
            'short_description' => 'Secure, elegant, and scalable PHP web applications and CMS platforms built with Laravel.',
            'overview' => 'We develop robust business portals, CRM platforms, multi-tenant SaaS products, and API backends using the Laravel PHP framework.',
            'description' => '<p>Laravel combines expressive syntax with built-in security features such as CSRF protection, ORM query parameterization, queue processing, and role-based authorization—making it ideal for dependable business software.</p>',
            'benefits' => 'Rapid yet secure MVC development
Clean Eloquent ORM & migrations
Built-in queue, mail & caching support
Cost-effective PHP hosting compatibility',
            'industries' => 'Business Automation
E-Commerce
Education
Real Estate
Logistics',
            'process_steps' => 'Discovery & Schema Design
Core MVC Development
Admin & API Integration
Security & QA Audit
Deployment & Maintenance',
            'icon' => 'bi-braces',
            'is_featured' => 1,
            'meta_title' => 'Laravel Development | Aarnik Technology',
            'meta_description' => 'Custom Laravel PHP web application and API development by Aarnik Technology.',
            'sort_order' => 4,
            'status' => 'active',
            'category_name' => 'Web Development',
            'category_slug' => 'web-development',
            'show_in_nav' => 1,
            'icon_type' => 'library',
            'icon_ref' => 'laravel.svg',
            'icon_default' => 'laravel.svg',
            'icon_alt' => 'Laravel Logo',
        ],
        [
            'id' => 5,
            'category_id' => 1,
            'name' => 'Python Development',
            'slug' => 'python-development',
            'short_description' => 'Versatile Python web backends, automation pipelines, and data-centric applications.',
            'overview' => 'From Django and FastAPI services to workflow automation scripts and analytics backends, we craft clean Python software tailored to your operations.',
            'description' => '<p>Python enables rapid iteration, readable codebases, and effortless integration with AI, machine learning, and data processing libraries. We deliver secure, well-documented Python services ready for production workloads.</p>',
            'benefits' => 'Clean readable codebase
Strong ecosystem for APIs & data
Rapid prototyping to production
Reliable task automation',
            'industries' => 'Data & Analytics
EdTech
Healthcare
Fintech
Enterprise Automation',
            'process_steps' => 'Scope & Tech Selection
Database & Service Architecture
Implementation & Unit Tests
Integration & Security Check
Deployment & Handover',
            'icon' => 'bi-filetype-py',
            'is_featured' => 1,
            'meta_title' => 'Python Development | Aarnik Technology',
            'meta_description' => 'Python web backend, Django, FastAPI, and automation development services.',
            'sort_order' => 5,
            'status' => 'active',
            'category_name' => 'Web Development',
            'category_slug' => 'web-development',
            'show_in_nav' => 1,
            'icon_type' => 'library',
            'icon_ref' => 'python.svg',
            'icon_default' => 'python.svg',
            'icon_alt' => 'Python Logo',
        ],
        [
            'id' => 6,
            'category_id' => 1,
            'name' => 'Custom Development',
            'slug' => 'custom-development',
            'short_description' => 'Tailor-made software systems engineered precisely around your business processes.',
            'overview' => 'When off-the-shelf software falls short, Aarnik Technology designs and builds bespoke web, desktop, and enterprise systems aligned with your exact workflows.',
            'description' => '<p>Every custom software project starts with deep process discovery so we eliminate manual bottlenecks, integrate seamlessly with existing tools, and create intuitive interfaces your team will enjoy using daily.</p>',
            'benefits' => '100% aligned with your workflows
Full ownership of custom logic
Seamless third-party integrations
Scalable architecture for growth',
            'industries' => 'Manufacturing
Retail
Healthcare
Education
Professional Services',
            'process_steps' => 'Process Discovery
Solution Architecture
Iterative Sprint Builds
User Acceptance Testing
Rollout & Ongoing Support',
            'icon' => 'bi-cpu',
            'is_featured' => 0,
            'meta_title' => 'Custom Development | Aarnik Technology',
            'meta_description' => 'Bespoke custom software and enterprise application development by Aarnik Technology.',
            'sort_order' => 6,
            'status' => 'active',
            'category_name' => 'Web Development',
            'category_slug' => 'web-development',
            'show_in_nav' => 1,
            'icon_type' => 'library',
            'icon_ref' => 'custom-dev.svg',
            'icon_default' => 'custom-dev.svg',
            'icon_alt' => 'Custom Software Development Icon',
        ],
        [
            'id' => 7,
            'category_id' => 1,
            'name' => 'AI ML Development',
            'slug' => 'ai-ml-development',
            'short_description' => 'Practical artificial intelligence, machine learning, and intelligent automation solutions.',
            'overview' => 'We help organizations adopt AI practically—building predictive analytics, intelligent document processing, recommendation engines, and conversational assistants.',
            'description' => '<p>Our AI/ML engineering focuses on real business outcomes: data preparation, model evaluation, secure API serving, and human-in-the-loop workflows that improve operational accuracy and decision speed.</p>',
            'benefits' => 'Automated repetitive workflows
Actionable predictive insights
Custom LLM & chatbot integration
Measured model evaluation',
            'industries' => 'Analytics
Customer Support
E-Commerce
Healthcare
Finance',
            'process_steps' => 'Data Assessment & Feasibility
Model Prototyping
Evaluation & Tuning
API Integration
Monitoring & Iteration',
            'icon' => 'bi-robot',
            'is_featured' => 1,
            'meta_title' => 'AI ML Development | Aarnik Technology',
            'meta_description' => 'Applied AI, machine learning, and intelligent automation development services.',
            'sort_order' => 7,
            'status' => 'active',
            'category_name' => 'Web Development',
            'category_slug' => 'web-development',
            'show_in_nav' => 1,
            'icon_type' => 'library',
            'icon_ref' => 'ai-ml.svg',
            'icon_default' => 'ai-ml.svg',
            'icon_alt' => 'AI & ML Icon',
        ],
        [
            'id' => 8,
            'category_id' => 1,
            'name' => 'Website Maintenance Development',
            'slug' => 'website-maintenance-development',
            'short_description' => 'Proactive updates, security hardening, performance tuning, and ongoing web support.',
            'overview' => 'Keep your website fast, secure, and up-to-date with structured maintenance plans covering bug fixes, backups, monitoring, and incremental enhancements.',
            'description' => '<p>A launched website requires consistent care to remain secure and reliable. We provide dependable technical stewardship including dependency updates, uptime checks, database optimization, and content updates.</p>',
            'benefits' => 'Reduced downtime risk
Timely security patching
Improved page load speed
Dedicated support workflow',
            'industries' => 'All Industries
Small & Medium Businesses
E-Commerce
Corporate Sites',
            'process_steps' => 'Health & Security Audit
Backup & Staging Setup
Scheduled Maintenance
Performance Tuning
Monthly Reporting',
            'icon' => 'bi-tools',
            'is_featured' => 0,
            'meta_title' => 'Website Maintenance Development | Aarnik Technology',
            'meta_description' => 'Ongoing website maintenance, security updates, and performance support services.',
            'sort_order' => 8,
            'status' => 'active',
            'category_name' => 'Web Development',
            'category_slug' => 'web-development',
            'show_in_nav' => 1,
            'icon_type' => 'library',
            'icon_ref' => 'maintenance.svg',
            'icon_default' => 'maintenance.svg',
            'icon_alt' => 'Website Maintenance Icon',
        ],
        [
            'id' => 9,
            'category_id' => 1,
            'name' => 'Ecommerce Development',
            'slug' => 'ecommerce-development',
            'short_description' => 'Conversion-focused online stores with secure checkout, catalog, and inventory management.',
            'overview' => 'We build fast, mobile-friendly e-commerce platforms featuring product search, cart workflows, payment gateway integration, order tracking, and admin analytics.',
            'description' => '<p>Whether you need a custom online storefront or tailored marketplace functionality, our e-commerce solutions are engineered for smooth buyer journeys, reliable inventory control, and search visibility.</p>',
            'benefits' => 'Mobile-first shopping experience
Secure payment gateway integration
Inventory & order management
SEO-ready product architecture',
            'industries' => 'Retail
Fashion & Lifestyle
Electronics
B2B Wholesale
Direct-to-Consumer',
            'process_steps' => 'Catalog & UX Planning
Storefront & Admin Build
Payment & Shipping Setup
Testing & Security Review
Launch & Optimization',
            'icon' => 'bi-cart-check',
            'is_featured' => 1,
            'meta_title' => 'Ecommerce Development | Aarnik Technology',
            'meta_description' => 'Custom e-commerce website and online store development services by Aarnik Technology.',
            'sort_order' => 9,
            'status' => 'active',
            'category_name' => 'Web Development',
            'category_slug' => 'web-development',
            'show_in_nav' => 1,
            'icon_type' => 'library',
            'icon_ref' => 'ecommerce.svg',
            'icon_default' => 'ecommerce.svg',
            'icon_alt' => 'Ecommerce Icon',
        ],
        [
            'id' => 10,
            'category_id' => 1,
            'name' => 'MERN Stack Development',
            'slug' => 'mern-stack-development',
            'short_description' => 'Full-stack web applications using MongoDB, Express.js, React.js, and Node.js.',
            'overview' => 'Deliver unified, high-performance full-stack applications with JavaScript across the database layer, API server, and reactive user interface.',
            'description' => '<p>The MERN stack is ideal for modern SaaS products, interactive marketplaces, and scalable customer portals requiring rapid feature velocity and seamless real-time updates.</p>',
            'benefits' => 'Unified JavaScript stack
Flexible document data modeling
Fast responsive SPA interface
Cloud-ready deployment',
            'industries' => 'Startups & SaaS
Marketplaces
EdTech
Social Platforms',
            'process_steps' => 'Architecture & Schema Design
Backend API & Auth
React Frontend Build
End-to-End Testing
Cloud Deployment',
            'icon' => 'bi-stack',
            'is_featured' => 0,
            'meta_title' => 'MERN Stack Development | Aarnik Technology',
            'meta_description' => 'Full-stack MERN web application development services by Aarnik Technology.',
            'sort_order' => 10,
            'status' => 'active',
            'category_name' => 'Web Development',
            'category_slug' => 'web-development',
            'show_in_nav' => 1,
            'icon_type' => 'library',
            'icon_ref' => 'mern.svg',
            'icon_default' => 'mern.svg',
            'icon_alt' => 'MERN Stack Logos',
        ],
        [
            'id' => 11,
            'category_id' => 1,
            'name' => 'Cross Platform App Development',
            'slug' => 'cross-platform-app-development',
            'short_description' => 'Unified applications that deliver consistent experiences across web, Android, and iOS.',
            'overview' => 'Reach users across multiple platforms efficiently with shared codebases, native-grade performance, and consistent visual branding.',
            'description' => '<p>Cross-platform development reduces duplicated effort and speeds up time-to-market while maintaining smooth animations, offline readiness, and reliable API synchronization across devices.</p>',
            'benefits' => 'Single codebase, wider reach
Faster release cycles
Consistent UI across devices
Lower long-term maintenance cost',
            'industries' => 'Startups
Retail
Field Services
EdTech
Healthcare',
            'process_steps' => 'Platform Strategy
UI/UX Design System
Cross-Platform Build
Device Compatibility QA
Store & Web Launch',
            'icon' => 'bi-window-stack',
            'is_featured' => 0,
            'meta_title' => 'Cross Platform App Development | Aarnik Technology',
            'meta_description' => 'Cross-platform web and mobile application development by Aarnik Technology.',
            'sort_order' => 11,
            'status' => 'active',
            'category_name' => 'Web Development',
            'category_slug' => 'web-development',
            'show_in_nav' => 1,
            'icon_type' => 'library',
            'icon_ref' => 'cross-platform.svg',
            'icon_default' => 'cross-platform.svg',
            'icon_alt' => 'Cross Platform App Icon',
        ],
        [
            'id' => 12,
            'category_id' => 2,
            'name' => 'Flutter App Development',
            'slug' => 'flutter-app-development',
            'short_description' => 'Beautiful, fast native-compiled mobile apps for Android and iOS using Flutter.',
            'overview' => 'Aarnik Technology creates expressive, high-performance Flutter mobile apps from a single Dart codebase with smooth 60fps interfaces.',
            'description' => '<p>Flutter enables rapid mobile product delivery without sacrificing visual polish or platform responsiveness. We integrate push notifications, secure storage, maps, payments, and analytics seamlessly.</p>',
            'benefits' => 'Single codebase for Android & iOS
Native-like UI performance
Faster prototyping & updates
Consistent brand identity',
            'industries' => 'E-Commerce
FinTech
EdTech
Healthcare
On-Demand Services',
            'process_steps' => 'Discovery & Wireframes
UI Design & Prototyping
Flutter App Engineering
Multi-Device Testing
Play Store & App Store Release',
            'icon' => 'bi-phone-flip',
            'is_featured' => 1,
            'meta_title' => 'Flutter App Development | Aarnik Technology',
            'meta_description' => 'Cross-platform Flutter mobile app development for Android and iOS.',
            'sort_order' => 12,
            'status' => 'active',
            'category_name' => 'Mobile Development',
            'category_slug' => 'mobile-development',
            'show_in_nav' => 1,
            'icon_type' => 'library',
            'icon_ref' => 'flutter.svg',
            'icon_default' => 'flutter.svg',
            'icon_alt' => 'Flutter Logo',
        ],
        [
            'id' => 13,
            'category_id' => 2,
            'name' => 'Android App Development',
            'slug' => 'android-app-development',
            'short_description' => 'Reliable, scalable native Android applications built with Kotlin and modern Jetpack tools.',
            'overview' => 'We engineer custom Android applications optimized for battery efficiency, diverse screen sizes, offline resilience, and Google Play compliance.',
            'description' => '<p>From consumer utility apps to enterprise field-operations tools, our Android team builds clean, modular applications designed for stability and smooth usability.</p>',
            'benefits' => 'Full native Android capability
Optimized performance & security
Broad device compatibility
Google Play ready architecture',
            'industries' => 'Logistics
Retail
Education
Healthcare
Utility Apps',
            'process_steps' => 'Requirement Mapping
Material Design UI
Kotlin Development
Device & QA Testing
Play Store Deployment',
            'icon' => 'bi-android2',
            'is_featured' => 1,
            'meta_title' => 'Android App Development | Aarnik Technology',
            'meta_description' => 'Custom native Android app development services by Aarnik Technology.',
            'sort_order' => 13,
            'status' => 'active',
            'category_name' => 'Mobile Development',
            'category_slug' => 'mobile-development',
            'show_in_nav' => 1,
            'icon_type' => 'library',
            'icon_ref' => 'android.svg',
            'icon_default' => 'android.svg',
            'icon_alt' => 'Android Logo',
        ],
        [
            'id' => 14,
            'category_id' => 2,
            'name' => 'iOS App Development',
            'slug' => 'ios-app-development',
            'short_description' => 'Polished native iOS applications engineered with Swift and Apple Human Interface standards.',
            'overview' => 'We build secure, intuitive iPhone and iPad applications delivering fluid animations, reliable data sync, and App Store readiness.',
            'description' => '<p>Our iOS engineering emphasizes responsive design, data privacy, biometric authentication support, and seamless backend connectivity for modern Apple users.</p>',
            'benefits' => 'Refined native iOS experience
Strong platform privacy & security
Smooth Swift performance
App Store compliance',
            'industries' => 'Enterprise
FinTech
Lifestyle
Health & Fitness
SaaS',
            'process_steps' => 'UX Concept & Flow
iOS Interface Design
Swift Implementation
QA & TestFlight Review
App Store Publishing',
            'icon' => 'bi-apple',
            'is_featured' => 0,
            'meta_title' => 'iOS App Development | Aarnik Technology',
            'meta_description' => 'Native iOS app development for iPhone and iPad by Aarnik Technology.',
            'sort_order' => 14,
            'status' => 'active',
            'category_name' => 'Mobile Development',
            'category_slug' => 'mobile-development',
            'show_in_nav' => 1,
            'icon_type' => 'library',
            'icon_ref' => 'ios.svg',
            'icon_default' => 'ios.svg',
            'icon_alt' => 'Apple iOS Logo',
        ],
        [
            'id' => 15,
            'category_id' => 3,
            'name' => 'SEO Services',
            'slug' => 'seo-services',
            'short_description' => 'Technical, on-page, and content-driven SEO strategies for sustainable organic visibility.',
            'overview' => 'Improve search engine discoverability through structured technical audits, keyword architecture, metadata optimization, and clean performance improvements.',
            'description' => '<p>We focus on ethical, white-hat search engine optimization that improves crawlability, page speed, content relevance, and long-term organic traffic without manipulative shortcuts.</p>',
            'benefits' => 'Higher organic discoverability
Clean technical site health
Better Core Web Vitals
Measurable ranking progress',
            'industries' => 'Local Businesses
E-Commerce
B2B Services
EdTech
SaaS',
            'process_steps' => 'Technical & Content Audit
Keyword & Topic Mapping
On-Page Optimization
Performance & Schema Fixes
Monthly Reporting',
            'icon' => 'bi-search',
            'is_featured' => 1,
            'meta_title' => 'SEO Services | Aarnik Technology',
            'meta_description' => 'Technical and on-page SEO services to improve organic search visibility.',
            'sort_order' => 15,
            'status' => 'active',
            'category_name' => 'Marketing',
            'category_slug' => 'marketing',
            'show_in_nav' => 1,
            'icon_type' => 'library',
            'icon_ref' => 'seo.svg',
            'icon_default' => 'seo.svg',
            'icon_alt' => 'SEO Services Icon',
        ],
        [
            'id' => 16,
            'category_id' => 3,
            'name' => 'Social Media Marketing',
            'slug' => 'social-media-marketing',
            'short_description' => 'Strategic content planning, audience engagement, and brand consistency across social platforms.',
            'overview' => 'Build recognizable digital presence across LinkedIn, Instagram, Facebook, and YouTube with structured content calendars and performance tracking.',
            'description' => '<p>We align creative messaging with clear campaign objectives—helping businesses communicate value, engage relevant audiences, and drive qualified visits to their web properties.</p>',
            'benefits' => 'Consistent brand voice
Targeted audience engagement
Structured content calendar
Actionable campaign insights',
            'industries' => 'Retail & D2C
Education
Technology
Hospitality
Professional Services',
            'process_steps' => 'Audience & Channel Audit
Content Strategy
Creative Production
Publishing & Community
Analytics & Optimization',
            'icon' => 'bi-share',
            'is_featured' => 0,
            'meta_title' => 'Social Media Marketing | Aarnik Technology',
            'meta_description' => 'Social media marketing and brand engagement services by Aarnik Technology.',
            'sort_order' => 16,
            'status' => 'active',
            'category_name' => 'Marketing',
            'category_slug' => 'marketing',
            'show_in_nav' => 1,
            'icon_type' => 'library',
            'icon_ref' => 'social-media.svg',
            'icon_default' => 'social-media.svg',
            'icon_alt' => 'Social Media Marketing Icon',
        ],
        [
            'id' => 17,
            'category_id' => 3,
            'name' => 'Digital Marketing Services',
            'slug' => 'digital-marketing-services',
            'short_description' => 'Integrated digital campaigns combining search, content, analytics, and conversion optimization.',
            'overview' => 'Connect every digital touchpoint into a measurable growth funnel that attracts relevant prospects, nurtures enquiries, and improves conversion rates.',
            'description' => '<p>Our digital marketing approach pairs strategic campaign execution with clean analytics tracking so your team sees what channels generate meaningful business enquiries.</p>',
            'benefits' => 'Unified multi-channel strategy
Transparent conversion tracking
Targeted lead generation
Continuous campaign refinement',
            'industries' => 'All Industries
B2B & Enterprise
E-Commerce
Startups
Education',
            'process_steps' => 'Goal & Funnel Definition
Channel & Asset Setup
Campaign Execution
Conversion Optimization
Performance Reporting',
            'icon' => 'bi-bullseye',
            'is_featured' => 1,
            'meta_title' => 'Digital Marketing Services | Aarnik Technology',
            'meta_description' => 'Integrated digital marketing and lead generation services by Aarnik Technology.',
            'sort_order' => 17,
            'status' => 'active',
            'category_name' => 'Marketing',
            'category_slug' => 'marketing',
            'show_in_nav' => 1,
            'icon_type' => 'library',
            'icon_ref' => 'digital-marketing.svg',
            'icon_default' => 'digital-marketing.svg',
            'icon_alt' => 'Digital Marketing Icon',
        ],
    ],
    'service_features' => [
        [
            'service_id' => 1,
            'title' => 'REST & GraphQL APIs',
            'description' => 'Clean, versioned API contracts with structured validation.',
            'icon' => 'bi-plug',
            'sort_order' => 1,
        ],
        [
            'service_id' => 1,
            'title' => 'Real-Time Capabilities',
            'description' => 'WebSocket support for live notifications and dashboards.',
            'icon' => 'bi-lightning-charge',
            'sort_order' => 2,
        ],
        [
            'service_id' => 1,
            'title' => 'Security Hardening',
            'description' => 'Prepared queries, rate limiting, and secure token auth.',
            'icon' => 'bi-shield-check',
            'sort_order' => 3,
        ],
        [
            'service_id' => 2,
            'title' => 'Modular Architecture',
            'description' => 'Reusable feature modules built for large team collaboration.',
            'icon' => 'bi-grid-3x3-gap',
            'sort_order' => 1,
        ],
        [
            'service_id' => 2,
            'title' => 'Enterprise Forms',
            'description' => 'Complex reactive forms with robust client-side validation.',
            'icon' => 'bi-ui-checks',
            'sort_order' => 2,
        ],
        [
            'service_id' => 3,
            'title' => 'Component Libraries',
            'description' => 'Consistent reusable UI blocks with clean state management.',
            'icon' => 'bi-boxes',
            'sort_order' => 1,
        ],
        [
            'service_id' => 3,
            'title' => 'Performance Tuning',
            'description' => 'Code splitting and optimized rendering pipelines.',
            'icon' => 'bi-speedometer2',
            'sort_order' => 2,
        ],
        [
            'service_id' => 4,
            'title' => 'MVC & Clean Architecture',
            'description' => 'Structured Laravel apps with Eloquent ORM and migrations.',
            'icon' => 'bi-diagram-3',
            'sort_order' => 1,
        ],
        [
            'service_id' => 4,
            'title' => 'Built-in Security',
            'description' => 'CSRF protection, hashed passwords, and RBAC authorization.',
            'icon' => 'bi-shield-lock',
            'sort_order' => 2,
        ],
        [
            'service_id' => 5,
            'title' => 'API & Automation',
            'description' => 'FastAPI, Django, and scheduled background processing.',
            'icon' => 'bi-gear-wide-connected',
            'sort_order' => 1,
        ],
        [
            'service_id' => 5,
            'title' => 'Data Pipelines',
            'description' => 'Structured ingestion, transformation, and reporting scripts.',
            'icon' => 'bi-database-gear',
            'sort_order' => 2,
        ],
        [
            'service_id' => 6,
            'title' => 'Tailored Workflows',
            'description' => 'Custom modules designed around your internal operations.',
            'icon' => 'bi-sliders',
            'sort_order' => 1,
        ],
        [
            'service_id' => 6,
            'title' => 'Third-Party Integration',
            'description' => 'Connect ERPs, payment gateways, CRMs, and external APIs.',
            'icon' => 'bi-link-45deg',
            'sort_order' => 2,
        ],
        [
            'service_id' => 7,
            'title' => 'Predictive Modeling',
            'description' => 'Supervised and unsupervised ML workflows with validation.',
            'icon' => 'bi-graph-up',
            'sort_order' => 1,
        ],
        [
            'service_id' => 7,
            'title' => 'Intelligent Assistants',
            'description' => 'Context-aware chat and document workflow automation.',
            'icon' => 'bi-chat-square-text',
            'sort_order' => 2,
        ],
        [
            'service_id' => 8,
            'title' => 'Security Patching',
            'description' => 'Regular CMS, framework, and dependency updates.',
            'icon' => 'bi-shield-plus',
            'sort_order' => 1,
        ],
        [
            'service_id' => 8,
            'title' => 'Backup & Recovery',
            'description' => 'Scheduled backups and verified rollback procedures.',
            'icon' => 'bi-cloud-arrow-up',
            'sort_order' => 2,
        ],
        [
            'service_id' => 9,
            'title' => 'Payment Gateways',
            'description' => 'Smooth, secure checkout integration and order states.',
            'icon' => 'bi-credit-card',
            'sort_order' => 1,
        ],
        [
            'service_id' => 9,
            'title' => 'Catalog Management',
            'description' => 'Flexible variants, categories, filters, and stock tracking.',
            'icon' => 'bi-box-seam',
            'sort_order' => 2,
        ],
        [
            'service_id' => 10,
            'title' => 'Unified JS Codebase',
            'description' => 'Seamless data flow across MongoDB, Express, React, and Node.',
            'icon' => 'bi-arrow-repeat',
            'sort_order' => 1,
        ],
        [
            'service_id' => 10,
            'title' => 'Cloud Ready',
            'description' => 'Container-friendly APIs prepared for horizontal scaling.',
            'icon' => 'bi-cloud',
            'sort_order' => 2,
        ],
        [
            'service_id' => 11,
            'title' => 'Shared Codebase',
            'description' => 'Deliver web and mobile experiences efficiently.',
            'icon' => 'bi-devices',
            'sort_order' => 1,
        ],
        [
            'service_id' => 11,
            'title' => 'Consistent UX',
            'description' => 'Unified branding and responsive layouts on every screen.',
            'icon' => 'bi-aspect-ratio',
            'sort_order' => 2,
        ],
        [
            'service_id' => 12,
            'title' => 'Single Dart Codebase',
            'description' => 'High-performance Android & iOS builds from one project.',
            'icon' => 'bi-code-slash',
            'sort_order' => 1,
        ],
        [
            'service_id' => 12,
            'title' => 'Fluid UI Widgets',
            'description' => 'Smooth animations and customized branded components.',
            'icon' => 'bi-palette',
            'sort_order' => 2,
        ],
        [
            'service_id' => 13,
            'title' => 'Native Kotlin Build',
            'description' => 'Modern Android architecture with Jetpack best practices.',
            'icon' => 'bi-cpu',
            'sort_order' => 1,
        ],
        [
            'service_id' => 13,
            'title' => 'Offline Resilience',
            'description' => 'Local caching and reliable sync for mobile networks.',
            'icon' => 'bi-wifi-off',
            'sort_order' => 2,
        ],
        [
            'service_id' => 14,
            'title' => 'Native Swift Apps',
            'description' => 'Clean iOS development tailored to Apple design guidelines.',
            'icon' => 'bi-phone',
            'sort_order' => 1,
        ],
        [
            'service_id' => 14,
            'title' => 'Privacy & Auth',
            'description' => 'Keychain, biometric support, and secure API transport.',
            'icon' => 'bi-fingerprint',
            'sort_order' => 2,
        ],
        [
            'service_id' => 15,
            'title' => 'Technical SEO Audit',
            'description' => 'Crawlability, canonical tags, sitemap, and Core Web Vitals.',
            'icon' => 'bi-check2-all',
            'sort_order' => 1,
        ],
        [
            'service_id' => 15,
            'title' => 'On-Page Optimization',
            'description' => 'Semantic structure, metadata, and internal linking.',
            'icon' => 'bi-file-earmark-code',
            'sort_order' => 2,
        ],
        [
            'service_id' => 16,
            'title' => 'Content Calendars',
            'description' => 'Planned social campaigns aligned with brand messaging.',
            'icon' => 'bi-calendar-week',
            'sort_order' => 1,
        ],
        [
            'service_id' => 16,
            'title' => 'Engagement Tracking',
            'description' => 'Monthly metrics on reach, engagement, and referrals.',
            'icon' => 'bi-bar-chart',
            'sort_order' => 2,
        ],
        [
            'service_id' => 17,
            'title' => 'Conversion Tracking',
            'description' => 'Analytics setup for forms, calls, and key milestones.',
            'icon' => 'bi-funnel',
            'sort_order' => 1,
        ],
        [
            'service_id' => 17,
            'title' => 'Multi-Channel Alignment',
            'description' => 'Coordinated SEO, content, social, and landing pages.',
            'icon' => 'bi-diagram-2',
            'sort_order' => 2,
        ],
    ],
    'service_technologies' => [
        [
            'service_id' => 1,
            'name' => 'Node.js',
            'sort_order' => 1,
        ],
        [
            'service_id' => 1,
            'name' => 'Express.js',
            'sort_order' => 2,
        ],
        [
            'service_id' => 1,
            'name' => 'REST API',
            'sort_order' => 3,
        ],
        [
            'service_id' => 1,
            'name' => 'PostgreSQL / MySQL',
            'sort_order' => 4,
        ],
        [
            'service_id' => 1,
            'name' => 'Redis',
            'sort_order' => 5,
        ],
        [
            'service_id' => 2,
            'name' => 'Angular',
            'sort_order' => 1,
        ],
        [
            'service_id' => 2,
            'name' => 'TypeScript',
            'sort_order' => 2,
        ],
        [
            'service_id' => 2,
            'name' => 'RxJS',
            'sort_order' => 3,
        ],
        [
            'service_id' => 2,
            'name' => 'Bootstrap / Material',
            'sort_order' => 4,
        ],
        [
            'service_id' => 3,
            'name' => 'React.js',
            'sort_order' => 1,
        ],
        [
            'service_id' => 3,
            'name' => 'JavaScript ES6+',
            'sort_order' => 2,
        ],
        [
            'service_id' => 3,
            'name' => 'Redux / Context',
            'sort_order' => 3,
        ],
        [
            'service_id' => 3,
            'name' => 'REST / GraphQL',
            'sort_order' => 4,
        ],
        [
            'service_id' => 4,
            'name' => 'PHP 8',
            'sort_order' => 1,
        ],
        [
            'service_id' => 4,
            'name' => 'Laravel',
            'sort_order' => 2,
        ],
        [
            'service_id' => 4,
            'name' => 'MySQL',
            'sort_order' => 3,
        ],
        [
            'service_id' => 4,
            'name' => 'Eloquent ORM',
            'sort_order' => 4,
        ],
        [
            'service_id' => 4,
            'name' => 'Blade',
            'sort_order' => 5,
        ],
        [
            'service_id' => 5,
            'name' => 'Python 3',
            'sort_order' => 1,
        ],
        [
            'service_id' => 5,
            'name' => 'Django',
            'sort_order' => 2,
        ],
        [
            'service_id' => 5,
            'name' => 'FastAPI',
            'sort_order' => 3,
        ],
        [
            'service_id' => 5,
            'name' => 'PostgreSQL',
            'sort_order' => 4,
        ],
        [
            'service_id' => 5,
            'name' => 'Pandas',
            'sort_order' => 5,
        ],
        [
            'service_id' => 6,
            'name' => 'PHP / Laravel',
            'sort_order' => 1,
        ],
        [
            'service_id' => 6,
            'name' => 'Python',
            'sort_order' => 2,
        ],
        [
            'service_id' => 6,
            'name' => 'Node.js',
            'sort_order' => 3,
        ],
        [
            'service_id' => 6,
            'name' => 'MySQL',
            'sort_order' => 4,
        ],
        [
            'service_id' => 6,
            'name' => 'REST APIs',
            'sort_order' => 5,
        ],
        [
            'service_id' => 7,
            'name' => 'Python',
            'sort_order' => 1,
        ],
        [
            'service_id' => 7,
            'name' => 'scikit-learn',
            'sort_order' => 2,
        ],
        [
            'service_id' => 7,
            'name' => 'PyTorch / TensorFlow',
            'sort_order' => 3,
        ],
        [
            'service_id' => 7,
            'name' => 'NLP / LLMs',
            'sort_order' => 4,
        ],
        [
            'service_id' => 8,
            'name' => 'PHP / MySQL',
            'sort_order' => 1,
        ],
        [
            'service_id' => 8,
            'name' => 'Linux / Apache',
            'sort_order' => 2,
        ],
        [
            'service_id' => 8,
            'name' => 'SSL / Security Headers',
            'sort_order' => 3,
        ],
        [
            'service_id' => 8,
            'name' => 'Git',
            'sort_order' => 4,
        ],
        [
            'service_id' => 9,
            'name' => 'Laravel / PHP',
            'sort_order' => 1,
        ],
        [
            'service_id' => 9,
            'name' => 'React / Vue',
            'sort_order' => 2,
        ],
        [
            'service_id' => 9,
            'name' => 'MySQL',
            'sort_order' => 3,
        ],
        [
            'service_id' => 9,
            'name' => 'Payment APIs',
            'sort_order' => 4,
        ],
        [
            'service_id' => 10,
            'name' => 'MongoDB',
            'sort_order' => 1,
        ],
        [
            'service_id' => 10,
            'name' => 'Express.js',
            'sort_order' => 2,
        ],
        [
            'service_id' => 10,
            'name' => 'React.js',
            'sort_order' => 3,
        ],
        [
            'service_id' => 10,
            'name' => 'Node.js',
            'sort_order' => 4,
        ],
        [
            'service_id' => 11,
            'name' => 'Flutter',
            'sort_order' => 1,
        ],
        [
            'service_id' => 11,
            'name' => 'React Native',
            'sort_order' => 2,
        ],
        [
            'service_id' => 11,
            'name' => 'REST APIs',
            'sort_order' => 3,
        ],
        [
            'service_id' => 11,
            'name' => 'PWA',
            'sort_order' => 4,
        ],
        [
            'service_id' => 12,
            'name' => 'Flutter',
            'sort_order' => 1,
        ],
        [
            'service_id' => 12,
            'name' => 'Dart',
            'sort_order' => 2,
        ],
        [
            'service_id' => 12,
            'name' => 'Firebase',
            'sort_order' => 3,
        ],
        [
            'service_id' => 12,
            'name' => 'REST APIs',
            'sort_order' => 4,
        ],
        [
            'service_id' => 13,
            'name' => 'Kotlin',
            'sort_order' => 1,
        ],
        [
            'service_id' => 13,
            'name' => 'Jetpack',
            'sort_order' => 2,
        ],
        [
            'service_id' => 13,
            'name' => 'Room DB',
            'sort_order' => 3,
        ],
        [
            'service_id' => 13,
            'name' => 'Retrofit',
            'sort_order' => 4,
        ],
        [
            'service_id' => 14,
            'name' => 'Swift',
            'sort_order' => 1,
        ],
        [
            'service_id' => 14,
            'name' => 'SwiftUI / UIKit',
            'sort_order' => 2,
        ],
        [
            'service_id' => 14,
            'name' => 'Core Data',
            'sort_order' => 3,
        ],
        [
            'service_id' => 14,
            'name' => 'URLSession',
            'sort_order' => 4,
        ],
        [
            'service_id' => 15,
            'name' => 'Search Console',
            'sort_order' => 1,
        ],
        [
            'service_id' => 15,
            'name' => 'GA4',
            'sort_order' => 2,
        ],
        [
            'service_id' => 15,
            'name' => 'Schema.org',
            'sort_order' => 3,
        ],
        [
            'service_id' => 15,
            'name' => 'Lighthouse',
            'sort_order' => 4,
        ],
        [
            'service_id' => 16,
            'name' => 'Meta Business Suite',
            'sort_order' => 1,
        ],
        [
            'service_id' => 16,
            'name' => 'LinkedIn',
            'sort_order' => 2,
        ],
        [
            'service_id' => 16,
            'name' => 'Instagram',
            'sort_order' => 3,
        ],
        [
            'service_id' => 16,
            'name' => 'YouTube',
            'sort_order' => 4,
        ],
        [
            'service_id' => 17,
            'name' => 'GA4',
            'sort_order' => 1,
        ],
        [
            'service_id' => 17,
            'name' => 'Google Tag Manager',
            'sort_order' => 2,
        ],
        [
            'service_id' => 17,
            'name' => 'SEO & Content',
            'sort_order' => 3,
        ],
        [
            'service_id' => 17,
            'name' => 'Social Ads',
            'sort_order' => 4,
        ],
    ],
    'service_faqs' => [
        [
            'service_id' => 1,
            'question' => 'Can you integrate Node.js APIs with our existing SQL database?',
            'answer' => 'Yes. We design Node.js backends compatible with MySQL, PostgreSQL, and MongoDB depending on your data model.',
            'sort_order' => 1,
        ],
        [
            'service_id' => 1,
            'question' => 'How do you handle API security?',
            'answer' => 'We implement input validation, parameterized queries, rate limiting, proper CORS policies, and secure token handling.',
            'sort_order' => 2,
        ],
        [
            'service_id' => 3,
            'question' => 'Can React be integrated into an existing backend?',
            'answer' => 'Yes. React works seamlessly with PHP, Laravel, Python, Node.js, or any REST/GraphQL backend.',
            'sort_order' => 1,
        ],
        [
            'service_id' => 4,
            'question' => 'Do you build custom admin panels with Laravel?',
            'answer' => 'Yes. We routinely build role-based admin dashboards, reporting modules, and CMS workflows in Laravel.',
            'sort_order' => 1,
        ],
        [
            'service_id' => 5,
            'question' => 'Do you support both Django and FastAPI?',
            'answer' => 'Yes. We recommend Django for full-featured portals and FastAPI for lightweight, high-speed microservices.',
            'sort_order' => 1,
        ],
        [
            'service_id' => 7,
            'question' => 'Can AI features integrate with our existing software?',
            'answer' => 'Yes. We expose AI/ML workflows through secure REST APIs that integrate cleanly with your web or mobile apps.',
            'sort_order' => 1,
        ],
        [
            'service_id' => 9,
            'question' => 'Will the e-commerce store be mobile responsive?',
            'answer' => 'Yes. Every storefront and checkout flow is designed mobile-first and tested across common phone and tablet viewports.',
            'sort_order' => 1,
        ],
        [
            'service_id' => 12,
            'question' => 'Can one Flutter project target both Android and iOS?',
            'answer' => 'Yes. Flutter compiles to native ARM code for both Android and iOS from a single well-structured codebase.',
            'sort_order' => 1,
        ],
        [
            'service_id' => 15,
            'question' => 'How soon can SEO improvements be evaluated?',
            'answer' => 'Technical fixes take effect quickly once re-crawled, while sustainable organic ranking growth builds steadily over several months.',
            'sort_order' => 1,
        ],
    ],
    'internship_categories' => [
        [
            'id' => 1,
            'name' => 'Academic & Semester Internships',
            'slug' => 'academic-semester',
            'description' => 'Credit-bearing semester internships for Diploma, UG, and PG IT students.',
            'sort_order' => 1,
            'status' => 'active',
        ],
        [
            'id' => 2,
            'name' => 'Seasonal Training Programs',
            'slug' => 'seasonal-training',
            'description' => 'Focused winter and summer practical skill-building programs.',
            'sort_order' => 2,
            'status' => 'active',
        ],
        [
            'id' => 3,
            'name' => 'Final Year Project Training',
            'slug' => 'final-year-project',
            'description' => 'Guided end-to-end live project development and documentation.',
            'sort_order' => 3,
            'status' => 'active',
        ],
    ],
    'internships' => [
        [
            'id' => 1,
            'category_id' => 1,
            'title' => 'NEP 120 Hour Internship',
            'slug' => 'nep-120-hour-internship',
            'short_description' => 'Structured 120-hour practical internship aligned with NEP academic requirements.',
            'overview' => 'Designed to help students fulfill the NEP 120-hour internship requirement with real hands-on coding assignments, guided mentorship, and project evaluation.',
            'eligibility' => 'Diploma, BE, BTech, BCA, BSc IT, BBA, MBA, MCA, MSc IT',
            'duration' => '120 Hours',
            'technology_domain' => 'Python, Django, PHP, Laravel, React.js, Node.js, MERN Stack, Flutter, AI & ML, Data Science, Data Analytics, Cybersecurity',
            'training_mode' => 'Online & Offline',
            'learning_outcomes' => 'Core technology fundamentals
Hands-on mini project implementation
Code review and debugging practice
Structured presentation & report readiness',
            'training_features' => 'Online and Offline Training
Hands-on Practical Training
Live Project Work
Expert Industry Mentorship
Skill-Based Training
Internship Letter
Completion Certificate',
            'is_featured' => 1,
            'sort_order' => 1,
            'status' => 'active',
            'category_name' => 'Academic & Semester Internships',
        ],
        [
            'id' => 2,
            'category_id' => 1,
            'title' => 'Diploma Last Semester Internship',
            'slug' => 'diploma-last-semester-internship',
            'short_description' => 'Practical final-semester industrial training for Diploma engineering and IT students.',
            'overview' => 'Build real-world web or mobile applications under mentor supervision while completing academic project documentation.',
            'eligibility' => 'Diploma (Final Semester)',
            'duration' => '3 Months / 6 Months',
            'technology_domain' => 'PHP, Laravel, Python, Django, React.js, Flutter, Data Analytics',
            'training_mode' => 'Online & Offline',
            'learning_outcomes' => 'End-to-end application lifecycle
Database schema design
Responsive UI implementation
Deployment fundamentals',
            'training_features' => 'Online and Offline Training
Hands-on Practical Training
Live Project Work
Expert Industry Mentorship
Skill-Based Training
Internship Letter
Completion Certificate',
            'is_featured' => 1,
            'sort_order' => 2,
            'status' => 'active',
            'category_name' => 'Academic & Semester Internships',
        ],
        [
            'id' => 3,
            'category_id' => 1,
            'title' => 'BTech Last Semester Internship',
            'slug' => 'btech-last-semester-internship',
            'short_description' => 'Industry-aligned final semester internship for BE/BTech Computer & IT students.',
            'overview' => 'Work on production-style architectures, Git workflows, API integrations, testing, and deployment to bridge the gap between campus and industry.',
            'eligibility' => 'BE / BTech (Final Semester)',
            'duration' => '6 Months',
            'technology_domain' => 'Python, Django, React.js, Node.js, MERN Stack, Flutter, AI & ML, Data Science, Cybersecurity',
            'training_mode' => 'Online & Offline',
            'learning_outcomes' => 'Modular full-stack engineering
API design and security practices
Version control with Git
Testing and deployment readiness',
            'training_features' => 'Online and Offline Training
Hands-on Practical Training
Live Project Work
Expert Industry Mentorship
Skill-Based Training
Internship Letter
Completion Certificate',
            'is_featured' => 1,
            'sort_order' => 3,
            'status' => 'active',
            'category_name' => 'Academic & Semester Internships',
        ],
        [
            'id' => 4,
            'category_id' => 1,
            'title' => 'BCA Internship',
            'slug' => 'bca-internship',
            'short_description' => 'Skill-based software development internship tailored for BCA students.',
            'overview' => 'Strengthen programming, database, and web development fundamentals through practical guided modules and a portfolio-ready project.',
            'eligibility' => 'BCA',
            'duration' => '120 Hours / 3 Months / 6 Months',
            'technology_domain' => 'PHP, Laravel, Python, Django, React.js, MERN Stack, Flutter, Data Analytics',
            'training_mode' => 'Online & Offline',
            'learning_outcomes' => 'Clean frontend and backend coding
SQL database CRUD operations
Form validation and security basics
Portfolio project delivery',
            'training_features' => 'Online and Offline Training
Hands-on Practical Training
Live Project Work
Expert Industry Mentorship
Skill-Based Training
Internship Letter
Completion Certificate',
            'is_featured' => 1,
            'sort_order' => 4,
            'status' => 'active',
            'category_name' => 'Academic & Semester Internships',
        ],
        [
            'id' => 5,
            'category_id' => 1,
            'title' => 'MCA Last Semester Internship',
            'slug' => 'mca-last-semester-internship',
            'short_description' => 'Comprehensive final-semester project internship for MCA students.',
            'overview' => 'Deep dive into scalable system design, backend APIs, automated testing, and real-world software engineering workflows.',
            'eligibility' => 'MCA (Final Semester)',
            'duration' => '6 Months',
            'technology_domain' => 'Python, Django, Node.js, React.js, MERN Stack, Laravel, AI & ML, Data Science, Cybersecurity',
            'training_mode' => 'Online & Offline',
            'learning_outcomes' => 'System architecture & normalization
Secure authentication & RBAC
API integration & optimization
Production documentation & viva prep',
            'training_features' => 'Online and Offline Training
Hands-on Practical Training
Live Project Work
Expert Industry Mentorship
Skill-Based Training
Internship Letter
Completion Certificate',
            'is_featured' => 1,
            'sort_order' => 5,
            'status' => 'active',
            'category_name' => 'Academic & Semester Internships',
        ],
        [
            'id' => 6,
            'category_id' => 1,
            'title' => 'MSc IT Internship',
            'slug' => 'msc-it-internship',
            'short_description' => 'Practical enterprise application and data engineering internship for MSc IT students.',
            'overview' => 'Combine software engineering discipline with modern frameworks, analytics, or AI/ML workflows in a mentored training environment.',
            'eligibility' => 'MSc IT',
            'duration' => '3 Months / 6 Months',
            'technology_domain' => 'Python, Django, Laravel, MERN Stack, Flutter, AI & ML, Data Science, Data Analytics, Cybersecurity',
            'training_mode' => 'Online & Offline',
            'learning_outcomes' => 'Structured application development
Data modeling & querying
Automated QA mindset
Technical reporting skills',
            'training_features' => 'Online and Offline Training
Hands-on Practical Training
Live Project Work
Expert Industry Mentorship
Skill-Based Training
Internship Letter
Completion Certificate',
            'is_featured' => 0,
            'sort_order' => 6,
            'status' => 'active',
            'category_name' => 'Academic & Semester Internships',
        ],
        [
            'id' => 7,
            'category_id' => 2,
            'title' => 'Winter Internship',
            'slug' => 'winter-internship',
            'short_description' => 'Short-term intensive winter training focused on practical coding skills.',
            'overview' => 'Use your winter break to master a modern technology track through daily hands-on labs and a guided mini-project.',
            'eligibility' => 'Diploma, BE, BTech, BCA, BSc IT, MCA, MSc IT',
            'duration' => '120 Hours / 3 Months',
            'technology_domain' => 'Python, Django, PHP, Laravel, React.js, Flutter, AI & ML, Cybersecurity',
            'training_mode' => 'Online & Offline',
            'learning_outcomes' => 'Focused technology immersion
Daily practical lab exercises
Mini project completion
Certificate of completion',
            'training_features' => 'Online and Offline Training
Hands-on Practical Training
Live Project Work
Expert Industry Mentorship
Skill-Based Training
Internship Letter
Completion Certificate',
            'is_featured' => 0,
            'sort_order' => 7,
            'status' => 'active',
            'category_name' => 'Seasonal Training Programs',
        ],
        [
            'id' => 8,
            'category_id' => 2,
            'title' => 'Summer Internship',
            'slug' => 'summer-internship',
            'short_description' => 'Intensive summer industrial training program with live project exposure.',
            'overview' => 'Accelerate your technical foundation during the summer term with structured mentorship, practical assignments, and portfolio building.',
            'eligibility' => 'Diploma, BE, BTech, BCA, BSc IT, BBA, MBA, MCA, MSc IT',
            'duration' => '120 Hours / 3 Months',
            'technology_domain' => 'Python, Django, PHP, Laravel, React.js, Node.js, MERN Stack, Flutter, Data Analytics',
            'training_mode' => 'Online & Offline',
            'learning_outcomes' => 'Hands-on framework mastery
Real-world problem solving
Team collaboration workflow
Verified project submission',
            'training_features' => 'Online and Offline Training
Hands-on Practical Training
Live Project Work
Expert Industry Mentorship
Skill-Based Training
Internship Letter
Completion Certificate',
            'is_featured' => 0,
            'sort_order' => 8,
            'status' => 'active',
            'category_name' => 'Seasonal Training Programs',
        ],
        [
            'id' => 9,
            'category_id' => 3,
            'title' => 'Final Year Project Training and Internship',
            'slug' => 'final-year-project-training-and-internship',
            'short_description' => 'End-to-end mentorship for final-year academic projects from design to deployment.',
            'overview' => 'From topic selection and database design to coding, testing, and viva preparation, our mentors guide your final-year software project.',
            'eligibility' => 'Diploma, BE, BTech, BCA, BSc IT, MCA, MSc IT',
            'duration' => '3 Months / 6 Months',
            'technology_domain' => 'Python, Django, PHP, Laravel, React.js, Node.js, MERN Stack, Flutter, AI & ML, Data Science, Data Analytics, Cybersecurity',
            'training_mode' => 'Online & Offline',
            'learning_outcomes' => 'Requirement & UML planning
Full-stack implementation
Security & functional testing
Documentation & demo readiness',
            'training_features' => 'Online and Offline Training
Hands-on Practical Training
Live Project Work
Expert Industry Mentorship
Skill-Based Training
Internship Letter
Completion Certificate',
            'is_featured' => 1,
            'sort_order' => 9,
            'status' => 'active',
            'category_name' => 'Final Year Project Training',
        ],
    ],
    'training_programs' => [
        [
            'title' => 'Python',
            'slug' => 'python',
            'icon_type' => 'library',
            'icon_ref' => 'python.svg',
            'short_description' => 'Master Python programming fundamentals, OOP, file handling, automation, and real-world scripting.',
            'curriculum' => 'Python Syntax & Data Structures
Object-Oriented Programming
Database Connectivity (MySQL/SQLite)
Mini Project & Code Review',
            'duration' => '3 Months',
            'eligibility' => 'Students & Beginners',
            'training_mode' => 'Online & Offline',
            'sort_order' => 1,
            'status' => 'active',
            'id' => 1,
        ],
        [
            'title' => 'Django',
            'slug' => 'django',
            'icon_type' => 'library',
            'icon_ref' => 'django.svg',
            'short_description' => 'Build secure, database-driven web applications and REST APIs with Django.',
            'curriculum' => 'MVT Architecture & ORM
Authentication & Admin Panel
Django REST Framework
Deployment Basics & Project',
            'duration' => '3 Months',
            'eligibility' => 'IT / CS Students',
            'training_mode' => 'Online & Offline',
            'sort_order' => 2,
            'status' => 'active',
            'id' => 2,
        ],
        [
            'title' => 'PHP',
            'slug' => 'php',
            'icon_type' => 'library',
            'icon_ref' => 'php.svg',
            'short_description' => 'Learn modern PHP 8 server-side web engineering with PDO, MySQL, sessions, and security.',
            'curriculum' => 'PHP 8 Fundamentals & Forms
PDO Prepared Statements
Sessions, CSRF & Auth
Complete CRUD Web App',
            'duration' => '3 Months',
            'eligibility' => 'Students & Beginners',
            'training_mode' => 'Online & Offline',
            'sort_order' => 3,
            'status' => 'active',
            'id' => 3,
        ],
        [
            'title' => 'Laravel',
            'slug' => 'laravel',
            'icon_type' => 'library',
            'icon_ref' => 'laravel.svg',
            'short_description' => 'Engineer structured MVC applications, APIs, and admin dashboards with Laravel.',
            'curriculum' => 'Routing, Controllers & Blade
Eloquent ORM & Migrations
Auth, RBAC & Validation
Live Project Deployment',
            'duration' => '3 Months',
            'eligibility' => 'PHP / IT Students',
            'training_mode' => 'Online & Offline',
            'sort_order' => 4,
            'status' => 'active',
            'id' => 4,
        ],
        [
            'title' => 'React JS',
            'slug' => 'react-js',
            'icon_type' => 'library',
            'icon_ref' => 'react.svg',
            'short_description' => 'Create responsive single-page applications using modern React hooks and component patterns.',
            'curriculum' => 'JSX, Props & State
Hooks & Routing
REST API Integration
Responsive Portfolio Project',
            'duration' => '3 Months',
            'eligibility' => 'Frontend Learners',
            'training_mode' => 'Online & Offline',
            'sort_order' => 5,
            'status' => 'active',
            'id' => 5,
        ],
        [
            'title' => 'Node JS',
            'slug' => 'node-js',
            'icon_type' => 'library',
            'icon_ref' => 'nodejs.svg',
            'short_description' => 'Build fast, event-driven REST APIs and backend microservices using Node.js and Express.',
            'curriculum' => 'Node Runtime & Modules
Express.js Routing & Middleware
SQL / MongoDB Integration
JWT Auth & API Security',
            'duration' => '3 Months',
            'eligibility' => 'JS / Web Students',
            'training_mode' => 'Online & Offline',
            'sort_order' => 6,
            'status' => 'active',
            'id' => 6,
        ],
        [
            'title' => 'MERN Stack',
            'slug' => 'mern-stack',
            'icon_type' => 'library',
            'icon_ref' => 'mern.svg',
            'short_description' => 'Full-stack web development training combining MongoDB, Express.js, React.js, and Node.js.',
            'curriculum' => 'MongoDB Data Modeling
Express & Node REST APIs
React Frontend Architecture
End-to-End Full-Stack App',
            'duration' => '6 Months',
            'eligibility' => 'UG / PG IT Students',
            'training_mode' => 'Online & Offline',
            'sort_order' => 7,
            'status' => 'active',
            'id' => 7,
        ],
        [
            'title' => 'AI & ML',
            'slug' => 'ai-ml',
            'icon_type' => 'library',
            'icon_ref' => 'ai-ml.svg',
            'short_description' => 'Applied artificial intelligence and machine learning fundamentals with Python libraries.',
            'curriculum' => 'Data Preprocessing & EDA
Supervised & Unsupervised ML
Model Evaluation & Tuning
API Serving & Capstone Project',
            'duration' => '3 Months / 6 Months',
            'eligibility' => 'Python / CS Students',
            'training_mode' => 'Online & Offline',
            'sort_order' => 8,
            'status' => 'active',
            'id' => 8,
        ],
        [
            'title' => 'Flutter',
            'slug' => 'flutter',
            'icon_type' => 'library',
            'icon_ref' => 'flutter.svg',
            'short_description' => 'Build cross-platform Android and iOS mobile applications from a single Dart codebase.',
            'curriculum' => 'Dart Essentials & Widgets
Layouts & Navigation
State Management & APIs
APK Build & Testing',
            'duration' => '3 Months',
            'eligibility' => 'Mobile Learners',
            'training_mode' => 'Online & Offline',
            'sort_order' => 9,
            'status' => 'active',
            'id' => 9,
        ],
        [
            'title' => 'Data Science',
            'slug' => 'data-science',
            'icon_type' => 'library',
            'icon_ref' => 'data-science.svg',
            'short_description' => 'End-to-end data science workflow using Python, Pandas, NumPy, visualization, and modeling.',
            'curriculum' => 'NumPy & Pandas Mastery
Visualization with Matplotlib
Statistical Analysis
Predictive Modeling Project',
            'duration' => '3 Months / 6 Months',
            'eligibility' => 'IT / Analytics Students',
            'training_mode' => 'Online & Offline',
            'sort_order' => 10,
            'status' => 'active',
            'id' => 10,
        ],
        [
            'title' => 'Data Analytics',
            'slug' => 'data-analytics',
            'icon_type' => 'library',
            'icon_ref' => 'data-science.svg',
            'short_description' => 'Practical analytics training with SQL, Excel, Python, dashboards, and business reporting.',
            'curriculum' => 'SQL Querying & Joins
Data Cleaning Workflows
KPI & Dashboard Design
Business Case Reporting',
            'duration' => '3 Months',
            'eligibility' => 'BBA / MBA / IT Students',
            'training_mode' => 'Online & Offline',
            'sort_order' => 11,
            'status' => 'active',
            'id' => 11,
        ],
        [
            'title' => 'Cybersecurity',
            'slug' => 'cybersecurity',
            'icon_type' => 'library',
            'icon_ref' => 'cybersecurity.svg',
            'short_description' => 'Foundational web security, OWASP Top 10 defense, networking, and safe coding practices.',
            'curriculum' => 'Networking & Linux Basics
OWASP Top 10 Vulnerabilities
Secure Auth & Hardening
Security Assessment Lab',
            'duration' => '3 Months',
            'eligibility' => 'IT / CS Students',
            'training_mode' => 'Online & Offline',
            'sort_order' => 12,
            'status' => 'active',
            'id' => 12,
        ],
    ],
    'product_categories' => [
        [
            'id' => 1,
            'name' => 'Business Management',
            'slug' => 'business-management',
            'sort_order' => 1,
            'status' => 'active',
        ],
        [
            'id' => 2,
            'name' => 'Education & Training',
            'slug' => 'education-training',
            'sort_order' => 2,
            'status' => 'active',
        ],
    ],
    'products' => [
        [
            'id' => 1,
            'category_id' => 1,
            'name' => 'Aarnik CRM Suite [Demo]',
            'slug' => 'aarnik-crm-suite-demo',
            'short_description' => 'Demonstration lead, pipeline, and customer follow-up management web platform.',
            'overview' => '<p><strong>Demonstration Product:</strong> A modular CRM interface showcasing enquiry tracking, status pipelines, follow-up reminders, and role-based dashboards. Replace or customize this record in Admin Panel &rarr; Product Management.</p>',
            'features' => 'Lead & enquiry pipeline tracking
Role-based user access
Follow-up reminders & internal notes
CSV export & dashboard charts',
            'benefits' => 'Centralized enquiry visibility
Faster team response cycles
Simple browser-based access',
            'technology_stack' => 'PHP 8, MySQL, Bootstrap 5, JavaScript',
            'is_demo' => 1,
            'is_featured' => 1,
            'sort_order' => 1,
            'status' => 'active',
            'category_name' => 'Business Management',
            'category_slug' => 'business-management',
        ],
        [
            'id' => 2,
            'category_id' => 2,
            'name' => 'Campus Internship Portal [Demo]',
            'slug' => 'campus-internship-portal-demo',
            'short_description' => 'Demonstration training portal for batch schedules, applications, and certificates.',
            'overview' => '<p><strong>Demonstration Product:</strong> Illustrates how institutes or training centers can manage internship tracks, student applications, mentor assignments, and completion tracking.</p>',
            'features' => 'Online application intake
Batch & domain tracking
Status management workflow
Document upload & admin review',
            'benefits' => 'Paperless admissions workflow
Organized trainee records
Fast administrative reporting',
            'technology_stack' => 'PHP 8, Laravel / PDO, MySQL, Bootstrap 5',
            'is_demo' => 1,
            'is_featured' => 1,
            'sort_order' => 2,
            'status' => 'active',
            'category_name' => 'Education & Training',
            'category_slug' => 'education-training',
        ],
    ],
    'portfolio_categories' => [
        [
            'id' => 1,
            'name' => 'Web Applications',
            'slug' => 'web-applications',
            'sort_order' => 1,
            'status' => 'active',
        ],
        [
            'id' => 2,
            'name' => 'Mobile Apps',
            'slug' => 'mobile-apps',
            'sort_order' => 2,
            'status' => 'active',
        ],
        [
            'id' => 3,
            'name' => 'AI & Data',
            'slug' => 'ai-data',
            'sort_order' => 3,
            'status' => 'active',
        ],
    ],
    'portfolio_projects' => [
        [
            'id' => 1,
            'category_id' => 1,
            'title' => 'B2B Inventory & Order Portal [Demo]',
            'slug' => 'b2b-inventory-order-portal-demo',
            'short_description' => 'Demonstration responsive web portal for catalog browsing, stock tracking, and order workflows.',
            'overview' => '<p><strong>Demonstration Project:</strong> Created to illustrate Aarnik Technology\'s approach to modular web engineering. No real client affiliation is implied.</p>',
            'requirements' => 'Role-based buyer and admin dashboards
Real-time stock visibility
Filterable product catalog',
            'implemented_features' => 'Normalized MySQL schema
Secure PDO backend with CSRF protection
Responsive Bootstrap 5 interface
Order status workflow & CSV export',
            'outcomes' => 'Demonstrates clean MVC separation, fast query indexing, and mobile-first usability.',
            'technology_stack' => 'PHP 8, MySQL, Bootstrap 5, AJAX',
            'is_demo' => 1,
            'is_featured' => 1,
            'sort_order' => 1,
            'status' => 'active',
            'category_name' => 'Web Applications',
            'category_slug' => 'web-applications',
        ],
        [
            'id' => 2,
            'category_id' => 2,
            'title' => 'Field Service Companion App [Demo]',
            'slug' => 'field-service-companion-app-demo',
            'short_description' => 'Demonstration cross-platform mobile interface for ticket updates and task checklists.',
            'overview' => '<p><strong>Demonstration Project:</strong> Sample mobile application concept for field technicians managing daily service assignments.</p>',
            'requirements' => 'Offline-friendly task view
Status updates and photo notes
Push notification hooks',
            'implemented_features' => 'Clean Flutter UI components
REST API synchronization pattern
Role-aware task queue',
            'outcomes' => 'Demonstrates consistent cross-platform UX across Android and iOS screen sizes.',
            'technology_stack' => 'Flutter, Dart, REST API, MySQL',
            'is_demo' => 1,
            'is_featured' => 1,
            'sort_order' => 2,
            'status' => 'active',
            'category_name' => 'Mobile Apps',
            'category_slug' => 'mobile-apps',
        ],
        [
            'id' => 3,
            'category_id' => 3,
            'title' => 'Analytics & Enquiry Dashboard [Demo]',
            'slug' => 'analytics-enquiry-dashboard-demo',
            'short_description' => 'Demonstration reporting dashboard tracking monthly enquiries and status funnels.',
            'overview' => '<p><strong>Demonstration Project:</strong> Illustrates interactive Chart.js visualizations connected directly to relational SQL aggregates.</p>',
            'requirements' => 'Date-range filtering
Category & status breakdowns
Exportable summary views',
            'implemented_features' => 'Interactive line and doughnut charts
Server-side SQL aggregation
Responsive card layout',
            'outcomes' => 'Showcases transparent, real-time operational reporting without static mock figures.',
            'technology_stack' => 'Python / PHP, MySQL, Chart.js',
            'is_demo' => 1,
            'is_featured' => 1,
            'sort_order' => 3,
            'status' => 'active',
            'category_name' => 'AI & Data',
            'category_slug' => 'ai-data',
        ],
    ],
    'blog_categories' => [
        [
            'id' => 1,
            'name' => 'Web Engineering',
            'slug' => 'web-engineering',
            'description' => 'Articles on modern backend, frontend, and full-stack development.',
            'sort_order' => 1,
            'status' => 'active',
        ],
        [
            'id' => 2,
            'name' => 'Mobile Development',
            'slug' => 'mobile-development',
            'description' => 'Guides for Flutter, Android, and iOS engineering.',
            'sort_order' => 2,
            'status' => 'active',
        ],
        [
            'id' => 3,
            'name' => 'Career & Internships',
            'slug' => 'career-internships',
            'description' => 'Practical guidance for students and aspiring engineers.',
            'sort_order' => 3,
            'status' => 'active',
        ],
    ],
    'blog_tags' => [
        [
            'id' => 1,
            'name' => 'PHP',
            'slug' => 'php',
        ],
        [
            'id' => 2,
            'name' => 'MySQL',
            'slug' => 'mysql',
        ],
        [
            'id' => 3,
            'name' => 'Security',
            'slug' => 'security',
        ],
        [
            'id' => 4,
            'name' => 'Flutter',
            'slug' => 'flutter',
        ],
        [
            'id' => 5,
            'name' => 'Internship',
            'slug' => 'internship',
        ],
    ],
    'blog_tag_map' => [
        [
            'blog_id' => 1,
            'tag_id' => 1,
        ],
        [
            'blog_id' => 1,
            'tag_id' => 2,
        ],
        [
            'blog_id' => 1,
            'tag_id' => 3,
        ],
        [
            'blog_id' => 2,
            'tag_id' => 4,
        ],
        [
            'blog_id' => 3,
            'tag_id' => 5,
        ],
    ],
    'blogs' => [
        [
            'id' => 1,
            'category_id' => 1,
            'title' => 'Practical Security Basics for PHP & MySQL Web Applications',
            'slug' => 'practical-security-basics-php-mysql',
            'author_name' => 'Aarnik Engineering Team',
            'short_description' => 'A concise checklist covering prepared statements, CSRF tokens, password hashing, safe uploads, and output escaping.',
            'content' => '<p>Building dependable PHP applications requires treating security as part of everyday architecture rather than an afterthought.</p><h3>1. Always Use Prepared Statements</h3><p>Parameterize every query with PDO so untrusted input is never concatenated into SQL strings.</p><h3>2. Escape Output by Default</h3><p>Use <code>htmlspecialchars()</code> with <code>ENT_QUOTES</code> whenever rendering database or user-supplied values in HTML templates.</p><h3>3. Protect State-Changing Forms with CSRF Tokens</h3><p>Verify a session-bound random token on every POST request using <code>hash_equals()</code>.</p><h3>4. Hash Passwords Properly</h3><p>Store passwords exclusively with <code>password_hash()</code> and verify with <code>password_verify()</code>.</p><h3>5. Lock Down File Uploads</h3><p>Validate MIME types using <code>finfo</code>, whitelist extensions, generate random filenames, disable PHP execution in upload folders, and keep private resumes outside the public web root.</p>',
            'published_at' => '2026-12-01',
            'is_featured' => 1,
            'status' => 'published',
            'category_name' => 'Web Engineering',
            'category_slug' => 'web-engineering',
            'views' => 0,
        ],
        [
            'id' => 2,
            'category_id' => 2,
            'title' => 'Choosing Between Flutter, Native Android, and Native iOS',
            'slug' => 'choosing-between-flutter-android-ios',
            'author_name' => 'Aarnik Mobile Team',
            'short_description' => 'How product teams decide between cross-platform velocity and platform-specific native engineering.',
            'content' => '<p>Selecting the right mobile stack depends on your budget, release timeline, hardware integration needs, and team experience.</p><h3>When Flutter Shines</h3><p>Flutter is a strong choice when you need consistent branded UI across both Android and iOS from a single codebase with fast iteration cycles.</p><h3>When Native Kotlin or Swift Fits Best</h3><p>Choose native development when deep OS-level APIs, specialized hardware drivers, or maximum platform-specific fidelity are core requirements.</p>',
            'published_at' => '2026-12-08',
            'is_featured' => 1,
            'status' => 'published',
            'category_name' => 'Mobile Development',
            'category_slug' => 'mobile-development',
            'views' => 0,
        ],
        [
            'id' => 3,
            'category_id' => 3,
            'title' => 'How to Get the Most Out of Your Final-Year IT Internship',
            'slug' => 'maximize-final-year-it-internship',
            'author_name' => 'Aarnik Training Team',
            'short_description' => 'Practical habits—from clean Git commits to real debugging—that turn an academic internship into genuine career readiness.',
            'content' => '<p>A final-year internship is your bridge from classroom theory to production engineering.</p><ul><li><strong>Master Fundamentals First:</strong> Strong SQL, HTTP, Git, and debugging skills transfer across every framework.</li><li><strong>Build One Complete Feature End-to-End:</strong> Database schema, validation, API/controller, UI, and testing.</li><li><strong>Document Your Architecture:</strong> Clear README notes and clean code structure stand out during technical interviews.</li></ul>',
            'published_at' => '2026-12-15',
            'is_featured' => 1,
            'status' => 'published',
            'category_name' => 'Career & Internships',
            'category_slug' => 'career-internships',
            'views' => 0,
        ],
    ],
    'technologies' => [
        [
            'category' => 'Backend',
            'name' => 'PHP 8',
            'icon' => 'bi-filetype-php',
            'description' => 'Modern server-side web engineering.',
            'sort_order' => 1,
            'status' => 'active',
        ],
        [
            'category' => 'Backend',
            'name' => 'Laravel',
            'icon' => 'bi-braces',
            'description' => 'Structured MVC PHP framework.',
            'sort_order' => 2,
            'status' => 'active',
        ],
        [
            'category' => 'Backend',
            'name' => 'Python',
            'icon' => 'bi-filetype-py',
            'description' => 'Backend APIs, automation, and AI.',
            'sort_order' => 3,
            'status' => 'active',
        ],
        [
            'category' => 'Backend',
            'name' => 'Django',
            'icon' => 'bi-layers',
            'description' => 'Batteries-included Python web framework.',
            'sort_order' => 4,
            'status' => 'active',
        ],
        [
            'category' => 'Backend',
            'name' => 'Node.js',
            'icon' => 'bi-hdd-stack',
            'description' => 'Event-driven JavaScript backend runtime.',
            'sort_order' => 5,
            'status' => 'active',
        ],
        [
            'category' => 'Frontend',
            'name' => 'React.js',
            'icon' => 'bi-filetype-jsx',
            'description' => 'Component-driven interactive UIs.',
            'sort_order' => 6,
            'status' => 'active',
        ],
        [
            'category' => 'Frontend',
            'name' => 'Angular',
            'icon' => 'bi-hexagon',
            'description' => 'Enterprise TypeScript SPA framework.',
            'sort_order' => 7,
            'status' => 'active',
        ],
        [
            'category' => 'Frontend',
            'name' => 'Bootstrap 5',
            'icon' => 'bi-bootstrap',
            'description' => 'Responsive grid & UI system.',
            'sort_order' => 8,
            'status' => 'active',
        ],
        [
            'category' => 'Mobile',
            'name' => 'Flutter',
            'icon' => 'bi-phone-flip',
            'description' => 'Cross-platform mobile apps.',
            'sort_order' => 9,
            'status' => 'active',
        ],
        [
            'category' => 'Mobile',
            'name' => 'Android (Kotlin)',
            'icon' => 'bi-android2',
            'description' => 'Native Android development.',
            'sort_order' => 10,
            'status' => 'active',
        ],
        [
            'category' => 'Mobile',
            'name' => 'iOS (Swift)',
            'icon' => 'bi-apple',
            'description' => 'Native iOS development.',
            'sort_order' => 11,
            'status' => 'active',
        ],
        [
            'category' => 'Database',
            'name' => 'MySQL',
            'icon' => 'bi-database',
            'description' => 'Normalized relational database.',
            'sort_order' => 12,
            'status' => 'active',
        ],
        [
            'category' => 'Database',
            'name' => 'PostgreSQL',
            'icon' => 'bi-database-check',
            'description' => 'Advanced relational data storage.',
            'sort_order' => 13,
            'status' => 'active',
        ],
        [
            'category' => 'Database',
            'name' => 'MongoDB',
            'icon' => 'bi-diagram-3',
            'description' => 'Flexible document database.',
            'sort_order' => 14,
            'status' => 'active',
        ],
        [
            'category' => 'AI & Data',
            'name' => 'Machine Learning',
            'icon' => 'bi-robot',
            'description' => 'Applied ML models & analytics.',
            'sort_order' => 15,
            'status' => 'active',
        ],
        [
            'category' => 'AI & Data',
            'name' => 'Data Analytics',
            'icon' => 'bi-bar-chart-line',
            'description' => 'Business reporting & insights.',
            'sort_order' => 16,
            'status' => 'active',
        ],
    ],
    'infrastructure' => [
        [
            'title' => 'Development Workstations & Labs',
            'category' => 'Workspace',
            'description' => 'Modern collaborative workstations equipped for full-stack web, mobile, and AI/ML development workflows.',
            'icon' => 'bi-pc-display',
            'sort_order' => 1,
            'status' => 'active',
        ],
        [
            'title' => 'Version Control & CI Workflow',
            'category' => 'Engineering',
            'description' => 'Structured Git repositories, branching standards, code reviews, and repeatable deployment checklists.',
            'icon' => 'bi-git',
            'sort_order' => 2,
            'status' => 'active',
        ],
        [
            'title' => 'Security & Data Protection',
            'category' => 'Security',
            'description' => 'Environment-isolated configs, role-based access controls, regular backups, and secure upload handling.',
            'icon' => 'bi-shield-check',
            'sort_order' => 3,
            'status' => 'active',
        ],
        [
            'title' => 'Training & Mentorship Rooms',
            'category' => 'Training',
            'description' => 'Dedicated spaces for interactive workshops, code walkthroughs, and final-year internship mentorship.',
            'icon' => 'bi-easel',
            'sort_order' => 4,
            'status' => 'active',
        ],
    ],
    'engagement_models' => [
        [
            'title' => 'Fixed Scope Project',
            'slug' => 'fixed-scope-project',
            'subtitle' => 'Clear deliverables, timeline, and budget upfront',
            'description' => 'Ideal when requirements and project milestones are clearly defined before development begins.',
            'features' => 'Detailed scope document
Milestone-based progress reviews
Predictable budget and schedule
Structured handover & QA',
            'best_for' => 'Small to medium web apps, portals, and defined MVPs',
            'icon' => 'bi-clipboard-check',
            'sort_order' => 1,
            'status' => 'active',
        ],
        [
            'title' => 'Dedicated Team',
            'slug' => 'dedicated-team',
            'subtitle' => 'Extended engineering capacity aligned to your roadmap',
            'description' => 'Work directly with dedicated developers integrated into your daily standups, task boards, and release cycles.',
            'features' => 'Direct communication with engineers
Flexible sprint prioritization
Long-term product continuity
Regular progress reporting',
            'best_for' => 'Ongoing SaaS products and enterprise platforms',
            'icon' => 'bi-people',
            'sort_order' => 2,
            'status' => 'active',
        ],
        [
            'title' => 'Time & Material',
            'slug' => 'time-and-material',
            'subtitle' => 'Adaptive development for evolving requirements',
            'description' => 'Pay for actual engineering effort as your product evolves through discovery, prototyping, and iterative feedback.',
            'features' => 'Agile sprint flexibility
Transparent effort logs
Easy scope refinement
Ideal for R&D and AI exploration',
            'best_for' => 'Early-stage products and dynamic feature roadmaps',
            'icon' => 'bi-clock-history',
            'sort_order' => 3,
            'status' => 'active',
        ],
    ],
    'clients' => [
        [
            'name' => 'Demo Partner A [Replace in Admin]',
            'industry' => 'Manufacturing',
            'description' => 'Placeholder client entry. Update with verified partner details.',
            'is_demo' => 1,
            'sort_order' => 1,
            'status' => 'active',
        ],
        [
            'name' => 'Demo Partner B [Replace in Admin]',
            'industry' => 'Education',
            'description' => 'Placeholder client entry. Update with verified partner details.',
            'is_demo' => 1,
            'sort_order' => 2,
            'status' => 'active',
        ],
        [
            'name' => 'Demo Partner C [Replace in Admin]',
            'industry' => 'Retail & E-Commerce',
            'description' => 'Placeholder client entry. Update with verified partner details.',
            'is_demo' => 1,
            'sort_order' => 3,
            'status' => 'active',
        ],
        [
            'name' => 'Demo Partner D [Replace in Admin]',
            'industry' => 'Healthcare',
            'description' => 'Placeholder client entry. Update with verified partner details.',
            'is_demo' => 1,
            'sort_order' => 4,
            'status' => 'active',
        ],
    ],
    'testimonials' => [
        [
            'author_name' => 'Demo Feedback Entry',
            'role_company' => 'Replace via Admin Panel',
            'quote' => 'Placeholder testimonial demonstrating the approved feedback layout. Replace this with verified client or trainee testimonials before public launch.',
            'rating' => null,
            'is_demo' => 1,
            'sort_order' => 1,
            'status' => 'approved',
        ],
        [
            'author_name' => 'Sample Trainee Review',
            'role_company' => 'Internship Program [Demo]',
            'quote' => 'Placeholder trainee note showing how internship feedback appears once approved by an administrator.',
            'rating' => null,
            'is_demo' => 1,
            'sort_order' => 2,
            'status' => 'approved',
        ],
    ],
    'team_members' => [
        [
            'name' => 'Leadership Member [Demo]',
            'designation' => 'Managing Director / CEO',
            'department' => 'Leadership',
            'bio' => 'Placeholder profile. Replace with actual leadership name, photo, and bio in Admin Panel.',
            'is_demo' => 1,
            'sort_order' => 1,
            'status' => 'active',
        ],
        [
            'name' => 'Engineering Lead [Demo]',
            'designation' => 'Lead Full-Stack Developer',
            'department' => 'Engineering',
            'bio' => 'Placeholder profile for web and backend architecture leadership.',
            'is_demo' => 1,
            'sort_order' => 2,
            'status' => 'active',
        ],
        [
            'name' => 'Mobile Lead [Demo]',
            'designation' => 'Mobile App Architect',
            'department' => 'Mobile',
            'bio' => 'Placeholder profile for Flutter, Android, and iOS delivery.',
            'is_demo' => 1,
            'sort_order' => 3,
            'status' => 'active',
        ],
        [
            'name' => 'Training Mentor [Demo]',
            'designation' => 'Technical Trainer & Mentor',
            'department' => 'Training',
            'bio' => 'Placeholder profile for industrial training and internship mentorship.',
            'is_demo' => 1,
            'sort_order' => 4,
            'status' => 'active',
        ],
    ],
    'company_gallery' => [
        [
            'title' => 'Tech Workshop Session [Demo]',
            'category' => 'Workshops',
            'caption' => 'Placeholder gallery item showcasing technical workshops and knowledge sharing.',
            'event_date' => '2026-10-15',
            'is_demo' => 1,
            'sort_order' => 1,
            'status' => 'active',
        ],
        [
            'title' => 'Internship Orientation [Demo]',
            'category' => 'Training',
            'caption' => 'Placeholder gallery item representing student orientation and onboarding.',
            'event_date' => '2026-11-05',
            'is_demo' => 1,
            'sort_order' => 2,
            'status' => 'active',
        ],
        [
            'title' => 'Team Collaboration Day [Demo]',
            'category' => 'Culture',
            'caption' => 'Placeholder gallery item for team culture highlights.',
            'event_date' => '2026-11-20',
            'is_demo' => 1,
            'sort_order' => 3,
            'status' => 'active',
        ],
    ],
    'company_apps' => [
        [
            'name' => 'Aarnik Task Tracker [Demo]',
            'platform' => 'Android / Web',
            'category' => 'Productivity',
            'short_description' => 'Demonstration productivity app concept for internal task checklists and team updates.',
            'is_demo' => 1,
            'sort_order' => 1,
            'status' => 'active',
        ],
        [
            'name' => 'Aarnik Learn Companion [Demo]',
            'platform' => 'Android / iOS',
            'category' => 'Education',
            'short_description' => 'Demonstration companion app concept for internship schedules and learning resources.',
            'is_demo' => 1,
            'sort_order' => 2,
            'status' => 'active',
        ],
    ],
    'jobs' => [
        [
            'id' => 1,
            'title' => 'PHP / Laravel Developer',
            'slug' => 'php-laravel-developer',
            'department' => 'Web Development',
            'location' => 'Ahmedabad, India',
            'employment_type' => 'Full-Time',
            'experience' => '1 - 3 Years',
            'description' => '<p>We are looking for a motivated PHP / Laravel developer to build secure web applications, APIs, and CMS platforms using clean coding practices.</p>',
            'required_skills' => 'PHP 8.x, Laravel, MySQL, PDO, HTML5, CSS3, JavaScript, Bootstrap 5, Git',
            'responsibilities' => 'Develop and maintain scalable web modules
Write secure prepared SQL queries
Collaborate with UI/UX designers and QA
Optimize database queries and page speed',
            'deadline' => '2027-03-31',
            'sort_order' => 1,
            'status' => 'active',
        ],
        [
            'id' => 2,
            'title' => 'Flutter Mobile App Developer',
            'slug' => 'flutter-mobile-app-developer',
            'department' => 'Mobile Development',
            'location' => 'Ahmedabad, India',
            'employment_type' => 'Full-Time',
            'experience' => '1 - 3 Years',
            'description' => '<p>Join our mobile team to build smooth, responsive Android and iOS applications using Flutter and modern state management.</p>',
            'required_skills' => 'Flutter, Dart, REST APIs, Git, Firebase, Provider / Bloc',
            'responsibilities' => 'Implement pixel-accurate mobile interfaces
Integrate REST APIs and offline caching
Perform multi-device testing and debugging
Prepare release builds for Play Store / App Store',
            'deadline' => '2027-03-31',
            'sort_order' => 2,
            'status' => 'active',
        ],
        [
            'id' => 3,
            'title' => 'Python / AI-ML Intern & Trainee Engineer',
            'slug' => 'python-ai-ml-trainee',
            'department' => 'AI & Data',
            'location' => 'Ahmedabad, India',
            'employment_type' => 'Full-Time / Internship',
            'experience' => '0 - 1 Year',
            'description' => '<p>An opportunity for strong Python enthusiasts to contribute to automation scripts, backend APIs, and applied ML prototypes.</p>',
            'required_skills' => 'Python 3, SQL, FastAPI or Django, Basic ML concepts, Git',
            'responsibilities' => 'Assist in data cleaning and prototyping
Build clean API wrappers for backend tasks
Document experiments and test results
Learn production engineering standards',
            'deadline' => '2027-03-31',
            'sort_order' => 3,
            'status' => 'active',
        ],
    ],
    'faqs' => [
        [
            'id' => 1,
            'category' => 'Services',
            'question' => 'What IT services does Aarnik Technology provide?',
            'answer' => 'We provide web development, mobile app development (Flutter, Android, iOS), AI/ML solutions, custom software, e-commerce, and digital marketing services.',
            'sort_order' => 1,
            'status' => 'active',
        ],
        [
            'id' => 2,
            'category' => 'Internships',
            'question' => 'Who can apply for an IT internship at Aarnik Technology?',
            'answer' => 'Students pursuing Diploma, BE, BTech, BCA, BSc IT, BBA, MBA, MCA, or MSc IT can apply for our 120-hour NEP, 3-month, and 6-month internship programs.',
            'sort_order' => 2,
            'status' => 'active',
        ],
        [
            'id' => 3,
            'category' => 'Training',
            'question' => 'Are internship and training batches available online and offline?',
            'answer' => 'Yes. We offer offline mentored sessions at our Navrangpura, Ahmedabad office as well as live online training batches.',
            'sort_order' => 3,
            'status' => 'active',
        ],
        [
            'id' => 4,
            'category' => 'Projects',
            'question' => 'How can I request a project quote?',
            'answer' => 'Reach us through our Contact page, email info@aarniktechnology.com, or call/WhatsApp +91 9586248516.',
            'sort_order' => 4,
            'status' => 'active',
        ],
    ],
    'workshops' => [],
    'hire_roles' => [
        [
            'slug' => 'php-laravel-developer',
            'title' => 'PHP / Laravel Developer',
            'short_description' => 'Hire experienced PHP 8 and Laravel developers for secure web platforms, APIs, and CMS applications.',
            'skills' => 'PHP 8
Laravel
MySQL
PDO
REST APIs
Bootstrap 5',
            'status' => 'active',
        ],
        [
            'slug' => 'graphic-designer',
            'title' => 'Graphic Designer',
            'short_description' => 'Creative designers for corporate branding, UI assets, social media creatives, and marketing collateral.',
            'skills' => 'Figma
Photoshop
Illustrator
UI Design
Brand Identity',
            'status' => 'active',
        ],
        [
            'slug' => 'content-writer',
            'title' => 'Content Writer',
            'short_description' => 'Technical and marketing writers creating clear website copy, blogs, and SEO-aligned content.',
            'skills' => 'SEO Writing
Technical Blogs
Website Copy
Research',
            'status' => 'active',
        ],
        [
            'slug' => 'social-media-manager',
            'title' => 'Social Media Manager',
            'short_description' => 'Strategic social media managers for consistent content calendars and audience engagement.',
            'skills' => 'Content Strategy
LinkedIn
Instagram
Analytics',
            'status' => 'active',
        ],
        [
            'slug' => 'business-development-executive',
            'title' => 'Business Development Executive',
            'short_description' => 'Growth-focused professionals supporting client outreach, proposals, and partnership building.',
            'skills' => 'Client Communication
Lead Management
Proposals
CRM',
            'status' => 'active',
        ],
    ],
    'navigation_items' => [
        [
            'id' => 1,
            'location' => 'header',
            'label' => 'Home',
            'url' => '/',
            'icon' => null,
            'is_dynamic' => 0,
            'sort_order' => 1,
            'status' => 'active',
        ],
        [
            'id' => 2,
            'location' => 'header',
            'label' => 'About Us',
            'url' => '/about',
            'icon' => null,
            'is_dynamic' => 0,
            'sort_order' => 2,
            'status' => 'active',
        ],
        [
            'id' => 3,
            'location' => 'header',
            'label' => 'Services',
            'url' => '/services',
            'icon' => null,
            'is_dynamic' => 1,
            'sort_order' => 3,
            'status' => 'active',
        ],
        [
            'id' => 4,
            'location' => 'header',
            'label' => 'Internship',
            'url' => '/internship-list',
            'icon' => null,
            'is_dynamic' => 1,
            'sort_order' => 4,
            'status' => 'active',
        ],
        [
            'id' => 5,
            'location' => 'header',
            'label' => 'Products',
            'url' => '/products',
            'icon' => null,
            'is_dynamic' => 0,
            'sort_order' => 5,
            'status' => 'active',
        ],
        [
            'id' => 6,
            'location' => 'header',
            'label' => 'Portfolio',
            'url' => '/portfolio',
            'icon' => null,
            'is_dynamic' => 0,
            'sort_order' => 6,
            'status' => 'active',
        ],
        [
            'id' => 7,
            'location' => 'header',
            'label' => 'Blogs',
            'url' => '/blogs',
            'icon' => null,
            'is_dynamic' => 0,
            'sort_order' => 7,
            'status' => 'active',
        ],
        [
            'id' => 8,
            'location' => 'header',
            'label' => 'Careers',
            'url' => '/careers',
            'icon' => null,
            'is_dynamic' => 0,
            'sort_order' => 8,
            'status' => 'active',
        ],
        [
            'id' => 9,
            'location' => 'header',
            'label' => 'Contact Us',
            'url' => '/contact',
            'icon' => null,
            'is_dynamic' => 0,
            'sort_order' => 9,
            'status' => 'active',
        ],
        [
            'id' => 10,
            'location' => 'footer_company',
            'label' => 'About Us',
            'url' => '/about',
            'icon' => null,
            'is_dynamic' => 0,
            'sort_order' => 1,
            'status' => 'active',
        ],
        [
            'id' => 11,
            'location' => 'footer_company',
            'label' => 'CEO Message',
            'url' => '/ceo',
            'icon' => null,
            'is_dynamic' => 0,
            'sort_order' => 2,
            'status' => 'active',
        ],
        [
            'id' => 12,
            'location' => 'footer_company',
            'label' => 'Infrastructure',
            'url' => '/infrastructure',
            'icon' => null,
            'is_dynamic' => 0,
            'sort_order' => 3,
            'status' => 'active',
        ],
        [
            'id' => 13,
            'location' => 'footer_company',
            'label' => 'Engagement Model',
            'url' => '/engagement-model',
            'icon' => null,
            'is_dynamic' => 0,
            'sort_order' => 4,
            'status' => 'active',
        ],
        [
            'id' => 14,
            'location' => 'footer_company',
            'label' => 'Our Team',
            'url' => '/team',
            'icon' => null,
            'is_dynamic' => 0,
            'sort_order' => 5,
            'status' => 'active',
        ],
        [
            'id' => 15,
            'location' => 'footer_company',
            'label' => 'Life at Aarnik Technology',
            'url' => '/life-at-aarnik-technology',
            'icon' => null,
            'is_dynamic' => 0,
            'sort_order' => 6,
            'status' => 'active',
        ],
        [
            'id' => 16,
            'location' => 'footer_quick',
            'label' => 'Internship Programs',
            'url' => '/internship-list',
            'icon' => null,
            'is_dynamic' => 0,
            'sort_order' => 1,
            'status' => 'active',
        ],
        [
            'id' => 17,
            'location' => 'footer_quick',
            'label' => 'Internship in Ahmedabad',
            'url' => '/internship-in-ahmedabad',
            'icon' => null,
            'is_dynamic' => 0,
            'sort_order' => 2,
            'status' => 'active',
        ],
        [
            'id' => 18,
            'location' => 'footer_quick',
            'label' => 'Products',
            'url' => '/products',
            'icon' => null,
            'is_dynamic' => 0,
            'sort_order' => 3,
            'status' => 'active',
        ],
        [
            'id' => 19,
            'location' => 'footer_quick',
            'label' => 'Portfolio',
            'url' => '/portfolio',
            'icon' => null,
            'is_dynamic' => 0,
            'sort_order' => 4,
            'status' => 'active',
        ],
        [
            'id' => 20,
            'location' => 'footer_quick',
            'label' => 'Our Clients',
            'url' => '/our-clients',
            'icon' => null,
            'is_dynamic' => 0,
            'sort_order' => 5,
            'status' => 'active',
        ],
        [
            'id' => 21,
            'location' => 'footer_quick',
            'label' => 'Tools & Technologies',
            'url' => '/tool-technologies',
            'icon' => null,
            'is_dynamic' => 0,
            'sort_order' => 6,
            'status' => 'active',
        ],
        [
            'id' => 22,
            'location' => 'footer_quick',
            'label' => 'Testimonials',
            'url' => '/testimonials',
            'icon' => null,
            'is_dynamic' => 0,
            'sort_order' => 7,
            'status' => 'active',
        ],
        [
            'id' => 23,
            'location' => 'footer_quick',
            'label' => 'Our Apps',
            'url' => '/our-apps',
            'icon' => null,
            'is_dynamic' => 0,
            'sort_order' => 8,
            'status' => 'active',
        ],
        [
            'id' => 24,
            'location' => 'footer_quick',
            'label' => 'Blogs',
            'url' => '/blogs',
            'icon' => null,
            'is_dynamic' => 0,
            'sort_order' => 9,
            'status' => 'active',
        ],
        [
            'id' => 25,
            'location' => 'footer_quick',
            'label' => 'Careers',
            'url' => '/careers',
            'icon' => null,
            'is_dynamic' => 0,
            'sort_order' => 10,
            'status' => 'active',
        ],
        [
            'id' => 26,
            'location' => 'footer_legal',
            'label' => 'Privacy Policy',
            'url' => '/privacy-policy',
            'icon' => null,
            'is_dynamic' => 0,
            'sort_order' => 1,
            'status' => 'active',
        ],
        [
            'id' => 27,
            'location' => 'footer_legal',
            'label' => 'Terms & Conditions',
            'url' => '/terms-and-conditions',
            'icon' => null,
            'is_dynamic' => 0,
            'sort_order' => 2,
            'status' => 'active',
        ],
    ],
    'seo_metadata' => [
        'home' => [
            'page_key' => 'home',
            'page_label' => 'Homepage',
            'meta_title' => 'Aarnik Technology | Web, Mobile, AI/ML & IT Training Company',
            'meta_description' => 'Aarnik Technology builds secure web applications, mobile apps, AI/ML solutions, digital marketing strategies, and practical industrial internships.',
            'robots' => 'index,follow',
        ],
        'about' => [
            'page_key' => 'about',
            'page_label' => 'About Us',
            'meta_title' => 'About Us | Aarnik Technology',
            'meta_description' => 'Learn about Aarnik Technology, our mission, vision, core values, and engineering philosophy.',
            'robots' => 'index,follow',
        ],
        'ceo' => [
            'page_key' => 'ceo',
            'page_label' => 'CEO Message',
            'meta_title' => 'CEO Message | Aarnik Technology',
            'meta_description' => 'Leadership message from Aarnik Technology on quality engineering and long-term partnership.',
            'robots' => 'index,follow',
        ],
        'services' => [
            'page_key' => 'services',
            'page_label' => 'Services',
            'meta_title' => 'IT Services | Web, Mobile & Digital Marketing | Aarnik Technology',
            'meta_description' => 'Explore our complete catalogue of 17 web development, mobile app development, and digital marketing services.',
            'robots' => 'index,follow',
        ],
        'internship-list' => [
            'page_key' => 'internship-list',
            'page_label' => 'Internship List',
            'meta_title' => 'Internship & Industrial Training Programs | Aarnik Technology',
            'meta_description' => 'Explore NEP 120-hour, semester, summer, winter, and final-year IT internships in Python, Laravel, React, Node.js, MERN, Flutter, AI/ML, and Cybersecurity.',
            'robots' => 'index,follow',
        ],
        'internship-in-ahmedabad' => [
            'page_key' => 'internship-in-ahmedabad',
            'page_label' => 'Internship in Ahmedabad',
            'meta_title' => 'IT Internship in Ahmedabad | Aarnik Technology',
            'meta_description' => 'Practical online and offline IT internships and final-year project training in Ahmedabad.',
            'robots' => 'index,follow',
        ],
        'products' => [
            'page_key' => 'products',
            'page_label' => 'Products',
            'meta_title' => 'Software Products | Aarnik Technology',
            'meta_description' => 'Explore software solutions and demonstration products by Aarnik Technology.',
            'robots' => 'index,follow',
        ],
        'portfolio' => [
            'page_key' => 'portfolio',
            'page_label' => 'Portfolio',
            'meta_title' => 'Portfolio & Showcase | Aarnik Technology',
            'meta_description' => 'Explore demonstration web, mobile, and analytics projects engineered by Aarnik Technology.',
            'robots' => 'index,follow',
        ],
        'blogs' => [
            'page_key' => 'blogs',
            'page_label' => 'Blogs',
            'meta_title' => 'Blogs & Technical Insights | Aarnik Technology',
            'meta_description' => 'Read practical articles on web development, mobile apps, security, and IT careers.',
            'robots' => 'index,follow',
        ],
        'infrastructure' => [
            'page_key' => 'infrastructure',
            'page_label' => 'Infrastructure',
            'meta_title' => 'Infrastructure | Aarnik Technology',
            'meta_description' => 'Overview of our engineering environment, security practices, and training facilities.',
            'robots' => 'index,follow',
        ],
        'engagement-model' => [
            'page_key' => 'engagement-model',
            'page_label' => 'Engagement Model',
            'meta_title' => 'Engagement Models | Aarnik Technology',
            'meta_description' => 'Flexible fixed-scope, dedicated team, and time & material engagement models.',
            'robots' => 'index,follow',
        ],
        'our-clients' => [
            'page_key' => 'our-clients',
            'page_label' => 'Our Clients',
            'meta_title' => 'Our Clients | Aarnik Technology',
            'meta_description' => 'Organizations and industries served by Aarnik Technology.',
            'robots' => 'index,follow',
        ],
        'tool-technologies' => [
            'page_key' => 'tool-technologies',
            'page_label' => 'Tools & Technologies',
            'meta_title' => 'Tools & Technologies | Aarnik Technology',
            'meta_description' => 'Modern programming languages, frameworks, mobile platforms, and databases we work with.',
            'robots' => 'index,follow',
        ],
        'testimonials' => [
            'page_key' => 'testimonials',
            'page_label' => 'Testimonials',
            'meta_title' => 'Testimonials | Aarnik Technology',
            'meta_description' => 'Approved feedback from clients and internship participants.',
            'robots' => 'index,follow',
        ],
        'team' => [
            'page_key' => 'team',
            'page_label' => 'Our Team',
            'meta_title' => 'Our Team | Aarnik Technology',
            'meta_description' => 'Meet the engineers, architects, and mentors behind Aarnik Technology.',
            'robots' => 'index,follow',
        ],
        'life-at-aarnik-technology' => [
            'page_key' => 'life-at-aarnik-technology',
            'page_label' => 'Life at Aarnik Technology',
            'meta_title' => 'Life at Aarnik Technology | Culture & Gallery',
            'meta_description' => 'Explore workshops, training moments, and team culture at Aarnik Technology.',
            'robots' => 'index,follow',
        ],
        'our-apps' => [
            'page_key' => 'our-apps',
            'page_label' => 'Our Apps',
            'meta_title' => 'Our Apps | Aarnik Technology',
            'meta_description' => 'Mobile applications and demonstration apps by Aarnik Technology.',
            'robots' => 'index,follow',
        ],
        'careers' => [
            'page_key' => 'careers',
            'page_label' => 'Careers',
            'meta_title' => 'Careers & Open Positions | Aarnik Technology',
            'meta_description' => 'Explore open engineering and internship opportunities at Aarnik Technology.',
            'robots' => 'index,follow',
        ],
        'contact' => [
            'page_key' => 'contact',
            'page_label' => 'Contact Us',
            'meta_title' => 'Contact Us & Get a Quote | Aarnik Technology',
            'meta_description' => 'Reach Aarnik Technology for web, mobile, AI/ML, digital marketing, or internship enquiries.',
            'robots' => 'index,follow',
        ],
    ],
];
