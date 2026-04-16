# Course Rollback Candidate Review

**Date:** 2026-04-15  
**Repository:** `/Applications/XAMPP/xamppfiles/htdocs/EduBasic`

## Purpose

This report identifies the strongest candidates for rollback review or preserve-first restoration among the **majorly rewritten** courses.

It is meant to answer:

> Which rewritten courses are most likely to have lost meaningful old slide behavior or rich interaction patterns when compared with their previous git versions?

## Method

I compared each majorly rewritten course against its previous git version (`HEAD`) and scored it using a simple interaction-loss heuristic based on:

- old `data-on-click` density
- old `.quiz-option` density
- old slide count
- presence of legacy navigation / quiz / completion functions
- deletion-heavy diffs indicating large replacement of the original inline course page

This does **not** mean the new course is bad. It means the old version had enough custom interaction density that it deserves expert review before we assume the rewrite was a pure upgrade.

## Tier 1: Highest-Priority Rollback Review Candidates

These are the strongest candidates to inspect first.

- `Jaundice`
- `DKA`
- `MonitoringPatient`
- `Dyspnea`
- `AbdominalPain`
- `AdultFever`
- `Hypertension`
- `AlteredMentalStatus`
- `Confusion`
- `DizzinessVertigo`
- `ChestPain`
- `Weakness`

### Why these rank highest

- Their previous git versions had very dense inline interaction wiring.
- Their rewrites replaced large legacy slide decks wholesale.
- They are exactly the sort of courses where custom symptom-based decision flow may have been stronger in the older version.

## Tier 2: Strong Review Candidates

These also had rich older interaction patterns, but the risk looks slightly lower than Tier 1.

- `FemalePain`
- `Diplopia`
- `Seizures`
- `NauseaVomiting`
- `CardiacResuscitation`
- `Headache`
- `Shock`
- `VaginalBleeding`
- `Hemoptysis`
- `StrokeManagement`
- `Sepsis`
- `Syncope`
- `SoreThroat`
- `DepressedConsciousness`
- `ShortnessOfBreath`

## Tier 3: Lower-Priority Review Candidates

These were still major rewrites, but they are less obvious rollback candidates because the previous version was either thinner, less interaction-heavy, or structurally weaker to begin with.

- `ProceduralSedation`
- `NeonatalResuscitation`
- `AllergyAnaphylaxis`
- `BurnManagement`
- `AorticDissection`
- `AcuteCoronarySyndrome`

## Excluded From Rollback Priority Ranking

These were **not** ranked as rollback candidates in this document:

### New courses with no git predecessor

- `HajjCardiovascularEmergencies`
- `HajjCrowdTraumaFirstResponse`
- `HajjHeatIllnesses`
- `HajjRespiratoryInfectionControl`

### Preserve-first courses

These already kept most of their original interaction structure and therefore should be reviewed separately, not treated as shell-rewrite rollback candidates.

- `Airway`
- `BloodComponents`
- `BrainResuscitation`
- `Cyanosis`
- `MV`
- `Neuroresuscitation`

### Light wrapper courses

These did not receive a major slide/interaction rewrite and are not meaningful rollback targets for this question.

- `AbdominalPainDemo`
- `BackPain`
- `BackPainManagement`
- `PainManagement`
- `PediatricResuscitation`
- `Resuscitation`
- `StandardTemplate`
- `TraumaAssessment`
- `TraumaResus`

## Recommended Expert Review Order

If an expert is going to inspect only a few courses first, the best order is:

1. `Jaundice`
2. `DKA`
3. `MonitoringPatient`
4. `Dyspnea`
5. `AbdominalPain`
6. `AdultFever`
7. `Hypertension`
8. `AlteredMentalStatus`
9. `Confusion`
10. `DizzinessVertigo`

## Practical Interpretation

- **Tier 1** is where I would look first for “the old interaction model may actually have taught better.”
- **Tier 2** is worth reviewing after Tier 1 if the expert wants a broader decision.
- **Tier 3** should be reviewed only after the higher-risk courses.

## Important Note

This report is a **priority screen**, not a final judgment.

A high score means:

- the previous version was interaction-rich
- the new version replaced a lot of that structure

It does **not** automatically mean rollback is correct. It means those courses deserve the closest expert side-by-side review.
