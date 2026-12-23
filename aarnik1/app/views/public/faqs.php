<section class="page-hero">
  <div class="container">
    <h1>Frequently Asked Questions</h1>
    <div class="breadcrumb-pill"><a href="<?= e(url('/')) ?>">Home</a><span class="breadcrumb-dot"></span><span>FAQs</span></div>
  </div>
</section>
<section class="section-pad">
  <div class="container" style="max-width: 900px;">
    <?php if (!empty($faqs)): ?>
      <div class="accordion" id="faqAccordion">
        <?php foreach ($faqs as $idx => $faq): ?>
          <div class="accordion-item mb-2 border rounded overflow-hidden">
            <h2 class="accordion-header">
              <button class="accordion-button fw-semibold <?= $idx > 0 ? 'collapsed' : '' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#faqItem<?= $idx ?>">
                <span class="badge bg-primary-subtle text-primary me-2"><?= e($faq['category'] ?? 'General') ?></span>
                <?= e($faq['question']) ?>
              </button>
            </h2>
            <div id="faqItem<?= $idx ?>" class="accordion-collapse collapse <?= $idx === 0 ? 'show' : '' ?>" data-bs-parent="#faqAccordion">
              <div class="accordion-body text-muted"><?= nl2br(e($faq['answer'])) ?></div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="text-center py-5 text-muted">No FAQs published yet. Manage them in Admin &rarr; FAQs.</div>
    <?php endif; ?>
  </div>
</section>
