# Course Portfolio Migration Plan

Last updated: 2026-04-14

Purpose: keep one clear master plan for every course in Edu EM so we can modernize the UX without losing strong teaching content, useful interactions, or medical accuracy.

Implementation-truth note:

- This file includes target migration modes and rollout intent.
- For the exact current code state, use [COURSE_CURRENT_IMPLEMENTATION_REPORT_2026-04-12.md](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/docs/COURSE_CURRENT_IMPLEMENTATION_REPORT_2026-04-12.md).

## Core Decision After Airway

Airway changed the migration rule for the whole platform:

- do not flatten strong legacy courses into generic shell slides
- preserve good content, strong interaction methods, and clinically useful flow
- add the new UX around the course when the original teaching model is stronger than the shell rewrite
- only do full shell-native rewrites when the original course is weak, repetitive, or clearly benefits from standardization

This is now the default rule for all future course work.

## Migration Modes

- `Shell-live refine`
  Keep the course on the shared shell. Improve medical content, visuals, and browser QA only.

- `Hybrid preserve + shell chrome`
  Keep the legacy slide deck and bespoke interactions. Add the newer UX around it:
  course drawer, progress, focus mode, bookmarks, swipe support, and modern visual polish.

- `Decision hold`
  Do not migrate yet. First decide scope, overlap, or whether the course should stay public.

- `Template/internal`
  Internal reference only. Not part of learner-facing migration scope.

## Non-Negotiables

- Keep strong original content unless it is wrong, outdated, duplicated, or clinically weak.
- Keep useful interaction methods unless they are broken or lower-value than the replacement.
- Every course gets a medical refresh pass before final QA.
- Every course gets a modern, intentional color direction. No bland default styling.
- Every learner-facing course should feel complete, attractive, and clinically usable on desktop and mobile.
- No course is marked done without:
  - syntax check
  - authenticated render check
  - progress/completion verification where applicable
  - browser QA for navigation, layout, and interaction behavior

## Visual Direction By Cluster

- `Airway / respiratory`
  Cyan, teal, slate, oxygen-line gradients, glassy emergency-monitor surfaces

- `Cardiovascular / shock`
  Crimson, deep navy, steel, amber accent, strong ECG and perfusion visual language

- `Neuro / resuscitation`
  Indigo, cobalt, ice-blue, sharp contrast, signal-and-localization feel

- `GI / abdominal / metabolic`
  Saffron, coral, plum, warm diagnostic palette with clean triage emphasis

- `Trauma / blood / procedures`
  Graphite, ember, amber, tactical overlays, command-center energy

- `Women’s health / pelvic`
  Rose, burgundy, sand, warm neutral balance with high clarity

- `Hajj suite`
  Desert sand, copper, emerald, heat-haze gradients, field-medicine feel

## Portfolio Snapshot

- Total course entry points: `52`
- Shared-shell live: `37`
- Hybrid preserve-live: `15`
- Legacy pending: `0`
- Internal template entries already updated with hybrid shell UX: `1`

## Course-By-Course Master Tracker

### Hajj Suite

- `HajjHeatIllnesses`
  Status: `Shell-live refine`
  Plan: keep shell, keep expanded Hajj content, seasonal MOH/CDC refresh before presentation
  Visual direction: desert amber + cooling teal

- `HajjCardiovascularEmergencies`
  Status: `Shell-live refine`
  Plan: keep shell, preserve current structure, add only medical refresh and polish
  Visual direction: copper + cardiac red + slate

- `HajjRespiratoryInfectionControl`
  Status: `Shell-live refine`
  Plan: keep shell, preserve field workflow, refresh seasonal infection guidance
  Visual direction: sand + sage + sky

- `HajjCrowdTraumaFirstResponse`
  Status: `Shell-live refine`
  Plan: keep shell, preserve scene-command flow, polish trauma visuals
  Visual direction: sand + graphite + emergency orange

