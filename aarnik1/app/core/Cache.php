<?php
declare(strict_types=1);

namespace App\Core;

final class Cache
{
    public static function put(string $key, mixed $data): void
    {
        if (!is_dir(CACHE_PATH)) {
            @mkdir(CACHE_PATH, 0750, true);
        }
        $safe = preg_replace('/[^a-zA-Z0-9_-]/', '_', $key);
        $payload = json_encode(['updated_at' => date('c'), 'data' => $data], JSON_UNESCAPED_UNICODE);
        @file_put_contents(CACHE_PATH . '/' . $safe . '.json', $payload, LOCK_EX);
    }

    public static function get(string $key, ?int $maxAgeSeconds = null): mixed
    {
        $safe = preg_replace('/[^a-zA-Z0-9_-]/', '_', $key);
        $file = CACHE_PATH . '/' . $safe . '.json';
        if (!is_file($file)) {
            return null;
        }
        if ($maxAgeSeconds !== null && (time() - filemtime($file)) > $maxAgeSeconds) {
            return null;
        }
        $raw = @file_get_contents($file);
        if (!$raw) {
            return null;
        }
        $decoded = json_decode($raw, true);
        return $decoded['data'] ?? null;
    }

    public static function forget(string $key): void
    {
        $safe = preg_replace('/[^a-zA-Z0-9_-]/', '_', $key);
        $file = CACHE_PATH . '/' . $safe . '.json';
        if (is_file($file)) {
            @unlink($file);
        }
    }

    public static function clearAll(): void
    {
        if (!is_dir(CACHE_PATH)) {
            return;
        }
        foreach (glob(CACHE_PATH . '/*.json') ?: [] as $file) {
            @unlink($file);
        }
    }
}
