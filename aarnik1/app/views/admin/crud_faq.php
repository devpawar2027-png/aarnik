<?php
use App\Core\Csrf;

$itemTitle = (string) ($item['name'] ?? $item['title'] ?? ('#' . (int) $item['id']));
$publicPath = $resourceKey === 'services' ? 'service/' . ($item['slug'] ?? '') : 'internship/' . ($item['slug'] ?? '');
?>

<div class="panel-card card border-0">
  <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div>
      <span class="fw-bold">Manage FAQs — <?= e($itemTitle) ?></span>
      <span class="badge bg-info-subtle text-info-emphasis ms-2"><?= count($faqRows) ?> FAQs</span>
    </div>
    <div class="d-flex gap-2">
      <?php if (!empty($item['slug'])): ?>
        <a href="<?= e(url($publicPath)) ?>" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary"><i class="bi bi-box-arrow-up-right me-1"></i>View Live</a>
      <?php endif; ?>
      <a href="<?= e(url('admin/m/' . $resourceKey)) ?>" class="btn btn-sm btn-info text-white fw-semibold"><i class="bi bi-eye me-1"></i>View Data</a>
    </div>
  </div>

  <div class="card-body">
    <form method="POST" action="<?= e(url('admin/m/' . $resourceKey . '/' . (int) $item['id'] . '/faq/save')) ?>" id="faqForm">
      <?= Csrf::field() ?>
      <div id="faqList" class="d-flex flex-column gap-3">
        <?php foreach ($faqRows as $idx => $faq): ?>
          <div class="border rounded p-3 bg-light-subtle faq-row" data-faq-row>
            <div class="d-flex justify-content-between align-items-center mb-2">
              <span class="small fw-bold text-primary" data-faq-num>FAQ #<?= $idx + 1 ?></span>
              <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2" data-faq-remove title="Remove FAQ"><i class="bi bi-trash"></i></button>
            </div>
            <div class="mb-2">
              <label class="form-label small fw-semibold mb-1">Question <span class="text-danger">*</span></label>
              <input type="text" name="questions[]" value="<?= e($faq['question'] ?? '') ?>" class="form-control form-control-sm" placeholder="Enter question...">
            </div>
            <div>
              <label class="form-label small fw-semibold mb-1">Answer <span class="text-danger">*</span></label>
              <textarea name="answers[]" rows="3" class="form-control form-control-sm" placeholder="Enter detailed answer..."><?= e($faq['answer'] ?? '') ?></textarea>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="mt-3 d-flex flex-wrap gap-2">
        <button type="button" class="btn btn-sm btn-outline-success fw-semibold" id="addFaqBtn"><i class="bi bi-plus-lg me-1"></i>Add FAQ</button>
        <button type="submit" class="btn btn-sm btn-primary px-4 fw-semibold"><i class="bi bi-check2-circle me-1"></i>Save FAQs</button>
        <a href="<?= e(url('admin/m/' . $resourceKey)) ?>" class="btn btn-sm btn-info text-white px-4 fw-semibold">View Data</a>
      </div>
    </form>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const list = document.getElementById('faqList');
  const addBtn = document.getElementById('addFaqBtn');
  if (!list || !addBtn) return;

  const renumber = () => {
    list.querySelectorAll('[data-faq-num]').forEach((el, i) => {
      el.textContent = 'FAQ #' + (i + 1);
    });
  };

  list.addEventListener('click', (e) => {
    const rm = e.target.closest('[data-faq-remove]');
    if (!rm) return;
    rm.closest('[data-faq-row]')?.remove();
    renumber();
  });

  addBtn.addEventListener('click', () => {
    const row = document.createElement('div');
    row.className = 'border rounded p-3 bg-light-subtle faq-row';
    row.setAttribute('data-faq-row', '');
    row.innerHTML = `
      <div class="d-flex justify-content-between align-items-center mb-2">
        <span class="small fw-bold text-primary" data-faq-num>FAQ</span>
        <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2" data-faq-remove title="Remove FAQ"><i class="bi bi-trash"></i></button>
      </div>
      <div class="mb-2">
        <label class="form-label small fw-semibold mb-1">Question <span class="text-danger">*</span></label>
        <input type="text" name="questions[]" class="form-control form-control-sm" placeholder="Enter question...">
      </div>
      <div>
        <label class="form-label small fw-semibold mb-1">Answer <span class="text-danger">*</span></label>
        <textarea name="answers[]" rows="3" class="form-control form-control-sm" placeholder="Enter detailed answer..."></textarea>
      </div>`;
    list.appendChild(row);
    renumber();
    row.querySelector('input')?.focus();
  });

  if (list.querySelectorAll('[data-faq-row]').length === 0) {
    addBtn.click();
  }
});
</script>
