<?php
use App\Core\Csrf;

$seoKeys = ['slug', 'meta_title', 'meta_author', 'meta_keywords', 'meta_description'];
$plainTextareas = [
    'short_description', 'excerpt', 'internal_notes', 'message', 'cover_letter',
    'answer', 'setting_value', 'script_code', 'notes', 'caption', 'quote',
];
$metaFields = [];
$basicFields = [];
$sectionFields = [];
$isInquiryForm = !empty($meta['date_filter']);

foreach ($meta['fields'] as $name => $cfg) {
    if (in_array($name, $seoKeys, true)) {
        $metaFields[$name] = $cfg;
    } elseif (!$isInquiryForm && $cfg['type'] === 'textarea' && empty($cfg['readonly']) && !in_array($name, $plainTextareas, true)) {
        $sectionFields[$name] = $cfg;
    } else {
        $basicFields[$name] = $cfg;
    }
}

$useTabs = count($sectionFields) > 0;
$hasMetaBlock = count($metaFields) > 0;
$actionUrl = url($isEdit ? 'admin/m/' . $resourceKey . '/' . (int) $row['id'] . '/update' : 'admin/m/' . $resourceKey . '/store');
$listUrl = url('admin/m/' . $resourceKey);

$renderField = static function (string $name, array $cfg, array $row, array $meta, array $relations, bool $isEdit, bool $hideLabel = false): void {
    $val = $row[$name] ?? ($cfg['default'] ?? '');
    $ro = !empty($cfg['readonly']) && $isEdit ? 'readonly disabled' : '';
    $req = !empty($cfg['required']) && empty($cfg['readonly']) && $name !== 'slug' ? 'required' : '';
    $isSlugSrc = !empty($meta['slug_source']) && $meta['slug_source'] === $name ? 'data-slug-source' : '';
    $isSlugTgt = $name === 'slug' ? 'data-slug-target' : '';
    $counterMax = ($name === 'meta_title') ? 60 : (($name === 'meta_description') ? 160 : 0);
    $label = ($name === 'slug') ? 'SEO URL' : $cfg['label'];
    ?>
    <?php if (!$hideLabel): ?>
      <label class="form-label small fw-semibold mb-1"><?= e($label) ?><?= $req ? ' <span class="text-danger">*</span>' : '' ?></label>
    <?php endif; ?>
    <?php if ($cfg['type'] === 'textarea'): ?>
      <?php if (!empty($cfg['richtext'])): ?>
        <div class="rt-editor border rounded overflow-hidden" data-rt-wrapper>
          <div class="rt-toolbar bg-light border-bottom px-2 py-1 d-flex flex-wrap align-items-center gap-1">
            <button type="button" class="btn btn-sm btn-light border py-0 px-2" data-rt-cmd="bold" title="Bold"><strong>B</strong></button>
            <button type="button" class="btn btn-sm btn-light border py-0 px-2" data-rt-cmd="underline" title="Underline"><u>U</u></button>
            <button type="button" class="btn btn-sm btn-light border py-0 px-2" data-rt-cmd="italic" title="Italic"><em>I</em></button>
            <button type="button" class="btn btn-sm btn-light border py-0 px-2" data-rt-cmd="removeFormat" title="Clear formatting"><i class="bi bi-eraser"></i></button>
            <span class="vr mx-1"></span>
            <label class="btn btn-sm btn-light border py-0 px-2 mb-0 d-inline-flex align-items-center gap-1" title="Text color">
              <span class="fw-bold" style="text-decoration:underline 2px #facc15;">A</span>
              <input type="color" class="border-0 p-0 bg-transparent" style="width:14px;height:14px;cursor:pointer;" data-rt-color value="#1e293b">
            </label>
            <span class="vr mx-1"></span>
            <button type="button" class="btn btn-sm btn-light border py-0 px-2" data-rt-cmd="insertUnorderedList" title="Bullet list"><i class="bi bi-list-ul"></i></button>
            <button type="button" class="btn btn-sm btn-light border py-0 px-2" data-rt-cmd="insertOrderedList" title="Numbered list"><i class="bi bi-list-ol"></i></button>
            <button type="button" class="btn btn-sm btn-light border py-0 px-2" data-rt-cmd="justifyLeft" title="Align left"><i class="bi bi-text-left"></i></button>
            <button type="button" class="btn btn-sm btn-light border py-0 px-2" data-rt-cmd="justifyCenter" title="Align center"><i class="bi bi-text-center"></i></button>
            <button type="button" class="btn btn-sm btn-light border py-0 px-2" data-rt-cmd="justifyRight" title="Align right"><i class="bi bi-text-right"></i></button>
            <span class="vr mx-1"></span>
            <button type="button" class="btn btn-sm btn-light border py-0 px-2" data-rt-action="link" title="Insert link"><i class="bi bi-link-45deg"></i></button>
            <button type="button" class="btn btn-sm btn-light border py-0 px-2" data-rt-action="table" title="Insert table"><i class="bi bi-table"></i></button>
            <span class="vr mx-1"></span>
            <button type="button" class="btn btn-sm btn-light border py-0 px-2" data-rt-action="fullscreen" title="Fullscreen"><i class="bi bi-arrows-fullscreen"></i></button>
            <button type="button" class="btn btn-sm btn-light border py-0 px-2" data-rt-action="code" title="HTML code view"><code>&lt;/&gt;</code></button>
          </div>
          <div class="rt-surface p-3 bg-white" contenteditable="true" style="min-height:220px;max-height:460px;overflow-y:auto;outline:none;font-size:.9rem;line-height:1.55;" data-rt-surface><?= (string) $val ?></div>
          <textarea name="<?= e($name) ?>" class="form-control form-control-sm border-0 rounded-0 font-monospace d-none" rows="<?= (int) ($cfg['rows'] ?? 10) ?>" <?= $req ?> <?= $ro ?> data-rt-source><?= e($val) ?></textarea>
        </div>
      <?php else: ?>
        <textarea name="<?= e($name) ?>" class="form-control form-control-sm" rows="<?= (int) ($cfg['rows'] ?? 4) ?>" <?= $req ?> <?= $ro ?> <?= $counterMax > 0 ? 'data-char-max="' . $counterMax . '"' : '' ?>><?= e($val) ?></textarea>
      <?php endif; ?>
    <?php elseif ($cfg['type'] === 'select'): ?>
      <select name="<?= e($name) ?>" class="form-select form-select-sm" <?= $req ?>>
        <?php foreach ($cfg['options'] as $ov => $ol): ?>
          <option value="<?= e($ov) ?>" <?= (string) $val === (string) $ov ? 'selected' : '' ?>><?= e($ol) ?></option>
        <?php endforeach; ?>
      </select>
    <?php elseif ($cfg['type'] === 'relation'): ?>
      <select name="<?= e($name) ?>" class="form-select form-select-sm" <?= $req ?>>
        <option value="">-- Select --</option>
        <?php foreach ($relations[$name] ?? [] as $rel): ?>
          <option value="<?= (int) $rel['id'] ?>" <?= (string) $val === (string) $rel['id'] ? 'selected' : '' ?>><?= e($rel['label']) ?></option>
        <?php endforeach; ?>
      </select>
    <?php elseif ($cfg['type'] === 'image'): ?>
      <input type="file" name="<?= e($name) ?>" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.webp,.gif,image/jpeg,image/png,image/webp,image/gif" data-image-only>
      <div class="small text-danger d-none mt-1" data-image-only-err>Only JPG, JPEG, PNG, WebP, and GIF image files are allowed.</div>
      <?php if (!empty($cfg['size_hint'])): ?>
        <div class="small mt-1">Size : <strong class="text-danger"><?= e($cfg['size_hint']) ?></strong></div>
      <?php endif; ?>
      <?php if (!empty($val)): ?>
        <img src="<?= e(upload_url((string) $val)) ?>" alt="Current" class="mt-2 rounded border" style="max-height:64px;">
      <?php endif; ?>
    <?php else: ?>
      <input type="<?= e($cfg['type']) ?>" name="<?= e($name) ?>" value="<?= e($val) ?>" class="form-control form-control-sm" <?= $req ?> <?= $ro ?> <?= $isSlugSrc ?> <?= $isSlugTgt ?> <?= $counterMax > 0 ? 'data-char-max="' . $counterMax . '"' : '' ?>>
    <?php endif; ?>
    <?php if ($counterMax > 0): ?>
      <div class="small text-danger mt-1" data-char-count="<?= e($name) ?>">Word Count : <?= mb_strlen((string) $val) ?>/<?= $counterMax ?></div>
    <?php endif;
};
?>

