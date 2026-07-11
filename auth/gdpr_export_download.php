<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * GDPR Export Download (Authenticated)
 *
 * Streams a previously generated GDPR export JSON file.
 * Access is restricted to:
 * - The user who owns the export request, OR
 * - Admins
 */

require_once __DIR__ . '/../includes/auth.php';
requireLogin();

$db = getDB();
if (!$db) {
    http_response_code(500);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Database connection failed.';
    exit;
}

$requestId = filter_input(INPUT_GET, 'request_id', FILTER_VALIDATE_INT);
if (!$requestId) {
    http_response_code(400);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Invalid request.';
    exit;
}

try {
    $stmt = $db->prepare("SELECT id, user_id, request_type, status, file_path FROM gdpr_requests WHERE id = ? LIMIT 1");
    $stmt->execute([$requestId]);
    $request = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    http_response_code(500);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Failed to load export request.';
    exit;
}

if (
    !$request ||
    ($request['request_type'] ?? '') !== 'export' ||
    ($request['status'] ?? '') !== 'completed' ||
    empty($request['file_path'])
) {
    http_response_code(404);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Export not found.';
    exit;
}

$currentUser = SessionManager::getCurrentUser();
$currentUserId = (int) ($currentUser['id'] ?? 0);
$currentRole = (string) ($currentUser['role'] ?? '');
$isAdmin = ($currentRole === 'admin');

if (!$isAdmin && $currentUserId !== (int) $request['user_id']) {
    error_log("GDPR export download blocked. request_id={$requestId} user_id={$currentUserId}");
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Not authorized.';
    exit;
}

// Do not trust stored paths; only allow a filename.
$filename = basename((string) $request['file_path']);
if ($filename === '' || !preg_match('/\\.json\\z/i', $filename)) {
    http_response_code(404);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Export file not available.';
    exit;
}

// Same candidate locations as the exporter (admin/gdpr_compliance.php).
$dirs = [];
$sysTempDir = (string) @sys_get_temp_dir();
if ($sysTempDir !== '') {
    $dirs[] = rtrim($sysTempDir, '/\\') . DIRECTORY_SEPARATOR . 'edubasic_gdpr_exports';
}
$dirs[] = __DIR__ . '/../tmp/gdpr_exports';
// Backward compatibility (older exports may have been stored here).
$dirs[] = __DIR__ . '/../exports';

$filePath = null;
foreach ($dirs as $dir) {
    $root = realpath((string) $dir);
    if ($root === false || !is_dir($root)) {
        // Directory may not exist yet for this environment.
        continue;
    }
    $candidate = $root . DIRECTORY_SEPARATOR . $filename;
    $resolved = realpath($candidate);
    if ($resolved === false || !is_file($resolved)) {
        continue;
    }
    $rootNorm = rtrim(str_replace('\\', '/', $root), '/');
    $resolvedNorm = str_replace('\\', '/', $resolved);
    // Containment: resolved file must remain under the export directory root.
    if ($resolvedNorm === $rootNorm || strpos($resolvedNorm, $rootNorm . '/') === 0) {
        $filePath = $resolved;
        break;
    }
}

if (!$filePath) {
    http_response_code(404);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Export file missing.';
    exit;
}

// Stream file
header('X-Content-Type-Options: nosniff');
header('Content-Type: application/json; charset=utf-8');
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

