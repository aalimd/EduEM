# Expert Review: Shiftat Workload & Compensation Report

**Reviewer:** Senior Software Engineer + Workforce Scheduling Specialist
**Date:** 2026-01-20
**Scope:** Schedule load counting, night/overtime classification, workload balance report, and compensation policy.

---

## Executive Summary

The report correctly identifies the most critical distinctions in physician workload accounting and proposes a sound operational framework. However, it contains **factual gaps, three unverified assumptions, and misses important edge cases** that could lead to incorrect policy decisions if implemented as written. The report also lacks several features that are essential for a production-grade compensation system.

---

## Section-by-Section Review

### ✅ Section 1: How 12-Hour Shifts Should Be Counted

**What the report gets right:**
- Correctly identifies that overnight 12h shifts must count as `1 duty day`, not 2.
- Correctly notes that `duty_days` is distinct from `assignment_count`.
- Correctly points out that the workload report uses `total_assignments` but not `duty_days`.

**Gaps found:**

**Gap 1 — No distinct `duty_days` metric exists anywhere in the codebase.**
A grep across the entire codebase for `duty_day`, `dutyDays`, and `duty_days` returns **zero results**. The report says "The default rule is `max_shifts_per_day = 1`" but that is a scheduling constraint, not a reporting metric. There is no code that computes or stores distinct calendar dates per physician in the workload report. The report incorrectly implies this metric already partially exists when it does not.

**Action required:** Add `duty_days` computation to `ScheduleCalendarService::buildWorkloadBalanceReport()`. The logic is straightforward:
```php
// Group assignments by user_id and shift_date (not shift_id)
// Count distinct dates per user per period
$distinctDatesByUser[$userId] = $distinctDatesByUser[$userId] ?? new Set();
$distinctDatesByUser[$userId]->add($shift->shift_date->toDateString());
$dutyDays = $distinctDatesByUser[$userId]->count();
```

**Gap 2 — Overnight shift hour calculation is correct in `shiftDurationHours()` but `isNightShift()` in `ScheduleCalendarService` is too narrow.**
In `ScheduleCalendarService.php:2448`, `isNightShift()` only checks `start_hour >= nightStartHour`. It does **not** apply the broader cross-midnight logic used in `ScheduleConflictAnalyzer.php:2323` and `WorkforceAnalyticsService.php:321`.

Compare:

| Location | Night Logic |
|---|---|
| `ScheduleCalendarService:2448` | `start_hour >= nightStartHour` only |
| `ScheduleConflictAnalyzer:2323` | `end <= start OR start >= nightStartHour OR start < 6 OR end <= 6` |
| `WorkforceAnalyticsService:321` | `start >= nightStartHour OR end <= 06:00 OR end < start` |
| `CalculatesTimeAndDate:41` | `end <= start OR start >= nightStartHour OR start < 6 OR end <= 6` |

This means a `06:00–14:00` shift (an early morning shift) is treated as a **night shift in the conflict analyzer** but **not as a night shift in the workload report**. This is the inconsistency the report flags, but the report underestimates how wide the gap is.

---

### ✅ Section 2: How to Know Which Physician Gets More Duties

**What the report gets right:**
- The proposed scorecard fields are comprehensive and well-structured.
- Correctly separates fairness metrics from payroll metrics.

**Gaps found:**

**Gap 3 — `night_hours` and `weekend_hours` are listed as missing, but `night_hours` is also missing from the analytics service, not just the workload report.**
Checking `WorkforceAnalyticsService`, the SQL only computes `night_shifts` (count), not `night_hours` (sum of duration). The same applies to weekends. Both services need to be updated.

**Gap 4 — The report does not account for `position-based` vs `role-based` workload.**
Not all assignments carry the same weight even at the same duration. A triage shift at a high-acuity ED is structurally different from a fast-track shift. The current `high_intensity_assignments` flag captures some of this, but the report does not recommend tracking **total hours per intensity tier**, which is needed for granular fairness analysis.

