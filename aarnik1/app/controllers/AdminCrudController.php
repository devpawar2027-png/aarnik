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

    public function index(string $key): void
    {
        $meta = $this->resolve($key);
        $q = trim((string) ($_GET['q'] ?? ''));
        $statusFilter = trim((string) ($_GET['status'] ?? ''));
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 15;

        $where = [];
        $params = [];
        if ($q !== '' && !empty($meta['search_fields'])) {
            $likes = array_map(fn($f) => "`{$f}` LIKE ?", $meta['search_fields']);
            $where[] = '(' . implode(' OR ', $likes) . ')';
            foreach ($meta['search_fields'] as $_) {
                $params[] = "%{$q}%";
            }
        }
        if ($statusFilter !== '' && isset($meta['fields']['status'])) {
            $where[] = '`status` = ?';
            $params[] = $statusFilter;
        }
        $whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';
        $table = $meta['table'];
        $total = (int) Database::fetchValue("SELECT COUNT(*) FROM `{$table}` {$whereSql}", $params, 0);
        $offset = ($page - 1) * $perPage;
        $orderBy = $meta['order_by'] ?? 'id DESC';
        $rows = Database::fetchAll("SELECT * FROM `{$table}` {$whereSql} ORDER BY {$orderBy} LIMIT {$perPage} OFFSET {$offset}", $params);

        View::render('admin/crud_list', [
            'pageTitle' => $meta['title'] . ' | Aarnik Admin',
            'heading' => $meta['title'],
            'activeNav' => $key,
            'resourceKey' => $key,
            'meta' => $meta,
            'rows' => $rows,
            'q' => $q,
            'statusFilter' => $statusFilter,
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
            \App\Services\PublicData::refreshCatalogCache();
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
            \App\Services\PublicData::refreshCatalogCache();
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
            \App\Services\PublicData::refreshCatalogCache();
            Auth::log('delete', $key, $id, 'Deleted record #' . $id . ' from ' . $meta['table']);
            Session::flash('success', 'Record deleted successfully.');
        } catch (\Throwable $e) {
            Session::flash('error', 'Cannot delete record (it may be referenced by other records).');
        }
        redirect('admin/m/' . $key);
    }

    public function exportCsv(string $key): void
    {
        $meta = $this->resolve($key);
        if (empty($meta['export_csv'])) {
            redirect('admin/m/' . $key);
        }
        $rows = Database::fetchAll("SELECT * FROM `{$meta['table']}` ORDER BY id DESC");
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $key . '-' . date('Ymd') . '.csv"');
        $out = fopen('php://output', 'w');
        if (!empty($rows)) {
            fputcsv($out, array_keys($rows[0]));
            foreach ($rows as $row) {
                fputcsv($out, $row);
            }
        }
        fclose($out);
        Auth::log('export', $key, null, 'Exported CSV from ' . $meta['table']);
        exit;
    }

    private function collectData(array $meta, bool $isCreate): ?array
    {
        $data = [];
        foreach ($meta['fields'] as $name => $cfg) {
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
