<?php

require_once __DIR__ . '/course_url_resolver.php';
require_once __DIR__ . '/base_path.php';

if (!function_exists('courseBookmarksCacheKey')) {
    function courseBookmarksCacheKey($db): string
    {
        if (function_exists('spl_object_id')) {
            return (string) spl_object_id($db);
        }

        return spl_object_hash($db);
    }
}

if (!function_exists('courseBookmarksTableExists')) {
    function courseBookmarksTableExists($db): bool
    {
        static $cache = [];

        if (!$db instanceof PDO) {
            return false;
        }

        $cacheKey = courseBookmarksCacheKey($db);
        if (array_key_exists($cacheKey, $cache)) {
            return $cache[$cacheKey];
        }

        try {
            $stmt = $db->query("SHOW TABLES LIKE 'course_slide_bookmarks'");
            $cache[$cacheKey] = $stmt && $stmt->rowCount() > 0;
        } catch (Exception $e) {
            error_log('Bookmark table check failed: ' . $e->getMessage());
            $cache[$cacheKey] = false;
        }

        return $cache[$cacheKey];
    }
}

if (!function_exists('courseBookmarkNormalizeSlideId')) {
    function courseBookmarkNormalizeSlideId($slideId): string
    {
        $slideId = trim((string) $slideId);
        if ($slideId === '' || strlen($slideId) > 80) {
            return '';
        }

        return preg_match('/^[A-Za-z0-9_-]+$/', $slideId) ? $slideId : '';
    }
}

if (!function_exists('courseBookmarkNormalizeSlideKind')) {
    function courseBookmarkNormalizeSlideKind($slideKind): string
    {
        $slideKind = trim(strtolower((string) $slideKind));
        $allowedKinds = ['intro', 'objectives', 'content', 'summary', 'quiz', 'completion'];

        return in_array($slideKind, $allowedKinds, true) ? $slideKind : 'content';
    }
}

if (!function_exists('courseBookmarkNormalizeNavLabel')) {
    function courseBookmarkNormalizeNavLabel($navLabel): string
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
}

if (!function_exists('courseBookmarkNormalizeSlideIndex')) {
    function courseBookmarkNormalizeSlideIndex($slideIndex): ?int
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
}

