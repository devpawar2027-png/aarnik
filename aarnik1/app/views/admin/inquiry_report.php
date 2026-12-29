<?php
$basePath = !empty($lockedCategory) ? ('admin/reports/inquiry/' . $lockedCategory) : 'admin/reports/inquiry';
$queryBase = array_filter([
    'category' => empty($lockedCategory) ? $filters['category'] : '',
    'inquiry_id' => $filters['inquiry_id'] > 0 ? $filters['inquiry_id'] : '',
    'status' => $filters['status'],
    'exact_date' => $filters['exact_date'],
    'date_from' => $filters['date_from'],
    'date_to' => $filters['date_to'],
    'q' => $filters['q'],
    'source' => $filters['source'] !== 'all' ? $filters['source'] : '',
    'sort' => $filters['sort'] !== 'newest' ? $filters['sort'] : '',
    'per_page' => $filters['per_page'] !== 10 ? $filters['per_page'] : '',
]);
$exportParams = array_merge($queryBase, !empty($lockedCategory) ? ['locked_category' => $lockedCategory] : []);
$csvUrl = url('admin/reports/inquiry/export?' . http_build_query(array_merge($exportParams, ['format' => 'csv'])));
$xlsUrl = url('admin/reports/inquiry/export?' . http_build_query(array_merge($exportParams, ['format' => 'xls'])));

