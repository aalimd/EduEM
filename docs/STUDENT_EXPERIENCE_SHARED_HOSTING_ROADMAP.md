# EM Edu Platform Student Experience Roadmap

Date: 2026-04-16  
Environment target: Hostinger shared hosting  
Purpose: keep one practical, resource-aware plan for improving the student learning experience without introducing infrastructure that is unsafe, expensive, or fragile on shared hosting.

This file is the source of truth for student-facing experience work after the core auth/course rollout.  
If priorities change later, update this document first.

---

## 1. Mission

Make the platform feel more effective, personal, and helpful for students while staying:

- safe for shared hosting
- cheap to run
- easy to maintain
- fast on mobile and lower-end devices
- simple to roll back if something goes wrong

This is not a “build everything” plan.  
It is a disciplined roadmap for features that give the biggest learner value per unit of server cost.

---

## 2. Hard Constraints

We are designing for Hostinger shared hosting, so the roadmap must respect these limits:

- PHP + MySQL are the primary runtime
- no long-lived workers or daemons
- no WebSockets or real-time systems
- no external search engine
- no queue system requirement
- no heavy analytics pipelines
- no expensive per-user background generation
- no heavy client-side framework rewrite
- database changes must be additive and safe
- every phase must be deployable independently

---

## 3. Current Baseline

These capabilities already exist and should be treated as the starting point, not rebuilt from zero:

- Student dashboard exists in [student/dashboard.php](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/student/dashboard.php)
- Dashboard already shows:
  - learning stats
  - recent courses
  - learning streak
  - progress charts
  - a `Continue Where You Left Off` block
  - `My Clinical Pearls` bookmark library when bookmark tables are available
- Course bookmark APIs already exist:
  - [api/toggle_slide_bookmark.php](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/api/toggle_slide_bookmark.php)
  - [api/list_slide_bookmarks.php](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/api/list_slide_bookmarks.php)
  - [includes/course_bookmarks.php](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/includes/course_bookmarks.php)
- My Courses already has improved protected-course bounce and highlighting in [student/courses.php](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/student/courses.php)
- Course progress and enrollments already exist and are usable as the backbone for smarter student features

Implication:

- we should extend the current student workflow
- we should not replace it with a new architecture

---

## 4. Product Principles

Every feature in this roadmap should follow these rules:

1. Prefer learner value over visual novelty.
2. Prefer simple reads over expensive writes.
3. Prefer server-rendered pages over heavy client apps.
4. Prefer rule-based intelligence over “smart” infrastructure.
5. Prefer manual save actions over high-frequency autosave.
6. Prefer one small feature shipped well over a broad unstable system.
7. Do not add a feature if it creates hosting risk that outweighs learning value.

---

## 5. Non-Goals For Shared Hosting

These should not be part of the near-term roadmap unless the platform moves to VPS/cloud infrastructure:

- live discussion or chat
- collaborative study rooms
- real-time notifications
- AI tutor for every student session
- vector search or external search servers
- large analytics dashboards with complex aggregation jobs
- full PWA offline sync engine
- background workers that depend on queues
- automated content generation at scale

These are not bad ideas. They are just the wrong ideas for the current infrastructure.

---

## 6. Roadmap Overview

### Phase 1. Dashboard Refinement
Goal: make the student dashboard more immediately useful without adding infrastructure.

Scope:

- strengthen the existing `Continue Where You Left Off` block
- show clearer resume context:
  - course title
  - progress percentage
  - last activity date
  - current status
- add a simple `Next Best Step` panel:
  - resume current course
  - review saved pearls
  - continue a nearly completed course
- improve empty states for students with no enrollments
- make the top dashboard area feel more action-oriented and less report-like

Implementation style:

- use existing enrollment/progress data
- reuse existing dashboard query patterns
- avoid new background computation

Database impact:

- none required

Why this is safe:

- mostly read-only logic
- no high-frequency writes
- no new infrastructure dependency

Acceptance criteria:

- student can understand what to do next within 5 seconds of opening the dashboard
- empty dashboard no longer feels blank or confusing
- no measurable slowdown in dashboard load

Implementation note:

- Dashboard refinement is now live in [student/dashboard.php](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/student/dashboard.php).
- The top dashboard area now works as a lightweight `Learning Command Center` with stronger action hierarchy, resume context, next-step actions, and better empty states.
- The shared course-completion experience is now upgraded for shell and hybrid courses:
  - a more premium final completion slide in the shared shell
  - a shared success dialog with dashboard, quick review, course library, and certificate actions
  - better inline completion confirmation on the final slide
  - cleaner failure handling without raw alert-heavy UX
  - lightweight, shared-hosting-safe implementation using the existing completion endpoint

---

### Phase 2. My Clinical Pearls v2
Goal: turn bookmarks into a genuinely useful review tool.

Scope:

