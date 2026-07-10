# EduBasic Forensic Audit Report

**Scope:** `/Applications/XAMPP/xamppfiles/htdocs/EduBasic`  
**Date:** 2026-07-11  
**Auditor role:** PHP Software Architect / Security Auditor / Reverse Engineer  
**Method:** Static forensic analysis of source (no assumptions; unverified items labeled **NOT VERIFIED** or **UNKNOWN**)

---

## Executive summary

EduBasic is a multi-role PHP LMS (Emergency Medicine education) running on XAMPP/shared hosting without Composer. Auth, CSRF, session regeneration, prepared statements, and directory denials via `.htaccess` are present in core paths. Residual risk is concentrated in:

1. Defense-in-depth gaps on CLI/maintenance scripts (partially fixed this audit).
2. Cron job command execution driven by database rows (hardened this audit).
3. Dependency on Apache `.htaccess` for denying `scripts/`, `config/`, `logs/`, `backups/`, `tmp/`, `includes/`.
4. Large procedural surface area (~350 PHP files outside vendor) with duplicated helpers and alternate “simple” pages.
5. Very few files can be **proven** unused under dynamic/admin/CLI entry rules; **no runtime application files were deleted** in this pass.

---

## Phase 1 — Application understanding (verified)

### Technology stack (verified)

| Component | Evidence |
|-----------|----------|
| PHP app, file-based routing | Per-directory `*.php` entry points; `.htaccess` rewrites clean URLs to `.php` |
| No Composer / no `vendor/` | `composer.json` absent; listing confirmed |
| Frontend build only | `package.json` Tailwind/fonts build scripts; `node_modules/` present |
| MySQL via PDO | `config/db.php` `getDB()`; `ATTR_EMULATE_PREPARES => false` |
| Env loader | `config/env.php` `EnvLoader`; secrets from `.env` |
| Mail | Bundled `includes/PHPMailer/` |
| PWA | `sw.js`, `manifest.webmanifest`, `includes/pwa.php` |

### Approximate inventory (excluding `node_modules`, `.git`, `tmp`, `backups`, `release`, `uploads`, `logs`)

| Kind | Count (approx.) |
|------|-----------------|
| PHP (app) | ~349 |
| JS (app) | ~27 |
| Scanned text assets | ~535–602 |

### Bootstrap dependency chain (verified)

```
Web entry (index|role pages|api|courses|…)
  └─ bootstrap.php
       ├─ config/env.php
       ├─ includes/error_handler.php
       ├─ includes/hostinger_compatibility.php
       ├─ includes/session_manager.php → SessionManager::initialize()
       ├─ includes/auth.php (+ csrf, system_settings, db via chain)
       ├─ includes/csrf.php
       ├─ includes/asset_helpers.php
       ├─ includes/notifications.php
       ├─ includes/audit_log.php
       ├─ includes/validation.php
       ├─ includes/course_functions.php
       └─ includes/course_url_resolver.php
```

`bootstrap.php` refuses direct HTTP hits when `SCRIPT_FILENAME` equals itself (403).

### Role surfaces (verified entry directories)

| Area | PHP count (approx.) | Purpose |
|------|---------------------|---------|
| `admin/` | 74 | Users, courses, payments, subscriptions, system |
| `student/` | 19 | Learning, progress, assessments |
| `instructor/` | 15 | Course authoring / analytics |
| `mentor/` | 6 | Mentoring |
| `supervisor/` | 10 | Supervision |
| `auth/` | 14 | Login, register, 2FA, reset, payment gate |
| `api/` | 16 | JSON APIs (progress, enrollment, notes, deploy) |
| `courses/*/` | 56 | Course modules |
| `includes/` | 49 | Shared libraries |
| `scripts/` | 59 | CLI/ops/migrations |
| `install/` | 8 | Installer |
| `certificates/`, `forums/` | 9 | Certs + forums |

### Routing (verified)

