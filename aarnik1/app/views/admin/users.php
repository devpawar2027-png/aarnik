<?php use App\Core\Csrf; ?>
<div class="panel-card card border-0 mb-4">
  <div class="card-header">Create Admin User</div>
  <div class="card-body">
    <form method="POST" action="<?= e(url('admin/users/store')) ?>" class="row g-2">
      <?= Csrf::field() ?>
      <div class="col-md-3"><input type="text" name="full_name" class="form-control form-control-sm" placeholder="Full Name *" required></div>
      <div class="col-md-3"><input type="email" name="email" class="form-control form-control-sm" placeholder="Email *" required></div>
      <div class="col-md-2"><input type="text" name="username" class="form-control form-control-sm" placeholder="Username *" required></div>
      <div class="col-md-2"><select name="role_id" class="form-select form-select-sm"><?php foreach ($roles as $r): ?><option value="<?= (int)$r['id'] ?>"><?= e($r['name']) ?></option><?php endforeach; ?></select></div>
      <div class="col-md-2"><input type="password" name="password" class="form-control form-control-sm" placeholder="Password 8+ *" minlength="8" required></div>
      <div class="col-12"><button type="submit" class="btn btn-sm btn-brand-blue">Create User</button></div>
    </form>
  </div>
</div>
<div class="panel-card card border-0"><div class="table-responsive"><table class="table table-hover mb-0">
  <thead><tr><th>Name</th><th>Email</th><th>Username</th><th>Role</th><th>Status</th><th>Last Login</th></tr></thead>
  <tbody>
    <?php foreach ($users as $u): ?>
      <tr><td><?= e($u['full_name']) ?></td><td><?= e($u['email']) ?></td><td><?= e($u['username']) ?></td><td><span class="badge bg-primary-subtle text-primary"><?= e($u['role_name']) ?></span></td><td><?= e($u['status']) ?></td><td><small><?= e($u['last_login_at'] ?? 'Never') ?></small></td></tr>
    <?php endforeach; ?>
  </tbody>
</table></div></div>
