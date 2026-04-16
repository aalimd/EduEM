# Course Shell Authoring Guide

Last updated: 2026-04-14

Purpose: provide one clear standard for building or migrating shell-rendered courses on Edu EM.

Current library state:

- all `52` course entry points now use either the shared shell renderer or the preserve-first hybrid shell wrapper
- there are `0` fully legacy course entry points left in the codebase

## Preservation-First Migration Rule

The shell is not allowed to make a strong course worse.

If a legacy course already has good content structure, useful click-based teaching, or bespoke interactions that help learning:

- preserve the legacy teaching model
- add the modern UX around it instead of flattening it
- use the shared drawer, progress, focus mode, bookmarks, and mobile behavior as a wrapper layer
- only replace the original interaction model if the replacement is clearly better

Current example:

- [Essential Airway Management](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/courses/Airway/index.php) now uses this hybrid preserve-and-wrap approach
- [Emergency Cyanosis Management](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/courses/Cyanosis/index.php) now uses the same approach, with legacy slides preserved and new shell UX layered around them

## When To Use The Shell

Use the shell renderer for courses that should support:

- drawer-based section navigation
- focus mode
- mobile swipe navigation
- structured progress tracking
- consistent quiz and completion behavior

Current examples:

- [Hajj Heat-Related Illnesses](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/courses/HajjHeatIllnesses/index.php)
- [Aortic Dissection](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/courses/AorticDissection/index.php)
- [Acute Coronary Syndrome](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/courses/AcuteCoronarySyndrome/index.php)
- [Essential Chest Pain Evaluation](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/courses/ChestPain/index.php)
- [Allergy & Anaphylaxis](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/courses/AllergyAnaphylaxis/index.php)
- [Burn Management](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/courses/BurnManagement/index.php)
- [Acute Sepsis Management](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/courses/Sepsis/index.php)
- [Approach to Shock](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/courses/Shock/index.php)
- [Acute Stroke Management](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/courses/StrokeManagement/index.php)
- [Syncope in the Emergency Department](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/courses/Syncope/index.php)
- [Adult Fever Evaluation](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/courses/AdultFever/index.php)
- [Headache in the Emergency Department](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/courses/Headache/index.php)
- [Emergency DKA Management](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/courses/DKA/index.php)
- [Hemoptysis](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/courses/Hemoptysis/index.php)
- [Weakness Evaluation](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/courses/Weakness/index.php)
- [Nausea & Vomiting](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/courses/NauseaVomiting/index.php)
- [Jaundice](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/courses/Jaundice/index.php)
- [Hypertension](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/courses/Hypertension/index.php)
- [Sore Throat Management](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/courses/SoreThroat/index.php)
- [Female Pelvic Pain](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/courses/FemalePain/index.php)
- [Vaginal Bleeding](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/courses/VaginalBleeding/index.php)
- [Essential Abdominal Pain Evaluation](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/courses/AbdominalPain/index.php)
- [Emergency Dyspnea Management](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/courses/Dyspnea/index.php)
- [Shortness of Breath Management](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/courses/ShortnessOfBreath/index.php)
- [Approach to Altered Mental Status](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/courses/AlteredMentalStatus/index.php)
- [Emergency Delirium and Confusion](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/courses/Confusion/index.php)
- [Depressed Consciousness and Coma](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/courses/DepressedConsciousness/index.php)
- [Emergency Diplopia Evaluation](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/courses/Diplopia/index.php)
- [Emergency Dizziness & Vertigo Evaluation](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/courses/DizzinessVertigo/index.php)
- [Seizures and Status Epilepticus](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/courses/Seizures/index.php)
- [Procedural Sedation in the Emergency Department](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/courses/ProceduralSedation/index.php)
- [Patient Monitoring](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/courses/MonitoringPatient/index.php)
- [Cardiac Resuscitation Essentials](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/courses/CardiacResuscitation/index.php)
- [Neonatal Resuscitation](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/courses/NeonatalResuscitation/index.php)

Renderer entrypoint:

- [includes/course_shell_renderer.php](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/includes/course_shell_renderer.php)

