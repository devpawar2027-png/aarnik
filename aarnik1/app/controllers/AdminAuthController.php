<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Database;
use App\Core\Session;
use App\Core\View;
use App\Services\Auth;
use App\Services\Mailer;

final class AdminAuthController
{
    public function showLogin(): void
    {
        if (Auth::check()) {
            redirect('admin');
        }
        View::render('admin/login', ['error' => Session::flash('error'), 'success' => Session::flash('success')], null);
    }

    public function login(): void
    {
        if (!Csrf::verify()) {
            Session::flash('error', 'Security token expired. Please try again.');
            redirect('admin/login');
        }
        $identifier = trim((string) ($_POST['identifier'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $remember = !empty($_POST['remember']);

        if ($identifier === '' || $password === '') {
            Session::flash('error', 'Please enter your email/username and password.');
            redirect('admin/login');
        }

        $res = Auth::attempt($identifier, $password, $remember);
        if (!$res['ok']) {
            Session::flash('error', $res['message']);
            redirect('admin/login');
        }
        redirect('admin');
    }

    public function logout(): void
    {
        if (Csrf::verify()) {
            Auth::logout();
        }
        redirect('admin/login');
    }

    public function showForgot(): void
    {
        View::render('admin/forgot_password', [
            'error' => Session::flash('error'),
            'success' => Session::flash('success'),
            'mailReady' => Mailer::isConfigured(),
        ], null);
    }

    public function sendReset(): void
    {
        if (!Csrf::verify()) {
            Session::flash('error', 'Invalid security token.');
            redirect('admin/forgot-password');
        }
        $email = trim((string) ($_POST['email'] ?? ''));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Session::flash('error', 'Please enter a valid email address.');
            redirect('admin/forgot-password');
        }
        if (!Mailer::isConfigured()) {
            Session::flash('error', 'SMTP email delivery is not configured on this server. Configure MAIL_* variables in .env to enable password reset emails.');
            redirect('admin/forgot-password');
        }
        $user = Database::fetchOne('SELECT id, full_name, email FROM admin_users WHERE email = ? AND status = "active" LIMIT 1', [$email]);
        if ($user) {
            $token = bin2hex(random_bytes(32));
            Database::insert('password_reset_tokens', [
                'admin_user_id' => (int) $user['id'],
                'token_hash' => hash('sha256', $token),
                'expires_at' => date('Y-m-d H:i:s', time() + 3600),
            ]);
            $resetUrl = url('admin/reset-password?token=' . urlencode($token));
            Mailer::send($user['email'], 'Aarnik Admin Password Reset', '<p>Click below to reset your password (expires in 1 hour):</p><p><a href="' . e($resetUrl) . '">' . e($resetUrl) . '</a></p>');
        }
        Session::flash('success', 'If that email belongs to an active admin account, a reset link has been sent.');
        redirect('admin/forgot-password');
    }

    public function showReset(): void
    {
        $token = (string) ($_GET['token'] ?? '');
        View::render('admin/reset_password', ['token' => $token, 'error' => Session::flash('error')], null);
    }

    public function resetPassword(): void
    {
        if (!Csrf::verify()) {
            Session::flash('error', 'Invalid CSRF token.');
            redirect('admin/login');
        }
        $token = (string) ($_POST['token'] ?? '');
        $password = (string) ($_POST['password'] ?? '');
        if ($token === '' || strlen($password) < 8) {
            Session::flash('error', 'Password must be at least 8 characters.');
            redirect('admin/reset-password?token=' . urlencode($token));
        }
        $row = Database::fetchOne(
            'SELECT * FROM password_reset_tokens WHERE token_hash = ? AND used_at IS NULL AND expires_at > NOW() LIMIT 1',
            [hash('sha256', $token)]
        );
        if (!$row) {
            Session::flash('error', 'Reset link is invalid or expired.');
            redirect('admin/forgot-password');
        }
        Database::update('admin_users', ['password_hash' => password_hash($password, PASSWORD_DEFAULT)], 'id = ?', [(int) $row['admin_user_id']]);
        Database::update('password_reset_tokens', ['used_at' => date('Y-m-d H:i:s')], 'id = ?', [(int) $row['id']]);
        Auth::log('password_reset', 'auth', (int) $row['admin_user_id'], 'Password reset via token.');
        Session::flash('success', 'Your password has been updated. Please sign in.');
        redirect('admin/login');
    }

    public function profile(): void
    {
        if (!Auth::check()) {
            redirect('admin/login');
        }
        View::render('admin/profile', [
            'pageTitle' => 'Profile & Password | Aarnik Admin',
            'heading' => 'Profile & Change Password',
            'activeNav' => 'profile',
            'user' => Auth::user(),
        ], 'layouts/admin');
    }

    public function updateProfile(): void
    {
        if (!Auth::check()) {
            redirect('admin/login');
        }
        if (!Csrf::verify()) {
            Session::flash('error', 'Invalid CSRF token.');
            redirect('admin/profile');
        }
        $u = Auth::user();
        $name = trim((string) ($_POST['full_name'] ?? ''));
        $phone = trim((string) ($_POST['phone'] ?? ''));
        if ($name === '') {
            Session::flash('error', 'Name is required.');
            redirect('admin/profile');
        }
        Database::update('admin_users', ['full_name' => $name, 'phone' => $phone !== '' ? $phone : null], 'id = ?', [(int) $u['id']]);
        Auth::log('update', 'profile', (int) $u['id'], 'Updated own profile.');
        Session::flash('success', 'Profile updated successfully.');
        redirect('admin/profile');
    }

    public function changePassword(): void
    {
        if (!Auth::check()) {
            redirect('admin/login');
        }
        if (!Csrf::verify()) {
            Session::flash('error', 'Invalid CSRF token.');
            redirect('admin/profile');
        }
        $u = Auth::user();
        $current = (string) ($_POST['current_password'] ?? '');
        $newPass = (string) ($_POST['new_password'] ?? '');
        $confirm = (string) ($_POST['confirm_password'] ?? '');

        $row = Database::fetchOne('SELECT password_hash FROM admin_users WHERE id = ?', [(int) $u['id']]);
        if (!$row || !password_verify($current, $row['password_hash'])) {
            Session::flash('error', 'Current password is incorrect.');
            redirect('admin/profile');
        }
        if (strlen($newPass) < 8 || $newPass !== $confirm) {
            Session::flash('error', 'New password must be 8+ characters and match confirmation.');
            redirect('admin/profile');
        }
        Database::update('admin_users', ['password_hash' => password_hash($newPass, PASSWORD_DEFAULT)], 'id = ?', [(int) $u['id']]);
        Auth::log('change_password', 'profile', (int) $u['id'], 'Changed own password.');
        Session::flash('success', 'Password changed successfully.');
        redirect('admin/profile');
    }
}
