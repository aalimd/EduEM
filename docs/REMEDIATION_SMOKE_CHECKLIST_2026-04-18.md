# Remediation Smoke Checklist

Date: 2026-04-18
Purpose: Repeatable verification checklist for each security/performance remediation phase

## How To Use

- run this checklist before and after each remediation phase
- mark each item with `PASS`, `FAIL`, or `N/A`
- capture any regression immediately before moving to the next phase
- use `scripts/qa/run_remediation_smoke_checks.sh` first for the repeatable automated subset, then finish the manual items below

## Critical User Flows

### Authentication

- [ ] login with valid instructor credentials
- [ ] login with valid student credentials
- [ ] login with invalid credentials should fail cleanly
- [ ] logout should destroy the session
- [ ] password reset request should submit successfully
- [ ] password reset link should work once and reject invalid links

### Course Access

- [ ] enrolled student can open a course
- [ ] non-enrolled student cannot access restricted course content
- [ ] instructor can access own course management screens
- [ ] admin can access admin dashboard and course management

### File Management

- [ ] instructor can upload an allowed file to a course
- [ ] uploaded file appears in instructor file list
- [ ] enrolled student can download uploaded file through `uploads/download.php`
- [ ] unauthorized user cannot download another course's file
- [ ] direct raw URL under `/uploads/` does not expose file content
- [ ] external link entries still open correctly
- [ ] instructor can delete uploaded file

### Health And Operations

- [ ] authenticated admin can access `health_check.php`
- [ ] unauthenticated web request to `health_check.php` is denied
- [ ] deploy artifact creation still succeeds after packaging changes

## File-Access Hardening Focus

Use these checks specifically during the private-upload-storage rollout.

- [ ] new uploads are written to private storage, not public `/uploads/course_*`
- [ ] existing legacy files still download before migration
- [ ] migration script moves legacy files successfully
- [ ] migrated files still download through the app
- [ ] `/uploads/` only exposes the expected PHP entrypoints

## Evidence To Capture

- file path of one newly uploaded file
- file path of one migrated legacy file
- result of a denied raw `/uploads/...` request
- result of one successful authorized download
- result of one failed unauthorized download

## Notes

- keep this checklist alongside the main remediation plan
- update it if a new critical flow is discovered during fixes
