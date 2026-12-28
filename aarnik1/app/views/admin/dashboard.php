<?php
$fmtDt = static function (?string $dt): string {
    if (!$dt) return '—';
    $ts = strtotime($dt);
    return $ts ? date('d M, y h:i A', $ts) : $dt;
};
?>
<div class="row g-3 mb-4">
  <?php
  $cards = [
    ['Internship Apps', $stats['internship_apps'], 'bi-card-checklist', true, 'admin/m/internship_applications'],
    ['Career Apps', $stats['job_apps'], 'bi-file-earmark-person', true, 'admin/m/job_applications'],
    ['Contact Enquiries', $stats['contact_enquiries'], 'bi-envelope-paper', true, 'admin/m/contact_enquiries'],
    ['Service Enquiries', $stats['service_enquiries'], 'bi-inboxes', true, 'admin/m/service_enquiries'],
    ['Products', $stats['products'], 'bi-box-seam', false, 'admin/m/products'],
    ['Clients', $stats['clients'], 'bi-briefcase', false, 'admin/m/clients'],
    ['Apps', $stats['apps'] ?? 0, 'bi-phone', false, 'admin/m/company_apps'],
    ['Testimonials', $stats['testimonials'] ?? 0, 'bi-chat-quote', false, 'admin/m/testimonials'],
    ['Portfolio', $stats['portfolio'], 'bi-kanban', false, 'admin/m/portfolio'],
    ['Photos', $stats['photos'] ?? 0, 'bi-images', false, 'admin/m/company_gallery'],
    ['Services', $stats['services'], 'bi-gear-wide-connected', false, 'admin/m/services'],
    ['Pending Review', $stats['pending_apps'], 'bi-hourglass-split', true, 'admin/m/internship_applications'],
  ];
  foreach ($cards as $c): ?>
    <div class="col-6 col-md-4 col-xl-2">
      <a href="<?= e(url($c[4])) ?>" class="text-decoration-none">
        <div class="stat-card">
          <div class="d-flex justify-content-between align-items-start mb-2">
            <span class="stat-icon <?= $c[3] ? 'red' : '' ?>"><i class="bi <?= e($c[2]) ?>"></i></span>
          </div>
          <div class="stat-value"><?= (int) $c[1] ?></div>
          <div class="stat-label"><?= e($c[0]) ?></div>
        </div>
      </a>
    </div>
  <?php endforeach; ?>
</div>