## Minimum Course Config

Every shell course should define:

- `title`
- `subtitle`
- `author`
- `year`
- `theme`
- `estimated_minutes`
- `hero`
- `objectives`
- `slides`
- `summary`
- `quiz`
- `references`
- `completion_cards`
- `completion_message`

Optional but now supported:

- `slides[].flashcards`
- `slides[].micro_check`
- `slides[].nav_title`
- `minimum_slides`

## Required Authoring Conventions

### 1. Always Set `estimated_minutes`

Do not rely on auto-calculation unless the course is still in draft.

Production rule:

- the time badge should be honest, stable, and clinician-friendly
- many mature shell courses will naturally land around `20` to `25` minutes, but this is not the primary hard rule
- the real hard rule is rendered slide depth, not an artificial time target
- do not inflate the time badge dishonestly just to match a number

Reason:

- keeps the learner expectation stable
- avoids time swings when copy changes
- makes the drawer badge predictable

### 2. Every Production Shell Course Must Render More Than 20 Total Slides

This is now the platform standard.

Rule:

- every production shell course must render at least `21` total slides
- this total counts the full shell experience, not only the raw content slides
- objective slides, summary slides, rapid-review slides, quiz slides, reference slides, and completion all count
- if a course is still weak at `21`, enrich the teaching quality instead of adding filler

Renderer behavior:

- the shared shell now guarantees a minimum of `21` total slides unless a course is intentionally unpublished
- it does this by splitting objectives, summary, and references into real instructional slides and adding rapid-review slides only when needed
- authors should still write enough strong content that the course feels naturally rich, not artificially padded

### 3. Always Set `nav_title` For Each Slide

Use short labels that read well in the drawer.

Good examples:

- `Heart Rate First`
- `CTA and TEE`
- `Transfer`

Avoid:

- long sentence labels
- repeating the same prefix on every slide
- labels that only make sense inside the page body

### 4. Keep Slides Bite-Sized

Aim for one clear teaching idea per slide:

- one concept
- one algorithm
- one differential table
- one operational pearl

If a slide needs too much scrolling, split it.

### 5. Preserve Explicit Completion

Do not auto-complete courses based on slide visits.

The learner must still use the final completion action.

### 6. Treat HTML Blocks As Trusted Repo Content Only

The shell currently allows trusted HTML in:

- `hero.body_html`
- `hero.description`
- `hero.callout_body_html`
- `hero.callout_html`
- `hero.stats`
- `hero.highlights`
- `slides[].title_html`
- `slides[].heading_html`
- `slides[].content_html`
- `slides[].extra_html`
- `summary.callout_html`

This is appropriate for repo-owned course files.
If content ever becomes admin-authored or database-authored, add sanitization before reusing this pattern.

### 7. Use Flashcards For Compression, Not Decoration

Flashcards are now supported as a reusable shell component for quick recall.

Good uses:

- medication sequence reminders
- target ranges
- "red flag vs safe" distinctions
- short compare-and-contrast prompts

Avoid:

- long paragraphs
- reference lists
- content that belongs in the main body
- arbitrary HTML inside flashcards

Keep flashcards text-only in v1.

### 8. Use Micro-Checks For Immediate Application

Micro-checks are now supported as a reusable inline shell component.

Use them for:

- one high-yield scenario
- one bedside decision threshold
- one "what is the next step?" application moment

Avoid:

- long quizzes inside a content slide
- trick questions
- anything that changes course completion state

Micro-checks should reinforce the content while the learner is still on that slide. They are not replacements for the end quiz.

## Slide Structure

Each content slide should usually define:

```php
[
    'nav_title' => 'CTA and TEE',
    'title_html' => "<i class='fas fa-camera'></i> Advanced Imaging",
    'subtitle' => 'The Gold Standard',
    'heading_html' => "<i class='fas fa-stethoscope'></i> Confirming the Diagnosis",
    'content_html' => 'Main teaching content here.',
    'extra_html' => '<div class="card">Optional table or algorithm</div>',
    'pearl' => 'One operational or clinical pearl.',
]
```

