# Comprehensive UI/UX Improvement Plan for EduBasic Courses

This document outlines the strategic UI/UX improvements for the EduBasic course learning environment, specifically focusing on the student perspective, distraction-free reading, and frictionless navigation.

## Phase 1: Course Dashboard Refinement (`student/courses.php`)
**Goal:** Improve focus and reduce cognitive load before the student even enters a course.
*   **Reduce Motion:** The `page-header` has an 8-second infinite float animation (`animation: float 8s infinite ease-in-out;`). This is visually distracting.
    *   *Action:* Remove the infinite animation or replace it with a subtle, one-time fade-in/slide-up entrance animation.
*   **Time Indicators:** Expose the `estimatedMinutes` prominently on the course cards so students can plan their study sessions before clicking.
*   **Resume State:** Ensure clicking a course card routes the student to their *last viewed slide* rather than always starting from the beginning.

## Phase 2: Course Shell Top Bar Cleanup (`includes/legacy_course_shell.php` & `course-shell-ui.css`)
**Goal:** Maximize screen real estate for content, especially on mobile devices.
*   **Mobile-First Top Bar:** The top bar currently holds the Menu, Back, Title, Current Slide, Time, Progress, Save, and Focus buttons. 
    *   *Action:* Use CSS media queries to hide the text labels for buttons (like "Focus" and "Save Slide") on screens smaller than `768px`, leaving only the icons.
*   **Sleek Progress Indicator:** Replace the bulky text-based progress (e.g., "1 / 15") in the top bar with a minimal, ultra-thin progress bar pinned to the very top edge of the screen (similar to YouTube or GitHub loading bars).

## Phase 3: Frictionless Slide Navigation (`assets/js/course_shell.js` & `course-shell-ui.css`)
**Goal:** Ensure the student never has to guess how to proceed or reach to the top of the screen to navigate.
*   **Prominent Next/Previous Buttons:** Inject massive, frictionless "Previous" and "Next" buttons at the bottom of every slide's content area.
*   **Contextual Next Buttons:** The "Next" button should preview the title of the upcoming slide (e.g., `Next: Physical Exam →`) to build anticipation and maintain the mental map.
*   **Keyboard Shortcuts:** Implement `ArrowLeft` and `ArrowRight` event listeners in `course_shell.js` to allow laptop/desktop users to flip through slides instantly.

## Phase 4: Interactive Elements & Typography (`course-shell-ui.css`)
**Goal:** Prevent reading fatigue and make interactive elements obvious.
*   **Typography Overhaul:** Solid paragraphs in `content_html` are hard to read.
    *   *Action:* Enforce a CSS rule in `.course-shell-stage .slide p` that adds generous line-height (`line-height: 1.7;`) and margins (`margin-bottom: 1.5rem;`).
*   **Flashcard Discoverability:** Flashcards currently look like static boxes.
    *   *Action:* Add a subtle micro-interaction. Flashcards should have a small "Tap to flip" icon in the bottom right corner, and they should lift slightly (`transform: translateY(-2px);`) when hovered over with a mouse.
*   **Eliminate Floating Buttons on Basic Viewer:** In `student/view_course.php`, the floating "Home" and "Mark as Complete" buttons obscure text on mobile.
    *   *Action:* Move these actions into a sticky bottom navigation bar that pushes the content up, ensuring text is never blocked.

## Phase 5: The "Pearl" System Enhancements
**Goal:** Maximize the value of the high-yield summaries.
*   **Visual Distinction:** Ensure the `pearl` at the end of each section stands out visually (e.g., a distinct background tint or a left-border highlight) so students can easily skim the course for just the pearls during exam review.
*   **Quick Review Mode:** Ensure the "Quick Review" mode strictly aggregates these pearls into a single, distraction-free study sheet.

---
*Document created to ensure no UI/UX tasks are missed during the course overhaul.*