<?php
declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;

final class Database
{
    private static ?PDO $pdo = null;
    private static bool $connectionFailed = false;
    private static ?string $lastError = null;

    public static function connect(
        ?string $host = null,
        ?int $port = null,
        ?string $dbName = null,
        ?string $user = null,
        ?string $pass = null
    ): PDO {
        $host = $host ?? Env::get('DB_HOST', '127.0.0.1');
        $port = $port ?? Env::int('DB_PORT', 3306);
        $dbName = $dbName ?? Env::get('DB_DATABASE', 'aarnik_php_db');
        $user = $user ?? Env::get('DB_USERNAME', 'root');
        $pass = $pass ?? Env::get('DB_PASSWORD', '');
        $charset = Env::get('DB_CHARSET', 'utf8mb4');

        $dsn = $dbName !== ''
            ? "mysql:host={$host};port={$port};dbname={$dbName};charset={$charset}"
            : "mysql:host={$host};port={$port};charset={$charset}";

        return new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_TIMEOUT => 2,
        ]);
    }

    public static function pdo(): ?PDO
    {
        if (self::$pdo instanceof PDO) {
            return self::$pdo;
        }
        // Avoid repeated slow TCP connection timeouts within the same request
        if (self::$connectionFailed) {
            return null;
        }
        // On serverless deployments without explicit DB_HOST configured, fail fast to fallback
        $envHost = trim((string) Env::get('DB_HOST', ''));
        if (getenv('VERCEL') === '1' && ($envHost === '' || $envHost === '127.0.0.1' || strtolower($envHost) === 'localhost')) {
            self::$connectionFailed = true;
            self::$lastError = 'No external MySQL DB_HOST configured in Vercel environment.';
            return null;
        }
        try {
            self::$pdo = self::connect();
            self::$lastError = null;
            self::$connectionFailed = false;
            return self::$pdo;
        } catch (PDOException $e) {
            self::$connectionFailed = true;
            self::$lastError = $e->getMessage();
            error_log('[DB Connection Error] ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Reset cached connection state (useful for reconnection checks and tests).
     */
    public static function resetConnectionState(): void
    {
        self::$pdo = null;
        self::$connectionFailed = false;
        self::$lastError = null;
    }

    public static function isAvailable(): bool
    {
        return self::pdo() instanceof PDO;
    }

    public static function lastError(): ?string
    {
        return self::$lastError;
    }

    public static function query(string $sql, array $params = []): ?\PDOStatement
    {
        $pdo = self::pdo();
        if (!$pdo) {
            return null;
        }
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt;
    }

    public static function fetchAll(string $sql, array $params = []): array
    {
        $stmt = self::query($sql, $params);
        return $stmt ? $stmt->fetchAll() : [];
    }

    public static function fetchOne(string $sql, array $params = []): ?array
    {
        $stmt = self::query($sql, $params);
        if (!$stmt) {
            return null;
        }
        $row = $stmt->fetch();
        return $row !== false ? $row : null;
    }

    public static function fetchValue(string $sql, array $params = [], mixed $default = null): mixed
    {
        $stmt = self::query($sql, $params);
        if (!$stmt) {
            return $default;
        }
        $val = $stmt->fetchColumn();
        return $val !== false ? $val : $default;
    }

    public static function insert(string $table, array $data): int
    {
        $pdo = self::pdo();
        if (!$pdo) {
            throw new \RuntimeException('Database unavailable.');
        }
        $cols = array_keys($data);
        $quotedCols = implode(', ', array_map(fn($c) => '`' . $c . '`', $cols));
        $placeholders = implode(', ', array_fill(0, count($cols), '?'));
        $stmt = $pdo->prepare("INSERT INTO `{$table}` ({$quotedCols}) VALUES ({$placeholders})");
        $stmt->execute(array_values($data));
        return (int) $pdo->lastInsertId();
    }

    public static function update(string $table, array $data, string $where, array $whereParams = []): int
    {
        $pdo = self::pdo();
        if (!$pdo) {
            throw new \RuntimeException('Database unavailable.');
        }
        $sets = [];
        $params = [];
        foreach ($data as $col => $val) {
            $sets[] = "`{$col}` = ?";
            $params[] = $val;
        }
        $params = array_merge($params, $whereParams);
        $stmt = $pdo->prepare("UPDATE `{$table}` SET " . implode(', ', $sets) . " WHERE {$where}");
        $stmt->execute($params);
        return $stmt->rowCount();
    }

    public static function delete(string $table, string $where, array $whereParams = []): int
    {
        $pdo = self::pdo();
        if (!$pdo) {
            throw new \RuntimeException('Database unavailable.');
        }
        $stmt = $pdo->prepare("DELETE FROM `{$table}` WHERE {$where}");
        $stmt->execute($whereParams);
        return $stmt->rowCount();
    }
}
