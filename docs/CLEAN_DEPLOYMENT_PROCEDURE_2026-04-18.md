# Clean Deployment Procedure

Date: 2026-04-18
Project: EduBasic
Purpose: Current safe deployment path aligned with the hardened release builder and remediation smoke checks

## When To Use This

Use this procedure for every deployment that includes security, upload, auth, or performance changes.

This procedure is designed to:

- keep private/runtime data out of deployment artifacts
- reduce missed verification steps
- provide a repeatable rollback-aware release flow

## Preconditions

Before building a release:

- create a local rollback snapshot before any risky remediation or deploy-prep changes:

```bash
scripts/qa/create_rollback_snapshot.sh before_deploy
```

- confirm `.env` is not committed and contains the correct local-only secrets
- confirm production values are available for:
- database credentials
- `APP_URL`
- `DEPLOY_KEY`
- optional `PRIVATE_UPLOADS_DIR`
- optional performance flags
- confirm you have a current database backup and a copy of any private upload storage used in production

Recommended production defaults:

- `APP_ENV=production`
- `APP_DEBUG=false`
- `PERFORMANCE_MONITOR_ENABLED=false`
- `PRIVATE_UPLOADS_DIR` set to a non-public directory if the host supports it

## Pre-Release Checks

From the project root:

```bash
scripts/qa/run_remediation_smoke_checks.sh
```

Optional environment-specific checks:

```bash
BASE_URL="https://your-domain.example/EduBasic" \
RAW_UPLOAD_URL="https://your-domain.example/EduBasic/uploads/course_123/example.pdf" \
scripts/qa/run_remediation_smoke_checks.sh
```

What this checks today:

- PHP lint for critical remediation files
- bootstrap does not autoload performance/query helpers by default
- course generator templates point shared local assets at the published `courses/<slug>/index.php` path
- dynamic course authoring/viewer templates point to the self-hosted Tailwind browser runtime
- course hardening dry-runs stay quiet in CLI mode for safer automation/log parsing
- static assets advertise long-lived cache headers
- login and reset pages render versioned local asset URLs
- login and landing pages serve local fonts/icons/Tailwind assets
- login and landing pages no longer reference the removed public CDNs
- unauthenticated `health_check.php` is denied
- release ZIP excludes repo/runtime/private payloads
- optional raw upload URL blocking when `RAW_UPLOAD_URL` is provided

Do not deploy until this script passes or any failures are understood and explicitly accepted.

## Build Local Frontend Assets

Before packaging a release, build the deployable frontend assets locally:

```bash
npm install
npm run build:frontend
```

This generates and refreshes:

- `css/tailwind.min.css`
- `assets/css/tailwind-public.css`
- `assets/css/site-fonts.css`
- `assets/vendor/fontawesome/`
- `assets/vendor/tailwind/tailwind-browser-3.4.17.min.js`

These are static deploy artifacts. Shared hosting does not need Node.js at runtime.

## Build The Release Archive

Run:

```bash
php scripts/build_release.php
```

Expected output:

- `OK`
- `ZIP=/absolute/path/to/release/EduBasic_release_YYYYMMDD_HHMMSS.zip`

The hardened builder now excludes:

- `.git/`
- `.github/`
- `.env`
- `node_modules/`
- `release/`
- `reports/`
- runtime log payloads
- runtime temp payloads
- backups
- uploaded course binaries

The archive intentionally keeps only the required upload entrypoints and runtime guard files such as:

- `uploads/download.php`
- `uploads/manage.php`
- `uploads/browse.php`
- `.htaccess` guard files for `uploads/`, `tmp/`, `logs/`, and `backups/`

## Manual Artifact Review

Inspect the generated ZIP before upload:

```bash
unzip -Z -1 release/EduBasic_release_YYYYMMDD_HHMMSS.zip | less
```

Verify that you do not see:

- `.git/`
- `node_modules/`
- `release/`
- `reports/`
- `logs/` payload files
- `tmp/` payload files
- `backups/` payload files
- `uploads/course_*` files
- `.env`

## Deployment Steps

1. Put the application into a safe maintenance window if needed.
2. Back up the production database.
3. Back up the current production private upload storage location.
4. Upload the release ZIP to the hosting environment.
5. Extract the ZIP into the app directory.
6. Ensure the production `.env` exists and has the correct values.
7. Confirm the runtime directories exist:
   - `tmp/`
   - `logs/`
   - `backups/`
8. Confirm the app can write to those runtime directories.
9. If using private uploads, confirm `PRIVATE_UPLOADS_DIR` points to the intended non-public storage path.
10. If this is a fresh install, open `/install/` and complete the installer.
11. If this is an update, do not re-run the installer unless the deployment explicitly requires it.

## Post-Deploy Verification

Run the smoke checks against the deployed URL:

```bash
BASE_URL="https://your-domain.example/EduBasic" \
scripts/qa/run_remediation_smoke_checks.sh
```

Then complete the manual checklist in [REMEDIATION_SMOKE_CHECKLIST_2026-04-18.md](/Applications/XAMPP/xamppfiles/htdocs/EduBasic/docs/REMEDIATION_SMOKE_CHECKLIST_2026-04-18.md), especially:

- valid login
- invalid login failure
- password reset request
- password reset completion
- instructor upload flow
- enrolled student download flow
- blocked direct raw upload URL
- admin health check access

## Rollback

If deployment verification fails:

1. Preview the newest local rollback snapshot before copying anything:

```bash
scripts/qa/restore_rollback_snapshot.sh --latest --dry-run
```

2. Restore the previous code release, or restore a captured local snapshot if the failure happened before packaging/deploying:

```bash
scripts/qa/restore_rollback_snapshot.sh --latest --yes
```

3. Restore the database backup if a schema or data migration was involved.
4. Restore private upload storage if files were moved or rewritten.
5. Re-run the smoke checks against the restored version.
6. Document the failure cause before attempting the next release.

Notes:

- the restore tool copies files that were captured inside the snapshot’s `tracked/` and `untracked/` folders
- it does not automatically delete newer files that were created after the snapshot
- older snapshots that contain only patch files should be treated as manual recovery points, not one-command restores

## Remaining External Dependencies

Public/auth pages, shared header surfaces, and the static course shell now use local compiled Tailwind, local Font Awesome, and local font files.

Dynamic course-authoring and dynamic course-viewer paths now use a self-hosted Tailwind browser runtime under `assets/vendor/tailwind/`, so they no longer depend on the public Tailwind CDN.

The main remaining external frontend dependencies are on the certificate flow, where Google Fonts and CDN-hosted PDF helper libraries are still used by design.
