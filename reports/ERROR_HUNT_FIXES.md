# Error hunt fixes (previous-edit verification)

## Method
1. Full PHP 8.4 lint of all app PHP files
2. Strict HTTP scan of 208 entrypoints for real PHP diagnostics (Fatal/TypeError/custom Error div)
3. Runtime exercise of typed helpers under E_ALL
4. PHP-FPM log review

## Findings

| Finding | Severity | Fix |
|---------|----------|-----|
| Local DB always failed on first DSN (`host=localhost` → wrong socket) then fell back | Real (noise + risk) | **Fixed** in `config/db.php`: try XAMPP `unix_socket` first, then 127.0.0.1, then host |
| `getSubscriptionPlan()` could return `false` from `fetch()` | Type/risk | **Fixed**: `: ?array` + `is_array` guard |
| `getSubscriptionPlans()` fetchAll not strictly array | Risk | **Fixed**: coerce to array |
| Including `course_auth.php` outside a course page exits/redirects | By design (not a page bug) | Document only — do not require it as a pure library |
| Full page scan PHP fatals/warnings | None found | — |
| Parse errors | 0 | — |
| PHPUnit | 43/43 OK | — |

## Not bugs
- Unauthenticated course URLs redirect to login (expected)
- API 401/403 without auth (expected)
- Apache log noise for denied `uploads/` paths is intentional deny rules

## Status after fixes
- Lint: 0 parse errors
- HTTP smoke critical pages: 0 fatals
- PHPUnit: OK

## Continue (one-by-one payment/admin fetch safety)

### Fixed this pass
1. **Local DB connection order** (`config/db.php`) — prefer XAMPP unix socket first (stops noisy failed first attempt).
2. **`getSubscriptionPlan(): ?array`** — never return PDO `false`.
3. **`getSubscriptionPlans()`** — always return array.
4. **`processPaymentStatusUpdate(): array`** — typed + input validation (`Invalid transaction` for id 0).
5. **`extractPromotionDetailsFromPaymentData(): array`**
6. **`cancelUserSubscription`** — safe count fetch (no `false['cnt']`).
7. **`getSubscriptionStatistics` / `getUserSubscriptionStats`** — safe fetch row access.
8. **Admin pages** unsafe `$stmt->fetch()['key']` fixed in: dashboard, subscriptions, courses, users, categories, bulk_users, reports, sync_courses, audit_log, certificates.

### Verified
- PHPUnit 43/43 OK
- Admin/student critical pages smoke OK
- No parse errors on fixed files

## Continue (unguarded `$row['key']` after `fetch()` — PHP 8 TypeError)

When PDO `fetch()` returns `false` (no row / failure), using `$row['key']` (even with `??`) is a TypeError on PHP 8+. Pattern fixed: `$row = $stmt->fetch(...) ?: [];`

### Fixed this pass
| Area | Files |
|------|--------|
| Student | `progress.php`, `dashboard.php`, `profile.php` |
| Includes | `subscription_functions.php`, `progress_service.php`, `course_auth.php`, `notifications.php`, `email_functions.php` |
| Admin | `dashboard.php`, `sessions.php`, `reports.php`, `export_reports.php`, `categories.php` |
| API | `progress.php`, `health.php` |
| Instructor | `course_revisions.php` |
| Scripts | `backup_db.php`, `security/repair_subscription_plan_integrity.php` |
| Tooling | `scripts/audit_php84.php` ignores its own pattern source strings |

### Still safe (ternary-guarded, not changed)
- mentor/supervisor dashboards, session_manager, certificates/generate, install burn course

### Verified
- Lint: clean on touched files
- `php scripts/audit_php84.php`: **0** hits
- PHPUnit: **43/43** (155 assertions)
- HTTP smoke (home, login, health, student/admin dashboard): no PHP fatals
- Inline `fetch()['key']`: **0** remaining app-wide
