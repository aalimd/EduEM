# Tier 1 Course Side-by-Side Review Pack

**Date:** 2026-04-15  
**Repository:** `/Applications/XAMPP/xamppfiles/htdocs/EduBasic`

## Purpose

This report reviews the **Tier 1 rollback candidates** course by course and answers a practical question:

> Should this course be fully rolled back, left as-is, or converted into a preserve-first hybrid that restores the strongest parts of the older interaction model?

## Executive Summary

**Status update:** The Tier 1 preserve-first set is now fully implemented. [AbdominalPain](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/courses/AbdominalPain/index.php), [Jaundice](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/courses/Jaundice/index.php), [DKA](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/courses/DKA/index.php), [Dyspnea](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/courses/Dyspnea/index.php), [MonitoringPatient](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/courses/MonitoringPatient/index.php), [AlteredMentalStatus](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/courses/AlteredMentalStatus/index.php), [Confusion](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/courses/Confusion/index.php), and [DizzinessVertigo](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/courses/DizzinessVertigo/index.php) now all restore the strongest older interactions inside the new UX. This report now serves as both the review rationale and the implementation record for the Tier 1 set.

- **Recommend hybridize / preserve-first restoration:** 8 courses
- **Recommend leave as-is with minor polish:** 2 courses
- **Recommend full rollback:** 0 courses

### Why no full rollback?

Across this Tier 1 set, the new shell brings real benefits:

- better navigation
- focus mode
- bookmark support
- better mobile course structure
- cleaner, more modern presentation

The main weakness is not that the new shell is bad. It is that some courses lost **useful old inline interaction density** that should be restored inside the new shell or via a preserve-first wrapper.

## Decision Table

| Course | Recommended Decision | Confidence | Short Reason |
|---|---|---:|---|
| Jaundice | Hybridize | High | Old bilirubin classification and tabbed structure looked richer than the current shell flow |
| DKA | Hybridize | High | Old DKA vs HHS comparison logic and dense tabbed teaching should be restored in part |
| MonitoringPatient | Hybridize | High | Old monitoring course had practical bedside interaction depth that the shell version flattened |
| Dyspnea | Hybridize | High | Old ABCDE and differential flow was interaction-rich and clinically useful |
| AbdominalPain | Hybridize | High | Old quadrant and differential reveal logic was strong and worth restoring |
| AdultFever | Leave as-is with minor polish | Medium | New version is stronger clinically and still interaction-capable; only selective old pieces are worth re-adding |
| Hypertension | Leave as-is with minor polish | Medium-High | New ED-focused framing is better; old version was broader but not clearly better pedagogically |
| AlteredMentalStatus | Hybridize | High | Old “first 60 seconds” and bedside prioritization interactions should come back |
| Confusion | Hybridize | High | Old delirium subtype and definition teaching was much more interaction-rich |
| DizzinessVertigo | Hybridize | High | Old central-vs-peripheral differentiation had better learner interaction shape |

## Course-by-Course Review

### 1. Jaundice

**Recommendation:** Hybridize

**Status:** Implemented on 2026-04-15 as a preserve-first shell enhancement. The course remains on the shared shell, but now restores the old clickable bilirubin pathway and a richer interactive pattern sorter while keeping the modern UX and updated emergency-medicine framing.

**Old version strengths**
- High interaction density: `85` `data-on-click` hooks
- Strong quiz density: `43` quiz options
- Rich tabbed content structure: `9` tab markers
- Older teaching flow strongly emphasized:
  - bilirubin metabolism
  - pre-hepatic vs hepatic vs post-hepatic classification
  - mechanism-first reasoning

**New version strengths**
- Better ED-focused navigation
- Better shell structure and progress flow
- Stronger “first look / workup / cholangitis / disposition” framing
- Added flashcards and micro-checks

**What seems to have been lost**
- The old classification learning experience felt more layered and interactive
- The old bilirubin reasoning path appears stronger for retention than the flatter shell sequence

**What should be restored**
- A click-driven bilirubin classification panel
- A clearer pre-hepatic / hepatic / post-hepatic branching interaction
- A reversible pathway or metabolism explainer, not just static shell sections

### 2. DKA

**Recommendation:** Hybridize

**Status:** Implemented on 2026-04-15 as a preserve-first shell enhancement with a restored DKA-versus-HHS crisis sorter, a restored trigger drill, and a restored treatment-sequence interaction for fluids, potassium, insulin, and dextrose while keeping the updated adult-consensus content.

