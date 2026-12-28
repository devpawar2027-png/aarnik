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
        if (!Database::isAvailable()) {
            Session::flash('error', 'Database connection is unavailable. Admin write operations are disabled.');
        }

        $stats = [
            'services' => (int) Database::fetchValue('SELECT COUNT(*) FROM services', [], 0),
            'internships' => (int) Database::fetchValue('SELECT COUNT(*) FROM internships', [], 0),
            'products' => (int) Database::fetchValue('SELECT COUNT(*) FROM products', [], 0),
            'portfolio' => (int) Database::fetchValue('SELECT COUNT(*) FROM portfolio_projects', [], 0),
            'blogs' => (int) Database::fetchValue('SELECT COUNT(*) FROM blogs', [], 0),
            'clients' => (int) Database::fetchValue('SELECT COUNT(*) FROM clients', [], 0),
            'apps' => (int) Database::fetchValue('SELECT COUNT(*) FROM company_apps', [], 0),
            'testimonials' => (int) Database::fetchValue('SELECT COUNT(*) FROM testimonials', [], 0),
            'photos' => (int) Database::fetchValue('SELECT COUNT(*) FROM company_gallery', [], 0),
            'team' => (int) Database::fetchValue('SELECT COUNT(*) FROM team_members', [], 0),
            'contact_enquiries' => (int) Database::fetchValue('SELECT COUNT(*) FROM contact_enquiries', [], 0),
            'service_enquiries' => (int) Database::fetchValue('SELECT COUNT(*) FROM service_enquiries', [], 0),
            'internship_apps' => (int) Database::fetchValue('SELECT COUNT(*) FROM internship_applications', [], 0),
            'job_apps' => (int) Database::fetchValue('SELECT COUNT(*) FROM job_applications', [], 0),
            'pending_apps' => (int) Database::fetchValue('SELECT (SELECT COUNT(*) FROM internship_applications WHERE status = "new") + (SELECT COUNT(*) FROM job_applications WHERE status = "new")', [], 0),
        ];

        $months = [];
        $contactSeries = [];
        $internSeries = [];
        $jobSeries = [];
        for ($i = 5; $i >= 0; $i--) {
            $ym = date('Y-m', strtotime("-{$i} months"));
            $months[] = date('M Y', strtotime($ym . '-01'));
            $contactSeries[] = (int) Database::fetchValue('SELECT COUNT(*) FROM contact_enquiries WHERE DATE_FORMAT(created_at, "%Y-%m") = ?', [$ym], 0);
            $internSeries[] = (int) Database::fetchValue('SELECT COUNT(*) FROM internship_applications WHERE DATE_FORMAT(created_at, "%Y-%m") = ?', [$ym], 0);
            $jobSeries[] = (int) Database::fetchValue('SELECT COUNT(*) FROM job_applications WHERE DATE_FORMAT(created_at, "%Y-%m") = ?', [$ym], 0);
        }

        $statusRows = Database::fetchAll(
            'SELECT status, COUNT(*) AS cnt FROM (
                SELECT status FROM internship_applications
                UNION ALL
                SELECT status FROM job_applications
             ) t GROUP BY status'
        );

        $recentEnquiries = Database::fetchAll('SELECT id, full_name, phone, email, enquiry_type, status, created_at FROM contact_enquiries ORDER BY id DESC LIMIT 5');
        $recentInterns = Database::fetchAll('SELECT id, full_name, phone, email, program_name, domain, status, created_at FROM internship_applications ORDER BY id DESC LIMIT 5');
        $recentServiceEnq = Database::fetchAll('SELECT id, full_name, phone, email, service_name, status, created_at FROM service_enquiries ORDER BY id DESC LIMIT 5');
        $recentCareers = Database::fetchAll('SELECT id, full_name, phone, email, job_title, status, created_at FROM job_applications ORDER BY id DESC LIMIT 5');
        $recentQuotes = Database::fetchAll('SELECT id, full_name, company, subject, phone, email, created_at FROM contact_enquiries WHERE enquiry_type = "quote" ORDER BY id DESC LIMIT 5');
        $recentBlogs = Database::fetchAll('SELECT id, title, published_at, created_at, status FROM blogs ORDER BY id DESC LIMIT 5');
        $recentLogs = Database::fetchAll('SELECT admin_name, action, module, description, created_at FROM activity_logs ORDER BY id DESC LIMIT 8');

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
            'recentServiceEnq' => $recentServiceEnq,
            'recentCareers' => $recentCareers,
            'recentQuotes' => $recentQuotes,
            'recentBlogs' => $recentBlogs,
            'recentLogs' => $recentLogs,
        ], 'layouts/admin');
    }

    public function media(): void
    {
        $this->requireAuth('media.manage');
        $files = Database::fetchAll('SELECT * FROM media_files ORDER BY id DESC LIMIT 100');
        View::render('admin/media', [
            'pageTitle' => 'Media Manager | Aarnik Admin',
            'heading' => 'Media Manager',
            'activeNav' => 'media',
            'files' => $files,
        ], 'layouts/admin');
    }

    public function mediaUpload(): void
    {
        $this->requireAuth('media.manage');
        if (!Csrf::verify()) {
            Session::flash('error', 'Invalid CSRF token.');
            redirect('admin/media');
        }
        $folder = (string) ($_POST['folder'] ?? 'general');
        $res = Uploader::uploadImage($_FILES['file'] ?? [], $folder);
        if (!$res['ok']) {
            Session::flash('error', $res['message']);
        } else {
            Auth::log('upload', 'media', null, 'Uploaded ' . $res['stored_name']);
            Session::flash('success', 'Image uploaded successfully.');
        }
        redirect('admin/media');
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