<!-- 6 Live Summary Tables (latest 5 records each, real MySQL data) -->
<div class="row g-4 mb-4">
  <!-- 1. Inquiry -->
  <div class="col-lg-6">
    <div class="panel-card card border-0 h-100">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span>Inquiry</span>
        <a href="<?= e(url('admin/m/contact_enquiries')) ?>" class="btn btn-sm btn-outline-primary py-0 px-2">View All</a>
      </div>
      <div class="table-responsive"><table class="table table-hover table-sm mb-0">
        <thead><tr><th>#</th><th>Added Time</th><th>Name</th><th>Number</th><th>Email</th></tr></thead>
        <tbody>
          <?php foreach ($recentEnquiries as $i => $r): ?>
            <tr>
              <td><?= $i + 1 ?></td>
              <td><small class="text-nowrap"><?= e($fmtDt($r['created_at'] ?? '')) ?></small></td>
              <td><?= e($r['full_name']) ?></td>
              <td><small><?= e($r['phone'] ?? '—') ?></small></td>
              <td><small><?= e($r['email']) ?></small></td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($recentEnquiries)): ?><tr><td colspan="5" class="text-center text-muted py-3">No enquiries yet.</td></tr><?php endif; ?>
        </tbody>
      </table></div>
    </div>
  </div>

  <!-- 2. Internship -->
  <div class="col-lg-6">
    <div class="panel-card card border-0 h-100">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span>Internship</span>
        <a href="<?= e(url('admin/m/internship_applications')) ?>" class="btn btn-sm btn-outline-primary py-0 px-2">View All</a>
      </div>
      <div class="table-responsive"><table class="table table-hover table-sm mb-0">
        <thead><tr><th>#</th><th>Added Time</th><th>Name</th><th>Number</th><th>Email</th></tr></thead>
        <tbody>
          <?php foreach ($recentInterns as $i => $r): ?>
            <tr>
              <td><?= $i + 1 ?></td>
              <td><small class="text-nowrap"><?= e($fmtDt($r['created_at'] ?? '')) ?></small></td>
              <td><?= e($r['full_name']) ?></td>
              <td><small><?= e($r['phone'] ?? '—') ?></small></td>
              <td><small><?= e($r['email']) ?></small></td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($recentInterns)): ?><tr><td colspan="5" class="text-center text-muted py-3">No internship applications yet.</td></tr><?php endif; ?>
        </tbody>
      </table></div>
    </div>
  </div>

  <!-- 3. Services Enquiries -->
  <div class="col-lg-6">
    <div class="panel-card card border-0 h-100">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span>Services</span>
        <a href="<?= e(url('admin/m/service_enquiries')) ?>" class="btn btn-sm btn-outline-primary py-0 px-2">View All</a>
      </div>
      <div class="table-responsive"><table class="table table-hover table-sm mb-0">
        <thead><tr><th>#</th><th>Added Time</th><th>Name</th><th>Number</th><th>Email</th></tr></thead>
        <tbody>
          <?php foreach (($recentServiceEnq ?? []) as $i => $r): ?>
            <tr>
              <td><?= $i + 1 ?></td>
              <td><small class="text-nowrap"><?= e($fmtDt($r['created_at'] ?? '')) ?></small></td>
              <td><?= e($r['full_name']) ?></td>
              <td><small><?= e($r['phone'] ?? '—') ?></small></td>
              <td><small><?= e($r['email']) ?></small></td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($recentServiceEnq)): ?><tr><td colspan="5" class="text-center text-muted py-3">No service enquiries yet.</td></tr><?php endif; ?>
        </tbody>
      </table></div>
    </div>
  </div>

  <!-- 4. Career Applications -->
  <div class="col-lg-6">
    <div class="panel-card card border-0 h-100">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span>Career</span>
        <a href="<?= e(url('admin/m/job_applications')) ?>" class="btn btn-sm btn-outline-primary py-0 px-2">View All</a>
      </div>
      <div class="table-responsive"><table class="table table-hover table-sm mb-0">
        <thead><tr><th>#</th><th>Added Time</th><th>Name</th><th>Number</th><th>Email</th></tr></thead>
        <tbody>
          <?php foreach (($recentCareers ?? []) as $i => $r): ?>
            <tr>
              <td><?= $i + 1 ?></td>
              <td><small class="text-nowrap"><?= e($fmtDt($r['created_at'] ?? '')) ?></small></td>
              <td><?= e($r['full_name']) ?></td>
              <td><small><?= e($r['phone'] ?? '—') ?></small></td>
              <td><small><?= e($r['email']) ?></small></td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($recentCareers)): ?><tr><td colspan="5" class="text-center text-muted py-3">No job applications yet.</td></tr><?php endif; ?>
        </tbody>
      </table></div>
    </div>
  </div>

  <!-- 5. Free Quote Requests -->
  <div class="col-lg-6">
    <div class="panel-card card border-0 h-100">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span>Free Quote</span>
        <a href="<?= e(url('admin/m/contact_enquiries')) ?>" class="btn btn-sm btn-outline-primary py-0 px-2">View All</a>
      </div>
      <div class="table-responsive"><table class="table table-hover table-sm mb-0">
        <thead><tr><th>#</th><th>Added Time</th><th>Company</th><th>Service</th><th>Contact</th><th>Email</th></tr></thead>
        <tbody>
          <?php foreach (($recentQuotes ?? []) as $i => $r): ?>
            <tr>
              <td><?= $i + 1 ?></td>
              <td><small class="text-nowrap"><?= e($fmtDt($r['created_at'] ?? '')) ?></small></td>
              <td><?= e($r['company'] ?: $r['full_name']) ?></td>
              <td><small><?= e($r['subject'] ?? 'Quote') ?></small></td>
              <td><small><?= e($r['phone'] ?? '—') ?></small></td>
              <td><small><?= e($r['email']) ?></small></td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($recentQuotes)): ?><tr><td colspan="6" class="text-center text-muted py-3">No quote requests yet.</td></tr><?php endif; ?>
        </tbody>
      </table></div>
    </div>
  </div>

  <!-- 6. Blogs with Direct Edit Shortcut -->
  <div class="col-lg-6">
    <div class="panel-card card border-0 h-100">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span>Blogs</span>
        <a href="<?= e(url('admin/m/blogs')) ?>" class="btn btn-sm btn-outline-primary py-0 px-2">View All</a>
      </div>
      <div class="table-responsive"><table class="table table-hover table-sm mb-0">
        <thead><tr><th>#</th><th>Added Time</th><th>Name</th><th class="text-end">Edit</th></tr></thead>
        <tbody>
          <?php foreach (($recentBlogs ?? []) as $i => $b): ?>
            <tr>
              <td><?= $i + 1 ?></td>
              <td><small class="text-nowrap"><?= e($fmtDt($b['published_at'] ?: $b['created_at'] ?? '')) ?></small></td>
              <td><?= e($b['title']) ?></td>
              <td class="text-end">
                <a href="<?= e(url('admin/m/blogs/' . (int)$b['id'] . '/edit')) ?>" class="btn btn-sm btn-light border py-0 px-2" title="Edit Blog">
                  <i class="bi bi-pencil-fill text-primary"></i>
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($recentBlogs)): ?><tr><td colspan="4" class="text-center text-muted py-3">No blogs yet.</td></tr><?php endif; ?>
        </tbody>
      </table></div>
    </div>
  </div>