**Old version strengths**
- Very high interaction density: `81` `data-on-click`
- Very strong tab structure: `24` tab markers
- Strong comparison teaching around:
  - DKA vs HHS
  - euglycemic DKA
  - metabolic emergency distinctions

**New version strengths**
- Clinically more current
- Better modern diagnosis framing
- Better fluid / potassium / insulin sequencing
- Better shell UX and reference use

**What seems to have been lost**
- The old comparison-heavy learning model
- Rich toggled contrast between DKA, HHS, and overlap states
- The older course likely made pattern comparison easier during tired clinical review

**What should be restored**
- Interactive DKA vs HHS comparison matrix
- Tabbed emergency-management sequence
- Quick toggles for potassium, insulin, and dextrose decisions

### 3. MonitoringPatient

**Recommendation:** Hybridize

**Status:** Implemented on 2026-04-15 as a preserve-first shell enhancement with restored click-through vital-sign modules and a restored alarm-response drill inside the new shell.

**Old version strengths**
- High interaction density: `71` `data-on-click`
- Bedside monitoring concepts broken into many smaller interactive chunks
- Included tabs and accordions around:
  - core vital signs
  - cardiac monitoring
  - monitoring escalation logic

**New version strengths**
- Better modern emphasis on trend monitoring, telemetry, NEWS2, capnography
- Cleaner structure
- Stronger clinical framing than a generic fundamentals lecture

**What seems to have been lost**
- Old bedside “click through each monitoring stream” feel
- Some of the practical incremental reveal model that fits novice learning well

**What should be restored**
- Click-to-expand vital sign modules
- A telemetry interpretation drill or monitoring escalation chooser
- Better progressive reveal around alarm hygiene and trend response

### 4. Dyspnea

**Recommendation:** Hybridize

**Status:** Implemented on 2026-04-15 as a preserve-first shell enhancement with a restored ABCDE first-minutes drill, a restored escalation chooser, and a restored physiologic differential sorter inside the new shell. The off-topic mesenteric-ischemia MCQ was also corrected to a PE-pathway question.

**Old version strengths**
- High interaction density: `70` `data-on-click`
- Strong ABCDE framing
- Better visible structure for:
  - life threats
  - initial oxygen decisions
  - focused history
  - differential grouping

**New version strengths**
- More modern ED organization
- Better symptom-pattern framing
- Stronger integration of POCUS, imaging, and disposition

**What seems to have been lost**
- The old first-5-minutes teaching felt more procedural
- The learner likely had a clearer bedside triage path in the older version

**What should be restored**
- Interactive ABCDE dyspnea algorithm
- Click-based differential sorter
- Oxygen/escalation decision cards

### 5. AbdominalPain

**Recommendation:** Hybridize

**Status:** Implemented on 2026-04-15 as a preserve-first hybrid with shell chrome, restored quadrant reveal interactions, restored red-flag reveal cards, preserved legacy quiz flow, and targeted clinical wording updates.

**Old version strengths**
- Highest interaction density in the set: `87` `data-on-click`
- Very strong tab usage: `32`
- Clear click-to-reveal anatomy/differential teaching
- Strong practical features like:
  - quadrant-based causes
  - special exam maneuvers
  - special populations

**New version strengths**
- Stronger ED shell navigation
- Better “sick vs not sick” framing
- Better disposition and can’t-miss structure

**What seems to have been lost**
- Quadrant learning and differential navigation got flatter
- The old course likely worked better as a quick bedside reference

**What should be restored**
- Click-to-reveal quadrant differentials
- Interactive abdominal exam pearls
- Special-population branching cards

### 6. AdultFever

**Recommendation:** Leave as-is with minor polish

**Status:** Polished on 2026-04-15 with restored compact danger-triage cards and a restored first-5-minutes escalation branch while keeping the stronger modern adult-fever content and shell UX intact.

**Old version strengths**
- High interaction density
- Clear initial assessment and sepsis-oriented structure

**New version strengths**
- Better clinical framing for adult fever in the ED
- Better modern syndrome grouping
- Better host-risk and travel/mimic coverage
- Still retains substantial structural richness

**Why I do not recommend rollback**
- The new course appears to be a genuine improvement in medical framing
- Unlike some other Tier 1 courses, it did not lose the core logic of the topic

**Polish applied**
- Restored compact initial-triage reveal cards
- Added a faster sepsis, CNS infection, neutropenic fever, and hyperthermia escalation branch

### 7. Hypertension

**Recommendation:** Leave as-is with minor polish

