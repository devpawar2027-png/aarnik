#!/usr/bin/env python3
"""
Aarnik Technology — Reusable Read-Only Static Frontend Exporter for Vercel
=========================================================================
Generates a complete, self-contained static frontend inside ./frontend-dist/
WITHOUT modifying any file inside ./aarnik1/ (PHP backend, MySQL DB, or Admin Panel).

Usage:
  # Recommended on local PC with XAMPP running (crawls actual PHP-rendered pages):
  python export_static.py --mode crawl --base-url http://localhost/aarnik

  # Offline fallback (reads aarnik1/database/seed.sql + migrations + public/assets):
  python export_static.py --mode seed

  # Auto-detect (uses crawl if --base-url responds, otherwise seed):
  python export_static.py --mode auto

Strict guarantees:
  - Read-only access to ./aarnik1/
  - Zero database write operations
  - Zero admin panel, PHP source, credentials, uploads, or storage files exported
  - Honest offline form handler (NO fake submission success messages)
  - Clean URLs + custom 404.html + vercel.json ready for Vercel
"""
from __future__ import annotations

import argparse
import html as html_lib
import json
import os
import re
import shutil
import sys
import urllib.error
import urllib.parse
import urllib.request
from collections import deque
from pathlib import Path
from typing import Any

WORKSPACE = Path(__file__).resolve().parent
SRC_ROOT = WORKSPACE / "aarnik1"
DIST_ROOT = WORKSPACE / "frontend-dist"
PUBLIC_ROOT = SRC_ROOT / "public"
ASSETS_SRC = PUBLIC_ROOT / "assets"

SITE_URL_PLACEHOLDER = "https://www.aarniktechnology.com"

SERVICE_ICON_MAP = {
    "node-js-development": "nodejs.svg",
    "angular-js-development": "angular.svg",
    "react-js-development": "react.svg",
    "laravel-development": "laravel.svg",
    "python-development": "python.svg",
    "custom-development": "custom-dev.svg",
    "ai-ml-development": "ai-ml.svg",
    "website-maintenance-development": "maintenance.svg",
    "ecommerce-development": "ecommerce.svg",
    "mern-stack-development": "mern.svg",
    "cross-platform-app-development": "cross-platform.svg",
    "flutter-app-development": "flutter.svg",
    "android-app-development": "android.svg",
    "ios-app-development": "ios.svg",
    "seo-services": "seo.svg",
    "social-media-marketing": "social-media.svg",
    "digital-marketing-services": "digital-marketing.svg",
}

INDUSTRIES = [
    ("bi-rocket-takeoff", "Startups", "#2C4E84"),
    ("bi-book", "Education", "#6F42C1"),
    ("bi-compass", "Tourism", "#0D6EFD"),
    ("bi-heart-pulse", "Healthcare", "#ED3237"),
    ("bi-shop", "Retail Industry", "#0DCAF0"),
    ("bi-bag-check", "Garment Industry", "#20C997"),
    ("bi-stars", "Lifestyle", "#6610F2"),
    ("bi-cup-hot", "Food & Beverages", "#94A30D"),
    ("bi-cart3", "E-Commerce", "#FD7E14"),
    ("bi-houses", "Real Estate", "#FF5722"),
    ("bi-trophy", "Sports", "#795548"),
    ("bi-car-front", "Car Dealer", "#0F172A"),
    ("bi-camera-reels", "Media & Entertainment", "#D63384"),
    ("bi-people", "Community", "#4A1D1F"),
]

HIRE_ROLES = [
    ("php-laravel-developer", "PHP / Laravel Developer", "Build secure, maintainable web portals, REST APIs, and custom CMS platforms with PHP 8, Laravel, and MySQL."),
    ("graphic-designer", "Graphic Designer", "Brand identity, social creatives, marketing collateral, and responsive web UI graphics aligned with your brand."),
    ("content-writer", "Content Writer", "Clear, SEO-friendly website copy, technical blogs, product descriptions, and digital campaign messaging."),
    ("social-media-manager", "Social Media Manager", "Content calendars, audience engagement, platform strategy, and monthly analytics across LinkedIn, Instagram, and Facebook."),
    ("business-development-executive", "Business Development Executive", "Dedicated outreach, client communication, requirement discovery, and structured proposal coordination."),
]

OFFLINE_SITE_JS = r"""// Aarnik Technology — Static Frontend Interactions (Vercel Deployment)
document.addEventListener('DOMContentLoaded', () => {
  // Sticky navbar elevation
  const nav = document.querySelector('.site-navbar');
  if (nav) {
    window.addEventListener('scroll', () => {
      nav.classList.toggle('scrolled', window.scrollY > 12);
    }, { passive: true });
  }

  // Client-side instant filter + search for Service / Portfolio / Blog / Tech grids
  const filterBtns = document.querySelectorAll('[data-filter-btn]');
  const searchInput = document.querySelector('[data-live-search]');
  const items = document.querySelectorAll('[data-filter-item]');
  const emptyState = document.querySelector('[data-empty-state]');

  function applyFilters() {
    if (!items.length) return;
    const activeBtn = document.querySelector('[data-filter-btn].active');
    const activeCat = activeBtn ? activeBtn.getAttribute('data-filter-btn') : 'all';
    const q = searchInput ? searchInput.value.trim().toLowerCase() : '';
    let visible = 0;

    items.forEach(el => {
      const cat = el.getAttribute('data-category') || '';
      const text = (el.getAttribute('data-search-text') || el.textContent || '').toLowerCase();
      const matchCat = activeCat === 'all' || cat === activeCat;
      const matchQ = q === '' || text.includes(q);
      const show = matchCat && matchQ;
      el.classList.toggle('d-none', !show);
      if (show) visible++;
    });

    if (emptyState) {
      emptyState.classList.toggle('d-none', visible > 0);
    }
  }

  filterBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      filterBtns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      applyFilters();
    });
  });
  if (searchInput) {
    searchInput.addEventListener('input', applyFilters);
  }

  // Animated counters on scroll
  const counterEls = document.querySelectorAll('[data-counter-target]');
  if (counterEls.length && 'IntersectionObserver' in window) {
    const cObs = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (!entry.isIntersecting) return;
        const el = entry.target;
        cObs.unobserve(el);
        const raw = el.getAttribute('data-counter-target') || el.textContent.trim();
        const match = raw.match(/^(\d+)(.*)$/);
        if (!match) return;
        const end = parseInt(match[1], 10);
        const suffix = match[2] || '';
        const dur = 900;
        const start = performance.now();
        function step(now) {
          const t = Math.min((now - start) / dur, 1);
          const eased = 1 - Math.pow(1 - t, 3);
          el.textContent = Math.round(end * eased) + suffix;
          if (t < 1) requestAnimationFrame(step);
        }
        requestAnimationFrame(step);
      });
    }, { threshold: 0.35 });
    counterEls.forEach(el => cObs.observe(el));
  }

  // Reveal-on-scroll sections
  const revealEls = document.querySelectorAll('.reveal-on-scroll');
  if (revealEls.length && 'IntersectionObserver' in window) {
    const rObs = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          rObs.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12 });
    revealEls.forEach(el => rObs.observe(el));
  } else {
    revealEls.forEach(el => el.classList.add('is-visible'));
  }

  // Conditional experienced fields on Apply for Job form
  const expSelect = document.querySelector('[data-exp-toggle]');
  const expBlock = document.querySelector('[data-exp-fields]');
  if (expSelect && expBlock) {
    const toggleExp = () => {
      const val = (expSelect.value || '').toLowerCase();
      const show = val !== '' && !val.includes('fresher');
      expBlock.classList.toggle('d-none', !show);
    };
    expSelect.addEventListener('change', toggleExp);
    toggleExp();
  }

  // Honest offline form handling (Static Frontend Deployment — NO fake success messages)
  const contactPhone = '+91 9586248516';
  const contactPhoneHref = 'tel:+919586248516';
  const contactEmail = 'info@aarniktechnology.com';
  const waDigits = '919586248516';

  document.querySelectorAll('form[data-ajax-form], form[data-static-form]').forEach(form => {
    form.addEventListener('submit', (ev) => {
      ev.preventDefault();
      let alertBox = form.querySelector('.form-feedback');
      if (!alertBox) {
        alertBox = document.createElement('div');
        alertBox.className = 'form-feedback';
        form.prepend(alertBox);
      }

      const nameVal = (form.querySelector('[name="full_name"]')?.value || '').trim();
      const subjectVal = (form.querySelector('[name="subject"], [name="service_name"], [name="program_name"], [name="position"]')?.value || 'Website Enquiry').trim();
      const msgVal = (form.querySelector('[name="message"]')?.value || '').trim();
      const prefillText = encodeURIComponent(
        `Hello Aarnik Technology,\nSubject: ${subjectVal}` +
        (nameVal ? `\nName: ${nameVal}` : '') +
        (msgVal ? `\nMessage: ${msgVal}` : '')
      );

      alertBox.innerHTML = `
        <div class="alert alert-warning border-warning d-flex flex-column gap-2 mb-3" role="alert">
          <div class="d-flex align-items-start gap-2">
            <i class="bi bi-info-circle-fill mt-1 flex-shrink-0"></i>
            <div class="small">
              <strong>Online form submission is currently unavailable on this static site.</strong><br>
              Your message was <em>not</em> submitted automatically because the backend server is offline. Please reach Aarnik Technology directly using one of the options below:
            </div>
          </div>
          <div class="d-flex flex-wrap gap-2 ps-4">
            <a href="${contactPhoneHref}" class="btn btn-sm btn-outline-dark rounded-pill"><i class="bi bi-telephone me-1"></i>${escapeHtml(contactPhone)}</a>
            <a href="mailto:${escapeHtml(contactEmail)}?subject=${encodeURIComponent(subjectVal)}&body=${prefillText}" class="btn btn-sm btn-outline-primary rounded-pill"><i class="bi bi-envelope me-1"></i>Email Us</a>
            <a href="https://wa.me/${waDigits}?text=${prefillText}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-success rounded-pill"><i class="bi bi-whatsapp me-1"></i>WhatsApp Us</a>
          </div>
        </div>`;
      alertBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    });
  });

  function escapeHtml(str) {
    const div = document.createElement('div');
    div.textContent = String(str ?? '');
    return div.innerHTML;
  }
});
"""


def e(val: Any) -> str:
    return html_lib.escape(str(val if val is not None else ""), quote=True)


def strip_tags(val: str) -> str:
    return re.sub(r"\s+", " ", re.sub(r"<[^>]+>", " ", val or "")).strip()


def lines_to_list(val: str | None) -> list[str]:
    if not val:
        return []
    val = val.replace("\\n", "\n").replace("\r\n", "\n")
    return [line.strip() for line in val.split("\n") if line.strip()]


def truncate(text: str, length: int = 115) -> str:
    t = strip_tags(text)
    return t if len(t) <= length else t[: length - 3].rstrip() + "..."


# ---------------------------------------------------------------------------
# Minimal, accurate SQL INSERT tuple parser (for --mode seed read-only export)
# ---------------------------------------------------------------------------
def parse_sql_values(sql_text: str, table_name: str) -> list[tuple[list[str], list[Any]]]:
    pattern = re.compile(
        rf"INSERT\s+(?:IGNORE\s+)?INTO\s+`{re.escape(table_name)}`\s*\(([^)]+)\)\s*VALUES\s*",
        re.IGNORECASE,
    )
    results: list[tuple[list[str], list[Any]]] = []
    n = len(sql_text)
    for m in pattern.finditer(sql_text):
        cols = [c.strip().strip("`") for c in m.group(1).split(",")]
        pos = m.end()
        in_str = False
        end_pos = n
        while pos < n:
            ch = sql_text[pos]
            if in_str:
                if ch == "'" and pos + 1 < n and sql_text[pos + 1] == "'":
                    pos += 2
                    continue
                if ch == "\\" and pos + 1 < n:
                    pos += 2
                    continue
                if ch == "'":
                    in_str = False
            else:
                if ch == "'":
                    in_str = True
                elif ch == ";":
                    end_pos = pos
                    break
            pos += 1
        values_blob = sql_text[m.end():end_pos]
        rows = _split_sql_tuples(values_blob)
        for row in rows:
            results.append((cols, row))
    return results


def _split_sql_tuples(blob: str) -> list[list[Any]]:
    rows: list[list[Any]] = []
    i = 0
    n = len(blob)
    while i < n:
        if blob[i] != "(":
            i += 1
            continue
        i += 1
        vals: list[Any] = []
        while i < n:
            while i < n and blob[i] in " \t\r\n":
                i += 1
            if i < n and blob[i] == ")":
                i += 1
                break
            if blob[i] == "'":
                i += 1
                buf: list[str] = []
                while i < n:
                    ch = blob[i]
                    if ch == "'" and i + 1 < n and blob[i + 1] == "'":
                        buf.append("'")
                        i += 2
                    elif ch == "\\" and i + 1 < n:
                        nxt = blob[i + 1]
                        if nxt == "n":
                            buf.append("\n")
                        elif nxt == "r":
                            buf.append("\r")
                        elif nxt == "t":
                            buf.append("\t")
                        else:
                            buf.append(nxt)
                        i += 2
                    elif ch == "'":
                        i += 1
                        break
                    else:
                        buf.append(ch)
                        i += 1
                vals.append("".join(buf))
            else:
                j = i
                while j < n and blob[j] not in ",)":
                    j += 1
                tok = blob[i:j].strip()
                i = j
                if tok.upper() == "NULL":
                    vals.append(None)
                elif re.fullmatch(r"-?\d+", tok):
                    vals.append(int(tok))
                else:
                    vals.append(tok)
            while i < n and blob[i] in " \t\r\n":
                i += 1
            if i < n and blob[i] == ",":
                i += 1
            elif i < n and blob[i] == ")":
                i += 1
                break
        if vals:
            rows.append(vals)
    return rows


