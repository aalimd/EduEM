# Edu EM Platform Student Journey Audit

Date: April 16, 2026  
Environment: `http://localhost/EduBasic/`  
Auditor: Codex live-path audit  
Scope: Real student journey from landing page to registration, verification, login, dashboard, course discovery, enrollment, course entry, and progress tracking

## Executive Summary

I audited the student journey against the live local application using a newly created student account and an authenticated browser-like HTTP session.

Overall result:

- The core student flow is operational.
- Registration works.
- Email verification works.
- Post-verification login works.
- Beta acknowledgement works in the normal browser-style flow.
- Dashboard access works.
- Course library access works.
- Enrollment works.
- Protected course entry works after enrollment.
- Progress tracking works.

However, I found **one clear onboarding defect** and **one meaningful UX weakness**:

1. A newly registered but unverified student who tries to log in is shown **`Invalid username or password`** instead of being told to verify their email first.
2. The verification step does not clearly confirm **which email address** the code was sent to, which creates avoidable confusion for new users.

These do not mean the platform is broken, but they do create real friction at the most sensitive point in the student onboarding journey.

## Methodology

I tested the journey as a real student by:

1. Loading the public landing page.
2. Opening the live registration page.
3. Creating a brand-new student account on the free plan.
4. Following the email verification flow.
5. Logging in with the verified account.
6. Proceeding through the beta acknowledgement gate.
7. Opening the student dashboard.
8. Opening the course library.
9. Attempting direct protected-course access before enrollment.
10. Enrolling into a real protected course.
11. Opening the enrolled course.
12. Posting a real progress update through the live progress endpoint.

Test account used:

- Username: `auditstudent1776340304`
- Plan: `Free Access`
- Verified enrolled course during audit: `Hajj Heat-Related Illnesses` (`course_id = 95`)

## Findings

### [High] Misleading login error for newly registered unverified students

Severity: High  
Area: Registration -> login handoff  
User impact: Blocks onboarding with the wrong explanation

#### What happened

After creating a new account, the platform correctly redirected the student to the email verification page.

But when I immediately attempted to log in using the brand-new credentials before verification, the login page returned:

- `Invalid username or password`

This is misleading. The credentials were valid from the student’s perspective, but the account still existed only in `pending_registrations`, not the main `users` table yet. The result is that the student receives the wrong message at the exact moment they most need a clear next step.

#### Why this matters

From a student perspective, this feels like one of the following:

- registration failed
- the password was entered incorrectly
- the system lost the account

In reality, the next correct action is:

- go to the verification step and enter the email code

That distinction is critical. This is the biggest friction point found in the audit.

#### Evidence

- Registration POST succeeded and redirected to `verify_email.php`
- Verification page loaded and explicitly requested a 6-digit code
- Login attempt before verification returned the login page with `Invalid username or password`

#### Recommendation

When a pending registration exists for the submitted username or email, login should show a targeted message such as:

- `Your account is registered but your email is not verified yet. Please enter the verification code sent to your email.`

And ideally provide a one-click route to:

- `Verify Email`
- `Resend Code`

---

### [Medium] Verification page does not confirm which email address received the code

Severity: Medium  
Area: Email verification UX  
User impact: Creates uncertainty during onboarding

#### What happened

The verification page instructs the student to:

- `Check your email for the verification code`

but it does not display a masked target email such as:

- `Code sent to a***@example.com`

It also does not provide a visible way to:

- confirm the destination email
- correct a mistyped email address

There is a `Resend Code` action, which helps, but the missing destination context still creates unnecessary doubt.

#### Why this matters

For a real student, especially on mobile or under low-confidence conditions, this creates questions like:

- Which email did I use?
- Did the system send it successfully?
- Did I mistype my address?
- Should I wait or start over?

This is not a hard blocker, but it is real friction.

#### Recommendation

On the verification page, display:

- a masked destination email
- a short note about code expiry
- a clear fallback path such as `Wrong email? Go back and fix it`

---

## Journey Results By Stage

### 1. Landing Page

Status: Pass

Observations:

