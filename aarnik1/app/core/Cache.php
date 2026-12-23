<?php
declare(strict_types=1);

namespace App\Core;

final class Cache
{
    private static ?array $bundledData = null;

    public static function isWritable(): bool
    {
        if (getenv('VERCEL') === '1') {
            return false;
        }
        if (is_dir(CACHE_PATH)) {
            return is_writable(CACHE_PATH);
        }
        $parent = dirname(CACHE_PATH);
        return is_dir($parent) && is_writable($parent);
    }

    public static function put(string $key, mixed $data): void
    {
        // Skip filesystem cache writes on read-only serverless runtimes (e.g. Vercel)
        if (!self::isWritable()) {
            return;
        }
        if (!is_dir(CACHE_PATH)) {
            @mkdir(CACHE_PATH, 0750, true);
        }
        $safe = preg_replace('/[^a-zA-Z0-9_-]/', '_', $key);
        $payload = json_encode(['updated_at' => date('c'), 'data' => $data], JSON_UNESCAPED_UNICODE);
        if ($payload !== false) {
            @file_put_contents(CACHE_PATH . '/' . $safe . '.json', $payload, LOCK_EX);
        }
    }

    public static function get(string $key, ?int $maxAgeSeconds = null): mixed
    {
        $safe = preg_replace('/[^a-zA-Z0-9_-]/', '_', $key);
        $file = CACHE_PATH . '/' . $safe . '.json';
        if (!is_file($file)) {
            return null;
        }
        if ($maxAgeSeconds !== null && (time() - (int) @filemtime($file)) > $maxAgeSeconds) {
            return null;
        }
        $raw = @file_get_contents($file);
        if (!$raw) {
            return null;
        }
        $decoded = json_decode($raw, true);
        return is_array($decoded) && array_key_exists('data', $decoded) ? $decoded['data'] : null;
    }

    /**
     * Read from the bundled read-only public snapshot catalogue.
     * Used strictly as fallback when live MySQL and persistent cache are unavailable.
     */
    public static function bundled(string $key): mixed
    {
        if (self::$bundledData === null) {
            self::$bundledData = [];
            $path = STORAGE_PATH . '/fallback/public_catalog.json';
            if (is_file($path)) {
                $raw = @file_get_contents($path);
                if ($raw) {
                    $decoded = json_decode($raw, true);
                    if (is_array($decoded) && isset($decoded['data']) && is_array($decoded['data'])) {
                        self::$bundledData = $decoded['data'];
                    }
                }
            }
        }
        return self::$bundledData[$key] ?? null;
    }

    /**
     * Fallback helper: checks persistent cache first, then bundled public snapshot.
     */
    public static function getWithFallback(string $cacheKey, ?string $bundledKey = null, ?int $maxAgeSeconds = null): mixed
    {
        $cached = self::get($cacheKey, $maxAgeSeconds);
        if ($cached !== null) {
            return $cached;
        }
        return self::bundled($bundledKey ?? $cacheKey);
    }

    public static function forget(string $key): void
    {
        if (!self::isWritable()) {
            return;
        }
        $safe = preg_replace('/[^a-zA-Z0-9_-]/', '_', $key);
        $file = CACHE_PATH . '/' . $safe . '.json';
        if (is_file($file)) {
            @unlink($file);
        }
    }

    public static function clearAll(): void
    {
        if (!self::isWritable() || !is_dir(CACHE_PATH)) {
            return;
        }
        foreach (glob(CACHE_PATH . '/*.json') ?: [] as $file) {
            @unlink($file);
        }
    }
}
