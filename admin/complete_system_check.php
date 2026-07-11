<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Legacy "complete" system check entry.
 * Redirects to the comprehensive system check (single maintained tool).
 */
require_once __DIR__ . '/../bootstrap.php';
checkRole('admin');
requireFullActivation();

$query = isset($_SERVER['QUERY_STRING']) && $_SERVER['QUERY_STRING'] !== ''
    ? ('?' . $_SERVER['QUERY_STRING'])
    : '';
header('Location: comprehensive_system_check.php' . $query, true, 302);
exit;
