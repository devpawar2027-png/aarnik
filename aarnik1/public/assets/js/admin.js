// Aarnik Technology — Admin Panel Interactions
document.addEventListener('DOMContentLoaded', () => {
  const toggleBtn = document.getElementById('sidebarToggle');
  const sidebar = document.getElementById('adminSidebar');
  if (toggleBtn && sidebar) {
    toggleBtn.addEventListener('click', () => {
      sidebar.classList.toggle('open');
    });
    document.addEventListener('click', (e) => {
      if (window.innerWidth < 992 && sidebar.classList.contains('open')) {
        if (!sidebar.contains(e.target) && !toggleBtn.contains(e.target)) {
          sidebar.classList.remove('open');
        }
      }
    });
  }

  // Confirmation dialogs for destructive actions
  document.querySelectorAll('form[data-confirm]').forEach(form => {
    form.addEventListener('submit', (e) => {
      const msg = form.getAttribute('data-confirm') || 'Are you sure you want to delete this record?';
      if (!window.confirm(msg)) {
        e.preventDefault();
      }
    });
  });

  // Auto-slug helper on create forms
  const titleInput = document.querySelector('[data-slug-source]');
  const slugInput = document.querySelector('[data-slug-target]');
  if (titleInput && slugInput && slugInput.value.trim() === '') {
    titleInput.addEventListener('input', () => {
      if (slugInput.dataset.touched === '1') return;
      slugInput.value = titleInput.value
        .toLowerCase()
        .trim()
        .replace(/[^a-z0-9]+/g, '-')
        .replace(/^-+|-+$/g, '');
    });
    slugInput.addEventListener('input', () => { slugInput.dataset.touched = '1'; });
  }

  // Auto-dismiss flash alerts after 1.8 seconds
  document.querySelectorAll('.alert.alert-dismissible, main .alert').forEach(alertEl => {
    setTimeout(() => {
      alertEl.style.transition = 'opacity 0.35s ease, transform 0.35s ease';
      alertEl.style.opacity = '0';
      alertEl.style.transform = 'translateY(-6px)';
      setTimeout(() => alertEl.remove(), 360);
    }, 1800);
  });

  // Strict client-side image-only validation on all admin image inputs
  const allowedImgExt = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
  const allowedImgMime = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
  document.querySelectorAll('input[type="file"][data-image-only]').forEach(input => {
    input.addEventListener('change', () => {
      const errEl = input.parentElement?.querySelector('[data-image-only-err]');
      const file = input.files && input.files[0];
      if (!file) {
        errEl?.classList.add('d-none');
        return;
      }
      const ext = (file.name.split('.').pop() || '').toLowerCase();
      const badDouble = /\.(php|phtml|phar|php[0-9]|htaccess|js|mjs|html?|svg|exe|sh|bat|cmd|ps1|zip|rar)\./i.test(file.name);
      if (!allowedImgExt.includes(ext) || (file.type && !allowedImgMime.includes(file.type)) || badDouble) {
        input.value = '';
        errEl?.classList.remove('d-none');
      } else {
        errEl?.classList.add('d-none');
      }
    });
  });
});
