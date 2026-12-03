<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

namespace EduBasic\Security;

/**
 * Content-Security-Policy nonce support.
 *
 * One cryptographically-random nonce per request. Views add it to inline
 * <script> tags via {@see self::attr()} / the global `cspNonce()` /
 * `cspNonceAttr()` helpers, which lets the server drop `'unsafe-inline'` from
 * script-src without breaking those scripts (browsers ignore 'unsafe-inline'
 * once a nonce is present in the same directive).
 *
 * See docs/SECURITY-CSP.md for the migration plan.
 */
final class Csp
{
    private static ?string $nonce = null;

    /** Return (and lazily generate) the per-request nonce, base64-encoded. */
    public static function nonce(): string
    {
        if (self::$nonce === null) {
            try {
                self::$nonce = base64_encode(random_bytes(16));
            } catch (\Throwable $e) {
                // random_bytes should never fail on supported PHP; fall back to a
                // hash of unguessable-ish request entropy so we still emit a nonce.
                self::$nonce = base64_encode(hash('sha256', uniqid('', true) . microtime(true), true));
            }
        }
        return self::$nonce;
    }

    /** Safe HTML attribute fragment: nonce="…". */
    public static function attr(): string
    {
        return 'nonce="' . htmlspecialchars(self::nonce(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '"';
    }

    /** The CSP header value for a standard application page. */
    public static function headerValue(): string
    {
        $nonce = self::nonce();
        return "default-src 'self'; base-uri 'self'; form-action 'self'; object-src 'none'; "
            . "script-src 'self' 'nonce-{$nonce}' https://cdnjs.cloudflare.com https://cdn.tiny.cloud; "
            . "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdnjs.cloudflare.com https://cdn.tiny.cloud; "
            . "font-src 'self' https://fonts.gstatic.com https://cdnjs.cloudflare.com; "
            . "img-src 'self' data: https: blob:; connect-src 'self'; frame-src 'self'; media-src 'self'; "
            . "worker-src 'self' blob:; manifest-src 'self'; frame-ancestors 'none';";
    }

    /** Emit the nonce-based CSP header once, if headers are still open. */
    public static function sendHeader(): void
    {
        if (headers_sent()) {
            return;
        }
        header('Content-Security-Policy: ' . self::headerValue());
    }
}
