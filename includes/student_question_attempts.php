<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
require_once __DIR__ . '/course_url_resolver.php';

if (!function_exists('studentQuestionAttemptsCacheKey')) {
    function studentQuestionAttemptsCacheKey($db): string
    {
        if (function_exists('spl_object_id')) {
            return (string) spl_object_id($db);
        }

        return spl_object_hash($db);
    }
}

if (!function_exists('studentQuestionAttemptsTableExists')) {
    function studentQuestionAttemptsTableExists($db): bool
    {
        static $cache = [];

        if (!$db instanceof PDO) {
            return false;
        }

        $cacheKey = studentQuestionAttemptsCacheKey($db);
        if (array_key_exists($cacheKey, $cache)) {
            return $cache[$cacheKey];
        }

        try {
            $stmt = $db->query("SHOW TABLES LIKE 'student_question_attempts'");
            $cache[$cacheKey] = $stmt && $stmt->rowCount() > 0;
        } catch (Exception $e) {
            error_log('Student question attempts table check failed: ' . $e->getMessage());
            $cache[$cacheKey] = false;
        }

        return $cache[$cacheKey];
    }
}

if (!function_exists('studentQuestionAttemptNormalizeKey')) {
    function studentQuestionAttemptNormalizeKey($value): string
    {
        $value = trim((string) $value);
        if ($value === '' || strlen($value) > 180) {
            return '';
        }

        return preg_match('/^[A-Za-z0-9:_-]+$/', $value) ? $value : '';
    }
}

