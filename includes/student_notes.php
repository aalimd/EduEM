<?php

require_once __DIR__ . '/course_bookmarks.php';
require_once __DIR__ . '/course_url_resolver.php';
require_once __DIR__ . '/base_path.php';

if (!function_exists('studentNotesCacheKey')) {
    function studentNotesCacheKey($db): string
    {
        if (function_exists('spl_object_id')) {
            return (string) spl_object_id($db);
        }

        return spl_object_hash($db);
    }
}

if (!function_exists('studentNotesTableExists')) {
    function studentNotesTableExists($db): bool
    {
        static $cache = [];

        if (!$db instanceof PDO) {
            return false;
        }

        $cacheKey = studentNotesCacheKey($db);
        if (array_key_exists($cacheKey, $cache)) {
            return $cache[$cacheKey];
        }

        try {
            $stmt = $db->query("SHOW TABLES LIKE 'student_notes'");
            $cache[$cacheKey] = $stmt && $stmt->rowCount() > 0;
        } catch (Exception $e) {
            error_log('Student notes table check failed: ' . $e->getMessage());
            $cache[$cacheKey] = false;
        }

        return $cache[$cacheKey];
    }
}

if (!function_exists('studentNoteNormalizeScopeType')) {
    function studentNoteNormalizeScopeType($scopeType): string
    {
        $scopeType = strtolower(trim((string) $scopeType));
        return in_array($scopeType, ['course', 'slide'], true) ? $scopeType : 'slide';
    }
}

if (!function_exists('studentNoteNormalizeSlideId')) {
    function studentNoteNormalizeSlideId(string $scopeType, $slideId): string
    {
        if ($scopeType === 'course') {
            return '';
        }

        return function_exists('courseBookmarkNormalizeSlideId')
            ? courseBookmarkNormalizeSlideId($slideId)
            : '';
    }
}

if (!function_exists('studentNoteNormalizeText')) {
    function studentNoteNormalizeText($noteText): string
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
}

