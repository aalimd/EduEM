<?php
/**
 * Session heartbeat — extends last_activity for authenticated users.
 */
require_once __DIR__ . '/../bootstrap.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Robots-Tag: noindex');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST' && ($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

if (!SessionManager::isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit;
}

// Light rate limit to reduce abuse (per session)
if (function_exists('checkRateLimit') || file_exists(__DIR__ . '/../includes/security.php')) {
    require_once __DIR__ . '/../includes/security.php';
    $uid = (int) ($_SESSION['user_id'] ?? 0);
    if ($uid > 0 && !checkRateLimit('heartbeat_' . $uid, 60, 60)) {
        http_response_code(429);
        echo json_encode(['success' => false, 'message' => 'Too many requests']);
        exit;
    }
}

$_SESSION['last_activity'] = time();

echo json_encode(['success' => true, 'time' => time()]);