Use `extra_html` only when it adds a table, checklist, algorithm, or visual structure that genuinely improves recall.

Optional flashcard structure:

```php
'flashcards' => [
    [
        'tone' => 'warning',
        'front_eyebrow' => 'Target',
        'front_title' => 'Blood pressure goal',
        'front_body' => 'Pause and recall the safe target before you flip.',
        'back_eyebrow' => 'Answer',
        'back_title' => 'SBP 100-120 mmHg',
        'back_body' => 'Use this only after heart rate is controlled.',
    ],
],
```

Supported `tone` values:

- `primary`
- `info`
- `success`
- `warning`
- `danger`

Optional micro-check structure:

```php
'micro_check' => [
    'tone' => 'danger',
    'eyebrow' => 'Scenario',
    'title' => 'Quick Heatstroke Decision',
    'prompt' => 'A pilgrim is confused with severe hyperthermia. What is the next step?',
    'options' => [
        'A' => 'Oral fluids only',
        'B' => 'Rapid cooling and emergency evacuation',
        'C' => 'Wait for labs',
        'D' => 'Resume walking slowly',
    ],
    'answer' => 'B',
    'explanation' => 'Central nervous system dysfunction plus severe hyperthermia should be treated as heatstroke.',
    'success_message' => 'Correct. This is a cooling-and-transfer emergency.',
    'failure_message' => 'This scenario should not be managed as simple exhaustion.',
],
```

## Summary Structure

Use the summary slide for compression, not repetition.

Recommended pattern:

- `core_points`: what the learner must remember
- `pearl_points`: practical bedside or operational habits
- `callout_html`: short bridge into the quiz

## Quiz Structure

Keep the default shell quiz shape:

- 5 questions is the standard target
- one best answer
- short explanation after answer reveal

Each question should define:

```php
[
    'q' => 'Question text',
    'opts' => [
        'A' => 'Option A',
        'B' => 'Option B',
        'C' => 'Option C',
        'D' => 'Option D',
    ],
    'ans' => 'B',
    'exp' => 'Why the answer is correct.',
]
```

## Migration Checklist

When converting a legacy course into the shell:

1. Preserve the course learning sequence before changing visual structure.
2. Convert the hero and objectives into shell config arrays.
3. Convert each old slide into a `slides[]` item with a short `nav_title`.
4. Add an explicit `estimated_minutes`.
5. Verify the final rendered course lands above `20` total slides.
6. Convert the summary, quiz, references, and completion state into shell config sections.
7. Anchor the renderer include with `__DIR__`.
8. Add optional flashcards only where they improve memory or rapid retrieval.
9. Run syntax checks.
10. Verify auth, enrollment, progress tracking, and completion behavior.
11. Verify any micro-check reveals feedback correctly without affecting navigation or completion.

## QA Checklist

Before calling a shell course ready:

1. `php -l` passes on the course file and shared renderer.
2. Drawer labels are short, readable, and unique enough.
3. Focus mode does not hide required course actions.
4. First slide tracking marks the course `in_progress`.
5. Final completion sets the course to `completed`.
6. Certificate generation still works when expected.
7. Mobile swipe does not interfere with quiz or table interaction.
8. Flashcards flip correctly with mouse, touch, and keyboard.
9. Saved bookmark links still reopen the intended slide when present.
10. Micro-checks reveal the correct answer, explanation, and feedback without blocking slide navigation.
11. The rendered course total is greater than `20` slides.

## Good Reference Files

- [includes/course_shell_renderer.php](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/includes/course_shell_renderer.php)
- [assets/js/course_shell.js](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/assets/js/course_shell.js)
- [assets/css/course-shell-ui.css](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/assets/css/course-shell-ui.css)
- [courses/HajjHeatIllnesses/index.php](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/courses/HajjHeatIllnesses/index.php)
- [courses/AorticDissection/index.php](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/courses/AorticDissection/index.php)
- [courses/AcuteCoronarySyndrome/index.php](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/courses/AcuteCoronarySyndrome/index.php)
- [courses/AllergyAnaphylaxis/index.php](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/courses/AllergyAnaphylaxis/index.php)
