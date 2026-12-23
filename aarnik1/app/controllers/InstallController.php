<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Csrf;
use App\Core\Database;
use App\Core\View;
use PDO;

final class InstallController
{
    public function show(): void
    {
        if (is_installed()) {
            http_response_code(403);
            View::render('install/locked', [], null);
            return;
        }
        View::render('install/setup', ['error' => null, 'success' => false], null);
    }

    public function run(): void
    {
        if (is_installed()) {
            http_response_code(403);
            View::render('install/locked', [], null);
            return;
        }
        if (!Csrf::verify()) {
            View::render('install/setup', ['error' => 'Invalid CSRF token. Please reload and try again.', 'success' => false], null);
            return;
        }

        $dbHost = trim((string) ($_POST['db_host'] ?? '127.0.0.1'));
        $dbPort = (int) ($_POST['db_port'] ?? 3306);
        $dbName = preg_replace('/[^a-zA-Z0-9_]/', '', (string) ($_POST['db_name'] ?? 'aarnik_php_db'));
        $dbUser = trim((string) ($_POST['db_user'] ?? 'root'));
        $dbPass = (string) ($_POST['db_pass'] ?? '');
        $appUrl = rtrim(trim((string) ($_POST['app_url'] ?? base_url())), '/');

        $adminName = trim((string) ($_POST['admin_name'] ?? ''));
        $adminEmail = trim((string) ($_POST['admin_email'] ?? ''));
        $adminUsername = trim((string) ($_POST['admin_username'] ?? 'admin'));
        $adminPass = (string) ($_POST['admin_password'] ?? '');

        if ($dbName === '' || $adminName === '' || !filter_var($adminEmail, FILTER_VALIDATE_EMAIL) || strlen($adminPass) < 8) {
            View::render('install/setup', [
                'error' => 'Please provide valid database details, admin name, valid email, and a strong password (8+ characters).',
                'success' => false,
            ], null);
            return;
        }

        try {
            $pdo = Database::connect($dbHost, $dbPort, '', $dbUser, $dbPass);
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$dbName}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
            $pdo->exec("USE `{$dbName}`");

            $schemaSql = file_get_contents(BASE_PATH . '/database/schema.sql');
            $seedSql = file_get_contents(BASE_PATH . '/database/seed.sql');
            if ($schemaSql === false || $seedSql === false) {
                throw new \RuntimeException('SQL installation files missing.');
            }
            // Replace hardcoded database name only if custom selected
            $schemaSql = str_replace('`aarnik_php_db`', "`{$dbName}`", $schemaSql);
            $seedSql = str_replace('`aarnik_php_db`', "`{$dbName}`", $seedSql);

            $pdo->exec($schemaSql);
            $pdo->exec($seedSql);

            // Create initial Super Admin with password_hash
            $stmt = $pdo->prepare('SELECT id FROM admin_users WHERE email = ? OR username = ? LIMIT 1');
            $stmt->execute([$adminEmail, $adminUsername]);
            if (!$stmt->fetch()) {
                $ins = $pdo->prepare(
                    'INSERT INTO admin_users (role_id, full_name, email, username, password_hash, status)
                     VALUES (1, ?, ?, ?, ?, "active")'
                );
                $ins->execute([$adminName, $adminEmail, $adminUsername, password_hash($adminPass, PASSWORD_DEFAULT)]);
            }

            // Write .env file
            $envContent = implode("\n", [
                'APP_NAME="Aarnik Technology"',
                'APP_ENV=local',
                'APP_DEBUG=false',
                'APP_URL="' . $appUrl . '"',
                'APP_TIMEZONE=Asia/Kolkata',
                'DB_HOST=' . $dbHost,
                'DB_PORT=' . $dbPort,
                'DB_DATABASE=' . $dbName,
                'DB_USERNAME=' . $dbUser,
                'DB_PASSWORD="' . addslashes($dbPass) . '"',
                'DB_CHARSET=utf8mb4',
                'SESSION_LIFETIME=7200',
                'SESSION_COOKIE_SECURE=false',
                'MAX_LOGIN_ATTEMPTS=5',
                'LOGIN_LOCKOUT_SECONDS=900',
                'MAIL_ENABLED=false',
                'UPLOAD_MAX_IMAGE_MB=5',
                'UPLOAD_MAX_RESUME_MB=5',
            ]) . "\n";
            file_put_contents(BASE_PATH . '/.env', $envContent, LOCK_EX);

            // Lock installer
            if (!is_dir(dirname(INSTALL_LOCK_FILE))) {
                @mkdir(dirname(INSTALL_LOCK_FILE), 0750, true);
            }
            file_put_contents(INSTALL_LOCK_FILE, 'Installed on ' . date('c') . "\n", LOCK_EX);

            View::render('install/setup', ['error' => null, 'success' => true], null);
        } catch (\Throwable $e) {
            View::render('install/setup', ['error' => 'Installation failed: ' . $e->getMessage(), 'success' => false], null);
        }
    }
}
