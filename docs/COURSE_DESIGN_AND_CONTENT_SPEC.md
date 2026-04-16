# EduBasic Course Design & Content Specification
> **Permanent Reference Document**
> **Location:** `/docs/COURSE_DESIGN_AND_CONTENT_SPEC.md`
> **Last Updated:** Feb 5, 2026

This document provides an exhaustive, "pixel-perfect" breakdown of the EduBasic design system and the specific implementation of the *Allergy & Anaphylaxis* course. It serves as the blueprint for maintaining consistency across all future courses.

For the active rollout plan for shell UX, Hajj course polish, bookmarks, interactive components, and presentation readiness, see [COURSE_UX_ROADMAP.md](./COURSE_UX_ROADMAP.md).
For the live shell-course structure and migration rules, see [COURSE_SHELL_AUTHORING_GUIDE.md](./COURSE_SHELL_AUTHORING_GUIDE.md).

---

# PART 1: THE DESIGN SYSTEM (Technical Details)

## 1. CSS Architecture & File Dependencies
Every course MUST include these 6 files in this exact order to ensure style precedence and proper cascading.

1.  **`assets/css/course-variables.css`**
    *   *Role:* Defines the "DNA" of the system.
    *   *Key Variables:* `--space-md`, `--radius-lg`, `--shadow-card`.
    *   *Do Not Edit* unless changing the entire platform's look.
2.  **`assets/css/themes/theme-[COURSE].css`**
    *   *Role:* Branding layer.
    *   *Must Define:* `--primary`, `--secondary`, `--gradient-primary`, `--gradient-card`.
3.  **`assets/css/course-base.css`**
    *   *Role:* Layout engine. Resets, Typography (`Inter` font), and `.container` max-width.
4.  **`assets/css/course-components.css`**
    *   *Role:* Component library (`.glass-card`, `.btn`, `.alert`).
5.  **`assets/css/course-animations.css`**
    *   *Role:* Motion library (`@keyframes`).
6.  **`assets/css/course-dark-mode.css`**
    *   *Role:* Compatibility layer. Uses `@media (prefers-color-scheme: dark)` to override text colors on glass cards.

## 2. Interaction Model (CSP Compliance)
**Strict Rule:** No inline JavaScript (`onclick="..."`).
**Mechanism:** `assets/course_event_runtime.js` attaches event listeners to elements with `data-on-click`.

| Interaction | Code Pattern |
| :--- | :--- |
| Next Slide | `<button data-on-click="nextSlide()">` |
| Previous Slide | `<button data-on-click="prevSlide()">` |
| Start Quiz | `<button data-on-click="startQuiz()">` |
| Interactive Card | `<div data-on-click="showCaseAnswer(1)">` |

---

# PART 2: ALLERGY & ANAPHYLAXIS (Slide-by-Slide Spec)

## Slide 1: Welcome & Overview
*   **Goal:** Hook the learner and define the urgency.
*   **Layout:** Split Grid (`.grid-cols-1 md:grid-cols-2`).
*   **Key Elements:**
    *   **Header:** `h1` with `.animate-bounce`.
    *   **Hero Icon:** `.icon-card` with syringe icon (`fa-syringe`).
    *   **Action:** Primary Button "Start Course".

## Slide 2: Pathophysiology (The "Why")
*   **Goal:** Explain IgE-mediated reactions interactively.
*   **Pattern:** **Flip Cards** (`.flip-card`).
*   **Content:**
    *   **Card 1 (Left):** Front "Sensitization" (Teal Gradient) → Back "First Exposure info".
    *   **Card 2 (Right):** Front "Degranulation" (Red Gradient) → Back "Re-exposure info".
*   **Warning Box:** `.highlight-box.danger` showing "Critical Result: Vasodilation & Bronchoconstriction".
*   **Animation:** `.stagger-container` initiates flip cards one by one.

## Slide 3: Common Triggers
*   **Goal:** List the 4 main allergen categories.
*   **Pattern:** **Gradient Cards** (`.gradient-card`).
*   **Content:**
    1.  **Foods:** Orange gradient. Icon: `fa-utensils`.
    2.  **Meds:** Green gradient. Icon: `fa-pills`.
    3.  **Insects:** Yellow gradient. Icon: `fa-spider`.
    4.  **Others:** Indigo gradient. Icon: `fa-hand-holding-medical`.

## Slide 4: Clinical Presentation
*   **Goal:** Show symptoms by body system.
*   **Pattern:** **Gradient Cards** with white text.
*   **Content:**
    1.  **Cutaneous (80%):** Pink gradient. Hives/Itching.
    2.  **Respiratory (70%):** Blue gradient. Wheezing/Stridor.
    3.  **Cardio (10-45%):** Red gradient. Shock/Hypotension.
    4.  **GI (30%):** Amber gradient. Nausea/Vomiting.

