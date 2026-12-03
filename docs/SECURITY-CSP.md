# Content Security Policy (CSP) — status and migration

## Current enforced policy

The app-wide CSP is served from `.htaccess`:

```
default-src 'self';
base-uri 'self';
form-action 'self';
object-src 'none';
script-src 'self' 'unsafe-inline' https://cdnjs.cloudflare.com https://cdn.tiny.cloud;
style-src  'self' 'unsafe-inline' https://fonts.googleapis.com https://cdnjs.cloudflare.com https://cdn.tiny.cloud;
font-src   'self' https://fonts.gstatic.com https://cdnjs.cloudflare.com;
img-src    'self' data: https: blob:;
connect-src 'self'; frame-src 'self'; media-src 'self'; worker-src 'self' blob:; manifest-src 'self';
frame-ancestors 'none';
```

## Done (2026-12-03)

- **`'unsafe-eval'` removed.** A full scan of shipped JS found **no** `eval()`,
  `new Function()`, or string `setTimeout()` usage (only a vendored PHPUnit file
  that never ships). This closes an XSS→RCE escalation vector. Keep it out.
- Added previously-implied directives (`frame-src`, `media-src`, `worker-src`,
  `manifest-src`).
- **Nonce infrastructure built and ready** (not yet enforced app-wide):
  - `src/Security/Csp.php` — per-request nonce, header value, `sendHeader()`.
  - `includes/csp.php` — global `cspNonce()` / `cspNonceAttr()` / `cspEmitHeader()`,
    loaded by `bootstrap.php`, `includes/header.php`, `includes/system_settings.php`
    and the standalone entry points (`index.php`, `404.php`, `500.php`).
  - `assets/js/csp-inline-compat.js` — external runtime that restores inline
    `on*` behaviour via `data-csp-on*` attributes (for the mechanical cases).
- **Public / auth / error surface fully migrated and audited clean**:
  `index.php`, all `auth/*`, `404.php`, `500.php`. Inline `<script>` blocks carry
  the nonce; inline handlers and `javascript:` URLs were rewritten to
  `data-action` + `addEventListener`.
- **Tooling**:
  - `scripts/security/csp_audit.php` — reports every inline `<script>` without a
    nonce, every `on*` handler, and every `javascript:` URL. Exit 1 on findings.
  - `scripts/security/add_csp_nonce.php` — adds the nonce attr to inline scripts.
  - `scripts/security/convert_inline_handlers.php` — `on*="…"` → `data-csp-on*="…"`.

## Not done yet — and why (do NOT rush)

The global policy still needs `'unsafe-inline'` because **~270 inline handlers
and ~55 inline scripts remain** in admin/student/instructor/mentor/supervisor/
certificates/forums/uploads templates.

MDN (and the spec) are explicit:

> If a directive contains nonce or hash expressions, then the `unsafe-inline`
> keyword is ignored by browsers.

So the moment a nonce is added to `script-src`, **every** un-migrated inline
script/handler is blocked. The switch must be all-or-nothing per policy.

### Correctness caveat for the generic converter

Many remaining handlers interpolate **server-rendered user data**, e.g.:

```php
onclick="assignSubscription(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['first_name']); ?>')"
```

Blind conversion to `data-csp-on*` + a generic evaluator is unsafe for these
(HTML-escaped quotes inside a JS string expression break). Those handlers must be
rewritten to call `addEventListener` with data read from `data-*` attributes —
a per-page change that needs manual review and testing.

## Migration plan (tracked)

1. Work file-by-file (or small batches) through the list from
   `php -n scripts/security/csp_audit.php`.
2. For each remaining inline `<script>`: add the nonce
   (`scripts/security/add_csp_nonce.php <file>`).
3. For each `on*` handler: rewrite to `addEventListener`. The mechanical,
   **data-free** cases can use `convert_inline_handlers.php` +
   `assets/js/csp-inline-compat.js`; handlers that embed user data must be
   rewritten by hand to read from `data-*` attributes.
4. Replace `javascript:` URLs with real buttons + `addEventListener`.
5. When `csp_audit.php` passes with **zero** findings:
   - switch `.htaccess` `script-src` to `'self' 'nonce-…' …` (or drop the
     `.htaccess` CSP and let `Csp::sendHeader()` emit it), and
   - keep `'unsafe-eval'` out.
6. Deploy and confirm no CSP violations in the browser console.

## Durability guards

- `tests/ContentSecurityPolicyTest.php` — `unsafe-eval` must never return; a
  nonce must not appear in the enforced policy while inline scripts remain.
- `scripts/security/csp_audit.php` — CI gate for migration progress.
