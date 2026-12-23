# Aarnik Technology — Vercel Frontend-Only Deployment Report

## 1. Root Cause of the Vercel `404 NOT_FOUND` Error

Vercel is a static/serverless hosting platform and **cannot execute PHP (`index.php`, `app/views/*.php`) or connect to a local XAMPP MySQL server (`aarnik_php_db`)** on your laptop. When a PHP repository is deployed directly to Vercel without a pre-built static HTML output directory:

- Vercel looks for `index.html` at the configured Root/Output Directory and fails to find it, returning `404 NOT_FOUND`.
- Dynamic routes (`/services/{slug}`, `/internship/{slug}`, `/training/{slug}`, `/products/{slug}`, `/portfolio/{slug}`, `/blogs/{slug}`, `/careers/{slug}`) have no physical HTML files on disk.

**Solution implemented:** Generated a completely independent, self-contained static HTML/CSS/JS frontend inside `c:\arnik\frontend-dist\` with `index.html`, physical HTML files for every public route and dynamic detail page, a custom `404.html`, and a clean `vercel.json` configuration — while keeping `c:\arnik\aarnik1\` **100% read-only and unmodified**.

---

## 2. Generated Frontend Directory Structure

```text
c:\arnik\
├── aarnik1\                     <-- UNTOUCHED original PHP + MySQL + Admin Panel
├── export_static.py             <-- Reusable read-only static exporter (--mode crawl / seed / auto)
├── VERCEL_FRONTEND_DEPLOYMENT_REPORT.md
└── frontend-dist\               <-- DEPLOY ONLY THIS FOLDER TO VERCEL
    ├── index.html               <-- Homepage
    ├── 404.html                 <-- Custom branded 404 page (no redirect to homepage)
    ├── vercel.json              <-- cleanUrls, trailingSlash:false, security & cache headers
    ├── sitemap.xml              <-- All 113 exported public routes
    ├── robots.txt
    ├── favicon.ico
    ├── favicon.png
    ├── assets\
    │   ├── branding\aarnik-logo.png   (SHA-256 verified identical to original)
    │   ├── css\site.css               (exact existing public stylesheet)
    │   ├── js\site.js                 (static-safe interactions + honest offline form notice)
    │   ├── icons\tech\*.svg           (24 local SVG tech & service icons)
    │   ├── images\about\*.svg         (6 About SVG illustrations)
    │   └── images\services\*.jpg      (13 studio-desk service banners)
    ├── about\index.html
    ├── ceo\index.html (+ aliases)
    ├── service-list\index.html (+ /services)
    ├── services\{slug}\index.html          (all 17 services)
    ├── internship-list\index.html (+ aliases)
    ├── internship-in-ahmedabad\index.html
    ├── internship\{slug}\index.html        (all 9 internships)
    ├── apply-for-internship\index.html
    ├── training-in-ahmedabad\index.html (+ aliases)
    ├── training\{slug}\index.html          (all 12 training courses)
    ├── products-list\index.html (+ /products)
    ├── products\{slug}\index.html          (both products)
    ├── portfolio-list\index.html (+ /portfolio)
    ├── portfolio\{slug}\index.html         (all 3 portfolio projects)
    ├── blogs\index.html (+ /blog)
    ├── blogs\{slug}\index.html             (all 3 blogs)
    ├── careers\index.html (+ /hiring, /career)
    ├── careers\{slug}\index.html           (all 5 job positions)
    ├── apply-for-job\index.html
    ├── infrastructure\index.html
    ├── engagement-model\index.html
    ├── our-clients\index.html
    ├── tool-technologies\index.html
    ├── testimonials\index.html
    ├── team\index.html
    ├── life-at-aarnik-technology\index.html
    ├── our-apps\index.html
    ├── faq\index.html (+ /faqs)
    ├── workshops\index.html
    ├── hire\{role}\index.html              (all 5 hire-dedicated pages)
    ├── contact\index.html (+ /get-a-quote, /quote)
    ├── privacy-policy\index.html (+ /privacy)
    └── terms-and-conditions\index.html (+ /terms)
