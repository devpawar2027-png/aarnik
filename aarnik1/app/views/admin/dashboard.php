<style>
.dash-kpi-grid {
  display: grid;
  grid-template-columns: repeat(5, minmax(0, 1fr));
  gap: 12px;
}
.dash-kpi-card {
  background: #ffffff;
  border: 1px solid #e5e9f2;
  border-left: 4px solid var(--kpi-accent, #2C4E84);
  border-radius: 8px;
  padding: 12px 16px;
  box-shadow: 0 2px 8px rgba(16, 36, 62, 0.04);
  transition: transform .15s ease, box-shadow .15s ease;
  height: 100%;
}
.dash-kpi-card:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 14px rgba(16, 36, 62, 0.08);
}
.dash-kpi-label {
  font-size: .72rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: .04em;
  color: #5b6b82;
  margin-bottom: 2px;
}
.dash-kpi-value {
  font-size: 1.45rem;
  font-weight: 800;
  color: #10243E;
  line-height: 1.15;
}
@media (max-width: 1199.98px) {
  .dash-kpi-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
}
@media (max-width: 575.98px) {
  .dash-kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
</style>

<?php
$cards = [
  ['TOTAL INQUIRIES', $stats['total_inquiries'] ?? 0, '#ED3237', 'admin/m/contact_enquiries'],
  ['INQUIRY REPORTS', $stats['total_inquiries'] ?? 0, '#06B6D4', 'admin/reports/inquiry'],
  ['GENERAL INQUIRY', $stats['contact_enquiries'] ?? 0, '#ED3237', 'admin/m/contact_enquiries'],
  ['FREE QUOTE', $stats['free_quotes'] ?? 0, '#F59E0B', 'admin/m/free_quote_enquiries'],
  ['SERVICE INQUIRY', $stats['service_enquiries'] ?? 0, '#ED3237', 'admin/m/service_enquiries'],
  ['PRODUCT INQUIRY', $stats['product_enquiries'] ?? 0, '#16A34A', 'admin/m/product_enquiries'],
  ['INTERNSHIP', $stats['internship_apps'] ?? 0, '#2C4E84', 'admin/m/internship_applications'],
  ['TRAINING INQUIRY', $stats['training_apps'] ?? 0, '#0D9488', 'admin/m/training_applications'],
  ['CAREER', $stats['job_apps'] ?? 0, '#10243E', 'admin/m/job_applications'],
  ['PENDING / NEW', $stats['pending_apps'] ?? 0, '#ED3237', 'admin/m/contact_enquiries?status=new'],
  ['PRODUCT', $stats['products'] ?? 0, '#16A34A', 'admin/m/products'],
  ['CLIENT', $stats['clients'] ?? 0, '#16A34A', 'admin/m/clients'],
  ['APP', $stats['apps'] ?? 0, '#0D9488', 'admin/m/company_apps'],
  ['TESTIMONIALS', $stats['testimonials'] ?? 0, '#16A34A', 'admin/m/testimonials'],
  ['PORTFOLIO', $stats['portfolio'] ?? 0, '#F59E0B', 'admin/m/portfolio'],
  ['PHOTOS', $stats['photos'] ?? 0, '#0D9488', 'admin/m/company_gallery'],
];
?>

<div class="dash-kpi-grid mb-4">
  <?php foreach ($cards as $c): ?>
    <a href="<?= e(url($c[3])) ?>" class="text-decoration-none">
      <div class="dash-kpi-card" style="--kpi-accent: <?= e($c[2]) ?>;">
        <div class="dash-kpi-label"><?= e($c[0]) ?></div>
        <div class="dash-kpi-value"><?= (int) $c[1] ?></div>
      </div>
    </a>
  <?php endforeach; ?>
</div>

<div class="row g-4 mb-4">
  <div class="col-lg-6">
    <div class="panel-card card border-0 h-100">
      <div class="card-header d-flex justify-content-between align-items-center"><span>Inquiry</span><a href="<?= e(url('admin/m/contact_enquiries')) ?>" class="btn btn-sm btn-outline-primary">View All</a></div>
      <div class="table-responsive"><table class="table table-hover mb-0">
        <thead><tr><th>#</th><th>Added Time</th><th>Name</th><th>Number</th><th>Email</th></tr></thead>
        <tbody>
          <?php foreach ($recentEnquiries as $i => $re): ?>
            <tr><td><?= $i + 1 ?></td><td><small><?= e(date('d M, y h:i A', strtotime($re['created_at']))) ?></small></td><td><?= e($re['full_name']) ?></td><td><small><?= e($re['phone'] ?? '-') ?></small></td><td><small><?= e($re['email']) ?></small></td></tr>
          <?php endforeach; ?>
          <?php if (empty($recentEnquiries)): ?><tr><td colspan="5" class="text-center text-muted py-3">No enquiries yet.</td></tr><?php endif; ?>
        </tbody>
      </table></div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="panel-card card border-0 h-100">
      <div class="card-header d-flex justify-content-between align-items-center"><span>Internship</span><a href="<?= e(url('admin/m/internship_applications')) ?>" class="btn btn-sm btn-outline-primary">View All</a></div>
      <div class="table-responsive"><table class="table table-hover mb-0">
        <thead><tr><th>#</th><th>Added Time</th><th>Name</th><th>Number</th><th>Email</th></tr></thead>
        <tbody>
          <?php foreach (($recentInterns ?? []) as $i => $ri): ?>
            <tr><td><?= $i + 1 ?></td><td><small><?= e(date('d M, y h:i A', strtotime($ri['created_at']))) ?></small></td><td><?= e($ri['full_name']) ?></td><td><small><?= e($ri['phone'] ?? '-') ?></small></td><td><small><?= e($ri['email'] ?? '-') ?></small></td></tr>
          <?php endforeach; ?>
          <?php if (empty($recentInterns)): ?><tr><td colspan="5" class="text-center text-muted py-3">No internship applications yet.</td></tr><?php endif; ?>
        </tbody>
      </table></div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="panel-card card border-0 h-100">
      <div class="card-header d-flex justify-content-between align-items-center"><span>Services</span><a href="<?= e(url('admin/m/service_enquiries')) ?>" class="btn btn-sm btn-outline-primary">View All</a></div>
      <div class="table-responsive"><table class="table table-hover mb-0">
        <thead><tr><th>#</th><th>Added Time</th><th>Name</th><th>Number</th><th>Email</th></tr></thead>
        <tbody>
          <?php foreach (($recentServices ?? []) as $i => $rs): ?>
            <tr><td><?= $i + 1 ?></td><td><small><?= e(date('d M, y h:i A', strtotime($rs['created_at']))) ?></small></td><td><?= e($rs['full_name']) ?></td><td><small><?= e($rs['phone'] ?? '-') ?></small></td><td><small><?= e($rs['email'] ?? '-') ?></small></td></tr>
          <?php endforeach; ?>
          <?php if (empty($recentServices)): ?><tr><td colspan="5" class="text-center text-muted py-3">No service enquiries yet.</td></tr><?php endif; ?>
        </tbody>
      </table></div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="panel-card card border-0 h-100">
      <div class="card-header d-flex justify-content-between align-items-center"><span>Career</span><a href="<?= e(url('admin/m/job_applications')) ?>" class="btn btn-sm btn-outline-primary">View All</a></div>
      <div class="table-responsive"><table class="table table-hover mb-0">
        <thead><tr><th>#</th><th>Added Time</th><th>Name</th><th>Number</th><th>Email</th></tr></thead>
        <tbody>
          <?php foreach (($recentCareers ?? []) as $i => $rc): ?>
            <tr><td><?= $i + 1 ?></td><td><small><?= e(date('d M, y h:i A', strtotime($rc['created_at']))) ?></small></td><td><?= e($rc['full_name']) ?></td><td><small><?= e($rc['phone'] ?? '-') ?></small></td><td><small><?= e($rc['email'] ?? '-') ?></small></td></tr>
          <?php endforeach; ?>
          <?php if (empty($recentCareers)): ?><tr><td colspan="5" class="text-center text-muted py-3">No career applications yet.</td></tr><?php endif; ?>
        </tbody>
      </table></div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="panel-card card border-0 h-100">
      <div class="card-header d-flex justify-content-between align-items-center"><span>Free Quote</span><a href="<?= e(url('admin/m/free_quote_enquiries')) ?>" class="btn btn-sm btn-outline-primary">View All</a></div>
      <div class="table-responsive"><table class="table table-hover mb-0">
        <thead><tr><th>#</th><th>Added Time</th><th>Company</th><th>Service</th><th>Contact</th><th>Email</th></tr></thead>
        <tbody>
          <?php foreach (($recentQuotes ?? []) as $i => $rq): ?>
            <tr><td><?= $i + 1 ?></td><td><small><?= e(date('d M, y h:i A', strtotime($rq['created_at']))) ?></small></td><td><?= e($rq['company'] ?: '-') ?></td><td><small><?= e($rq['subject'] ?: '-') ?></small></td><td><small><?= e($rq['phone'] ?? '-') ?></small></td><td><small><?= e($rq['email'] ?? '-') ?></small></td></tr>
          <?php endforeach; ?>
          <?php if (empty($recentQuotes)): ?><tr><td colspan="6" class="text-center text-muted py-3">No quote requests yet.</td></tr><?php endif; ?>
        </tbody>
      </table></div>
    </div>
  </div>
  <div class="col-lg-6">
    <div class="panel-card card border-0 h-100">
      <div class="card-header d-flex justify-content-between align-items-center"><span>Blogs</span><a href="<?= e(url('admin/m/blogs')) ?>" class="btn btn-sm btn-outline-primary">View All</a></div>
      <div class="table-responsive"><table class="table table-hover mb-0">
        <thead><tr><th>#</th><th>Added Time</th><th>Name</th><th class="text-end">Edit</th></tr></thead>
        <tbody>
          <?php foreach (($recentBlogs ?? []) as $i => $rb): ?>
            <tr><td><?= $i + 1 ?></td><td><small><?= e(date('d M, y h:i A', strtotime($rb['created_at']))) ?></small></td><td><?= e($rb['title']) ?></td><td class="text-end"><a href="<?= e(url('admin/m/blogs/' . (int) $rb['id'] . '/edit')) ?>" class="btn btn-sm btn-light border" title="Edit blog"><i class="bi bi-pencil-fill text-primary"></i></a></td></tr>
          <?php endforeach; ?>
          <?php if (empty($recentBlogs)): ?><tr><td colspan="4" class="text-center text-muted py-3">No blogs yet.</td></tr><?php endif; ?>
        </tbody>
      </table></div>
    </div>
  </div>
</div>

<div class="row g-4">
  <div class="col-12">
    <div class="panel-card card border-0">
      <div class="card-header d-flex justify-content-between"><span>Recent Admin Activity</span><a href="<?= e(url('admin/m/activity_logs')) ?>" class="small">View all</a></div>
      <div class="table-responsive"><table class="table table-hover mb-0">
        <thead><tr><th>Admin</th><th>Action</th><th>Module</th><th>Time</th></tr></thead>
        <tbody>
          <?php foreach ($recentLogs as $lg): ?>
            <tr><td><?= e($lg['admin_name']) ?></td><td><span class="badge bg-light text-dark border"><?= e($lg['action']) ?></span></td><td><?= e($lg['module']) ?></td><td><small class="text-muted"><?= e($lg['created_at']) ?></small></td></tr>
          <?php endforeach; ?>
          <?php if (empty($recentLogs)): ?><tr><td colspan="4" class="text-center text-muted py-3">No activity recorded yet.</td></tr><?php endif; ?>
        </tbody>
      </table></div>
    </div>
  </div>
</div>
