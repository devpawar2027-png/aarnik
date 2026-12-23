# Aarnik Technology â€” PHP 8 + MySQL Corporate Website & CMS

Production-structured Core PHP 8 + MySQL (PDO) migration of the Aarnik Technology Next.js application (`../nextjs_ref/`), running natively on **XAMPP Apache + MySQL** with zero Node.js runtime required.

## Quick XAMPP Setup
1. Sync `c:\arnik\aarnik1` to `C:\xampp\htdocs\aarnik` (preserve existing `.env` and `storage/private/installed.lock`):
   ```powershell
   robocopy "c:\arnik\aarnik1" "C:\xampp\htdocs\aarnik" /E /XF ".env" "installed.lock" /XD "logs" "private" /R:1 /W:1
   ```
2. Start **Apache** and **MySQL** in XAMPP (ensure `mod_rewrite` is enabled).
3. For a **fresh install**, open `http://localhost/aarnik/install` to create `aarnik_php_db`, seed data, create your Super Admin account (`password_hash`), and lock the installer.
4. For an **existing database**, apply the safe incremental migrations (never drops or truncates tables):
   ```powershell
   Get-Content "C:\xampp\htdocs\aarnik\database\migrations\001_redesign_upgrade.sql" -Raw | C:\xampp\mysql\bin\mysql.exe -u root aarnik_php_db
   Get-Content "C:\xampp\htdocs\aarnik\database\migrations\002_official_company_info.sql" -Raw | C:\xampp\mysql\bin\mysql.exe -u root aarnik_php_db
   Get-Content "C:\xampp\htdocs\aarnik\database\migrations\003_nextjs_parity_modules.sql" -Raw | C:\xampp\mysql\bin\mysql.exe -u root aarnik_php_db
   ```
5. Open:
   - Public Website: `http://localhost/aarnik/`
   - Admin Panel: `http://localhost/aarnik/admin`

## Architecture Summary
- **PHP Files:** 68
- **Registered Routes (GET/POST):** 108
- **MySQL Tables (schema + migrations):** 59
- **Admin CRUD Resources:** 42 (plus Dashboard, Media Manager, Admin Users, Roles & Permissions, Profile/Password)
- **Local Tech SVG Icons:** 24
- **Studio Service Banners (JPG):** 13 / 17 (remaining 4 use matching styled studio fallback cards; Admin uploads always take priority)
- **About SVG Illustrations:** 6
- **Brand Colors (extracted from original logo PNG):** Corporate Blue `#2C4E84`, Brand Red `#ED3237`

## Security Controls
- PDO prepared statements across all database operations.
- CSRF token verification on all state-changing POST forms.
- `password_hash()` / `password_verify()`, session ID regeneration, HttpOnly/SameSite cookies, login rate limiting, hashed Remember Me tokens.
- Role-based access control (`roles`, `permissions`, `role_permissions`) and `activity_logs` audit trail.
- Upload MIME/extension/size validation, `public/uploads/.htaccess` disables PHP execution, private resumes stored under `storage/private/uploads/`.
- Apache `.htaccess` blocks direct access to `.env`, `app/`, `config/`, `routes/`, `database/`, and `storage/`.

---

# Migration Checklist â€” `nextjs_ref` â†’ `aarnik1` (PHP + MySQL)

