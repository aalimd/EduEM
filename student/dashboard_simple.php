<?php
/**
 * Deprecated simple student dashboard.
 * Redirects to the primary dashboard so security/activation gates stay unified.
 */
require_once __DIR__ . '/../bootstrap.php';
requireLoginAndRole('student');
header('Location: dashboard.php', true, 302);
exit;
