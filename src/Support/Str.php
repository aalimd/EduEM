<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
declare(strict_types=1);

namespace EduBasic\Support;

/**
 * String helpers preferred over ad-hoc code in new modules.
 */
final class Str
{
    public static function limit(string $value, int $limit = 100, string $end = '…'): string
    {
        if ($limit < 0) {
            return '';
        }
        if (mb_strlen($value) <= $limit) {
            return $value;
        }
        return rtrim(mb_substr($value, 0, $limit)) . $end;
    }

    public static function isBlank(?string $value): bool
    {
        return $value === null || trim($value) === '';
    }

    /**
     * Safe HTML escape for attributes and body text.
     */
    public static function e(?string $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function random(int $bytes = 16): string
    {
        return bin2hex(random_bytes(max(1, $bytes)));
    }
}
