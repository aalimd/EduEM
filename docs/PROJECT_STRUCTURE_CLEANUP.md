# Project Structure Cleanup Report

## Summary
To ensure the project is clean and efficient, we have organized the file structure.

## Changes Made

### 1. Documentation
All markdown files (`.md`) found in the root directory have been moved to the **`docs/`** folder.
- Purpose: Declutter the root directory.
- Location: `docs/`

### 2. Database Backup Archives
Legacy and intermediate SQL dump files have been moved to **`backups/sql_archive/`**.
- `edu_platform_local.sql` (Old)
- `edu_platform_local_fixed.sql` (Intermediate)
- `assessments_schema.sql` (Merged)
- **Active File:** `edu_platform_cleaned.sql` (in root) is the verified, clean version used by the Installer.

### 3. Script Archives
One-off setup scripts and "fix" scripts (e.g., `fix_course_files.php`) have been moved to **`scripts/archive/`**.
- Purpose: Keep the `scripts/` folder focused on active maintenance tools (cron, backups).

### 4. Reports
Execution reports (e.g., `audit_results.json`) have been moved to **`reports/`**.

## Current Root Structure
- `index.php` / `index.html`: Entry point.
- `install/`: Installer Wizard.
- `admin/`, `student/`, `instructor/`: Core modules.
- `includes/`: Shared code.
- `config/`: Configuration.
- `edu_platform_cleaned.sql`: Master Database Schema.
- `docs/`: Project Documentation.

The project is now organized and free of "Floating" unused files.
