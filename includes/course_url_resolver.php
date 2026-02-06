<?php

/**
 * Resolve the most appropriate student-facing launch URL for a course.
 * Prefer the static course entry point when available, otherwise fall back
 * to the dynamic viewer.
 */
if (!function_exists('resolveStudentCourseUrl')) {
    function resolveStudentCourseUrl($courseId, $directoryName = '')
    {
        $courseId = (int) $courseId;
        $directoryName = trim((string) $directoryName);

        if ($directoryName !== '' && $directoryName === basename($directoryName)) {
            $coursesRoot = realpath(__DIR__ . '/../courses');
            $courseFilePath = realpath(__DIR__ . '/../courses/' . $directoryName . '/index.php');

            if (
                $coursesRoot !== false &&
                $courseFilePath !== false &&
                is_file($courseFilePath) &&
                strpos($courseFilePath, $coursesRoot . DIRECTORY_SEPARATOR) === 0
            ) {
                return '../courses/' . rawurlencode($directoryName) . '/';
            }
        }

        return 'view_course.php?id=' . $courseId;
    }
}