def load_table(sql_text: str, table: str) -> list[dict[str, Any]]:
    rows = []
    for cols, vals in parse_sql_values(sql_text, table):
        if len(cols) == len(vals):
            rows.append(dict(zip(cols, vals)))
    return rows


def load_seed_data() -> dict[str, Any]:
    seed_sql = (SRC_ROOT / "database" / "seed.sql").read_text(encoding="utf-8")
    mig1 = (SRC_ROOT / "database" / "migrations" / "001_redesign_upgrade.sql").read_text(encoding="utf-8")
    mig4 = (SRC_ROOT / "database" / "migrations" / "004_career_internship_fields.sql").read_text(encoding="utf-8")
    combined = "\n".join([seed_sql, mig1, mig4])

    settings_rows = load_table(combined, "website_settings")
    settings: dict[str, str] = {}
    for r in settings_rows:
        k = str(r.get("setting_key") or "")
        if k and k not in settings:
            settings[k] = str(r.get("setting_value") or "")

    # Defaults matching verified Aarnik info
    settings.setdefault("site_name", "Aarnik Technology")
    settings.setdefault("contact_phone", "+91 9586248516")
    settings.setdefault("contact_whatsapp", "+91 9586248516")
    settings.setdefault("contact_email", "info@aarniktechnology.com")
    settings.setdefault("contact_address", "K8 Shree Krishna Center, Navrangpura, Ahmedabad, Gujarat 380009")
    settings.setdefault("brand_blue", "#2C4E84")
    settings.setdefault("brand_red", "#ED3237")
    settings.setdefault("office_hours", "Mon - Sat: 10:00 AM - 7:00 PM IST")
    settings.setdefault("social_linkedin", "https://www.linkedin.com/company/aarnik-technology")
    settings.setdefault("social_twitter", "https://twitter.com/aarniktech")
    settings.setdefault("social_facebook", "https://www.facebook.com/aarniktechnology")
    settings.setdefault("social_instagram", "https://www.instagram.com/aarniktechnology")
    settings.setdefault("google_maps_url", "https://www.google.com/maps/search/?api=1&query=K8+Shree+Krishna+Center+Navrangpura+Ahmedabad+Gujarat+380009")
    settings.setdefault("footer_about", "Aarnik Technology builds scalable web applications, mobile experiences, and data-driven marketing systems while mentoring emerging IT talent through structured industrial training.")
    settings.setdefault("copyright_text", "Aarnik Technology. All rights reserved.")

    pages = {str(r["slug"]): r for r in load_table(combined, "pages")}
    seo = {str(r["page_key"]): r for r in load_table(combined, "seo_metadata")}

    service_cats = {int(r["id"]): r for r in load_table(combined, "service_categories")}
    services = load_table(combined, "services")
    for s in services:
        cid = int(s.get("category_id") or 0)
        cat = service_cats.get(cid, {})
        s["category_name"] = cat.get("name", "Services")
        s["category_slug"] = cat.get("slug", "web-development")
        s["icon_ref"] = SERVICE_ICON_MAP.get(str(s["slug"]), "custom-dev.svg")

    service_features: dict[int, list[dict[str, Any]]] = {}
    for f in load_table(combined, "service_features"):
        service_features.setdefault(int(f["service_id"]), []).append(f)

    service_techs: dict[int, list[dict[str, Any]]] = {}
    for t in load_table(combined, "service_technologies"):
        service_techs.setdefault(int(t["service_id"]), []).append(t)

    service_faqs: dict[int, list[dict[str, Any]]] = {}
    for fq in load_table(combined, "service_faqs"):
        service_faqs.setdefault(int(fq["service_id"]), []).append(fq)

    jobs = load_table(seed_sql, "jobs")
    extra_jobs = load_table(mig4, "jobs")
    seen_job_slugs = {j["slug"] for j in jobs}
    for ej in extra_jobs:
        if ej["slug"] not in seen_job_slugs:
            jobs.append(ej)
            seen_job_slugs.add(ej["slug"])

    internships = load_table(seed_sql, "internships")
    training_programs = load_table(mig1, "training_programs")

    prod_cats = {int(r["id"]): r for r in load_table(seed_sql, "product_categories")}
    products = load_table(seed_sql, "products")
    for p in products:
        p["category_name"] = prod_cats.get(int(p.get("category_id") or 0), {}).get("name", "Product")

    pf_cats = {int(r["id"]): r for r in load_table(seed_sql, "portfolio_categories")}
    portfolio = load_table(seed_sql, "portfolio_projects")
    for p in portfolio:
        p["category_name"] = pf_cats.get(int(p.get("category_id") or 0), {}).get("name", "Project")
        p["category_slug"] = pf_cats.get(int(p.get("category_id") or 0), {}).get("slug", "web-applications")

    blog_cats = {int(r["id"]): r for r in load_table(seed_sql, "blog_categories")}
    blogs = load_table(seed_sql, "blogs")
    for b in blogs:
        b["category_name"] = blog_cats.get(int(b.get("category_id") or 0), {}).get("name", "Insights")
        b["category_slug"] = blog_cats.get(int(b.get("category_id") or 0), {}).get("slug", "web-engineering")

    return {
        "settings": settings,
        "pages": pages,
        "seo": seo,
        "service_cats": list(service_cats.values()),
        "services": services,
        "service_features": service_features,
        "service_techs": service_techs,
        "service_faqs": service_faqs,
        "internships": internships,
        "training_programs": training_programs,
        "products": products,
        "portfolio": portfolio,
        "blogs": blogs,
        "jobs": jobs,
        "technologies": load_table(seed_sql, "technologies"),
        "infrastructure": load_table(seed_sql, "infrastructure"),
        "engagement_models": load_table(seed_sql, "engagement_models"),
        "clients": load_table(seed_sql, "clients"),
        "testimonials": load_table(seed_sql, "testimonials"),
        "team": load_table(seed_sql, "team_members"),
        "gallery": load_table(seed_sql, "company_gallery"),
        "apps": load_table(seed_sql, "company_apps"),
    }


# ---------------------------------------------------------------------------
# Asset copy (strictly PUBLIC assets only — zero admin/PHP/storage/uploads)
# ---------------------------------------------------------------------------
def prepare_dist_and_copy_assets() -> int:
    if DIST_ROOT.exists():
        shutil.rmtree(DIST_ROOT)
    DIST_ROOT.mkdir(parents=True, exist_ok=True)

    copied = 0
    for name in ("favicon.ico", "favicon.png"):
        src = PUBLIC_ROOT / name
        if src.is_file():
            shutil.copy2(src, DIST_ROOT / name)
            copied += 1

    # Copy allowed subdirectories of public/assets/
    allowed_asset_files: list[Path] = []
    for p in ASSETS_SRC.rglob("*"):
        if not p.is_file():
            continue
        rel = p.relative_to(ASSETS_SRC).as_posix()
        # Exclude admin-only files and PHP files
        if rel in ("css/admin.css", "js/admin.js"):
            continue
        if p.suffix.lower() in (".php", ".sql", ".env", ".htaccess", ".log"):
            continue
        allowed_asset_files.append(p)

    for src in allowed_asset_files:
        rel = src.relative_to(ASSETS_SRC)
        dst = DIST_ROOT / "assets" / rel
        dst.parent.mkdir(parents=True, exist_ok=True)
        shutil.copy2(src, dst)
        copied += 1

    # Write static-safe site.js (honest offline form handling, NO fake success)
    js_dst = DIST_ROOT / "assets" / "js" / "site.js"
    js_dst.parent.mkdir(parents=True, exist_ok=True)
    js_dst.write_text(OFFLINE_SITE_JS, encoding="utf-8")
    return copied


def has_service_banner(slug: str) -> bool:
    return (ASSETS_SRC / "images" / "services" / f"{slug}.jpg").is_file()


def service_icon_html(srv: dict[str, Any], size: int = 22) -> str:
    ref = str(srv.get("icon_ref") or SERVICE_ICON_MAP.get(str(srv.get("slug", "")), "custom-dev.svg"))
    return f'<img src="/assets/icons/tech/{e(ref)}" alt="{e(srv.get("name", ""))}" width="{size}" height="{size}" style="object-fit:contain;flex-shrink:0;" loading="lazy">'


def tech_icon_html(filename: str, alt: str, size: int = 26) -> str:
    return f'<img src="/assets/icons/tech/{e(filename)}" alt="{e(alt)}" width="{size}" height="{size}" style="object-fit:contain;flex-shrink:0;" loading="lazy">'


def service_thumb_html(srv: dict[str, Any]) -> str:
    slug = str(srv.get("slug", ""))
    if has_service_banner(slug):
        return f'<img src="/assets/images/services/{e(slug)}.jpg" alt="{e(srv["name"])}" class="srv-ref-banner-img" loading="lazy">'
    return (
        '<div class="srv-ref-studio-thumb">'
        '<div class="srv-studio-corner srv-studio-tl"></div>'
        '<div class="srv-studio-corner srv-studio-br"></div>'
        f'<div class="srv-studio-center"><div class="srv-ref-thumb-icon mb-2">{service_icon_html(srv, 48)}</div>'
        f'<div class="srv-ref-thumb-title">{e(srv["name"])}</div></div></div>'
    )


def write_route(route_path: str, html_content: str) -> None:
    clean = route_path.strip("/")
    target = (DIST_ROOT / "index.html") if clean == "" else (DIST_ROOT / clean / "index.html")
    target.parent.mkdir(parents=True, exist_ok=True)
    target.write_text(html_content, encoding="utf-8")


