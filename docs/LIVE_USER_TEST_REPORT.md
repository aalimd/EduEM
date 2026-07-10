# Live user test report

## Accounts tested
- Admin username `admin` (password verified against DB hash; not stored here)
- Student username `test` (password verified against DB hash; not stored here)

## Results (after fixes)

| Area | Result |
|------|--------|
| Admin login | PASS → `/admin/dashboard` |
| Student login | PASS → `/student/dashboard` |
| Admin pages (users, courses, settings, …) | PASS HTTP 200, no PHP fatals |
| Student pages (courses, progress, profile, …) | PASS |
| Open Airway course | PASS → `/courses/Airway/` |
| View AbdominalPain CMS/viewer | PASS |
| Uploads manage/browse | PASS (after permission + htaccess fix) |
| API enrollments list aliases | PASS |
| API progress | PASS |

## Bugs found and fixed during this run

1. **Missing DB objects for live features**
   - Created `persistent_tokens` (remember-me)
   - Added `enrollments.current_slide` (slide resume)
   - Migration: `migrations/08_persistent_tokens_and_slide.sql`

2. **Student not enrolled in Airway**
   - Enrolled `test` in course_id=2 (Airway) so access path works

3. **Uploads 403**
   - Cause: directory/file permissions (`rw-r-----` / non-executable dir) + clean-URL rewrite turning `manage.php` into extensionless path denied by `Require all denied`
   - Fix: chmod 755/644 for entrypoints; exclude `/uploads/` from root clean-URL rewrite; restore secure uploads `.htaccess`

4. **Enrollment API aliases**
   - `list` / `my_courses` / `enrolled` / `status` now map to `get_enrollments`

## Not bugs
- Admin Users page contains password fields for reset UI (not a login failure)
- CSS color `#f59e0b` is not a PHP warning

## Final smoke
All critical authenticated checks: **FAILS=0**
