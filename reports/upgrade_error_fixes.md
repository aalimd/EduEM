# Upgrade error fixes (2026-07-11)

## Found via smoke tests

1. **index.php / many pages: `htmlspecialchars() expects at most 4 arguments, 5 given`**
   - Cause: earlier batch upgrade injected ENT flags into nested calls and doubled flags.
   - Fix: `scripts/repair_htmlspecialchars_corruption.php` across 36 files (~54 replacements).

2. **forums/index.php: headers already sent**
   - Cause: `requireFullActivation()` after `header.php` (HTML already sent).
   - Fix: move auth check before header include.

## Verification

- PHP lint: 0 parse errors
- PHPUnit: 12/12 OK
- HTTP smoke: home, auth, dashboards, courses, forums, APIs — no fatals
