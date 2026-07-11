<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
require_once __DIR__ . '/course_publication.php';
require_once __DIR__ . '/base_path.php';

/**
 * Resolve the most appropriate student-facing launch URL for a course.
 * Prefer the static course entry point when available, otherwise fall back
 * to the dynamic viewer.
 */
if (!function_exists('resolveStudentCourseUrl')) {
    function resolveStudentCourseUrl($courseId, $directoryName = '', $htmlContent = '')
    {
        $courseId = (int) $courseId;
        $directoryName = trim((string) $directoryName);
        $htmlContent = (string) $htmlContent;

        // Harmony rule (matches production data: most EM modules are static course folders):
        // 1) Prefer published courses/{slug}/index.php for hand-authored modules.
        // 2) Fall back to student/view_course.php for CMS-created content stored only in
        //    courses.html_content (no published directory).
        if ($directoryName !== '' && isCourseDirectoryPublished($directoryName)) {
            return '../courses/' . rawurlencode($directoryName) . '/';
        }

        if (trim($htmlContent) !== '' || $courseId > 0) {
            return 'view_course.php?id=' . $courseId;
        }

        return 'view_course.php?id=' . $courseId;
    }
}

if (!function_exists('filterStudentCourseLaunchParams')) {
    function filterStudentCourseLaunchParams(array $params): array
    {
        $filtered = [];

        if (isset($params['slide'])) {
            $slide = trim((string) $params['slide']);
            if ($slide !== '' && strlen($slide) <= 80 && preg_match('/^[A-Za-z0-9_-]+$/', $slide)) {
                $filtered['slide'] = $slide;
            }
        }

        if (isset($params['review']) && (string) $params['review'] === '1') {
            $filtered['review'] = '1';
        }

        if (isset($params['notes']) && (string) $params['notes'] === '1') {
            $filtered['notes'] = '1';
        }

        if (isset($params['note_scope'])) {
            $scope = strtolower(trim((string) $params['note_scope']));
            if (in_array($scope, ['slide', 'course'], true)) {
                $filtered['note_scope'] = $scope;
            }
        }

        return $filtered;
    }
}

if (!function_exists('appendQueryParamsToStudentUrl')) {
    function appendQueryParamsToStudentUrl(string $baseUrl, array $params = []): string
    {
        $params = filterStudentCourseLaunchParams($params);
        if (empty($params)) {
            return $baseUrl;
        }

        $separator = !str_contains($baseUrl, '?') ? '?' : '&';
        return $baseUrl . $separator . http_build_query($params, '', '&', PHP_QUERY_RFC3986);
    }
}

if (!function_exists('buildStudentCourseLaunchUrl')) {
    function buildStudentCourseLaunchUrl($courseId, $directoryName = '', $htmlContent = '', array $params = [])
    {
        $courseId = (int) $courseId;
        $directoryName = trim((string) $directoryName);
        $basePath = rtrim(getBasePath(), '/');

        if ($directoryName !== '') {
            $baseUrl = ($basePath !== '' ? $basePath : '') . toCleanUrl('/student/access_course.php') . '?course=' . rawurlencode($directoryName);
            return appendQueryParamsToStudentUrl($baseUrl, $params);
        }

        $baseUrl = resolveStudentCourseUrl($courseId, $directoryName, $htmlContent);
        if ($basePath !== '' && strpos($baseUrl, '../') === 0) {
            $baseUrl = $basePath . '/' . ltrim(substr($baseUrl, 3), '/');
        } elseif ($basePath !== '' && !preg_match('#^(?:https?:)?/#', $baseUrl)) {
            $baseUrl = $basePath . '/student/' . ltrim($baseUrl, '/');
        }

        return appendQueryParamsToStudentUrl(toCleanUrl($baseUrl), $params);
    }
}