# ---------------------------------------------------------------------------
# Shared Layout (exact match to app/views/layouts/public.php)
# ---------------------------------------------------------------------------
def render_layout(data: dict[str, Any], route: str, title: str, description: str, body_html: str, active_key: str = "") -> str:
    s = data["settings"]
    services = data["services"]
    web = [x for x in services if x["category_slug"] == "web-development"]
    mobile = [x for x in services if x["category_slug"] == "mobile-development"]
    marketing = [x for x in services if x["category_slug"] == "marketing"]
    split = (len(web) + 1) // 2
    web1, web2 = web[:split], web[split:]

    phone = s["contact_phone"]
    phone_href = "tel:" + re.sub(r"\s+", "", phone)
    email = s["contact_email"]
    addr = s["contact_address"]
    maps_url = s["google_maps_url"]
    wa_digits = re.sub(r"\D+", "", s["contact_whatsapp"])
    wa_msg = urllib.parse.quote("Hello Aarnik Technology, I would like to enquire about your services.")
    canonical = SITE_URL_PLACEHOLDER + ("" if route == "/" else route)

    top_socials = [
        ("social_linkedin", "bi-linkedin", "LinkedIn"),
        ("social_twitter", "bi-twitter-x", "Twitter / X"),
        ("social_facebook", "bi-facebook", "Facebook"),
        ("social_instagram", "bi-instagram", "Instagram"),
    ]
    top_soc_html = "".join(
        f'<a href="{e(s[k])}" target="_blank" rel="noopener noreferrer" class="topbar-social" aria-label="{lbl}" title="{lbl}"><i class="bi {ico}"></i></a>'
        for k, ico, lbl in top_socials if s.get(k)
    )
    footer_soc_bg = {"social_linkedin": "#0A66C2", "social_twitter": "#111111", "social_facebook": "#1877F2", "social_instagram": "#E4405F"}
    footer_soc_html = "".join(
        f'<a href="{e(s[k])}" target="_blank" rel="noopener noreferrer" aria-label="{lbl}" '
        f'class="btn btn-sm text-white d-inline-flex align-items-center justify-content-center" '
        f'style="background:{footer_soc_bg[k]};width:34px;height:34px;border-radius:8px;border:none;"><i class="bi {ico}"></i></a>'
        for k, ico, lbl in top_socials if s.get(k)
    )

    mega_w1 = "".join(f'<a class="mega-service-link" href="/services/{e(x["slug"])}">{service_icon_html(x, 22)}<span>{e(x["name"])}</span></a>' for x in web1)
    mega_w2 = "".join(f'<a class="mega-service-link" href="/services/{e(x["slug"])}">{service_icon_html(x, 22)}<span>{e(x["name"])}</span></a>' for x in web2)
    mega_mob = "".join(f'<a class="mega-service-link" href="/services/{e(x["slug"])}">{service_icon_html(x, 22)}<span>{e(x["name"])}</span></a>' for x in mobile)
    mega_mkt = "".join(f'<a class="mega-service-link" href="/services/{e(x["slug"])}">{service_icon_html(x, 22)}<span>{e(x["name"])}</span></a>' for x in marketing)
    footer_srvs = "".join(f'<li><a href="/services/{e(x["slug"])}">{e(x["name"])}</a></li>' for x in services[:8])

    org_schema = {
        "@context": "https://schema.org",
        "@type": "Organization",
        "name": s["site_name"],
        "url": SITE_URL_PLACEHOLDER + "/",
        "logo": SITE_URL_PLACEHOLDER + "/assets/branding/aarnik-logo.png",
        "email": email,
        "telephone": re.sub(r"\s+", "", phone),
        "address": {
            "@type": "PostalAddress",
            "streetAddress": addr,
            "addressLocality": "Ahmedabad",
            "addressRegion": "Gujarat",
            "postalCode": "380009",
            "addressCountry": "IN",
        },
        "sameAs": [s[k] for k, _, _ in top_socials if s.get(k)],
    }

    def act(k: str) -> str:
        return " active" if active_key == k else ""

    return f"""<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{e(title)}</title>
  <meta name="description" content="{e(description)}">
  <meta name="robots" content="index,follow">
  <link rel="canonical" href="{e(canonical)}">
  <meta property="og:title" content="{e(title)}">
  <meta property="og:description" content="{e(description)}">
  <meta property="og:type" content="website">
  <meta property="og:url" content="{e(canonical)}">
  <meta property="og:image" content="{SITE_URL_PLACEHOLDER}/assets/branding/aarnik-logo.png">
  <link rel="icon" type="image/png" href="/assets/branding/aarnik-logo.png">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="/assets/css/site.css?v=3.5" rel="stylesheet">
  <style>:root {{ --brand-blue: {e(s['brand_blue'])}; --brand-red: {e(s['brand_red'])}; }}</style>
  <script type="application/ld+json">{json.dumps(org_schema, ensure_ascii=False)}</script>
</head>
<body>
<header class="site-header">
  <div class="aarnik-topbar d-none d-lg-block">
    <div class="container-fluid px-xl-5 d-flex justify-content-between align-items-center gap-3 h-100">
      <div class="topbar-left d-flex align-items-center gap-3 min-w-0">
        <a href="{e(phone_href)}" class="topbar-item text-nowrap"><i class="bi bi-telephone topbar-ico-red"></i><span>{e(phone)}</span></a>
        <a href="mailto:{e(email)}" class="topbar-item text-nowrap"><i class="bi bi-envelope topbar-ico-red"></i><span>{e(email)}</span></a>
        <a href="{e(maps_url)}" target="_blank" rel="noopener noreferrer" class="topbar-item topbar-address" title="{e(addr)}"><i class="bi bi-geo-alt topbar-ico-blue"></i><span class="text-truncate">{e(addr)}</span></a>
      </div>
      <div class="topbar-right d-flex align-items-center gap-2 flex-shrink-0">
        {top_soc_html}
        <span class="topbar-sep" aria-hidden="true"></span>
        <a href="/contact?type=quote" class="topbar-quote-link text-nowrap">Get Free Quote <span aria-hidden="true">&rarr;</span></a>
      </div>
    </div>
  </div>

  <nav class="navbar navbar-expand-xl site-navbar position-relative" aria-label="Main navigation">
    <div class="container-fluid px-xl-5">
      <a class="navbar-brand py-1 me-xl-4" href="/" aria-label="{e(s['site_name'])} Home">
        <img src="/assets/branding/aarnik-logo.png" alt="{e(s['site_name'])} Logo" class="aarnik-logo-img">
      </a>
      <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="mainNav">
        <ul class="navbar-nav mx-auto align-items-xl-center gap-xl-1">
          <li class="nav-item"><a class="nav-link{act('home')}" href="/">HOME</a></li>
          <li class="nav-item dropdown">
            <a class="nav-link{act('company')}" href="/about" role="button" data-bs-toggle="dropdown" aria-expanded="false">COMPANY <i class="bi bi-chevron-down nav-caret"></i></a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="/about">About Us</a></li>
              <li><a class="dropdown-item" href="/ceo">CEO</a></li>
              <li><a class="dropdown-item" href="/infrastructure">Infrastructure</a></li>
              <li><a class="dropdown-item" href="/engagement-model">Engagement Model</a></li>
              <li><a class="dropdown-item" href="/our-clients">Our Clients</a></li>
              <li><a class="dropdown-item" href="/tool-technologies">Tools &amp; Technology</a></li>
              <li><a class="dropdown-item" href="/testimonials">Testimonials</a></li>
              <li><a class="dropdown-item" href="/team">Team</a></li>
              <li><a class="dropdown-item" href="/life-at-aarnik-technology">Life @ Aarnik</a></li>
              <li><a class="dropdown-item" href="/our-apps">Our App</a></li>
            </ul>
          </li>
          <li class="nav-item dropdown dropdown-mega">
            <div class="nav-link-split">
              <a class="nav-link{act('services')}" href="/service-list">SERVICES</a>
              <button type="button" class="nav-caret-btn" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Toggle Services Menu"><i class="bi bi-chevron-down nav-caret"></i></button>
            </div>
            <div class="dropdown-menu dropdown-menu-mega">
              <div class="mega-inner">
                <div class="mega-grid">
                  <div class="mega-col"><div class="mega-col-title">WEB</div><div class="mega-list">{mega_w1}</div></div>
                  <div class="mega-col"><div class="mega-col-title mega-col-title-cont">WEB</div><div class="mega-list">{mega_w2}</div></div>
                  <div class="mega-col">
                    <div class="mega-col-title">MOBILE</div><div class="mega-list mb-3">{mega_mob}</div>
                    <div class="mega-col-title">MARKETING</div><div class="mega-list">{mega_mkt}</div>
                  </div>
                </div>
                <div class="mega-compact-action"><a href="/service-list" class="mega-view-all-link">View All Services <i class="bi bi-arrow-right ms-1"></i></a></div>
              </div>
            </div>
          </li>
          <li class="nav-item"><a class="nav-link{act('products')}" href="/products-list">PRODUCTS</a></li>
          <li class="nav-item"><a class="nav-link{act('portfolio')}" href="/portfolio-list">PORTFOLIO</a></li>
          <li class="nav-item dropdown">
            <a class="nav-link{act('career')}" href="/hiring" role="button" data-bs-toggle="dropdown" aria-expanded="false">CAREER <i class="bi bi-chevron-down nav-caret"></i></a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="/hiring">Hiring</a></li>
              <li><a class="dropdown-item" href="/apply-for-job">Apply For Job</a></li>
              <li><a class="dropdown-item" href="/internship">Internship</a></li>
              <li><a class="dropdown-item" href="/apply-for-internship">Apply For Internship</a></li>
            </ul>
          </li>
          <li class="nav-item"><a class="nav-link{act('blogs')}" href="/blogs">BLOGS</a></li>
          <li class="nav-item"><a class="nav-link{act('contact')}" href="/contact">CONTACT</a></li>
        </ul>
        <div class="d-flex flex-column flex-xl-row gap-2 ms-xl-2 mt-3 mt-xl-0">
          <a href="/internship-in-ahmedabad" class="nav-cta-btn nav-cta-internship">Internship</a>
          <a href="/training-in-ahmedabad" class="nav-cta-btn nav-cta-training">Training</a>
        </div>
      </div>
    </div>
  </nav>
</header>

<main>{body_html}</main>

<footer class="site-footer mt-5" style="background:#0B1528;">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-4">
        <a href="/" class="d-inline-block mb-3"><img src="/assets/branding/aarnik-logo.png" alt="{e(s['site_name'])} Logo" class="aarnik-logo-footer"></a>
        <p class="mb-3 small">{e(s['footer_about'])}</p>
        <ul class="list-unstyled footer-links small mb-3">
          <li class="d-flex align-items-center gap-2"><i class="bi bi-telephone text-danger"></i><a href="{e(phone_href)}">{e(phone)}</a></li>
          <li class="d-flex align-items-center gap-2"><i class="bi bi-envelope text-danger"></i><a href="mailto:{e(email)}">{e(email)}</a></li>
          <li class="d-flex align-items-start gap-2"><i class="bi bi-geo-alt text-primary mt-1"></i><span>{e(addr)}</span></li>
        </ul>
        <div class="d-flex flex-wrap gap-2">{footer_soc_html}</div>
      </div>
      <div class="col-6 col-lg-3">
        <h5>Our Services</h5>
        <ul class="list-unstyled footer-links small">{footer_srvs}<li><a href="/service-list" class="fw-semibold text-white">All Services &rarr;</a></li></ul>
      </div>
      <div class="col-6 col-lg-2">
        <h5>Quick Links</h5>
        <ul class="list-unstyled footer-links small">
          <li><a href="/about">About Company</a></li>
          <li><a href="/ceo">CEO &amp; Leadership</a></li>
          <li><a href="/products-list">Our Products</a></li>
          <li><a href="/portfolio-list">Portfolio</a></li>
          <li><a href="/hiring">Careers</a></li>
          <li><a href="/internship">Internships</a></li>
          <li><a href="/training">IT Training</a></li>
          <li><a href="/workshops">Workshops</a></li>
          <li><a href="/faq">FAQs</a></li>
          <li><a href="/testimonials">Testimonials</a></li>
          <li><a href="/blogs">Blogs</a></li>
          <li><a href="/contact">Contact Us</a></li>
        </ul>
      </div>
      <div class="col-lg-3">
        <h5>Hire Dedicated</h5>
        <ul class="list-unstyled footer-links small mb-3">
          {"".join(f'<li><a href="/hire/{slug}">Hire {e(label)}</a></li>' for slug, label, _ in HIRE_ROLES)}
        </ul>
        <a href="/contact?type=quote" class="btn btn-brand-red btn-sm px-3">Get a Free Quote &rarr;</a>
      </div>
    </div>
    <div class="footer-bottom d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
      <div>&copy; 2026 {e(s['copyright_text'])}</div>
      <div class="d-flex gap-3">
        <a href="/privacy-policy">Privacy Policy</a>
        <a href="/terms-and-conditions">Terms &amp; Conditions</a>
        <a href="/sitemap.xml">Sitemap</a>
      </div>
    </div>
  </div>
</footer>

<a href="https://wa.me/{wa_digits}?text={wa_msg}" target="_blank" rel="noopener" class="wa-float" aria-label="Chat on WhatsApp"><i class="bi bi-whatsapp"></i></a>
<button type="button" class="support-float-btn" data-bs-toggle="modal" data-bs-target="#supportEnquiryModal" aria-label="Quick Enquiry Support"><i class="bi bi-chat-dots-fill"></i><span class="d-none d-sm-inline">Quick Enquiry</span></button>

<div class="modal fade" id="supportEnquiryModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header" style="background: var(--dark-navy); color: #fff;">
        <div><h5 class="modal-title text-white mb-0">Aarnik Technology Support</h5><small class="text-white-50">Direct contact available via Phone, Email &amp; WhatsApp.</small></div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form data-static-form>
          <input type="hidden" name="subject" value="Quick Support Widget Enquiry">
          <div class="form-feedback"></div>
          <div class="mb-2"><input type="text" name="full_name" class="form-control" placeholder="Your Name *" required></div>
          <div class="mb-2"><input type="email" name="email" class="form-control" placeholder="Your Email *" required></div>
          <div class="mb-2"><input type="text" name="phone" class="form-control" placeholder="Your Contact Number *" required></div>
          <div class="mb-3"><textarea name="message" class="form-control" rows="3" placeholder="How can we help you? *" required></textarea></div>
          <button type="submit" class="btn btn-brand-red w-100">Send Enquiry</button>
        </form>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="/assets/js/site.js?v=1.0"></script>
</body>
</html>"""


def page_hero(title: str, crumbs: list[tuple[str, str | None]], subtitle: str = "") -> str:
    crumb_html = '<span class="breadcrumb-dot"></span>'.join(
        f'<a href="{e(href)}">{e(lbl)}</a>' if href else f'<span>{e(lbl)}</span>'
        for lbl, href in crumbs
    )
    sub = f'<p class="text-white-50 mb-0 mt-2" style="max-width:720px;">{e(subtitle)}</p>' if subtitle else ""
    return f'<section class="page-hero"><div class="container"><h1>{e(title)}</h1><div class="breadcrumb-pill">{crumb_html}</div>{sub}</div></section>'


def industries_section(site_name: str) -> str:
    tiles = "".join(
        f'<div class="col text-center"><div class="home-ind-tile" style="background:{bg};"><i class="bi {ico}"></i></div><div class="home-ind-label">{e(lbl)}</div></div>'
        for ico, lbl, bg in INDUSTRIES
    )
    return (
        f'<section class="section-pad"><div class="container detail-container">'
        f'<div class="text-center mb-4"><span class="section-eyebrow">{e(site_name.upper())}</span><h2 class="section-title mb-0">Industry Serve</h2></div>'
        f'<div class="home-industry-card"><div class="row g-3 row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-lg-7 justify-content-center">{tiles}</div></div>'
        f'</div></section>'
    )


