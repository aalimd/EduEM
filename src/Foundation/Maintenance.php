<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

namespace EduBasic\Foundation;

/**
 * Site-wide maintenance mode gate.
 * Behavioral parity with legacy checkMaintenanceMode() in includes/auth.php.
 */
final class Maintenance
{
    /** @var list<string> */
    public const ALLOWED_SCRIPT_NAMES = ['maintenance.php', 'login.php'];

    /**
     * Whether maintenance is enabled (env first, then system_settings).
     */
    public static function isEnabled(): bool
    {
        if (class_exists('EnvLoader') && \EnvLoader::get('MAINTENANCE_MODE', 'false') === 'true') {
            return true;
        }

        if (function_exists('getSystemSetting')) {
            return getSystemSetting('maintenance_mode', '0') === '1';
        }

        return false;
    }

    /**
     * Admins may use the site during maintenance.
     */
    public static function currentUserMayBypass(): bool
    {
        if (class_exists(\EduBasic\Auth\Access::class)) {
            return \EduBasic\Auth\Access::isLoggedIn() && \EduBasic\Auth\Access::isAdmin();
        }

        if (!class_exists('SessionManager') || !\SessionManager::isLoggedIn()) {
            return false;
        }

        $user = \SessionManager::getCurrentUser();
        return is_array($user) && ($user['role'] ?? '') === 'admin';
    }

    /**
     * Pages that remain reachable during maintenance (login + maintenance itself).
     */
    public static function isAllowedRequest(?string $requestUri = null, ?string $scriptName = null): bool
    {
        $currentPage = $requestUri ?? (string) ($_SERVER['REQUEST_URI'] ?? '');
        $script = $scriptName ?? (string) ($_SERVER['SCRIPT_NAME'] ?? '');

        foreach (self::ALLOWED_SCRIPT_NAMES as $allowed) {
            if (str_contains($currentPage, $allowed) || str_contains($script, $allowed)) {
                return true;
            }
        }

        // Health/version/deploy probes must stay reachable during maintenance for infra checks.
        $exemptPaths = [
            '/api/health.php',
            '/api/version.php',
            '/api/auto_deploy_db.php',
            '/health_check.php',
            '/manifest.webmanifest',
            '/sw.js',
            '/offline.html',
        ];
        foreach ($exemptPaths as $exempt) {
            if (str_contains($script, $exempt) || str_contains($currentPage, $exempt)) {
                return true;
            }
        }
        // Also allow clean URLs: /api/health, /api/version
        $cleanExempt = ['/api/health', '/api/version', '/api/auto_deploy'];
        foreach ($cleanExempt as $exempt) {
            if (str_contains($script, $exempt) || str_contains($currentPage, $exempt)) {
                return true;
            }
        }

        // Admin area: only when the current user is admin (caller also checks bypass).
        if (str_contains($script, '/admin/') && self::currentUserMayBypass()) {
            return true;
        }

        return false;
    }

    /**
     * Relative path to the maintenance page from the current script location.
     */
    public static function pathForScript(?string $scriptName = null): string
    {
        $script = $scriptName ?? (string) ($_SERVER['SCRIPT_NAME'] ?? '');

        if (str_contains($script, '/auth/')) {
            return 'maintenance.php';
        }

        if (str_contains($script, '/courses/')) {
            return '../../auth/maintenance.php';
        }

        // admin / student / instructor / mentor / supervisor / root-ish
        return '../auth/maintenance.php';
    }

    /**
     * Enforce maintenance: redirect non-bypass users off restricted pages.
     */
    public static function enforce(): void
    {
        if (!self::isEnabled()) {
            return;
        }

        if (self::currentUserMayBypass()) {
            return;
        }

        $script = (string) ($_SERVER['SCRIPT_NAME'] ?? '');
        $uri = (string) ($_SERVER['REQUEST_URI'] ?? '');

        if (self::isAllowedRequest($uri, $script)) {
            return;
        }

        $path = self::pathForScript($script);
        if (!headers_sent()) {
            header('Location: ' . $path);
        }
        exit;
    }
}
