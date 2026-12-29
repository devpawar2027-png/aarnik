<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Cache;
use App\Core\Csrf;
use App\Core\Database;
use App\Core\Session;
use App\Core\View;
use App\Services\AdminResources;
use App\Services\Auth;
use App\Services\Uploader;

final class AdminCrudController
{
    private function resolve(string $key): array
    {
        if (!Auth::check()) {
            redirect('admin/login');
        }
        $meta = AdminResources::get($key);
        if (!$meta) {
            http_response_code(404);
            View::render('errors/404', ['pageTitle' => 'Module Not Found'], 'layouts/admin');
            exit;
        }
        if (!Auth::can($meta['permission'])) {
            http_response_code(403);
            View::render('admin/forbidden', ['heading' => 'Access Denied', 'activeNav' => $key], 'layouts/admin');
            exit;
        }
        return $meta;
    }

    private function buildFilters(array $meta): array
    {
        $q = trim((string) ($_GET['q'] ?? ''));
        $statusFilter = trim((string) ($_GET['status'] ?? ''));
        $dateFrom = trim((string) ($_GET['date_from'] ?? ''));
        $dateTo = trim((string) ($_GET['date_to'] ?? ''));
        $sort = ($_GET['sort'] ?? 'newest') === 'oldest' ? 'oldest' : 'newest';

        $where = [];
        $params = [];
        if (!empty($meta['fixed_where'])) {
            $where[] = '(' . $meta['fixed_where'] . ')';
        }
        if ($q !== '' && !empty($meta['search_fields'])) {
            $likes = array_map(fn($f) => "`{$f}` LIKE ?", $meta['search_fields']);
            $where[] = '(' . implode(' OR ', $likes) . ')';
            foreach ($meta['search_fields'] as $_) {
                $params[] = "%{$q}%";
            }
        }
        if ($statusFilter !== '' && (isset($meta['fields']['status']) || !empty($meta['status_options']))) {
            $where[] = '`status` = ?';
            $params[] = $statusFilter;
        }
        if (!empty($meta['date_filter'])) {
            if ($dateFrom !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFrom)) {
                $where[] = 'DATE(`created_at`) >= ?';
                $params[] = $dateFrom;
            }
            if ($dateTo !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateTo)) {
                $where[] = 'DATE(`created_at`) <= ?';
                $params[] = $dateTo;
            }
        }
        $sortDir = strtoupper((string) ($_GET['sort_dir'] ?? '')) === 'ASC' ? 'ASC' : (strtoupper((string) ($_GET['sort_dir'] ?? '')) === 'DESC' ? 'DESC' : (($_GET['sort'] ?? 'newest') === 'oldest' ? 'ASC' : ''));
        $sortBy = (string) ($_GET['sort_by'] ?? '');
        $allowedSortCols = array_unique(array_merge(['id', 'sort_order', 'created_at', 'name', 'title', 'full_name', 'email', 'status'], array_keys($meta['list_columns'] ?? [])));
        if ($sortBy !== '' && !in_array($sortBy, $allowedSortCols, true)) {
            $sortBy = '';
        }
        $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';
        if ($sortBy !== '') {
            $dir = $sortDir !== '' ? $sortDir : 'ASC';
            $orderBy = "`{$sortBy}` {$dir}";
        } else {
            $orderBy = $meta['order_by'] ?? 'id DESC';
            $sortDir = str_contains(strtoupper($orderBy), 'ASC') ? 'ASC' : 'DESC';
            $sortBy = str_contains($orderBy, 'sort_order') ? 'sort_order' : 'id';
        }

        return [
            'q' => $q,
            'statusFilter' => $statusFilter,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'sort' => $sort,
            'sortBy' => $sortBy,
            'sortDir' => $sortDir,
            'whereSql' => $whereSql,
            'params' => $params,
            'orderBy' => $orderBy,
        ];
    }

    public function index(string $key): void
    {
        $meta = $this->resolve($key);
        $f = $this->buildFilters($meta);
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $reqPerPage = (int) ($_GET['per_page'] ?? 0);
        $perPage = in_array($reqPerPage, [10, 20, 25, 50, 100], true) ? $reqPerPage : (int) ($meta['per_page'] ?? 15);
        $table = $meta['table'];

        try {
            $total = (int) Database::fetchValue("SELECT COUNT(*) FROM `{$table}` {$f['whereSql']}", $f['params'], 0);
            $offset = ($page - 1) * $perPage;
            $rows = Database::fetchAll("SELECT * FROM `{$table}` {$f['whereSql']} ORDER BY {$f['orderBy']} LIMIT {$perPage} OFFSET {$offset}", $f['params']);
        } catch (\Throwable $e) {
            error_log('[AdminCrud Index Error] ' . $e->getMessage());
            $total = 0;
            $rows = [];
        }

        $faqCounts = [];
        if ($key === 'services' && !empty($rows)) {
            try {
                $ids = array_map(fn($r) => (int) $r['id'], $rows);
                $ph = implode(',', array_fill(0, count($ids), '?'));
                $cntRows = Database::fetchAll("SELECT service_id, COUNT(*) AS cnt FROM service_faqs WHERE service_id IN ({$ph}) GROUP BY service_id", $ids);
                foreach ($cntRows as $cr) {
                    $faqCounts[(int) $cr['service_id']] = (int) $cr['cnt'];
                }
            } catch (\Throwable $e) {
                $faqCounts = [];
            }
        } elseif ($key === 'internships' && !empty($rows)) {
            foreach ($rows as $r) {
                $raw = $r['faqs_json'] ?? '';
                $arr = is_string($raw) && $raw !== '' ? json_decode($raw, true) : [];
                $faqCounts[(int) $r['id']] = is_array($arr) ? count($arr) : 0;
            }
        }

        View::render('admin/crud_list', [
            'pageTitle' => $meta['title'] . ' | Aarnik Admin',
            'heading' => $meta['title'],
            'activeNav' => $key,
            'resourceKey' => $key,
            'meta' => $meta,
            'rows' => $rows,
            'faqCounts' => $faqCounts,
            'q' => $f['q'],
            'statusFilter' => $f['statusFilter'],
            'dateFrom' => $f['dateFrom'],
            'dateTo' => $f['dateTo'],
            'sort' => $f['sort'],
            'sortBy' => $f['sortBy'],
            'sortDir' => $f['sortDir'],
            'perPage' => $perPage,
            'page' => $page,
            'totalPages' => max(1, (int) ceil($total / $perPage)),
            'total' => $total,
        ], 'layouts/admin');
    }

    public function create(string $key): void
    {
        $meta = $this->resolve($key);
        if (($meta['allow_create'] ?? true) === false) {
            redirect('admin/m/' . $key);
        }
        View::render('admin/crud_form', [
            'pageTitle' => 'Add ' . $meta['title'],
            'heading' => 'Add — ' . $meta['title'],
            'activeNav' => $key,
            'resourceKey' => $key,
            'meta' => $meta,
            'row' => [],
            'relations' => $this->loadRelations($meta),
            'isEdit' => false,
        ], 'layouts/admin');
    }

    public function edit(string $key, int $id): void
    {
        $meta = $this->resolve($key);
        if (($meta['allow_edit'] ?? true) === false) {
            redirect('admin/m/' . $key);
        }
        $row = Database::fetchOne("SELECT * FROM `{$meta['table']}` WHERE id = ?", [$id]);
        if (!$row) {
            Session::flash('error', 'Record not found.');
            redirect('admin/m/' . $key);
        }
        View::render('admin/crud_form', [
            'pageTitle' => 'Edit ' . $meta['title'],
            'heading' => 'Edit — ' . $meta['title'],
            'activeNav' => $key,
            'resourceKey' => $key,
            'meta' => $meta,
            'row' => $row,
            'relations' => $this->loadRelations($meta),
            'isEdit' => true,
        ], 'layouts/admin');
    }

    public function store(string $key): void
    {
        $meta = $this->resolve($key);
        if (!Csrf::verify()) {
            Session::flash('error', 'Invalid CSRF token.');
            redirect('admin/m/' . $key);
        }
        if (($meta['allow_create'] ?? true) === false) {
            redirect('admin/m/' . $key);
        }
        $data = $this->collectData($meta, true);
        if ($data === null) {
            redirect('admin/m/' . $key . '/create');
        }
        try {
            $id = Database::insert($meta['table'], $data);
            Cache::clearAll();
            Auth::log('create', $key, $id, 'Created record in ' . $meta['table']);
            Session::flash('success', 'Record created successfully.');
        } catch (\Throwable $e) {
            error_log('[Admin Create Error] ' . $e->getMessage());
            Session::flash('error', 'Failed to create record. Check for duplicate slugs or invalid fields.');
        }
        redirect('admin/m/' . $key);
    }

    public function update(string $key, int $id): void
    {
        $meta = $this->resolve($key);
        if (!Csrf::verify()) {
            Session::flash('error', 'Invalid CSRF token.');
            redirect('admin/m/' . $key);
        }
        $data = $this->collectData($meta, false);
        if ($data === null) {
            redirect('admin/m/' . $key . '/' . $id . '/edit');
        }
        try {
            Database::update($meta['table'], $data, 'id = ?', [$id]);
            Cache::clearAll();
            Auth::log('update', $key, $id, 'Updated record #' . $id . ' in ' . $meta['table']);
            Session::flash('success', 'Record updated successfully.');
        } catch (\Throwable $e) {
            error_log('[Admin Update Error] ' . $e->getMessage());
            Session::flash('error', 'Failed to update record.');
        }
        redirect('admin/m/' . $key);
    }

    public function delete(string $key, int $id): void
    {
        $meta = $this->resolve($key);
        if (!Csrf::verify()) {
            Session::flash('error', 'Invalid CSRF token.');
            redirect('admin/m/' . $key);
        }
        if (($meta['allow_delete'] ?? true) === false) {
            Session::flash('error', 'Deletion is disabled for this module.');
            redirect('admin/m/' . $key);
        }
        try {
            Database::delete($meta['table'], 'id = ?', [$id]);
            Cache::clearAll();
            Auth::log('delete', $key, $id, 'Deleted record #' . $id . ' from ' . $meta['table']);
            Session::flash('success', 'Record deleted successfully.');
        } catch (\Throwable $e) {
            Session::flash('error', 'Cannot delete record (it may be referenced by other records).');
        }
        redirect('admin/m/' . $key);
    }

    public function faqs(string $key, int $id): void
    {
        if (!in_array($key, ['services', 'internships'], true)) {
            Session::flash('error', 'FAQ management is available for Services and Internships.');
            redirect('admin/m/' . $key);
        }
        $meta = $this->resolve($key);
        $item = Database::fetchOne("SELECT * FROM `{$meta['table']}` WHERE id = ?", [$id]);
        if (!$item) {
            Session::flash('error', 'Record not found.');
            redirect('admin/m/' . $key);
        }

        $faqRows = [];
        if ($key === 'services') {
            try {
                $faqRows = Database::fetchAll('SELECT question, answer, sort_order FROM service_faqs WHERE service_id = ? ORDER BY sort_order ASC, id ASC', [$id]);
            } catch (\Throwable $e) {
                $faqRows = [];
            }
        } else {
            $raw = $item['faqs_json'] ?? '';
            $decoded = is_string($raw) && $raw !== '' ? json_decode($raw, true) : [];
            if (is_array($decoded)) {
                foreach ($decoded as $f) {
                    if (!empty($f['question']) || !empty($f['answer'])) {
                        $faqRows[] = ['question' => (string) ($f['question'] ?? ''), 'answer' => (string) ($f['answer'] ?? '')];
                    }
                }
            }
        }

        View::render('admin/crud_faq', [
            'pageTitle' => 'Manage FAQs | ' . $meta['title'],
            'heading' => 'Manage FAQs — ' . ($item['name'] ?? $item['title'] ?? '#' . $id),
            'activeNav' => $key,
            'resourceKey' => $key,
            'meta' => $meta,
            'item' => $item,
            'faqRows' => $faqRows,
        ], 'layouts/admin');
    }

    public function saveFaqs(string $key, int $id): void
    {
        if (!in_array($key, ['services', 'internships'], true)) {
            redirect('admin/m/' . $key);
        }
        $meta = $this->resolve($key);
        if (!Csrf::verify()) {
            Session::flash('error', 'Invalid CSRF token.');
            redirect('admin/m/' . $key . '/' . $id . '/faq');
        }
        $item = Database::fetchOne("SELECT id FROM `{$meta['table']}` WHERE id = ?", [$id]);
        if (!$item) {
            Session::flash('error', 'Record not found.');
            redirect('admin/m/' . $key);
        }

        $questions = (array) ($_POST['questions'] ?? []);
        $answers = (array) ($_POST['answers'] ?? []);
        $clean = [];
        $count = max(count($questions), count($answers));
        for ($i = 0; $i < $count; $i++) {
            $q = trim((string) ($questions[$i] ?? ''));
            $a = trim((string) ($answers[$i] ?? ''));
            if ($q !== '' && $a !== '') {
                $clean[] = ['question' => $q, 'answer' => $a];
            }
        }

        try {
            if ($key === 'services') {
                Database::delete('service_faqs', 'service_id = ?', [$id]);
                foreach ($clean as $ord => $faq) {
                    Database::insert('service_faqs', [
                        'service_id' => $id,
                        'question' => mb_substr($faq['question'], 0, 300),
                        'answer' => $faq['answer'],
                        'sort_order' => $ord + 1,
                    ]);
                }
            } else {
                Database::update('internships', [
                    'faqs_json' => json_encode($clean, JSON_UNESCAPED_UNICODE),
                ], 'id = ?', [$id]);
            }
            Cache::clearAll();
            Auth::log('faq_update', $key, $id, 'Updated ' . count($clean) . ' FAQs for ' . $key . ' #' . $id);
            Session::flash('success', 'FAQs saved successfully (' . count($clean) . ' items).');
        } catch (\Throwable $e) {
            error_log('[Admin FAQ Save Error] ' . $e->getMessage());
            Session::flash('error', 'Failed to save FAQs.');
        }

        redirect('admin/m/' . $key . '/' . $id . '/faq');
    }

    public function updateStatus(string $key, int $id): void
    {
        $meta = $this->resolve($key);
        if (!Csrf::verify()) {
            Session::flash('error', 'Invalid CSRF token.');
            redirect('admin/m/' . $key);
        }
        $allowed = array_keys($meta['status_options'] ?? ($meta['fields']['status']['options'] ?? []));
        $newStatus = trim((string) ($_POST['status'] ?? ''));
        if ($newStatus === '' || (!empty($allowed) && !in_array($newStatus, $allowed, true))) {
            Session::flash('error', 'Invalid status selected.');
            redirect('admin/m/' . $key);
        }
        try {
            Database::update($meta['table'], ['status' => $newStatus], 'id = ?', [$id]);
            Cache::clearAll();
            Auth::log('status_update', $key, $id, "Changed status of #{$id} to {$newStatus}");
            Session::flash('success', "Status updated to {$newStatus}.");
        } catch (\Throwable $e) {
            error_log('[Admin Status Update Error] ' . $e->getMessage());
            Session::flash('error', 'Failed to update status.');
        }
        $back = (string) ($_POST['return_to'] ?? '');
        if ($back !== '' && str_starts_with($back, 'admin/m/')) {
            redirect($back);
        }
        redirect('admin/m/' . $key);
    }

    public function toggleStatus(string $key, int $id): void
    {
        $meta = $this->resolve($key);
        if (!Csrf::verify()) {
            Session::flash('error', 'Invalid CSRF token.');
            redirect('admin/m/' . $key);
        }
        $opts = array_keys($meta['fields']['status']['options'] ?? []);
        if (count($opts) < 2) {
            redirect('admin/m/' . $key);
        }
        $row = Database::fetchOne("SELECT `status` FROM `{$meta['table']}` WHERE id = ?", [$id]);
        if ($row) {
            $current = (string) ($row['status'] ?? $opts[0]);
            $next = ($current === $opts[0]) ? $opts[1] : $opts[0];
            try {
                Database::update($meta['table'], ['status' => $next], 'id = ?', [$id]);
                Cache::clearAll();
                Auth::log('toggle_status', $key, $id, "Toggled status of #{$id} to {$next}");
                Session::flash('success', "Status updated to {$next}.");
            } catch (\Throwable $e) {
                error_log('[Admin Toggle Status Error] ' . $e->getMessage());
                Session::flash('error', 'Failed to toggle status.');
            }
        }
        $back = (string) ($_POST['return_to'] ?? '');
        redirect($back !== '' && str_starts_with($back, 'admin/m/') ? $back : 'admin/m/' . $key);
    }

    public function updateSequence(string $key, int $id): void
    {
        $meta = $this->resolve($key);
        if (!Csrf::verify()) {
            Session::flash('error', 'Invalid CSRF token.');
            redirect('admin/m/' . $key);
        }
        if (!isset($meta['fields']['sort_order'])) {
            redirect('admin/m/' . $key);
        }
        $seq = max(0, (int) ($_POST['sort_order'] ?? 0));
        try {
            Database::update($meta['table'], ['sort_order' => $seq], 'id = ?', [$id]);
            Cache::clearAll();
            Auth::log('update_sequence', $key, $id, "Updated sequence of #{$id} to {$seq}");
            Session::flash('success', 'Sequence updated.');
        } catch (\Throwable $e) {
            error_log('[Admin Sequence Error] ' . $e->getMessage());
            Session::flash('error', 'Failed to update sequence.');
        }
        $back = (string) ($_POST['return_to'] ?? '');
        redirect($back !== '' && str_starts_with($back, 'admin/m/') ? $back : 'admin/m/' . $key);
    }

    public function exportCsv(string $key): void
    {
        $meta = $this->resolve($key);
        if (empty($meta['export_csv'])) {
            redirect('admin/m/' . $key);
        }
        $f = $this->buildFilters($meta);
        $format = strtolower((string) ($_GET['format'] ?? 'csv'));
        $rows = Database::fetchAll("SELECT * FROM `{$meta['table']}` {$f['whereSql']} ORDER BY {$f['orderBy']}", $f['params']);
        Auth::log('export', $key, null, "Exported {$format} from {$meta['table']}");

        if ($format === 'xls' || $format === 'excel') {
            header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
            header('Content-Disposition: attachment; filename="' . $key . '-' . date('Ymd') . '.xls"');
            if (!empty($rows)) {
                echo "<table border='1'><thead><tr>";
                foreach (array_keys($rows[0]) as $col) {
                    if ($col === 'resume_path') continue;
                    echo '<th>' . e($col) . '</th>';
                }
                echo '</tr></thead><tbody>';
                foreach ($rows as $row) {
                    echo '<tr>';
                    foreach ($row as $col => $val) {
                        if ($col === 'resume_path') continue;
                        echo '<td>' . e((string) ($val ?? '')) . '</td>';
                    }
                    echo '</tr>';
                }
                echo '</tbody></table>';
            }
            exit;
        }

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $key . '-' . date('Ymd') . '.csv"');
        $out = fopen('php://output', 'w');
        if (!empty($rows)) {
            $cols = array_values(array_filter(array_keys($rows[0]), fn($c) => $c !== 'resume_path'));
            fputcsv($out, $cols);
            foreach ($rows as $row) {
                fputcsv($out, array_map(fn($c) => $row[$c] ?? '', $cols));
            }
        }
        fclose($out);
        exit;
    }

    private function collectData(array $meta, bool $isCreate): ?array
    {
        $existingCols = null;
        try {
            $cols = Database::fetchAll("SHOW COLUMNS FROM `{$meta['table']}`");
            $existingCols = array_column($cols, 'Field');
        } catch (\Throwable $e) {
            $existingCols = null;
        }
        $data = [];
        foreach ($meta['fields'] as $name => $cfg) {
            if ($existingCols !== null && !in_array($name, $existingCols, true)) {
                continue;
            }
            if (!empty($cfg['readonly']) && !$isCreate) {
                continue;
            }
            if ($cfg['type'] === 'image') {
                if (!empty($_FILES[$name]['tmp_name'])) {
                    $up = Uploader::uploadImage($_FILES[$name], $cfg['folder'] ?? 'general');
                    if (!$up['ok']) {
                        Session::flash('error', $up['message']);
                        return null;
                    }
                    $data[$name] = $up['path'];
                }
                continue;
            }
            $val = trim((string) ($_POST[$name] ?? ''));
            if ($name === 'slug' && $val === '' && !empty($meta['slug_source'])) {
                $val = slugify((string) ($_POST[$meta['slug_source']] ?? ''));
            }
            if (!empty($cfg['required']) && $val === '') {
                Session::flash('error', $cfg['label'] . ' is required.');
                return null;
            }
            if ($cfg['type'] === 'relation' || $cfg['type'] === 'number') {
                $data[$name] = $val === '' ? ($cfg['type'] === 'number' ? 0 : null) : (int) $val;
            } elseif ($cfg['type'] === 'date') {
                $data[$name] = $val === '' ? null : $val;
            } else {
                $data[$name] = $val;
            }
        }
        return $data;
    }

    private function loadRelations(array $meta): array
    {
        $rels = [];
        foreach ($meta['fields'] as $name => $cfg) {
            if ($cfg['type'] === 'relation') {
                $rels[$name] = Database::fetchAll("SELECT id, `{$cfg['label_col']}` AS label FROM `{$cfg['table']}` ORDER BY `{$cfg['label_col']}`");
            }
        }
        return $rels;
    }
}
