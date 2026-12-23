<div class="row g-3 mb-4">
  <?php
  $cards = [
    ['Services', $stats['services'], 'bi-gear-wide-connected', false, 'admin/m/services'],
    ['Internships', $stats['internships'], 'bi-mortarboard', false, 'admin/m/internships'],
    ['Products', $stats['products'], 'bi-box-seam', false, 'admin/m/products'],
    ['Portfolio', $stats['portfolio'], 'bi-kanban', false, 'admin/m/portfolio'],
    ['Blogs', $stats['blogs'], 'bi-journal-text', false, 'admin/m/blogs'],
    ['Clients', $stats['clients'], 'bi-briefcase', false, 'admin/m/clients'],
    ['Team Members', $stats['team'], 'bi-people', false, 'admin/m/team_members'],
    ['Contact Enquiries', $stats['contact_enquiries'], 'bi-envelope-paper', true, 'admin/m/contact_enquiries'],
    ['Service Enquiries', $stats['service_enquiries'], 'bi-inboxes', true, 'admin/m/service_enquiries'],
    ['Internship Apps', $stats['internship_apps'], 'bi-card-checklist', true, 'admin/m/internship_applications'],
    ['Job Applications', $stats['job_apps'], 'bi-file-earmark-person', true, 'admin/m/job_applications'],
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

<div class="row g-4">
  <div class="col-lg-6">
    <div class="panel-card card border-0">
      <div class="card-header d-flex justify-content-between"><span>Recent Contact Enquiries</span><a href="<?= e(url('admin/m/contact_enquiries')) ?>" class="small">View all</a></div>
      <div class="table-responsive"><table class="table table-hover mb-0">
        <thead><tr><th>Name</th><th>Type</th><th>Status</th><th>Date</th></tr></thead>
        <tbody>
          <?php foreach ($recentEnquiries as $re): ?>
            <tr><td><?= e($re['full_name']) ?><br><small class="text-muted"><?= e($re['email']) ?></small></td><td><?= e($re['enquiry_type']) ?></td><td><span class="badge bg-primary-subtle text-primary"><?= e($re['status']) ?></span></td><td><small><?= e(substr($re['created_at'], 0, 10)) ?></small></td></tr>
          <?php endforeach; ?>
          <?php if (empty($recentEnquiries)): ?><tr><td colspan="4" class="text-center text-muted py-3">No enquiries yet.</td></tr><?php endif; ?>
        </tbody>
      </table></div>
    </div>
  </div>
  <div class="col-lg-6">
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
