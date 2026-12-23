<?php use App\Core\Csrf; ?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Set New Password | Aarnik Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="<?= e(asset('css/admin.css')) ?>" rel="stylesheet"></head>
<body class="admin-login-bg"><div class="admin-login-card">
  <img src="<?= e(logo_url()) ?>" alt="Aarnik Technology Logo" class="login-logo-img">
  <h1 class="h5 text-center mb-3">Choose New Password</h1>
  <?php if (!empty($error)): ?><div class="alert alert-danger small"><?= e($error) ?></div><?php endif; ?>
  <form method="POST" action="<?= e(url('admin/reset-password')) ?>">
    <?= Csrf::field() ?>
    <input type="hidden" name="token" value="<?= e($token) ?>">
    <div class="mb-3"><label class="form-label small fw-semibold">New Password (8+ chars)</label><input type="password" name="password" class="form-control" minlength="8" required></div>
    <button type="submit" class="btn btn-brand-red w-100">Update Password</button>
  </form>
</div></body></html>
