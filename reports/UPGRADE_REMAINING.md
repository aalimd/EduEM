# Remaining upgrade work

Generated: 2026-07-11T12:47:03+00:00
PHP lint status: **all clean** (366 files)

## Status snapshot

| Item | Status |
|------|--------|
| Parse errors | **0** |
| Real htmlspecialchars corruption | **0** |
| Upgrade markers | **366/366** (repair script stamped) |
| PHPUnit | 12 tests OK |
| HTTP smoke (public pages) | Pass |

## Done (no further file-level upgrade needed for PHP 8.4)

Full file list: `reports/UPGRADE_FILES_OK.md`  
Machine JSON: `reports/upgrade_inventory.json`

### By directory (lint OK)
- `(root)/`: **7**
- `admin/`: **74**
- `api/`: **17**
- `auth/`: **14**
- `certificates/`: **6**
- `config/`: **3**
- `courses/`: **56**
- `forums/`: **3**
- `includes/`: **51**
- `install/`: **5**
- `instructor/`: **15**
- `mentor/`: **6**
- `reports/`: **1**
- `scripts/`: **62**
- `src/`: **8**
- `student/`: **19**
- `supervisor/`: **10**
- `tests/`: **6**
- `uploads/`: **3**

## Still open (structural / deeper modernization)

Not broken — next upgrade tracks:

1. **Auth service extraction** — peel `includes/auth.php` (~960 lines) into `src/Auth/` (login gates, activation, role helpers) with BC wrappers
2. **Subscriptions service** — peel `includes/subscription_functions.php` (~3000 lines)
3. **Course shell / progress** — `course_shell_renderer.php`, `progress_service.php` → `src/Course/`
4. **API response consistency** — done for all primary APIs (encode via `ApiResponse::json` / helpers; legacy HTTP-200 + `success` field preserved where needed).
   - Optional later: unify all to proper HTTP status codes (would need client QA)
5. **Legacy PHPMailer tree** — remove `includes/PHPMailer` after production always has Composer `vendor/`
6. **Integration tests** — authenticated smoke for enroll / progress / notes / bookmarks
7. **Admin POST audit** — exercise mutation endpoints under PHP 8.4 with fixtures
8. **Ops** — Hostinger PHP 8.4, `composer install --no-dev`, git commit (deferred by request)

## Explicitly out of scope for “file upgraded / no errors”

- `includes/PHPMailer/**` third-party vendored fallback (Composer package is primary)
- `vendor/**`, `node_modules/**`, `tmp/**`, `backups/**`, `release/**`

## Continue session notes (2026-07-11T12:49Z)

- Migrated enrollment/progress/profile/notifications/health/save_slide_position to ApiResponse encoding (payload shapes preserved).
- Added return types on auth helpers (requireLogin, getCurrentUser, isUserAdmin, etc.) without strict_types on auth.php.
- Verification: parse_errors=0, phpunit 12/12, smoke 14 URLs 0 fatals.

## Continue 2026-07-11T12:50Z
- Added `src/Auth/Gates.php`, expanded `Access`
- Added `src/Course/Progress` facade
- Typed ProgressService methods; fixed getProgress false→null for PHP 8.4
- PHPUnit 16 tests OK; smoke 0 fatals; parse_errors=0


### Update
1. **Auth service extraction** — largely done for gates:
   - `Access` (session accessors + logout), `Activation`, `Gates`, `BetaAck`, `Redirect` (incl. home→dashboard)
   - `Foundation\Maintenance` (checkMaintenanceMode BC)
   - Remaining in auth.php: beta DB helpers, path builders, include-time home redirect call, BC wrappers
2. **Subscriptions service** — **essentially complete** (logic owned in `src/Subscription/*`):
   - Pure: `Currency`, `Levels`, `System`, `PaymentStatus`, `Promotion` discount math
   - Schema/DB: `Schema`, `Promotion` lifecycle, `Payment`, `Plans`, `UserSubscriptions`
   - Matrix: **`PlanCourses`** (matrix, assign, bulk, sync, stats, access mode)
   - Content: **`Content`** (features, FAQs, stats, active courses, plan features)
   - Facades: `Catalog`, `Mutations`
   - Course access: `Course\Access`
   - `includes/subscription_functions.php` is now **BC wrappers + deprecated init DDL only** (~668 lines)
