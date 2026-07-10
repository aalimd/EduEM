# Course content architecture (source of truth)

## Two content modes (intentional)

1. **Hand-authored EM modules** under `courses/{Slug}/index.php`
   - Primary path for interactive slide courses.
   - Launched when `isCourseDirectoryPublished(slug)` is true.
   - URL: `/courses/{Slug}/` via `course_auth.php`.

2. **CMS / instructor / admin HTML courses** stored in `courses.html_content`
   - Created by `admin/create_html_course.php` and `InstructorCourseManager`.
   - No executable PHP is generated under `courses/` for new CMS content.
   - Launched via `student/view_course.php?id={id}` when no published directory exists.

## Resolver

`resolveStudentCourseUrl($id, $directoryName, $htmlContent)`:

1. If published static directory exists → `../courses/{slug}/`
2. Else → `view_course.php?id={id}` (DB HTML)

## Edits

- Admin HTML editor and instructor content editor update `html_content`.
- Static modules are edited as files under `courses/` (or admin tools that touch those files).

## Do not

- Do not prefer `html_content` over a published static module (would break AbdominalPain-style courses that may also have DB HTML copies).