- Apache `mod_rewrite` in root `.htaccess`: clean URLs → `.php` when file exists.
- Courses path excluded from some rewrite rules (`REQUEST_URI !/courses/`).
- No central front controller beyond rewrite + direct PHP files.

### Auth / session (verified)

- Passwords: `password_hash` / `password_verify` (login, reset, profiles, register controller). Optional `hashPassword()` prefers ARGON2ID then BCRYPT (`includes/security.php`).
- `SessionManager::login()` calls `session_regenerate_id(true)`.
- `requireLogin()` / `requireFullActivation()` enforce session + POST CSRF via `requireCSRFToken()`.
- `checkRole()` → `requireLoginAndRole()` (admin may access other roles’ areas).

### Secrets handling (verified patterns; values not disclosed)

`.env` keys present (names only): `APP_*`, `HOSTINGER_MODE`, `LOCAL_DB_*` / `DB_*`, `MAIL_*`, `CSRF_SECRET`, `SESSION_LIFETIME`, `SUBSCRIPTION_SYSTEM_ENABLED`, `DEPLOY_KEY`.

Local snapshot: `APP_DEBUG=true`, `APP_ENV=local`, empty DB passwords (typical XAMPP root), `CSRF_SECRET` and `DEPLOY_KEY` non-empty.

### Web denials (verified file contents)

| Path | Protection |
|------|------------|
| `scripts/.htaccess` | `Require all denied` |
| `config/.htaccess` | denied |
| `includes/.htaccess` | denied |
| `logs/`, `tmp/`, `backups/` | denied |
| `migrations/`, `reports/`, `release/` | guards written by bootstrap if missing |
| `uploads/` | denied except `manage.php`, `browse.php`, `download.php` |
| `install/` | denied except `index.php`, `install_helper.php`, `style.css` |
| Root `FilesMatch` | blocks `.env`, `.sql`, `.log`, `.db`, etc. |

**NOT VERIFIED:** nginx/Caddy or hosts that ignore `.htaccess` — those would expose denied directories unless server config mirrors these rules.

---

## Dependency graph (logical)

```
                    [Browser]
                        |
         +--------------+--------------+
         |              |              |
      index.php      auth/*         assets/*
         |              |              |
    bootstrap       SessionManager   static files
         |              |
    +----+----+    login/2FA/reset
    |         |
 role UIs    api/*
    |         |
  MySQL <----+---- scripts/* (CLI / cron)
    ^
 install/* (locked when .installed / .env present)
```

**Include edges measured:** ~828 resolved literal include edges; ~1321 raw include string matches (includes vendor/PHPMailer noise).

Dynamic includes (variable paths) exist in:

- `auth/register.php`, `auth/verify_email.php` (safeRequire pattern)
- `admin/subscription_control_api.php` / `subscription_control_center.php` (route maps / tab files)
- `admin/backup_management.php` (backup script path)
- Course content loaders (`BurnManagement/content_loader.php`)

---

## Phase 2 — File usage classification

### Rules applied

- **USED:** HTTP/CLI entry point, or reachable via include graph / explicit path string from used code.
- **UNUSED:** Only if zero include, zero string path/stem reference, zero routing, zero asset/HTML/JS reference, not a web/CLI entry by design.
- **UNKNOWN:** Any residual doubt (dynamic load, ops SQL, docs, build-only).

### Classification outcome

| Class | Result |
|-------|--------|
| Web entry PHP under role dirs | **USED** (entry by design even without menu link) |
| `includes/*` libraries | **USED** or **UNKNOWN** if never required |
| `scripts/*` | **USED** as CLI/ops tools (operator-invoked) |
| `config/*.sql`, `migrations/*` | **UNKNOWN** (manual/ops application) |
| `docs/*`, `*.md` reports | **UNKNOWN** (documentation; not runtime) |
| `node_modules/*` | **USED** for build; not runtime PHP |
| Zero-static-ref assets (`assets/js/theme-switcher.js`, `ajax-utils.js`, `course_navigation.js`, `advanced-search.js`, `mv_course.*`) | **UNKNOWN** (no static refs found; dynamic/DB/course HTML not fully proven empty) |
| Admin pages without sidebar link (`issue_certificates.php`, `get_user_details.php`, …) | **USED** as direct/admin API entrypoints (auth present) |
| `edu_platform.db` (empty file) | **UNKNOWN** (referenced in schemas/docs; runtime uses MySQL) |