| Area | Original Source | PHP Implementation | DB Dependency | Migration Status | Visual Verification | Functional Verification | Remaining Issues |
|---|---|---|---|---|---|---|---|
| Header (Top Bar + White Nav) | `components/layout/Header.tsx` | `app/views/layouts/public.php`, `public/assets/css/site.css` | `website_settings`, `services` | Implemented | Blocked (no live browser) | Blocked (no XAMPP in sandbox) | Verify live click/hover after sync |
| Services Mega Menu (Compact 3-Col) | `components/layout/Header.tsx` | `app/views/layouts/public.php`, `app/services/IconLibrary.php` | `services`, `service_categories` | Implemented | Blocked | Blocked | 24 local SVG icons ready |
| Footer (4-Col + 4 Social Links) | `components/layout/Footer.tsx` | `app/views/layouts/public.php` | `website_settings`, `services` | Implemented | Blocked | Blocked | GitHub icon removed per request |
| Homepage (Slider/Tabs/Portfolio/Testi/Contact) | `app/page.tsx` | `app/views/public/home.php` | `hero_slides`, `homepage_sections`, `services`, `portfolio_projects`, `testimonials`, `blogs` | Implemented | Blocked | Blocked | Auto-scroll JS wired |
| Services List & Detail (`/service-list`, `/services/{slug}`) | `app/service-list/page.tsx`, `app/services/[slug]/page.tsx` | `app/views/public/services.php`, `service_detail.php` | `services`, `service_features`, `service_technologies`, `service_faqs` | Implemented | Blocked | Blocked | 13/17 JPG banners generated; 4 quota-limited fallback cards |
| Company Pages (10 pages) | `app/about`, `ceo`, `infrastructure`, `engagement-model`, `clients`, `technologies`, `testimonials`, `team`, `life-*`, `our-apps` | `PublicController.php`, `page.php`, `simple_grid.php`, `engagement_models.php`, `technologies.php` | `pages`, `infrastructure`, `engagement_models`, `clients`, `technologies`, `testimonials`, `team_members`, `company_gallery`, `company_apps` | Implemented | Blocked | Blocked | Original `akash-padhiyar-ceo.svg` intentionally excluded |
| Products, Portfolio, Blogs | `app/products`, `portfolio`, `blog` | `products.php`, `portfolio.php`, `blogs.php` + detail views | `products`, `portfolio_projects`, `blogs` | Implemented | Blocked | Blocked | Demo items clearly labeled |
| Career, Internship, Training, Hire Roles | `app/careers`, `internship*`, `training*`, `hire/[role]` | `careers.php`, `apply_job.php`, `internships.php`, `apply_internship.php`, `training.php`, `hire_role.php` | `jobs`, `job_applications`, `internships`, `internship_applications`, `training_programs`, `training_applications`, `hire_roles` | Implemented | Blocked | Blocked | Resume uploads stored privately |
| FAQs & Workshops | `app/faq`, `workshops` | `faqs.php`, `workshops.php` | `faqs`, `workshops` | Implemented | Blocked | Blocked | Seeded via migration 003 |
| Admin Panel (Collapsible Accordion Sidebar) | `components/admin/AdminSidebar.tsx`, `app/admin/**` | `app/views/layouts/admin.php`, `AdminCrudController.php`, `AdminResources.php`, `AdminDashboardController.php` | All 55 MySQL tables | Implemented | Blocked | Blocked | Standard PHP CRUD forms (no React WYSIWYG/QR canvas widgets) |
| REST API Endpoints | `app/api/**` | `ApiController.php`, `FormController.php` | MySQL via PDO | Implemented | N/A | Blocked | Admin `/api/admin/*` handled via `/admin/m/*` |

---

# Route Mapping â€” Next.js (`nextjs_ref`) â†’ PHP (`aarnik1`)

- **Original Next.js public pages discovered:** 56
- **Original Next.js admin pages discovered:** 125
- **Original Next.js API routes discovered:** 103
- **Implemented PHP routes (`routes/web.php`):** 108