if (!function_exists('studentNoteExcerpt')) {
    function studentNoteExcerpt(string $noteText, int $limit = 180): string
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

if (!function_exists('studentNoteBuildCourseUrl')) {
    function studentNoteBuildCourseUrl(array $row): string
    {
        $baseUrl = resolveStudentCourseUrl(
            (int) ($row['course_id'] ?? 0),
            (string) ($row['directory_name'] ?? ''),
            (string) ($row['html_content'] ?? '')
        );
        $basePath = rtrim(getBasePath(), '/');

        if ($basePath !== '' && strpos($baseUrl, '../') === 0) {
            $baseUrl = $basePath . '/' . ltrim(substr($baseUrl, 3), '/');
        } elseif ($basePath !== '' && !preg_match('#^(?:https?:)?/#', $baseUrl)) {
            $baseUrl = $basePath . '/student/' . ltrim($baseUrl, '/');
        }

        return $baseUrl;
    }
}

if (!function_exists('studentNoteBuildLaunchUrl')) {
    function studentNoteBuildLaunchUrl(array $row): string
    {
        $baseUrl = studentNoteBuildCourseUrl($row);
        $scopeType = studentNoteNormalizeScopeType($row['scope_type'] ?? 'slide');
        $slideId = studentNoteNormalizeSlideId($scopeType, $row['slide_id'] ?? '');

        if ($scopeType === 'slide' && $slideId !== '') {
            $separator = strpos($baseUrl, '?') === false ? '?' : '&';
            return $baseUrl . $separator . 'slide=' . rawurlencode($slideId);
        }

        return $baseUrl;
    }
}

if (!function_exists('studentNoteBuildEditUrl')) {
    function studentNoteBuildEditUrl(array $row): string
    {
        $launchUrl = studentNoteBuildLaunchUrl($row);
        $scopeType = studentNoteNormalizeScopeType($row['scope_type'] ?? 'slide');
        $separator = strpos($launchUrl, '?') === false ? '?' : '&';

        return $launchUrl . $separator . 'notes=1&note_scope=' . rawurlencode($scopeType);
    }
}

if (!function_exists('getStudentNotes')) {
    function getStudentNotes($db, int $userId, ?int $courseId = null, int $limit = 12): array
    {
        if (!studentNotesTableExists($db) || $userId <= 0) {
            return [];
        }

        $limit = max(1, min($limit, 250));
        $params = [$userId];
        $whereClause = 'WHERE n.user_id = ? AND c.is_active = 1';

        if ($courseId !== null && $courseId > 0) {
            $whereClause .= ' AND n.course_id = ?';
            $params[] = $courseId;
        }

        $sql = "
            SELECT
                n.id,
                n.user_id,
                n.course_id,
                n.scope_type,
                n.slide_id,
                n.slide_kind,
                n.slide_index,
                n.nav_label,
                n.note_text,
                n.created_at,
                n.updated_at,
                c.title AS course_title,
                c.directory_name,
                c.category,
                c.html_content
            FROM student_notes n
            JOIN courses c ON c.id = n.course_id
            {$whereClause}
            ORDER BY n.updated_at DESC, n.id DESC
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

            $scopeType = studentNoteNormalizeScopeType($row['scope_type'] ?? 'slide');
            $noteText = studentNoteNormalizeText($row['note_text'] ?? '');
            $slideKind = function_exists('courseBookmarkNormalizeSlideKind')
                ? courseBookmarkNormalizeSlideKind((string) ($row['slide_kind'] ?? 'content'))
                : 'content';
            $navLabel = function_exists('courseBookmarkNormalizeNavLabel')
                ? courseBookmarkNormalizeNavLabel((string) ($row['nav_label'] ?? ($scopeType === 'course' ? 'Course Note' : 'Saved Note')))
                : trim((string) ($row['nav_label'] ?? 'Saved Note'));

            $normalizedRow = [
                'id' => (int) ($row['id'] ?? 0),
                'course_id' => (int) ($row['course_id'] ?? 0),
                'course_title' => (string) ($row['course_title'] ?? 'Course'),
                'directory_name' => (string) ($row['directory_name'] ?? ''),
                'category' => (string) ($row['category'] ?? 'General'),
                'scope_type' => $scopeType,
                'scope_label' => $scopeType === 'course' ? 'Course Note' : 'Slide Note',
                'slide_id' => studentNoteNormalizeSlideId($scopeType, $row['slide_id'] ?? ''),
                'slide_kind' => $scopeType === 'course' ? '' : $slideKind,
                'slide_kind_label' => $scopeType === 'course'
                    ? 'Course Note'
                    : (function_exists('courseBookmarkKindLabel') ? courseBookmarkKindLabel($slideKind) : ucfirst($slideKind)),
                'slide_index' => $scopeType === 'course'
                    ? null
                    : (function_exists('courseBookmarkNormalizeSlideIndex') ? courseBookmarkNormalizeSlideIndex($row['slide_index'] ?? null) : null),
                'nav_label' => $navLabel !== '' ? $navLabel : ($scopeType === 'course' ? 'Course Note' : 'Saved Note'),
                'note_text' => $noteText,
                'note_excerpt' => studentNoteExcerpt($noteText),
                'created_at' => (string) ($row['created_at'] ?? ''),
                'updated_at' => (string) ($row['updated_at'] ?? ''),
                'html_content' => (string) ($row['html_content'] ?? ''),
            ];

            $normalizedRow['launch_url'] = studentNoteBuildLaunchUrl($normalizedRow);
            $normalizedRow['edit_url'] = studentNoteBuildEditUrl($normalizedRow);
            $results[] = $normalizedRow;
        }

        return $results;
    }
}

if (!function_exists('getStudentNoteLookupForCourse')) {
    function getStudentNoteLookupForCourse($db, int $userId, int $courseId): array
    {
        $notes = getStudentNotes($db, $userId, $courseId, 250);
        $lookup = [];

        foreach ($notes as $note) {
            $key = $note['scope_type'] . ':' . ($note['scope_type'] === 'course' ? '' : (string) ($note['slide_id'] ?? ''));
            $lookup[$key] = $note;
        }

        return $lookup;
    }
}