- Loads successfully.
- The revised light/dark theme behavior is consistent.
- The page feels aligned with the dashboard palette and product identity.

No blocking issue found in this audit stage.

### 2. Registration

Status: Pass with onboarding friction after registration

Observations:

- Registration form loaded successfully.
- Free and premium plan selection rendered correctly.
- Free-plan registration submitted successfully.
- Registration redirected correctly into email verification.

No hard registration failure occurred.

### 3. Email Verification

Status: Pass with UX weakness

Observations:

- Verification page loaded correctly.
- The verification form accepted the 6-digit code.
- After verification, the user record was created in `users` with:
  - `email_verified = 1`
  - `admin_approved = 1`
  - `is_active = 1`
  - `subscription_status = active`

The step works, but the messaging can be clearer.

### 4. Login

Status: Pass after verification

Observations:

- Post-verification login succeeded.
- Login redirected to beta acknowledgement as expected.

Important nuance:

- A raw `curl -L` POST follow produced a `403` during redirect chaining, but direct browser-style navigation to the acknowledgement page worked normally.
- I do **not** classify that `403` as a confirmed browser-facing student defect.

### 5. Beta Acknowledgement

Status: Pass

Observations:

- The page loaded correctly after login.
- Acknowledgement submission redirected onward to the student dashboard.
- Direct dashboard access after acknowledgement returned `200 OK`.

### 6. Student Dashboard

Status: Pass

Observations:

- Dashboard loaded successfully.
- No authentication loop occurred.
- No render failure or fatal error was observed.

### 7. Course Library

Status: Pass

Observations:

- Course library loaded successfully.
- `Enroll Now` actions were present for available courses.
- Direct protected-course access before enrollment redirected to the course library with a clear error message:
  - `Please enroll in this course first.`

This part of the flow is working as intended.

### 8. Enrollment

Status: Pass

Observations:

- Enrolling in `Hajj Heat-Related Illnesses` succeeded.
- The library then displayed:
  - `Successfully enrolled`
- The course card switched into an enrolled state with a `Continue` action.

### 9. Course Entry

Status: Pass

Observations:

- The protected Hajj course opened successfully after enrollment.
- Course metadata rendered correctly:
  - `course-id = 95`
  - `estimated 21 min`
  - `29 slides`
- Bookmark support and shell course configuration loaded correctly.

### 10. Progress Tracking

Status: Pass

Observations:

- A real AJAX-style POST to `student/track_progress` succeeded.
- Response returned:
  - `success = true`
  - `progress = 3`
  - `viewed_slides = 1`
  - `total_slides = 29`

This confirms that at least the core slide-view progress path is working in the audited course.

## What I Did Not Confirm

To stay fully honest:

- I did **not** manually click through every quiz interaction in a real browser during this specific audit.
- I did **not** fully complete a course through the visible UI in this pass.
- I did **not** test email delivery from an actual mailbox client; I verified the email-verification flow using the live pending-registration state and verification code.

So this report is strong for:

- auth and onboarding flow
- dashboard access
- course discovery and enrollment
- protected-course entry
- progress endpoint behavior

But it is **not** a complete browser-click signoff for every MCQ in every course.

## Overall Expert Assessment

The student journey is **mostly functional and much stronger than a broken beta**. The application successfully supports the core path from registration to course use.

The main issue is not platform instability. It is **onboarding clarity**.

Right now, the biggest student-facing defect is:

- a new student can successfully register, then try to log in, and get a false `Invalid username or password` message instead of being guided to email verification

That is the one issue I would prioritize first because it affects trust at the exact moment of conversion.

## Recommended Priority Order

1. Fix the misleading login message for pending/unverified registrations.
2. Improve the verification page with masked email confirmation and clearer fallback guidance.
3. Run a follow-up browser QA pass focused on:
   - quiz interaction
   - completion flow
   - certificate flow
   - mobile onboarding behavior

## Final Verdict

Release readiness for the student journey:

- Core functionality: **working**
- Primary onboarding UX: **needs targeted improvement**
- Course access and use after onboarding: **working**
- Immediate blocker requiring attention: **misleading pre-verification login error**

