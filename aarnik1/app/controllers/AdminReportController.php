<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Database;
use App\Core\View;
use App\Services\Auth;

final class AdminReportController
{
    private const VALID_CATEGORIES = ['general', 'internship', 'service', 'quote', 'product', 'training'];

    private function requireAccess(?string $lockedCategory = null): void
    {
        if (!Auth::check()) {
            redirect('admin/login');
        }
        $canEnq = Auth::can('enquiries.manage');
        $canInt = Auth::can('internships.manage');
        if ($lockedCategory !== null && in_array($lockedCategory, ['internship', 'training'], true)) {
            if (!$canInt && !$canEnq) {
                $this->deny();
            }
            return;
        }
        if (!$canEnq && !$canInt) {
            $this->deny();
        }
    }

    private function deny(): never
    {
        http_response_code(403);
        View::render('admin/forbidden', ['heading' => 'Access Denied', 'activeNav' => 'inquiry_reports'], 'layouts/admin');
        exit;
    }

    /**
     * Collect normalized real records from all 6 MySQL inquiry modules (zero duplicate counting).
     */
    private function collectRecords(array $filters): array
    {
        $dbUp = Database::isAvailable();
        $sources = [
            'general' => [
                'label' => 'General Inquiry',
                'edit_base' => 'admin/m/contact_enquiries/',
                'download_type' => null,
                'sql' => "SELECT id, full_name, email, phone, subject AS topic, company AS extra_col, status, created_at, NULL AS resume_path FROM contact_enquiries WHERE enquiry_type != 'quote'",
            ],
            'internship' => [
                'label' => 'Internship Inquiry',
                'edit_base' => 'admin/m/internship_applications/',
                'download_type' => 'internship',
                'sql' => 'SELECT id, full_name, email, phone, domain AS topic, college AS extra_col, status, created_at, resume_path FROM internship_applications',
            ],
            'service' => [
                'label' => 'Service Inquiry',
                'edit_base' => 'admin/m/service_enquiries/',
                'download_type' => null,
                'sql' => 'SELECT id, full_name, email, phone, service_name AS topic, company AS extra_col, status, created_at, NULL AS resume_path FROM service_enquiries',
            ],
            'quote' => [
                'label' => 'Free Quote Inquiry',
                'edit_base' => 'admin/m/free_quote_enquiries/',
                'download_type' => null,
                'sql' => "SELECT id, full_name, email, phone, subject AS topic, company AS extra_col, status, created_at, NULL AS resume_path FROM contact_enquiries WHERE enquiry_type = 'quote'",
            ],
            'product' => [
                'label' => 'Product Inquiry',
                'edit_base' => 'admin/m/product_enquiries/',
                'download_type' => null,
                'sql' => 'SELECT id, full_name, email, phone, product_name AS topic, company AS extra_col, status, created_at, NULL AS resume_path FROM product_enquiries',
            ],
            'training' => [
                'label' => 'Training Inquiry',
                'edit_base' => 'admin/m/training_applications/',
                'download_type' => null,
                'sql' => 'SELECT id, full_name, email, phone, course_name AS topic, preferred_mode AS extra_col, status, created_at, NULL AS resume_path FROM training_applications',
            ],
        ];

        $stats = [
            'total' => 0,
            'genuine' => 0,
            'demo' => 0,
            'general' => 0,
            'internship' => 0,
            'service' => 0,
            'quote' => 0,
            'product' => 0,
            'training' => 0,
            'new' => 0,
            'pending' => 0,
            'converted' => 0,
            'closed' => 0,
        ];
        $dateTotals = [];

        if (!$dbUp) {
            return ['rows' => [], 'stats' => $stats, 'dateTotals' => [], 'dbUp' => false];
        }

        $all = [];
        $qLower = mb_strtolower($filters['q']);
        $idFilter = $filters['inquiry_id'];

        foreach ($sources as $catKey => $meta) {
            try {
                $rows = Database::fetchAll($meta['sql']);
            } catch (\Throwable $e) {
                error_log('[InquiryReport Query Error] ' . $catKey . ': ' . $e->getMessage());
                $rows = [];
            }

            foreach ($rows as $r) {
                $id = (int) ($r['id'] ?? 0);
                $name = (string) ($r['full_name'] ?? '');
                $email = (string) ($r['email'] ?? '');
                $phone = (string) ($r['phone'] ?? '');
                $topic = (string) ($r['topic'] ?? '');
                $extra = (string) ($r['extra_col'] ?? '');
                $status = strtolower((string) ($r['status'] ?? 'new'));
                $createdAt = (string) ($r['created_at'] ?? '');
                $dateOnly = substr($createdAt, 0, 10);
                $isDemo = str_starts_with(trim($name), '[DEMO]') || str_ends_with(strtolower($email), '@example.com');

                // Global stats (non-overlapping across all 6 categories)
                $stats['total']++;
                $stats[$catKey]++;
                if ($isDemo) {
                    $stats['demo']++;
                } else {
                    $stats['genuine']++;
                }
                if ($status === 'new') {
                    $stats['new']++;
                } elseif (in_array($status, ['in_progress', 'under_review', 'pending', 'interview_scheduled'], true)) {
                    $stats['pending']++;
                } elseif (in_array($status, ['selected', 'enrolled', 'converted', 'replied', 'shortlisted'], true)) {
                    $stats['converted']++;
                } elseif (in_array($status, ['closed', 'rejected', 'spam'], true)) {
                    $stats['closed']++;
                }

                // Combined Filters
                if ($filters['category'] !== '' && $filters['category'] !== $catKey) {
                    continue;
                }
                if ($idFilter > 0 && $id !== $idFilter) {
                    continue;
                }
                if ($filters['status'] !== '' && $status !== $filters['status']) {
                    continue;
                }
                if ($filters['source'] === 'genuine' && $isDemo) {
                    continue;
                }
                if ($filters['source'] === 'demo' && !$isDemo) {
                    continue;
                }
                if ($filters['exact_date'] !== '' && $dateOnly !== $filters['exact_date']) {
                    continue;
                }
                if ($filters['date_from'] !== '' && $dateOnly < $filters['date_from']) {
                    continue;
                }
                if ($filters['date_to'] !== '' && $dateOnly > $filters['date_to']) {
                    continue;
                }
                if ($qLower !== '') {
                    $hay = mb_strtolower($id . ' ' . $name . ' ' . $email . ' ' . $phone . ' ' . $topic . ' ' . $extra);
                    if (!str_contains($hay, $qLower)) {
                        continue;
                    }
                }

                if ($dateOnly !== '') {
                    $dateTotals[$dateOnly] = ($dateTotals[$dateOnly] ?? 0) + 1;
                }

                $all[] = [
                    'id' => $id,
                    'category_key' => $catKey,
                    'category_label' => $meta['label'],
                    'name' => $name,
                    'email' => $email,
                    'phone' => $phone,
                    'topic' => $topic,
                    'extra' => $extra,
                    'status' => $status,
                    'is_demo' => $isDemo,
                    'created_at' => $createdAt,
                    'edit_url' => $meta['edit_base'] . $id . '/edit',
                    'download_url' => ($meta['download_type'] && !empty($r['resume_path']))
                        ? ('admin/download/' . $meta['download_type'] . '/' . $id)
                        : null,
                ];
            }
        }

        usort($all, static function (array $a, array $b) use ($filters): int {
            $cmp = strcmp($a['created_at'], $b['created_at']);
            if ($cmp === 0) {
                $cmp = $a['id'] <=> $b['id'];
            }
            return $filters['sort'] === 'oldest' ? $cmp : -$cmp;
        });

        krsort($dateTotals);
        return ['rows' => $all, 'stats' => $stats, 'dateTotals' => $dateTotals, 'dbUp' => true];
    }

