<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Public platform version probe (no secrets).
 * Useful after PHP upgrades: open /api/version
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/php_requirements.php';

$payload = [
    'success' => true,
    'app' => 'EM Edu Platform',
    'code' => 'EduBasic',
    'app_version' => EDUBASIC_APP_VERSION,
    'php' => [
        'version' => PHP_VERSION,
        'sapi' => PHP_SAPI,
        'min_required' => EDUBASIC_MIN_PHP,
        'satisfied' => edubasic_php_version_ok(),
        'missing_extensions' => edubasic_missing_extensions(),
    ],
    'timestamp' => gmdate('c'),
];

// Composer platform metadata when available
$autoload = dirname(__DIR__) . '/vendor/autoload.php';
if (is_file($autoload)) {
    require_once $autoload;
    if (class_exists(\EduBasic\Foundation\Version::class)) {
        $payload['platform'] = \EduBasic\Foundation\Version::summary();
    }
}

if (!headers_sent()) {
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}

http_response_code($payload['php']['satisfied'] ? 200 : 500);
echo json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
