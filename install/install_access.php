<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Shared access controls for installer/maintenance scripts.
 */

function requireCliForInstallScript($allowInstallerContext = false, $message = 'This maintenance script can only be run from the command line.')
{
    if (PHP_SAPI === 'cli') {
        return;
    }

    if ($allowInstallerContext && defined('INSTALLER_RUNNING') && INSTALLER_RUNNING) {
        return;
    }

    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
    header('Pragma: no-cache');
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('X-Robots-Tag: noindex, nofollow');
    exit($message . "\n");
}