## Public Routes
| Next.js Route | PHP Route | Status |
|---|---|---|
| `/` | `/` | Implemented |
| `/about` | `/about` | Implemented |
| `/apps` | `/apps` | Implemented |
| `/blog` | `/blog` | Implemented |
| `/blog/[slug]` | `/blog/{slug}` | Implemented |
| `/career` | `/career` | Implemented |
| `/careers` | `/careers` | Implemented |
| `/careers/[slug]` | `/careers/{slug}` | Implemented |
| `/ceo` | `/ceo` | Implemented |
| `/clients` | `/clients` | Implemented |
| `/company/ceo` | `/company/ceo` | Implemented |
| `/company/engagement-model` | `/company/engagement-model` | Implemented |
| `/company/infrastructure` | `/company/infrastructure` | Implemented |
| `/company/life-at-aarnik` | `/company/life-at-aarnik` | Implemented |
| `/company/team` | `/company/team` | Implemented |
| `/contact` | `/contact` | Implemented |
| `/engagement-model` | `/engagement-model` | Implemented |
| `/faq` | `/faq` | Implemented |
| `/faqs` | `/faqs` | Implemented |
| `/gallery` | `/gallery` | Implemented |
| `/get-a-quote` | `/get-a-quote` | Implemented |
| `/hire/[role]` | `/hire/{role}` | Implemented |
| `/infrastructure` | `/infrastructure` | Implemented |
| `/internship` | `/internship` | Implemented |
| `/internship-in-ahmedabad` | `/internship-in-ahmedabad` | Implemented |
| `/internship-list` | `/internship-list` | Implemented |
| `/internship/[slug]` | `/internship/{slug}` | Implemented |
| `/internship/[slug]/apply` | `/internship/{slug}/apply` | Implemented |
| `/internships` | `/internships` | Implemented |
| `/life-at-aarnik-technology` | `/life-at-aarnik-technology` | Implemented |
| `/life-at-company` | `/life-at-company` | Implemented |
| `/lift-at-akash-technolabs` | `/lift-at-akash-technolabs` | Consolidated / Pending |
| `/our-apps` | `/our-apps` | Implemented |
| `/our-clients` | `/our-clients` | Implemented |
| `/our-team` | `/our-team` | Implemented |
| `/portfolio` | `/portfolio` | Implemented |
| `/portfolio/[slug]` | `/portfolio/{slug}` | Implemented |
| `/privacy` | `/privacy` | Implemented |
| `/privacy-policy` | `/privacy-policy` | Implemented |
| `/products` | `/products` | Implemented |
| `/products/[slug]` | `/products/{slug}` | Implemented |
| `/quote` | `/quote` | Implemented |
| `/service-list` | `/service-list` | Implemented |
| `/services` | `/services` | Implemented |
| `/services/[slug]` | `/services/{slug}` | Implemented |
| `/team` | `/team` | Implemented |
| `/technologies` | `/technologies` | Implemented |
| `/terms` | `/terms` | Implemented |
| `/terms-and-conditions` | `/terms-and-conditions` | Implemented |
| `/testimonials` | `/testimonials` | Implemented |
| `/tool-technologies` | `/tool-technologies` | Implemented |
| `/tools-technology` | `/tools-technology` | Implemented |
| `/training` | `/training` | Implemented |
| `/training/[slug]` | `/training/{slug}` | Implemented |
| `/training/courses` | `/training/courses` | Implemented |
| `/workshops` | `/workshops` | Implemented |

## Key REST API Routes
| Next.js API Route | PHP Endpoint | Status |
|---|---|---|
| `/api/admin/health` | `/api/admin/health` | Implemented |
| `/api/careers/apply` | `/api/careers/apply` | Implemented |
| `/api/contact` | `/api/contact` | Implemented |
| `/api/inquiries/internship` | `/api/inquiries/internship` | Implemented |
| `/api/internships` | `/api/internships` | Implemented |
| `/api/internships/apply` | `/api/internships/apply` | Implemented |
| `/api/quote` | `/api/quote` | Implemented |
| `/api/services` | `/api/services` | Implemented |
| `/api/training/courses` | `/api/training/courses` | Implemented |
| `/api/training/inquiry` | `/api/training/inquiry` | Implemented |

> **Note:** Admin CRUD API routes (`/api/admin/*`) are handled directly by session- & CSRF-protected server-side routes under `/admin/m/{module}` rather than separate unauthenticated JSON endpoints.

---

