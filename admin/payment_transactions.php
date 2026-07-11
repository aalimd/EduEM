<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
// ALIAS: Redirects legacy payment transactions links to the unified payment center
require_once '../includes/auth.php';
checkRole('admin');
requireFullActivation();

$query = isset($_SERVER['QUERY_STRING']) && $_SERVER['QUERY_STRING'] !== ''
    ? ('?' . $_SERVER['QUERY_STRING'])
    : '';
header('Location: payment_center.php' . $query);
exit;
