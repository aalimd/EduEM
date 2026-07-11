# Dead / no-role files removed (2026-07-11T12:54Z)

## Removed

### `scripts/archive/` (28 files)
One-off migration/fix/verify scripts with **zero runtime role** in the web app.
Not linked from any active entrypoint. Ops history lives in git if needed.

### `tmp/rollback_snapshots/`
Ephemeral local rollback copies (~15MB). Regenerable; must not ship.

### `.DS_Store`
macOS junk.

## Explicitly **kept** (have a role)

| Path | Role |
|------|------|
| `auth/login_simple.php` | BC redirect → login.php |
| `student/*_simple.php` | BC redirect + role gate |
| `admin/system_check.php`, `complete_system_check.php` | BC redirect → comprehensive |
| `admin/control_center/api_*.php` | Include-only APIs (403 if direct); gated by admin dispatcher |
| `admin/course_template.php` | Auth via `course_auth.php` |
| `api/version.php` | Public platform probe |
| `scripts/security/*` | CLI ops tools (web-denied) |
| `scripts/build_release.php`, backups, etc. | Release/ops |

## Policy
- Remove only zero-runtime-role clutter, not auth gaps (those get fixed, not deleted).
- Prefer git history over keeping one-off archive PHP in tree.
removed dead CLI-only duplicates of admin AJAX helpers
- `scripts/get_payment_method.php`, `scripts/get_transaction_details.php` — CLI-only copies; live UI uses `admin/get_*.php`
