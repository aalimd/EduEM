<?php

require_once __DIR__ . '/course_publication.php';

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

        if ($directoryName !== '' && isCourseDirectoryPublished($directoryName)) {
            return '../courses/' . rawurlencode($directoryName) . '/';
        }

        return 'view_course.php?id=' . $courseId;
    }
}
