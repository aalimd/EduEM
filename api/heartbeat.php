<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Session heartbeat — extends last_activity for authenticated users.
 */

declare(strict_types=1);

require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../includes/api_response.php';

header('X-Robots-Tag: noindex');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
if ($method !== 'POST' && $method !== 'GET') {
    ApiResponse::methodNotAllowed();
}

if (!SessionManager::isLoggedIn()) {
    ApiResponse::unauthorized('Not authenticated');
}

if (function_exists('checkRateLimit') || is_file(__DIR__ . '/../includes/security.php')) {
    require_once __DIR__ . '/../includes/security.php';
    $uid = (int) ($_SESSION['user_id'] ?? 0);
    if ($uid > 0 && function_exists('checkRateLimit') && !checkRateLimit('heartbeat_' . $uid, 60, 60)) {
        ApiResponse::sendError('Too many requests', 'RATE_LIMITED', [], 429);
    }
}

$_SESSION['last_activity'] = time();

ApiResponse::sendSuccess('OK', ['time' => time()]);
