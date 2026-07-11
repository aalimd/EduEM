<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

namespace EduBasic\Auth;

/**
 * Pure auth redirect / path helpers (no session I/O except where noted).
 * Behavioral parity with includes/auth.php helpers.
 */
final class Redirect
{
    public static function isTruthy(mixed $value): bool
    {
        $normalized = strtolower(trim((string) $value));
        return in_array($normalized, ['1', 'true', 'yes', 'on'], true);
    }

    /**
     * Sanitize an internal redirect target (open-redirect protection).
     */
    public static function sanitizeInternal(
        mixed $redirectUrl,
        ?string $requestHost = null,
        string $basePrefix = ''
    ): ?string {
        if (!is_string($redirectUrl)) {
            return null;
        }

        $redirectUrl = trim($redirectUrl);
        if ($redirectUrl === '' || strlen($redirectUrl) > 2048) {
            return null;
        }

        if (preg_match('/[\x00-\x1F\x7F]/', $redirectUrl)) {
            return null;
        }

        if (filter_var($redirectUrl, FILTER_VALIDATE_URL)) {
            $parts = parse_url($redirectUrl);
            if (!$parts) {
                return null;
            }

            $scheme = strtolower((string) ($parts['scheme'] ?? ''));
            if ($scheme !== 'http' && $scheme !== 'https') {
                return null;
            }

            $requestHost = $requestHost ?? (string) (parse_url('//' . ($_SERVER['HTTP_HOST'] ?? ''), PHP_URL_HOST) ?: '');
            $targetHost = strtolower((string) ($parts['host'] ?? ''));
            if ($targetHost === '' || strtolower($requestHost) !== $targetHost) {
                return null;
            }

            $path = (string) ($parts['path'] ?? '/');
            $query = isset($parts['query']) ? ('?' . $parts['query']) : '';
            $fragment = isset($parts['fragment']) ? ('#' . $parts['fragment']) : '';
            $redirectUrl = $path . $query . $fragment;
        }

        if (str_contains($redirectUrl, '\\') || str_starts_with($redirectUrl, '//') || preg_match('/^[a-z][a-z0-9+.-]*:/i', $redirectUrl)) {
            return null;
        }

        if ($redirectUrl === '' || $redirectUrl[0] !== '/') {
            return null;
        }

        $basePrefix = $basePrefix !== ''
            ? $basePrefix
            : (function_exists('getAppBasePathPrefix') ? (string) getAppBasePathPrefix() : '');

        if ($basePrefix !== '') {
            if ($redirectUrl === '/') {
                $redirectUrl = $basePrefix . '/';
            } elseif ($redirectUrl !== $basePrefix && !str_starts_with($redirectUrl, $basePrefix . '/')) {
                $redirectUrl = $basePrefix . $redirectUrl;
            }
        }

        return $redirectUrl;
    }

    /**
     * @param list<mixed>|mixed $candidates
     */
    public static function resolveInternal(mixed $candidates, mixed $default = null, ?string $requestHost = null, string $basePrefix = ''): ?string
    {
        foreach ((array) $candidates as $candidate) {
            $sanitized = self::sanitizeInternal($candidate, $requestHost, $basePrefix);
            if ($sanitized !== null) {
                return $sanitized;
            }
        }
        return self::sanitizeInternal($default, $requestHost, $basePrefix);
    }

    public static function appendQuery(string $url, string $key, string $value): string
    {
        $separator = !str_contains($url, '?') ? '?' : '&';
        return $url . $separator . rawurlencode($key) . '=' . rawurlencode($value);
    }

    public static function maskEmail(string $email): string
    {
        $email = trim($email);
        if ($email === '' || !str_contains($email, '@')) {
            return '';
        }

        [$local, $domain] = explode('@', $email, 2);
        $domainParts = explode('.', $domain, 2);
        $domainName = (string) ($domainParts[0] ?? '');
        $domainSuffix = isset($domainParts[1]) ? '.' . $domainParts[1] : '';

        $maskPart = static function (string $value): string {
            $length = strlen($value);
            if ($length <= 1) {
                return str_repeat('*', max(1, $length));
            }
            if ($length === 2) {
                return substr($value, 0, 1) . '*';
            }
            return substr($value, 0, 1) . str_repeat('*', max(1, $length - 2)) . substr($value, -1);
        };

        return $maskPart($local) . '@' . $maskPart($domainName) . $domainSuffix;
    }

    /**
     * Relative dashboard path for a role (without app base prefix).
     */
    public static function roleDashboardRelative(string $role): string
    {
        $role = strtolower($role);
        $dashboards = [
            'admin' => 'admin/dashboard.php',
            'instructor' => 'instructor/dashboard.php',
            'supervisor' => 'supervisor/dashboard.php',
            'mentor' => 'mentor/dashboard.php',
            'student' => 'student/dashboard.php',
        ];
        return $dashboards[$role] ?? 'student/dashboard.php';
    }

    /**
     * Whether the current script is the site home (index at web root).
     * Pure helper used by maybeRedirectLoggedInFromHome().
     */
    public static function isHomeScript(?string $phpSelf = null, ?string $scriptName = null): bool
    {
        $currentPath = (string) ($phpSelf ?? ($_SERVER['PHP_SELF'] ?? ($scriptName ?? ($_SERVER['SCRIPT_NAME'] ?? ''))));
        $currentScript = basename($currentPath);
        $currentDir = dirname($currentPath !== '' ? $currentPath : '/');

        return ($currentScript === 'index.php' || $currentScript === 'index.html') && $currentDir === '/';
    }

    /**
     * Side-effect: if a logged-in user hits the site home, send them to their dashboard
     * (or beta acknowledgement first). Matches legacy includes/auth.php bottom block.
     */
    public static function maybeRedirectLoggedInFromHome(): void
    {
        if (!Access::isLoggedIn() || empty($_SESSION['role'])) {
            return;
        }

        if (!self::isHomeScript()) {
            return;
        }

        $userId = Access::userId();
        $role = (string) ($_SESSION['role'] ?? 'student');

        $betaRequired = class_exists(BetaAck::class)
            ? BetaAck::isRequired()
            : (function_exists('isBetaAcknowledgementRequired') && isBetaAcknowledgementRequired());

        $betaAcked = true;
        if ($userId > 0 && $betaRequired) {
            $betaAcked = class_exists(BetaAck::class)
                ? BetaAck::hasAcknowledged($userId)
                : (function_exists('hasUserAcknowledgedBetaNotice') && hasUserAcknowledgedBetaNotice($userId));
        }

        if ($userId > 0 && $betaRequired && !$betaAcked) {
            $dashboard = function_exists('getRoleDashboardPath')
                ? getRoleDashboardPath($role)
                : '/' . self::roleDashboardRelative($role);
            $_SESSION['beta_ack_redirect_after'] = $dashboard;
            $betaPath = function_exists('getBetaAcknowledgementPath')
                ? getBetaAcknowledgementPath()
                : '/auth/beta_acknowledgement.php';
            if (!headers_sent()) {
                header('Location: ' . $betaPath);
            }
            exit;
        }

        if (!isset((['admin' => 1, 'instructor' => 1, 'supervisor' => 1, 'mentor' => 1, 'student' => 1])[$role])) {
            return;
        }

        $target = function_exists('getRoleDashboardPath')
            ? getRoleDashboardPath($role)
            : '/' . self::roleDashboardRelative($role);

        if (!headers_sent()) {
            header('Location: ' . $target);
        }
        exit;
    }
}
