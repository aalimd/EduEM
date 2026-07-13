<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

namespace EduBasic\Security;

/**
 * Helpers to keep DB/mail credentials out of logs, HTML, and source defaults.
 */
final class Secrets
{
    /**
     * Redact credential-like values from free-form log/debug strings.
     */
    public static function redact(string $message): string
    {
        $patterns = [
            // password=... / passwd: ...
            '/((?:password|passwd|pwd|secret|token|api[_-]?key|authorization)\s*[=:]\s*)([^\s\'"]+)/iu'
                => '$1[REDACTED]',
            // mysql DSN with user:pass@
            '/(mysql:\/\/)([^:\s\/]+):([^@\s\/]+)@/iu' => '$1[REDACTED]:[REDACTED]@',
            // SMTP AUTH PLAIN / LOGIN base64 blobs (common PHPMailer debug)
            '/\bAUTH\s+(?:PLAIN|LOGIN)\s+[A-Za-z0-9+\/=]+/iu' => 'AUTH [REDACTED]',
            // Zoho-enczapikey ...
            '/(Zoho-enczapikey\s+)(\S+)/iu' => '$1[REDACTED]',
            // Bearer tokens
            '/(Bearer\s+)(\S+)/iu' => '$1[REDACTED]',
            // SNDR live/test API keys
            '/\bsndr_(?:live|test)_[A-Za-z0-9_\-]+\b/u' => 'sndr_[REDACTED]',
            // Resend API keys
            '/\bre_[A-Za-z0-9_]{10,}\b/u' => 're_[REDACTED]',
            // Email addresses (prefer maskEmail for structured logs; this is free-text safety)
            '/[A-Z0-9._%+\-]+@[A-Z0-9.\-]+\.[A-Z]{2,}/iu' => '[email]',
            // Password-reset / token query strings
            '#https?://[^\s"\']*(reset|token=|verify)[^\s"\']*#iu' => '[url-redacted]',
            // Long base64-ish API tokens (Zepto send tokens)
            '/\b[A-Za-z0-9+\/]{40,}={0,2}\b/u' => '[REDACTED_TOKEN]',
            // PDO/MySQL "Access denied for user 'x'@'y'"
            "/Access denied for user '[^']+'/iu" => "Access denied for user '[REDACTED]'",
            // using password: YES/NO is fine to keep; strip accidental password= in SQLSTATE dumps
            '/\bSQLSTATE\[[^\]]+\].{0,80}/u' => 'SQLSTATE[REDACTED]',
        ];

        $out = $message;
        foreach ($patterns as $re => $replacement) {
            $out = preg_replace($re, $replacement, $out) ?? $out;
        }
        return substr($out, 0, 1000);
    }

    /**
     * One-way email fingerprint for log correlation (not reversible).
     * Uses CSRF_SECRET or APP_KEY-like deploy salt when available.
     */
    public static function hashEmail(string $email): string
    {
        $email = strtolower(trim($email));
        if ($email === '' || !str_contains($email, '@')) {
            return 'invalid';
        }
        $pepper = '';
        if (class_exists('EnvLoader', false)) {
            $pepper = (string) \EnvLoader::get('CSRF_SECRET', '');
            if ($pepper === '' || self::isUnsetSecret($pepper)) {
                $pepper = (string) \EnvLoader::get('APP_KEY', (string) \EnvLoader::get('DEPLOY_KEY', 'edubasic'));
            }
        }
        if ($pepper === '') {
            $pepper = 'edubasic';
        }

        return hash_hmac('sha256', $email, $pepper);
    }

    /**
     * Safe DSN for logs: host/db only, never user/password.
     */
    public static function redactDsn(string $dsn): string
    {
        // mysql:unix_socket=/path;dbname=x or mysql:host=h;port=p;dbname=x
        $dsn = preg_replace('/(unix_socket=)[^;]+/i', '$1[SOCKET]', $dsn) ?? $dsn;
        return $dsn;
    }

    /**
     * Mask email local-part for logs (a***@example.com).
     */
    public static function maskEmail(string $email): string
    {
        $email = trim($email);
        if ($email === '' || !str_contains($email, '@')) {
            return '[email]';
        }
        [$local, $domain] = explode('@', $email, 2);
        if ($local === '') {
            return '***@' . $domain;
        }
        $first = substr($local, 0, 1);
        return $first . '***@' . $domain;
    }

    /**
     * Whether a string looks like a real credential placeholder (empty / change_me).
     */
    public static function isUnsetSecret(?string $value): bool
    {
        if ($value === null) {
            return true;
        }
        $v = trim($value);
        if ($v === '') {
            return true;
        }
        $placeholders = [
            'change_me',
            'local_dev_change_me',
            'your_secure_password',
            'replace_with_secure_deploy_key',
            'password',
            'secret',
        ];
        return in_array(strtolower($v), $placeholders, true);
    }

    /**
     * error_log() wrapper that always redacts credential-like strings.
     */
    public static function log(string $message): void
    {
        error_log(self::redact($message));
    }
}