if (!function_exists('courseBookmarkKindLabel')) {
    function courseBookmarkKindLabel(string $slideKind): string
    {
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

if (!function_exists('courseBookmarkBuildLaunchUrl')) {
    function courseBookmarkBuildLaunchUrl($courseId, $directoryName, $htmlContent, string $slideId): string
    {
        $baseUrl = resolveStudentCourseUrl((int) $courseId, (string) $directoryName, (string) $htmlContent);
        $basePath = rtrim(getBasePath(), '/');

        if ($basePath !== '' && strpos($baseUrl, '../') === 0) {
            $baseUrl = $basePath . '/' . ltrim(substr($baseUrl, 3), '/');
        } elseif ($basePath !== '' && !preg_match('#^(?:https?:)?/#', $baseUrl)) {
            $baseUrl = $basePath . '/student/' . ltrim($baseUrl, '/');
        }

        $separator = strpos($baseUrl, '?') === false ? '?' : '&';
        return $baseUrl . $separator . 'slide=' . rawurlencode($slideId);
    }
}

if (!function_exists('courseBookmarkCheckAccess')) {
    function courseBookmarkCheckAccess($db, int $userId, int $courseId): array
    {
        if (!$db instanceof PDO || $userId <= 0 || $courseId <= 0) {
            return ['allowed' => false, 'reason' => 'invalid_request'];
        }

        if (function_exists('hasAccessToCourse') && !hasAccessToCourse($userId, $courseId)) {
            return ['allowed' => false, 'reason' => 'subscription_required'];
        }

        $stmt = $db->prepare("
            SELECT e.id
            FROM enrollments e
            JOIN courses c ON c.id = e.course_id
            WHERE e.student_id = ? AND e.course_id = ? AND c.is_active = 1
            LIMIT 1
        ");
        $stmt->execute([$userId, $courseId]);
        $enrollmentId = (int) $stmt->fetchColumn();

        if ($enrollmentId <= 0) {
            return ['allowed' => false, 'reason' => 'enrollment_required'];
        }

        return ['allowed' => true, 'enrollment_id' => $enrollmentId];
    }
}

if (!function_exists('getCourseBookmarkIdsForCourse')) {
    function getCourseBookmarkIdsForCourse($db, int $userId, int $courseId): array
    {
        if (!courseBookmarksTableExists($db) || $userId <= 0 || $courseId <= 0) {
            return [];
        }

        $stmt = $db->prepare("
            SELECT slide_id
            FROM course_slide_bookmarks
            WHERE user_id = ? AND course_id = ?
        ");
        $stmt->execute([$userId, $courseId]);

        return array_values(array_filter(array_map('strval', $stmt->fetchAll(PDO::FETCH_COLUMN))));
    }
}

if (!function_exists('getCourseSlideBookmarks')) {
    function getCourseSlideBookmarks($db, int $userId, ?int $courseId = null, int $limit = 6): array
    {
        if (!courseBookmarksTableExists($db) || $userId <= 0) {
            return [];
        }

        $limit = max(1, min($limit, 100));
        $params = [$userId];
        $whereClause = 'WHERE b.user_id = ? AND c.is_active = 1';

        if ($courseId !== null && $courseId > 0) {
            $whereClause .= ' AND b.course_id = ?';
            $params[] = $courseId;
        }

        $sql = "
            SELECT
                b.id,
                b.user_id,
                b.course_id,
                b.slide_id,
                b.slide_kind,
                b.slide_index,
                b.nav_label,
                b.created_at,
                b.updated_at,
                c.title AS course_title,
                c.directory_name,
                c.category,
                c.html_content
            FROM course_slide_bookmarks b
            JOIN courses c ON c.id = b.course_id
            {$whereClause}
            ORDER BY b.updated_at DESC, b.id DESC
            LIMIT {$limit}
        ";

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        $results = [];

        foreach ($rows as $row) {
            if (function_exists('hasAccessToCourse') && !hasAccessToCourse($userId, (int) ($row['course_id'] ?? 0))) {
                continue;
            }

            $launchUrl = courseBookmarkBuildLaunchUrl(
                (int) ($row['course_id'] ?? 0),
                (string) ($row['directory_name'] ?? ''),
                (string) ($row['html_content'] ?? ''),
                (string) ($row['slide_id'] ?? '')
            );

            $results[] = [
                'id' => (int) ($row['id'] ?? 0),
                'course_id' => (int) ($row['course_id'] ?? 0),
                'course_title' => (string) ($row['course_title'] ?? 'Course'),
                'directory_name' => (string) ($row['directory_name'] ?? ''),
                'category' => (string) ($row['category'] ?? 'General'),
                'slide_id' => (string) ($row['slide_id'] ?? ''),
                'slide_kind' => courseBookmarkNormalizeSlideKind((string) ($row['slide_kind'] ?? 'content')),
                'slide_kind_label' => courseBookmarkKindLabel(courseBookmarkNormalizeSlideKind((string) ($row['slide_kind'] ?? 'content'))),
                'slide_index' => courseBookmarkNormalizeSlideIndex($row['slide_index'] ?? null),
                'nav_label' => courseBookmarkNormalizeNavLabel((string) ($row['nav_label'] ?? 'Saved Slide')),
                'created_at' => (string) ($row['created_at'] ?? ''),
                'updated_at' => (string) ($row['updated_at'] ?? ''),
                'launch_url' => $launchUrl,
            ];
        }

        return $results;
    }
}

if (!function_exists('toggleCourseSlideBookmark')) {
    function toggleCourseSlideBookmark(
        $db,
        int $userId,
        int $courseId,
        string $slideId,
        string $slideKind,
        string $navLabel,
        ?int $slideIndex = null
    ): array {
        if (!courseBookmarksTableExists($db)) {
            return ['success' => false, 'message' => 'Bookmark feature unavailable.'];
        }

        $slideId = courseBookmarkNormalizeSlideId($slideId);
        if ($slideId === '') {
            return ['success' => false, 'message' => 'Invalid slide ID.'];
        }

        $slideKind = courseBookmarkNormalizeSlideKind($slideKind);
        $navLabel = courseBookmarkNormalizeNavLabel($navLabel);
        $slideIndex = courseBookmarkNormalizeSlideIndex($slideIndex);

        try {
            $db->beginTransaction();

            $stmt = $db->prepare("
                SELECT id
                FROM course_slide_bookmarks
                WHERE user_id = ? AND course_id = ? AND slide_id = ?
                LIMIT 1
                FOR UPDATE
            ");
            $stmt->execute([$userId, $courseId, $slideId]);
            $existingId = (int) $stmt->fetchColumn();

            if ($existingId > 0) {
                $deleteStmt = $db->prepare("DELETE FROM course_slide_bookmarks WHERE id = ?");
                $deleteStmt->execute([$existingId]);
                $db->commit();

                return [
                    'success' => true,
                    'bookmarked' => false,
                    'bookmark_id' => null,
                    'slide_id' => $slideId,
                ];
            }

            $insertStmt = $db->prepare("
                INSERT INTO course_slide_bookmarks (
                    user_id,
                    course_id,
                    slide_id,
                    slide_kind,
                    slide_index,
                    nav_label
                ) VALUES (?, ?, ?, ?, ?, ?)
            ");
            $insertStmt->execute([$userId, $courseId, $slideId, $slideKind, $slideIndex, $navLabel]);
            $bookmarkId = (int) $db->lastInsertId();

            $db->commit();

            return [
                'success' => true,
                'bookmarked' => true,
                'bookmark_id' => $bookmarkId,
                'slide_id' => $slideId,
            ];
        } catch (Exception $e) {
            if ($db instanceof PDO && $db->inTransaction()) {
                $db->rollBack();
            }

            error_log('Bookmark toggle failed: ' . $e->getMessage());
            return ['success' => false, 'message' => 'Could not update bookmark right now.'];
        }
    }
}
