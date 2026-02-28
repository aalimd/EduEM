# Course Audit Report (2026-02-28)

- Generated: 2026-02-28T18:00:14+01:00
- Total scanned: 46
- Data sources: filesystem (`courses/*/index.php`), DB snapshot (`courses` table), DB `html_content` where used (BurnManagement)

## Audit Rules

- **Broken**: missing directory/index, PHP syntax failure, missing static assets, missing auth guard on active DB course, or no slide structure.
- **Incomplete**: active course missing minimum structure (slides/MCQ/summary/references/core depth).
- **Insufficient**: soft quality/operational gaps (below ideal core depth, placeholder markers, unregistered/inactive course).

## Executive Summary

- Broken courses: 1
- Incomplete courses: 8
- Insufficient courses: 32

## Broken Courses

| Course | DB Active | Slides | Core | MCQ | Summary | Refs | Reason(s) |
|---|---:|---:|---:|---:|---:|---:|---|
| ProceduralSedation | 1 | 34 | 20 | 11 | Y | Y | Missing static assets referenced by index.php |

## Incomplete Courses

| Course | DB Active | Slides | Core | MCQ | Summary | Refs | Reason(s) |
|---|---:|---:|---:|---:|---:|---:|---|
| BurnManagement | 1 | 28 | 20 | 7 | Y | N | Missing references section |
| Cyanosis | 1 | 21 | 12 | 6 | Y | Y | Core knowledge depth is low (<15 non-quiz/non-summary slides) |
| DKA | 1 | 24 | 13 | 6 | Y | Y | Core knowledge depth is low (<15 non-quiz/non-summary slides) |
| DepressedConsciousness | 1 | 20 | 11 | 6 | Y | Y | Core knowledge depth is low (<15 non-quiz/non-summary slides) |
| NauseaVomiting | 1 | 22 | 12 | 6 | Y | Y | Core knowledge depth is low (<15 non-quiz/non-summary slides) |
| PainManagement | 1 | 21 | 14 | 6 | Y | Y | Core knowledge depth is low (<15 non-quiz/non-summary slides) |
| Resuscitation | 1 | 24 | 14 | 10 | Y | Y | Core knowledge depth is low (<15 non-quiz/non-summary slides) |
| Sepsis | 1 | 20 | 11 | 6 | Y | Y | Core knowledge depth is low (<15 non-quiz/non-summary slides) |

## Insufficient Courses

