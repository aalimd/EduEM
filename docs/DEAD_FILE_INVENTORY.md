# Dead file inventory (evidence-based)

Only files with **zero** runtime references were deleted. Theme CSS under `assets/css/themes/` is loaded **dynamically** by `course_shell_renderer.php` from course config — do not delete by static search alone. `css/course_style.css` and `includes/legacy_course_shell.php` are used by multiple course modules.

## Deleted (cleanup passes)

| Path | Why safe |
|------|----------|
| `scripts/archive/*` (2026-07-11) | One-off fix/verify tools; zero runtime role (see `reports/DEAD_FILES_REMOVED.md`) |
| `tmp/rollback_snapshots/*` (2026-07-11) | Ephemeral local snapshots; not app code |
| `assets/fallbacks.css` / `assets/fallbacks.js` | Zero runtime refs |
| `includes/cache_functions.php` | Never required by app |
| `config/EXTERNAL_LINK_FEATURE.md` / `notification_indexes_analysis.md` | Orphan notes |
| `config/notification_indexes.sql` (+ individual / missing_only variants) | Duplicates of `notification_indexes_safe.sql` |
| `config/create_missing_notification_indexes.sql` | Superseded by `create_missing_indexes.php` |
| `scripts/course_fix_summary.md` / `generate_fresh_sql.py` | Zero refs |
| `reports/course_validation/*.json` | Stale validation output |
| `install/enroll_aaa.php`, `create_test_student.php`, seeders, old upgrade SQL | One-off / superseded |
| Regenerable `tmp/` smoke + forensic text | Ephemeral QA output |

Also removed macOS `.DS_Store` files outside `.git`.

## Deduplicated (not deleted — thin redirects)

| Path | Now |
|------|-----|
| `admin/system_check.php` | → `comprehensive_system_check.php` |
| `admin/complete_system_check.php` | → `comprehensive_system_check.php` |

## Fixed (archive path bugs)

`scripts/archive/*` required `../bootstrap.php` (resolved to missing `scripts/bootstrap.php`). Corrected to `../../bootstrap.php` (and matching `config/` / `includes/` paths) in 7 archive tools.

## Kept intentionally

- **Course themes** (`assets/css/themes/*`) — dynamic via shell renderer
- **`css/course_style.css`** — used by legacy course modules
- **`includes/legacy_course_shell.php`**, **`course_shell_renderer.php`** — course runtime
- **`favicon.ico`** — browser default request
- **`config/*.sql`**, **`scripts/db_updates/*`**, **`scripts/archive/*`**, **`scripts/security/*`** — ops/CLI tools (web-denied)
- **`reports/audit_courses.php`** — admin/CLI audit (web-denied by `reports/.htaccess`)
- **Redirect stubs** (`*_simple.php`) — backward-compatible redirects
- **`docs/`** — operator documentation

## Policy

- Never delete `courses/`, active role apps, `api/`, or anything with live refs.
- Prefer fixing bugs over deleting features.
- Re-scan with courses included before deleting theme/CSS/shell files.
