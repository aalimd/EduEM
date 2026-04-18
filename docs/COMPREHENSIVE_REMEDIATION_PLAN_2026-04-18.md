# Comprehensive Remediation Plan

Date: 2026-04-18
Project: EduBasic
Status: Active remediation plan with core phases 0-5 completed and follow-up refinements tracked

## Purpose

This document turns the audit into a practical remediation plan so that no critical fix, dependency, or verification step is missed during implementation.

The goals are:

- improve security
- improve performance
- reduce regression risk
- simplify maintenance
- create a safe sequence for changes

## Progress Snapshot

Completed on 2026-04-18:

- Phase 0 baseline documents were created in `docs/`
- Phase 0 rollback tooling now includes both snapshot creation and dry-run-safe restore helpers under `scripts/qa/`
- Phase 1 file-access hardening was implemented with private upload storage, migration tooling, and direct `/uploads/` blocking
- Phase 2 release packaging was hardened to exclude repository/runtime data from deployment archives
- Phase 3 password reset handling was hardened with hashed-at-rest reset tokens and stronger request throttling
- Phase 4 and Phase 5 now include versioned local asset URLs, cacheable JS/CSS headers, opt-in performance/query helper loading, rollback restore tooling, and a local frontend asset build for public/auth/shared-header surfaces
- post-remediation review fixed course-generator asset path drift, taught `scripts/secure_courses.php` to normalize local shared font/icon links, and extended the smoke suite to catch those regressions
- the dynamic course authoring/viewer path now uses a self-hosted Tailwind browser runtime instead of the public Tailwind CDN

Still open from Phase 4 and Phase 5:

- review large static assets and course imagery for size reduction opportunities
- decide whether a real shared cache is justified later, now that the unused query optimizer path has been removed

Current note:

- public/auth pages now use a dedicated local `assets/css/tailwind-public.css` bundle, while shared app pages use a rebuilt local `css/tailwind.min.css` bundle
- local frontend assets now include self-hosted Inter, Outfit, and Tajawal fonts plus self-hosted Font Awesome under `assets/vendor/`
- dynamic course-authoring/viewer pages now use a self-hosted Tailwind browser runtime under `assets/vendor/tailwind/`, which preserves instructor-authored utility class behavior without calling the public CDN
- course-shell assets now use shared file-based version tokens, and the unused query optimizer path has been removed entirely because it had no active call sites
- certificate verification/generation still has limited external font usage by design, separate from the core auth/public/course delivery path

## Current Snapshot

- Stack: custom PHP application running under XAMPP/Apache with MySQL
- App style: framework-less, many hand-written role-based pages and APIs
- Scale observed during audit:
- around 427 PHP/JS/CSS files
- around 202k lines across PHP/JS/CSS
- many very large files in `admin/`, `courses/`, and `includes/`
- Testing status:
- no clear automated test suite found
- no `composer.json` and no formal CI test harness found for app behavior
- a frontend asset build manifest now exists via `package.json`, but it is build-time only and not a production runtime dependency

## Audit Summary

The application has a better baseline than many custom PHP systems:

- prepared statements are used in many places
- CSRF protection exists
- session management is stronger than average
- health-check access is gated
- upload MIME validation exists
- course HTML sanitization exists

The main risks are structural rather than isolated syntax bugs:

1. uploaded files are stored in a web-served path
2. release packaging can include sensitive/runtime data
3. password reset tokens are stored in plaintext
4. static asset caching is globally disabled
5. performance helpers add overhead without meaningful shared caching
6. large files and limited tests make future changes risky

## Critical Findings To Fix First

### 1. Uploaded Files Can Bypass Authorization

Severity: High

Observed risk:

- uploaded course files are stored under `/uploads/course_{id}/...`
- that directory is web-served
- direct file reads appear possible if a user knows or shares the raw URL
- this weakens the protected download flow in `uploads/download.php`

Primary objective:

- make all uploaded files accessible only through authenticated application logic

### 2. Release Builder Can Ship Sensitive Data

Severity: High

Observed risk:

- release packaging does not exclude enough runtime and repository data
- `.git/`, `uploads/`, and `release/` are not clearly excluded
- the zip is built inside the project tree, creating self-inclusion risk over time

Primary objective:

- produce clean deployment artifacts containing only application code and safe assets

### 3. Password Reset Tokens Are Stored In Plaintext

Severity: Medium

Observed risk:

- database exposure would immediately expose active reset links

Primary objective:

- store only hashed reset tokens and validate with a secure comparison flow

### 4. Static Asset Caching Is Disabled

Severity: Medium

Observed risk:

- CSS and JS are sent with `no-store`
- many pages also disable caching aggressively
- the landing page depends on production CDNs for Tailwind and other assets

Primary objective:

- allow safe browser caching for versioned static assets while keeping sensitive dynamic pages private