| Course | DB Active | Slides | Core | MCQ | Summary | Refs | Reason(s) |
|---|---:|---:|---:|---:|---:|---:|---|
| AbdominalPain | 1 | 28 | 19 | 6 | Y | Y | Core knowledge depth is below ideal target (20) |
| AbdominalPainDemo | n/a | 29 | 19 | 6 | Y | Y | Filesystem course is not registered in courses DB |
| AdultFever | 1 | 28 | 19 | 6 | Y | Y | Core knowledge depth is below ideal target (20) |
| Airway | 1 | 28 | 17 | 6 | Y | Y | Core knowledge depth is below ideal target (20) |
| AllergyAnaphylaxis | 1 | 27 | 16 | 6 | Y | Y | Core knowledge depth is below ideal target (20) |
| AlteredMentalStatus | 1 | 28 | 17 | 6 | Y | Y | Core knowledge depth is below ideal target (20) |
| BackPain | 1 | 28 | 18 | 6 | Y | Y | Core knowledge depth is below ideal target (20) |
| BackPainManagement | 1 | 28 | 19 | 6 | Y | Y | Core knowledge depth is below ideal target (20) |
| BloodComponents | 1 | 24 | 15 | 6 | Y | Y | Core knowledge depth is below ideal target (20) |
| BrainResuscitation | 1 | 26 | 18 | 6 | Y | Y | Core knowledge depth is below ideal target (20) |
| CardiacResuscitation | 1 | 26 | 19 | 6 | Y | Y | Core knowledge depth is below ideal target (20) |
| ChestPain | 1 | 25 | 16 | 6 | Y | Y | Core knowledge depth is below ideal target (20) |
| Confusion | 1 | 24 | 15 | 6 | Y | Y | Core knowledge depth is below ideal target (20) |
| Diplopia | 1 | 26 | 15 | 6 | Y | Y | Core knowledge depth is below ideal target (20) |
| DizzinessVertigo | 1 | 28 | 19 | 6 | Y | Y | Core knowledge depth is below ideal target (20) |
| Dyspnea | 1 | 25 | 16 | 6 | Y | Y | Core knowledge depth is below ideal target (20); Contains placeholder markers in source/content |
| Headache | 1 | 26 | 17 | 6 | Y | Y | Core knowledge depth is below ideal target (20) |
| Hemoptysis | 1 | 26 | 17 | 6 | Y | Y | Core knowledge depth is below ideal target (20) |
| Hypertension | 1 | 28 | 17 | 6 | Y | Y | Core knowledge depth is below ideal target (20) |
| MV | 1 | 26 | 17 | 5 | Y | Y | Core knowledge depth is below ideal target (20) |
| MonitoringPatient | 1 | 26 | 17 | 5 | Y | Y | Core knowledge depth is below ideal target (20) |
| Neuroresuscitation | 1 | 25 | 18 | 6 | Y | Y | Core knowledge depth is below ideal target (20) |
| PediatricResuscitation | 1 | 26 | 15 | 6 | Y | Y | Core knowledge depth is below ideal target (20) |
| Resuscitation | 1 | 24 | 14 | 10 | Y | Y | Contains placeholder markers in source/content |
| Seizures | 1 | 24 | 15 | 6 | Y | Y | Core knowledge depth is below ideal target (20) |
| Shock | 1 | 28 | 19 | 6 | Y | Y | Core knowledge depth is below ideal target (20) |
| ShortnessOfBreath | 1 | 26 | 16 | 6 | Y | Y | Core knowledge depth is below ideal target (20) |
| SoreThroat | 1 | 27 | 17 | 6 | Y | Y | Core knowledge depth is below ideal target (20) |
| StandardTemplate | 0 | 26 | 0 | 2 | Y | Y | Course exists but is inactive in DB; Contains placeholder markers in source/content |
| StrokeManagement | 1 | 27 | 18 | 6 | Y | Y | Core knowledge depth is below ideal target (20) |
| TraumaResus | 1 | 28 | 18 | 6 | Y | Y | Core knowledge depth is below ideal target (20) |
| Weakness | 1 | 42 | 17 | 6 | Y | Y | Core knowledge depth is below ideal target (20) |

## Full Course Matrix

