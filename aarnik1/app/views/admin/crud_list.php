<?php
use App\Core\Csrf;

$isInquiryView = !empty($meta['date_filter']);
$expBase = array_filter([
    'q' => $q ?? '',
    'status' => $statusFilter ?? '',
    'date_from' => $dateFrom ?? '',
    'date_to' => $dateTo ?? '',
    'sort_by' => $sortBy ?? '',
    'sort_dir' => $sortDir ?? '',
    'per_page' => $perPage ?? '',
]);
$csvUrl = url('admin/m/' . $resourceKey . '/export?' . http_build_query(array_merge($expBase, ['format' => 'csv'])));
$xlsUrl = url('admin/m/' . $resourceKey . '/export?' . http_build_query(array_merge($expBase, ['format' => 'xls'])));
$statusOpts = $meta['status_options'] ?? ($meta['fields']['status']['options'] ?? []);
$returnPath = 'admin/m/' . $resourceKey . ($expBase ? '?' . http_build_query(array_merge($expBase, ['page' => $page])) : '');
?>

<?php if ($isInquiryView): ?>
<div class="panel-card card border-0">
  <!-- Single Compact Toolbar matching reference at-panel/reports/inquiry.php -->
  <div class="card-body border-bottom py-2 px-3">
    <form method="GET" action="<?= e(url('admin/m/' . $resourceKey)) ?>" class="row g-2 align-items-center">
      <div class="col-6 col-md-2">
        <select name="per_page" class="form-select form-select-sm" onchange="this.form.submit()">
          <?php foreach ([10, 20, 50, 100] as $pp): ?>
            <option value="<?= $pp ?>" <?= (int) ($perPage ?? 10) === $pp ? 'selected' : '' ?>><?= $pp ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-6 col-md-2">
        <select name="sort_by" class="form-select form-select-sm" onchange="this.form.submit()">
          <option value="id" <?= ($sortBy ?? 'id') === 'id' ? 'selected' : '' ?>>Date / ID</option>
          <option value="full_name" <?= ($sortBy ?? '') === 'full_name' ? 'selected' : '' ?>>Person Name</option>
          <option value="email" <?= ($sortBy ?? '') === 'email' ? 'selected' : '' ?>>Email</option>
          <option value="status" <?= ($sortBy ?? '') === 'status' ? 'selected' : '' ?>>Status</option>
        </select>
      </div>
      <div class="col-6 col-md-2">
        <select name="sort_dir" class="form-select form-select-sm" onchange="this.form.submit()">
          <option value="DESC" <?= ($sortDir ?? 'DESC') === 'DESC' ? 'selected' : '' ?>>DESC</option>
          <option value="ASC" <?= ($sortDir ?? 'DESC') === 'ASC' ? 'selected' : '' ?>>ASC</option>
        </select>
      </div>
      <div class="col-6 col-md-2">
        <input type="search" name="q" value="<?= e($q) ?>" class="form-control form-control-sm" placeholder="Person Name">
      </div>
      <div class="col-8 col-md-2">
        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
          <option value="">All Status</option>
          <?php foreach ($statusOpts as $val => $label): ?>
            <option value="<?= e($val) ?>" <?= $statusFilter === (string) $val ? 'selected' : '' ?>><?= e($label) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-4 col-md-2 d-flex gap-1 justify-content-md-end">
        <button type="submit" class="btn btn-sm btn-brand-blue" title="Search"><i class="bi bi-search"></i></button>
        <a href="<?= e($xlsUrl) ?>" class="btn btn-sm btn-success fw-semibold">Excel</a>
        <a href="<?= e($csvUrl) ?>" class="btn btn-sm btn-info text-white fw-semibold">CSV</a>
      </div>
    </form>
  </div>

  <div class="table-responsive">
    <table class="table table-bordered table-hover align-middle mb-0" style="font-size:.82rem;">
      <thead class="table-light">
        <tr>
          <th style="width:42px;">#</th>
          <th style="width:105px;">Date</th>
          <th style="width:130px;">Name</th>
          <th style="width:190px;">Email</th>
          <th style="width:110px;">Contact</th>
          <th style="width:185px;">Subject / Topic</th>
          <th>Message</th>
          <th style="width:138px;">Status</th>
          <th style="width:110px;" class="text-center">Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($rows as $idx => $row):
          $rowNum = (($page - 1) * (int) ($perPage ?? 10)) + $idx + 1;
          $topicVal = $row['subject'] ?? $row['service_name'] ?? $row['product_name'] ?? $row['domain'] ?? $row['course_name'] ?? $row['position_title'] ?? '-';
          $msgVal = $row['message'] ?? $row['cover_letter'] ?? '';
        ?>
          <tr>
            <td><?= $rowNum ?></td>
            <td class="text-nowrap">
              <small><?= e(date('d M, Y', strtotime((string) $row['created_at']))) ?><br><span class="text-muted"><?= e(date('h:i A', strtotime((string) $row['created_at']))) ?></span></small>
            </td>
            <td class="fw-medium">
              <?= e(trim((string) preg_replace('/^\[DEMO\]\s*/i', '', (string) ($row['full_name'] ?? '-')))) ?>
            </td>
            <td><small><?= e($row['email'] ?? '-') ?></small></td>
            <td class="text-nowrap"><small><?= e($row['phone'] ?? '-') ?></small></td>
            <td><small><?= e($topicVal) ?></small></td>
            <td style="min-width:220px;"><small><?= e(mb_strimwidth((string) $msgVal, 0, 260, '...')) ?></small></td>
            <td>
              <form method="POST" action="<?= e(url('admin/m/' . $resourceKey . '/' . (int) $row['id'] . '/status')) ?>">
                <?= Csrf::field() ?>
                <input type="hidden" name="return_to" value="<?= e($returnPath) ?>">
                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()" aria-label="Change status">
                  <?php foreach ($statusOpts as $val => $label): ?>
                    <option value="<?= e($val) ?>" <?= (string) ($row['status'] ?? '') === (string) $val ? 'selected' : '' ?>><?= e($label) ?></option>
                  <?php endforeach; ?>
                </select>
              </form>
            </td>
            <td class="text-center text-nowrap">
              <?php if (!empty($meta['download_type']) && !empty($row['resume_path'])): ?>
                <a href="<?= e(url('admin/download/' . $meta['download_type'] . '/' . (int) $row['id'])) ?>" class="btn btn-sm btn-outline-secondary" title="Download Resume"><i class="bi bi-file-earmark-arrow-down"></i></a>
              <?php endif; ?>
              <a href="<?= e(url('admin/m/' . $resourceKey . '/' . (int) $row['id'] . '/edit')) ?>" class="btn btn-sm btn-outline-primary" title="View / Edit"><i class="bi bi-pencil"></i></a>
              <?php if (($meta['allow_delete'] ?? true) !== false): ?>
                <form method="POST" action="<?= e(url('admin/m/' . $resourceKey . '/' . (int) $row['id'] . '/delete')) ?>" class="d-inline" data-confirm="Delete record #<?= (int) $row['id'] ?> permanently?">
                  <?= Csrf::field() ?>
                  <button type="submit" class="btn btn-sm btn-danger" title="Delete"><i class="bi bi-trash"></i></button>
                </form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($rows)): ?>
          <tr><td colspan="9" class="text-center text-muted py-4">No inquiry records found.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <div class="card-footer bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
    <nav aria-label="Inquiry pagination"><ul class="pagination pagination-sm mb-0">
      <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
        <a class="page-link" href="<?= e(url('admin/m/' . $resourceKey . '?' . http_build_query(array_merge($expBase, ['page' => 1])))) ?>">&laquo; First</a>
      </li>
      <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
        <a class="page-link" href="<?= e(url('admin/m/' . $resourceKey . '?' . http_build_query(array_merge($expBase, ['page' => max(1, $page - 1)])))) ?>">&laquo; Previous</a>
      </li>
      <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <li class="page-item <?= $i === $page ? 'active' : '' ?>">
          <a class="page-link" href="<?= e(url('admin/m/' . $resourceKey . '?' . http_build_query(array_merge($expBase, ['page' => $i])))) ?>"><?= $i ?></a>
        </li>
      <?php endfor; ?>
      <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
        <a class="page-link" href="<?= e(url('admin/m/' . $resourceKey . '?' . http_build_query(array_merge($expBase, ['page' => min($totalPages, $page + 1)])))) ?>">Next &raquo;</a>
      </li>
      <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
        <a class="page-link" href="<?= e(url('admin/m/' . $resourceKey . '?' . http_build_query(array_merge($expBase, ['page' => $totalPages])))) ?>">Last &raquo;</a>
      </li>
    </ul></nav>
    <small class="text-muted">Total: <?= (int) $total ?> records</small>
  </div>