def contact_split_section(s: dict[str, str], subject: str, subtitle: str, bg_class: str = "") -> str:
    phone = s["contact_phone"]
    phone_href = "tel:" + re.sub(r"\s+", "", phone)
    soc_html = "".join(
        f'<a href="{e(s[k])}" target="_blank" rel="noopener noreferrer" aria-label="{lbl}"><i class="bi {ico}"></i></a>'
        for k, ico, lbl in [("social_linkedin", "bi-linkedin", "LinkedIn"), ("social_twitter", "bi-twitter-x", "Twitter / X"), ("social_facebook", "bi-facebook", "Facebook"), ("social_instagram", "bi-instagram", "Instagram")]
        if s.get(k)
    )
    return f"""
<section class="section-pad {bg_class}" id="enquire">
  <div class="container detail-container">
    <div class="row g-4 align-items-stretch">
      <div class="col-lg-5">
        <div class="home-contact-dark h-100 d-flex flex-column">
          <span class="home-dark-eyebrow align-self-start mb-3">GET IN TOUCH</span>
          <h2 class="h3 text-white fw-bold mb-4">Feel free to get in touch with experts</h2>
          <div class="home-contact-item mb-3"><small class="d-block text-white-50">CALL DIRECTLY</small><a href="{e(phone_href)}" class="text-white fw-bold">{e(phone)}</a></div>
          <div class="home-contact-item mb-3"><small class="d-block text-white-50">EMAIL US</small><a href="mailto:{e(s['contact_email'])}" class="text-white fw-bold">{e(s['contact_email'])}</a></div>
          <div class="home-contact-item mb-4"><small class="d-block text-white-50">OUR ADDRESS</small><div class="text-white small fw-semibold">{e(s['contact_address'])}</div></div>
          <div class="mt-auto pt-3 border-top border-secondary border-opacity-25 d-flex align-items-center justify-content-between gap-2">
            <small class="text-white-50 fw-semibold">Follow Us:</small>
            <div class="detail-social-row d-flex gap-2">{soc_html}</div>
          </div>
        </div>
      </div>
      <div class="col-lg-7">
        <div class="form-card h-100">
          <h3 class="h5 fw-bold mb-1"><i class="bi bi-send text-danger me-2"></i>Send Us An Inquiry</h3>
          <p class="small text-muted mb-3">{subtitle}</p>
          <form data-static-form>
            <input type="hidden" name="subject" value="{e(subject)}">
            <div class="form-feedback"></div>
            <div class="row g-3">
              <div class="col-md-6"><label class="form-label small fw-semibold">Your Name *</label><input type="text" name="full_name" class="form-control" placeholder="Your name here" required></div>
              <div class="col-md-6"><label class="form-label small fw-semibold">Your Email *</label><input type="email" name="email" class="form-control" placeholder="Your email here" required></div>
              <div class="col-12"><label class="form-label small fw-semibold">Your Contact Number *</label><input type="text" name="phone" class="form-control" placeholder="Your mobile number here" required></div>
              <div class="col-12"><label class="form-label small fw-semibold">Message *</label><textarea name="message" class="form-control" rows="4" placeholder="Tell us about your requirement..." required></textarea></div>
              <div class="col-12"><button type="submit" class="btn btn-brand-red w-100 py-2">Send Message <span class="ms-1">&rarr;</span></button></div>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>"""


# ---------------------------------------------------------------------------
# Seed-Mode Page Builders (complete coverage of all public routes)
# ---------------------------------------------------------------------------
def build_home(data: dict[str, Any]) -> str:
    s = data["settings"]
    services = data["services"]
    portfolio = data["portfolio"]
    blogs = data["blogs"]
    testimonials = data["testimonials"]

    srv_cards = "".join(
        f'<div class="col-md-6 col-lg-4"><a href="/services/{e(x["slug"])}" class="srv-ref-card text-decoration-none">'
        f'<div class="srv-ref-thumb">{service_thumb_html(x)}</div>'
        f'<div class="srv-ref-body"><h3 class="srv-ref-title mb-2">{e(x["name"])}</h3>'
        f'<p class="small text-muted mb-3 flex-grow-1">{e(truncate(x["short_description"], 108))}</p>'
        f'<div class="srv-ref-readmore">Read more <span aria-hidden="true">&rarr;</span></div></div></a></div>'
        for x in services[:6]
    )
    pf_cards = "".join(
        f'<div class="col-md-6 col-lg-4"><a href="/portfolio/{e(p["slug"])}" class="corp-card p-3 text-decoration-none h-100">'
        f'<span class="badge bg-primary-subtle text-primary align-self-start mb-2">{e(p["category_name"])}</span>'
        f'<h3 class="h6 fw-bold text-dark mb-2">{e(p["title"])}</h3>'
        f'<p class="small text-muted flex-grow-1 mb-2">{e(truncate(p["short_description"], 100))}</p>'
        f'<span class="small fw-semibold text-danger">View Project &rarr;</span></a></div>'
        for p in portfolio
    )
    blog_banners = ["laravel-development.jpg", "android-app-development.jpg", "python-development.jpg"]
    blog_cards = "".join(
        f'<div class="col-md-6 col-lg-4"><a href="/blogs/{e(b["slug"])}" class="srv-ref-card text-decoration-none">'
        f'<div class="srv-ref-thumb"><img src="/assets/images/services/{blog_banners[i % len(blog_banners)]}" alt="{e(b["title"])}" class="srv-ref-banner-img" loading="lazy"></div>'
        f'<div class="srv-ref-body"><div class="srv-ref-cat">{e(b["category_name"])}</div>'
        f'<h3 class="srv-ref-title mb-2">{e(b["title"])}</h3>'
        f'<p class="small text-muted mb-3 flex-grow-1">{e(truncate(b["short_description"], 98))}</p>'
        f'<div class="srv-ref-readmore">Read article <span aria-hidden="true">&rarr;</span></div></div></a></div>'
        for i, b in enumerate(blogs)
    )
    testi_cards = "".join(
        f'<div class="col-md-6"><div class="corp-card p-4 h-100"><p class="text-muted mb-3">&ldquo;{e(t["quote"])}&rdquo;</p>'
        f'<div class="fw-bold small text-dark">{e(t["author_name"])}</div><small class="text-muted">{e(t["role_company"])}</small></div></div>'
        for t in testimonials
    )
    expertise = [
        ("bi-tools", "Website Maintenance", "Proactive updates, security hardening, backups, and performance tuning."),
        ("bi-robot", "AI & ML Solutions", "Practical intelligent automation, predictive analytics, and API-driven ML workflows."),
        ("bi-code-slash", "Web Development", "Custom responsive portals and enterprise web systems engineered cleanly."),
        ("bi-phone", "Mobile App Engineering", "Native Android, iOS, and cross-platform Flutter applications."),
        ("bi-cpu", "Custom Software", "Bespoke software aligned precisely to your business processes."),
        ("bi-mortarboard", "Internship & Training", "Hands-on industrial training and final-year mentorship across modern stacks."),
    ]
    exp_html = "".join(
        f'<div class="col-md-6 col-lg-4"><div class="home-expertise-card"><div class="home-expertise-ico"><i class="bi {ico}"></i></div>'
        f'<div><h3 class="h6 text-white fw-bold mb-2">{e(t)}</h3><p class="small text-white-50 mb-0">{e(d)}</p></div></div></div>'
        for ico, t, d in expertise
    )
    return f"""
<div id="heroCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5500">
  <div class="carousel-inner">
    <div class="carousel-item active"><section class="hero-slide"><div class="container">
      <div class="row align-items-center g-4"><div class="col-lg-7">
        <span class="badge bg-danger mb-3 px-3 py-2">Welcome to {e(s['site_name'])}</span>
        <h1 class="display-5 fw-bold text-white mb-3">Web, Mobile &amp; Enterprise Software Built for Scale</h1>
        <p class="lead text-white-50 mb-4 fs-6">We design, engineer, and maintain dependable web platforms, mobile apps, AI/ML solutions, and digital growth strategies.</p>
        <div class="d-flex flex-wrap gap-3"><a href="/service-list" class="btn btn-brand-red px-4 py-2">Explore Services &rarr;</a><a href="/contact?type=quote" class="btn btn-outline-light px-4 py-2">Get Free Quote</a></div>
      </div><div class="col-lg-5 text-center d-none d-lg-block"><img src="/assets/images/about/about-intro-illustration.svg" alt="Aarnik Technology" class="img-fluid" style="max-height:310px;"></div></div>
    </div></section></div>
    <div class="carousel-item"><section class="hero-slide"><div class="container">
      <div class="row align-items-center g-4"><div class="col-lg-7">
        <span class="badge bg-danger mb-3 px-3 py-2">Practical IT Training &amp; Internships</span>
        <h2 class="display-5 fw-bold text-white mb-3">Hands-On Industrial Training &amp; Final-Year Mentorship</h2>
        <p class="lead text-white-50 mb-4 fs-6">Structured online and offline programs across Python, Django, Laravel, React, Node.js, MERN, Flutter, AI/ML, and Cybersecurity.</p>
        <div class="d-flex flex-wrap gap-3"><a href="/apply-for-internship" class="btn btn-brand-red px-4 py-2">Apply For Internship &rarr;</a><a href="/training-in-ahmedabad" class="btn btn-outline-light px-4 py-2">Explore Training</a></div>
      </div><div class="col-lg-5 text-center d-none d-lg-block"><img src="/assets/images/about/what-we-do-illustration.svg" alt="IT Training" class="img-fluid" style="max-height:310px;"></div></div>
    </div></section></div>
  </div>
</div>

<section class="section-pad">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6"><img src="/assets/images/about/about-intro-illustration.svg" alt="About Aarnik Technology" class="img-fluid rounded-4 border shadow-sm bg-light p-3"></div>
      <div class="col-lg-6">
        <span class="section-eyebrow">ABOUT {e(s['site_name'].upper())}</span>
        <h2 class="section-title mb-3">Technology That Aligns With Your Business Goals</h2>
        <p class="text-muted mb-3">Aarnik Technology combines clean engineering practices, modern frameworks, and transparent communication to deliver maintainable software products, mobile solutions, and practical industrial training.</p>
        <div class="d-flex flex-wrap gap-3"><a href="/about" class="btn btn-brand-blue px-4">Read More &rarr;</a><a href="/ceo" class="btn btn-outline-dark px-4">CEO Message</a></div>
      </div>
    </div>
  </div>
</section>

<section class="section-pad section-light">
  <div class="container">
    <div class="text-center mb-4"><span class="section-eyebrow">OUR SERVICES</span><h2 class="section-title mb-0">End-to-End IT Services &amp; Engineering Expertise</h2></div>
    <div class="row g-4">{srv_cards}</div>
    <div class="text-center mt-4"><a href="/service-list" class="btn btn-brand-blue px-4">View All {len(services)} Services &rarr;</a></div>
  </div>
</section>

<section class="py-4 reveal-on-scroll">
  <div class="container"><div class="row g-3 justify-content-center">
    <div class="col-6 col-md-3"><div class="home-stat-box"><i class="bi bi-gear-wide-connected text-danger fs-4 mb-1"></i><div class="home-stat-num" data-counter-target="{len(services)}">{len(services)}</div><div class="home-stat-lbl">ACTIVE SERVICES</div></div></div>
    <div class="col-6 col-md-3"><div class="home-stat-box"><i class="bi bi-mortarboard text-danger fs-4 mb-1"></i><div class="home-stat-num" data-counter-target="{len(data['internships'])}">{len(data['internships'])}</div><div class="home-stat-lbl">INTERNSHIP TRACKS</div></div></div>
    <div class="col-6 col-md-3"><div class="home-stat-box"><i class="bi bi-journal-code text-danger fs-4 mb-1"></i><div class="home-stat-num" data-counter-target="{len(data['training_programs'])}">{len(data['training_programs'])}</div><div class="home-stat-lbl">TRAINING COURSES</div></div></div>
    <div class="col-6 col-md-3"><div class="home-stat-box"><i class="bi bi-kanban text-danger fs-4 mb-1"></i><div class="home-stat-num" data-counter-target="{len(portfolio)}">{len(portfolio)}</div><div class="home-stat-lbl">SHOWCASE PROJECTS</div></div></div>
  </div></div>
</section>

<section class="section-pad home-dark-section mt-4">
  <div class="container"><div class="text-center mb-5"><span class="home-dark-eyebrow">OUR EXPERTISE</span><h2 class="text-white fw-bold mt-2 mb-0">We Provide The Best Services</h2></div><div class="row g-4">{exp_html}</div></div>
</section>

{industries_section(s['site_name'])}

<section class="section-pad section-light">
  <div class="container"><div class="text-center mb-4"><span class="section-eyebrow">PORTFOLIO SHOWCASE</span><h2 class="section-title mb-0">Featured Demonstration Projects</h2></div><div class="row g-4">{pf_cards}</div><div class="text-center mt-4"><a href="/portfolio-list" class="btn btn-brand-red px-4">View Full Portfolio &rarr;</a></div></div>
</section>

<section class="section-pad">
  <div class="container"><div class="text-center mb-4"><span class="section-eyebrow">TESTIMONIALS</span><h2 class="section-title mb-0">Client &amp; Trainee Feedback</h2></div><div class="row g-4">{testi_cards}</div></div>
</section>

<section class="section-pad section-light">
  <div class="container"><div class="text-center mb-4"><span class="section-eyebrow">LATEST BLOGS</span><h2 class="section-title mb-0">Insights, Guides &amp; Engineering Articles</h2></div><div class="row g-4">{blog_cards}</div></div>
</section>

{contact_split_section(s, "Homepage Enquiry", "Share your requirements and our team will reach back during business hours.")}
"""


