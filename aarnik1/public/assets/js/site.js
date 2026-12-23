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
