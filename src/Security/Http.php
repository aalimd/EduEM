<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

namespace EduBasic\Security;

/**
 * Pure / low-IO request and path security helpers.
 * Behavioral parity with includes/security.php utilities.
 */
final class Http
{
    public static function isSecureContext(
        ?string $https = null,
        ?int $serverPort = null,
        ?string $forwardedProto = null
    ): bool {
        $https ??= (string) ($_SERVER['HTTPS'] ?? '');
        $serverPort ??= isset($_SERVER['SERVER_PORT']) ? (int) $_SERVER['SERVER_PORT'] : 0;
        $forwardedProto ??= (string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '');

        return ($https !== '' && $https !== 'off')
            || $serverPort === 443
            || strtolower($forwardedProto) === 'https';
    }

    public static function isValidIpAddress(mixed $ip): bool
    {
        return filter_var((string) $ip, FILTER_VALIDATE_IP) !== false;
    }

    public static function sanitizeFilename(mixed $filename): string
    {
        $filename = basename((string) $filename);
        $filename = preg_replace('/[^a-zA-Z0-9\.\-_]/', '', $filename) ?? '';
        $filename = preg_replace('/\.+/', '.', $filename) ?? '';
        return trim($filename, '.');
    }

    public static function isSafeCourseDirectoryName(mixed $directoryName): bool
    {
        $directoryName = (string) $directoryName;
        if ($directoryName === '' || strlen($directoryName) > 120) {
            return false;
        }
        return (bool) preg_match('/^[A-Za-z0-9_-]+$/', $directoryName);
    }

    /**
     * Resolve a path under courses/ when directory_name is safe.
     */
    public static function resolveSafeCourseFilePath(
        mixed $directoryName,
        string $relativeFile = 'index.php',
        ?string $coursesRoot = null
    ): ?string {
        if (!self::isSafeCourseDirectoryName($directoryName)) {
            return null;
        }

        $relativeFile = ltrim(str_replace(['\\', "\0"], '', $relativeFile), '/');
        if ($relativeFile === '' || str_contains($relativeFile, '..')) {
            return null;
        }

        if ($coursesRoot === null) {
            $resolved = realpath(dirname(__DIR__, 2) . '/courses');
            if ($resolved === false) {
                return null;
            }
            $coursesRoot = $resolved;
        }

        $directoryName = (string) $directoryName;
        $candidate = $coursesRoot . DIRECTORY_SEPARATOR . $directoryName . DIRECTORY_SEPARATOR . $relativeFile;
        $parent = realpath(dirname($candidate));
        if ($parent === false) {
            $normalized = $coursesRoot . DIRECTORY_SEPARATOR . $directoryName;
            if (!str_starts_with($normalized, $coursesRoot . DIRECTORY_SEPARATOR)) {
                return null;
            }
            return $candidate;
        }
        if (!str_starts_with($parent, $coursesRoot)) {
            return null;
        }
        return $candidate;
    }

    public static function sanitizeCssColor(mixed $color, string $fallback = '#1e40af'): string
    {
        $color = trim((string) $color);
        if ($color === '') {
            return $fallback;
        }
        if (preg_match('/^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6}|[0-9a-fA-F]{8})$/', $color)) {
            return $color;
        }
        if (preg_match('/^rgba?\(\s*\d{1,3}\s*,\s*\d{1,3}\s*,\s*\d{1,3}(?:\s*,\s*(?:0|1|0?\.\d+))?\s*\)$/', $color)) {
            return $color;
        }
        $allowed = ['transparent', 'white', 'black', 'red', 'blue', 'green', 'gray', 'grey', 'navy', 'orange', 'purple'];
        if (in_array(strtolower($color), $allowed, true)) {
            return strtolower($color);
        }
        return $fallback;
    }

    public static function generateSecureString(int $length = 32): string
    {
        $length = max(2, $length);
        if ($length % 2 !== 0) {
            $length++;
        }
        return bin2hex(random_bytes((int) ($length / 2)));
    }

    public static function isTruthyFlag(mixed $flag): bool
    {
        return in_array(strtolower(trim((string) $flag)), ['1', 'true', 'yes', 'on'], true);
    }

    /**
     * Content-Disposition header value with ASCII fallback + UTF-8 filename*.
     */
    public static function buildSafeContentDisposition(mixed $filename): string
    {
        $name = basename(str_replace(["\r", "\n", "\0"], '', (string) $filename));
        $name = trim($name);
        if ($name === '' || $name === '.' || $name === '..') {
            $name = 'download.bin';
        }

        $ascii = preg_replace('/[^\x20-\x7E]/', '_', $name) ?? '';
        $ascii = str_replace(['"', '\\', ';'], '_', $ascii);
        if ($ascii === '') {
            $ascii = 'download.bin';
        }

        $utf8 = rawurlencode($name);
        return 'attachment; filename="' . $ascii . '"; filename*=UTF-8\'\'' . $utf8;
    }

    /**
     * Only allow https outbound URLs without credentials.
     */
    public static function sanitizeOutboundHttpsUrl(mixed $url): ?string
    {
        $url = trim((string) $url);
        if ($url === '' || strlen($url) > 2048) {
            return null;
        }
        if (preg_match('/[\x00-\x1F\x7F]/', $url)) {
            return null;
        }
        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            return null;
        }
        $parts = parse_url($url);
        if (!$parts || empty($parts['host'])) {
            return null;
        }
        $scheme = strtolower((string) ($parts['scheme'] ?? ''));
        if ($scheme !== 'https') {
            return null;
        }
        if (isset($parts['user']) || isset($parts['pass'])) {
            return null;
        }
        return $url;
    }

    /**
     * Strip null bytes and HTML-escape strings (recursive for arrays).
     */
    public static function sanitizeForDatabase(mixed $input): mixed
    {
        if (is_array($input)) {
            return array_map([self::class, 'sanitizeForDatabase'], $input);
        }
        if (is_string($input)) {
            $input = str_replace("\0", '', $input);
            return htmlspecialchars($input, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        }
        return $input;
    }

    public static function sanitizeContentTypeHeader(
        mixed $contentType,
        string $fallback = 'application/octet-stream'
    ): string {
        $contentType = trim((string) $contentType);
        if ($contentType === '' || !preg_match('#^[a-z0-9.+/-]+$#i', $contentType)) {
            return $fallback;
        }
        return strtolower($contentType);
    }
}
