<?php use App\Core\Csrf; ?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Forgot Password | Aarnik Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="<?= e(asset('css/admin.css')) ?>" rel="stylesheet"></head>
<body class="admin-login-bg"><div class="admin-login-card">
  <img src="<?= e(logo_url()) ?>" alt="Aarnik Technology Logo" class="login-logo-img">
  <h1 class="h5 text-center mb-3">Reset Admin Password</h1>
  <?php if (!$mailReady): ?><div class="alert alert-warning small">SMTP is not configured. Add <code>MAIL_*</code> values in <code>.env</code> to send reset emails.</div><?php endif; ?>
  <?php if (!empty($error)): ?><div class="alert alert-danger small"><?= e($error) ?></div><?php endif; ?>
  <?php if (!empty($success)): ?><div class="alert alert-success small"><?= e($success) ?></div><?php endif; ?>
  <form method="POST" action="<?= e(url('admin/forgot-password')) ?>">
    <?= Csrf::field() ?>
    <div class="mb-3"><label class="form-label small fw-semibold">Admin Email</label><input type="email" name="email" class="form-control" required></div>
    <button type="submit" class="btn btn-brand-blue w-100">Send Reset Link</button>
  </form>
  <div class="text-center mt-3"><a href="<?= e(url('admin/login')) ?>" class="small">&larr; Back to login</a></div>
</div></body></html>