### Critical Care And Infection

- `Sepsis`
  Status: `Shell-live refine`
  Plan: keep shell, preserve recognition-to-resuscitation flow, refresh guideline details when needed
  Visual direction: deep teal + ember + slate

### Cardiovascular And Perfusion

- `AorticDissection`
  Status: `Shell-live refine`
  Plan: keep shell, preserve current structure, QA and content tightening only
  Visual direction: indigo + steel

- `AcuteCoronarySyndrome`
  Status: `Shell-live refine`
  Plan: keep shell, preserve current content, refresh guideline details as needed
  Visual direction: crimson + navy

- `ChestPain`
  Status: `Shell-live refine`
  Plan: keep shell, preserve differential-first ED flow
  Visual direction: red + charcoal + amber

- `CardiacResuscitation`
  Status: `Shell-live refine`
  Plan: keep shell, preserve arrest workflow, add browser QA and visual polish
  Visual direction: red + black + cobalt

- `Shock`
  Status: `Shell-live refine`
  Plan: keep shell, preserve physiology-first teaching and flashcards
  Visual direction: burgundy + steel + amber

- `Syncope`
  Status: `Shell-live refine`
  Plan: keep shell, preserve risk-stratification structure
  Visual direction: cobalt + white + gold

- `Hypertension`
  Status: `Shell-live refine`
  Plan: keep shell, preserve acute-care scope, refresh severe-hypertension content when needed
  Visual direction: ruby + navy + ivory

### Airway And Respiratory

- `Airway`
  Status: `Hybrid preserve + shell chrome`
  Plan: keep restored legacy content and interactions, continue with wrapper-style UX only
  Visual direction: cyan + teal + slate

- `Dyspnea`
  Status: `Shell-live refine`
  Plan: keep shell, preserve symptom-first triage
  Visual direction: sky + teal + graphite

- `ShortnessOfBreath`
  Status: `Shell-live refine`
  Plan: keep shell, preserve respiratory-management focus
  Visual direction: teal + indigo + charcoal

- `Hemoptysis`
  Status: `Shell-live refine`
  Plan: keep shell, preserve airway-and-embolization emphasis
  Visual direction: deep red + smoke gray

- `SoreThroat`
  Status: `Shell-live refine`
  Plan: keep shell, preserve airway-danger focus
  Visual direction: violet + teal + slate

- `Cyanosis`
  Status: `Hybrid preserve + shell chrome`
  Plan: preserve the existing fast-triage deck and wrap it with the new UX
  Visual direction: electric blue + indigo + slate

- `MV`
  Status: `Hybrid preserve + shell chrome`
  Plan: preserve current ventilator teaching flow and any advanced bedside logic; do not flatten
  Visual direction: steel + teal + ember

### Neuro

- `AlteredMentalStatus`
  Status: `Shell-live refine`
  Plan: keep shell, preserve umbrella neuro triage role
  Visual direction: indigo + ice blue

- `Confusion`
  Status: `Shell-live refine`
  Plan: keep shell, preserve delirium-focused role
  Visual direction: plum + cobalt + gray

- `DepressedConsciousness`
  Status: `Shell-live refine`
  Plan: keep shell, preserve coma/unresponsive focus
  Visual direction: navy + electric blue

- `Diplopia`
  Status: `Shell-live refine`
  Plan: keep shell, preserve localization-first scope
  Visual direction: cobalt + violet + silver

- `DizzinessVertigo`
  Status: `Shell-live refine`
  Plan: keep shell, preserve timing-and-triggers bedside logic
  Visual direction: indigo + mint + ice

- `Headache`
  Status: `Shell-live refine`
  Plan: keep shell, preserve red-flag-first emergency headache workflow
  Visual direction: indigo + coral + ice

- `Seizures`
  Status: `Shell-live refine`
  Plan: keep shell, preserve status epilepticus flow
  Visual direction: royal blue + crimson accent