### Deletion decision

**No application files deleted in this audit.**

Reason: Rule #1 — nothing met the full UNUSED proof bar for safe deletion without risking ops/admin/course dynamic paths.

---

## Phase 3 — Security findings

### Legend

- **Severity:** Critical / High / Medium / Low / Info  
- **Confidence:** VERIFIED / LIKELY / UNKNOWN  
- **Applied fix:** what was changed this session, or “none”

---

### SEC-01 — CLI/maintenance scripts missing SAPI guards (defense in depth)

| Field | Detail |
|-------|--------|
| Severity | **High** (Critical if `.htaccess` not enforced) |
| Confidence | **VERIFIED** |
| Evidence | Pre-fix scan: `scripts/security/reset_users_except_admin.php` had no `PHP_SAPI`/`CLI_ACCESS` guard; dry-run dumps user inventory. Same class: `normalize_test_lifecycle_data.php`, `harden_enrollment_integrity.php`, many `scripts/archive/*` writers. |
| Exploit scenario | If web server ignores `scripts/.htaccess`, HTTP request executes dry-run data disclosure or `--apply` destructive reset. |
| Root cause | Reliance on directory deny alone; no in-script deny. |
| Recommended fix | CLI-only guard at top of every ops script. |
| Applied fix | Prepended CLI guard to **27** scripts under `scripts/archive/`, `scripts/security/`, and early guard on `install/insert_burn_course.php` (DB ops already used `requireCliForInstallScript()`). |
| Verification | `php -l` clean on samples; all `scripts/archive/*.php` + `scripts/security/*.php` now contain CLI markers. |

---

### SEC-02 — Cron scheduler executes arbitrary DB-stored shell commands

| Field | Detail |
|-------|--------|
| Severity | **High** |
| Confidence | **VERIFIED** |
| Evidence | `scripts/cron_scheduler.php` `executeJob()`: `exec($command . ' 2>&1', …)` with `$job['command']` from `cron_jobs` table. |
| Exploit scenario | Compromised admin or SQL write to `cron_jobs.command` → RCE when CLI cron runs scheduler. |
| Root cause | No allowlist on command path/shape. |
| Recommended fix | Allow only `php` + realpath under `scripts/`; reject metacharacters. |
| Applied fix | Added `isAllowedCronCommand()` and reject path before `exec`. |
| Verification | `php -l scripts/cron_scheduler.php` OK. |
| Residual | **NOT VERIFIED** whether production cron rows already use allowed shapes only — ops must confirm job definitions still match allowlist. |

---

### SEC-03 — Real OS `exec()` in backup scripts

| Field | Detail |
|-------|--------|
| Severity | **Medium** |
| Confidence | **VERIFIED** |
| Evidence | `scripts/backup_db.php` builds `mysqldump` with `escapeshellarg`; CLI-only guard present. `scripts/automated_backup.php` requires `IN_BACKUP_SCRIPT`. |
| Risk | Shell execution surface; mitigated by CLI guards + escaping. |
| Applied fix | none (already CLI/include-guarded). |

---

### SEC-04 — Deploy API (`api/auto_deploy_db.php`)

| Field | Detail |
|-------|--------|
| Severity | **Medium** |
| Confidence | **VERIFIED** |
| Evidence | POST + `X-DEPLOY_KEY` constant-time compare; rate limit; defines `CLI_ACCESS` and runs migrations. |
| Risk | Key leak → schema migration as attack. Key length locally non-zero. |
| Applied fix | none. |
| Residual | Ensure production `DEPLOY_KEY` is high-entropy and never client-exposed. |

---

### SEC-05 — Installer reinstall surface