if (!function_exists('studentQuestionAttemptNormalizeText')) {
    function studentQuestionAttemptNormalizeText($value, int $limit = 500): string
    {
        $text = html_entity_decode(strip_tags((string) $value), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = trim(preg_replace('/\s+/u', ' ', $text) ?? $text);

        if ($text === '') {
            return '';
        }

        if (function_exists('mb_substr')) {
            return mb_substr($text, 0, max(1, $limit));
        }

        return substr($text, 0, max(1, $limit));
    }
}

if (!function_exists('studentQuestionAttemptExcerpt')) {
    function studentQuestionAttemptExcerpt(string $value, int $limit = 180): string
    {
        if ($value === '') {
            return '';
        }

        if (function_exists('mb_strlen') && function_exists('mb_substr')) {
            if (mb_strlen($value) <= $limit) {
                return $value;
            }

            return rtrim(mb_substr($value, 0, max(1, $limit - 1))) . '…';
        }

        if (strlen($value) <= $limit) {
            return $value;
        }

        return rtrim(substr($value, 0, max(1, $limit - 1))) . '…';
    }
}

if (!function_exists('studentQuestionAttemptNormalizeSlideId')) {
    function studentQuestionAttemptNormalizeSlideId($value): string
    {
        $value = trim((string) $value);
        if ($value === '' || strlen($value) > 80) {
            return '';
        }

        return preg_match('/^[A-Za-z0-9_-]+$/', $value) ? $value : '';
    }
}

if (!function_exists('studentQuestionAttemptNormalizeSlideIndex')) {
    function studentQuestionAttemptNormalizeSlideIndex($value): ?int
    {
        if (!is_numeric($value)) {
            return null;
        }

        $value = (int) $value;
        if ($value <= 0) {
            return null;
        }

        return min($value, 5000);
    }
}

if (!function_exists('studentQuestionAttemptCheckAccess')) {
    function studentQuestionAttemptCheckAccess($db, int $userId, int $courseId): array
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

if (!function_exists('studentQuestionAttemptBuildLaunchUrl')) {
    function studentQuestionAttemptBuildLaunchUrl(array $row): string
    {
        $params = [];
        $slideId = studentQuestionAttemptNormalizeSlideId($row['slide_id'] ?? '');
        if ($slideId !== '') {
            $params['slide'] = $slideId;
        }

        return buildStudentCourseLaunchUrl(
            (int) ($row['course_id'] ?? 0),
            (string) ($row['directory_name'] ?? ''),
            (string) ($row['html_content'] ?? ''),
            $params
        );
    }
}

if (!function_exists('recordStudentQuestionAttempt')) {
    function recordStudentQuestionAttempt($db, int $userId, array $payload): array
    {
        if (!studentQuestionAttemptsTableExists($db)) {
            return [
                'success' => false,
                'reason' => 'feature_unavailable',
                'message' => 'Question review is not available yet.',
            ];
        }

        $courseId = (int) ($payload['course_id'] ?? 0);
        $questionKey = studentQuestionAttemptNormalizeKey($payload['question_key'] ?? '');
        $questionPrompt = studentQuestionAttemptNormalizeText($payload['question_prompt'] ?? '', 500);
        $selectedAnswerKey = studentQuestionAttemptNormalizeText($payload['selected_answer_key'] ?? '', 32);
        $selectedAnswerText = studentQuestionAttemptNormalizeText($payload['selected_answer_text'] ?? '', 255);
        $correctAnswerKey = studentQuestionAttemptNormalizeText($payload['correct_answer_key'] ?? '', 32);
        $correctAnswerText = studentQuestionAttemptNormalizeText($payload['correct_answer_text'] ?? '', 255);
        $explanation = studentQuestionAttemptNormalizeText($payload['explanation'] ?? '', 2000);
        $slideId = studentQuestionAttemptNormalizeSlideId($payload['slide_id'] ?? '');
        $slideIndex = studentQuestionAttemptNormalizeSlideIndex($payload['slide_index'] ?? null);
        $navLabel = studentQuestionAttemptNormalizeText($payload['nav_label'] ?? '', 255);
        $isCorrect = !empty($payload['is_correct']) ? 1 : 0;

        if ($userId <= 0 || $courseId <= 0 || $questionKey === '' || $questionPrompt === '' || $selectedAnswerKey === '' || $correctAnswerKey === '') {
            return [
                'success' => false,
                'reason' => 'invalid_request',
                'message' => 'Invalid question attempt payload.',
            ];
        }

        $access = studentQuestionAttemptCheckAccess($db, $userId, $courseId);
        if (($access['allowed'] ?? false) !== true) {
            $reason = (string) ($access['reason'] ?? 'access_denied');
            $messages = [
                'subscription_required' => 'An active subscription is required before quiz review can be recorded.',
                'enrollment_required' => 'Enroll in the course before quiz review can be recorded.',
            ];

            return [
                'success' => false,
                'reason' => $reason,
                'message' => $messages[$reason] ?? 'Course access is required before quiz review can be recorded.',
            ];
        }

        $stmt = $db->prepare("
            INSERT INTO student_question_attempts (
                user_id,
                course_id,
                question_key,
                question_prompt,
                selected_answer_key,
                selected_answer_text,
                correct_answer_key,
                correct_answer_text,
                explanation,
                slide_id,
                slide_index,
                nav_label,
                is_correct
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $userId,
            $courseId,
            $questionKey,
            $questionPrompt,
            $selectedAnswerKey,
            $selectedAnswerText,
            $correctAnswerKey,
            $correctAnswerText,
            $explanation,
            $slideId !== '' ? $slideId : null,
            $slideIndex,
            $navLabel !== '' ? $navLabel : null,
            $isCorrect,
        ]);

        return [
            'success' => true,
            'attempt_id' => (int) $db->lastInsertId(),
        ];
    }
}

if (!function_exists('getStudentWeakQuestionReview')) {
    function getStudentWeakQuestionReview($db, int $userId, int $limit = 4): array
    {
        if (!studentQuestionAttemptsTableExists($db) || $userId <= 0) {
            return [];
        }

        $limit = max(1, min($limit, 25));
        $sql = "
            SELECT
                a.id,
                a.user_id,
                a.course_id,
                a.question_key,
                a.question_prompt,
                a.selected_answer_key,
                a.selected_answer_text,
                a.correct_answer_key,
                a.correct_answer_text,
                a.explanation,
                a.slide_id,
                a.slide_index,
                a.nav_label,
                a.is_correct,
                a.created_at,
                c.title AS course_title,
                c.directory_name,
                c.category,
                c.html_content
            FROM student_question_attempts a
            INNER JOIN (
                SELECT question_key, MAX(id) AS latest_id
                FROM student_question_attempts
                WHERE user_id = ?
                GROUP BY question_key
            ) latest ON latest.latest_id = a.id
            JOIN courses c ON c.id = a.course_id
            WHERE a.user_id = ? AND a.is_correct = 0 AND c.is_active = 1
            ORDER BY a.created_at DESC, a.id DESC
            LIMIT {$limit}
        ";

        $stmt = $db->prepare($sql);
        $stmt->execute([$userId, $userId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
        $results = [];

        foreach ($rows as $row) {
            if (function_exists('hasAccessToCourse') && !hasAccessToCourse($userId, (int) ($row['course_id'] ?? 0))) {
                continue;
            }

            $questionPrompt = studentQuestionAttemptNormalizeText($row['question_prompt'] ?? '', 500);
            $selectedAnswerKey = studentQuestionAttemptNormalizeText($row['selected_answer_key'] ?? '', 32);
            $selectedAnswerText = studentQuestionAttemptNormalizeText($row['selected_answer_text'] ?? '', 255);
            $correctAnswerKey = studentQuestionAttemptNormalizeText($row['correct_answer_key'] ?? '', 32);
            $correctAnswerText = studentQuestionAttemptNormalizeText($row['correct_answer_text'] ?? '', 255);
            $explanation = studentQuestionAttemptNormalizeText($row['explanation'] ?? '', 2000);
            $navLabel = studentQuestionAttemptNormalizeText($row['nav_label'] ?? '', 255);

            $normalizedRow = [
                'id' => (int) ($row['id'] ?? 0),
                'course_id' => (int) ($row['course_id'] ?? 0),
                'course_title' => (string) ($row['course_title'] ?? 'Course'),
                'directory_name' => (string) ($row['directory_name'] ?? ''),
                'category' => (string) ($row['category'] ?? 'General'),
                'question_key' => studentQuestionAttemptNormalizeKey($row['question_key'] ?? ''),
                'question_prompt' => $questionPrompt,
                'question_excerpt' => studentQuestionAttemptExcerpt($questionPrompt, 180),
                'selected_answer_key' => $selectedAnswerKey,
                'selected_answer_text' => $selectedAnswerText,
                'selected_answer_label' => trim($selectedAnswerKey . ($selectedAnswerText !== '' ? '. ' . $selectedAnswerText : '')),
                'correct_answer_key' => $correctAnswerKey,
                'correct_answer_text' => $correctAnswerText,
                'correct_answer_label' => trim($correctAnswerKey . ($correctAnswerText !== '' ? '. ' . $correctAnswerText : '')),
                'explanation' => $explanation,
                'explanation_excerpt' => studentQuestionAttemptExcerpt($explanation, 200),
                'slide_id' => studentQuestionAttemptNormalizeSlideId($row['slide_id'] ?? ''),
                'slide_index' => studentQuestionAttemptNormalizeSlideIndex($row['slide_index'] ?? null),
                'nav_label' => $navLabel !== '' ? $navLabel : 'Knowledge Check',
                'created_at' => (string) ($row['created_at'] ?? ''),
                'html_content' => (string) ($row['html_content'] ?? ''),
            ];

            $normalizedRow['launch_url'] = studentQuestionAttemptBuildLaunchUrl($normalizedRow);
            $results[] = $normalizedRow;
        }

        return $results;
    }
}
