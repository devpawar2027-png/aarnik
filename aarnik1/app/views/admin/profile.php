<?php use App\Core\Csrf; ?>
<div class="row g-4">
  <div class="col-md-6">
    <div class="panel-card card border-0">
      <div class="card-header">My Profile</div>
      <div class="card-body">
        <form method="POST" action="<?= e(url('admin/profile')) ?>">
          <?= Csrf::field() ?>
          <div class="mb-3"><label class="form-label small fw-semibold">Full Name</label><input type="text" name="full_name" value="<?= e($user['full_name']) ?>" class="form-control" required></div>
          <div class="mb-3"><label class="form-label small fw-semibold">Email</label><input type="email" value="<?= e($user['email']) ?>" class="form-control" readonly disabled></div>
          <div class="mb-3"><label class="form-label small fw-semibold">Phone</label><input type="text" name="phone" value="<?= e($user['phone'] ?? '') ?>" class="form-control"></div>
          <button type="submit" class="btn btn-brand-blue">Update Profile</button>
        </form>
      </div>
    </div>
  </div>
  <div class="col-md-6">
    <div class="panel-card card border-0">
      <div class="card-header">Change Password</div>
      <div class="card-body">
        <form method="POST" action="<?= e(url('admin/profile/password')) ?>">
          <?= Csrf::field() ?>
          <div class="mb-3"><label class="form-label small fw-semibold">Current Password</label><input type="password" name="current_password" class="form-control" required></div>
          <div class="mb-3"><label class="form-label small fw-semibold">New Password (8+ chars)</label><input type="password" name="new_password" class="form-control" minlength="8" required></div>
          <div class="mb-3"><label class="form-label small fw-semibold">Confirm New Password</label><input type="password" name="confirm_password" class="form-control" minlength="8" required></div>
          <button type="submit" class="btn btn-brand-red">Change Password</button>
        </form>
      </div>
    </div>
  </div>
</div>