# Database Mapping â€” Prisma (`nextjs_ref`) â†’ MySQL (`aarnik_php_db`)

- **Original Prisma models:** 21
- **Total MySQL tables across `schema.sql` + migrations 001â€“003:** 59

| Prisma Model | Equivalent MySQL Table(s) | Status |
|---|---|---|
| `Admin` | `admin_users, roles, permissions, role_permissions, admin_remember_tokens, password_reset_tokens, login_attempts` | Implemented |
| `SiteSettings` | `website_settings, seo_metadata, navigation_items, counters, project_scripts, qr_codes` | Implemented |
| `CompanyInformation` | `pages (about, ceo, privacy-policy, terms-and-conditions, internship-in-ahmedabad)` | Implemented |
| `HomepageContent` | `homepage_sections, hero_slides` | Implemented |
| `Service` | `services, service_categories, service_features, service_technologies, service_faqs` | Implemented |
| `Technology` | `technologies` | Implemented |
| `ProjectCategory` | `portfolio_categories` | Implemented |
| `Project` | `portfolio_projects` | Implemented |
| `Testimonial` | `testimonials` | Implemented |
| `BlogCategory` | `blog_categories` | Implemented |
| `BlogPost` | `blogs, blog_tags, blog_tag_map` | Implemented |
| `JobOpening` | `jobs, hire_roles` | Implemented |
| `JobApplication` | `job_applications` | Implemented |
| `ContactEnquiry` | `contact_enquiries, service_enquiries, product_enquiries` | Implemented |
| `QuoteRequest` | `contact_enquiries (enquiry_type = "quote")` | Implemented |
| `InternshipCategory` | `internship_categories` | Implemented |
| `Internship` | `internships, training_programs` | Implemented |
| `InternshipApplication` | `internship_applications, training_applications` | Implemented |
| `SlugRedirect` | `slug_redirects` | Implemented |
| `UploadFolder` | `media_files (folder column)` | Implemented |
| `UploadFile` | `media_files` | Implemented |

## Additional PHP Tables
- `clients`, `team_members`, `infrastructure`, `engagement_models`, `company_gallery`, `gallery_categories`, `company_apps`, `products`, `product_categories`, `faqs`, `workshops`, `universities`, `countries`, `states`, `cities`, `help_problems`, `activity_logs`

---

# Test & Verification Report â€” Aarnik Technology (`aarnik1`)

## Structural Checks Executed Directly (Python)
| Check | Result | Evidence |
|---|---|---|
| Original Aarnik Logo Integrity | **PASSED** | SHA-256 exact match: `True` (`314525a861f36fe573c4b1de5da587f63db7f900d660976ae7673d031c71b678`) |
| Route â†’ Controller Method Integrity | **PASSED** | `108` routes checked, `0` missing |
| `View::render()` Template Integrity | **PASSED** | `68` PHP files checked, `0` missing views |
| Database Schema Table Count | **PASSED** | `59` normalized tables across `schema.sql` + migrations 001â€“003 |
| Admin CRUD Resource Registry | **PASSED** | `42` resources defined in `AdminResources.php` |
| Local Technology SVG Icons | **PASSED** | `24` `.svg` files in `public/assets/icons/tech/` |
| Studio Service Banners | **PARTIAL** | `13/17` `.jpg` banners generated (4 hit image-gen quota `HTTP 429`; styled studio fallback active) |

## Blocked / Pending Local XAMPP & Browser Verification
The following checks could **not** be executed inside this sandboxed session because `C:\xampp` PHP/MySQL binaries were denied outside the workspace and Chrome DevTools MCP had no active `DevToolsActivePort`:
- `php -l` syntax validation across all `68` PHP files
- Live SQL migration execution (`001`, `002`, `003`) against `aarnik_php_db`
- End-to-end form submissions & Apache/MySQL restart persistence checks
- Playwright / visual side-by-side screenshot comparisons at `360px`â€“`1920px`