**Gap 5 — Rolling window vs calendar month is not addressed.**
The workload report is scoped to a calendar month (`$monthShifts`). But fairness in scheduling is often evaluated over a **rolling 3-month window** to smooth out single-month anomalies (e.g., one physician covered a long-term absence in January). The current `fairness_horizon_months` setting exists in `SchedulingRuleService.php:191` but the workload report always computes on a calendar month. This means the fairness delta shown in the report could be misleading for physicians whose burden is unevenly distributed across months.

---

### ✅ Section 3: What Should Count as Overtime vs Compensation

**What the report gets right:**
- Correctly draws the line between payroll overtime (attendance-based) and burden compensation (schedule-based).
- The distinction between differential pay, compensatory time, and burden credit bank is well-articulated.

**Assumptions that need verification:**

**Assumption 1 — The report assumes overtime is "already computed from attendance time logs."**
Checking `AttendanceService.php:72` and `AutoCloseStaleTimeLogsCommand.php:95`, overtime is computed as the **weekly overflow** at the moment a time log is closed. However:
- If a time log is never closed (e.g., physician forgets to clock out), the hours for that week may not be captured.
- The report does not address **projected overtime** — which is what a schedule planner needs before the month ends, not after.
- There is no mechanism for **estimating payroll liability** from the published roster (scheduled hours vs threshold) before attendance data is finalized.

**Assumption 2 — The report assumes night/weekend differentials are optional.**
For many ED physician contracts, night and weekend differentials are **contractual obligations**, not optional benefits. The report should distinguish between:
1. Contractual differential (legally required per hour worked)
2. Discretionary burden credit (manager-approved compensatory time)

---

### ✅ Section 4: Important Risks in the Current App

**What the report gets right:**
- Correctly identifies the three major risk categories: metric inconsistency, missing duty days, and payroll vs scheduling gap.

**What is understated:**

**Risk 1 — The `rotation_mix` field in the workload report is the only multi-dimensional fairness signal, but it is display-only.**
In `ScheduleCalendarService.php:965`, `rotation_mix` is built from `rotation_groups` keyed by position/schedule name. However, there is **no weighted fairness computation** across rotation groups. If a physician is doing 80% triage and another is doing 80% fast-track, the report shows the same total hours but ignores that triage is more cognitively demanding. The `area_fairness_weight` setting (1.3) in `SchedulingRuleService.php:192` exists in the generator but is not reflected in the workload report.

**Risk 2 — The outlier detection uses a symmetric threshold, but workload imbalance is not symmetric.**
The `workloadDeltaPercent()` function in `ScheduleCalendarService.php:2493` computes `(value - average) / average * 100`, which flags both positive and negative deltas equally. In practice, being 20% under-assigned is not the same problem as being 20% over-assigned. A physician who is chronically under-assigned may not trigger an outlier flag even if they are consistently 25% below average — because the absolute delta is small relative to the average.

---

## Missing Considerations (Not in the Original Report)

### 1. Cross-Midnight Shift Attribution
When a shift like `20:00–08:00` is attributed to a duty day, should it be attributed to:
- The **start date** (current practice in most scheduling systems)?
- The **end date** (sometimes preferred for post-call analysis)?
- **Both** for different reporting contexts (scheduling ownership vs fatigue analysis)?

The report says "assigned to the shift start date for scheduling ownership" but does not address the fatigue perspective, where a physician finishing at 08:00 may need recovery time before the next shift.

### 2. Hand-off Complexity and Clinical Continuity
A 12-hour shift involves hand-offs. Two 12-hour shifts from two different physicians creates **two hand-offs** vs one 24-hour period covered by one physician. The current metric system does not account for hand-off burden, which is a known contributor to fatigue and patient safety risk.

