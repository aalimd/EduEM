<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
require_once __DIR__ . '/config/env.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/includes/services/announcement_service.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store, max-age=0');
header('X-Robots-Tag: noindex');

$requestMethod = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));
if ($requestMethod !== 'GET') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'error' => 'Method not allowed',
    ]);
    exit;
}

// Basic abuse protection for public endpoint
$clientIP = getClientIP();
if (!checkRateLimit('public_announcements_' . $clientIP, 120, 60)) {
    http_response_code(429);
    echo json_encode([
        'success' => false,
        'error' => 'Too many requests',
    ]);
    exit;
}

$placement = trim((string) ($_GET['placement'] ?? ''));
if (strlen($placement) > 64) {
    $placement = substr($placement, 0, 64);
}
// Restrict placement keys to safe slug characters.
if ($placement !== '' && !preg_match('/^[a-zA-Z0-9_-]+$/', $placement)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => 'Invalid placement',
    ]);
    exit;
}

$locale = trim((string) ($_GET['locale'] ?? 'en'));
$limit = isset($_GET['limit']) ? (int) $_GET['limit'] : null;
if ($limit !== null) {
    $limit = max(1, min(10, $limit));
}

$service = new AnnouncementService();

try {
    $items = $service->getPublicAnnouncements($placement, $locale, $limit);
    echo json_encode([
        'success' => true,
        'data' => [
            'placement' => $placement,
            'locale' => strtolower($locale) === 'ar' ? 'ar' : 'en',
            'items' => $items,
            'count' => count($items),
        ],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => EnvLoader::isDebug() ? $e->getMessage() : 'Unable to load announcements.',
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
}
