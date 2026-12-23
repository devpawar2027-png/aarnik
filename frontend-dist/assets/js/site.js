// Aarnik Technology — Static Frontend Interactions (Vercel Deployment)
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
