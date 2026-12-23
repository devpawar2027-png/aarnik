<?php use App\Core\Csrf; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Setup Installer | Aarnik Technology</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= e(asset('css/admin.css')) ?>" rel="stylesheet">
</head>
<body class="admin-login-bg">
  <div class="admin-login-card" style="max-width: 600px;">
    <img src="<?= e(logo_url()) ?>" alt="Aarnik Technology Logo" class="login-logo-img">
    <h1 class="h4 text-center mb-1">Aarnik Technology Installer</h1>
    <p class="text-muted text-center small mb-4">Creates <code>aarnik_php_db</code>, seeds all 17 services &amp; CMS data, creates your Super Admin account, and locks itself.</p>

    <?php if ($success): ?>
      <div class="alert alert-success"><strong>Installation complete!</strong> The installer is now locked via <code>storage/private/installed.lock</code>.</div>
      <div class="d-flex gap-2 justify-content-center">
        <a href="<?= e(url('/')) ?>" class="btn btn-brand-blue">Open Public Website</a>
        <a href="<?= e(url('admin')) ?>" class="btn btn-brand-red">Open Admin Panel</a>
      </div>
    <?php else: ?>
      <?php if ($error): ?><div class="alert alert-danger small"><?= e($error) ?></div><?php endif; ?>
      <form method="POST" action="<?= e(url('install')) ?>">
        <?= Csrf::field() ?>
        <h6 class="fw-bold text-primary mb-2">1. Database Configuration</h6>
        <div class="row g-2 mb-3">
          <div class="col-md-8"><label class="form-label small mb-1">MySQL Host</label><input type="text" name="db_host" class="form-control form-control-sm" value="127.0.0.1" required></div>
          <div class="col-md-4"><label class="form-label small mb-1">Port</label><input type="number" name="db_port" class="form-control form-control-sm" value="3306" required></div>
          <div class="col-md-6"><label class="form-label small mb-1">Database Name</label><input type="text" name="db_name" class="form-control form-control-sm" value="aarnik_php_db" required></div>
          <div class="col-md-6"><label class="form-label small mb-1">Application URL</label><input type="text" name="app_url" class="form-control form-control-sm" value="<?= e(base_url()) ?>" required></div>
          <div class="col-md-6"><label class="form-label small mb-1">DB Username</label><input type="text" name="db_user" class="form-control form-control-sm" value="root" required></div>
          <div class="col-md-6"><label class="form-label small mb-1">DB Password</label><input type="password" name="db_pass" class="form-control form-control-sm" placeholder="(leave blank for default XAMPP)"></div>
        </div>
        <h6 class="fw-bold text-primary mb-2">2. Initial Super Admin Account</h6>
        <div class="row g-2 mb-4">
          <div class="col-md-6"><label class="form-label small mb-1">Full Name *</label><input type="text" name="admin_name" class="form-control form-control-sm" required></div>
          <div class="col-md-6"><label class="form-label small mb-1">Username *</label><input type="text" name="admin_username" class="form-control form-control-sm" value="admin" required></div>
          <div class="col-md-6"><label class="form-label small mb-1">Email *</label><input type="email" name="admin_email" class="form-control form-control-sm" required></div>
          <div class="col-md-6"><label class="form-label small mb-1">Password (8+ chars) *</label><input type="password" name="admin_password" class="form-control form-control-sm" minlength="8" required></div>
        </div>
        <button type="submit" class="btn btn-brand-red w-100">Install &amp; Lock Setup</button>
      </form>
    <?php endif; ?>
  </div>
</body></html>
