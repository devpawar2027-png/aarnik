<?php
use App\Core\Csrf;

$currentPath = (string) ($currentPath ?? '');
$crumbs = $currentPath !== '' ? explode('/', $currentPath) : [];
$parentPath = count($crumbs) > 1 ? implode('/', array_slice($crumbs, 0, -1)) : '';
$baseUrl = url('admin/media');
$qsKeep = array_filter(['q' => $search ?? '', 'sort' => $sort ?? 'name_asc', 'filter' => $filter ?? 'all']);
?>

<style>
.drive-shell { background:#fff; border-radius:10px; box-shadow:0 1px 4px rgba(15,23,42,.08); overflow:hidden; }
.drive-topbar { display:flex; align-items:center; justify-content:space-between; gap:12px; padding:12px 18px; border-bottom:1px solid #e5e7eb; flex-wrap:wrap; }
.drive-search { max-width:440px; flex:1; }
.drive-search .form-control { border-radius:999px; background:#f1f5f9; border:1px solid #e2e8f0; padding-left:38px; font-size:.88rem; }
.drive-search .search-ico { position:absolute; left:14px; top:50%; transform:translateY(-50%); color:#64748b; }
.drive-card { border:1px solid #e5e7eb; border-radius:10px; background:#fff; overflow:hidden; transition:box-shadow .16s ease, transform .16s ease; height:100%; display:flex; flex-direction:column; }
.drive-card:hover { box-shadow:0 6px 18px rgba(15,23,42,.09); transform:translateY(-1px); }
.drive-thumb { height:118px; background:#f8fafc; display:flex; align-items:center; justify-content:center; overflow:hidden; border-bottom:1px solid #f1f5f9; }
.drive-thumb img { width:100%; height:100%; object-fit:contain; padding:6px; background:#fff; }
.drive-folder-ico { font-size:3.6rem; color:#74b3fa; line-height:1; }
.drive-meta { padding:10px 12px; display:flex; justify-content:space-between; align-items:flex-start; gap:6px; }
.drive-name { font-size:.84rem; font-weight:600; color:#1e293b; word-break:break-word; line-height:1.25; }
.drive-sub { font-size:.72rem; color:#64748b; margin-top:2px; }
</style>

<div class="drive-shell">
  <!-- Top Bar (matching Drive-style reference) -->
  <div class="drive-topbar">
    <div class="d-flex align-items-center gap-2">
      <?php if ($currentPath !== ''): ?>
        <a href="<?= e($baseUrl . ($parentPath !== '' ? '?path=' . rawurlencode($parentPath) : '')) ?>" class="btn btn-sm btn-light rounded-circle" title="Go Back"><i class="bi bi-arrow-left"></i></a>
      <?php else: ?>
        <span class="text-primary fs-4"><i class="bi bi-hdd-network-fill"></i></span>
      <?php endif; ?>
      <span class="fw-bold fs-6 text-dark"><?= $currentPath !== '' ? e(end($crumbs)) : 'Root' ?></span>
    </div>

    <form method="GET" action="<?= e($baseUrl) ?>" class="drive-search position-relative">
      <?php if ($currentPath !== ''): ?><input type="hidden" name="path" value="<?= e($currentPath) ?>"><?php endif; ?>
      <input type="hidden" name="sort" value="<?= e($sort ?? 'name_asc') ?>">
      <input type="hidden" name="filter" value="<?= e($filter ?? 'all') ?>">
      <i class="bi bi-search search-ico"></i>
      <input type="search" name="q" value="<?= e($search ?? '') ?>" class="form-control form-control-sm" placeholder="Search in your drive...">
    </form>

    <div class="d-flex align-items-center gap-2">
      <button type="button" class="btn btn-primary btn-sm rounded-pill px-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#driveUploadModal">
        <i class="bi bi-plus-lg me-1"></i>New
      </button>
    </div>
  </div>

  <!-- Breadcrumb + Create Folder + Sort/Filter Toolbar -->
  <div class="px-3 py-2 border-bottom bg-light-subtle">
    <div class="small mb-2">
      <a href="<?= e($baseUrl) ?>" class="text-decoration-none fw-semibold text-primary">Root</a>
      <?php $acc = ''; foreach ($crumbs as $i => $part):
        $acc = $acc === '' ? $part : $acc . '/' . $part;
        $isLast = ($i === count($crumbs) - 1);
      ?>
        <span class="text-muted mx-1">/</span>
        <?php if ($isLast): ?>
          <span class="fw-semibold text-dark"><?= e($part) ?></span>
        <?php else: ?>
          <a href="<?= e($baseUrl . '?path=' . rawurlencode($acc)) ?>" class="text-decoration-none text-primary"><?= e($part) ?></a>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
      <form method="POST" action="<?= e(url('admin/media/folder/create')) ?>" class="d-flex align-items-center gap-2">
        <?= Csrf::field() ?>
        <input type="hidden" name="path" value="<?= e($currentPath) ?>">
        <input type="text" name="folder_name" class="form-control form-control-sm" placeholder="Folder Name" style="width:190px;" required>
        <button type="submit" class="btn btn-sm btn-primary fw-semibold px-3">Create</button>
      </form>

      <form method="GET" action="<?= e($baseUrl) ?>" class="d-flex align-items-center gap-2 flex-wrap">
        <?php if ($currentPath !== ''): ?><input type="hidden" name="path" value="<?= e($currentPath) ?>"><?php endif; ?>
        <?php if (!empty($search)): ?><input type="hidden" name="q" value="<?= e($search) ?>"><?php endif; ?>
        <label class="small text-muted mb-0">Sort by:</label>
        <select name="sort" class="form-select form-select-sm" style="width:140px;" onchange="this.form.submit()">
          <option value="name_asc" <?= ($sort ?? '') === 'name_asc' ? 'selected' : '' ?>>Name (A-Z)</option>
          <option value="name_desc" <?= ($sort ?? '') === 'name_desc' ? 'selected' : '' ?>>Name (Z-A)</option>
          <option value="newest" <?= ($sort ?? '') === 'newest' ? 'selected' : '' ?>>Newest</option>
          <option value="oldest" <?= ($sort ?? '') === 'oldest' ? 'selected' : '' ?>>Oldest</option>
          <option value="size_desc" <?= ($sort ?? '') === 'size_desc' ? 'selected' : '' ?>>Largest</option>
        </select>
        <label class="small text-muted mb-0 ms-1">Filter:</label>
        <select name="filter" class="form-select form-select-sm" style="width:125px;" onchange="this.form.submit()">
          <option value="all" <?= ($filter ?? '') === 'all' ? 'selected' : '' ?>>All Files</option>
          <option value="folders" <?= ($filter ?? '') === 'folders' ? 'selected' : '' ?>>Folders</option>
          <option value="images" <?= ($filter ?? '') === 'images' ? 'selected' : '' ?>>Images</option>
        </select>
      </form>
    </div>
  </div>

  <!-- 6-Column Responsive Grid -->
  <div class="p-3">
    <div class="row row-cols-2 row-cols-sm-3 row-cols-md-4 row-cols-xl-6 g-3">
      <?php foreach ($folders as $fld): ?>
        <div class="col">
          <div class="drive-card">
            <a href="<?= e($baseUrl . '?path=' . rawurlencode($fld['rel'])) ?>" class="drive-thumb text-decoration-none">
              <i class="bi bi-folder-fill drive-folder-ico"></i>
            </a>
            <div class="drive-meta">
              <a href="<?= e($baseUrl . '?path=' . rawurlencode($fld['rel'])) ?>" class="text-decoration-none flex-grow-1 min-w-0">
                <div class="drive-name text-truncate"><?= e($fld['name']) ?></div>
                <div class="drive-sub">Folder &bull; <?= e(date('M j, Y', $fld['mtime'])) ?></div>
              </a>
              <div class="dropdown">
                <button class="btn btn-sm btn-link text-muted p-0 px-1" type="button" data-bs-toggle="dropdown" aria-label="Folder options"><i class="bi bi-three-dots-vertical"></i></button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                  <li><a class="dropdown-item small" href="<?= e($baseUrl . '?path=' . rawurlencode($fld['rel'])) ?>"><i class="bi bi-folder2-open me-2"></i>Open</a></li>
                  <li>
                    <form method="POST" action="<?= e(url('admin/media/item/delete')) ?>" data-confirm="Delete empty folder '<?= e($fld['name']) ?>'?">
                      <?= Csrf::field() ?>
                      <input type="hidden" name="current_path" value="<?= e($currentPath) ?>">
                      <input type="hidden" name="item_path" value="<?= e($fld['rel']) ?>">
                      <button type="submit" class="dropdown-item small text-danger"><i class="bi bi-trash me-2"></i>Delete</button>
                    </form>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>

      <?php foreach ($files as $fl): ?>
        <div class="col">
          <div class="drive-card">
            <a href="<?= e($fl['url']) ?>" target="_blank" rel="noopener" class="drive-thumb text-decoration-none">
              <?php if ($fl['is_image']): ?>
                <img src="<?= e($fl['url']) ?>" alt="<?= e($fl['name']) ?>" loading="lazy">
              <?php else: ?>
                <i class="bi bi-file-earmark-text fs-1 text-secondary"></i>
              <?php endif; ?>
            </a>
            <div class="drive-meta">
              <div class="flex-grow-1 min-w-0">
                <div class="drive-name text-truncate" title="<?= e($fl['name']) ?>">
                  <?php if ($fl['is_image']): ?><i class="bi bi-file-earmark-image text-danger me-1"></i><?php endif; ?>
                  <?= e($fl['name']) ?>
                </div>
                <div class="drive-sub"><?= number_format($fl['size'] / 1024, 2) ?> KB &bull; <?= e(date('M j, Y', $fl['mtime'])) ?></div>
              </div>
              <div class="dropdown">
                <button class="btn btn-sm btn-link text-muted p-0 px-1" type="button" data-bs-toggle="dropdown" aria-label="File options"><i class="bi bi-three-dots-vertical"></i></button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                  <li><a class="dropdown-item small" href="<?= e($fl['url']) ?>" target="_blank" rel="noopener"><i class="bi bi-box-arrow-up-right me-2"></i>Open</a></li>
                  <li><button type="button" class="dropdown-item small" onclick="navigator.clipboard?.writeText('<?= e($fl['url']) ?>'); this.textContent='Copied!';"><i class="bi bi-link-45deg me-2"></i>Copy URL</button></li>
                  <li>
                    <form method="POST" action="<?= e(url('admin/media/item/delete')) ?>" data-confirm="Delete file '<?= e($fl['name']) ?>'?">
                      <?= Csrf::field() ?>
                      <input type="hidden" name="current_path" value="<?= e($currentPath) ?>">
                      <input type="hidden" name="item_path" value="<?= e($fl['rel']) ?>">
                      <button type="submit" class="dropdown-item small text-danger"><i class="bi bi-trash me-2"></i>Delete</button>
                    </form>
                  </li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>

      <?php if (empty($folders) && empty($files)): ?>
        <div class="col-12 text-center py-5 text-muted">
          <i class="bi bi-folder2-open fs-1 d-block mb-2"></i>
          No folders or files found in this directory.
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- Upload Modal -->
<div class="modal fade" id="driveUploadModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form method="POST" action="<?= e(url('admin/media/upload')) ?>" enctype="multipart/form-data">
        <?= Csrf::field() ?>
        <input type="hidden" name="path" value="<?= e($currentPath) ?>">
        <div class="modal-header">
          <h5 class="modal-title fs-6 fw-bold">Upload Image to <?= $currentPath !== '' ? e($currentPath) : 'general' ?></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <label class="form-label small fw-semibold">Choose Image File (Only JPG, JPEG, PNG, WebP, GIF)</label>
          <input type="file" name="file" class="form-control" accept=".jpg,.jpeg,.png,.webp,.gif,image/jpeg,image/png,image/webp,image/gif" data-image-only required>
          <div class="form-text small text-danger d-none" data-image-only-err>Only JPG, JPEG, PNG, WebP, and GIF image files are allowed.</div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-sm btn-primary px-3 fw-semibold"><i class="bi bi-upload me-1"></i>Upload</button>
        </div>
      </form>
    </div>
  </div>
</div>
