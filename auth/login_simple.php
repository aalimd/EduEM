<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Deprecated alternate login entry.
 * Redirects to the primary hardened login flow to avoid dual maintenance surface.
 */
header('Location: login.php' . (isset($_SERVER['QUERY_STRING']) && $_SERVER['QUERY_STRING'] !== ''
    ? ('?' . $_SERVER['QUERY_STRING'])
    : ''), true, 302);
exit;
