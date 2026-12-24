// Aarnik Technology — Public Website Interactions
document.addEventListener('DOMContentLoaded', () => {
  // Sticky navbar elevation
  const nav = document.querySelector('.site-navbar');
  if (nav) {
    window.addEventListener('scroll', () => {
      nav.classList.toggle('scrolled', window.scrollY > 12);
    }, { passive: true });
  }

  // Client-side instant filter + search for Service / Portfolio / Blog grids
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

  // AJAX form submission helper with loading state & CSRF
  document.querySelectorAll('form[data-ajax-form]').forEach(form => {
    form.addEventListener('submit', async (ev) => {
      ev.preventDefault();
      const submitBtn = form.querySelector('button[type="submit"]');
      const alertBox = form.querySelector('.form-feedback');
      const originalHtml = submitBtn ? submitBtn.innerHTML : '';

      if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Submitting...';
      }
      if (alertBox) alertBox.innerHTML = '';

      try {
        const res = await fetch(form.action, {
          method: 'POST',
          body: new FormData(form),
          headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        });
        const data = await res.json();
        if (alertBox) {
          const cls = data.ok ? 'alert-success' : 'alert-danger';
          const icon = data.ok ? 'bi-check-circle-fill' : 'bi-exclamation-triangle-fill';
          alertBox.innerHTML = `<div class="alert ${cls} d-flex align-items-start gap-2 mb-3"><i class="bi ${icon} mt-1"></i><div>${escapeHtml(data.message || (data.ok ? 'Submitted successfully.' : 'Submission failed.'))}</div></div>`;
        }
        if (data.ok) {
          form.reset();
        }
      } catch (err) {
        if (alertBox) {
          alertBox.innerHTML = '<div class="alert alert-danger">Network error while submitting form. Please try again.</div>';
        }
      } finally {
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.innerHTML = originalHtml;
        }
      }
    });
  });

  function escapeHtml(str) {
    const div = document.createElement('div');
    div.textContent = String(str ?? '');
    return div.innerHTML;
  }
});


// Static Frontend Mode — Honest Offline Form Handling (NO fake success messages)
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('form[data-ajax-form], form[data-static-form]').forEach(form => {
    form.addEventListener('submit', (ev) => {
      ev.preventDefault();
      ev.stopImmediatePropagation();
      const alertBox = form.querySelector('.form-feedback');
      const msgHtml = `
        <div class="alert alert-warning d-flex align-items-start gap-2 mb-3" role="alert">
          <i class="bi bi-info-circle-fill mt-1 flex-shrink-0"></i>
          <div>
            <strong>Online form submission is currently unavailable on this static preview.</strong><br>
            <span class="small">Please reach Aarnik Technology directly via
              <a href="tel:+919586248516" class="fw-semibold text-dark text-decoration-underline">+91 95862 48516</a>,
              <a href="mailto:info@aarniktechnology.com" class="fw-semibold text-dark text-decoration-underline">info@aarniktechnology.com</a>, or
              <a href="https://wa.me/919586248516?text=Hello%20Aarnik%20Technology%2C%20I%20would%20like%20to%20enquire." target="_blank" rel="noopener noreferrer" class="fw-semibold text-success text-decoration-underline">WhatsApp</a>.
            </span>
          </div>
        </div>`;
      if (alertBox) {
        alertBox.innerHTML = msgHtml;
        alertBox.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
      }
      const btn = form.querySelector('button[type="submit"]');
      if (btn) btn.disabled = false;
    }, true);
  });

  // Animated counters on scroll
  const counters = document.querySelectorAll('[data-counter-target]');
  if (counters.length && 'IntersectionObserver' in window) {
    const cObs = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (!entry.isIntersecting) return;
        const el = entry.target;
        const raw = el.getAttribute('data-counter-target') || '';
        const m = raw.match(/^(\d+)(.*)$/);
        if (m) {
          const target = parseInt(m[1], 10);
          const suffix = m[2] || '';
          let cur = 0;
          const step = Math.max(1, Math.ceil(target / 30));
          const timer = setInterval(() => {
            cur += step;
            if (cur >= target) { el.textContent = target + suffix; clearInterval(timer); }
            else { el.textContent = cur + suffix; }
          }, 30);
        }
        cObs.unobserve(el);
      });
    }, { threshold: 0.3 });
    counters.forEach(c => cObs.observe(c));
  }

  // Reveal on scroll
  const reveals = document.querySelectorAll('.reveal-on-scroll');
  if (reveals.length && 'IntersectionObserver' in window) {
    const rObs = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          rObs.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12 });
    reveals.forEach(el => rObs.observe(el));
  } else {
    reveals.forEach(el => el.classList.add('is-visible'));
  }

  // Experience conditional toggle on /apply-for-job
  const expSel = document.getElementById('experienceSelect');
  const expFields = document.getElementById('experiencedFields');
  if (expSel && expFields) {
    const syncExp = () => {
      const isFresher = !expSel.value || expSel.value.toLowerCase().includes('fresher');
      expFields.classList.toggle('d-none', isFresher);
    };
    expSel.addEventListener('change', syncExp);
    syncExp();
  }
});