### 5. Performance Layer Adds Overhead Without Cross-Request Benefit

Severity: Low to Medium

Observed risk:

- performance logging writes to disk on every request
- in-memory query cache resets every request
- bootstrap loads these helpers globally

Primary objective:

- reduce request overhead and replace pseudo-caching with a real strategy

## Execution Principles

- fix highest-risk exposure paths before refactoring large modules
- do not combine security-sensitive changes with large UX changes in the same pass
- add verification coverage before changing high-traffic flows
- keep each phase reversible
- prefer moving risky data out of the web root rather than trying to protect it only with rewrite rules
- reduce duplicated logic when touching the same concern in multiple files

## Work Plan

## Phase 0: Safety Net Before Fixes

Objective:

- reduce the chance of breaking login, uploads, course access, and admin workflows during remediation

Tasks:

- create a lightweight verification checklist for:
- login
- logout
- password reset request
- password reset completion
- course page access
- upload file
- download file
- admin dashboard access
- health check access
- add PHP lint checks for all changed files
- create a simple manual smoke test script or checklist document if automation is not yet available
- identify a staging-safe environment or local verification path for each critical flow
- capture current behavior before modifying file storage and deploy packaging

Deliverables:

- repeatable smoke checklist
- rollback snapshot creation and restore tooling
- list of critical paths
- baseline verification notes

Exit criteria:

- every future phase can be verified against the same checklist

## Phase 1: Lock Down File Access

Objective:

- eliminate direct public access to uploaded course files

Tasks:

- move uploaded files out of `/uploads/` web-served storage
- choose a private storage location such as:
- project-private storage outside document root, or
- a non-public sibling directory with strict deny rules and path checks
- update upload logic to write only into private storage
- update download logic to stream only from private storage after authorization checks
- ensure external links remain separated from uploaded-file handling
- validate file ownership and enrollment checks in one shared function if possible
- prevent path traversal and normalize stored paths
- add migration logic for already-uploaded files
- verify old file records continue to work after migration
- deny direct HTTP access to any remaining uploaded binary files

Suggested implementation order:

1. introduce private storage path config
2. update upload writer
3. update download reader
4. migrate existing files
5. tighten Apache rules
6. verify access control

Verification:

- authorized instructor can upload and later download
- authorized student can download enrolled-course files
- unauthorized user cannot access by direct URL
- guessed raw path does not return file content
- external links still work as intended

Exit criteria:

- no course upload is directly retrievable by URL without passing app authorization

## Phase 2: Fix Release Packaging

Objective:

- make release artifacts safe, repeatable, and minimal

Tasks:

- update release builder exclusions to omit:
- `.git/`
- `.github/` if not needed in deploy artifact
- `uploads/`
- `release/`
- `logs/`
- `tmp/`
- `backups/`
- `reports/`
- local editor metadata
- generated archives
- any private environment or runtime files
- build archive in a staging directory outside the packaged tree
- add a manifest or allowlist approach if feasible
- document the deploy artifact contents clearly
- review whether installer assets should be present in production packages
- if installer must remain, document a post-install disable/remove step

Verification:

- inspect final zip contents
- confirm no runtime data or repository history is included
- confirm deploy artifact remains installable

Exit criteria:

- release package contains code and intended static assets only

## Phase 3: Harden Password Reset Flow

Objective:

- prevent token reuse and reduce impact of database disclosure

Tasks:

- hash reset tokens before storing them
- store only token hash, selector, expiry, and metadata as needed
- update reset verification flow to compare submitted token against stored hash
- invalidate previous unused tokens when issuing a new one
- keep the user-facing behavior unchanged
- improve rate limiting so it is not based only on email frequency
- consider combining limits by:
- email
- IP
- session
- add audit logging for reset issuance and consumption without leaking token values

Verification:

- valid reset link works once
- expired reset link fails
- reused reset link fails
- database row does not contain usable raw token
- reset request throttling behaves correctly

Exit criteria:

- no active reset token is stored in plaintext

## Phase 4: Rework Caching And Frontend Asset Delivery

Objective:

- improve page load performance without weakening security

Tasks:

- stop applying `no-store` to all JS/CSS files
- keep strict no-cache only for sensitive authenticated HTML where appropriate
- fingerprint versioned CSS/JS assets or add cache-busting strategy
- set long-lived caching headers for versioned static assets
- review landing page dependency on:
- Tailwind CDN
- Font Awesome CDN
- Google Fonts
- where practical, replace production CDN dependency with local built assets
- review image sizes and large static assets
- compress or optimize oversized course images where needed

Verification:

- repeat visit should reuse cached CSS/JS
- authenticated pages should still avoid exposing sensitive per-user content through shared caches
- landing page renders without depending on avoidable runtime CDN compilation

Exit criteria:

- static asset caching is enabled safely and repeat views are faster

