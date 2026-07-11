# PHP 8.4 baseline status

Updated: 2026-07-11 (continue-all modernization)

## Runtime
| Item | Status |
|------|--------|
| Min PHP | **8.4.0** |
| Local FPM | **8.4.19** (`fpm-fcgi`, Valet socket) |
| API version | `php_ok` / `satisfied: true` |
| PHPUnit | **135 tests / 713 assertions** |
| audit_php84 | **0 hits** |
| Unauth HTTP smoke (23 URLs) | **0 Deprecated/Fatal/TypeError** |
| Authenticated fixture tests | Enrollment + free course + subscriber (local DB) |
| Enroll API | `Enrollment::enroll` + already-enrolled fixture |

## Modernization inventory (`src/`)

### Auth
- `Access`, `Activation`, `BetaAck`, `Gates`, `Redirect`

### Course
- `Access` (subscription entitlement)
- `Enrollment` (enroll/limit, check access, progress update, stats)
- `PageAuth` (include-time course page gate)
- `Progress` (facade over `ProgressService`)
- `Shell` (pure shell helpers: escape, quiz/flashcard/microcheck, quick review, tones)
- `Bookmarks` (slide id/kind/nav normalizers)
- `Notes` (student note text/scope normalizers)

### Security
- `Csrf`, `Http` (IP/context/filename/course path/CSS color/outbound URL/disposition/content-type)
- `RateLimit` (file-based shared-hosting limiter)
- `Uploads` (extension/MIME upload safety)
- `Secrets` (log redaction; keep DB/mail credentials in `.env` only)

### Certificates
- `Certificates\Service` (settings, issue, verify, list, track)

### Subscription
- `Catalog`, `Mutations`, `Currency`, `Levels`, `System`, `Schema`
- `Payment`, `PaymentStatus`, `Promotion`
- `Plans`, `UserSubscriptions`, `PlanCourses`, `Content`

### Foundation / HTTP / Security
- `Version`, `Maintenance`, `ErrorHandler`
- `Connection`, `JsonResponse`, `Csrf`, Support helpers

## Procedural leftovers (acceptable)
- Large HTML render body in `includes/course_shell_renderer.php` (helpers peeled; markup remains)
- Deprecated DDL init in `subscription_functions.php` (BC wrappers only for app logic)
- Vendored PHPMailer fallback tree (Composer primary)

## Explicitly deferred
- Authenticated fixture e2e (enroll → open course → progress) with seeded users
- Git commit (user requested no commit unless asked)
- Hostinger production PHP 8.4 + `composer install --no-dev`
