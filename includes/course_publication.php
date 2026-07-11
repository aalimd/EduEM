<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
declare(strict_types=1);

if (!function_exists('getCourseDirectoryIndexPath')) {
    function getCourseDirectoryIndexPath(string $directoryName): ?string
    {
        $directoryName = trim($directoryName);
        if ($directoryName === '' || $directoryName !== basename($directoryName)) {
            return null;
        }

        static $pathCache = [];
        if (array_key_exists($directoryName, $pathCache)) {
            return $pathCache[$directoryName];
        }

        $coursesRoot = realpath(__DIR__ . '/../courses');
        $courseFilePath = realpath(__DIR__ . '/../courses/' . $directoryName . '/index.php');

        if (
            $coursesRoot === false ||
            $courseFilePath === false ||
            !is_file($courseFilePath) ||
            strpos($courseFilePath, $coursesRoot . DIRECTORY_SEPARATOR) !== 0
        ) {
            $pathCache[$directoryName] = null;
            return null;
        }

        $pathCache[$directoryName] = $courseFilePath;
        return $courseFilePath;
    }
}

if (!function_exists('isCourseDirectoryPublished')) {
    function isCourseDirectoryPublished(string $directoryName): bool
    {
        $courseFilePath = getCourseDirectoryIndexPath($directoryName);
        if ($courseFilePath === null) {
            return false;
        }

        static $publishabilityCache = [];
        if (array_key_exists($courseFilePath, $publishabilityCache)) {
            return $publishabilityCache[$courseFilePath];
        }

        $content = (string) file_get_contents($courseFilePath);
        $isPublished = !preg_match('/\$publishable\s*=\s*false\s*;/', $content);

        require_once __DIR__ . '/course_roles.php';
        $role = getCourseRole($directoryName);
        if (!isCourseRoleSyncable($role)) {
            $isPublished = false;
        }

        $publishabilityCache[$courseFilePath] = $isPublished;
        return $isPublished;
    }
}

if (!function_exists('isCourseStudentLaunchable')) {
    function isCourseStudentLaunchable(string $directoryName = '', string $htmlContent = ''): bool
    {
        $directoryName = trim($directoryName);

        // Published static module (primary for hand-authored EM courses).
        if ($directoryName !== '' && getCourseDirectoryIndexPath($directoryName) !== null) {
            return isCourseDirectoryPublished($directoryName);
        }

        // CMS-created content living only in the database.
        return trim($htmlContent) !== '';
    }
}
