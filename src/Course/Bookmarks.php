<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

namespace EduBasic\Course;

/**
 * Pure course bookmark / slide-id normalizers.
 * DB CRUD remains in includes/course_bookmarks.php.
 */
final class Bookmarks
{
    /** @var list<string> */
    public const SLIDE_KINDS = ['intro', 'objectives', 'content', 'summary', 'quiz', 'completion'];

    public static function normalizeSlideId(mixed $slideId): string
    {
        $slideId = trim((string) $slideId);
        if ($slideId === '' || strlen($slideId) > 80) {
            return '';
        }
        return preg_match('/^[A-Za-z0-9_-]+$/', $slideId) ? $slideId : '';
    }

    public static function normalizeSlideKind(mixed $slideKind): string
    {
        $slideKind = trim(strtolower((string) $slideKind));
        return in_array($slideKind, self::SLIDE_KINDS, true) ? $slideKind : 'content';
    }

    public static function normalizeNavLabel(mixed $navLabel): string
    {
        $navLabel = html_entity_decode(strip_tags((string) $navLabel), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $navLabel = trim(preg_replace('/\s+/u', ' ', $navLabel) ?? '');

        if ($navLabel === '') {
            return 'Saved Slide';
        }

        if (function_exists('mb_substr')) {
            return mb_substr($navLabel, 0, 255);
        }

        return substr($navLabel, 0, 255);
    }

    public static function normalizeSlideIndex(mixed $slideIndex): ?int
    {
        if (!is_numeric($slideIndex)) {
            return null;
        }

        $slideIndex = (int) $slideIndex;
        if ($slideIndex <= 0) {
            return null;
        }

        return min($slideIndex, 5000);
    }

    public static function kindLabel(string $slideKind): string
    {
        $slideKind = self::normalizeSlideKind($slideKind);
        $labels = [
            'intro' => 'Start',
            'objectives' => 'Goals',
            'content' => 'Clinical Pearl',
            'summary' => 'Summary',
            'quiz' => 'Knowledge Check',
            'completion' => 'Finish',
        ];
        return $labels[$slideKind] ?? ucfirst($slideKind);
    }
}