| Field | Detail |
|-------|--------|
| Severity | **Medium** (mitigated when locked) |
| Confidence | **VERIFIED** |
| Evidence | `install/index.php` 403 when `.installed` or substantial `.env` exists. `install_helper.php` blocks non-`check_status` when installed. |
| Residual | Deleting lock + `.env` re-enables installer (ops risk). |

---

### SEC-06 — SQL dynamic identifiers

| Field | Detail |
|-------|--------|
| Severity | **Low–Medium** |
| Confidence | **VERIFIED** (pattern) / exploitability **LIKELY** only if caller feeds untrusted names |
| Evidence | Hardcoded table lists in `admin/export_reports.php` (`users,courses,…`); admin GDPR `$tablesToClean` fixed map; `SHOW TABLES LIKE '$table'` with internal lists in system checks. Placeholders for IN-lists built from counts (prepared). |
| Applied fix | none (call sites inspected use fixed identifiers). |

---

### SEC-07 — CSP allows `'unsafe-inline'` and `'unsafe-eval'`

| Field | Detail |
|-------|--------|
| Severity | **Medium** (XSS impact amplifier) |
| Confidence | **VERIFIED** |
| Evidence | Root `.htaccess` Content-Security-Policy `script-src 'self' 'unsafe-inline' 'unsafe-eval' …` |
| Applied fix | none (would require broad UI/script rewrite). |

---

### SEC-08 — Exception messages rendered to users (escaped)

| Field | Detail |
|-------|--------|
| Severity | **Low** |
| Confidence | **VERIFIED** |
| Evidence | e.g. `student/notifications.php` `$error = 'Error: ' . $e->getMessage()` then `htmlspecialchars($error)`. |
| Risk | Info disclosure (paths/SQL text), not classic XSS when escaped. |
| Applied fix | none. |

---

### SEC-09 — Dual login entry (`auth/login.php` + `auth/login_simple.php`)

| Field | Detail |
|-------|--------|
| Severity | **Info / Low** |
| Confidence | **VERIFIED** |
| Evidence | Both implement CSRF + `password_verify` + rate limit patterns. |
| Risk | Maintenance divergence / doubled attack surface. |
| Applied fix | none. |

---

### SEC-10 — APP_DEBUG=true on local env

| Field | Detail |
|-------|--------|
| Severity | **High if production** / **Info local** |
| Confidence | **VERIFIED** local `.env`; production **NOT VERIFIED** |
| Evidence | `APP_DEBUG=true`, `APP_ENV=local` |
| Applied fix | none. |

---

### SEC-11 — Session fixation / hijacking controls

| Field | Detail |
|-------|--------|
| Severity | — |
| Confidence | **VERIFIED** positive control |
| Evidence | `session_regenerate_id(true)` in `SessionManager::login` and other paths. |

---

### SEC-12 — Upload path

| Field | Detail |
|-------|--------|
| Severity | **UNKNOWN** residual |
| Confidence | Partial **VERIFIED** |
| Evidence | `uploads/.htaccess` denies direct files; `download.php` / private uploads helpers exist (`includes/private_uploads.php`). Full upload validation path not exhaustively re-proven file-by-file this session. |

---

### SEC-13 — Open redirect

| Field | Detail |
|-------|--------|
| Severity | — |
| Confidence | **VERIFIED** mitigation present |
| Evidence | `sanitizeInternalRedirectTarget()` in `includes/auth.php`. No `header(Location: . $_GET…)` hits found. |

---

### SEC-14 — Hardcoded production secrets in PHP

| Field | Detail |
|-------|--------|
| Severity | — |
| Confidence | **VERIFIED** none found in app PHP (templates/examples only). |
| Note | Runtime secrets in `.env` (gitignored). |

---

### Categories scanned with no direct hits (verified scan)

| Category | Result |
|----------|--------|
| `eval()` | 0 |
| `shell_exec` / `passthru` / `proc_open` | 0 app |
| `unserialize` | 0 |
| Classic `echo $_GET` | 0 |
| Password `md5`/`sha1` storage | 0 (md5 used for rate-limit keys / non-password) |