$tabs = [
    '' => ['label' => 'All Inquiries', 'url' => 'admin/reports/inquiry', 'count' => $stats['total']],
    'general' => ['label' => 'General', 'url' => 'admin/reports/inquiry/general', 'count' => $stats['general']],
    'internship' => ['label' => 'Internship', 'url' => 'admin/reports/inquiry/internship', 'count' => $stats['internship']],
    'service' => ['label' => 'Service', 'url' => 'admin/reports/inquiry/service', 'count' => $stats['service']],
    'quote' => ['label' => 'Free Quote', 'url' => 'admin/reports/inquiry/quote', 'count' => $stats['quote']],
    'product' => ['label' => 'Product', 'url' => 'admin/reports/inquiry/product', 'count' => $stats['product']],
    'training' => ['label' => 'Training', 'url' => 'admin/reports/inquiry/training', 'count' => $stats['training']],
];
$activeTab = $lockedCategory ?? '';
?>
<style>
.rep-kpi-grid {
  display: grid;
  grid-template-columns: repeat(6, minmax(0, 1fr));
  gap: 10px;
}
.rep-kpi-card {
  background: #fff;
  border: 1px solid #e5e9f2;
  border-left: 4px solid var(--kpi-accent, #2C4E84);
  border-radius: 8px;
  padding: 10px 14px;
}
.rep-kpi-label { font-size: .68rem; font-weight: 700; text-transform: uppercase; color: #5b6b82; letter-spacing: .04em; }
.rep-kpi-value { font-size: 1.35rem; font-weight: 800; color: #10243E; line-height: 1.15; }
@media (max-width: 1199.98px) { .rep-kpi-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
@media (max-width: 575.98px) { .rep-kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
@media print {
  .admin-sidebar, .admin-topbar, .no-print { display: none !important; }
  .admin-main { margin-left: 0 !important; }
  .panel-card { box-shadow: none !important; border: 1px solid #ccc !important; }
}
</style>

<?php if (!$dbUp): ?>
  <div class="alert alert-danger small">Database connection is unavailable. Showing 0 records.</div>
<?php endif; ?>

<!-- 7-Report Navigation Switcher Tabs -->
<div class="d-flex flex-wrap gap-2 mb-3 no-print">
  <?php foreach ($tabs as $tk => $tv): ?>
    <a href="<?= e(url($tv['url'])) ?>"
       class="btn btn-sm <?= $activeTab === $tk ? 'btn-brand-blue' : 'btn-light border text-dark' ?>">
      <?= e($tv['label']) ?>
      <span class="badge <?= $activeTab === $tk ? 'bg-white text-dark' : 'bg-secondary-subtle text-dark' ?> ms-1"><?= (int) $tv['count'] ?></span>
    </a>
  <?php endforeach; ?>
</div>

<!-- Overall Summary KPIs -->
<div class="rep-kpi-grid mb-3">
  <div class="rep-kpi-card" style="--kpi-accent:#ED3237;"><div class="rep-kpi-label">Total All</div><div class="rep-kpi-value"><?= (int) $stats['total'] ?></div></div>
  <div class="rep-kpi-card" style="--kpi-accent:#16A34A;"><div class="rep-kpi-label">Verified</div><div class="rep-kpi-value"><?= (int) $stats['genuine'] ?></div></div>
  <div class="rep-kpi-card" style="--kpi-accent:#2C4E84;"><div class="rep-kpi-label">New</div><div class="rep-kpi-value"><?= (int) $stats['new'] ?></div></div>
  <div class="rep-kpi-card" style="--kpi-accent:#0D9488;"><div class="rep-kpi-label">In Progress</div><div class="rep-kpi-value"><?= (int) $stats['pending'] ?></div></div>
  <div class="rep-kpi-card" style="--kpi-accent:#10243E;"><div class="rep-kpi-label">Closed</div><div class="rep-kpi-value"><?= (int) $stats['closed'] ?></div></div>
</div>

<div class="panel-card card border-0 mb-4">
  <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
      <span><?= e($heading) ?></span>
      <span class="badge bg-light text-dark border ms-2"><?= (int) $totalFiltered ?> matched</span>
    </div>
    <div class="d-flex flex-wrap gap-2 no-print">
      <a href="<?= e(url($basePath . ($queryBase ? '?' . http_build_query($queryBase) : ''))) ?>" class="btn btn-sm btn-outline-secondary" title="Refresh"><i class="bi bi-arrow-clockwise"></i></a>
      <a href="<?= e($csvUrl) ?>" class="btn btn-sm btn-outline-success"><i class="bi bi-filetype-csv me-1"></i>Export CSV</a>
      <a href="<?= e($xlsUrl) ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-file-earmark-excel me-1"></i>Export Excel</a>
      <button type="button" onclick="window.print()" class="btn btn-sm btn-outline-dark"><i class="bi bi-printer me-1"></i>Print / PDF</button>
    </div>
  </div>

  <div class="card-body border-bottom no-print">
    <form method="GET" action="<?= e(url($basePath)) ?>" class="row g-2 align-items-end">
      <div class="col-md-2">
        <label class="form-label small mb-1">Search</label>
        <input type="search" name="q" value="<?= e($filters['q']) ?>" class="form-control form-control-sm" placeholder="Name, email, mobile...">
      </div>
      <div class="col-6 col-md-1">
        <label class="form-label small mb-1">ID</label>
        <input type="number" min="1" name="inquiry_id" value="<?= $filters['inquiry_id'] > 0 ? (int) $filters['inquiry_id'] : '' ?>" class="form-control form-control-sm" placeholder="#">
      </div>
      <?php if (empty($lockedCategory)): ?>
      <div class="col-6 col-md-2">
        <label class="form-label small mb-1">Category</label>
        <select name="category" class="form-select form-select-sm">
          <option value="">All Categories</option>
          <?php foreach (['general'=>'General Inquiry','internship'=>'Internship Inquiry','service'=>'Service Inquiry','quote'=>'Free Quote Inquiry','product'=>'Product Inquiry','training'=>'Training Inquiry'] as $ck => $cl): ?>
            <option value="<?= e($ck) ?>" <?= $filters['category'] === $ck ? 'selected' : '' ?>><?= e($cl) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <?php endif; ?>
      <div class="col-6 col-md-1">
        <label class="form-label small mb-1">Status</label>
        <select name="status" class="form-select form-select-sm">
          <option value="">All</option>
          <?php foreach (['new','in_progress','under_review','shortlisted','interview_scheduled','replied','selected','enrolled','closed','rejected'] as $st): ?>
            <option value="<?= e($st) ?>" <?= $filters['status'] === $st ? 'selected' : '' ?>><?= e(ucwords(str_replace('_', ' ', $st))) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-6 col-md-1">
        <label class="form-label small mb-1">Type</label>
        <select name="source" class="form-select form-select-sm">
          <option value="all" <?= $filters['source'] === 'all' ? 'selected' : '' ?>>All</option>
        </select>
      </div>
      <div class="col-6 col-md-1">
        <label class="form-label small mb-1">Exact Date</label>
        <input type="date" name="exact_date" value="<?= e($filters['exact_date']) ?>" class="form-control form-control-sm">
      </div>
      <div class="col-6 col-md-1">
        <label class="form-label small mb-1">From</label>
        <input type="date" name="date_from" value="<?= e($filters['date_from']) ?>" class="form-control form-control-sm">
      </div>
      <div class="col-6 col-md-1">
        <label class="form-label small mb-1">To</label>
        <input type="date" name="date_to" value="<?= e($filters['date_to']) ?>" class="form-control form-control-sm">
      </div>
      <div class="col-6 col-md-1">
        <label class="form-label small mb-1">Rows</label>
        <select name="per_page" class="form-select form-select-sm">
          <?php foreach ([10, 25, 50, 100] as $pp): ?>
            <option value="<?= $pp ?>" <?= $filters['per_page'] === $pp ? 'selected' : '' ?>><?= $pp ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-6 col-md-1">
        <label class="form-label small mb-1">Sort</label>
        <select name="sort" class="form-select form-select-sm">
          <option value="newest" <?= $filters['sort'] === 'newest' ? 'selected' : '' ?>>Newest</option>
          <option value="oldest" <?= $filters['sort'] === 'oldest' ? 'selected' : '' ?>>Oldest</option>
        </select>
      </div>
      <div class="col-12 d-flex gap-2 justify-content-end pt-1">
        <a href="<?= e(url($basePath)) ?>" class="btn btn-sm btn-outline-secondary">Reset</a>
        <button type="submit" class="btn btn-sm btn-brand-blue px-3">Generate Report</button>
      </div>
    </form>
  </div>

  <div class="table-responsive">
    <table class="table table-hover mb-0">
      <thead>
        <tr>
          <th>ID</th>
          <th>Category</th>
          <th>Name</th>
          <th>Email</th>
          <th>Mobile</th>
          <th>Subject / Topic</th>
          <th>Date</th>
          <th>Status</th>
          <th class="text-end no-print">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($rows as $r): ?>
          <tr>
            <td>#<?= (int) $r['id'] ?></td>
            <td><span class="badge bg-light text-dark border"><?= e($r['category_label']) ?></span></td>
            <td><?= e(trim((string) preg_replace('/^\[DEMO\]\s*/i', '', (string) ($r['name'] ?? '')))) ?></td>
            <td><small><?= e($r['email']) ?></small></td>
            <td><small><?= e($r['phone']) ?></small></td>
            <td><small><?= e(mb_strimwidth($r['topic'], 0, 42, '...')) ?></small></td>
            <td><small><?= e(date('d M, y h:i A', strtotime($r['created_at']))) ?></small></td>
            <td><span class="badge bg-primary-subtle text-primary"><?= e($r['status']) ?></span></td>
            <td class="text-end text-nowrap no-print">
              <?php if (!empty($r['download_url'])): ?>
                <a href="<?= e(url($r['download_url'])) ?>" class="btn btn-sm btn-outline-secondary" title="Download Resume"><i class="bi bi-file-earmark-arrow-down"></i></a>
              <?php endif; ?>
              <a href="<?= e(url($r['edit_url'])) ?>" class="btn btn-sm btn-outline-primary" title="View / Edit"><i class="bi bi-eye"></i></a>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($rows)): ?>
          <tr><td colspan="9" class="text-center text-muted py-4">No matching inquiry records found.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <?php if ($totalPages > 1): ?>
    <div class="card-footer bg-white no-print">
      <nav><ul class="pagination pagination-sm justify-content-end mb-0">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
          <li class="page-item <?= $i === $page ? 'active' : '' ?>">
            <a class="page-link" href="<?= e(url($basePath . '?' . http_build_query(array_merge($queryBase, ['page' => $i])))) ?>"><?= $i ?></a>
          </li>
        <?php endfor; ?>
      </ul></nav>
    </div>
  <?php endif; ?>
</div>

<?php if (!empty($dateTotals)): ?>
<div class="panel-card card border-0">
  <div class="card-header">Date-Wise Inquiry Totals (Filtered Results)</div>
  <div class="table-responsive">
    <table class="table table-sm table-hover mb-0">
      <thead><tr><th>Date</th><th class="text-end">Total Inquiries</th></tr></thead>
      <tbody>
        <?php foreach (array_slice($dateTotals, 0, 14, true) as $d => $cnt): ?>
          <tr><td><?= e(date('d M, Y (D)', strtotime($d))) ?></td><td class="text-end fw-bold"><?= (int) $cnt ?></td></tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?php endif; ?>
