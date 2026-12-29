<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Database;
use App\Core\Session;
use App\Core\View;
use App\Services\Auth;
use App\Services\Uploader;

final class AdminDashboardController
{
    private function requireAuth(?string $permission = null): void
    {
        if (!Auth::check()) {
            redirect('admin/login');
        }
        if ($permission !== null && !Auth::can($permission)) {
            http_response_code(403);
            View::render('admin/forbidden', ['heading' => 'Access Denied', 'activeNav' => 'dashboard'], 'layouts/admin');
            exit;
        }
    }

    public function index(): void
    {
        $this->requireAuth('dashboard.view');
        $dbUp = Database::isAvailable();
        if (!$dbUp) {
            Session::flash('error', 'Database connection is unavailable. Admin write operations are disabled.');
        }

        $safeCount = static function (string $sql, array $params = []) use ($dbUp): int {
            if (!$dbUp) {
                return 0;
            }
            try {
                return (int) Database::fetchValue($sql, $params, 0);
            } catch (\Throwable $e) {
                error_log('[AdminDashboard Count Error] ' . $e->getMessage());
                return 0;
            }
        };

        $safeAll = static function (string $sql, array $params = []) use ($dbUp): array {
            if (!$dbUp) {
                return [];
            }
            try {
                return Database::fetchAll($sql, $params);
            } catch (\Throwable $e) {
                error_log('[AdminDashboard Query Error] ' . $e->getMessage());
                return [];
            }
        };

        $stats = [
            'services' => $safeCount('SELECT COUNT(*) FROM services'),
            'internships' => $safeCount('SELECT COUNT(*) FROM internships'),
            'products' => $safeCount('SELECT COUNT(*) FROM products'),
            'portfolio' => $safeCount('SELECT COUNT(*) FROM portfolio_projects'),
            'blogs' => $safeCount('SELECT COUNT(*) FROM blogs'),
            'clients' => $safeCount('SELECT COUNT(*) FROM clients'),
            'team' => $safeCount('SELECT COUNT(*) FROM team_members'),
            'apps' => $safeCount('SELECT COUNT(*) FROM company_apps'),
            'testimonials' => $safeCount('SELECT COUNT(*) FROM testimonials'),
            'photos' => $safeCount('SELECT COUNT(*) FROM company_gallery'),
            'contact_enquiries' => $safeCount('SELECT COUNT(*) FROM contact_enquiries WHERE enquiry_type != "quote"'),
            'free_quotes' => $safeCount('SELECT COUNT(*) FROM contact_enquiries WHERE enquiry_type = "quote"'),
            'service_enquiries' => $safeCount('SELECT COUNT(*) FROM service_enquiries'),
            'product_enquiries' => $safeCount('SELECT COUNT(*) FROM product_enquiries'),
            'internship_apps' => $safeCount('SELECT COUNT(*) FROM internship_applications'),
            'training_apps' => $safeCount('SELECT COUNT(*) FROM training_applications'),
            'job_apps' => $safeCount('SELECT COUNT(*) FROM job_applications'),
            'pending_apps' => $safeCount('SELECT COUNT(*) FROM internship_applications WHERE status = "new"')
                            + $safeCount('SELECT COUNT(*) FROM job_applications WHERE status = "new"')
                            + $safeCount('SELECT COUNT(*) FROM contact_enquiries WHERE status = "new"')
                            + $safeCount('SELECT COUNT(*) FROM service_enquiries WHERE status = "new"')
                            + $safeCount('SELECT COUNT(*) FROM product_enquiries WHERE status = "new"')
                            + $safeCount('SELECT COUNT(*) FROM training_applications WHERE status = "new"'),
        ];
        $stats['total_inquiries'] = $stats['contact_enquiries']
            + $stats['free_quotes']
            + $stats['service_enquiries']
            + $stats['product_enquiries']
            + $stats['internship_apps']
            + $stats['training_apps'];
        $stats['demo_inquiries'] = $safeCount('SELECT COUNT(*) FROM contact_enquiries WHERE full_name LIKE "[DEMO]%"')
            + $safeCount('SELECT COUNT(*) FROM service_enquiries WHERE full_name LIKE "[DEMO]%"')
            + $safeCount('SELECT COUNT(*) FROM product_enquiries WHERE full_name LIKE "[DEMO]%"')
            + $safeCount('SELECT COUNT(*) FROM internship_applications WHERE full_name LIKE "[DEMO]%"')
            + $safeCount('SELECT COUNT(*) FROM training_applications WHERE full_name LIKE "[DEMO]%"');
        $stats['genuine_inquiries'] = max(0, $stats['total_inquiries'] - $stats['demo_inquiries']);

        $months = [];
        $contactSeries = [];
        $internSeries = [];
        $jobSeries = [];
        for ($i = 5; $i >= 0; $i--) {
            $ym = date('Y-m', strtotime("-{$i} months"));
            $months[] = date('M Y', strtotime($ym . '-01'));
            $contactSeries[] = $safeCount('SELECT COUNT(*) FROM contact_enquiries WHERE DATE_FORMAT(created_at, "%Y-%m") = ?', [$ym]);
            $internSeries[] = $safeCount('SELECT COUNT(*) FROM internship_applications WHERE DATE_FORMAT(created_at, "%Y-%m") = ?', [$ym]);
            $jobSeries[] = $safeCount('SELECT COUNT(*) FROM job_applications WHERE DATE_FORMAT(created_at, "%Y-%m") = ?', [$ym]);
        }

        // Merge status counts in PHP to avoid MariaDB/MySQL ENUM UNION collation errors
        $statusMap = [];
        foreach ($safeAll('SELECT status, COUNT(*) AS cnt FROM internship_applications GROUP BY status') as $r) {
            $k = (string) ($r['status'] ?? 'unknown');
            $statusMap[$k] = ($statusMap[$k] ?? 0) + (int) ($r['cnt'] ?? 0);
        }
        foreach ($safeAll('SELECT status, COUNT(*) AS cnt FROM job_applications GROUP BY status') as $r) {
            $k = (string) ($r['status'] ?? 'unknown');
            $statusMap[$k] = ($statusMap[$k] ?? 0) + (int) ($r['cnt'] ?? 0);
        }
        $statusRows = [];
        foreach ($statusMap as $st => $cnt) {
            $statusRows[] = ['status' => $st, 'cnt' => $cnt];
        }

        $recentEnquiries = $safeAll('SELECT id, full_name, email, phone, enquiry_type, status, created_at FROM contact_enquiries ORDER BY id DESC LIMIT 5');
        $recentInterns = $safeAll('SELECT id, full_name, phone, email, program_name, domain, status, created_at FROM internship_applications ORDER BY id DESC LIMIT 5');
        $recentServices = $safeAll('SELECT id, full_name, phone, email, service_name, status, created_at FROM service_enquiries ORDER BY id DESC LIMIT 5');
        $recentCareers = $safeAll('SELECT id, full_name, phone, email, position_title, status, created_at FROM job_applications ORDER BY id DESC LIMIT 5');
        $recentQuotes = $safeAll('SELECT id, company, subject, phone, email, status, created_at FROM contact_enquiries WHERE enquiry_type = "quote" ORDER BY id DESC LIMIT 5');
        $recentBlogs = $safeAll('SELECT id, title, published_at, status, created_at FROM blogs ORDER BY id DESC LIMIT 5');
        $recentLogs = $safeAll('SELECT admin_name, action, module, description, created_at FROM activity_logs ORDER BY id DESC LIMIT 8');
        $lastLoginRows = $safeAll('SELECT full_name, last_login_at, last_login_ip FROM admin_users WHERE last_login_at IS NOT NULL ORDER BY last_login_at DESC LIMIT 1');
        $lastLogin = $lastLoginRows[0] ?? null;

        View::render('admin/dashboard', [
            'pageTitle' => 'Dashboard | Aarnik Admin',
            'heading' => 'Analytics Dashboard',
            'activeNav' => 'dashboard',
            'stats' => $stats,
            'months' => $months,
            'contactSeries' => $contactSeries,
            'internSeries' => $internSeries,
            'jobSeries' => $jobSeries,
            'statusRows' => $statusRows,
            'recentEnquiries' => $recentEnquiries,
            'recentInterns' => $recentInterns,
            'recentServices' => $recentServices,
            'recentCareers' => $recentCareers,
            'recentQuotes' => $recentQuotes,
            'recentBlogs' => $recentBlogs,
            'recentLogs' => $recentLogs,
            'lastLogin' => $lastLogin,
        ], 'layouts/admin');
    }