---

## Phase 4 — Code quality / architecture

| Finding | Confidence | Notes |
|---------|------------|-------|
| No Composer PSR-4; procedural + service classes | VERIFIED | `includes/services/*` large (e.g. subscription control) |
| Dual course function libraries | VERIFIED | `includes/course_functions.php` vs `admin/includes/course_functions.php` |
| Alternate “simple” UIs | VERIFIED | `login_simple`, `courses_simple`, `dashboard_simple` |
| Massive course modules as PHP/HTML monoliths | VERIFIED | e.g. large `courses/*/index.php` |
| N+1 / performance | UNKNOWN | `PERFORMANCE_MONITOR_ENABLED` optional; no runtime profiling this audit |
| Duplicate identical PHP files | VERIFIED none (content-hash scan excluding PHPMailer) |
| Global state / session coupling | VERIFIED | Widespread `$_SESSION` usage |
| Dead assets candidates | UNKNOWN | theme-switcher, ajax-utils, mv_course, advanced-search — no static refs |

---

## Phase 5 — Cleanup performed

| Action | Result |
|--------|--------|
| Delete unused app files | **None** — no file met full UNUSED proof |
| Recommend manual review | Zero-static-ref assets; archive scripts after CLI-only confirmation; generated `reports/course_validation/*.json` |

---

## Phase 6 — Safe fixes applied (this session)

1. **CLI guards** on previously unguarded destructive/ops scripts under `scripts/security/`, `scripts/archive/`, plus early guard on `install/insert_burn_course.php`.
2. **Cron command allowlist** in `scripts/cron_scheduler.php` limiting execution to `php …/*.php` under `scripts/` without shell metacharacters.

No intentional feature/UI/API contract changes outside security deny paths for non-CLI SAPI.

---

## Phase 7 — Validation

| Check | Result |
|-------|--------|
| `php -l` on modified security-critical scripts | Pass (samples + cron_scheduler) |
| All `scripts/archive` + `scripts/security` PHP have CLI markers | Pass |
| Full automated test suite | **NOT VERIFIED** (none run end-to-end in browser/DB this session) |
| Production cron job compatibility with new allowlist | **NOT VERIFIED** — ops must validate |

---

## Residual work (prioritized)

1. Confirm production web server enforces same denies as `.htaccess` (especially `scripts/`, `config/`, `.env`).
2. Confirm cron job rows still match allowlist after SEC-02.
3. Set `APP_DEBUG=false` on any non-local environment.
4. Plan CSP tightening (remove `unsafe-eval`/`unsafe-inline`) with nonces already partially used in course shell.
5. Consolidate dual login/simple pages and dual course_functions libraries.
6. Dynamic analysis: cover upload endpoints and admin control-center APIs under authenticated fuzzing.
7. File-usage second pass with runtime coverage (Xdebug / access logs) before any mass deletion.

---

## Confidence statement

Findings marked **VERIFIED** cite concrete file evidence extracted from the tree.  
Items marked **UNKNOWN** / **NOT VERIFIED** were not proven from static code alone and were **not** treated as safe to delete or as confirmed vulnerabilities beyond the stated residual risk.

---

*End of forensic report.*


---

## Remediation pass (2026-07-11 follow-up)

The following fixes were applied after the initial forensic report, with behavior-preserving intent and git available for rollback.

### Security hardening applied

1. **Shared helpers** in `includes/error_handler.php`:
   - `publicErrorMessage()` — log real errors, return safe UI text (debug detail only when `APP_DEBUG`)
   - `safeSqlIdentifier()` / `quoteSqlIdentifier()` / `dbTableExists()`
