# Content Security Policy (CSP) — current state and migration plan

## Current state (2026-12-03)

The global CSP is emitted from `.htaccess` for all app pages (course shells emit
their own nonce-based CSP from PHP via `includes/course_shell_renderer.php`).

```
default-src 'self';
base-uri 'self';
form-action 'self';
object-src 'none';
script-src 'self' 'unsafe-inline' https://cdnjs.cloudflare.com https://cdn.tiny.cloud;
style-src  'self' 'unsafe-inline' https://fonts.googleapis.com https://cdnjs.cloudflare.com https://cdn.tiny.cloud;
font-src   'self' https://fonts.gstatic.com https://cdnjs.cloudflare.com;
img-src    'self' data: https: blob:;
connect-src 'self';
frame-src  'self';
media-src  'self';
worker-src 'self' blob:;
manifest-src 'self';
frame-ancestors 'none';
```

### What changed and why

- **`'unsafe-eval'` was removed.** A full scan of the shipped JavaScript
  (`find . -name '*.js'`, excluding vendor/node_modules) found **no** `eval()`,
  `new Function()`, `setTimeout('string')` or similar. The only match was a
  bundled PHPUnit vendor file that never ships. Removing it is safe and closes
  a real XSS-escalation vector.
- Added the previously-implied directives (`frame-src`, `media-src`,
  `worker-src`, `manifest-src`) so the policy is explicit and complete.

### Why `'unsafe-inline'` is still present

The application currently contains:

- **128 inline `<script>` blocks** across **80 PHP files**,
- **inline `on*` event handlers** (e.g. `onclick=`) across **67 files**,
- **inline `style="…"` attributes** across **87 files**,
- **21 `javascript:` hrefs**.

A browser **ignores `'unsafe-inline'` entirely once a nonce or hash is present**
in the same directive. Adding a nonce to `.htaccess` before migrating every
inline script would therefore break page scripts in production. That migration
must be done as a single coordinated change, not piecemeal.

## Migration plan (tracked, do not do piecemeal)

Target end state:

```
script-src 'self' 'nonce-<per-request>' 'strict-dynamic' https://cdnjs.cloudflare.com https://cdn.tiny.cloud;
style-src  'self' 'nonce-<per-request>' https://fonts.googleapis.com ...;
```

Steps:

1. Generate one cryptographically-random nonce per request in a bootstrap/header
   helper and expose it to views (e.g. `cspNonce()`).
2. Replace every inline `on*="…"` handler with an `addEventListener` in a
   `.js` file (start with the highest-traffic pages: `auth/login.php`,
   `index.php`, `student/*`, `admin/*`).
3. Add `nonce="<cspNonce()>"` to every inline `<script>`.
4. Replace `javascript:` hrefs with real buttons/`addEventListener`.
5. Only then switch `.htaccess` to the nonce policy and remove `'unsafe-inline'`.

Until step 5 ships, **keep `'unsafe-inline'`** and keep `'unsafe-eval'` out.

## Durability guards

- `tests/ContentSecurityPolicyTest.php` asserts `unsafe-eval` is absent from
  `.htaccess` and the installer template, and that a nonce is not added while
  `unsafe-inline` is still the mechanism (which would silently break scripts).
