<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

namespace EduBasic\Subscription;

/**
 * Schema introspection helpers for subscription tables.
 * Owns logic formerly in includes/subscription_functions.php
 * (subscriptionTableHasColumn, plan date window SQL, promotion table readiness).
 */
final class Schema
{
    /** @var array<string, bool> */
    private static array $columnCache = [];

    /** @var array{start_date: bool, end_date: bool}|null */
    private static ?array $planDateColumns = null;

    public static function tableHasColumn(\PDO $db, string $tableName, string $columnName): bool
    {
        $tableName = trim($tableName);
        $columnName = trim($columnName);
        $cacheKey = $tableName . '.' . $columnName;

        if (array_key_exists($cacheKey, self::$columnCache)) {
            return self::$columnCache[$cacheKey];
        }

        try {
            $stmt = $db->prepare("
                SELECT 1
                FROM information_schema.columns
                WHERE TABLE_SCHEMA = DATABASE()
                  AND TABLE_NAME = ?
                  AND COLUMN_NAME = ?
                LIMIT 1
            ");
            $stmt->execute([$tableName, $columnName]);
            self::$columnCache[$cacheKey] = (bool) $stmt->fetchColumn();
        } catch (\Throwable) {
            self::$columnCache[$cacheKey] = false;
        }

        return self::$columnCache[$cacheKey];
    }

    public static function promotionTablesReady(?\PDO $db): bool
    {
        if (!$db instanceof \PDO) {
            return false;
        }

        return self::tableHasColumn($db, 'promotion_codes', 'code')
            && self::tableHasColumn($db, 'promotion_code_redemptions', 'status');
    }

    /**
     * SQL fragment for plan start/end date window filters.
     */
    public static function planDateWindowSql(\PDO $db, string $alias = '', bool $includeUpcoming = false): string
    {
        if (self::$planDateColumns === null) {
            self::$planDateColumns = [
                'start_date' => false,
                'end_date' => false,
            ];
            try {
                $stmt = $db->prepare("
                    SELECT COLUMN_NAME
                    FROM information_schema.columns
                    WHERE TABLE_SCHEMA = DATABASE()
                    AND TABLE_NAME = 'subscription_plans'
                    AND COLUMN_NAME IN ('start_date', 'end_date')
                ");
                $stmt->execute();
                $columns = $stmt->fetchAll(\PDO::FETCH_COLUMN);
                $columns = is_array($columns) ? $columns : [];
                self::$planDateColumns['start_date'] = in_array('start_date', $columns, true);
                self::$planDateColumns['end_date'] = in_array('end_date', $columns, true);
            } catch (\Throwable) {
                self::$planDateColumns = [
                    'start_date' => false,
                    'end_date' => false,
                ];
            }
        }

        $prefix = $alias !== '' ? $alias . '.' : '';
        $conditions = [];
        if (self::$planDateColumns['start_date'] && !$includeUpcoming) {
            $conditions[] = "({$prefix}start_date IS NULL OR {$prefix}start_date = '0000-00-00' OR {$prefix}start_date <= CURDATE())";
        }
        if (self::$planDateColumns['end_date']) {
            $conditions[] = "({$prefix}end_date IS NULL OR {$prefix}end_date = '0000-00-00' OR {$prefix}end_date >= CURDATE())";
        }
        if ($conditions === []) {
            return '';
        }
        return ' AND ' . implode(' AND ', $conditions);
    }

    /**
     * Parse ENUM('a','b') column Type from SHOW COLUMNS into lowercase values.
     * PHP 8.4-safe: always passes $escape to str_getcsv().
     *
     * @return list<string>
     */
    public static function parseEnumType(string $columnType): array
    {
        $columnType = trim($columnType);
        if (!preg_match("/^enum\((.*)\)$/i", $columnType, $matches)) {
            return [];
        }
        // Explicit escape (4th arg) required on PHP 8.4+
        $values = str_getcsv($matches[1], ',', "'", '\\');
        $values = array_values(array_filter(array_map(static function ($value): string {
            return strtolower(trim((string) $value));
        }, $values), static fn(string $v): bool => $v !== ''));
        return $values;
    }

    /**
     * @return list<string>
     */
    public static function planLevelOptions(?\PDO $db, array $fallback = ['free', 'basic', 'premium', 'vip']): array
    {
        if (!$db instanceof \PDO) {
            return $fallback;
        }
        try {
            $stmt = $db->query("SHOW COLUMNS FROM subscription_plans LIKE 'level'");
            $row = $stmt ? $stmt->fetch(\PDO::FETCH_ASSOC) : false;
            if (!is_array($row) || !isset($row['Type'])) {
                return $fallback;
            }
            $values = self::parseEnumType((string) $row['Type']);
            return $values !== [] ? $values : $fallback;
        } catch (\Throwable) {
            return $fallback;
        }
    }

    /** @internal test helper */
    public static function resetCaches(): void
    {
        self::$columnCache = [];
        self::$planDateColumns = null;
    }
}