## Slide 5: Immediate Management (ABCDE)
*   **Goal:** Step-by-step emergency protocol.
*   **Pattern:** **List Cards** (`.card`) with circular icon markers.
*   **Content:**
    *   **A:** Blue circle. Airway assessment.
    *   **B:** Indigo circle. Oxygen.
    *   **C:** Green circle. IV Fluids.
    *   **D:** Red circle (Highlighted). **Discontinue Trigger & Epinephrine**.
    *   **E:** Purple circle. Evaluate/Reassess.

## Slide 6: Epinephrine Dosing
*   **Goal:** The most critical knowledge point (Dose & Route).
*   **Pattern:** Comparative **Gradient Cards**.
*   **Content:**
    *   **Adult:** Green gradient. **0.3 - 0.5 mg IM**.
    *   **Pediatric:** Blue gradient. **0.01 mg/kg IM**.
*   **Warning:** Yellow Highlight Box regarding "Repeat Dosing every 5-15 mins".

## Slide 7: Adjunct Therapies
*   **Goal:** Clarify what *helps* vs what *saves lives*.
*   **Pattern:** White cards with colored top borders (`border-top: 4px...`).
*   **Content:**
    *   Antihistamines (Blue top).
    *   Steroids (Orange top).
    *   Bronchodilators (Green top).
    *   Fluids (Gray top).

## Slide 8: Biphasic Reaction
*   **Goal:** Educate on return of symptoms.
*   **Pattern:** `glass-card` containing a list of risk factors.
*   **Key Icon:** `fa-rotate-right` with `.icon-spin-slow`.
*   **Discharge Rule:** Warning box "Always discharge with Epi-pen".

## Slide 9: Severity Grading (WAO)
*   **Goal:** Classification scale 1-4.
*   **Pattern:** `glass-card` with colored left borders (`border-left: 6px...`).
*   **Content:**
    1.  **Grade 1:** Green border (Mild/Skin).
    2.  **Grade 2:** Yellow border (Moderate/GI).
    3.  **Grade 3:** Red border (Severe/Shock).
    4.  **Grade 4:** Purple border (Arrest).

## Slide 10: Patient Positioning
*   **Goal:** Critical safety maneuver (Empty Ventricle Syndrome).
*   **Pattern:** **Gradient Cards**.
*   **Content:**
    *   Supine (Green).
    *   Semi-Recumbent (Orange).
    *   Left Lateral (Blue).
    *   **Avoid Upright (Red/Danger):** Uses `icon-shudder` animation on skull icon.

## Slide 11: Refractory Anaphylaxis
*   **Goal:** What to do when IM Epi fails.
*   **Pattern:** `glass-card` list.
*   **Content:** IV Infusion, Glucagon, Vasopressin, Methylene Blue.

## Slide 12: Special Populations
*   **Goal:** Edge cases (Pregnancy, Peds, Cardiac).
*   **Pattern:** Standard `glass-card` grid.

## Slide 13: Differential Diagnosis
*   **Goal:** Rule out mimics.
*   **Pattern:** Cards with colored top borders.
*   **Items:** Vasovagal Syncope, Asthma, Panic Attack, Scombroid.

## Slide 14: Auto-Injectors
*   **Goal:** Device familiarity.
*   **Pattern:** `glass-card` list for EpiPen, Auvi-Q, Generics.

## Slide 15: Interactive Case Study
*   **Goal:** Application of knowledge.
*   **Interactivity:**
    *   Users see a scenario (Hypotensive patient).
    *   Four choice cards (`interactive-card`).
    *   **Action:** Click calls `showCaseAnswer(id)`.
    *   **Feedback:** Dynamic `div` appears with Green (Correct) or Red (Incorrect) explanation.

## Slide 16: Prevention
*   **Goal:** Post-event management.
*   **Pattern:** Numbered List Cards (1-4).

## Slide 17: Discharge Planning
*   **Goal:** Safe discharge checklist.
*   **Pattern:** Green and Red `highlight-box` containers.

## Slide 18: Key Takeaways
*   **Goal:** Summary.
*   **Pattern:** Checklist style with Green Check icons (`fa-check-circle`).

## Slide 19: Priority Check (Interactive)
*   **Goal:** Test protocol ordering.
*   **Interactivity:** "Drag/Select to Order".
    *   Items: Epi, Position, O2, Antihistamine.
    *   **Script:** `selectPriority(this)` adds item to array.
    *   **Validation:** Checks order [1, 2, 3, 4] and shows result.

## Slide 20: Treatment Algorithm (Visual)
*   **Goal:** One-page cheat sheet.
*   **Pattern:** HTML Flowchart using flexbox/grid and arrows (`↓`).
*   **Colors:** Red (Recognize), Green (Epi), Blue (Position/Help), Orange (Adjuncts), Purple (Repeat).

## Slide 21-25: Assessment (Quiz)
*   **Goal:** Formal verification of knowledge.
*   **Engine:** `loadQuestion(index)` renders questions from JS array.
*   **Questions:**
    1.  First-line med (Epi).
    2.  Respiratory cutoff (Stridor).
    3.  Adult Dose (0.3-0.5).
    4.  Positioning (Empty Ventricle).
    5.  Repeat Dosing (5-15 min).