2. **`requireCliOnly()`** helper in `includes/security.php`
3. **CLI guards** extended across remaining `scripts/archive/*` and `scripts/security/*`
4. **Cron command allowlist** in `scripts/cron_scheduler.php` (prior pass + retained)
5. **Info disclosure fixed** on student/mentor/instructor/supervisor notification pages, subscription, assessments, admin course create, certificates, assign_instructors, API save_slide_position
6. **SQL identifier hardening** in GDPR cleanup, export/reports health counts, system check table existence
7. **Session IP** storage now uses trusted-proxy-aware `getClientIP()` (no blind X-Forwarded-For trust)
8. **mysqldump** uses temporary defaults file (no password on process argv)
9. **Direct web access blocks** on `config/db.php` and `config/env.php`
10. **Deprecated dual surfaces reduced**:
    - `auth/login_simple.php` → redirect to `login.php`
    - `student/dashboard_simple.php` / `courses_simple.php` → auth + redirect to primary pages
11. **uploads/.htaccess** rewrite rules block PHP-like payloads under nested upload paths

### Intentionally not changed (risk of regression)

- Full CSP removal of `unsafe-inline` / `unsafe-eval` (requires frontend rewrite; course Tailwind browser runtime may need eval)
- Mass deletion of **UNKNOWN** assets/docs/SQL (no static proof of unused)
- Merging dual `course_functions` libraries (large behavioral risk)
- Changing local `.env` `APP_DEBUG` (operator-owned local setting)

### Validation

- `php -l` clean on modified PHP files sampled + all archive/security scripts
- CLI bootstrap smoke load: `publicErrorMessage` + `dbTableExists` + `requireLogin` available


---

## Remediation pass 2 (continue)

### Applied

1. **Control Center isolation**
   - `admin/control_center/.htaccess` — `Require all denied` (include-only via PHP)
   - `admin/includes/.htaccess` — same
   - Every `admin/control_center/*.php` requires `SUBSCRIPTION_CONTROL_CONTEXT`
   - Defined only in `subscription_control_api.php` and `subscription_control_center.php` after admin auth

2. **Slide position API hardened** (`api/save_slide_position.php`)
   - POST-only
   - `requireFullActivation()` + student role
   - Accepts CSRF via form, header, or JSON body (promoted before CSRF gate)
   - Rate limit 120/min per user
   - Bounded slide numbers

3. **Course shell client fix** (`assets/js/course_shell.js`)
   - Sends `X-CSRF-Token` + `csrf_token` on slide save (was silently failing CSRF)

4. **Course shell CSRF meta** always generated via `generateCSRFToken()`

5. **CSRF helper** more resilient to header casing

6. **Search API** category length cap + integer cast for `instructor_id`

7. **Archive setup scripts** validate/quote dynamic table names

### Validation
- `php -l` clean on modified files
- Direct include of control_center helper without context returns `403 Forbidden`


---

## Remediation pass 3 (uploads & downloads)

### Applied

1. **`isSafeFileUpload()` expanded** (`includes/security.php`)
   - Requires real `is_uploaded_file`
   - Blocks chained dangerous extensions (`.php`, `.phtml`, `.phar`, …)
   - Allowlists course-material extensions + matching MIME sets
   - Scans `.txt` for PHP/`<script` tags
   - Added `sanitizeContentTypeHeader()`

2. **`generateSecureFilename()`** allowlists extensions; empty basenames → `file`

3. **`resolveCourseUploadStoragePath()`** realpath containment under private/legacy roots

4. **`uploads/manage.php`**
   - Uses shared `isSafeFileUpload()`
   - Upload rate-limit (30 / 10 min per instructor)
   - Simplified secure storage path

5. **`uploads/download.php`**
   - Sanitized Content-Type header
   - CSP sandbox on download responses
   - Download rate-limit (120 / min)

6. **`auth/gdpr_export_download.php`**
   - realpath containment under allowed export directories

7. **`certificates/generate.php`**
   - Non-staff cannot spoof `student_id` query param

### Validation
- `php -l` clean on modified files
- Unit smoke: non-upload array fails `isSafeFileUpload`; Content-Type with params rejected


---

## Remediation pass 4 — major risks

### CRITICAL — PHP injection via generated course files (VERIFIED, FIXED)

