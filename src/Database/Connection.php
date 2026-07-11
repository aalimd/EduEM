<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

namespace EduBasic\Database;

use PDO;

/**
 * Thin facade over the legacy getDB() connection.
 * Prefer this from new typed code; includes remain the source of truth for DSN setup.
 */
final class Connection
{
    public static function pdo(): ?PDO
    {
        if (!function_exists('getDB')) {
            $dbFile = dirname(__DIR__, 2) . '/config/db.php';
            if (is_file($dbFile)) {
                require_once $dbFile;
            }
        }
        if (!function_exists('getDB')) {
            return null;
        }
        $pdo = getDB();
        return $pdo instanceof PDO ? $pdo : null;
    }

    public static function requirePdo(): PDO
    {
        $pdo = self::pdo();
        if (!$pdo instanceof PDO) {
            throw new \RuntimeException('Database connection unavailable');
        }
        return $pdo;
    }
}
