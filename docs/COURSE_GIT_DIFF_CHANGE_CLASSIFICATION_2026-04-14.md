# Course Git Diff Change Classification

**Date:** 2026-04-14  
**Repository:** `/Applications/XAMPP/xamppfiles/htdocs/EduBasic`

## Method

This report compares the current working tree against the previous git version (`HEAD`) for every changed course entry point under `courses/*/index.php`.

I classified courses into these buckets:

- **Full rewrite / major change**
  - The old inline slide deck or page structure was largely replaced.
  - The course now uses the shared shell renderer (`includes/course_shell_renderer.php`), or the course is completely new.
  - This usually means the slide flow, interaction model, and course content structure changed materially.

- **Preserve-first with significant refresh**
  - The old slide deck and core interaction model were kept.
  - New UX chrome, bookmarks/focus behaviors, styling, and some content or interaction upgrades were added.
  - These are meaningful changes, but not a wholesale replacement of the original course.

- **Wrapper-only / light change**
  - The old slide deck and interaction model were essentially preserved.
  - The main changes were shell wrapping, navigation chrome, or minor fixes.

## 1. Full Rewrite / Major Change

These courses were materially rebuilt compared with their previous git versions.

- `AbdominalPain`
- `AcuteCoronarySyndrome`
- `AdultFever`
- `AllergyAnaphylaxis`
- `AlteredMentalStatus`
- `AorticDissection`
- `BurnManagement`
- `CardiacResuscitation`
- `ChestPain`
- `Confusion`
- `DKA`
- `DepressedConsciousness`
- `Diplopia`
- `DizzinessVertigo`
- `Dyspnea`
- `FemalePain`
- `Headache`
- `Hemoptysis`
- `Hypertension`
- `Jaundice`
- `MonitoringPatient`
- `NauseaVomiting`
- `NeonatalResuscitation`
- `ProceduralSedation`
- `Seizures`
- `Sepsis`
- `Shock`
- `ShortnessOfBreath`
- `SoreThroat`
- `StrokeManagement`
- `Syncope`
- `VaginalBleeding`
- `Weakness`

### Why these are classified as major

- Their `index.php` files now call `includes/course_shell_renderer.php`.
- Git diff stats show large replacement-scale changes rather than small wrappers.
- The old slide/quiz markup was largely replaced by shell-rendered course configuration.
- Interaction methods changed from legacy inline slide pages to the shared shell model.

## 2. New Courses (No Prior Git Baseline)

These are major additions, but they do not have a prior version in git to compare against.

- `HajjCardiovascularEmergencies`
- `HajjCrowdTraumaFirstResponse`
- `HajjHeatIllnesses`
- `HajjRespiratoryInfectionControl`

## 3. Preserve-First With Significant Refresh

These courses kept their previous slide deck and core teaching interactions, but still received meaningful UX and/or content changes.

- `Airway`
- `BloodComponents`
- `BrainResuscitation`
- `Cyanosis`
- `MV`
- `Neuroresuscitation`

### Why these are not classified as full rewrites

- The previous slide count and core interaction model were largely preserved.
- The major additions were shell chrome, modern styling, bookmarks/theme/focus integration, and targeted clinical updates.
- In other words: these changed a lot visually and operationally, but they did **not** replace the old course logic the same way the shell rewrites did.

## 4. Wrapper-Only / Light Change

These courses did **not** undergo major slide-content or interaction rewrites when compared to git.

- `AbdominalPainDemo`
- `BackPain`
- `BackPainManagement`
- `PainManagement`
- `PediatricResuscitation`
- `Resuscitation`
- `StandardTemplate`
- `TraumaAssessment`
- `TraumaResus`

### Why these are classified as light

- The git diffs are relatively small.
- Slide counts and quiz structures were preserved.
- Changes were mainly shell wrapping, runtime compatibility, or bug fixes rather than replacing the educational content model.

## 5. Supporting Course-Specific Files Changed

These are not standalone course entry points, but they materially support the course changes:

- `courses/BurnManagement/content_loader.php`
- `courses/BurnManagement/content_source.php`
- `courses/StandardTemplate/course.js`

## Summary

- **Full rewrite / major change:** 33 existing courses
- **New major courses:** 4
- **Preserve-first with significant refresh:** 6
- **Wrapper-only / light change:** 9

## Important Reading Note

If an expert asks, “Which courses had their original slide content or interaction model substantially changed?”, the strongest answer is:

- The **33 full shell rewrites**
- The **4 new Hajj courses**

If the expert instead asks, “Which courses changed a lot visually or clinically, even if the old interaction model was kept?”, then include the **6 preserve-first significant refresh** courses as well.