### 3. Time-of-Day Distribution of Night Shifts
Not all night shifts are equal. A physician with all their night shifts clustered in a single block (e.g., 6 consecutive nights) has a different circadian burden than one with alternating night/day shifts. The current report only counts night shift **quantity**, not **distribution pattern**.

### 4. Partial Shift Compensation
If a physician clocks in late or clocks out early, their `worked_hours` differs from `scheduled_hours`. The current system computes overtime on `worked_hours`, but it does not track **partial shift attribution** — e.g., a physician who consistently clocks 15 minutes late on a 12-hour shift is effectively giving free labor that never appears as overtime.

### 5. Historical Trend Analysis
The workload report shows a snapshot for one month. There is no **trend view** (physician X has been above average for 4 consecutive months). This is essential for governance review but missing from both the report and the recommended plan.

### 6. Leave and Unavailability Gaps
When a physician takes leave or is unavailable, their scheduled workload drops. But the team's workload must then be absorbed by others. The current report does not track **coverage burden transfer** — who picked up the shifts when someone was on leave.

---

## Recommendations Matrix

| Priority | Issue | Location | Recommended Action |
|---|---|---|---|
| **P0** | No `duty_days` metric | `ScheduleCalendarService` | Add distinct date counting per user per period |
| **P0** | Night classification inconsistency (4 different definitions) | `ScheduleCalendarService`, `WorkforceAnalyticsService`, `ScheduleConflictAnalyzer`, `CalculatesTimeAndDate` | Extract to single shared `NightShiftClassifier` service |
| **P0** | No `night_hours` or `weekend_hours` | `WorkforceAnalyticsService` | Add `SUM(duration_hours)` alongside shift counts |
| **P1** | No rolling-window fairness view | `ScheduleCalendarService` | Add optional 3-month rolling mode using `fairness_horizon_months` setting |
| **P1** | Outlier detection is symmetric | `ScheduleCalendarService::workloadDeltaPercent` | Add separate over/under thresholds; flag chronic under-loading |
| **P1** | No scheduled overtime projection | New service or `ScheduleCalendarService` extension | Add `projectedWeeklyHours` and `estimatedOvertimeWeeks` from roster |
| **P2** | `rotation_mix` is display-only, no weighted fairness | `ScheduleCalendarService` | Apply `area_fairness_weight` from settings to workload computation |
| **P2** | No hand-off burden tracking | New metric | Add estimated hand-off count as a secondary metric |
| **P2** | No historical trend view | New view or report | Add physician workload trend chart (12-month sparkline) |
| **P3** | No leave-coverage burden transfer tracking | New metric | Track shifts absorbed by team when a physician is on leave |
| **P3** | No partial-shift free-labor visibility | `AttendanceService` | Track `worked_hours - scheduled_hours` delta per shift as "implied_contribution_hours" |

---

## Policy Framework Endorsement

The report's **recommended operational policy framework** (Section 4) is sound and should be adopted with the following amendments:

1. **Duty day definition must be implemented first** — everything else builds on it.
2. **Night definition unification is P0** — the four-way inconsistency is a data integrity risk.
3. **Compensation tab should distinguish contractual vs discretionary** — not all differentials are optional.
4. **Governance review should include a trend view** — one month is not enough for a fairness conversation.
5. **Projected overtime from the roster** should be a planning signal, clearly labeled as an estimate, separate from payroll-grade attendance-based overtime.

---

## Verdict

The report is a **strong foundation** for a compensation-ready workforce management system. Its core distinctions (scheduled vs worked, fairness vs payroll, burden vs compensation) are correct and well-reasoned. However, it was written without verifying the actual codebase state in several critical places. The three most important things to fix before any implementation:

1. **Implement `duty_days`** — it is the foundation metric and does not exist yet.
2. **Unify the night-shift definition** — four different implementations means four different reports will disagree.
3. **Add `night_hours` and `weekend_hours`** — counting shifts without weighting by duration is insufficient when shift lengths vary.

**No files were changed in this review.**