<div class="panel-card card border-0">
  <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
    <span class="fw-bold"><?= $isEdit ? 'Edit ' . e($meta['title']) : 'Add ' . e($meta['title']) ?></span>
    <a href="<?= e($listUrl) ?>" class="btn btn-sm btn-info text-white fw-semibold"><i class="bi bi-eye me-1"></i>View Data</a>
  </div>

  <div class="card-body">
    <form method="POST" action="<?= e($actionUrl) ?>" enctype="multipart/form-data">
      <?= Csrf::field() ?>

      <?php if ($hasMetaBlock): ?>
        <div class="mb-3">
          <button type="button" class="btn btn-sm btn-info text-white fw-semibold px-2 py-1 mb-2" data-meta-toggle aria-expanded="false" aria-controls="metaDetailsPanel">
            <i class="bi bi-eye-slash me-1" data-meta-icon></i>Meta Details
          </button>
          <div id="metaDetailsPanel" class="row g-3 d-none">
            <?php
            $orderedMeta = [];
            foreach (['slug', 'meta_title', 'meta_author', 'meta_keywords', 'meta_description'] as $mk) {
                if (isset($metaFields[$mk])) {
                    $orderedMeta[$mk] = $metaFields[$mk];
                }
            }
            foreach ($orderedMeta as $mName => $mCfg):
              $mCol = ($mName === 'meta_keywords' || $mName === 'meta_description') ? 'col-12' : 'col-md-6 col-lg-4';
            ?>
              <div class="<?= $mCol ?>">
                <?php $renderField($mName, $mCfg, $row, $meta, $relations, $isEdit); ?>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>

      <?php if ($useTabs): ?>
        <ul class="nav nav-tabs mb-3" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="nav-link active fw-semibold small" data-bs-toggle="tab" data-bs-target="#tabBasic" type="button" role="tab">Basic Details</button>
          </li>
          <?php $si = 1; foreach ($sectionFields as $sName => $sCfg): ?>
            <li class="nav-item" role="presentation">
              <button class="nav-link fw-semibold small" data-bs-toggle="tab" data-bs-target="#tabSec<?= $si ?>" type="button" role="tab" title="<?= e($sCfg['label']) ?>">Section <?= $si ?></button>
            </li>
          <?php $si++; endforeach; ?>
        </ul>

        <div class="tab-content border border-top-0 rounded-bottom p-3 mb-3 bg-white" style="margin-top:-17px;">
          <div class="tab-pane fade show active" id="tabBasic" role="tabpanel">
            <div class="row g-3">
              <?php foreach ($basicFields as $bName => $bCfg):
                $bCol = ($bCfg['type'] === 'textarea') ? 'col-12' : 'col-md-6 col-lg-3';
              ?>
                <div class="<?= $bCol ?>">
                  <?php $renderField($bName, $bCfg, $row, $meta, $relations, $isEdit); ?>
                </div>
              <?php endforeach; ?>
            </div>
          </div>

          <?php $si = 1; foreach ($sectionFields as $sName => $sCfg): ?>
            <div class="tab-pane fade" id="tabSec<?= $si ?>" role="tabpanel">
              <div class="mb-2 fw-bold small">Section <?= $si ?></div>
              <?php $renderField($sName, array_merge($sCfg, ['rows' => max(8, (int) ($sCfg['rows'] ?? 8)), 'richtext' => true]), $row, $meta, $relations, $isEdit, true); ?>
            </div>
          <?php $si++; endforeach; ?>
        </div>
      <?php else: ?>
        <div class="row g-3 pt-2 border-top">
          <?php foreach ($basicFields as $bName => $bCfg):
            $bCol = ($bCfg['type'] === 'textarea') ? 'col-12' : 'col-md-6 col-lg-4';
          ?>
            <div class="<?= $bCol ?>">
              <?php $renderField($bName, $bCfg, $row, $meta, $relations, $isEdit); ?>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <div class="mt-4 d-flex gap-2">
        <button type="submit" class="btn btn-primary btn-sm px-4 fw-semibold"><?= $isEdit ? 'Update Data' : 'Add Data' ?></button>
        <a href="<?= e($listUrl) ?>" class="btn btn-info btn-sm text-white px-4 fw-semibold">View Data</a>
      </div>
    </form>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
  const metaToggle = document.querySelector('[data-meta-toggle]');
  const metaPanel = document.getElementById('metaDetailsPanel');
  const metaIcon = document.querySelector('[data-meta-icon]');
  if (metaToggle && metaPanel) {
    metaToggle.addEventListener('click', () => {
      const hidden = metaPanel.classList.toggle('d-none');
      metaToggle.setAttribute('aria-expanded', hidden ? 'false' : 'true');
      if (metaIcon) {
        metaIcon.className = hidden ? 'bi bi-eye-slash me-1' : 'bi bi-eye me-1';
      }
    });
  }

  document.querySelectorAll('[data-char-max]').forEach(el => {
    const max = parseInt(el.getAttribute('data-char-max') || '0', 10);
    const name = el.getAttribute('name');
    const out = document.querySelector('[data-char-count="' + name + '"]');
    if (!out || !max) return;
    const update = () => {
      out.textContent = 'Word Count : ' + el.value.length + '/' + max;
    };
    el.addEventListener('input', update);
  });

  document.querySelectorAll('[data-rt-wrapper]').forEach(wrapper => {
    const surface = wrapper.querySelector('[data-rt-surface]');
    const source = wrapper.querySelector('[data-rt-source]');
    if (!surface || !source) return;

    let codeMode = false;
    const syncToSource = () => {
      if (!codeMode) source.value = surface.innerHTML;
    };
    surface.addEventListener('input', syncToSource);

    const form = wrapper.closest('form');
    if (form) form.addEventListener('submit', syncToSource);

    wrapper.querySelectorAll('[data-rt-cmd]').forEach(btn => {
      btn.addEventListener('click', () => {
        if (codeMode) return;
        surface.focus();
        document.execCommand(btn.getAttribute('data-rt-cmd'), false, null);
        syncToSource();
      });
    });

    const colorInput = wrapper.querySelector('[data-rt-color]');
    if (colorInput) {
      colorInput.addEventListener('input', () => {
        if (codeMode) return;
        surface.focus();
        document.execCommand('foreColor', false, colorInput.value);
        syncToSource();
      });
    }

    wrapper.querySelectorAll('[data-rt-action]').forEach(btn => {
      btn.addEventListener('click', () => {
        const act = btn.getAttribute('data-rt-action');
        if (act === 'link' && !codeMode) {
          const href = window.prompt('Enter URL (https://...)');
          if (href) {
            surface.focus();
            document.execCommand('createLink', false, href);
            syncToSource();
          }
        } else if (act === 'table' && !codeMode) {
          surface.focus();
          document.execCommand('insertHTML', false, '<table border="1" style="width:100%;border-collapse:collapse;margin:8px 0;"><tr><th style="padding:6px;">Heading 1</th><th style="padding:6px;">Heading 2</th></tr><tr><td style="padding:6px;">Cell 1</td><td style="padding:6px;">Cell 2</td></tr></table><p><br></p>');
          syncToSource();
        } else if (act === 'code') {
          codeMode = !codeMode;
          if (codeMode) {
            source.value = surface.innerHTML;
            surface.classList.add('d-none');
            source.classList.remove('d-none');
            btn.classList.add('active', 'btn-secondary', 'text-white');
          } else {
            surface.innerHTML = source.value;
            source.classList.add('d-none');
            surface.classList.remove('d-none');
            btn.classList.remove('active', 'btn-secondary', 'text-white');
          }
        } else if (act === 'fullscreen') {
          wrapper.classList.toggle('position-fixed');
          wrapper.classList.toggle('top-0');
          wrapper.classList.toggle('start-0');
          wrapper.classList.toggle('w-100');
          wrapper.classList.toggle('h-100');
          wrapper.classList.toggle('bg-white');
          wrapper.style.zIndex = wrapper.classList.contains('position-fixed') ? '1080' : '';
        }
      });
    });
  });
});
</script>
