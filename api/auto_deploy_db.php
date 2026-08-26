<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');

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
require_once __DIR__ . '/../includes/security.php';
// Ensure runtime guards (tmp/.htaccess etc) without full session overhead
if (is_file(__DIR__ . '/../bootstrap.php')) {
    // Load bootstrap guards idempotently but suppress its session/maintenance output for deploy endpoint
    $bootstrapGuards = function () {
        $guards = [
            __DIR__ . '/../tmp/.htaccess' => "Options -Indexes -MultiViews\nRequire all denied\n",
            __DIR__ . '/../logs/.htaccess' => "Options -Indexes -MultiViews\nRequire all denied\n",
            __DIR__ . '/../backups/.htaccess' => "Options -Indexes -MultiViews\nRequire all denied\n",
        ];
        foreach ($guards as $path => $contents) {
            if (is_dir(dirname($path)) && !file_exists($path)) {
                @file_put_contents($path, $contents, LOCK_EX);
            }
        }
    };
    $bootstrapGuards();
}

// Rate-limit deploy attempts per IP (even with a valid key, reduce abuse blast radius).
$clientIp = function_exists('getClientIP') ? getClientIP() : ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
if (!checkRateLimit('auto_deploy_' . $clientIp, 10, 600)) {
    respondJson(429, [
        'success' => false,
        'message' => 'Too many deployment requests. Try again later.'
    ]);
}

$expectedDeployKey = (string) EnvLoader::get('DEPLOY_KEY', '');
$providedDeployKey = (string) ($_SERVER['HTTP_X_DEPLOY_KEY'] ?? '');

if ($expectedDeployKey === '') {
    error_log('auto_deploy_db: DEPLOY_KEY is not configured.');
    respondJson(500, [
        'success' => false,
        'message' => 'DEPLOY_KEY is not configured on server.'
    ]);
}

// Constant-time compare; reject short/empty keys early without leaking length details.
if ($providedDeployKey === '' || !hash_equals($expectedDeployKey, $providedDeployKey)) {
    respondJson(401, [
        'success' => false,
        'message' => 'Unauthorized deployment request.'
    ]);
}

define('CLI_ACCESS', true);
$debug = class_exists('EnvLoader') && EnvLoader::isDebug();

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

    $payload = [
        'success' => $failedCount === 0,
        'message' => $failedCount > 0
            ? 'Database migration completed with failures.'
            : 'Database migration completed successfully.',
    ];
    // Only include detailed migration output in debug mode.
    if ($debug) {
        $payload['result'] = $result;
        $payload['output'] = $output;
    } else {
        $payload['failed'] = $failedCount;
    }

    respondJson($failedCount > 0 ? 500 : 200, $payload);
} catch (Throwable $e) {
    $output = trim((string) ob_get_clean());
    error_log('auto_deploy_db: ' . $e->getMessage() . ($output !== '' ? ' | ' . $output : ''));
    $payload = [
        'success' => false,
        'message' => 'Database migration failed.',
    ];
    if ($debug) {
        $payload['error'] = $e->getMessage();
        $payload['output'] = $output;
    }
    respondJson(500, $payload);
}

