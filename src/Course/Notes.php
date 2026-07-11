<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

namespace EduBasic\Course;

/**
 * Pure student-note normalizers.
 * DB list/save stay in includes/student_notes.php.
 */
final class Notes
{
    public static function normalizeScopeType(mixed $scopeType): string
    {
        $scopeType = strtolower(trim((string) $scopeType));
        return in_array($scopeType, ['course', 'slide'], true) ? $scopeType : 'slide';
    }

    public static function normalizeSlideId(string $scopeType, mixed $slideId): string
    {
        if (self::normalizeScopeType($scopeType) === 'course') {
            return '';
        }
        return Bookmarks::normalizeSlideId($slideId);
    }

    public static function normalizeText(mixed $noteText): string
    {
        $noteText = str_replace(["\r\n", "\r"], "\n", (string) $noteText);
        $noteText = trim($noteText);
        $noteText = preg_replace("/\n{3,}/", "\n\n", $noteText) ?? $noteText;

        if ($noteText === '') {
            return '';
        }

        if (function_exists('mb_substr')) {
            return mb_substr($noteText, 0, 2000);
        }

        return substr($noteText, 0, 2000);
    }

    public static function excerpt(string $noteText, int $limit = 180): string
    {
        $clean = trim(preg_replace('/\s+/u', ' ', $noteText) ?? $noteText);
        if ($clean === '') {
            return '';
        }

        if (function_exists('mb_strlen') && function_exists('mb_substr')) {
            if (mb_strlen($clean) <= $limit) {
                return $clean;
            }
            return rtrim(mb_substr($clean, 0, max(1, $limit - 1))) . '…';
        }

        if (strlen($clean) <= $limit) {
            return $clean;
        }

        return rtrim(substr($clean, 0, max(1, $limit - 1))) . '…';
    }
}