    private function readFilters(?string $lockedCategory = null): array
    {
        $cat = $lockedCategory !== null ? $lockedCategory : (string) ($_GET['category'] ?? '');
        if ($cat !== '' && !in_array($cat, self::VALID_CATEGORIES, true)) {
            $cat = '';
        }
        $exactDate = trim((string) ($_GET['exact_date'] ?? ''));
        if ($exactDate !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $exactDate)) {
            $exactDate = '';
        }
        $dateFrom = trim((string) ($_GET['date_from'] ?? ''));
        if ($dateFrom !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFrom)) {
            $dateFrom = '';
        }
        $dateTo = trim((string) ($_GET['date_to'] ?? ''));
        if ($dateTo !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateTo)) {
            $dateTo = '';
        }
        $source = (string) ($_GET['source'] ?? 'all');
        if (!in_array($source, ['all', 'genuine', 'demo'], true)) {
            $source = 'all';
        }
        $perPage = (int) ($_GET['per_page'] ?? 10);
        if (!in_array($perPage, [10, 25, 50, 100], true)) {
            $perPage = 10;
        }
        return [
            'category' => $cat,
            'locked_category' => $lockedCategory,
            'inquiry_id' => max(0, (int) ($_GET['inquiry_id'] ?? 0)),
            'status' => strtolower(trim((string) ($_GET['status'] ?? ''))),
            'exact_date' => $exactDate,
            'date_from' => $dateFrom,
            'date_to' => $dateTo,
            'q' => trim((string) ($_GET['q'] ?? '')),
            'source' => $source,
            'sort' => ($_GET['sort'] ?? 'newest') === 'oldest' ? 'oldest' : 'newest',
            'per_page' => $perPage,
        ];
    }

    public function inquiry(): void
    {
        $this->renderReport(null);
    }

    public function categoryReport(string $category): void
    {
        $category = strtolower(trim($category));
        if (!in_array($category, self::VALID_CATEGORIES, true)) {
            http_response_code(404);
            View::render('errors/404', ['pageTitle' => 'Report Not Found'], 'layouts/admin');
            return;
        }
        $this->renderReport($category);
    }

    private function renderReport(?string $lockedCategory): void
    {
        $this->requireAccess($lockedCategory);
        $filters = $this->readFilters($lockedCategory);
        $data = $this->collectRecords($filters);
        $filtered = $data['rows'];
        $totalFiltered = count($filtered);
        $perPage = $filters['per_page'];
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $totalPages = max(1, (int) ceil($totalFiltered / $perPage));
        $page = min($page, $totalPages);
        $rows = array_slice($filtered, ($page - 1) * $perPage, $perPage);

        $titles = [
            '' => 'All Inquiries — Consolidated Report',
            'general' => 'General Inquiry Report',
            'internship' => 'Internship Inquiry Report',
            'service' => 'Service Inquiry Report',
            'quote' => 'Free Quote Inquiry Report',
            'product' => 'Product Inquiry Report',
            'training' => 'Training Inquiry Report',
        ];
        $heading = $titles[$lockedCategory ?? ''] ?? 'Inquiry Reports';

        View::render('admin/inquiry_report', [
            'pageTitle' => $heading . ' | Aarnik Admin',
            'heading' => $heading,
            'activeNav' => 'inquiry_reports',
            'lockedCategory' => $lockedCategory,
            'filters' => $filters,
            'stats' => $data['stats'],
            'dateTotals' => $data['dateTotals'],
            'dbUp' => $data['dbUp'],
            'rows' => $rows,
            'totalFiltered' => $totalFiltered,
            'page' => $page,
            'totalPages' => $totalPages,
        ], 'layouts/admin');
    }

    public function export(): void
    {
        $locked = isset($_GET['locked_category']) && in_array((string) $_GET['locked_category'], self::VALID_CATEGORIES, true)
            ? (string) $_GET['locked_category']
            : null;
        $this->requireAccess($locked);
        $filters = $this->readFilters($locked);
        $format = strtolower((string) ($_GET['format'] ?? 'csv'));
        $data = $this->collectRecords($filters);
        $rows = $data['rows'];

        $label = $filters['category'] !== '' ? $filters['category'] : 'all';
        Auth::log('export', 'inquiry_reports', null, "Exported " . count($rows) . " {$label} inquiry report rows ({$format}).");

        if ($format === 'xls' || $format === 'excel') {
            header('Content-Type: application/vnd.ms-excel; charset=UTF-8');
            header('Content-Disposition: attachment; filename="inquiry-report-' . $label . '-' . date('Ymd-His') . '.xls"');
            echo "<table border='1'><thead><tr><th>ID</th><th>Category</th><th>Type</th><th>Name</th><th>Email</th><th>Mobile</th><th>Subject / Topic</th><th>Details</th><th>Date</th><th>Status</th></tr></thead><tbody>";
            foreach ($rows as $r) {
                echo '<tr>'
                    . '<td>' . (int) $r['id'] . '</td>'
                    . '<td>' . e($r['category_label']) . '</td>'
                    . '<td>' . ($r['is_demo'] ? 'DEMO' : 'Genuine') . '</td>'
                    . '<td>' . e($r['name']) . '</td>'
                    . '<td>' . e($r['email']) . '</td>'
                    . '<td>' . e($r['phone']) . '</td>'
                    . '<td>' . e($r['topic']) . '</td>'
                    . '<td>' . e($r['extra']) . '</td>'
                    . '<td>' . e($r['created_at']) . '</td>'
                    . '<td>' . e($r['status']) . '</td>'
                    . '</tr>';
            }
            echo '</tbody></table>';
            exit;
        }

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="inquiry-report-' . $label . '-' . date('Ymd-His') . '.csv"');
        $out = fopen('php://output', 'w');
        fputcsv($out, ['ID', 'Category', 'Record Type', 'Name', 'Email', 'Mobile', 'Subject / Service / Product / Course', 'Company / College / Mode', 'Submission Date', 'Status']);
        foreach ($rows as $r) {
            fputcsv($out, [
                $r['id'],
                $r['category_label'],
                $r['is_demo'] ? 'DEMO' : 'Genuine',
                $r['name'],
                $r['email'],
                $r['phone'],
                $r['topic'],
                $r['extra'],
                $r['created_at'],
                $r['status'],
            ]);
        }
        fclose($out);
        exit;
    }
}