def build_services_list(data: dict[str, Any]) -> str:
    services = data["services"]
    cards = "".join(
        f'<div class="col-md-6 col-lg-4" data-filter-item data-category="{e(x["category_slug"])}" data-search-text="{e(x["name"] + " " + x["short_description"])}">'
        f'<a href="/services/{e(x["slug"])}" class="srv-ref-card text-decoration-none">'
        f'<div class="srv-ref-thumb">{service_thumb_html(x)}</div>'
        f'<div class="srv-ref-body"><div class="srv-ref-cat">{e(x["category_name"])}</div>'
        f'<h2 class="srv-ref-title">{e(x["name"])}</h2>'
        f'<div class="srv-ref-readmore">Read more <span aria-hidden="true">&rarr;</span></div></div></a></div>'
        for x in services
    )
    return page_hero("Our Services", [("Home", "/"), ("Services", None)], "Complete web development, mobile application, AI/ML, and digital marketing solutions.") + f"""
<section class="section-pad">
  <div class="container">
    <div class="d-flex flex-wrap justify-content-center gap-2 mb-4">
      <button type="button" class="srv-pill-btn active" data-filter-btn="all">All Services ({len(services)})</button>
      <button type="button" class="srv-pill-btn" data-filter-btn="web-development">Web Development</button>
      <button type="button" class="srv-pill-btn" data-filter-btn="mobile-development">Mobile Development</button>
      <button type="button" class="srv-pill-btn" data-filter-btn="marketing">Marketing</button>
    </div>
    <div class="row g-4">{cards}</div>
    <div class="text-center py-5 d-none" data-empty-state><p class="text-muted mb-0">No services match your selected filter.</p></div>
  </div>
</section>"""


def build_service_detail(data: dict[str, Any], srv: dict[str, Any]) -> str:
    s = data["settings"]
    sid = int(srv["id"])
    name = str(srv["name"])
    slug = str(srv["slug"])
    feats = data["service_features"].get(sid, [])
    techs = data["service_techs"].get(sid, [])
    faqs = data["service_faqs"].get(sid, [])
    feat_li = "".join(f'<li><i class="bi bi-check-circle"></i><span>{e(f["title"])} — {e(f["description"])}</span></li>' for f in feats) or f'<li><i class="bi bi-check-circle"></i><span>Clean, maintainable {e(name)} architecture</span></li><li><i class="bi bi-check-circle"></i><span>Responsive, security-focused implementation</span></li>'
    offer_li = "".join(f'<li><i class="bi bi-check-circle"></i><span>{e(x)}</span></li>' for x in (lines_to_list(srv.get("process_steps")) or ["API development & integration", "UI/UX design & implementation", f"{name} consultation", "Testing, deployment & ongoing maintenance"]))
    ben_li = "".join(f'<li><i class="bi bi-check-circle"></i><span>{e(x)}</span></li>' for x in (lines_to_list(srv.get("benefits")) or ["Reliable, maintainable engineering", "Scalable growth-ready foundation", "Faster delivery with clear milestones"]))
    tech_badges = "".join(f'<span class="badge bg-light text-dark border px-3 py-2 fw-semibold">{e(t["name"])}</span>' for t in techs)
    banner = f'<div class="col-lg-4"><div class="rounded-3 overflow-hidden border shadow-sm"><img src="/assets/images/services/{e(slug)}.jpg" alt="{e(name)}" class="w-100" style="aspect-ratio:16/10;object-fit:cover;display:block;"></div></div>' if has_service_banner(slug) else ""

    if not faqs:
        faqs = [
            {"question": f"What is included in your {name}?", "answer": f"Discovery, planning, implementation, QA testing, deployment support, and optional ongoing maintenance tailored to your scope."},
            {"question": f"How long does a typical {name} project take?", "answer": "Timelines depend on feature complexity and integrations. We share a clear milestone schedule before starting."},
            {"question": f"Can {name} integrate with our existing systems?", "answer": "Yes. We build clean APIs and database integrations compatible with your existing tools."},
            {"question": "Do you provide post-launch support?", "answer": "Yes. We offer ongoing maintenance, updates, monitoring, and enhancements."},
        ]
    faq_l = "".join(f'<div class="accordion-item"><h3 class="accordion-header"><button class="accordion-button {"" if i==0 else "collapsed"}" type="button" data-bs-toggle="collapse" data-bs-target="#sfl{i}">{e(f["question"])}</button></h3><div id="sfl{i}" class="accordion-collapse collapse {"show" if i==0 else ""}" data-bs-parent="#srvFaqL"><div class="accordion-body">{e(f["answer"])}</div></div></div>' for i, f in enumerate(faqs[::2]))
    faq_r = "".join(f'<div class="accordion-item"><h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sfr{i}">{e(f["question"])}</button></h3><div id="sfr{i}" class="accordion-collapse collapse" data-bs-parent="#srvFaqR"><div class="accordion-body">{e(f["answer"])}</div></div></div>' for i, f in enumerate(faqs[1::2]))
    related = [x for x in data["services"] if x["category_slug"] == srv["category_slug"] and x["slug"] != slug][:4]
    rel_html = "".join(f'<div class="col-sm-6 col-lg-3"><a href="/services/{e(x["slug"])}" class="corp-card p-3 text-decoration-none h-100"><div class="mb-2">{service_icon_html(x, 30)}</div><div class="fw-bold small text-dark mb-1">{e(x["name"])}</div><div class="small text-muted">{e(truncate(x["short_description"], 68))}</div></a></div>' for x in related)

    return page_hero(name, [("Home", "/"), ("Services", "/service-list"), (name, None)]) + f"""
<section class="section-pad pb-3"><div class="container detail-container"><div class="detail-panel"><div class="row g-4 align-items-center">
  <div class="{'col-lg-8' if banner else 'col-12'}"><span class="detail-eyebrow-pill mb-2">SERVICE OVERVIEW</span><h2 class="h4 fw-bold text-dark mb-3">{e(name)}</h2>
  <p class="small text-muted mb-3" style="line-height:1.7;">{e(srv.get('overview') or srv['short_description'])}</p>
  <div class="small text-muted" style="line-height:1.7;">{srv.get('description') or ''}</div>
  <div class="d-flex flex-wrap gap-2 mt-3">{tech_badges}</div></div>{banner}
</div></div></div></section>

<section class="py-3"><div class="container detail-container"><div class="detail-cap-strip"><div class="row g-3 justify-content-center">
  <div class="col-6 col-md-3"><div class="detail-cap-item"><div class="detail-cap-icon"><i class="bi bi-window-sidebar"></i></div><div class="detail-cap-title">Clean &amp; Modern<br>Design</div></div></div>
  <div class="col-6 col-md-3"><div class="detail-cap-item"><div class="detail-cap-icon"><i class="bi bi-code-square"></i></div><div class="detail-cap-title">Useful<br>Shortcodes</div></div></div>
  <div class="col-6 col-md-3"><div class="detail-cap-item"><div class="detail-cap-icon"><i class="bi bi-grid-1x2"></i></div><div class="detail-cap-title">Multipurpose<br>Concept</div></div></div>
  <div class="col-6 col-md-3"><div class="detail-cap-item"><div class="detail-cap-icon"><i class="bi bi-phone"></i></div><div class="detail-cap-title">Responsive<br>Layout</div></div></div>
</div></div></div></section>

<section class="py-3"><div class="container detail-container"><div class="row g-4 align-items-stretch">
  <div class="col-lg-6"><div class="detail-panel detail-panel-red h-100"><h2 class="h6 fw-bold text-dark mb-2">{e(name)} Features</h2><p class="small text-muted mb-3">Key capabilities that make {e(name)} dependable for modern digital products:</p><ul class="detail-check-list">{feat_li}</ul></div></div>
  <div class="col-lg-6"><div class="detail-panel detail-panel-navy h-100"><h2 class="h6 fw-bold text-dark mb-2">Our {e(name)} Solutions</h2><p class="small text-muted mb-3">We offer a focused range of solutions under {e(name)}:</p><ul class="detail-check-list">{offer_li}</ul></div></div>
</div></div></section>

<section class="py-3"><div class="container detail-container"><div class="detail-panel"><h2 class="h6 fw-bold text-dark mb-2">How {e(name)} will help you grow your business?</h2><ul class="detail-check-list">{ben_li}</ul></div></div></section>
<section class="py-3 pb-4"><div class="container detail-container"><div class="detail-panel"><h2 class="h6 fw-bold text-dark mb-2">Why Choose us for {e(name)}?</h2><ul class="detail-check-list">
  <li><i class="bi bi-check-circle"></i><span>We understand modern standards and deliver practical, maintainable {e(name)} solutions.</span></li>
  <li><i class="bi bi-check-circle"></i><span>Structured development, version control, and QA practices for dependable delivery.</span></li>
  <li><i class="bi bi-check-circle"></i><span>Security-first engineering with clear milestone communication.</span></li>
</ul></div></div></section>

{industries_section(s['site_name'])}

<section class="section-pad section-light"><div class="container detail-container">
  <div class="text-center mb-4"><span class="section-eyebrow">GOT QUESTIONS?</span><h2 class="section-title mb-1">Frequently Asked Questions</h2><p class="small text-muted mb-0">Everything you need to know about our {e(name)} services.</p></div>
  <div class="row g-3"><div class="col-md-6"><div class="accordion detail-faq-accordion" id="srvFaqL">{faq_l}</div></div><div class="col-md-6"><div class="accordion detail-faq-accordion" id="srvFaqR">{faq_r}</div></div></div>
</div></section>

{contact_split_section(s, name + " Inquiry", f"Inquire about <strong>{e(name)}</strong> and our team will get back to you promptly.")}

<section class="section-pad section-light pt-4"><div class="container detail-container"><div class="d-flex justify-content-between align-items-center mb-3"><h2 class="h5 fw-bold mb-0">Related Services</h2><a href="/service-list" class="small fw-bold text-danger">View All Services &rarr;</a></div><div class="row g-3">{rel_html}</div></div></section>"""


def build_internship_detail(data: dict[str, Any], item: dict[str, Any]) -> str:
    s = data["settings"]
    title = str(item["title"])
    domain = str(item.get("technology_domain") or "")
    outcomes = lines_to_list(item.get("learning_outcomes"))
    feats = lines_to_list(item.get("training_features"))
    out_li = "".join(f'<li><i class="bi bi-check-circle"></i><span>{e(x)}</span></li>' for x in outcomes)
    feat_li = "".join(f'<li><i class="bi bi-check-circle"></i><span>{e(x)}</span></li>' for x in feats)
    apply_url = "/apply-for-internship?program=" + urllib.parse.quote(title)
    return page_hero(title, [("Home", "/"), ("Internships", "/internship-list"), (title, None)]) + f"""
<section class="section-pad pb-3"><div class="container detail-container"><div class="detail-panel">
  <span class="detail-eyebrow-pill mb-2">INTERNSHIP PROGRAM</span>
  <h2 class="h4 fw-bold text-dark mb-1">{e(title)}</h2>
  <div class="small fw-semibold text-primary mb-3">{e(title)} Program at {e(s['site_name'])}</div>
  <p class="small text-muted mb-3" style="line-height:1.7;">{e(item.get('overview') or item['short_description'])}</p>
  <div class="d-flex flex-wrap gap-2">
    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2"><i class="bi bi-clock me-1"></i>{e(item.get('duration'))}</span>
    <span class="badge bg-light text-dark border px-3 py-2"><i class="bi bi-display me-1"></i>{e(item.get('training_mode'))}</span>
    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-2"><i class="bi bi-code-slash me-1"></i>{e(domain)}</span>
  </div>
</div></div></section>
<section class="py-3"><div class="container detail-container"><div class="row g-4 align-items-stretch">
  <div class="col-lg-6"><div class="detail-panel detail-panel-red h-100"><h2 class="h6 fw-bold text-dark mb-2">What Will You Learn?</h2><ul class="detail-check-list mb-3">{out_li}</ul>
    <h2 class="h6 fw-bold text-dark mb-2 pt-2 border-top">Training Curriculum Highlights</h2><ul class="detail-check-list">
      <li><i class="bi bi-check-circle"></i><span>1. Core fundamentals &amp; development environment</span></li>
      <li><i class="bi bi-check-circle"></i><span>2. Database design, SQL &amp; backend architecture</span></li>
      <li><i class="bi bi-check-circle"></i><span>3. Responsive UI, APIs &amp; validation workflows</span></li>
      <li><i class="bi bi-check-circle"></i><span>4. Guided project review &amp; completion evaluation</span></li>
    </ul></div></div>
  <div class="col-lg-6"><div class="detail-panel detail-panel-navy h-100"><h2 class="h6 fw-bold text-dark mb-2">Why Choose Our {e(title)}?</h2><ul class="detail-check-list mb-3">{feat_li}</ul>
    <h2 class="h6 fw-bold text-dark mb-2 pt-2 border-top">Who Can Apply?</h2><p class="small text-muted mb-0"><strong>Eligibility:</strong> {e(item.get('eligibility'))}</p></div></div>
</div></div></section>
<section class="py-3"><div class="container detail-container"><div class="detail-cta-strip d-flex flex-column flex-md-row align-items-center justify-content-between gap-3">
  <div><h2 class="h6 fw-bold text-white mb-1">Ready to Kickstart Your Career with {e(title)}?</h2><p class="small text-white-50 mb-0">Apply now for structured mentorship and hands-on project guidance.</p></div>
  <a href="{e(apply_url)}" class="btn btn-brand-red px-4 flex-shrink-0">Apply Now &rarr;</a>
</div></div></section>
{contact_split_section(s, title + " Inquiry", f"Inquire about <strong>{e(title)}</strong> and our counselors will guide you through batch timings.", "section-light")}"""