**Status:** Polished on 2026-04-15 with restored repeat-measurement and reversible-driver triage cards plus a compact emergency-versus-asymptomatic branch tool while keeping the stronger ED-focused hypertension framing intact.

**Old version strengths**
- Good breadth
- Reasonable tab and accordion use

**New version strengths**
- Much more appropriate for emergency medicine
- Better emphasis on:
  - repeat measurement
  - hypertensive emergency vs asymptomatic elevation
  - target-organ injury
  - controlled lowering

**Why I do not recommend rollback**
- The older version looks broader and more generic
- The new version appears clinically better matched to the platform’s use case

**Polish applied**
- Reintroduced a compact first-pass classification interaction
- Added a branch tool for asymptomatic elevation versus cardiopulmonary, neurologic, and pregnancy-related emergency pathways

### 8. Altered Mental Status

**Recommendation:** Hybridize

**Status:** Implemented on 2026-04-15 as a preserve-first shell enhancement. The course remains on the shared shell, but now restores the old interactive `AEIOU TIPS` differential drill and a richer stroke-versus-hemorrhage-versus-seizure bedside branch inside the new UX.

**Old version strengths**
- Very high interaction density: `86` `data-on-click`
- Very strong stepwise bedside structure
- Excellent old framing around:
  - first 60 seconds
  - fingerstick glucose
  - reversible causes
  - coma-cocktail thinking

**New version strengths**
- Better high-level organization
- Stronger modern syndrome grouping
- Better integration of stroke, seizure, infection, and toxic-metabolic buckets

**What seems to have been lost**
- Some of the old bedside urgency and tactical feel
- The old version likely taught prioritization more memorably

**What should be restored**
- Interactive “first 60 seconds” module
- Immediate reversible-cause reveal path
- Bedside mental-status differential chooser

### 9. Confusion

**Recommendation:** Hybridize

**Status:** Implemented on 2026-04-15 as a preserve-first shell enhancement with restored opening triage cards, a restored delirium-subtype sorter, a restored `I WATCH DEATH` cause drill, and a restored nonpharmacologic management flow inside the new shell.

**Old version strengths**
- High interaction density
- Unusually high explicit “interactive” markers
- Strong old delirium teaching shape:
  - definitions
  - DSM-style framing
  - hyperactive / hypoactive / mixed subtypes

**New version strengths**
- Cleaner ED focus
- Better short-form confusion/delirium workflow
- More direct bedside utility

**What seems to have been lost**
- The old course likely taught delirium recognition more deeply
- Hypoactive delirium recognition may have felt more memorable in the old design

**What should be restored**
- Delirium subtype interaction cards
- Recognition tool with behavioral examples
- More layered screening interaction rather than just shell sequencing

### 10. Dizziness / Vertigo

**Recommendation:** Hybridize

**Status:** Implemented on 2026-04-15 as a preserve-first shell enhancement with a restored dizziness-type sorter, a restored red-flag branch drill, and the newer timing-and-triggers / AVS framework kept in place.

**Old version strengths**
- Very high interaction density: `83` `data-on-click`
- Strong click-to-reveal differentiation:
  - true vertigo
  - presyncope
  - disequilibrium
  - lightheadedness
- Strong central vs peripheral teaching

**New version strengths**
- Better modern timing-and-triggers framework
- Better AVS and stroke-red-flag emphasis
- Clinically stronger than older “what do you mean by dizzy?” structures

**What seems to have been lost**
- The old symptom-classification interaction was pedagogically useful
- The old central/peripheral reveal probably supported retention better

**What should be restored**
- Click-to-reveal dizziness type comparison
- Central vs peripheral red-flag interaction
- AVS bedside exam flow as an interactive branch tool

## Final Recommendations

### Strongest preserve-first conversion targets

Remaining preserve-first conversion targets:

- None in the Tier 1 set. The major preserve-first backlog from this review is complete.

Already implemented in this Tier 1 set:

- `AbdominalPain`
- `DKA`
- `Dyspnea`
- `MonitoringPatient`
- `Jaundice`
- `AlteredMentalStatus`
- `Confusion`
- `DizzinessVertigo`

### Leave mostly as-is

- `AdultFever` with minor polish now applied
- `Hypertension` with minor polish now applied

## Bottom Line

The best expert move is **not** full rollback of Tier 1.

The best expert move is:

- keep the new shell where it is already better
- restore the strongest old interaction logic inside the new UX for the 8 hybridize courses

That path keeps the platform modern without throwing away the best older bedside-teaching patterns.
