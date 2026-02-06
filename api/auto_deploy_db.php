<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

function respondJson(int $statusCode, array $payload): void
{
    http_response_code($statusCode);
    echo json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    respondJson(405, [
        'success' => false,
        'message' => 'Method not allowed. Use POST.'
    ]);
}

require_once __DIR__ . '/../config/env.php';

$expectedDeployKey = (string) EnvLoader::get('DEPLOY_KEY', '');
$providedDeployKey = (string) ($_SERVER['HTTP_X_DEPLOY_KEY'] ?? '');

if ($expectedDeployKey === '') {
    error_log('auto_deploy_db: DEPLOY_KEY is not configured.');
    respondJson(500, [
        'success' => false,
        'message' => 'DEPLOY_KEY is not configured on server.'
    ]);
}

if ($providedDeployKey === '' || !hash_equals($expectedDeployKey, $providedDeployKey)) {
    respondJson(401, [
        'success' => false,
        'message' => 'Unauthorized deployment request.'
    ]);
}

define('CLI_ACCESS', true);

ob_start();
try {
    require_once __DIR__ . '/../scripts/apply_db_updates.php';

    if (!function_exists('runDatabaseUpdates')) {
        throw new RuntimeException('Migration runner is not available.');
    }

    $result = runDatabaseUpdates('apply');
    $output = trim((string) ob_get_clean());

    $failedCount = 0;
    if (is_array($result) && isset($result['failed'])) {
        $failedCount = (int) $result['failed'];
    }

    if ($failedCount > 0) {
        respondJson(500, [
            'success' => false,
            'message' => 'Database migration completed with failures.',
            'result' => $result,
            'output' => $output
        ]);
    }

    respondJson(200, [
        'success' => true,
        'message' => 'Database migration completed successfully.',
        'result' => $result,
        'output' => $output
    ]);
} catch (Throwable $e) {
    $output = trim((string) ob_get_clean());
    error_log('auto_deploy_db: ' . $e->getMessage());
    respondJson(500, [
        'success' => false,
        'message' => 'Database migration failed.',
        'error' => $e->getMessage(),
        'output' => $output
    ]);
}

