<?php
declare(strict_types=1);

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