```

---

## 3. Export Totals

- **Total static routes exported:** **113** (plus custom `404.html` = **114 HTML files**).
- **Total public assets copied:** **48** (logo, favicons, `site.css`, `site.js`, 24 SVG tech icons, 6 About SVG illustrations, 13 service banner JPGs).
- **Forbidden/private files inside `frontend-dist/`:** **0** (no `.php`, `.sql`, `.env`, `.log`, `.htaccess`, `.md`, `admin`, `storage/`, or `uploads/`).

---

## 4. Vercel Configuration (`frontend-dist/vercel.json`)

```json
{
  "$schema": "https://openapi.vercel.sh/vercel.json",
  "cleanUrls": true,
  "trailingSlash": false,
  "headers": [
    {
      "source": "/assets/(.*)",
      "headers": [
        { "key": "Cache-Control", "value": "public, max-age=31536000, immutable" }
      ]
    },
    {
      "source": "/(.*)",
      "headers": [
        { "key": "X-Content-Type-Options", "value": "nosniff" },
        { "key": "X-Frame-Options", "value": "SAMEORIGIN" },
        { "key": "Referrer-Policy", "value": "strict-origin-when-cross-origin" }
      ]
    }
  ]
}
```

- `cleanUrls: true` serves `/about/index.html` cleanly at `/about` on direct load and browser refresh.
- No catch-all rewrite to `/` — unknown URLs correctly serve `404.html`.

---

## 5. Exact Vercel Deployment Settings

| Setting | Value |
|---|---|
| **Framework Preset** | `Other` |
| **Root Directory** | `.` *(when deploying a separate repo containing only `frontend-dist/` contents)* — OR `frontend-dist` *(if deploying the parent repo)* |
| **Build Command** | *(leave blank / empty)* |
| **Output Directory** | `.` *(if Root Directory is `frontend-dist` or separate repo)* |
| **Install Command** | *(leave blank / empty)* |

### Recommended: Deploy from a Separate Frontend-Only Git Repo (Most Secure)

Using a separate repo ensures your PHP source code, database SQL files, and admin panel are **never uploaded to Vercel**:

```powershell
# 1. Open frontend-dist
cd C:\arnik\frontend-dist

# 2. Initialize a clean frontend-only repo
git init
git add .
git commit -m "Deploy Aarnik Technology static frontend"

# 3. Push to a new GitHub repo (e.g. aarnik-frontend) and import it in Vercel
git remote add origin https://github.com/<your-username>/<your-frontend-repo>.git
git branch -M main
git push -u origin main
```

### Quick CLI Deployment Option (Vercel CLI)

```powershell
cd C:\arnik\frontend-dist
npx vercel --prod
```

---

## 6. Reusable Export Command (After Updating Content in Local Admin)

Whenever you edit services, internships, blogs, products, or settings in your local XAMPP Admin Panel, regenerate `frontend-dist/` from your **live PHP-rendered site** without touching any backend code:

```powershell
# With XAMPP Apache + MySQL running locally:
python C:\arnik\export_static.py --mode crawl --base-url http://localhost/aarnik
```

Then push `C:\arnik\frontend-dist` to your frontend Git repo (or run `npx vercel --prod`).

---

## 7. Verification Results

| Check | Result |
|---|---|
| Backend file integrity (`c:\arnik\aarnik1\`) | **PASS** — `142` files hashed before & after: `changed: 0`, `added: 0`, `deleted: 0` |
| Original Aarnik logo SHA-256 match | **PASS** — `314525a861f36fe573c4b1de5da587f63db7f900d660976ae7673d031c71b678` |
| Forbidden / private files in `frontend-dist/` | **PASS** — `0` found |
| Localhost / `127.0.0.1` / `xampp` / DB name leaks | **PASS** — `0` hits across all `114` HTML files |
| Broken local asset references | **PASS** — `0` broken assets |
| Broken internal route links | **PASS** — `0` broken links |
| Honest offline form handler (`site.js`) | **PASS** — clearly informs visitors submission is unavailable offline and provides Call / Email / WhatsApp links (zero fake success messages) |
| Independent static HTTP server test (no Apache/PHP/MySQL) | **PASS** — `43/43` key routes & assets returned `HTTP 200` |

---

## 8. Known Limitations & Remaining Blockers

1. **Export mode used inside this environment:** Because PHP, MySQL, and `C:\xampp` are not accessible inside the sandbox, `frontend-dist/` was built using `export_static.py --mode seed` (reading `aarnik1/database/seed.sql`, `migrations/001_redesign_upgrade.sql`, `migrations/004_career_internship_fields.sql`, and `public/assets/` strictly read-only). Running `python C:\arnik\export_static.py --mode crawl --base-url http://localhost/aarnik` on your local PC with XAMPP running will capture any extra records or edits you made in your local MySQL Admin Panel (including exact PHP-rendered HTML).
2. **Backend-dependent forms on Vercel:** Contact, service enquiry, internship enquiry, job application, and resume upload forms cannot save to your local MySQL database when XAMPP is switched off. On the static deployment, they honestly show an offline notice with pre-filled Call (`+91 9586248516`), Email (`info@aarniktechnology.com`), and WhatsApp options — no fake success messages and no unapproved third-party form services.
3. **Manual local checks still recommended:** After running `npx vercel` or pushing to Vercel, verify desktop/tablet/mobile rendering in a real browser and confirm your local XAMPP Apache/MySQL backend and Admin Panel continue working normally (unchanged by this task).