**Root cause:** Course index generators interpolated user-controlled titles/content into PHP source with `addslashes` / quote embedding (`InstructorCourseManager::generateCourseTemplate`, `admin/includes/course_functions.php`).

**Impact:** Authenticated instructor/admin creating a course with a crafted title could write executable PHP to `courses/*/index.php` (RCE when the course page is opened).

**Fix:**
- All dynamic values embedded with `var_export()`
- Course file writes constrained under realpath of `courses/`
- `LOCK_EX` + path escape checks on write

### HIGH — Unsafe `.env` rewriting from admin settings (VERIFIED, FIXED)

**Root cause:** `admin/system_settings.php` rewrote `.env` with regex and raw POST values.

**Fix:** New `updateEnvFileValues()` in `includes/security.php`:
- Allowlisted keys only
- Path must be project `.env`
- Strips control/newline chars
- Validates host/port/encryption/email/bools
- Atomic write via temp file + rename, mode 0600

### HIGH — HTML sanitizer bypass vectors (HARDENED)

- Double entity-decode for URI checks
- `data:` URIs limited to safe image base64 types
- Second pass strips event handlers/`style` after `strip_tags`

### MEDIUM — Course template path bugs

- `admin/course_template.php` includes fixed to `__DIR__/../includes`
- Asset URLs use `../` base instead of broken `../../`

### Validation
- `php -l` clean on modified files
- Injection harness: evil title `x'); system('id'); //` produces valid PHP with escaped export, no executable `system()` statement

---

## Harmony pass — architecture-aligned cleanup

### Course content model (verified against live DB)

- **53 courses**: 50 static-folder modules (`html_content` empty), 3 with DB HTML.
- Launch order intentionally keeps **published `courses/{slug}/` first**, then `view_course.php` for CMS-only content.
- Documented in `docs/ARCHITECTURE_COURSE_CONTENT.md`.

### Instructor create/update aligned with admin CMS path

- `InstructorCourseManager::createBasicCourse` / `createHtmlCourse` now store **`html_content` in DB** and do **not** write new executable PHP under `courses/`.
- `updateHtmlCourse` updates `html_content`; optionally syncs an existing legacy static file if present.
- Matches `admin/create_html_course.php` security design.

### Removed (proven non-runtime)

- Root/auth planning docs with zero references
- Orphan frontend assets never linked from PHP/JS/CSS runtime
- Empty `edu_platform.db` / unused `schema_check.sql` / `check_links.sh`

### Kept on purpose

- `auth/login_simple.php`, `student/*_simple.php` as **redirect stubs** (bookmarks + system_check references)
- Admin tools without menu links but with auth (`get_user_details`, `issue_certificates`, orders alias)
- `scripts/archive/*` CLI ops tools (guarded, not web-runtime)
- All interactive `courses/*` medical modules


---

## Security / cyber pass (auth-focused)

### HIGH — Remember-me token restored disabled accounts (FIXED)

`tryPersistentLogin()` previously restored sessions from `persistent_token` without checking
`is_active` / `email_verified` / `admin_approved`, and populated a partial session.

**Fix:** validate account gates, revoke tokens on fail, rotate token on success, call full `SessionManager::login()`.

### MEDIUM — Login user-enumeration timing (HARDENED)

Always run `password_verify()` against a dummy bcrypt hash when the user row is missing or the stored hash is not bcrypt.

### MEDIUM — Audit IP spoofing via X-Forwarded-For (FIXED)

Login/logout audit events now use `getClientIP()` (proxy headers only when `TRUST_PROXY_HEADERS` is enabled).

### MEDIUM — HTTPS enforcer set HSTS on HTTP / trusted proxies blindly (FIXED)

`includes/https_enforce.php` rewritten:
- No HSTS on plain HTTP
- No force-redirect on local
- Proxy proto trusted only via existing trust helpers

### LOW — Forum role badge output (HARDENED)

Author role labels/classes escaped and restricted to `[a-zA-Z]`.

### Defense-in-depth

`bootstrap.php` emits baseline security headers for non-Apache SAPIs.