- `StrokeManagement`
  Status: `Shell-live refine`
  Plan: keep shell, preserve reperfusion-first workflow
  Visual direction: cobalt + white + crimson accent

- `Weakness`
  Status: `Shell-live refine`
  Plan: keep shell, preserve localization and respiratory-risk focus
  Visual direction: slate + electric blue

- `BrainResuscitation`
  Status: `Hybrid preserve + shell chrome`
  Plan: preserve current specialized neurocritical flow, wrap with new UX, update evidence where weak
  Visual direction: indigo + cyan + graphite

- `Neuroresuscitation`
  Status: `Hybrid preserve + shell chrome`
  Plan: preserve current resuscitation logic, add shell chrome without flattening
  Visual direction: ultramarine + teal + black

### GI, Abdominal, Metabolic

- `AbdominalPain`
  Status: `Shell-live refine`
  Plan: keep shell, preserve killer-diagnosis exclusion logic
  Visual direction: saffron + coral + plum

- `AbdominalPainDemo`
  Status: `Decision hold`
  Plan: decide whether this stays as a public demo, becomes a sandbox, or is archived; do not migrate until that decision is made
  Visual direction: if kept, mirror AbdominalPain with lighter demo styling

- `AdultFever`
  Status: `Shell-live refine`
  Plan: keep shell, preserve broad fever evaluation
  Visual direction: ember + sky + slate

- `DKA`
  Status: `Shell-live refine`
  Plan: keep shell, preserve metabolic sequencing and monitoring
  Visual direction: magenta + cobalt + dark slate

- `Jaundice`
  Status: `Shell-live refine`
  Plan: keep shell, preserve cholestatic-versus-hepatocellular triage
  Visual direction: gold + olive + charcoal

- `NauseaVomiting`
  Status: `Shell-live refine`
  Plan: keep shell, preserve danger-pattern workflow
  Visual direction: coral + saffron + plum

### Allergy, Burn, Women’s Health

- `AllergyAnaphylaxis`
  Status: `Shell-live refine`
  Plan: keep shell, preserve adrenaline-first teaching and rapid recognition
  Visual direction: rose + crimson + cream

- `BurnManagement`
  Status: `Shell-live refine`
  Plan: keep shell, preserve burn algorithms, interaction audit before any deeper redesign
  Visual direction: ember + charcoal + brass

- `FemalePain`
  Status: `Shell-live refine`
  Plan: keep shell, preserve pregnancy-first acute pelvic pain triage
  Visual direction: rose + burgundy + sand

- `VaginalBleeding`
  Status: `Shell-live refine`
  Plan: keep shell, preserve hemorrhage-first triage
  Visual direction: burgundy + blush + warm stone

### Procedures, Monitoring, Sedation, Pediatrics

- `MonitoringPatient`
  Status: `Shell-live refine`
  Plan: keep shell, preserve trend-recognition and escalation focus
  Visual direction: cyan + lime accent + charcoal

- `ProceduralSedation`
  Status: `Shell-live refine`
  Plan: keep shell, preserve medication and monitoring structure
  Visual direction: violet + navy + aqua

- `NeonatalResuscitation`
  Status: `Shell-live refine`
  Plan: keep shell, preserve neonatal sequence and timing
  Visual direction: warm coral + soft teal + cream

- `PediatricResuscitation`
  Status: `Hybrid preserve + shell chrome`
  Plan: preserve the existing pediatric deck and upgrade UX around it
  Visual direction: cobalt + orange + white

### Trauma, Blood, Pain, Resuscitation

- `BloodComponents`
  Status: `Hybrid preserve + shell chrome`
  Plan: preserve current transfusion education flow, add stronger visual design and update evidence
  Visual direction: garnet + ivory + graphite

- `PainManagement`
  Status: `Hybrid preserve + shell chrome`
  Plan: preserve current teaching flow, modernize visuals, update analgesia guidance where needed
  Visual direction: amber + plum + slate

