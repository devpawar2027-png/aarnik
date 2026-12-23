<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><title>Installer Locked | Aarnik Technology</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="<?= e(asset('css/admin.css')) ?>" rel="stylesheet"></head>
<body class="admin-login-bg">
  <div class="admin-login-card text-center">
    <img src="<?= e(logo_url()) ?>" alt="Aarnik Technology Logo" class="login-logo-img">
    <h1 class="h4 mb-2">Installer Locked</h1>
    <p class="text-muted small mb-4">The application is already installed. Delete <code>storage/private/installed.lock</code> manually only if you intentionally want to re-run setup.</p>
    <a href="<?= e(url('/')) ?>" class="btn btn-brand-blue">Go to Website</a>
    <a href="<?= e(url('admin')) ?>" class="btn btn-brand-red ms-2">Admin Login</a>
  </div>
</body></html>
