<?php use App\Core\Csrf; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login | Aarnik Technology</title>
  <link rel="icon" type="image/png" href="<?= e(logo_url()) ?>">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= e(asset('css/admin.css')) ?>" rel="stylesheet">
</head>
<body class="admin-login-bg">
  <div class="admin-login-card">
    <img src="<?= e(logo_url()) ?>" alt="Aarnik Technology Logo" class="login-logo-img">
    <h1 class="h5 text-center fw-bold mb-1">Admin Control Panel</h1>
    <p class="text-muted text-center small mb-4">Sign in to manage website content, enquiries, and applications.</p>
    <?php if (!empty($error)): ?><div class="alert alert-danger small"><?= e($error) ?></div><?php endif; ?>
    <?php if (!empty($success)): ?><div class="alert alert-success small"><?= e($success) ?></div><?php endif; ?>
    <form method="POST" action="<?= e(url('admin/login')) ?>">
      <?= Csrf::field() ?>
      <div class="mb-3">
        <label class="form-label small fw-semibold">Email or Username</label>
        <input type="text" name="identifier" class="form-control" required autofocus>
      </div>
      <div class="mb-3">
        <label class="form-label small fw-semibold">Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>
      <div class="d-flex justify-content-between align-items-center mb-4">
        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="remember" id="rem">
          <label class="form-check-label small" for="rem">Remember Me</label>
        </div>
        <a href="<?= e(url('admin/forgot-password')) ?>" class="small">Forgot password?</a>
      </div>
      <button type="submit" class="btn btn-brand-blue w-100 py-2">Sign In <i class="bi bi-arrow-right ms-1"></i></button>
    </form>
    <div class="text-center mt-4"><a href="<?= e(url('/')) ?>" class="small text-muted">&larr; Back to public website</a></div>
  </div>
</body></html>
