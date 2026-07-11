<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Course Roles Metadata
 * Defines constants and helpers for course roles (live, demo, template)
 */

if (!defined('COURSE_ROLE_LIVE')) define('COURSE_ROLE_LIVE', 'live');
if (!defined('COURSE_ROLE_DEMO')) define('COURSE_ROLE_DEMO', 'demo');
if (!defined('COURSE_ROLE_TEMPLATE')) define('COURSE_ROLE_TEMPLATE', 'template');

/**
 * Get the role of a course. Defaults to 'live' if not found.
 * Reads from the $courseRole variable in the course's index.php file.
 *
 * @param string $directoryName Course directory name
 * @return string The course role (e.g., 'live', 'demo', 'template')
 */
function getCourseRole($directoryName) {
    if (empty($directoryName)) return COURSE_ROLE_LIVE;
    
    $indexPath = __DIR__ . '/../courses/' . $directoryName . '/index.php';
    if (!file_exists($indexPath)) return COURSE_ROLE_LIVE;
    
    $content = file_get_contents($indexPath);
    
    // Look for $courseRole = 'something';
    if (preg_match('/\$courseRole\s*=\s*[\'"]([a-zA-Z0-9_]+)[\'"]\s*;/', $content, $matches)) {
        return strtolower($matches[1]);
    }
    
    return COURSE_ROLE_LIVE;
}

/**
 * Check if a course role allows it to be synced to the master catalog
 *
 * @param string $role The course role
 * @return bool True if syncable, false otherwise
 */
function isCourseRoleSyncable($role) {
    return $role !== COURSE_ROLE_DEMO && $role !== COURSE_ROLE_TEMPLATE;
}
