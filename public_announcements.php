<?php

require_once __DIR__ . '/config/env.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/services/announcement_service.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store, max-age=0');

$requestMethod = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));
if ($requestMethod !== 'GET') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'error' => 'Method not allowed',
    ]);
    exit;
}

$placement = trim((string) ($_GET['placement'] ?? ''));
$locale = trim((string) ($_GET['locale'] ?? 'en'));
$limit = isset($_GET['limit']) ? (int) $_GET['limit'] : null;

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
