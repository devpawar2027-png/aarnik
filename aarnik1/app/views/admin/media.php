<?php use App\Core\Csrf; ?>
<div class="panel-card card border-0 mb-4">
  <div class="card-header">Upload Image to Media Library</div>
  <div class="card-body">
    <form method="POST" action="<?= e(url('admin/media/upload')) ?>" enctype="multipart/form-data" class="row g-2 align-items-end">
      <?= Csrf::field() ?>
      <div class="col-md-5"><label class="form-label small fw-semibold">Image File (JPG/PNG/WebP/GIF)</label><input type="file" name="file" class="form-control" accept="image/*" required></div>
      <div class="col-md-3"><label class="form-label small fw-semibold">Folder</label><select name="folder" class="form-select"><option value="general">General</option><option value="services">Services</option><option value="blogs">Blogs</option><option value="portfolio">Portfolio</option><option value="products">Products</option><option value="team">Team</option><option value="gallery">Gallery</option></select></div>
      <div class="col-md-2"><button type="submit" class="btn btn-brand-blue w-100">Upload</button></div>
    </form>
  </div>
</div>
<div class="row g-3">
  <?php foreach ($files as $f): ?>
    <div class="col-6 col-md-4 col-lg-3">
      <div class="stat-card p-2">
        <?php if ((int)$f['is_private'] === 0): ?>
          <img src="<?= e(upload_url($f['file_path'])) ?>" alt="<?= e($f['original_name']) ?>" class="w-100 rounded mb-2" style="height:120px;object-fit:cover;">
        <?php else: ?>
          <div class="bg-light rounded d-flex align-items-center justify-content-center mb-2" style="height:120px;"><i class="bi bi-file-lock2 fs-1 text-secondary"></i></div>
        <?php endif; ?>
        <div class="small fw-semibold text-truncate"><?= e($f['original_name']) ?></div>
        <div class="d-flex justify-content-between align-items-center mt-1">
          <small class="text-muted"><?= round($f['file_size']/1024, 1) ?> KB</small>
          <form method="POST" action="<?= e(url('admin/media/' . (int)$f['id'] . '/delete')) ?>" data-confirm="Delete this media file?">
            <?= Csrf::field() ?>
            <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2"><i class="bi bi-trash"></i></button>
          </form>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
  <?php if (empty($files)): ?><div class="col-12 text-center py-4 text-muted">No uploaded files yet.</div><?php endif; ?>
</div>