</div>

<!-- Existing Charts & Admin Activity Log -->
<div class="row g-4 mb-4">
  <div class="col-lg-8">
    <div class="panel-card card border-0 h-100">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span>Monthly Enquiries &amp; Applications (Last 6 Months)</span>
        <span class="badge bg-light text-dark border">Live MySQL Data</span>
      </div>
      <div class="card-body"><canvas id="monthlyChart" height="110"></canvas></div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="panel-card card border-0 h-100">
      <div class="card-header">Application Status Breakdown</div>
      <div class="card-body d-flex align-items-center justify-content-center">
        <?php if (!empty($statusRows)): ?>
          <canvas id="statusChart" height="220"></canvas>
        <?php else: ?>
          <div class="text-center text-muted small py-4"><i class="bi bi-pie-chart fs-2 d-block mb-2 opacity-50"></i>No applications submitted yet.</div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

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

<script>
document.addEventListener('DOMContentLoaded', () => {
  const ctx = document.getElementById('monthlyChart');
  if (ctx && window.Chart) {
    new Chart(ctx, {
      type: 'bar',
      data: {
        labels: <?= json_encode($months) ?>,
        datasets: [
          { label: 'Contact Enquiries', data: <?= json_encode($contactSeries) ?>, backgroundColor: '#2C4E84', borderRadius: 4 },
          { label: 'Internship Apps', data: <?= json_encode($internSeries) ?>, backgroundColor: '#ED3237', borderRadius: 4 },
          { label: 'Job Apps', data: <?= json_encode($jobSeries) ?>, backgroundColor: '#6C8AB8', borderRadius: 4 }
        ]
      },
      options: { responsive: true, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
    });
  }
  const st = document.getElementById('statusChart');
  if (st && window.Chart) {
    new Chart(st, {
      type: 'doughnut',
      data: {
        labels: <?= json_encode(array_column($statusRows, 'status')) ?>,
        datasets: [{ data: <?= json_encode(array_map('intval', array_column($statusRows, 'cnt'))) ?>, backgroundColor: ['#2C4E84','#ED3237','#198754','#FFC107','#0DCAF0','#6C757D'] }]
      }
    });
  }
});
</script>