*   **Feedback System:**
    *   **Correct:** Card turns Green, Confetti explodes (`triggerConfetti()`).
    *   **Incorrect:** Card turns Red, Shakes (`.shake`), Explanation appears.

## Slide 26: Results & Certification
*   **Goal:** Final Score.
*   **Visual:**
    *   **Animated SVG Circle:** `stroke-dashoffset` transition shows %.
    *   **Score Counter:** `setInterval` counts up to score.
    *   **Confetti:** Celebratory burst on pass (>80%).
    *   **Action:** "Complete Course" button calls `handleCourseCompletion()`.

---

# PART 3: BURN MANAGEMENT (Slide-by-Slide Spec)

## Slide 1: Protocol Overview
*   **Goal:** High-impact introduction.
*   **Hero:** Fire/Burn Icon (`fa-fire-alt`).
*   **Action:** "Start Module".

## Slide 2: Anatomy of Skin
*   **Goal:** Foundation for depth classification.
*   **Visual:** Layered diagram concepts.

## Slide 3: Burn Depth (Classification)
*   **Goal:** Visualizing severity.
*   **Pattern:** **Flip Cards** with strict Dark Mode borders.
*   **Content:**
    *   **1st Degree (Red):** Superficial.
    *   **2nd Degree (Orange):** Partial Thickness (Blisters).
    *   **3rd Degree (Gray):** Full Thickness (Insensate).
    *   **4th Degree (Black):** Deep Tissue (Bone/Muscle). *Requires white border in Dark Mode.*

## Slide 4-10: Surface Area & Pathophysiology
*   **Goal:** Technical estimation (Rule of Nines) and Shock mechanics.
*   **Interactive:** "Click to Estimate" diagram logic.

## Slide 22-27: Knowledge Check (Quiz)
*   **Goal:** Assessment.
*   **Engine:** Dynamic `html_content` from DB with **CSP Nonce** injection.
*   **Questions:**
    1.  Zone of Stasis.
    2.  Electrical Burn monitoring (ECG).
    3.  Parkland Formula (4mL x kg x %TBSA).
    4.  Chemical Burn irrigation (Duration).
    5.  Escharotomy indications.
    6.  Referral Criteria.

---

# PART 4: REUSABLE CODE SNIPPETS

### A. The Standard "Glass Card"
```html
<div class="glass-card hover-lift">
    <div class="flex items-center gap-3 mb-2">
        <i class="fas fa-star fa-2x text-primary"></i>
        <h3 class="font-bold text-lg">Title Here</h3>
    </div>
    <p class="text-sm text-gray-600">Content goes here...</p>
</div>
```

### B. The "Attention" Box
```html
<div class="highlight-box warning" style="border-left: 5px solid #f59e0b;">
    <p class="font-bold text-lg">
        <i class="fas fa-exclamation-triangle mr-2"></i>Warning
    </p>
    <p>Critical information here.</p>
</div>
```

### C. The Grid Layout
```html
<div class="grid-2 stagger-container">
    <!-- Card 1 -->
    <!-- Card 2 -->
</div>
```

---

# PART 5: MANDATORY STANDARDS
## 1. Content Volume
*   **Minimum Length:** All courses MUST have at least **25 Slides**.
    *   **20** Instructional/Interactive Slides.
    *   **5** Quiz/Assessment Slides.
*   **Depth:** Avoid "filler" slides. Each slide must teach a concept or verify a skill.

## 2. Visual Compatibility Checklist
*   **Dark Mode:**
    *   NEVER use hardcoded `bg-white` or `text-black` utility classes on main containers.
    *   Always verify that `.glass-card`, `.card`, and inputs remain readable in Dark Mode (e.g., White text on Dark background).
    *   The `body` background should cover the entire scrollable area (`min-height: 100vh`, `background-attachment: fixed`).
*   **Backgrounds:**
    *   Use `background-attachment: fixed` on the `body` to ensure the gradient/image spans the full viewport without cutting off or repeating awkwardly.

## 3. Dynamic Content & Security
*   **Database Storage:**
    *   The platform is currently in a transition period with two supported shell authoring modes:
    *   Repo-authored shell courses using structured PHP config arrays and [includes/course_shell_renderer.php](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/includes/course_shell_renderer.php).
    *   Database-authored course HTML stored in the `courses` table (`html_content` column).
    *   New shell migrations should follow [COURSE_SHELL_AUTHORING_GUIDE.md](./COURSE_SHELL_AUTHORING_GUIDE.md).
*   **CSP Compliance (Strict):**
    *   **Inline Scripts:** Any `<script>` tags stored in the database (e.g., for quiz logic) MUST have a `nonce` attribute injected at runtime by the PHP shell (`str_replace('<script>', '<script nonce="' . $cspNonce . '">', ...)`).
    *   **Event Handlers:** Use `data-on-click` attributes for static elements. Avoid `onclick="..."` unless it's within a nonce-protected script block.