    private function sanitizeMediaPath(string $raw): string
    {
        $clean = str_replace(['\\', "\0"], ['/', ''], trim($raw));
        $parts = array_filter(explode('/', $clean), fn($p) => $p !== '' && $p !== '.' && $p !== '..');
        return implode('/', array_map(fn($p) => preg_replace('/[^a-zA-Z0-9._-]/', '', $p), $parts));
    }

    private function resolveUploadsDir(string $relPath): array
    {
        $root = PUBLIC_PATH . '/uploads';
        if (!is_dir($root)) {
            @mkdir($root, 0755, true);
        }
        $realRoot = realpath($root) ?: $root;
        $safeRel = $this->sanitizeMediaPath($relPath);
        $target = $safeRel === '' ? $realRoot : $realRoot . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $safeRel);
        $realTarget = realpath($target);
        if ($realTarget === false || !is_dir($realTarget) || !str_starts_with($realTarget, $realRoot)) {
            return ['root' => $realRoot, 'dir' => $realRoot, 'rel' => ''];
        }
        return ['root' => $realRoot, 'dir' => $realTarget, 'rel' => $safeRel];
    }

    public function media(): void
    {
        $this->requireAuth('media.manage');
        $ctx = $this->resolveUploadsDir((string) ($_GET['path'] ?? ''));
        $search = mb_strtolower(trim((string) ($_GET['q'] ?? '')));
        $sort = (string) ($_GET['sort'] ?? 'name_asc');
        $filter = (string) ($_GET['filter'] ?? 'all');

        $folders = [];
        $files = [];
        $entries = @scandir($ctx['dir']) ?: [];
        foreach ($entries as $name) {
            if ($name === '.' || $name === '..' || $name === '.htaccess' || $name === 'index.php' || $name === 'index.html') {
                continue;
            }
            $full = $ctx['dir'] . DIRECTORY_SEPARATOR . $name;
            $itemRel = $ctx['rel'] === '' ? $name : $ctx['rel'] . '/' . $name;
            if ($search !== '' && !str_contains(mb_strtolower($name), $search)) {
                continue;
            }
            $mtime = (int) (@filemtime($full) ?: time());
            if (is_dir($full)) {
                if ($filter === 'images') {
                    continue;
                }
                $folders[] = [
                    'name' => $name,
                    'rel' => $itemRel,
                    'mtime' => $mtime,
                    'size' => 0,
                    'type' => 'folder',
                ];
            } elseif (is_file($full)) {
                if ($filter === 'folders') {
                    continue;
                }
                $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
                $isImg = in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg', 'ico'], true);
                if ($filter === 'images' && !$isImg) {
                    continue;
                }
                $files[] = [
                    'name' => $name,
                    'rel' => $itemRel,
                    'mtime' => $mtime,
                    'size' => (int) (@filesize($full) ?: 0),
                    'ext' => $ext,
                    'is_image' => $isImg,
                    'url' => upload_url('uploads/' . $itemRel),
                    'type' => 'file',
                ];
            }
        }

        $sorter = static function (array &$arr, string $mode): void {
            usort($arr, static function (array $a, array $b) use ($mode): int {
                return match ($mode) {
                    'name_desc' => strcasecmp($b['name'], $a['name']),
                    'newest' => $b['mtime'] <=> $a['mtime'],
                    'oldest' => $a['mtime'] <=> $b['mtime'],
                    'size_desc' => $b['size'] <=> $a['size'],
                    default => strcasecmp($a['name'], $b['name']),
                };
            });
        };
        $sorter($folders, $sort);
        $sorter($files, $sort);

        View::render('admin/media', [
            'pageTitle' => 'Uploads Directory | Aarnik Admin',
            'heading' => 'Uploads Directory',
            'activeNav' => 'media',
            'currentPath' => $ctx['rel'],
            'folders' => $folders,
            'files' => $files,
            'search' => (string) ($_GET['q'] ?? ''),
            'sort' => $sort,
            'filter' => $filter,
        ], 'layouts/admin');
    }

    public function mediaCreateFolder(): void
    {
        $this->requireAuth('media.manage');
        if (!Csrf::verify()) {
            Session::flash('error', 'Invalid CSRF token.');
            redirect('admin/media');
        }
        $ctx = $this->resolveUploadsDir((string) ($_POST['path'] ?? ''));
        $name = preg_replace('/[^a-zA-Z0-9_-]/', '-', trim((string) ($_POST['folder_name'] ?? '')));
        $name = trim((string) $name, '-');
        if ($name === '') {
            Session::flash('error', 'Please enter a valid folder name.');
        } else {
            $newDir = $ctx['dir'] . DIRECTORY_SEPARATOR . $name;
            if (is_dir($newDir)) {
                Session::flash('error', "Folder '{$name}' already exists.");
            } elseif (@mkdir($newDir, 0755, true)) {
                Auth::log('create_folder', 'media', null, 'Created folder ' . ($ctx['rel'] !== '' ? $ctx['rel'] . '/' : '') . $name);
                Session::flash('success', "Folder '{$name}' created successfully.");
            } else {
                Session::flash('error', 'Unable to create folder. Check directory permissions.');
            }
        }
        redirect('admin/media' . ($ctx['rel'] !== '' ? '?path=' . rawurlencode($ctx['rel']) : ''));
    }

    public function mediaUpload(): void
    {
        $this->requireAuth('media.manage');
        if (!Csrf::verify()) {
            Session::flash('error', 'Invalid CSRF token.');
            redirect('admin/media');
        }
        $ctx = $this->resolveUploadsDir((string) ($_POST['path'] ?? $_POST['folder'] ?? ''));
        $folder = $ctx['rel'] !== '' ? $ctx['rel'] : 'general';
        $res = Uploader::uploadImage($_FILES['file'] ?? [], $folder);
        if (!$res['ok']) {
            Session::flash('error', $res['message']);
        } else {
            Auth::log('upload', 'media', null, 'Uploaded ' . $res['stored_name']);
            Session::flash('success', 'Image uploaded successfully.');
        }
        redirect('admin/media' . ($ctx['rel'] !== '' ? '?path=' . rawurlencode($ctx['rel']) : ''));
    }

    public function mediaDeleteItem(): void
    {
        $this->requireAuth('media.manage');
        if (!Csrf::verify()) {
            Session::flash('error', 'Invalid CSRF token.');
            redirect('admin/media');
        }
        $parent = $this->sanitizeMediaPath((string) ($_POST['current_path'] ?? ''));
        $itemRel = $this->sanitizeMediaPath((string) ($_POST['item_path'] ?? ''));
        $root = realpath(PUBLIC_PATH . '/uploads');
        if ($root && $itemRel !== '') {
            $full = realpath($root . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $itemRel));
            if ($full && str_starts_with($full, $root . DIRECTORY_SEPARATOR)) {
                if (is_file($full)) {
                    @unlink($full);
                    Database::delete('media_files', 'file_path = ?', ['uploads/' . $itemRel]);
                    Auth::log('delete', 'media', null, 'Deleted file ' . $itemRel);
                    Session::flash('success', 'File deleted successfully.');
                } elseif (is_dir($full)) {
                    $children = array_diff(@scandir($full) ?: [], ['.', '..']);
                    if (!empty($children)) {
                        Session::flash('error', 'Folder is not empty. Delete files inside it first.');
                    } elseif (@rmdir($full)) {
                        Auth::log('delete_folder', 'media', null, 'Deleted folder ' . $itemRel);
                        Session::flash('success', 'Folder deleted successfully.');
                    } else {
                        Session::flash('error', 'Could not delete folder.');
                    }
                }
            }
        }
        redirect('admin/media' . ($parent !== '' ? '?path=' . rawurlencode($parent) : ''));
    }

    public function mediaDelete(int $id): void
    {
        $this->requireAuth('media.manage');
        if (!Csrf::verify()) {
            Session::flash('error', 'Invalid CSRF token.');
            redirect('admin/media');
        }
        $row = Database::fetchOne('SELECT * FROM media_files WHERE id = ?', [$id]);
        if ($row) {
            if ((int) $row['is_private'] === 0 && str_starts_with($row['file_path'], 'uploads/')) {
                $full = PUBLIC_PATH . '/' . $row['file_path'];
                if (is_file($full)) {
                    @unlink($full);
                }
            }
            Database::delete('media_files', 'id = ?', [$id]);
            Auth::log('delete', 'media', $id, 'Deleted media record ' . $row['original_name']);
            Session::flash('success', 'Media item deleted.');
        }
        redirect('admin/media');
    }

    public function downloadPrivate(string $type, int $id): void
    {
        $this->requireAuth($type === 'internship' ? 'internships.manage' : 'careers.manage');
        $table = $type === 'internship' ? 'internship_applications' : 'job_applications';
        $row = Database::fetchOne("SELECT resume_path, full_name FROM {$table} WHERE id = ?", [$id]);
        if (!$row || empty($row['resume_path'])) {
            http_response_code(404);
            echo 'Resume not found.';
            return;
        }
        $fullPath = Uploader::resolvePrivatePath($row['resume_path']);
        if (!$fullPath) {
            http_response_code(404);
            echo 'File unavailable.';
            return;
        }
        $ext = pathinfo($fullPath, PATHINFO_EXTENSION);
        $safeName = slugify($row['full_name']) . '-resume.' . $ext;
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $safeName . '"');
        header('Content-Length: ' . filesize($fullPath));
        readfile($fullPath);
        exit;
    }

    public function users(): void
    {
        $this->requireAuth('users.manage');
        $users = Database::fetchAll('SELECT u.*, r.name AS role_name FROM admin_users u INNER JOIN roles r ON r.id = u.role_id ORDER BY u.id');
        $roles = Database::fetchAll('SELECT * FROM roles WHERE status = "active" ORDER BY id');
        View::render('admin/users', [
            'pageTitle' => 'Admin Users | Aarnik Admin',
            'heading' => 'Admin User Management',
            'activeNav' => 'users',
            'users' => $users,
            'roles' => $roles,
        ], 'layouts/admin');
    }

    public function storeUser(): void
    {
        $this->requireAuth('users.manage');
        if (!Csrf::verify()) {
            Session::flash('error', 'Invalid CSRF token.');
            redirect('admin/users');
        }
        $name = trim((string) ($_POST['full_name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $username = trim((string) ($_POST['username'] ?? ''));
        $roleId = (int) ($_POST['role_id'] ?? 2);
        $password = (string) ($_POST['password'] ?? '');
        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $username === '' || strlen($password) < 8) {
            Session::flash('error', 'Provide valid name, email, username, and password (8+ chars).');
            redirect('admin/users');
        }
        try {
            $id = Database::insert('admin_users', [
                'role_id' => $roleId,
                'full_name' => $name,
                'email' => $email,
                'username' => $username,
                'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                'status' => 'active',
            ]);
            Auth::log('create', 'admin_users', $id, "Created admin user {$email}");
            Session::flash('success', 'Admin user created.');
        } catch (\Throwable $e) {
            Session::flash('error', 'Could not create user (email or username may already exist).');
        }
        redirect('admin/users');
    }

    public function roles(): void
    {
        $this->requireAuth('roles.manage');
        $roles = Database::fetchAll('SELECT * FROM roles ORDER BY id');
        $perms = Database::fetchAll('SELECT * FROM permissions ORDER BY module, id');
        $rolePerms = [];
        foreach (Database::fetchAll('SELECT role_id, permission_id FROM role_permissions') as $rp) {
            $rolePerms[(int) $rp['role_id']][] = (int) $rp['permission_id'];
        }
        View::render('admin/roles', [
            'pageTitle' => 'Roles & Permissions | Aarnik Admin',
            'heading' => 'Role Management',
            'activeNav' => 'roles',
            'roles' => $roles,
            'perms' => $perms,
            'rolePerms' => $rolePerms,
        ], 'layouts/admin');
    }

    public function saveRolePermissions(int $roleId): void
    {
        $this->requireAuth('roles.manage');
        if (!Csrf::verify()) {
            Session::flash('error', 'Invalid CSRF token.');
            redirect('admin/roles');
        }
        $selected = array_map('intval', $_POST['permissions'] ?? []);
        Database::delete('role_permissions', 'role_id = ?', [$roleId]);
        foreach ($selected as $pid) {
            Database::insert('role_permissions', ['role_id' => $roleId, 'permission_id' => $pid]);
        }
        Auth::log('update', 'roles', $roleId, 'Updated role permissions.');
        Session::flash('success', 'Role permissions saved.');
        redirect('admin/roles');
    }
}