## Phase 5: Reduce Per-Request Overhead

Objective:

- make bootstrap cheaper and more predictable

Tasks:

- stop logging performance metrics for every request unless explicitly enabled
- sample performance logging or gate it behind environment config
- review whether query optimizer should remain globally loaded
- replace request-local cache with a real shared cache only if justified
- consider APCu or file cache for a small shared-hosting-compatible strategy
- remove dead or misleading optimization layers that provide no real benefit

Verification:

- bootstrap remains functional
- request overhead is lower
- logs do not grow unnecessarily fast

Exit criteria:

- performance helpers are intentional, measurable, and not misleading

## Phase 6: Refactor High-Risk Large Files

Objective:

- reduce regression risk and improve maintainability

Priority candidates:

- `includes/services/subscription_control_service.php`
- `admin/subscriptions.php`
- large `courses/*/index.php` files
- duplicated course HTML handling in admin/instructor paths

Tasks:

- identify duplicated business logic first
- extract shared service functions before changing behavior
- unify HTML course content loading/sanitization paths
- reduce file size of role dashboards and admin modules where practical
- standardize API response patterns and auth gates

Verification:

- behavior unchanged for extracted flows
- smaller modules are easier to lint and review

Exit criteria:

- shared logic is centralized and the largest hotspots are reduced

## Phase 7: Add Real Verification Coverage

Objective:

- make future fixes safer and faster

Tasks:

- add at least a minimal automated verification layer for:
- authentication
- password reset
- upload/download authorization
- course access
- admin-only endpoints
- choose the lightest practical tooling that fits the repo
- add a basic CI workflow if appropriate
- add regression checks for any bug fixed during these phases

Verification:

- tests run locally and are easy to repeat before deploy

Exit criteria:

- critical paths have at least basic automated coverage

## Recommended Fix Order

This is the safest working order:

1. Phase 0 safety net
2. Phase 1 file-access hardening
3. Phase 2 release builder hardening
4. Phase 3 password reset hardening
5. Phase 4 caching and asset delivery improvements
6. Phase 5 bootstrap/performance cleanup
7. Phase 6 refactoring
8. Phase 7 automated verification expansion

## Detailed Tracking Checklist

Use this section as the working checklist during implementation.

### Security

- [x] move uploaded binaries out of public web path
- [x] route all file delivery through authorization checks
- [x] verify no direct URL can expose uploaded files
- [x] hash password reset tokens at rest
- [x] improve password reset throttling
- [ ] review installer exposure policy for production deployments
- [x] review root denylist to include additional sensitive extensions if needed
- [x] confirm no unintended runtime data is web-accessible

### Deployment

- [x] fix release artifact exclusions
- [x] avoid packaging `.git/`
- [x] avoid packaging `uploads/`
- [x] avoid packaging prior release archives
- [x] document clean deployment procedure
- [x] verify package contents manually once after changes

### Performance

- [x] remove global `no-store` from versioned CSS/JS
- [x] add safe cache headers for static assets
- [x] reduce CDN dependence where practical
- [x] gate or sample performance logging
- [x] replace or remove ineffective request-local caching
- [ ] review oversized static assets

### Maintainability

- [ ] standardize course HTML sanitization path
- [ ] reduce duplication across admin/instructor course editing
- [ ] identify top 5 largest risky files for extraction
- [ ] write down module boundaries before refactor
- [ ] add verification checklist to deployment flow

### Testing

- [x] create smoke checklist
- [x] add lint pass for changed PHP files
- [x] add at least minimal regression checks
- [x] verify login and reset flows after every auth-related change
- [x] verify file access after every upload/download change

## Acceptance Criteria For The Overall Remediation

The remediation should be considered complete only when all of the following are true:

- uploaded files are not publicly reachable by direct URL
- release artifacts do not contain repo history, uploaded files, or runtime data
- password reset tokens are no longer stored in plaintext
- CSS/JS caching is enabled safely for production
- request overhead from global monitoring/caching helpers is reduced
- critical auth and file-access flows have repeatable verification coverage
- the deployment process is documented and repeatable

## Risks During Fixes

- file path migration can break downloads if records and physical files drift
- release-builder changes can omit needed assets if exclusions are too aggressive
- reset-token schema changes can break password recovery without careful rollout
- cache-header changes can expose stale asset issues if filenames are not versioned
- refactors in large files can cause subtle role/access regressions

## Rollback Guidance

- keep file-storage migration scripts reversible
- back up file metadata before moving uploads
- deploy reset-token schema changes with compatibility period if needed
- change one phase at a time and verify before moving on
- avoid combining data migration with large refactors in the same deployment

## Notes For Implementation Sessions

- treat this file as the source of truth for remediation progress
- update checkboxes as work completes
- record any newly discovered blocker directly in this document
- if a fix changes the recommended order, update the plan before proceeding
