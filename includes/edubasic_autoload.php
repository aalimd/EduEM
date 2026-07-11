<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Composer + PSR-4 fallback for EduBasic\* classes.
 *
 * Many entry points (auth/reset_password, verify_email, APIs) do not load
 * bootstrap.php. Without this file they only require vendor/ when present and
 * fatally fail on Class not found when Hostinger has no composer install.
 *
 * Safe to include multiple times (idempotent).
 */

declare(strict_types=1);

if (defined('EDUBASIC_AUTOLOAD_REGISTERED')) {
    return;
}
define('EDUBASIC_AUTOLOAD_REGISTERED', true);

$edubasicRoot = dirname(__DIR__);

// 1) Prefer Composer when deployed
$composerAutoload = $edubasicRoot . '/vendor/autoload.php';
if (is_file($composerAutoload)) {
    require_once $composerAutoload;
}

// 2) Always register a PSR-4 fallback for EduBasic\* → src/
//    (no-op for classes already loaded by Composer)
spl_autoload_register(static function (string $class) use ($edubasicRoot): void {
    $prefix = 'EduBasic\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $relative = str_replace('\\', '/', substr($class, strlen($prefix)));
    if ($relative === '' || str_contains($relative, '..')) {
        return;
    }
    $file = $edubasicRoot . '/src/' . $relative . '.php';
    if (is_file($file)) {
        require_once $file;
    }
});