</div>

<?php else:
  $hasSeq = isset($meta['fields']['sort_order']);
  $statusKeys = array_keys($meta['fields']['status']['options'] ?? []);
  $hasToggle = count($statusKeys) === 2;
?>
<style>
.admin-toggle.form-check-input:checked {
  background-color: #16a34a !important;
  border-color: #16a34a !important;
}
.admin-toggle.form-check-input {
  width: 2.35rem;
  height: 1.2rem;
  cursor: pointer;
}
</style>
<div class="panel-card card border-0">
  <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
      <span><?= e($meta['title']) ?></span>
      <span class="badge bg-light text-dark border ms-2"><?= (int) $total ?> records</span>
    </div>
    <div class="d-flex gap-2">
      <?php if (!empty($meta['export_csv'])): ?>
        <a href="<?= e($xlsUrl) ?>" class="btn btn-sm btn-success fw-semibold">Excel</a>
        <a href="<?= e($csvUrl) ?>" class="btn btn-sm btn-info text-white fw-semibold">CSV</a>
      <?php endif; ?>
      <?php if (($meta['allow_create'] ?? true) !== false): ?>
        <a href="<?= e(url('admin/m/' . $resourceKey . '/create')) ?>" class="btn btn-sm btn-brand-blue"><i class="bi bi-plus-lg me-1"></i>Add Data</a>
      <?php endif; ?>
    </div>
  </div>

  <!-- Consistent Horizontal Toolbar (Page Size | Sort Field | ASC/DESC | Search | Status) -->
  <div class="card-body border-bottom py-2 px-3">
    <form method="GET" action="<?= e(url('admin/m/' . $resourceKey)) ?>" class="row g-2 align-items-center">
      <div class="col-6 col-md-2">
        <select name="per_page" class="form-select form-select-sm" onchange="this.form.submit()">
          <?php foreach ([10, 20, 50, 100] as $pp): ?>
            <option value="<?= $pp ?>" <?= (int) ($perPage ?? 15) === $pp ? 'selected' : '' ?>><?= $pp ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-6 col-md-3">
        <select name="sort_by" class="form-select form-select-sm" onchange="this.form.submit()">
          <?php if ($hasSeq): ?><option value="sort_order" <?= ($sortBy ?? '') === 'sort_order' ? 'selected' : '' ?>>Sequence Number</option><?php endif; ?>
          <option value="id" <?= ($sortBy ?? 'id') === 'id' ? 'selected' : '' ?>>ID / Date</option>
          <?php if (isset($meta['fields']['name'])): ?><option value="name" <?= ($sortBy ?? '') === 'name' ? 'selected' : '' ?>>Name</option><?php endif; ?>
          <?php if (isset($meta['fields']['title'])): ?><option value="title" <?= ($sortBy ?? '') === 'title' ? 'selected' : '' ?>>Title</option><?php endif; ?>
        </select>
      </div>
      <div class="col-6 col-md-2">
        <select name="sort_dir" class="form-select form-select-sm" onchange="this.form.submit()">
          <option value="ASC" <?= ($sortDir ?? 'ASC') === 'ASC' ? 'selected' : '' ?>>ASC</option>
          <option value="DESC" <?= ($sortDir ?? 'ASC') === 'DESC' ? 'selected' : '' ?>>DESC</option>
        </select>
      </div>
      <div class="col-6 col-md-3">
        <input type="search" name="q" value="<?= e($q) ?>" class="form-control form-control-sm" placeholder="Search name / title...">
      </div>
      <div class="col-12 col-md-2 d-flex gap-1">
        <?php if (!empty($statusOpts)): ?>
          <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
            <option value="">All Status</option>
            <?php foreach ($statusOpts as $val => $label): ?>
              <option value="<?= e($val) ?>" <?= $statusFilter === (string) $val ? 'selected' : '' ?>><?= e($label) ?></option>
            <?php endforeach; ?>
          </select>
        <?php endif; ?>
        <button type="submit" class="btn btn-sm btn-brand-blue"><i class="bi bi-search"></i></button>
      </div>
    </form>
  </div>

  <div class="table-responsive">
    <table class="table table-bordered table-hover align-middle mb-0" style="font-size:.86rem;">
      <thead class="table-light">
        <tr>
          <th style="width:52px;">#</th>
          <?php foreach ($meta['list_columns'] as $colKey => $colLabel):
            if ($colKey === 'sort_order' || $colKey === 'is_demo' || ($hasToggle && $colKey === 'status')) continue;
          ?>
            <th><?= e($colLabel) ?></th>
          <?php endforeach; ?>
          <?php if ($hasSeq): ?><th style="width:160px;">Sequence</th><?php endif; ?>
          <?php if (in_array($resourceKey, ['services', 'internships'], true)): ?><th style="width:82px;" class="text-center">FAQ</th><?php endif; ?>
          <?php if (!$hasToggle && isset($meta['list_columns']['status'])): ?><th>Status</th><?php endif; ?>
          <th class="text-end" style="width:190px;">Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($rows as $idx => $row):
          $rowNum = (($page - 1) * (int) ($perPage ?? 15)) + $idx + 1;
          $isActiveRow = $hasToggle && (string) ($row['status'] ?? '') === $statusKeys[0];
        ?>
          <tr>
            <td><?= $rowNum ?></td>
            <?php foreach ($meta['list_columns'] as $colKey => $_):
              if ($colKey === 'sort_order' || $colKey === 'is_demo' || ($hasToggle && $colKey === 'status')) continue;
            ?>
              <td>
                <?php $val = $row[$colKey] ?? ''; if ($colKey === 'name' || $colKey === 'title'): ?>
                  <span class="fw-medium text-primary"><?= e(mb_strimwidth((string) $val, 0, 70, '...')) ?></span>
                <?php else: ?>
                  <?= e(mb_strimwidth((string) $val, 0, 60, '...')) ?>
                <?php endif; ?>
              </td>
            <?php endforeach; ?>

            <?php if ($hasSeq): ?>
              <td>
                <form method="POST" action="<?= e(url('admin/m/' . $resourceKey . '/' . (int) $row['id'] . '/sequence')) ?>" class="d-flex gap-1">
                  <?= Csrf::field() ?>
                  <input type="hidden" name="return_to" value="<?= e($returnPath) ?>">
                  <input type="number" name="sort_order" min="0" value="<?= (int) ($row['sort_order'] ?? 0) ?>" class="form-control form-control-sm" style="max-width:96px;" onchange="this.form.submit()" aria-label="Sequence number">
                </form>
              </td>
            <?php endif; ?>

            <?php if (in_array($resourceKey, ['services', 'internships'], true)):
              $faqCnt = (int) ($faqCounts[(int) $row['id']] ?? 0);
            ?>
              <td class="text-center text-nowrap">
                <a href="<?= e(url('admin/m/' . $resourceKey . '/' . (int) $row['id'] . '/faq')) ?>" class="btn btn-sm btn-outline-secondary py-0 px-2" title="Manage FAQs">
                  <i class="bi bi-pencil-square me-1"></i>(<?= $faqCnt ?>)
                </a>
              </td>
            <?php endif; ?>

            <?php if (!$hasToggle && isset($meta['list_columns']['status'])): ?>
              <td style="min-width:140px;">
                <form method="POST" action="<?= e(url('admin/m/' . $resourceKey . '/' . (int) $row['id'] . '/status')) ?>">
                  <?= Csrf::field() ?>
                  <input type="hidden" name="return_to" value="<?= e($returnPath) ?>">
                  <select name="status" class="form-select form-select-sm" onchange="this.form.submit()" aria-label="Change status">
                    <?php foreach ($statusOpts as $val => $label): ?>
                      <option value="<?= e($val) ?>" <?= (string) ($row['status'] ?? '') === (string) $val ? 'selected' : '' ?>><?= e($label) ?></option>
                    <?php endforeach; ?>
                  </select>
                </form>
              </td>
            <?php endif; ?>

            <td class="text-end text-nowrap">
              <div class="d-inline-flex align-items-center gap-1">
                <?php if (in_array($resourceKey, ['services', 'internships', 'products', 'portfolio', 'blogs'], true) && !empty($row['slug'])):
                  $pubPrefix = match ($resourceKey) {
                    'services' => 'service/',
                    'internships' => 'internship/',
                    'products' => 'product/',
                    'portfolio' => 'portfolio/',
                    default => 'blog/',
                  };
                ?>
                  <a href="<?= e(url($pubPrefix . $row['slug'])) ?>" target="_blank" rel="noopener" class="btn btn-sm btn-info text-white" title="View Live Page"><i class="bi bi-eye"></i></a>
                <?php endif; ?>
                <?php if (($meta['allow_edit'] ?? true) !== false): ?>
                  <a href="<?= e(url('admin/m/' . $resourceKey . '/' . (int) $row['id'] . '/edit')) ?>" class="btn btn-sm btn-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                <?php endif; ?>
                <?php if (($meta['allow_delete'] ?? true) !== false): ?>
                  <form method="POST" action="<?= e(url('admin/m/' . $resourceKey . '/' . (int) $row['id'] . '/delete')) ?>" class="d-inline" data-confirm="Delete record #<?= (int) $row['id'] ?> permanently?">
                    <?= Csrf::field() ?>
                    <button type="submit" class="btn btn-sm btn-danger" title="Delete"><i class="bi bi-trash"></i></button>
                  </form>
                <?php endif; ?>
                <?php if ($hasToggle): ?>
                  <form method="POST" action="<?= e(url('admin/m/' . $resourceKey . '/' . (int) $row['id'] . '/toggle')) ?>" class="d-inline-flex align-items-center ms-1" title="<?= $isActiveRow ? 'ON (' . e($statusKeys[0]) . ') — Click to turn OFF' : 'OFF (' . e($statusKeys[1]) . ') — Click to turn ON' ?>">
                    <?= Csrf::field() ?>
                    <input type="hidden" name="return_to" value="<?= e($returnPath) ?>">
                    <div class="form-check form-switch mb-0">
                      <input class="form-check-input admin-toggle" type="checkbox" role="switch" <?= $isActiveRow ? 'checked' : '' ?> onchange="this.form.submit()">
                    </div>
                  </form>
                <?php endif; ?>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($rows)): ?><tr><td colspan="12" class="text-center text-muted py-4">No records found.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>

  <div class="card-footer bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
    <nav aria-label="Module pagination"><ul class="pagination pagination-sm mb-0">
      <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
        <a class="page-link" href="<?= e(url('admin/m/' . $resourceKey . '?' . http_build_query(array_merge($expBase, ['page' => 1])))) ?>">&laquo; First</a>
      </li>
      <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
        <a class="page-link" href="<?= e(url('admin/m/' . $resourceKey . '?' . http_build_query(array_merge($expBase, ['page' => max(1, $page - 1)])))) ?>">&laquo; Previous</a>
      </li>
      <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <li class="page-item <?= $i === $page ? 'active' : '' ?>">
          <a class="page-link" href="<?= e(url('admin/m/' . $resourceKey . '?' . http_build_query(array_merge($expBase, ['page' => $i])))) ?>"><?= $i ?></a>
        </li>
      <?php endfor; ?>
      <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
        <a class="page-link" href="<?= e(url('admin/m/' . $resourceKey . '?' . http_build_query(array_merge($expBase, ['page' => min($totalPages, $page + 1)])))) ?>">Next &raquo;</a>
      </li>
      <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
        <a class="page-link" href="<?= e(url('admin/m/' . $resourceKey . '?' . http_build_query(array_merge($expBase, ['page' => $totalPages])))) ?>">Last &raquo;</a>
      </li>
    </ul></nav>
    <small class="text-muted">Total: <?= (int) $total ?> records</small>
  </div>
</div>
<?php endif; ?>