- improve the existing `My Clinical Pearls` dashboard section
- add a dedicated full-page pearls view later if needed
- allow lightweight filtering:
  - by course
  - by newest saved
  - by slide type
- allow removing saved pearls directly from the library
- add clearer “open exact slide” behavior everywhere
- improve empty-state guidance so students understand why saving slides matters

Implementation style:

- build on the existing bookmark table and APIs
- keep pagination and limits modest
- avoid loading the full library when only a few items are needed

Database impact:

- none required for the first enhancement pass

Why this is safe:

- feature backbone already exists
- we are improving usability, not adding a whole new system

Acceptance criteria:

- bookmarks feel like a personal study library, not a hidden extra
- student can save, open, and remove pearls without confusion

Implementation note:

- Dashboard pearls now include a dedicated `View All` path.
- A full student library page now exists at [student/clinical_pearls.php](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/student/clinical_pearls.php).
- The student header menu now includes a `Clinical Pearls` link for easier discovery.

---

### Phase 3. Quick Review Mode
Goal: let students review high-yield material faster without opening every full course.

Scope:

- add a `Quick Review` mode for shell and hybrid courses where practical
- show only:
  - key takeaways
  - red flags
  - algorithms
  - summary pearls
  - flashcards if already available
- keep full course access unchanged

Implementation style:

- derive from existing course metadata and flagged slide kinds
- do not create a second course engine
- do not generate content dynamically on the server

Database impact:

- none required

Why this is safe:

- mostly routing and filtering logic
- course content already exists
- no background jobs needed

Acceptance criteria:

- student can review a course’s essentials in a short pass
- quick review does not break the normal course flow

Implementation note:

- A first-pass `Quick Review` mode is now live for shared shell courses via the in-course top bar.
- It reuses existing slide metadata and switches the course into a high-yield subset without creating a second course engine.
- Preserve-first / hybrid legacy-shell courses now auto-derive a safe high-yield review subset in the shared shell runtime, so `?review=1` and the in-course review toggle work there too without per-course heavy customization.
- The shared course shell has also received a calmer premium polish pass:
  - adaptive compact top bar behavior on crowded desktop widths
  - improved mobile/top-bar reachability for notes, save-slide, review, focus, and theme controls
  - quieter inactive actions and drawer states so the content remains the visual priority
  - a stronger shared visual polish layer for preserve-first / hybrid courses so older inline course surfaces inherit better containers, hero banners, cards, quiz options, and spacing without per-course rewrites
  - shell stylesheet version bumping so hosted deployments pick up visual improvements reliably instead of serving stale cached shell CSS
  - cross-browser hardening for shared UI layers:
    - blur/glass fallbacks when `backdrop-filter` is weak or unsupported
    - better focus fallbacks when `:focus-visible` is not available
    - reduced sticky-hover behavior on touch browsers
    - safer title wrapping fallbacks on browsers without `text-wrap: balance`
  - no new infrastructure, database load, or background processing

---

### Phase 4. Notes Lite
Goal: allow students to write simple personal study notes without heavy infrastructure.

Scope:

- add personal notes per course or per slide
- start with plain text only
- add explicit save button
- add edit and delete
- optionally show notes in dashboard or course sidebar later

Implementation style:

- no autosave on every keystroke
- no rich text editor
- no attachments
- apply character limits
- load notes only where needed

Recommended data model:

- `student_notes`
  - `id`
  - `user_id`
  - `course_id`
  - `slide_id` nullable
  - `note_text`
  - `created_at`
  - `updated_at`
- indexes on:
  - `(user_id, course_id)`
  - `(user_id, course_id, slide_id)`

Why this is safe:

- small table
- low write frequency
- simple CRUD

Acceptance criteria:

- student can keep short personal notes while studying
- note feature does not meaningfully affect page speed

Implementation note:

- Notes Lite is now live with a lightweight `student_notes` table and explicit save/delete APIs.
- Students can review all notes from [student/notes.php](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/student/notes.php) and reach it from the dashboard, header menu, and sidebar.
- Shared shell courses now support in-course notes through the top-bar `Notes` action, with `slide` and `course` note scopes.
- The feature intentionally uses plain text, character limits, and manual save actions only, so it stays safe for shared hosting.

---

### Phase 5. Quiz Explanations And Weak-Topic Review
Goal: make assessments teach better, not just score better.

Scope:

- standardize stronger explanations after quiz answers
- add a lightweight missed-question review surface
- optionally track last missed questions for dashboard review
- surface weak-topic review without building a heavy analytics engine

Implementation style:

- first improve content and answer explanations
- then add small-scale missed-question tracking only if needed
- keep the storage model minimal

Recommended data model if tracking is added:

- `student_question_attempts`
  - `id`
  - `user_id`
  - `course_id`
  - `question_key`
  - `is_correct`
  - `created_at`

Optional later:

