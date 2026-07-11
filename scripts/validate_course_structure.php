<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Active wrapper for the course validation tool.
 * - Direct HTTP access to this file is blocked (CLI-only entry).
 * - May be included by admin/validate_courses.php as a library.
 */

// Block only when this file is the web entrypoint (not when included).
if (PHP_SAPI !== 'cli' && !defined('CLI_ACCESS') && !defined('COURSE_VALIDATOR_LIB')) {
    $self = realpath(__FILE__);
    $script = isset($_SERVER['SCRIPT_FILENAME']) ? realpath((string) $_SERVER['SCRIPT_FILENAME']) : false;
    if ($self && $script && $self === $script) {
        http_response_code(403);
        header('Content-Type: text/plain; charset=utf-8');
        exit("403 Forbidden: This script is CLI-only.\n");
    }
}

require_once __DIR__ . '/archive/validate_course_structure.php';
