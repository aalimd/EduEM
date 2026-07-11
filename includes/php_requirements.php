<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * PHP runtime requirements for EM Edu Platform (EduBasic).
 *
 * Target: PHP 8.4+ (active support / recommended production baseline as of 2026).
 */

declare(strict_types=1);

/** Minimum supported PHP version (semver string). Keep in sync with EduBasic\Foundation\Version. */
const EDUBASIC_MIN_PHP = '8.4.0';

/** Recommended PHP version label for docs and UI. */
const EDUBASIC_RECOMMENDED_PHP = '8.4';

/** App platform release label (not course content). */
const EDUBASIC_APP_VERSION = '2.0.0-php84';

/**
 * Required PHP extensions for core app functionality.
 *
 * @return array<string, string> extension => human label
 */
function edubasic_required_extensions(): array
{
    return [
        'pdo' => 'PDO (Database Access)',
        'pdo_mysql' => 'PDO MySQL Driver',
        'mbstring' => 'Multibyte String',
        'json' => 'JSON Processing',
        'openssl' => 'OpenSSL Encryption',
        'session' => 'Sessions',
        'filter' => 'Data Filtering',
        'hash' => 'Hashing',
        'ctype' => 'Character Type Checking',
    ];
}

/**
 * Optional but recommended extensions.
 *
 * @return array<string, string>
 */
function edubasic_recommended_extensions(): array
{
    return [
        'intl' => 'Internationalization',
        'gd' => 'Image Processing (certificates/uploads)',
        'curl' => 'HTTP Client',
        'zip' => 'ZIP Archives',
        'fileinfo' => 'File MIME Detection',
    ];
}

/**
 * Whether the current runtime meets the minimum PHP version.
 */
function edubasic_php_version_ok(?string $version = null): bool
{
    return version_compare($version ?? PHP_VERSION, EDUBASIC_MIN_PHP, '>=');
}

/**
 * Missing required extensions (empty = all present).
 *
 * @return list<string>
 */
function edubasic_missing_extensions(): array
{
    $missing = [];
    foreach (edubasic_required_extensions() as $ext => $label) {
        if (!extension_loaded($ext)) {
            $missing[] = $ext;
        }
    }
    return $missing;
}

/**
 * Abort early with a clear message if PHP is too old.
 * Safe for CLI and web SAPIs.
 */
function edubasic_enforce_php_version(): void
{
    if (edubasic_php_version_ok()) {
        return;
    }

    $current = PHP_VERSION;
    $required = EDUBASIC_MIN_PHP;
    $message = "EM Edu Platform requires PHP {$required} or newer. Current version: {$current}.";

    if (PHP_SAPI === 'cli') {
        fwrite(STDERR, $message . PHP_EOL);
        exit(1);
    }

    http_response_code(500);
    header('Content-Type: text/html; charset=utf-8');
    header('X-Robots-Tag: noindex, nofollow');
    $safeCurrent = htmlspecialchars($current, ENT_QUOTES, 'UTF-8');
    $safeRequired = htmlspecialchars($required, ENT_QUOTES, 'UTF-8');
    echo '<!DOCTYPE html><html lang="en"><head><meta charset="utf-8"><title>PHP Version Unsupported</title>';
    echo '<style>body{font-family:system-ui,sans-serif;max-width:40rem;margin:3rem auto;padding:0 1rem;line-height:1.5;color:#0f172a}';
    echo 'code{background:#f1f5f9;padding:.1rem .35rem;border-radius:.25rem}</style></head><body>';
    echo '<h1>PHP version too old</h1>';
    echo '<p>This application requires <strong>PHP ' . $safeRequired . '+</strong>.</p>';
    echo '<p>Server is running <code>' . $safeCurrent . '</code>.</p>';
    echo '<p><strong>Local (XAMPP):</strong> route this app to PHP 8.4 FPM (see <code>docs/PHP_8.4_UPGRADE.md</code>) or upgrade XAMPP PHP.</p>';
    echo '<p><strong>Hostinger:</strong> set PHP version to 8.4 in hPanel → Advanced → PHP Configuration.</p>';
    echo '</body></html>';
    exit(1);
}
