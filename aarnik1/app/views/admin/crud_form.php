<?php use App\Core\Csrf; ?>
<div class="panel-card card border-0" style="max-width: 920px;">
  <div class="card-header d-flex justify-content-between align-items-center">
    <span><?= $isEdit ? 'Edit Record #' . (int)$row['id'] : 'Create New Record' ?></span>
    <a href="<?= e(url('admin/m/' . $resourceKey)) ?>" class="btn btn-sm btn-outline-secondary">&larr; Back to List</a>
  </div>
  <div class="card-body">
    <form method="POST" action="<?= e(url($isEdit ? 'admin/m/' . $resourceKey . '/' . (int)$row['id'] . '/update' : 'admin/m/' . $resourceKey . '/store')) ?>" enctype="multipart/form-data">
      <?= Csrf::field() ?>
      <div class="row g-3">
        <?php foreach ($meta['fields'] as $name => $cfg):
          $val = $row[$name] ?? ($cfg['default'] ?? '');
          $ro = !empty($cfg['readonly']) && $isEdit ? 'readonly disabled' : '';
          $req = !empty($cfg['required']) && empty($cfg['readonly']) ? 'required' : '';
          $isSlugSrc = !empty($meta['slug_source']) && $meta['slug_source'] === $name ? 'data-slug-source' : '';
          $isSlugTgt = $name === 'slug' ? 'data-slug-target' : '';
          $colCls = ($cfg['type'] === 'textarea') ? 'col-12' : 'col-md-6';
        ?>
          <div class="<?= $colCls ?>">
            <label class="form-label small fw-semibold"><?= e($cfg['label']) ?><?= $req ? ' <span class="text-danger">*</span>' : '' ?></label>
            <?php if ($cfg['type'] === 'textarea'): ?>
              <textarea name="<?= e($name) ?>" class="form-control" rows="<?= (int)($cfg['rows'] ?? 4) ?>" <?= $req ?> <?= $ro ?>><?= e($val) ?></textarea>
            <?php elseif ($cfg['type'] === 'select'): ?>
              <select name="<?= e($name) ?>" class="form-select" <?= $req ?>>
                <?php foreach ($cfg['options'] as $ov => $ol): ?>
                  <option value="<?= e($ov) ?>" <?= (string)$val === (string)$ov ? 'selected' : '' ?>><?= e($ol) ?></option>
                <?php endforeach; ?>
              </select>
            <?php elseif ($cfg['type'] === 'relation'): ?>
              <select name="<?= e($name) ?>" class="form-select" <?= $req ?>>
                <option value="">-- Select --</option>
                <?php foreach ($relations[$name] ?? [] as $rel): ?>
                  <option value="<?= (int)$rel['id'] ?>" <?= (string)$val === (string)$rel['id'] ? 'selected' : '' ?>><?= e($rel['label']) ?></option>
                <?php endforeach; ?>
              </select>
            <?php elseif ($cfg['type'] === 'image'): ?>
              <input type="file" name="<?= e($name) ?>" class="form-control" accept="image/*">
              <?php if (!empty($val)): ?>
                <img src="<?= e(upload_url((string)$val)) ?>" alt="Current" class="mt-2 rounded border" style="max-height:80px;">
              <?php endif; ?>
            <?php else: ?>
              <input type="<?= e($cfg['type']) ?>" name="<?= e($name) ?>" value="<?= e($val) ?>" class="form-control" <?= $req ?> <?= $ro ?> <?= $isSlugSrc ?> <?= $isSlugTgt ?>>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="mt-4 d-flex gap-2">
        <button type="submit" class="btn btn-brand-red px-4"><?= $isEdit ? 'Save Changes' : 'Create Record' ?></button>
        <a href="<?= e(url('admin/m/' . $resourceKey)) ?>" class="btn btn-light border">Cancel</a>
      </div>
    </form>
  </div>
</div>
