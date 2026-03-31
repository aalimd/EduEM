<?php
/**
 * Track Certificate Download
 * AJAX endpoint to track PDF downloads
 */

require_once '../includes/auth.php';
require_once '../includes/certificate_functions.php';
requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit;
}

$cert_id = isset($_GET['cert_id']) ? (int) $_GET['cert_id'] : 0;
if ($cert_id <= 0) {
    http_response_code(400);
    exit;
}

$user = getCurrentUser();
$db = getDB();
$certificate = getCertificateById($cert_id);

if (!$certificate) {
    http_response_code(404);
    exit;
}

// Verify access - only the owner, admin, supervisor, or the course instructor can track
$certificateUserId = (int) ($certificate['user_id'] ?? $certificate['student_id'] ?? 0);
$canAccess = in_array($user['role'] ?? '', ['admin', 'supervisor'], true) || $certificateUserId === (int) ($user['id'] ?? 0);
if (!$canAccess && ($user['role'] ?? '') === 'instructor') {
    $stmt = $db->prepare("SELECT id FROM courses WHERE id = ? AND instructor_id = ?");
    $stmt->execute([$certificate['course_id'], $user['id']]);
    $canAccess = (bool) $stmt->fetch();
}
if (!$canAccess) {
    http_response_code(403);
    exit;
}

trackCertificateDownload($cert_id);

http_response_code(200);
echo json_encode(['ok' => true]);
