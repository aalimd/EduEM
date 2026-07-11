<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
declare(strict_types=1);

if (PHP_SAPI !== 'cli' && !defined('CLI_ACCESS')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit("403 Forbidden: This script is CLI-only.\n");
}


/**
 * Backward-compatible deploy endpoint.
 *
 * Existing CI/CD workflow calls `/scripts/auto_deploy_db.php` with GET.
 * Core validation and migration logic live in `/api/auto_deploy_db.php`,
 * which requires POST + X-Deploy-Key. For compatibility, we map GET to POST
 * and then delegate to the secured API implementation.
 */
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET') {
    $_SERVER['REQUEST_METHOD'] = 'POST';
}

require_once __DIR__ . '/../api/auto_deploy_db.php';
