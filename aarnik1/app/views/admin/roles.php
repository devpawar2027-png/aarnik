<?php use App\Core\Csrf; ?>
<div class="row g-4">
  <?php foreach ($roles as $r): $assigned = $rolePerms[(int)$r['id']] ?? []; ?>
    <div class="col-lg-6">
      <div class="panel-card card border-0 h-100">
        <div class="card-header d-flex justify-content-between align-items-center">
          <span><?= e($r['name']) ?></span>
          <small class="text-muted"><?= e($r['slug']) ?></small>
        </div>
        <div class="card-body">
          <form method="POST" action="<?= e(url('admin/roles/' . (int)$r['id'] . '/permissions')) ?>">
            <?= Csrf::field() ?>
            <div class="row g-2 mb-3">
              <?php foreach ($perms as $p): ?>
                <div class="col-sm-6">
                  <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="permissions[]" value="<?= (int)$p['id'] ?>" id="rp_<?= (int)$r['id'] ?>_<?= (int)$p['id'] ?>" <?= in_array((int)$p['id'], $assigned, true) ? 'checked' : '' ?>>
                    <label class="form-check-label small" for="rp_<?= (int)$r['id'] ?>_<?= (int)$p['id'] ?>"><?= e($p['name']) ?></label>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
            <button type="submit" class="btn btn-sm btn-brand-blue">Save Permissions</button>
          </form>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>
