<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\Database;

/**
 * Read-only public catalogue. Live MySQL always wins when available.
 * JSON contains only bundled public seed records; no auth or private data.
 * Offline queries are restricted to exact, precompiled public SELECT plans.
 */
final class PublicRead
{
    private static ?bool $live = null;
    private static ?array $catalog = null;
    private static ?array $plans = null;

    public static function live(): bool
    {
        return self::$live ??= Database::isAvailable();
    }

    private static function load(string $file): array
    {
        $raw = @file_get_contents(APP_PATH . '/data/' . $file);
        $decoded = $raw === false ? null : json_decode($raw, true);
        return is_array($decoded) ? $decoded : [];
    }

    private static function catalog(): array
    {
        return self::$catalog ??= self::load('public-catalog.json');
    }

    public static function isAvailable(): bool
    {
        return self::live() || self::catalog() !== [];
    }

    public static function fetchAll(string $sql, array $params = []): array
    {
        if (self::live()) {
            return Database::fetchAll($sql, $params);
        }
        $key = preg_replace('/\s+/', ' ', trim($sql));
        $plans = self::$plans ??= self::load('public-read-plans.json');
        $plan = $plans[$key] ?? null;
        if (!is_array($plan)) {
            error_log('[PublicRead] Missing offline SELECT plan');
            return [];
        }

        $catalog = self::catalog();
        $rows = [];
        foreach ($catalog[$plan['table']] ?? [] as $row) {
            $record = $row;
            if (isset($plan['join'])) {
                [$type, $table, $foreignKey, $baseKey, $joinAlias, $baseAlias] = $plan['join'];
                foreach ($row as $field => $value) {
                    $record[$baseAlias . '.' . $field] = $value;
                }
                $matched = false;
                foreach ($catalog[$table] ?? [] as $joined) {
                    if (($row[$baseKey] ?? null) === null || ($joined[$foreignKey] ?? null) === null ||
                        (string) $row[$baseKey] !== (string) $joined[$foreignKey]) {
                        continue;
                    }
                    $matched = true;
                    $merged = $record;
                    foreach ($joined as $field => $value) {
                        $merged[$joinAlias . '.' . $field] = $value;
                    }
                    $rows[] = $merged;
                }
                if (!$matched && $type === 'LEFT') {
                    $rows[] = $record;
                }
            } else {
                $rows[] = $record;
            }
        }
        $rows = array_values(array_filter($rows, static function (array $row) use ($plan, $params): bool {
            foreach ($plan['filters'] as [$column, $operator, $value, $parameter]) {
                $wanted = $parameter ? ($params[$value] ?? null) : $value;
                $actual = $row[$column] ?? null;
                if ($wanted === null || $actual === null) {
                    return false;
                }
                $equal = (string) $actual === (string) $wanted;
                if (($operator === '=' && !$equal) || ($operator === '!=' && $equal)) {
                    return false;
                }
            }
            return true;
        }));
        if ($plan['columns'] === 'COUNT(*)') {
            return [['COUNT(*)' => count($rows)]];
        }
        if ($plan['order'] !== []) {
            usort($rows, static function (array $a, array $b) use ($plan): int {
                foreach ($plan['order'] as [$column, $descending]) {
                    $left = $a[$column] ?? null;
                    $right = $b[$column] ?? null;
                    $cmp = is_string($left) && is_string($right)
                        ? strcasecmp($left, $right) : ($left <=> $right);
                    if ($cmp !== 0) {
                        return $descending ? -$cmp : $cmp;
                    }
                }
                return 0;
            });
        }
        if (isset($plan['limit'])) {
            $rows = array_slice($rows, 0, $plan['limit']);
        }
        return array_map(static function (array $row) use ($plan): array {
            $result = [];
            foreach (explode(', ', $plan['columns']) as $column) {
                if ($column === '*' || str_ends_with($column, '.*')) {
                    foreach ($row as $key => $value) {
                        if (!str_contains($key, '.')) {
                            $result[$key] = $value;
                        }
                    }
                } else {
                    $parts = explode(' AS ', $column, 2);
                    $source = $parts[0];
                    $name = $parts[1] ?? substr($source, strrpos('.' . $source, '.'));
                    $result[$name] = $row[$source] ?? null;
                }
            }
            return $result;
        }, $rows);
    }

    public static function fetchOne(string $sql, array $params = []): ?array
    {
        return self::fetchAll($sql, $params)[0] ?? null;
    }

    public static function fetchValue(string $sql, array $params = [], mixed $default = null): mixed
    {
        $row = self::fetchOne($sql, $params);
        return $row === null ? $default : reset($row);
    }

    /** Offline blog category/search/pagination without any user-provided SQL. */
    public static function blogPage(string $q, string $category, int $page, int $perPage): array
    {
        $rows = self::fetchAll('SELECT b.*, c.name AS category_name, c.slug AS category_slug FROM blogs b LEFT JOIN blog_categories c ON c.id = b.category_id WHERE b.status = "published" ORDER BY b.published_at DESC, b.id DESC');
        $rows = array_values(array_filter($rows, static function (array $row) use ($q, $category): bool {
            return ($category === '' || ($row['category_slug'] ?? '') === $category)
                && ($q === '' || stripos((string) $row['title'], $q) !== false
                    || stripos((string) $row['short_description'], $q) !== false);
        }));
        return [array_slice($rows, ($page - 1) * $perPage, $perPage), count($rows)];
    }
}
