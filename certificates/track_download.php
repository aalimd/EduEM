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
$certificate = getCertificateById($cert_id);

if (!$certificate) {
    http_response_code(404);
    exit;
}

// Verify access - only the owner, admin, supervisor, or instructor can track
if ($user['role'] !== 'admin' && $user['role'] !== 'supervisor' && $certificate['user_id'] !== $user['id']) {
    http_response_code(403);
    exit;
}

trackCertificateDownload($cert_id);

http_response_code(200);
echo json_encode(['ok' => true]);