| Course | In DB | Active | Source | Slides | Core | MCQ | Summary | Refs | Broken | Incomplete | Insufficient |
|---|---:|---:|---|---:|---:|---:|---:|---:|---:|---:|---:|
| AbdominalPain | Y | 1 | index | 28 | 19 | 6 | Y | Y | N | N | Y |
| AbdominalPainDemo | N | n/a | index | 29 | 19 | 6 | Y | Y | N | N | Y |
| AdultFever | Y | 1 | index | 28 | 19 | 6 | Y | Y | N | N | Y |
| Airway | Y | 1 | index | 28 | 17 | 6 | Y | Y | N | N | Y |
| AllergyAnaphylaxis | Y | 1 | index | 27 | 16 | 6 | Y | Y | N | N | Y |
| AlteredMentalStatus | Y | 1 | index | 28 | 17 | 6 | Y | Y | N | N | Y |
| BackPain | Y | 1 | index | 28 | 18 | 6 | Y | Y | N | N | Y |
| BackPainManagement | Y | 1 | index | 28 | 19 | 6 | Y | Y | N | N | Y |
| BloodComponents | Y | 1 | index | 24 | 15 | 6 | Y | Y | N | N | Y |
| BrainResuscitation | Y | 1 | index | 26 | 18 | 6 | Y | Y | N | N | Y |
| BurnManagement | Y | 1 | db_html_content | 28 | 20 | 7 | Y | N | N | Y | N |
| CardiacResuscitation | Y | 1 | index | 26 | 19 | 6 | Y | Y | N | N | Y |
| ChestPain | Y | 1 | index | 25 | 16 | 6 | Y | Y | N | N | Y |
| Confusion | Y | 1 | index | 24 | 15 | 6 | Y | Y | N | N | Y |
| Cyanosis | Y | 1 | index | 21 | 12 | 6 | Y | Y | N | Y | N |
| DKA | Y | 1 | index | 24 | 13 | 6 | Y | Y | N | Y | N |
| DepressedConsciousness | Y | 1 | index | 20 | 11 | 6 | Y | Y | N | Y | N |
| Diplopia | Y | 1 | index | 26 | 15 | 6 | Y | Y | N | N | Y |
| DizzinessVertigo | Y | 1 | index | 28 | 19 | 6 | Y | Y | N | N | Y |
| Dyspnea | Y | 1 | index | 25 | 16 | 6 | Y | Y | N | N | Y |
| FemalePain | Y | 1 | index | 27 | 20 | 6 | Y | Y | N | N | N |
| Headache | Y | 1 | index | 26 | 17 | 6 | Y | Y | N | N | Y |
| Hemoptysis | Y | 1 | index | 26 | 17 | 6 | Y | Y | N | N | Y |
| Hypertension | Y | 1 | index | 28 | 17 | 6 | Y | Y | N | N | Y |
| Jaundice | Y | 1 | index | 29 | 20 | 6 | Y | Y | N | N | N |
| MV | Y | 1 | index | 26 | 17 | 5 | Y | Y | N | N | Y |
| MonitoringPatient | Y | 1 | index | 26 | 17 | 5 | Y | Y | N | N | Y |
| NauseaVomiting | Y | 1 | index | 22 | 12 | 6 | Y | Y | N | Y | N |
| NeonatalResuscitation | Y | 1 | index | 27 | 22 | 10 | Y | Y | N | N | N |
| Neuroresuscitation | Y | 1 | index | 25 | 18 | 6 | Y | Y | N | N | Y |
| PainManagement | Y | 1 | index | 21 | 14 | 6 | Y | Y | N | Y | N |
| PediatricResuscitation | Y | 1 | index | 26 | 15 | 6 | Y | Y | N | N | Y |
| ProceduralSedation | Y | 1 | index | 34 | 20 | 11 | Y | Y | Y | N | N |
| Resuscitation | Y | 1 | index | 24 | 14 | 10 | Y | Y | N | Y | Y |
| Seizures | Y | 1 | index | 24 | 15 | 6 | Y | Y | N | N | Y |
| Sepsis | Y | 1 | index | 20 | 11 | 6 | Y | Y | N | Y | N |
| Shock | Y | 1 | index | 28 | 19 | 6 | Y | Y | N | N | Y |
| ShortnessOfBreath | Y | 1 | index | 26 | 16 | 6 | Y | Y | N | N | Y |
| SoreThroat | Y | 1 | index | 27 | 17 | 6 | Y | Y | N | N | Y |
| StandardTemplate | Y | 0 | index | 26 | 0 | 2 | Y | Y | N | N | Y |
| StrokeManagement | Y | 1 | index | 27 | 18 | 6 | Y | Y | N | N | Y |
| Syncope | Y | 1 | index | 33 | 20 | 11 | Y | Y | N | N | N |
| TraumaAssessment | Y | 1 | index | 27 | 20 | 6 | Y | Y | N | N | N |
| TraumaResus | Y | 1 | index | 28 | 18 | 6 | Y | Y | N | N | Y |
| VaginalBleeding | Y | 1 | index | 27 | 20 | 6 | Y | Y | N | N | N |
| Weakness | Y | 1 | index | 42 | 17 | 6 | Y | Y | N | N | Y |

## Notes

- `BurnManagement` was analyzed from DB `html_content` because its `index.php` renders DB course HTML.
- Runtime HTTP checks were attempted but localhost service became unavailable during batch run; this report is based on static + DB content inspection.