def build_internships_list(data: dict[str, Any]) -> str:
    banners = ["ai-ml-development.jpg", "python-development.jpg", "mern-stack-development.jpg", "react-js-development.jpg", "laravel-development.jpg", "node-js-development.jpg"]
    cards = "".join(
        f'<div class="col-sm-6 col-lg-3"><div class="srv-ref-card h-100"><div class="srv-ref-thumb"><img src="/assets/images/services/{banners[i % len(banners)]}" alt="{e(x["title"])}" class="srv-ref-banner-img" loading="lazy"></div>'
        f'<div class="srv-ref-body p-3"><div class="d-flex justify-content-between small mb-2"><span class="badge bg-primary-subtle text-primary">{e(x["duration"])}</span><span class="text-muted">{e(x["training_mode"])}</span></div>'
        f'<h2 class="h6 fw-bold text-dark mb-2">{e(x["title"])}</h2><p class="small text-muted flex-grow-1 mb-3">{e(truncate(x["short_description"], 85))}</p>'
        f'<div class="d-flex gap-2 mt-auto"><a href="/internship/{e(x["slug"])}" class="btn btn-sm btn-outline-dark flex-fill">Read More</a><a href="/apply-for-internship?program={urllib.parse.quote(str(x["title"]))}" class="btn btn-sm btn-brand-red flex-fill">Apply Now</a></div></div></div></div>'
        for i, x in enumerate(data["internships"])
    )
    return page_hero("Internship & Industrial Training", [("Home", "/"), ("Internships", None)], "Structured online and offline programs for Diploma, BE, BTech, BCA, BSc IT, BBA, MBA, MCA, and MSc IT students.") + f'<section class="section-pad"><div class="container"><div class="row g-4">{cards}</div></div></section>'


def build_internship_ahmedabad(data: dict[str, Any]) -> str:
    s = data["settings"]
    tech16 = [
        ("python.svg", "Python Internship"), ("custom-dev.svg", "Full Stack Internship"), ("mern.svg", "MERN Stack Internship"), ("flutter.svg", "Flutter Internship"),
        ("ai-ml.svg", "AI & ML Internship"), ("data-science.svg", "Data Analytics"), ("data-science.svg", "Data Science Internship"), ("php.svg", "PHP Internship"),
        ("laravel.svg", "Laravel Internship"), ("nodejs.svg", "Node JS Internship"), ("react.svg", "React JS Internship"), ("android.svg", "Android App Internship"),
        ("ios.svg", "iOS App Internship"), ("custom-dev.svg", "Web Development"), ("maintenance.svg", "Web Design Internship"), ("digital-marketing.svg", "Digital Marketing"),
    ]
    tech_grid = "".join(f'<div class="col-6 col-md-4 col-lg-3"><a href="/apply-for-internship?program={urllib.parse.quote(lbl)}" class="bg-white border rounded-3 p-3 d-flex align-items-center gap-2 text-decoration-none text-dark shadow-sm h-100">{tech_icon_html(ico, lbl, 26)}<span class="small fw-semibold">{e(lbl)}</span></a></div>' for ico, lbl in tech16)
    return page_hero("Internship In Ahmedabad", [("Home", "/"), ("Internship In Ahmedabad", None)]) + f"""
<section class="section-pad pb-3"><div class="container text-center" style="max-width:820px;">
  <h2 class="h4 fw-bold mb-2">Internship-Based Learning Opportunity at {e(s['site_name'])}</h2>
  <p class="small text-muted mb-0">Practical training across Python, Django, PHP, Laravel, React, Node.js, MERN Stack, Flutter, AI/ML, Data Science, and Cybersecurity.</p>
</div></section>
<section class="section-pad section-light"><div class="container detail-container"><div class="text-center mb-4"><span class="section-eyebrow">ALL PROGRAMS</span><h2 class="section-title mb-1">16 Technologies &mdash; Choose What You Want to Learn</h2></div><div class="row g-3">{tech_grid}</div><div class="text-center mt-4"><a href="/apply-for-internship" class="btn btn-brand-red px-4">Apply For Internship &rarr;</a></div></div></section>
{build_internships_list(data).split("</section>", 1)[1]}
{contact_split_section(s, "Internship in Ahmedabad Inquiry", "Fill out the form below or contact our advisors directly.")}"""


def build_training_list(data: dict[str, Any]) -> str:
    cards = "".join(
        f'<div class="col-sm-6 col-lg-3"><a href="/training/{e(t["slug"])}" class="corp-card p-4 text-decoration-none h-100 text-center">'
        f'<div class="mx-auto mb-3">{tech_icon_html(str(t.get("icon_ref") or "custom-dev.svg"), t["title"], 44)}</div>'
        f'<h2 class="h6 fw-bold text-dark mb-1">{e(t["title"])}</h2><div class="small text-danger fw-semibold mb-2">{e(t.get("duration"))}</div>'
        f'<p class="small text-muted flex-grow-1 mb-2">{e(truncate(t["short_description"], 80))}</p><span class="small fw-bold text-primary">Explore Course &rarr;</span></a></div>'
        for t in data["training_programs"]
    )
    return page_hero("IT Training in Ahmedabad", [("Home", "/"), ("Training", None)], "Hands-on courses designed for students and aspiring software engineers.") + f'<section class="section-pad"><div class="container"><div class="row g-4">{cards}</div></div></section>'


def build_training_detail(data: dict[str, Any], t: dict[str, Any]) -> str:
    s = data["settings"]
    curr = "".join(f'<li><i class="bi bi-check-circle"></i><span>{e(x)}</span></li>' for x in lines_to_list(t.get("curriculum")))
    return page_hero(t["title"] + " Training", [("Home", "/"), ("Training", "/training-in-ahmedabad"), (t["title"], None)]) + f"""
<section class="section-pad pb-3"><div class="container detail-container"><div class="detail-panel">
  <div class="d-flex align-items-center gap-3 mb-3">{tech_icon_html(str(t.get("icon_ref") or "custom-dev.svg"), t["title"], 48)}<div><h2 class="h4 fw-bold mb-0">{e(t["title"])} Training</h2><small class="text-muted">{e(t["duration"])} &middot; {e(t["training_mode"])} &middot; {e(t["eligibility"])}</small></div></div>
  <p class="small text-muted mb-3">{e(t["short_description"])}</p>
  <h3 class="h6 fw-bold mb-2">Course Curriculum</h3><ul class="detail-check-list">{curr}</ul>
</div></div></section>
{contact_split_section(s, t["title"] + " Training Inquiry", f"Inquire about our <strong>{e(t['title'])}</strong> training program.", "section-light")}"""


def build_simple_page(data: dict[str, Any], title: str, slug: str, active_key: str, body_html: str) -> str:
    return page_hero(title, [("Home", "/"), (title, None)]) + f'<section class="section-pad"><div class="container detail-container">{body_html}</div></section>'


def build_apply_form_page(data: dict[str, Any], is_job: bool) -> str:
    title = "Apply For Job" if is_job else "Apply For Internship"
    crumbs = [("Home", "/"), ("Career", "/hiring"), (title, None)]
    opts = "".join(f'<option>{e(j["title"])}</option>' for j in data["jobs"]) if is_job else "".join(f'<option>{e(i["title"])}</option>' for i in data["internships"])
    if is_job:
        form_inner = f"""
<div class="row g-3">
  <div class="col-md-6"><label class="form-label small fw-semibold">Job Position *</label><select name="position" class="form-select" required><option value="">Select Position</option>{opts}</select></div>
  <div class="col-md-6"><label class="form-label small fw-semibold">Full Name *</label><input type="text" name="full_name" class="form-control" required></div>
  <div class="col-md-6"><label class="form-label small fw-semibold">Email *</label><input type="email" name="email" class="form-control" required></div>
  <div class="col-md-6"><label class="form-label small fw-semibold">Mobile / WhatsApp *</label><input type="text" name="phone" class="form-control" required></div>
  <div class="col-12"><label class="form-label small fw-semibold">Total Experience *</label><select name="experience" class="form-select" data-exp-toggle required><option value="">Select Experience</option><option>Fresher</option><option>0 - 1 Year</option><option>1 - 3 Years</option><option>3+ Years</option></select></div>
  <div class="col-12 d-none" data-exp-fields><div class="row g-3">
    <div class="col-md-6"><label class="form-label small fw-semibold">Previous Employer</label><input type="text" name="previous_employer" class="form-control"></div>
    <div class="col-md-6"><label class="form-label small fw-semibold">Notice Period</label><input type="text" name="notice_period" class="form-control"></div>
    <div class="col-md-6"><label class="form-label small fw-semibold">Current CTC</label><input type="text" name="current_ctc" class="form-control"></div>
    <div class="col-md-6"><label class="form-label small fw-semibold">Expected CTC</label><input type="text" name="expected_ctc" class="form-control"></div>
  </div></div>
  <div class="col-12"><label class="form-label small fw-semibold">Resume (PDF/DOC/DOCX, max 5MB)</label><input type="file" name="resume" class="form-control" accept=".pdf,.doc,.docx"></div>
  <div class="col-12"><label class="form-label small fw-semibold">Cover Note</label><textarea name="message" class="form-control" rows="3"></textarea></div>
  <div class="col-12"><button type="submit" class="btn btn-brand-red w-100 py-2">Submit Application</button></div>
</div>"""
    else:
        form_inner = f"""
<div class="row g-3">
  <div class="col-md-6"><label class="form-label small fw-semibold">Student Full Name *</label><input type="text" name="full_name" class="form-control" required></div>
  <div class="col-md-6"><label class="form-label small fw-semibold">Email *</label><input type="email" name="email" class="form-control" required></div>
  <div class="col-md-6"><label class="form-label small fw-semibold">Contact Number *</label><input type="text" name="phone" class="form-control" required></div>
  <div class="col-md-6"><label class="form-label small fw-semibold">Gender *</label><select name="gender" class="form-select" required><option value="">Select</option><option>Male</option><option>Female</option><option>Other</option></select></div>
  <div class="col-md-6"><label class="form-label small fw-semibold">Internship Program / Domain *</label><select name="program_name" class="form-select" required><option value="">Select Program</option>{opts}</select></div>
  <div class="col-md-6"><label class="form-label small fw-semibold">Duration *</label><select name="duration" class="form-select" required><option>120 Hours</option><option>3 Months</option><option>6 Months</option></select></div>
  <div class="col-md-6"><label class="form-label small fw-semibold">Mode *</label><select name="mode" class="form-select" required><option>Offline</option><option>Online</option><option>Hybrid</option></select></div>
  <div class="col-md-6"><label class="form-label small fw-semibold">City *</label><input type="text" name="city" class="form-control" required></div>
  <div class="col-md-6"><label class="form-label small fw-semibold">College Name *</label><input type="text" name="college" class="form-control" required></div>
  <div class="col-md-3"><label class="form-label small fw-semibold">Degree *</label><input type="text" name="qualification" class="form-control" required></div>
  <div class="col-md-3"><label class="form-label small fw-semibold">Semester *</label><input type="text" name="semester" class="form-control" required></div>
  <div class="col-12"><label class="form-label small fw-semibold">GitHub Profile (Optional)</label><input type="url" name="github_url" class="form-control" placeholder="https://github.com/username"></div>
  <div class="col-12"><label class="form-label small fw-semibold">Resume (PDF/DOC/DOCX)</label><input type="file" name="resume" class="form-control" accept=".pdf,.doc,.docx"></div>
  <div class="col-12"><label class="form-label small fw-semibold">Message *</label><textarea name="message" class="form-control" rows="3" required></textarea></div>
  <div class="col-12"><button type="submit" class="btn btn-brand-red w-100 py-2">Send Message</button></div>
</div>"""
    return page_hero(title, crumbs) + f"""
<section class="section-pad"><div class="container detail-container"><div class="form-card">
  <div class="alert alert-info small mb-4"><i class="bi bi-info-circle me-1"></i>This is a static frontend deployment. File uploads and automated form submissions require the live backend server; submitting below will show direct Email, Phone, and WhatsApp contact options.</div>
  <form data-static-form><div class="form-feedback"></div>{form_inner}</form>
</div></div></section>"""


