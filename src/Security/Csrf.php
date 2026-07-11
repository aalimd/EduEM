<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

namespace EduBasic\Security;

/**
 * CSRF token generation and validation (PHP 8.4+).
 * Procedural wrappers in includes/csrf.php delegate here when available.
 */
final class Csrf
{
    private const TOKEN_TTL_SECONDS = 3600;

    public static function secret(): string
    {
        static $secret = null;
        if (is_string($secret)) {
            return $secret;
        }

        $configured = '';
        if (class_exists('EnvLoader')) {
            $configured = (string) \EnvLoader::get('CSRF_SECRET', '');
        }

        if ($configured !== '') {
            $secret = $configured;
            return $secret;
        }

        if (session_status() !== PHP_SESSION_ACTIVE) {
            @session_start();
        }
        if (!isset($_SESSION['csrf_fallback_secret']) || !is_string($_SESSION['csrf_fallback_secret'])) {
            $_SESSION['csrf_fallback_secret'] = bin2hex(random_bytes(32));
            error_log('CSRF_SECRET not configured; using a temporary per-session secret. Set CSRF_SECRET in .env for stable CSRF protection.');
        }
        $secret = (string) $_SESSION['csrf_fallback_secret'];
        return $secret;
    }

    public static function generateSecure(): string
    {
        $timestamp = (string) time();
        $random = bin2hex(random_bytes(16));
        $token = hash_hmac('sha256', $timestamp . $random, self::secret());
        return base64_encode($timestamp . ':' . $random . ':' . $token);
    }

    public static function generate(): string
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            @session_start();
        }

        $existing = $_SESSION['csrf_token'] ?? null;
        if (is_string($existing) && $existing !== '' && self::validateSecure($existing)) {
            return $existing;
        }

        $newToken = self::generateSecure();
        $_SESSION['csrf_token'] = $newToken;
        return $newToken;
    }

    public static function validate(string $token): bool
    {
        if ($token === '') {
            error_log('CSRF validation failed: Missing token');
            return false;
        }

        if (session_status() !== PHP_SESSION_ACTIVE) {
            @session_start();
        }

        $sessionToken = $_SESSION['csrf_token'] ?? null;
        if (!is_string($sessionToken) || $sessionToken === '') {
            error_log('CSRF validation failed: No session token available');
            return false;
        }

        if (hash_equals($sessionToken, $token)) {
            return true;
        }

        error_log('CSRF validation failed: Token mismatch for IP: ' . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
        return false;
    }

    public static function validateSecure(string $token): bool
    {
        try {
            $decoded = base64_decode($token, true);
            if ($decoded === false || $decoded === '') {
                return false;
            }

            $parts = explode(':', $decoded, 3);
            if (count($parts) !== 3) {
                return false;
            }

            [$timestamp, $random, $hash] = $parts;
            if (!ctype_digit($timestamp)) {
                return false;
            }
            if ((time() - (int) $timestamp) > self::TOKEN_TTL_SECONDS) {
                return false;
            }

            $expectedHash = hash_hmac('sha256', $timestamp . $random, self::secret());
            return hash_equals($expectedHash, $hash);
        } catch (\Throwable $e) {
            error_log('CSRF token validation error: ' . $e->getMessage());
            return false;
        }
    }

    public static function regenerate(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        $_SESSION['csrf_token'] = self::generateSecure();
    }

    public static function fieldHtml(): string
    {
        $token = self::generate();
        return '<input type="hidden" name="csrf_token" value="' .
            htmlspecialchars($token, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '">';
    }

    /**
     * Resolve token from POST body / common AJAX headers.
     */
    public static function resolveFromRequest(): string
    {
        $token = (string) ($_POST['csrf_token'] ?? '');
        if ($token !== '') {
            return $token;
        }
        if (isset($_SERVER['HTTP_X_CSRF_TOKEN'])) {
            return (string) $_SERVER['HTTP_X_CSRF_TOKEN'];
        }
        foreach ($_SERVER as $key => $value) {
            if (strtoupper((string) $key) === 'HTTP_X_CSRF_TOKEN') {
                return (string) $value;
            }
        }
        return '';
    }
}
