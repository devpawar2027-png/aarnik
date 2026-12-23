<?php
declare(strict_types=1);

use App\Core\Env;
use App\Services\PublicData;

function e(mixed $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function is_vercel(): bool
{
    $host = $_SERVER['HTTP_HOST'] ?? '';
    return getenv('VERCEL') === '1' || str_ends_with($host, '.vercel.app');
}

function base_url(): string
{
    $configured = trim((string) Env::get('APP_URL', ''));
    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $dir = rtrim(dirname($scriptName), '/');
    if (str_ends_with($dir, '/public')) {
        $dir = substr($dir, 0, -strlen('/public'));
    }
    if (str_ends_with($dir, '/api')) {
        $dir = substr($dir, 0, -strlen('/api'));
    }
    if (is_vercel()) {
        $dir = '';
    }
    $forwardedProto = strtolower(trim(explode(',', (string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? ''))[0]));
    $isHttps = $forwardedProto === 'https'
        || (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || strtolower((string) ($_SERVER['HTTP_X_FORWARDED_SSL'] ?? '')) === 'on'
        || is_vercel();
    $scheme = $isHttps ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? '';
    if ($host !== '') {
        return $scheme . '://' . $host . $dir;
    }
    return rtrim($configured, '/');
}

function url(string $path = ''): string
{
    $path = ltrim($path, '/');
    $base = base_url();
    return $path === '' ? $base . '/' : $base . '/' . $path;
}

function asset(string $path): string
{
    if (is_vercel()) {
        return '/assets/' . ltrim($path, '/');
    }

    return base_url() . '/public/assets/' . ltrim($path, '/');
}

function upload_url(?string $path): ?string
{
    if (!$path) {
        return null;
    }
    if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
        return $path;
    }
    if (is_vercel()) {
        $clean = ltrim($path, '/');
        if (str_starts_with($clean, 'public/')) {
            $clean = substr($clean, strlen('public/'));
        }
        return base_url() . '/' . $clean;
    }
    if (str_starts_with($path, 'uploads/')) {
        return base_url() . '/public/' . ltrim($path, '/');
    }
    return base_url() . '/' . ltrim($path, '/');
}

function logo_url(): string
{
    return asset('branding/aarnik-logo.png');
}

function current_path(): string
{
    $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $scriptName = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    $baseDir = rtrim(dirname($scriptName), '/');
    if (str_ends_with($baseDir, '/public')) {
        $baseDir = substr($baseDir, 0, -strlen('/public'));
    }
    if (str_ends_with($baseDir, '/api')) {
        $baseDir = substr($baseDir, 0, -strlen('/api'));
    }
    if (!is_vercel() && $baseDir !== '' && str_starts_with($uri, $baseDir)) {
        $uri = substr($uri, strlen($baseDir));
    }
    if (str_starts_with($uri, '/public/')) {
        $uri = substr($uri, strlen('/public'));
    } elseif ($uri === '/public') {
        $uri = '/';
    }
    if (str_starts_with($uri, '/api/index.php')) {
        $uri = substr($uri, strlen('/api/index.php'));
    }
    $normalized = '/' . trim($uri, '/');
    return $normalized === '' ? '/' : $normalized;
}

function is_active(string $target): bool
{
    $curr = current_path();
    $target = '/' . trim($target, '/');
    if ($target === '/') {
        return $curr === '/';
    }
    return $curr === $target || str_starts_with($curr, $target . '/');
}

function redirect(string $path): never
{
    // Prevent open redirects: allow only relative internal paths
    if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '//')) {
        $base = base_url();
        if (!str_starts_with($path, $base)) {
            $path = url('/');
        }
    } else {
        $path = url($path);
    }
    header('Location: ' . $path);
    exit;
}

function setting(string $key, string $default = ''): string
{
    $all = PublicData::settings();
    return isset($all[$key]) && $all[$key] !== '' ? (string) $all[$key] : $default;
}

function slugify(string $text): string
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? '';
    return trim($text, '-') ?: 'item-' . time();
}

function client_ip(): string
{
    return substr((string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'), 0, 45);
}

function lines_to_array(?string $text): array
{
    if (!$text) {
        return [];
    }
    $lines = preg_split('/\r\n|\r|\n/', $text) ?: [];
    return array_values(array_filter(array_map('trim', $lines), fn($l) => $l !== ''));
}

function json_response(array $payload, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

function sanitize_html(?string $html): string
{
    if (!$html) {
        return '';
    }
    $allowed = '<p><br><h3><h4><h5><ul><ol><li><strong><em><b><i><code><pre><a><blockquote>';
    $clean = strip_tags($html, $allowed);
    // Strip inline event handlers and javascript: URLs
    $clean = preg_replace('/\son\w+\s*=\s*(["\']).*?\1/i', '', $clean) ?? $clean;
    $clean = preg_replace('/href\s*=\s*(["\'])\s*javascript:.*?\1/i', 'href="#"', $clean) ?? $clean;
    return $clean;
}

function is_installed(): bool
{
    return is_file(INSTALL_LOCK_FILE);
}

function tech_icon(?string $iconRef, string $alt = 'Technology Icon', int $size = 48, string $slug = '', ?string $iconType = null, string $extraClass = ''): string
{
    return \App\Services\IconLibrary::render($iconRef, $alt, $size, $slug, $iconType, $extraClass);
}

function service_icon(array $service, int $size = 48, string $extraClass = ''): string
{
    return \App\Services\IconLibrary::render(
        $service['icon_ref'] ?? null,
        (string) ($service['icon_alt'] ?? $service['name'] ?? 'Service Icon'),
        $size,
        (string) ($service['slug'] ?? ''),
        $service['icon_type'] ?? null,
        $extraClass
    );
}
