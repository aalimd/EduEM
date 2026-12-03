<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Global CSP nonce helpers.
 *
 * Emits one per-request Content-Security-Policy with a nonce and exposes helpers
 * so inline <script> tags can carry the nonce. This lets the server drop
 * 'unsafe-inline' from script-src without breaking those scripts.
 *
 * Migration status and plan: docs/SECURITY-CSP.md
 *
 * IMPORTANT: the nonce is only emitted into the header when the migration is
 * switched on (see Csp::sendHeader at the bottom). Until every inline <script>
 * has a nonce, we keep the .htaccess 'unsafe-inline' policy and do NOT send a
 * nonce here — sending one early would make the browser ignore 'unsafe-inline'
 * and break page scripts. Set the env flag or flip this once migration is done.
 */

if (!function_exists('cspNonce')) {
    /** Return the per-request CSP nonce (generates it once). */
    function cspNonce(): string
    {
        if (class_exists(\EduBasic\Security\Csp::class)) {
            return \EduBasic\Security\Csp::nonce();
        }
        // Fallback if the class is unavailable (vendor/less installs).
        static $fallback = null;
        if ($fallback === null) {
            $fallback = base64_encode(random_bytes(16));
        }
        return $fallback;
    }
}

if (!function_exists('cspNonceAttr')) {
    /** Safe HTML attribute fragment `nonce="…"` for inline <script> tags. */
    function cspNonceAttr(): string
    {
        return 'nonce="' . htmlspecialchars(cspNonce(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '"';
    }
}

if (!function_exists('cspEmitHeader')) {
    /**
     * Emit the nonce-based CSP header. Call only once headers are not yet sent
     * and only from the single central place that renders page headers.
     */
    function cspEmitHeader(): void
    {
        if (class_exists(\EduBasic\Security\Csp::class)) {
            \EduBasic\Security\Csp::sendHeader();
        }
    }
}

// NOTE: header emission is intentionally NOT automatic yet. The app-wide CSP is
// still served by .htaccess ('unsafe-inline' for legacy inline handlers). This
// helper exposes cspNonce()/cspNonceAttr() so inline scripts are pre-migrated;
// call cspEmitHeader() from the central header renderer only once
// `scripts/security/csp_audit.php` passes cleanly and the .htaccess policy is
// switched to the nonce form. See docs/SECURITY-CSP.md.