if (!function_exists('saveStudentNote')) {
    function saveStudentNote(
        $db,
        int $userId,
        int $courseId,
        string $scopeType,
        string $noteText,
        string $slideId = '',
        string $slideKind = '',
        ?int $slideIndex = null,
        string $navLabel = ''
    ): array {
        if (!$db instanceof PDO || !studentNotesTableExists($db) || $userId <= 0 || $courseId <= 0) {
            return ['success' => false, 'message' => 'Notes are not available.'];
        }

        $scopeType = studentNoteNormalizeScopeType($scopeType);
        $noteText = studentNoteNormalizeText($noteText);
        if ($noteText === '') {
            return ['success' => false, 'message' => 'Write a short note before saving.'];
        }

        $slideId = studentNoteNormalizeSlideId($scopeType, $slideId);
        if ($scopeType === 'slide' && $slideId === '') {
            return ['success' => false, 'message' => 'A valid slide note target is required.'];
        }

        $slideKind = $scopeType === 'slide' && function_exists('courseBookmarkNormalizeSlideKind')
            ? courseBookmarkNormalizeSlideKind($slideKind)
            : '';
        $slideIndex = $scopeType === 'slide' && function_exists('courseBookmarkNormalizeSlideIndex')
            ? courseBookmarkNormalizeSlideIndex($slideIndex)
            : null;
        $navLabel = $scopeType === 'slide' && function_exists('courseBookmarkNormalizeNavLabel')
            ? courseBookmarkNormalizeNavLabel($navLabel)
            : 'Course Note';

        $access = function_exists('courseBookmarkCheckAccess')
            ? courseBookmarkCheckAccess($db, $userId, $courseId)
            : ['allowed' => true];
        if (empty($access['allowed'])) {
            return ['success' => false, 'message' => 'Access denied.', 'reason' => (string) ($access['reason'] ?? 'forbidden')];
        }

        $sql = "
            INSERT INTO student_notes (
                user_id, course_id, scope_type, slide_id, slide_kind, slide_index, nav_label, note_text
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE
                slide_kind = VALUES(slide_kind),
                slide_index = VALUES(slide_index),
                nav_label = VALUES(nav_label),
                note_text = VALUES(note_text),
                updated_at = CURRENT_TIMESTAMP
        ";

        $stmt = $db->prepare($sql);
        $stmt->execute([
            $userId,
            $courseId,
            $scopeType,
            $slideId,
            $slideKind,
            $slideIndex,
            $navLabel,
            $noteText,
        ]);

        $lookup = getStudentNoteLookupForCourse($db, $userId, $courseId);
        $key = $scopeType . ':' . ($scopeType === 'course' ? '' : $slideId);

        return [
            'success' => true,
            'message' => 'Study note saved.',
            'note' => $lookup[$key] ?? null,
        ];
    }
}

if (!function_exists('deleteStudentNote')) {
    function deleteStudentNote($db, int $userId, int $courseId, string $scopeType, string $slideId = ''): array
    {
        if (!$db instanceof PDO || !studentNotesTableExists($db) || $userId <= 0 || $courseId <= 0) {
            return ['success' => false, 'message' => 'Notes are not available.'];
        }

        $scopeType = studentNoteNormalizeScopeType($scopeType);
        $slideId = studentNoteNormalizeSlideId($scopeType, $slideId);

        if ($scopeType === 'slide' && $slideId === '') {
            return ['success' => false, 'message' => 'A valid slide note target is required.'];
        }

        $access = function_exists('courseBookmarkCheckAccess')
            ? courseBookmarkCheckAccess($db, $userId, $courseId)
            : ['allowed' => true];
        if (empty($access['allowed'])) {
            return ['success' => false, 'message' => 'Access denied.', 'reason' => (string) ($access['reason'] ?? 'forbidden')];
        }

        $stmt = $db->prepare("
            DELETE FROM student_notes
            WHERE user_id = ? AND course_id = ? AND scope_type = ? AND slide_id = ?
            LIMIT 1
        ");
        $stmt->execute([$userId, $courseId, $scopeType, $slideId]);

        return [
            'success' => true,
            'message' => $stmt->rowCount() > 0 ? 'Study note removed.' : 'Nothing to remove.',
            'deleted' => $stmt->rowCount() > 0,
        ];
    }
}