- aggregate only when displaying a page
- avoid scheduled aggregation jobs

Why this is safe:

- small row-level data
- no need for external analytics
- can be rolled out in stages

Acceptance criteria:

- quiz feedback improves learning value immediately
- dashboard can surface weak questions without expensive processing

Implementation note:

- Phase 5A is now live for shared shell courses.
- Shared shell quiz feedback now gives more educational post-answer guidance instead of a minimal right/wrong message.
- Shell-course attempts are now recorded in a lightweight `student_question_attempts` table through a small API with no background jobs.
- The student dashboard now surfaces unresolved missed shell-course questions in a `Review Missed Questions` block, showing only questions whose latest recorded attempt is still incorrect.
- This rollout is intentionally shell-first and additive, so hybrid/legacy quiz systems can be upgraded later without forcing a broad rewrite.

---

### Phase 6. Recommended Next Course
Goal: help students move through the library with less friction.

Scope:

- add simple rule-based next-course recommendations
- show recommended next steps:
  - after course completion
  - on dashboard
  - on empty states
- create small curated pathways:
  - emergency foundations
  - high-acuity resuscitation
  - cardiology
  - neurology
  - respiratory

Implementation style:

- start with static PHP mapping or a small admin-manageable table
- avoid any “smart recommendation engine”

Database impact:

- none if done via config first
- optional tiny table later if admin editing is needed

Why this is safe:

- no machine learning
- no heavy computation
- easy to tune manually

Acceptance criteria:

- student is rarely left wondering what to study next
- recommendations feel clinically sensible, not random

---

## 7. Recommended Build Order

This is the safest and highest-value order:

1. Dashboard Refinement
2. My Clinical Pearls v2
3. Quick Review Mode
4. Notes Lite
5. Quiz Explanations and Weak-Topic Review
6. Recommended Next Course

Reason:

- first improve the surfaces students already use
- then add lightweight personal learning tools
- then add small personalization layers

---

## 8. Hosting-Safe Technical Rules

Every implementation step should follow these rules:

- avoid new always-on background processes
- avoid per-request expensive joins on large tables without indexes
- cap list sizes aggressively
- paginate long student lists
- use explicit indexes for any new table
- prefer synchronous save actions over rapid autosave
- keep JavaScript small and page-local
- reuse existing auth and activation gates
- make all schema changes additive
- ship one feature flaggable/isolatable step at a time

---

## 9. Rollback Strategy

To keep risk low on shared hosting:

- each phase should be merged separately
- each database change should be additive and reversible
- new UI blocks should degrade gracefully if data is missing
- if a new table is unavailable, the page should hide the feature instead of erroring
- avoid combining schema, UI, and analytics changes in one deploy

Preferred release style:

1. schema or helper prep
2. small UI release
3. real browser QA
4. then next phase

---

## 10. QA Expectations

Before marking any phase complete:

- desktop QA on latest Chrome/Brave/Safari
- mobile QA on narrow screens
- light and dark mode check
- student with no enrollments
- student with one in-progress course
- student with multiple completed courses
- student with bookmarks
- student without bookmarks
- permission and auth check for APIs
- performance sanity check on Hostinger-like conditions

---

## 11. Deferred / Later Ideas

These are allowed to stay on hold until the platform grows or moves off shared hosting:

- richer learning analytics
- discussion features
- public learner profiles
- social/streak competition features
- advanced adaptive review
- AI-assisted summaries
- full offline mode

---

## 12. Working Notes

- Bookmarks are already live and should be treated as a foundation, not a future idea.
- The dashboard already has the bones of `Continue Learning`; phase 1 is refinement, not reinvention.
- Notes should remain intentionally simple.
- Quiz improvement should start with explanation quality before adding tracking complexity.
- Recommendation logic should be manually curated first.
- The shared shell UX is now functionally rich enough; the right next work is selective polish and teaching quality, not more top-bar features.
- Responsive shell QA remains important because mobile/tablet layout issues show up faster than desktop issues.

---

## 13. Definition Of Success

This roadmap is successful if:

- students return to the platform and know what to do next quickly
- review is easier than it is today
- important saved material is easier to revisit
- quizzes feel more educational
- the platform feels more personal without becoming heavy
- hosting performance stays stable
- deployment risk stays low

---

## 14. Immediate Next Phase

When implementation resumes, start with:

### Phase 5A

- improve quiz explanation quality course by course
- standardize short teaching explanations after correct and incorrect answers
- design the smallest safe missed-question storage model before adding it
- keep the first rollout lightweight and content-first

Current status:

- Shell-first rollout completed
- Dashboard weak-question review surface completed
- Next expansion, if needed, should target preserve-first / legacy quiz systems selectively rather than broad infrastructure work

This is the best next move because phases 1 through 4 are already live, and phase 5 adds learning value without pushing the hosting model too hard.
