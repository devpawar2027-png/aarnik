<?php
declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', BASE_PATH . '/app');
define('CONFIG_PATH', BASE_PATH . '/config');
define('PUBLIC_PATH', BASE_PATH . '/public');
define('STORAGE_PATH', BASE_PATH . '/storage');
define('UPLOAD_PATH', PUBLIC_PATH . '/uploads');
define('PRIVATE_UPLOAD_PATH', STORAGE_PATH . '/private/uploads');
define('CACHE_PATH', STORAGE_PATH . '/cache');
define('LOG_PATH', STORAGE_PATH . '/logs');
define('INSTALL_LOCK_FILE', STORAGE_PATH . '/private/installed.lock');

// Simple PSR-4 autoloader for App\*
spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (strncmp($prefix, $class, strlen($prefix)) !== 0) {
        return;
    }
    $relative = substr($class, strlen($prefix));
    $parts = explode('\\', $relative);
    // Lowercase directory segments, keep class filename exact
    $file = array_pop($parts);
    $dir = implode('/', array_map('strtolower', $parts));
    $path = APP_PATH . ($dir !== '' ? '/' . $dir : '') . '/' . $file . '.php';
    if (is_file($path)) {
        require_once $path;
    }
});

// Load .env if present
\App\Core\Env::load(BASE_PATH . '/.env');

date_default_timezone_set(\App\Core\Env::get('APP_TIMEZONE', 'Asia/Kolkata'));

// Error handling — never expose stack traces or SQL errors publicly
$isDebug = strtolower(\App\Core\Env::get('APP_DEBUG', 'false')) === 'true';
ini_set('display_errors', $isDebug ? '1' : '0');
ini_set('log_errors', '1');
if (!is_dir(LOG_PATH)) {
    @mkdir(LOG_PATH, 0750, true);
}
ini_set('error_log', LOG_PATH . '/php_errors.log');
error_reporting(E_ALL);

require_once APP_PATH . '/helpers/functions.php';
