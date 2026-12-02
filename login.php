<?php
/**
 * Compatibility shim — login lives at auth/login.php
 * Keeps /login.php and extensionless /login working.
 */
$qs = isset($_SERVER['QUERY_STRING']) && $_SERVER['QUERY_STRING'] !== ''
    ? ('?' . $_SERVER['QUERY_STRING'])
    : '';
header('Location: auth/login.php' . $qs, true, 302);
exit;
