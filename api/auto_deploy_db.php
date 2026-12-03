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

// Enforce a minimum key strength so a weak DEPLOY_KEY cannot be brute-forced.
// 32 chars is the shortest sane value for a machine token guarding migrations.
if (strlen($expectedDeployKey) < 32) {
    error_log('auto_deploy_db: DEPLOY_KEY is too short (<32 chars); refusing to run.');
    respondJson(500, [
        'success' => false,
        'message' => 'DEPLOY_KEY is too weak; it must be at least 32 characters.'
    ]);
}

// Cap the presented key length so a huge header cannot be used for DoS.
if (strlen($providedDeployKey) > 512) {
    respondJson(401, [
        'success' => false,
        'message' => 'Unauthorized deployment request.'
    ]);
}

// Constant-time compare on fixed-length digests so neither the value nor the
// length of the expected key leaks through timing. hash_equals() on raw strings
// short-circuits on differing lengths; comparing SHA-256 digests does not.
$expectedDigest = hash('sha256', $expectedDeployKey);
$providedDigest = hash('sha256', $providedDeployKey);
if ($providedDeployKey === '' || !hash_equals($expectedDigest, $providedDigest)) {
    // Audit the failed attempt (best-effort; never fatal).
    try {
        if (is_file(__DIR__ . '/../includes/audit_log.php')) {
            require_once __DIR__ . '/../includes/audit_log.php';
            if (class_exists('AuditLog')) {
                AuditLog::logSystemAction('auto_deploy_denied', null, [
                    'ip' => $clientIp,
                    'reason' => 'invalid_or_empty_key',
                ]);
            }
        }
    } catch (\Throwable $e) {
        error_log('auto_deploy_db: audit log failed: ' . $e->getMessage());
    }
    respondJson(401, [
        'success' => false,
        'message' => 'Unauthorized deployment request.'
    ]);
}

// Audit the authorized deploy run start.
try {
    if (is_file(__DIR__ . '/../includes/audit_log.php')) {
        require_once __DIR__ . '/../includes/audit_log.php';
        if (class_exists('AuditLog')) {
            AuditLog::logSystemAction('auto_deploy_run', null, ['ip' => $clientIp]);
        }
    }
} catch (\Throwable $e) {
    error_log('auto_deploy_db: audit log failed: ' . $e->getMessage());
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