def export_seed_mode() -> list[str]:
    data = load_seed_data()
    s = data["settings"]
    site_name = s["site_name"]
    routes_exported: list[str] = []

    def emit(route: str, title: str, desc: str, body: str, active: str = "", aliases: list[str] | None = None) -> None:
        html_doc = render_layout(data, route, title, desc, body, active)
        write_route(route, html_doc)
        routes_exported.append(route)
        for al in (aliases or []):
            write_route(al, html_doc)
            routes_exported.append(al)

    emit("/", f"{site_name} | Web, Mobile, AI/ML & IT Training Company", s["site_description"], build_home(data), "home")

    # Company pages
    about_p = data["pages"].get("about", {})
    about_body = (
        '<div class="row g-4 align-items-center mb-4">'
        '<div class="col-lg-7"><div class="detail-panel">' + str(about_p.get("content", "")) + '</div></div>'
        '<div class="col-lg-5"><img src="/assets/images/about/about-intro-illustration.svg" alt="About Aarnik Technology" class="img-fluid"></div></div>'
        '<div class="row g-4 text-center">'
        '<div class="col-md-4"><div class="corp-card p-3"><img src="/assets/images/about/mission-illustration.svg" alt="Mission" class="img-fluid mb-2" style="max-height:130px;"><h3 class="h6 fw-bold">Mission</h3></div></div>'
        '<div class="col-md-4"><div class="corp-card p-3"><img src="/assets/images/about/vision-illustration.svg" alt="Vision" class="img-fluid mb-2" style="max-height:130px;"><h3 class="h6 fw-bold">Vision</h3></div></div>'
        '<div class="col-md-4"><div class="corp-card p-3"><img src="/assets/images/about/values-illustration.svg" alt="Values" class="img-fluid mb-2" style="max-height:130px;"><h3 class="h6 fw-bold">Core Values</h3></div></div></div>'
    )
    emit("/about", f"About Us | {site_name}", "About Aarnik Technology, mission, vision, and values.", build_simple_page(data, "About Us", "about", "company", about_body), "company")

    ceo_p = data["pages"].get("ceo", {})
    emit("/ceo", f"CEO Message | {site_name}", "Leadership message from Aarnik Technology.", build_simple_page(data, "CEO Message", "ceo", "company", f'<div class="detail-panel">{ceo_p.get("content", "")}</div>'), "company", ["/aarnik-technology-ceo", "/company/ceo"])

    infra_html = '<div class="row g-4">' + "".join(f'<div class="col-md-6"><div class="corp-card p-4 h-100"><div class="icon-box mb-3"><i class="bi {e(x.get("icon") or "bi-building")}"></i></div><h2 class="h6 fw-bold">{e(x["title"])}</h2><p class="small text-muted mb-0">{e(x["description"])}</p></div></div>' for x in data["infrastructure"]) + '</div>'
    emit("/infrastructure", f"Infrastructure | {site_name}", "Our engineering workspace, security, and training facilities.", build_simple_page(data, "Infrastructure", "infrastructure", "company", infra_html), "company", ["/company/infrastructure"])

    eng_html = '<div class="row g-4">' + "".join(f'<div class="col-md-4"><div class="corp-card p-4 h-100"><div class="icon-box mb-3"><i class="bi {e(x.get("icon") or "bi-people")}"></i></div><h2 class="h6 fw-bold">{e(x["title"])}</h2><p class="small text-muted mb-2">{e(x["description"])}</p><ul class="detail-check-list mt-2">' + "".join(f'<li><i class="bi bi-check-circle"></i><span>{e(ft)}</span></li>' for ft in lines_to_list(x.get("features"))) + '</ul></div></div>' for x in data["engagement_models"]) + '</div>'
    emit("/engagement-model", f"Engagement Model | {site_name}", "Flexible engagement models at Aarnik Technology.", build_simple_page(data, "Engagement Model", "engagement-model", "company", eng_html), "company", ["/company/engagement-model"])

    cl_html = '<div class="row g-4">' + "".join(f'<div class="col-sm-6 col-lg-3"><div class="corp-card p-4 h-100 text-center"><div class="icon-box mx-auto mb-3"><i class="bi bi-building"></i></div><h2 class="h6 fw-bold mb-1">{e(x["name"])}</h2><div class="small text-danger mb-2">{e(x["industry"])}</div><p class="small text-muted mb-0">{e(x["description"])}</p></div></div>' for x in data["clients"]) + '</div>'
    emit("/our-clients", f"Our Clients | {site_name}", "Organizations and industries served by Aarnik Technology.", build_simple_page(data, "Our Clients", "our-clients", "company", cl_html), "company", ["/clients"])

    tech_html = '<div class="row g-3">' + "".join(f'<div class="col-6 col-md-4 col-lg-3"><div class="corp-card p-3 h-100"><div class="d-flex align-items-center gap-2 mb-2"><i class="bi {e(t.get("icon") or "bi-code")} text-primary fs-5"></i><div class="fw-bold small">{e(t["name"])}</div></div><div class="small text-muted">{e(t["category"])} &middot; {e(t["description"])}</div></div></div>' for t in data["technologies"]) + '</div>'
    emit("/tool-technologies", f"Tools & Technologies | {site_name}", "Technologies and platforms we work with.", build_simple_page(data, "Tools & Technologies", "tool-technologies", "company", tech_html), "company", ["/technologies", "/tools-technology"])

    testi_html = '<div class="row g-4">' + "".join(f'<div class="col-md-6"><div class="corp-card p-4 h-100"><p class="text-muted mb-3">&ldquo;{e(t["quote"])}&rdquo;</p><div class="fw-bold small">{e(t["author_name"])}</div><small class="text-muted">{e(t["role_company"])}</small></div></div>' for t in data["testimonials"]) + '</div>'
    emit("/testimonials", f"Testimonials | {site_name}", "Client and trainee feedback.", build_simple_page(data, "Testimonials", "testimonials", "company", testi_html), "company")

    team_html = '<div class="row g-4">' + "".join(f'<div class="col-sm-6 col-lg-3"><div class="corp-card p-4 h-100 text-center"><div class="icon-box mx-auto rounded-circle mb-3"><i class="bi bi-person"></i></div><h2 class="h6 fw-bold mb-1">{e(m["name"])}</h2><div class="small text-danger fw-semibold mb-2">{e(m["designation"])}</div><p class="small text-muted mb-0">{e(m["bio"])}</p></div></div>' for m in data["team"]) + '</div>'
    emit("/team", f"Our Team | {site_name}", "Meet the team behind Aarnik Technology.", build_simple_page(data, "Our Team", "team", "company", team_html), "company", ["/our-team", "/company/team"])

    gal_banners = ["react-js-development.jpg", "laravel-development.jpg", "python-development.jpg"]
    life_html = '<div class="row g-4">' + "".join(f'<div class="col-md-4"><div class="srv-ref-card h-100"><div class="srv-ref-thumb"><img src="/assets/images/services/{gal_banners[i % len(gal_banners)]}" alt="{e(g["title"])}" class="srv-ref-banner-img" loading="lazy"></div><div class="srv-ref-body p-3"><div class="srv-ref-cat">{e(g["category"])}</div><h2 class="h6 fw-bold mb-1">{e(g["title"])}</h2><p class="small text-muted mb-0">{e(g["caption"])}</p></div></div></div>' for i, g in enumerate(data["gallery"])) + '</div>'
    emit("/life-at-aarnik-technology", f"Life @ Aarnik | {site_name}", "Workshops, training, and team culture.", build_simple_page(data, "Life at Aarnik Technology", "life-at-aarnik-technology", "company", life_html), "company", ["/life-at-company", "/company/life-at-aarnik", "/gallery"])

    apps_html = '<div class="row g-4">' + "".join(f'<div class="col-md-6"><div class="corp-card p-4 h-100"><div class="d-flex justify-content-between mb-2"><span class="badge bg-primary-subtle text-primary">{e(a["platform"])}</span><span class="badge bg-light text-dark border">{e(a["category"])}</span></div><h2 class="h6 fw-bold mb-2">{e(a["name"])}</h2><p class="small text-muted mb-0">{e(a["short_description"])}</p></div></div>' for a in data["apps"]) + '</div>'
    emit("/our-apps", f"Our Apps | {site_name}", "Mobile and web applications by Aarnik Technology.", build_simple_page(data, "Our Apps", "our-apps", "company", apps_html), "company", ["/apps"])

    # Services list & all 17 detail pages
    emit("/service-list", f"Services | {site_name}", "Explore all 17 web, mobile, and digital marketing services.", build_services_list(data), "services", ["/services"])
    for srv in data["services"]:
        emit(f"/services/{srv['slug']}", f"{srv['name']} | {site_name}", str(srv["short_description"]), build_service_detail(data, srv), "services")

    # Internships list, Ahmedabad landing page, apply page & all 9 detail pages
    emit("/internship-list", f"Internship Programs | {site_name}", "Practical IT internships at Aarnik Technology.", build_internships_list(data), "career", ["/internship", "/internships"])
    emit("/internship-in-ahmedabad", f"Internship in Ahmedabad | {site_name}", "IT Internship in Ahmedabad with live project mentorship.", build_internship_ahmedabad(data), "career")
    emit("/apply-for-internship", f"Apply For Internship | {site_name}", "Apply for IT internship programs at Aarnik Technology.", build_apply_form_page(data, False), "career")
    for item in data["internships"]:
        emit(f"/internship/{item['slug']}", f"{item['title']} | {site_name}", str(item["short_description"]), build_internship_detail(data, item), "career")

    # Training list & all 12 detail pages
    emit("/training-in-ahmedabad", f"IT Training in Ahmedabad | {site_name}", "Practical IT training courses across modern stacks.", build_training_list(data), "career", ["/training", "/training/courses"])
    for tr in data["training_programs"]:
        emit(f"/training/{tr['slug']}", f"{tr['title']} Training | {site_name}", str(tr["short_description"]), build_training_detail(data, tr), "career")

    # Products & detail pages
    prod_list_html = '<div class="row g-4">' + "".join(f'<div class="col-md-6"><a href="/products/{e(p["slug"])}" class="corp-card p-4 text-decoration-none h-100"><span class="badge bg-primary-subtle text-primary align-self-start mb-2">{e(p["category_name"])}</span><h2 class="h5 fw-bold text-dark mb-2">{e(p["name"])}</h2><p class="small text-muted flex-grow-1 mb-2">{e(p["short_description"])}</p><span class="small fw-bold text-danger">View Details &rarr;</span></a></div>' for p in data["products"]) + '</div>'
    emit("/products-list", f"Products | {site_name}", "Software products by Aarnik Technology.", build_simple_page(data, "Our Products", "products-list", "products", prod_list_html), "products", ["/products"])
    for p in data["products"]:
        pbody = f'<div class="detail-panel mb-4"><h2 class="h4 fw-bold mb-2">{e(p["name"])}</h2>{p.get("overview") or ""}<h3 class="h6 fw-bold mt-3">Features</h3><ul class="detail-check-list">' + "".join(f'<li><i class="bi bi-check-circle"></i><span>{e(ft)}</span></li>' for ft in lines_to_list(p.get("features"))) + '</ul></div>'
        emit(f"/products/{p['slug']}", f"{p['name']} | {site_name}", str(p["short_description"]), page_hero(p["name"], [("Home", "/"), ("Products", "/products-list"), (p["name"], None)]) + f'<section class="section-pad"><div class="container detail-container">{pbody}</div></section>' + contact_split_section(s, p["name"] + " Inquiry", f"Inquire about <strong>{e(p['name'])}</strong>.", "section-light"), "products")

    # Portfolio & detail pages
    pf_list_html = '<div class="row g-4">' + "".join(f'<div class="col-md-4"><a href="/portfolio/{e(p["slug"])}" class="corp-card p-4 text-decoration-none h-100"><span class="badge bg-primary-subtle text-primary align-self-start mb-2">{e(p["category_name"])}</span><h2 class="h6 fw-bold text-dark mb-2">{e(p["title"])}</h2><p class="small text-muted flex-grow-1 mb-2">{e(p["short_description"])}</p><span class="small fw-bold text-danger">View Case Study &rarr;</span></a></div>' for p in data["portfolio"]) + '</div>'
    emit("/portfolio-list", f"Portfolio | {site_name}", "Showcase projects by Aarnik Technology.", build_simple_page(data, "Our Portfolio", "portfolio-list", "portfolio", pf_list_html), "portfolio", ["/portfolio"])
    for p in data["portfolio"]:
        pbody = f'<div class="detail-panel mb-4"><h2 class="h4 fw-bold mb-2">{e(p["title"])}</h2>{p.get("overview") or ""}<div class="small text-muted mt-3"><strong>Stack:</strong> {e(p.get("technology_stack"))}</div></div>'
        emit(f"/portfolio/{p['slug']}", f"{p['title']} | {site_name}", str(p["short_description"]), page_hero(p["title"], [("Home", "/"), ("Portfolio", "/portfolio-list"), (p["title"], None)]) + f'<section class="section-pad"><div class="container detail-container">{pbody}</div></section>', "portfolio")

    # Blogs & detail pages
    bbanners = ["laravel-development.jpg", "android-app-development.jpg", "python-development.jpg"]
    blog_list_html = '<div class="row g-4">' + "".join(f'<div class="col-md-4"><a href="/blogs/{e(b["slug"])}" class="srv-ref-card text-decoration-none"><div class="srv-ref-thumb"><img src="/assets/images/services/{bbanners[i % len(bbanners)]}" alt="{e(b["title"])}" class="srv-ref-banner-img" loading="lazy"></div><div class="srv-ref-body"><div class="srv-ref-cat">{e(b["category_name"])}</div><h2 class="srv-ref-title mb-2">{e(b["title"])}</h2><p class="small text-muted flex-grow-1 mb-2">{e(truncate(b["short_description"], 100))}</p><div class="srv-ref-readmore">Read more &rarr;</div></div></a></div>' for i, b in enumerate(data["blogs"])) + '</div>'
    emit("/blogs", f"Blogs | {site_name}", "Engineering insights and guides.", build_simple_page(data, "Blogs & Articles", "blogs", "blogs", blog_list_html), "blogs", ["/blog"])
    for i, b in enumerate(data["blogs"]):
        bbody = f'<div class="detail-panel"><img src="/assets/images/services/{bbanners[i % len(bbanners)]}" alt="{e(b["title"])}" class="img-fluid rounded-3 mb-4 w-100" style="max-height:360px;object-fit:cover;"><div class="small text-muted mb-2">{e(b["category_name"])} &middot; {e(b["author_name"])} &middot; {e(b["published_at"])}</div>{b.get("content") or ""}</div>'
        emit(f"/blogs/{b['slug']}", f"{b['title']} | {site_name}", str(b["short_description"]), page_hero(b["title"], [("Home", "/"), ("Blogs", "/blogs"), (b["title"], None)]) + f'<section class="section-pad"><div class="container detail-container">{bbody}</div></section>', "blogs", [f"/blog/{b['slug']}"])

    # Careers, job details & apply for job
    job_cards = "".join(f'<div class="col-md-4"><div class="corp-card p-4 h-100"><span class="badge bg-primary-subtle text-primary align-self-start mb-2">{e(j["department"])}</span><h2 class="h6 fw-bold mb-1">{e(j["title"])}</h2><div class="small text-muted mb-3">{e(j["location"])} &middot; {e(j["experience"])}</div><div class="d-flex gap-2 mt-auto"><a href="/careers/{e(j["slug"])}" class="btn btn-sm btn-outline-dark flex-fill">Read More</a><a href="/apply-for-job" class="btn btn-sm btn-brand-red flex-fill">Apply Now</a></div></div></div>' for j in data["jobs"])
    emit("/careers", f"Careers | {site_name}", "Open engineering and business positions.", build_simple_page(data, "Careers & Open Positions", "careers", "career", f'<div class="row g-4">{job_cards}</div>'), "career", ["/hiring", "/career"])
    emit("/apply-for-job", f"Apply For Job | {site_name}", "Submit your job application to Aarnik Technology.", build_apply_form_page(data, True), "career")
    for j in data["jobs"]:
        jbody = f'<div class="detail-panel mb-4"><h2 class="h4 fw-bold mb-2">{e(j["title"])}</h2><div class="small text-muted mb-3">{e(j["department"])} &middot; {e(j["location"])} &middot; {e(j["experience"])}</div>{j.get("description") or ""}<h3 class="h6 fw-bold mt-3">Required Skills</h3><p class="small text-muted">{e(j.get("required_skills"))}</p><a href="/apply-for-job" class="btn btn-brand-red px-4 mt-2">Apply For This Position &rarr;</a></div>'
        emit(f"/careers/{j['slug']}", f"{j['title']} | {site_name}", strip_tags(str(j.get("description") or ""))[:140], page_hero(j["title"], [("Home", "/"), ("Careers", "/careers"), (j["title"], None)]) + f'<section class="section-pad"><div class="container detail-container">{jbody}</div></section>', "career")

    # FAQs, Workshops, Hire Role pages
    faq_html = '<div class="detail-panel"><h2 class="h5 fw-bold mb-3">Common Questions</h2><ul class="detail-check-list"><li><i class="bi bi-check-circle"></i><span><strong>What services do you provide?</strong> 17 web, mobile, AI/ML, and digital marketing services.</span></li><li><i class="bi bi-check-circle"></i><span><strong>Do you offer internships?</strong> Yes — NEP 120-hour, 3-month, and 6-month tracks in online and offline modes.</span></li><li><i class="bi bi-check-circle"></i><span><strong>How can I contact Aarnik Technology?</strong> Call +91 9586248516, email info@aarniktechnology.com, or message on WhatsApp.</span></li></ul></div>'
    emit("/faq", f"FAQs | {site_name}", "Frequently asked questions about Aarnik Technology.", build_simple_page(data, "Frequently Asked Questions", "faq", "", faq_html), "", ["/faqs"])
    emit("/workshops", f"Workshops | {site_name}", "Practical technical workshops and seminars.", build_simple_page(data, "Workshops & Seminars", "workshops", "", '<div class="detail-panel"><p class="text-muted mb-0">Contact us to organize a hands-on college or corporate workshop in Python, React, Laravel, Flutter, AI/ML, or Cybersecurity.</p></div>'), "")

    for slug, label, desc in HIRE_ROLES:
        emit(f"/hire/{slug}", f"Hire {label} | {site_name}", desc, page_hero(f"Hire {label}", [("Home", "/"), ("Hire Dedicated", None), (label, None)]) + f'<section class="section-pad pb-0"><div class="container detail-container"><div class="detail-panel"><h2 class="h5 fw-bold mb-2">Dedicated {e(label)}</h2><p class="small text-muted mb-0">{e(desc)}</p></div></div></section>' + contact_split_section(s, f"Hire {label}", f"Discuss hiring a dedicated <strong>{e(label)}</strong>."), "")

    # Contact, Privacy, Terms
    emit("/contact", f"Contact Us | {site_name}", "Contact Aarnik Technology for services, quotes, and training.", page_hero("Contact Us", [("Home", "/"), ("Contact", None)]) + contact_split_section(s, "Contact Enquiry", "Reach our team directly via Phone, Email, or WhatsApp."), "contact", ["/get-a-quote", "/quote"])
    for key, label, aliases in [("privacy-policy", "Privacy Policy", ["/privacy"]), ("terms-and-conditions", "Terms & Conditions", ["/terms"])]:
        p = data["pages"].get(key, {})
        emit(f"/{key}", f"{label} | {site_name}", f"{label} for {site_name}.", build_simple_page(data, label, key, "", f'<div class="detail-panel">{p.get("content", "")}</div>'), "", aliases)

    # Custom 404 page (NO redirect to homepage)
    not_found_body = page_hero("Page Not Found", [("Home", "/"), ("404", None)]) + """
<section class="section-pad"><div class="container text-center" style="max-width:600px;">
  <div class="detail-panel py-5">
    <div class="display-3 fw-bold text-danger mb-2">404</div>
    <h2 class="h4 fw-bold mb-2">Oops! This page doesn&rsquo;t exist.</h2>
    <p class="small text-muted mb-4">The link may be outdated or moved. Use the buttons below to continue browsing Aarnik Technology.</p>
    <div class="d-flex justify-content-center gap-2 flex-wrap">
      <a href="/" class="btn btn-brand-red px-4">Go to Homepage</a>
      <a href="/service-list" class="btn btn-outline-dark px-4">View Services</a>
    </div>
  </div>
</div></section>"""
    (DIST_ROOT / "404.html").write_text(render_layout(data, "/404", f"404 Not Found | {site_name}", "Page not found.", not_found_body), encoding="utf-8")

    return sorted(set(routes_exported))