3. **Course shell / progress** — strong:
   - `Course\Progress` full facade (get/all/stats/slides/complete)
   - `Course\Shell` pure helpers (escape, plainText, tones, estimate, chunk) + BC in renderer
   - **`Course\Enrollment`** owns check/require access, enrollments, progress, stats
   - **`Course\PageAuth`** owns include-time gate (login + directory resolve + access redirects)
   - `course_auth.php` is thin bootstrap + BC wrappers (~230 lines)
   - Pure shell logic mostly in `Course\Shell` (quiz/flashcard/quick-review normalize)
   - Remaining optional: large HTML markup body in `course_shell_renderer.php` only


## Continue session (subscription facade)

- Added `src/Subscription/Catalog.php` (read-only facade over legacy helpers)
- Typed pure helpers: `getAllowedCourseLevels`, `getSupportedCurrencies`, `getSubscriptionPlans`, `isSubscriptionSystemEnabled`, `getDisplayCurrency`, `formatCurrency`, `hasAccessToCourse`
- Tests: `tests/SubscriptionCatalogTest.php` (PHPUnit 20 total)
- Verification: parse_errors=0, smoke OK on home/login/subscription pages



## Continue (subscription mutations)

- Added `src/Subscription/Mutations.php` (create/assign/cancel/processPaymentStatus — delegate only)
- Typed `createUserSubscription`, `assignUserSubscription`, `cancelUserSubscription`, `getUserSubscriptionHistory`, `getUserSubscription`
- Hardened `getUserSubscription` so PDO `fetch()` never returns false under `?array`
- Tests: SubscriptionMutationsTest (23 tests total)


## Continue (course shell + integration smoke)

- Added `src/Course/Shell.php` (escape/plainText/wordCount/tonePalette/legacyBookmarkConfig)
- `courseShellEscape` prefers Shell facade when available
- Typed `getCurrentCourse(): ?array`, `getCurrentCourseId(): int`, `requireCourseAccess(): void`
- Integration smoke: `tests/Integration/BootstrapSmokeTest.php`
- PHPUnit: 30 tests / 94 assertions OK


## Continue (auth Redirect extract)

- Added `src/Auth/Redirect.php` (open-redirect sanitizer, maskEmail, appendQuery, role dashboards, isTruthy)
- `includes/auth.php` BC wrappers delegate to facade when available
- Tests: `tests/AuthRedirectTest.php`
- PHPUnit: 35 tests / 116+ assertions


## Continue (beta-ack + activation facades)

Evidence-based (no claim without verification):
- Added `src/Auth/BetaAck.php`, `src/Auth/Activation.php`
- Typed beta/shared-account/activation helpers in `includes/auth.php`
- Tests: AuthBetaAckTest; full suite 37 tests / 125 assertions OK
- real_corruption scan + parse lint + HTTP smoke re-run


## Continue (beta persistence + Session/Security typing)

Verified:
- `BetaAck::hasAcknowledged()` / `record()` (logic moved from auth.php; wrappers delegate)
- SessionManager return types: initialize/isLoggedIn/isFullyActivated/getCurrentUser/login/logout/destroy
- security.php typed: isSecureContext, isValidIpAddress, getClientIP, hashPassword, verifyPassword, sanitizeFilename, generateSecureString (odd-length fix)
- PHPUnit 40 tests / 136 assertions OK; parse_errors=0; HTTP smoke 0 fatals


## Continue (security/session typing + beta gate wiring)

Verified:
- SessionManager: regenerateId/set/get typed
- security.php: isSafeFileUpload, rate-limit helpers, course path + CSS sanitizers typed; safer json_decode/glob null handling
- enforceBetaAcknowledgementGate uses BetaAck facades + JSON_UNESCAPED_* 
- PHPUnit 42 tests / 149 assertions OK