- `Resuscitation`
  Status: `Hybrid preserve + shell chrome`
  Plan: preserve current overview structure for now; later decide whether it remains a general primer or gets split/repositioned
  Visual direction: graphite + red + amber

- `TraumaAssessment`
  Status: `Hybrid preserve + shell chrome`
  Plan: preserve current primary-survey teaching and wrap with new UX
  Visual direction: steel + orange + charcoal

- `TraumaResus`
  Status: `Hybrid preserve + shell chrome`
  Plan: preserve current trauma resuscitation flow and modernize the shell around it
  Visual direction: ember + black + tactical gray

### Musculoskeletal And Overlap Review

- `BackPain`
  Status: `Decision hold`
  Plan: define its scope relative to BackPainManagement before migration; if kept, use hybrid preserve + shell chrome
  Visual direction: terracotta + slate + gold

- `BackPainManagement`
  Status: `Decision hold`
  Plan: define its scope relative to BackPain before migration; if kept, use hybrid preserve + shell chrome
  Visual direction: copper + charcoal + muted blue

### Template And Internal

- `StandardTemplate`
  Status: `Template/internal`
  Plan: keep as a build reference only; do not count as learner migration

## Rollout Order

### Wave 1: Finish The Remaining Real Legacy Courses With The Airway Rule

- `PainManagement`
- `PediatricResuscitation`
- `Resuscitation`
- `TraumaAssessment`
- `TraumaResus`

### Wave 2: Resolve Overlap Decisions

- `BackPain`
- `BackPainManagement`
- `AbdominalPainDemo`

### Wave 3: Shell-Live Content And Design Audit

Review every shell-live course for:

- medical refresh
- stronger visual direction
- interaction enrichment where the course feels too flat
- browser/mobile QA

Priority shell-live audit targets:

- `BurnManagement`
- `ChestPain`
- `StrokeManagement`
- `Sepsis`
- `MonitoringPatient`
- `CardiacResuscitation`
- full `Hajj` suite

## QA Gate For Every Course

Before any course is marked done:

1. Verify syntax and authenticated render.
2. Verify progress tracking and completion behavior.
3. Verify drawer map, focus mode, swipe, and bookmarks if enabled.
4. Verify the original interaction methods still work if the course is hybrid.
5. Verify mobile layout and no broken overflow.
6. Verify final medical review against current guidance.

Current saved code-level portfolio baseline, as of `2026-04-12`:

- all `52` course entry-point files pass syntax lint
- the current static audit pass is clean with no flagged course rows
- legacy and hybrid interaction-handler reference checks are clean
- known MCQ/runtime issues were corrected in:
  - [courses/Neuroresuscitation/index.php](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/courses/Neuroresuscitation/index.php)
  - [courses/PainManagement/index.php](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/courses/PainManagement/index.php)
  - [courses/TraumaResus/index.php](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/courses/TraumaResus/index.php)
- shared legacy-quiz hardening is now handled centrally in [assets/script.js](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/assets/script.js), which prevents repeat-answer clicks after a quiz option is disabled
- shared event-runtime hardening is now handled centrally in [assets/course_event_runtime.js](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/assets/course_event_runtime.js), which prevents `data-on-*` handlers from re-firing on disabled elements
- [courses/PediatricResuscitation/index.php](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/courses/PediatricResuscitation/index.php) received a direct legacy-quiz fix so wrong-answer feedback still highlights the true correct option under the `data-on-click` runtime
- legacy completion buttons were standardized onto the shared completion-button classes in the older interactive course set, so they now inherit the same loading-state UX and repeat-submit protection as newer course flows

## Definition Of Done

A course is done only when:

- the teaching quality is at least as strong as before
- the interaction quality is equal or better than before
- the visuals feel modern and intentional
- the knowledge is updated where weak or outdated
- the course works cleanly on desktop and mobile
