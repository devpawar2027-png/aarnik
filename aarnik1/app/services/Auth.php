<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\Database;
use App\Core\Env;
use App\Core\Session;

final class Auth
{
    private static ?array $cachedUser = null;
    private static ?array $cachedPerms = null;

    public static function user(): ?array
    {
        Session::start();
        if (self::$cachedUser !== null) {
            return self::$cachedUser;
        }
        $userId = Session::get('admin_user_id');
        if (!$userId) {
            $userId = self::attemptRememberCookie();
        }
        if (!$userId || !Database::isAvailable()) {
            return null;
        }
        try {
            $user = Database::fetchOne(
                'SELECT u.id, u.role_id, u.full_name, u.email, u.username, u.phone, u.avatar, u.status, u.last_login_at,
                        r.name AS role_name, r.slug AS role_slug
                 FROM admin_users u
                 INNER JOIN roles r ON r.id = u.role_id
                 WHERE u.id = ? AND u.status = "active" LIMIT 1',
                [(int) $userId]
            );
        } catch (\Throwable $e) {
            error_log('[Auth::user Error] ' . $e->getMessage());
            return null;
        }
        if (!$user) {
            self::logout();
            return null;
        }
        self::$cachedUser = $user;
        return $user;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function id(): ?int
    {
        $u = self::user();
        return $u ? (int) $u['id'] : null;
    }

    public static function can(string $permission): bool
    {
        $user = self::user();
        if (!$user) {
            return false;
        }
        if ($user['role_slug'] === 'super_admin') {
            return true;
        }
        if (self::$cachedPerms === null) {
            try {
                $rows = Database::fetchAll(
                    'SELECT p.slug
                     FROM role_permissions rp
                     INNER JOIN permissions p ON p.id = rp.permission_id
                     WHERE rp.role_id = ?',
                    [(int) $user['role_id']]
                );
                self::$cachedPerms = array_column($rows, 'slug');
            } catch (\Throwable $e) {
                error_log('[Auth::can Error] ' . $e->getMessage());
                self::$cachedPerms = [];
            }
        }
        return in_array($permission, self::$cachedPerms, true);
    }

    public static function attempt(string $identifier, string $password, bool $remember = false): array
    {
        if (!Database::isAvailable()) {
            return ['ok' => false, 'message' => 'Database is currently unavailable. Please try again later.'];
        }
        $ip = client_ip();
        $maxAttempts = Env::int('MAX_LOGIN_ATTEMPTS', 5);
        $lockSeconds = Env::int('LOGIN_LOCKOUT_SECONDS', 900);
        $windowStart = date('Y-m-d H:i:s', time() - $lockSeconds);

        $recentFails = (int) Database::fetchValue(
            'SELECT COUNT(*) FROM login_attempts WHERE ip_address = ? AND success = 0 AND attempted_at >= ?',
            [$ip, $windowStart],
            0
        );
        if ($recentFails >= $maxAttempts) {
            return ['ok' => false, 'message' => 'Too many failed login attempts. Please wait 15 minutes before trying again.'];
        }

        $user = Database::fetchOne(
            'SELECT * FROM admin_users WHERE (email = ? OR username = ?) LIMIT 1',
            [$identifier, $identifier]
        );

        if (!$user || $user['status'] !== 'active') {
            self::recordAttempt($ip, $identifier, false);
            return ['ok' => false, 'message' => 'Invalid credentials.'];
        }

        if (!empty($user['locked_until']) && strtotime($user['locked_until']) > time()) {
            return ['ok' => false, 'message' => 'Account temporarily locked due to multiple failed attempts.'];
        }

        if (!password_verify($password, $user['password_hash'])) {
            self::recordAttempt($ip, $identifier, false);
            $fails = (int) $user['failed_attempts'] + 1;
            $lockedUntil = $fails >= $maxAttempts ? date('Y-m-d H:i:s', time() + $lockSeconds) : null;
            Database::update('admin_users', [
                'failed_attempts' => $fails,
                'locked_until' => $lockedUntil,
            ], 'id = ?', [(int) $user['id']]);
            return ['ok' => false, 'message' => 'Invalid credentials.'];
        }

        // Successful login
        self::recordAttempt($ip, $identifier, true);
        Database::update('admin_users', [
            'failed_attempts' => 0,
            'locked_until' => null,
            'last_login_at' => date('Y-m-d H:i:s'),
            'last_login_ip' => $ip,
        ], 'id = ?', [(int) $user['id']]);

        if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
            Database::update('admin_users', [
                'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            ], 'id = ?', [(int) $user['id']]);
        }

        Session::regenerate();
        Session::set('admin_user_id', (int) $user['id']);
        Session::set('admin_logged_in_at', time());
        self::$cachedUser = null;
        self::$cachedPerms = null;

        if ($remember) {
            self::issueRememberCookie((int) $user['id']);
        }

        self::log('login', 'auth', (int) $user['id'], 'Admin signed in successfully.');
        return ['ok' => true, 'user' => $user];
    }

    private static function recordAttempt(string $ip, string $identifier, bool $success): void
    {
        try {
            Database::insert('login_attempts', [
                'ip_address' => $ip,
                'identifier' => substr($identifier, 0, 160),
                'attempted_at' => date('Y-m-d H:i:s'),
                'success' => $success ? 1 : 0,
            ]);
        } catch (\Throwable) {
            // Non-fatal logging failure
        }
    }

    private static function issueRememberCookie(int $userId): void
    {
        $selector = bin2hex(random_bytes(16));
        $validator = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $validator);
        $expiresAt = date('Y-m-d H:i:s', time() + 60 * 60 * 24 * 30);

        Database::insert('admin_remember_tokens', [
            'admin_user_id' => $userId,
            'selector' => $selector,
            'token_hash' => $tokenHash,
            'expires_at' => $expiresAt,
            'user_agent' => substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255),
        ]);

        $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || Env::bool('SESSION_COOKIE_SECURE', false);
        setcookie('aarnik_remember', $selector . ':' . $validator, [
            'expires' => time() + 60 * 60 * 24 * 30,
            'path' => '/',
            'secure' => $isHttps,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }

    private static function attemptRememberCookie(): ?int
    {
        $cookie = $_COOKIE['aarnik_remember'] ?? '';
        if ($cookie === '' || !str_contains($cookie, ':')) {
            return null;
        }
        [$selector, $validator] = explode(':', $cookie, 2);
        if (strlen($selector) < 16 || strlen($validator) < 32 || !Database::isAvailable()) {
            return null;
        }
        try {
            $row = Database::fetchOne(
                'SELECT * FROM admin_remember_tokens WHERE selector = ? AND expires_at > NOW() LIMIT 1',
                [$selector]
            );
        } catch (\Throwable $e) {
            error_log('[Auth::attemptRememberCookie Error] ' . $e->getMessage());
            return null;
        }
        if (!$row || !hash_equals($row['token_hash'], hash('sha256', $validator))) {
            self::clearRememberCookie();
            return null;
        }
        $userId = (int) $row['admin_user_id'];
        // Rotate token on use
        Database::delete('admin_remember_tokens', 'id = ?', [(int) $row['id']]);
        Session::regenerate();
        Session::set('admin_user_id', $userId);
        self::issueRememberCookie($userId);
        return $userId;
    }

    private static function clearRememberCookie(): void
    {
        $cookie = $_COOKIE['aarnik_remember'] ?? '';
        if ($cookie !== '' && str_contains($cookie, ':') && Database::isAvailable()) {
            [$selector] = explode(':', $cookie, 2);
            try {
                Database::delete('admin_remember_tokens', 'selector = ?', [$selector]);
            } catch (\Throwable) {
            }
        }
        setcookie('aarnik_remember', '', [
            'expires' => time() - 3600,
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }

    public static function logout(): void
    {
        if (Session::get('admin_user_id')) {
            self::log('logout', 'auth', (int) Session::get('admin_user_id'), 'Admin signed out.');
        }
        self::clearRememberCookie();
        self::$cachedUser = null;
        self::$cachedPerms = null;
        Session::destroy();
    }

    public static function log(string $action, string $module, ?int $recordId = null, string $description = ''): void
    {
        if (!Database::isAvailable()) {
            return;
        }
        try {
            $u = self::$cachedUser;
            Database::insert('activity_logs', [
                'admin_user_id' => $u ? (int) $u['id'] : (Session::get('admin_user_id') ? (int) Session::get('admin_user_id') : null),
                'admin_name' => $u['full_name'] ?? 'System',
                'action' => substr($action, 0, 100),
                'module' => substr($module, 0, 80),
                'record_id' => $recordId,
                'description' => substr($description, 0, 500),
                'ip_address' => client_ip(),
                'user_agent' => substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255),
            ]);
        } catch (\Throwable) {
            // Do not break primary action if log write fails
        }
    }
}
