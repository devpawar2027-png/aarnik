<?php use App\Core\Csrf; ?>
<div class="panel-card card border-0">
  <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
      <span><?= e($meta['title']) ?></span>
      <span class="badge bg-light text-dark border ms-2"><?= (int) $total ?> records</span>
    </div>
    <div class="d-flex gap-2">
      <?php if (!empty($meta['export_csv'])): ?>
        <a href="<?= e(url('admin/m/' . $resourceKey . '/export')) ?>" class="btn btn-sm btn-outline-success"><i class="bi bi-download me-1"></i>Export CSV</a>
      <?php endif; ?>
      <?php if (($meta['allow_create'] ?? true) !== false): ?>
        <a href="<?= e(url('admin/m/' . $resourceKey . '/create')) ?>" class="btn btn-sm btn-brand-blue"><i class="bi bi-plus-lg me-1"></i>Add New</a>
      <?php endif; ?>
    </div>
  </div>
  <div class="card-body border-bottom">
    <form method="GET" action="<?= e(url('admin/m/' . $resourceKey)) ?>" class="row g-2">
      <div class="col-md-5"><input type="search" name="q" value="<?= e($q) ?>" class="form-control form-control-sm" placeholder="Search records..."></div>
      <?php if (!empty($meta['status_options']) || isset($meta['fields']['status'])): ?>
        <div class="col-md-3">
          <select name="status" class="form-select form-select-sm">
            <option value="">All Statuses</option>
            <?php $opts = $meta['status_options'] ?? ($meta['fields']['status']['options'] ?? []); foreach ($opts as $val => $label): ?>
              <option value="<?= e($val) ?>" <?= $statusFilter === (string)$val ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      <?php endif; ?>
      <div class="col-md-2"><button type="submit" class="btn btn-sm btn-brand-blue w-100">Filter</button></div>
    </form>
  </div>
  <div class="table-responsive">
    <table class="table table-hover mb-0">
      <thead>
        <tr>
          <th>ID</th>
          <?php foreach ($meta['list_columns'] as $colLabel): ?><th><?= e($colLabel) ?></th><?php endforeach; ?>
          <?php if (($meta['allow_edit'] ?? true) !== false || ($meta['allow_delete'] ?? true) !== false): ?><th class="text-end">Actions</th><?php endif; ?>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($rows as $row): ?>
          <tr>
            <td>#<?= (int) $row['id'] ?></td>
            <?php foreach ($meta['list_columns'] as $colKey => $_): ?>
              <td>
                <?php $val = $row[$colKey] ?? ''; if ($colKey === 'status'): ?>
                  <span class="badge bg-primary-subtle text-primary"><?= e($val) ?></span>
                <?php elseif ($colKey === 'is_demo'): ?>
                  <?= (int)$val === 1 ? '<span class="badge bg-warning-subtle text-dark">Demo</span>' : 'Live' ?>
                <?php else: ?>
                  <?= e(mb_strimwidth((string)$val, 0, 60, '...')) ?>
                <?php endif; ?>
              </td>
            <?php endforeach; ?>
            <?php if (($meta['allow_edit'] ?? true) !== false || ($meta['allow_delete'] ?? true) !== false): ?>
              <td class="text-end text-nowrap">
                <?php if (!empty($meta['download_type']) && !empty($row['resume_path'])): ?>
                  <a href="<?= e(url('admin/download/' . $meta['download_type'] . '/' . (int)$row['id'])) ?>" class="btn btn-sm btn-outline-secondary" title="Download Resume"><i class="bi bi-file-earmark-arrow-down"></i></a>
                <?php endif; ?>
                <?php if (($meta['allow_edit'] ?? true) !== false): ?>
                  <a href="<?= e(url('admin/m/' . $resourceKey . '/' . (int)$row['id'] . '/edit')) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                <?php endif; ?>
                <?php if (($meta['allow_delete'] ?? true) !== false): ?>
                  <form method="POST" action="<?= e(url('admin/m/' . $resourceKey . '/' . (int)$row['id'] . '/delete')) ?>" class="d-inline" data-confirm="Delete record #<?= (int)$row['id'] ?> permanently?">
                    <?= Csrf::field() ?>
                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                  </form>
                <?php endif; ?>
              </td>
            <?php endif; ?>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($rows)): ?><tr><td colspan="12" class="text-center text-muted py-4">No records found.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
  <?php if ($totalPages > 1): ?>
    <div class="card-footer bg-white">
      <nav><ul class="pagination pagination-sm justify-content-end mb-0">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
          <li class="page-item <?= $i === $page ? 'active' : '' ?>"><a class="page-link" href="<?= e(url('admin/m/' . $resourceKey . '?page=' . $i . '&q=' . urlencode($q) . '&status=' . urlencode($statusFilter))) ?>"><?= $i ?></a></li>
        <?php endfor; ?>
      </ul></nav>
    </div>
  <?php endif; ?>
</div>
