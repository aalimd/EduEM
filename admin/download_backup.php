<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Secure backup download endpoint (admin only).
 */

require_once __DIR__ . '/../includes/auth.php';
checkRole('admin');
require_once __DIR__ . '/../includes/audit_log.php';

$filename = (string) ($_GET['file'] ?? '');
$filename = basename($filename);

if ($filename === '') {
    http_response_code(400);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Invalid backup file.';
    exit;
}

$allowed = preg_match('/\.(sql|sql\.gz|tar\.gz)\z/i', $filename) === 1;
if (!$allowed) {
    http_response_code(400);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Unsupported backup format.';
    exit;
}

$backupDir = realpath(__DIR__ . '/../backups');
$filePath = $backupDir ? realpath($backupDir . DIRECTORY_SEPARATOR . $filename) : false;

if (
    !$backupDir ||
    !$filePath ||
    strncmp($filePath, $backupDir . DIRECTORY_SEPARATOR, strlen($backupDir) + 1) !== 0 ||
    !is_file($filePath)
) {
    http_response_code(404);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Backup file not found.';
    exit;
}

try {
    $currentUser = getCurrentUser();
    AuditLog::log('backup', 'downloaded', $currentUser['id'] ?? null, 'backups', null, [
        'filename' => $filename
    ]);
} catch (Exception $e) {
    // Do not block downloads if audit logging fails.
}

$contentType = 'application/octet-stream';
if (preg_match('/\.sql\z/i', $filename)) {
    $contentType = 'application/sql';
} elseif (preg_match('/\.gz\z/i', $filename)) {
    $contentType = 'application/gzip';
}

header('X-Content-Type-Options: nosniff');
header('Content-Type: ' . $contentType);
if (!function_exists('buildSafeContentDisposition')) {
    require_once __DIR__ . '/../includes/security.php';
}
header('Content-Disposition: ' . buildSafeContentDisposition($filename));
$size = @filesize($filePath);
if (is_int($size) && $size > 0) {
    header('Content-Length: ' . $size);
}
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

while (ob_get_level() > 0) {
    ob_end_clean();
}

readfile($filePath);
exit;