# ---------------------------------------------------------------------------
# Crawl Mode (for user's local PC when XAMPP Apache + MySQL are running)
# ---------------------------------------------------------------------------
def is_url_reachable(url: str) -> bool:
    try:
        req = urllib.request.Request(url, headers={"User-Agent": "AarnikStaticExporter/1.0"})
        with urllib.request.urlopen(req, timeout=3) as resp:
            return resp.status < 500
    except Exception:
        return False


def rewrite_crawled_html(raw: str, base_url: str) -> str:
    parsed = urllib.parse.urlparse(base_url)
    base_path = parsed.path.rstrip("/")
    origin = f"{parsed.scheme}://{parsed.netloc}"

    # Remove localhost origin + base path prefixes
    raw = raw.replace(origin + base_path + "/", "/")
    raw = raw.replace(origin + base_path, "/")
    raw = raw.replace(origin + "/", "/")
    raw = raw.replace(origin, "")
    if base_path:
        raw = re.sub(rf'(href|src|action)=([\'"]){re.escape(base_path)}(/[^\'"]*)', r"\1=\2\3", raw, flags=re.IGNORECASE)
    # Remove /admin footer link so static visitors don't hit 404
    raw = re.sub(r'<a[^>]+href=["\']/admin["\'][^>]*>.*?</a>', "", raw, flags=re.IGNORECASE | re.DOTALL)
    return raw


def export_crawl_mode(base_url: str) -> list[str]:
    base_url = base_url.rstrip("/")
    parsed = urllib.parse.urlparse(base_url)
    base_path = parsed.path.rstrip("/")

    skip_prefixes = ("/admin", "/forms/", "/api/", "/install")
    queue: deque[str] = deque(["/"])
    visited: set[str] = set()
    exported: list[str] = []

    while queue:
        route = queue.popleft()
        if route in visited or any(route.startswith(p) for p in skip_prefixes):
            continue
        visited.add(route)
        full_url = base_url + route
        try:
            req = urllib.request.Request(full_url, headers={"User-Agent": "AarnikStaticExporter/1.0"})
            with urllib.request.urlopen(req, timeout=10) as resp:
                ctype = resp.headers.get("Content-Type", "")
                if "text/html" not in ctype.lower():
                    continue
                body = resp.read().decode("utf-8", errors="replace")
        except urllib.error.HTTPError as err:
            print(f"  [skip {err.code}] {full_url}")
            continue
        except Exception as err:
            print(f"  [error] {full_url}: {err}")
            continue

        # Discover internal links
        for m in re.finditer(r'href=["\']([^"\'#?]+)', body, flags=re.IGNORECASE):
            href = m.group(1).strip()
            if href.startswith(("http://", "https://", "mailto:", "tel:", "javascript:")):
                if href.startswith(base_url):
                    href = href[len(base_url):] or "/"
                else:
                    continue
            if base_path and href.startswith(base_path + "/"):
                href = href[len(base_path):]
            if not href.startswith("/"):
                continue
            if any(href.startswith(p) for p in skip_prefixes):
                continue
            if re.search(r"\.(css|js|png|jpg|jpeg|svg|ico|webp|woff2?|pdf|xml|txt)$", href, re.IGNORECASE):
                continue
            href = href.rstrip("/") or "/"
            if href not in visited:
                queue.append(href)

        rewritten = rewrite_crawled_html(body, base_url)
        write_route(route, rewritten)
        exported.append(route)
        print(f"  [exported] {route}")

    # Copy 404 page from seed builder if missing
    if not (DIST_ROOT / "404.html").is_file():
        data = load_seed_data()
        nf_body = page_hero("Page Not Found", [("Home", "/"), ("404", None)]) + '<section class="section-pad"><div class="container text-center"><div class="detail-panel py-5"><div class="display-3 fw-bold text-danger mb-2">404</div><h2 class="h4 fw-bold mb-3">Page Not Found</h2><a href="/" class="btn btn-brand-red px-4">Go Home</a></div></div></section>'
        (DIST_ROOT / "404.html").write_text(render_layout(data, "/404", "404 Not Found | Aarnik Technology", "Page not found.", nf_body), encoding="utf-8")

    return sorted(set(exported))


def write_vercel_and_seo(routes: list[str]) -> None:
    vercel_cfg = {
        "$schema": "https://openapi.vercel.sh/vercel.json",
        "cleanUrls": True,
        "trailingSlash": False,
        "headers": [
            {
                "source": "/assets/(.*)",
                "headers": [
                    {"key": "Cache-Control", "value": "public, max-age=31536000, immutable"}
                ],
            },
            {
                "source": "/(.*)",
                "headers": [
                    {"key": "X-Content-Type-Options", "value": "nosniff"},
                    {"key": "X-Frame-Options", "value": "SAMEORIGIN"},
                    {"key": "Referrer-Policy", "value": "strict-origin-when-cross-origin"},
                ],
            },
        ],
    }
    (DIST_ROOT / "vercel.json").write_text(json.dumps(vercel_cfg, indent=2) + "\n", encoding="utf-8")

    url_entries = "\n".join(
        f"  <url><loc>{SITE_URL_PLACEHOLDER}{'' if r == '/' else r}</loc><changefreq>weekly</changefreq></url>"
        for r in routes
    )
    sitemap = f'<?xml version="1.0" encoding="UTF-8"?>\n<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">\n{url_entries}\n</urlset>\n'
    (DIST_ROOT / "sitemap.xml").write_text(sitemap, encoding="utf-8")

    robots = f"User-agent: *\nAllow: /\nSitemap: {SITE_URL_PLACEHOLDER}/sitemap.xml\n"
    (DIST_ROOT / "robots.txt").write_text(robots, encoding="utf-8")


def main() -> int:
    parser = argparse.ArgumentParser(description="Export Aarnik Technology public frontend to frontend-dist/")
    parser.add_argument("--mode", choices=["auto", "crawl", "seed"], default="auto")
    parser.add_argument("--base-url", default="http://localhost/aarnik")
    args = parser.parse_args()

    mode = args.mode
    if mode == "auto":
        mode = "crawl" if is_url_reachable(args.base_url.rstrip("/") + "/") else "seed"

    print(f"Export mode: {mode}")
    print(f"Read-only source: {SRC_ROOT}")
    print(f"Output directory: {DIST_ROOT}")

    copied = prepare_dist_and_copy_assets()
    print(f"Public assets copied: {copied}")

    if mode == "crawl":
        routes = export_crawl_mode(args.base_url)
    else:
        routes = export_seed_mode()

    write_vercel_and_seo(routes)
    print(f"Total static routes exported: {len(routes)}")
    print("Done! Ready for Vercel deployment from frontend-dist/.")
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
