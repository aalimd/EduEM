<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Deprecated simple courses page.
 * Redirects to the primary courses page so enrollment/subscription checks stay unified.
 */
require_once __DIR__ . '/../bootstrap.php';
requireLoginAndRole('student');
header('Location: courses.php', true, 302);
exit;
