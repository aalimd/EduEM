<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Hostinger / production leftover cleaner
 *
 * Removes ONLY known-safe junk and files deleted from the repo that often
 * linger after ZIP deploys or incomplete git pulls. Never touches .env,
 * uploads content, live courses, or database credentials.
 *
 * Usage (on Hostinger SSH / terminal):
 *   php scripts/hostinger_cleanup.php              # dry-run (default)
 *   php scripts/hostinger_cleanup.php --apply      # actually delete
 *   php scripts/hostinger_cleanup.php --apply --strip-local-htaccess
 *
 * Safe to re-run (idempotent).
 */
declare(strict_types=1);

if (PHP_SAPI !== 'cli' && !defined('CLI_ACCESS')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit("403 Forbidden: This script is CLI-only.\n");
}

$root = realpath(dirname(__DIR__));
if ($root === false) {
    fwrite(STDERR, "Unable to resolve project root.\n");
    exit(1);
}

$apply = in_array('--apply', $argv, true);
$stripHtaccess = in_array('--strip-local-htaccess', $argv, true)
    || in_array('--apply', $argv, true); // strip when applying by default
$aggressive = in_array('--aggressive', $argv, true); // optional: purge old release zips older than 14d

/**
 * Paths relative to project root that are safe to remove if present.
 * These were removed from git / never belong on Hostinger production.
 *
 * @return list<string>
 */
function edubasicCleanupExactPaths(): array
{
    return [
        // Local-only markers
        '.use-php84-fpm',
        '.DS_Store',

        // Dead archive / one-off scripts (removed from repo)
        'scripts/archive',
        'scripts/get_payment_method.php',
        'scripts/get_transaction_details.php',

        // Local rollback snapshots
        'tmp/rollback_snapshots',

        // macOS / editor junk often uploaded by mistake
        'Thumbs.db',
        'desktop.ini',

        // Accidental local DB dumps (never deploy)
        'edu_platform.db',
        'schema_check.sql',

        // Old backups of PHP files
        'admin/dashboard.php.bak',
        'instructor/dashboard.php.bak',
        'mentor/dashboard.php.bak',
        'student/dashboard.php.bak',
        'supervisor/dashboard.php.bak',

        // Dead assets removed from repo (if still on server)
        'assets/ajax-utils.js',
        'assets/course_navigation.js',
        'assets/css/course.css',
        'assets/css/keyboard-shortcuts.css',
        'assets/css/lazy-load.css',
        'assets/css/mobile-theme-toggle.css',
        'assets/css/password-strength.css',
        'assets/css/profile.css',
        'assets/css/student.css',
        'assets/fallbacks.css',
        'assets/fallbacks.js',
        'assets/js/advanced-search.js',
        'assets/js/keyboard-shortcuts.js',
        'assets/js/lazy-load.js',
        'assets/js/password-strength.js',
        'assets/js/theme-switcher.js',
        'assets/mv_course.css',
        'assets/mv_course.js',

        // Docs that should not be web-reachable leftovers
        'auth/AUTH_REVIEW_REPORT.md',
        'auth/DOUBLE_CHECK_REPORT.md',
        'COURSE_UI_UX_PLAN.md',
        'ShiftatReportFeedback.md',
        'check_links.sh',

        // Install one-offs / local SQL experiments
        'install/create_test_student.php',
        'install/enroll_aaa.php',
        'install/insert_allergy_course.php',
        'install/categories_schema.sql',
        'install/fix_missing_columns.sql',
        'install/manual_update_v2.sql',
        'install/upgrade_buttons_colors.sql',
        'install/upgrade_email_settings.sql',

        // Config clutter
        'config/EXTERNAL_LINK_FEATURE.md',
        'config/create_missing_notification_indexes.sql',
        'config/notification_indexes.sql',
        'config/notification_indexes_analysis.md',
        'config/notification_indexes_individual.sql',
        'config/notification_indexes_missing_only.sql',

        // Removed helpers
        'includes/cache_functions.php',
        'scripts/course_fix_summary.md',
        'scripts/generate_fresh_sql.py',
    ];
}

/**
 * Extra note: production_env_template.txt is kept but must contain placeholders only.
 * Real secrets belong only in the server .env (gitignored).
 */

/**
 * Basename patterns safe to delete anywhere under the tree (not in protected dirs).
 *
 * @return list<string>
 */
function edubasicCleanupGlobBasenames(): array
{
    return [
        '.DS_Store',
        'Thumbs.db',
        'desktop.ini',
        '*.bak',
        '*.old',
        '*.orig',
        '*~',
        '*.swp',
        '*.swo',
        '.pre_secure_*',
    ];
}

/**
 * Absolute path prefixes that must never be cleaned.
 *
 * @return list<string>
 */
function edubasicCleanupProtectedPrefixes(string $root): array
{
    return [
        $root . '/.env',
        $root . '/uploads',
        $root . '/courses',
        $root . '/vendor',
        $root . '/.git',
        $root . '/src',
        $root . '/includes',
        $root . '/config/db.php',
        $root . '/config/env.php',
        $root . '/bootstrap.php',
        $root . '/composer.json',
        $root . '/composer.lock',
    ];
}

function edubasicPathIsProtected(string $abs, string $root): bool
{
    $abs = str_replace('\\', '/', $abs);
    $root = rtrim(str_replace('\\', '/', $root), '/');

    // Never delete .env or any .env.*
    $base = basename($abs);
    if ($base === '.env' || str_starts_with($base, '.env.')) {
        return true;
    }

    foreach (edubasicCleanupProtectedPrefixes($root) as $prefix) {
        $prefix = str_replace('\\', '/', $prefix);
        if ($abs === $prefix || str_starts_with($abs, $prefix . '/')) {
            // Allow junk *inside* protected trees only for .DS_Store style names
            if (str_starts_with($abs, $root . '/uploads/') || str_starts_with($abs, $root . '/courses/')) {
                if (in_array(basename($abs), ['.DS_Store', 'Thumbs.db', 'desktop.ini'], true)) {
                    return false;
                }
                return true;
            }
            // vendor / src / includes / config core: fully protected
            if (str_starts_with($abs, $root . '/vendor')
                || str_starts_with($abs, $root . '/src')
                || str_starts_with($abs, $root . '/includes')
                || str_starts_with($abs, $root . '/.git')) {
                return true;
            }
            if ($abs === $root . '/config/db.php'
                || $abs === $root . '/config/env.php'
                || $abs === $root . '/bootstrap.php'
                || $abs === $root . '/composer.json'
                || $abs === $root . '/composer.lock') {
                return true;
            }
        }
    }
    return false;
}

/**
 * Recursively delete a file or directory.
 */
function edubasicFsRemove(string $path): bool
{
    if (!file_exists($path) && !is_link($path)) {
        return true;
    }
    if (is_link($path) || is_file($path)) {
        return @unlink($path);
    }
    if (!is_dir($path)) {
        return false;
    }
    $items = @scandir($path);
    if ($items === false) {
        return false;
    }
    foreach ($items as $item) {
        if ($item === '.' || $item === '..') {
            continue;
        }
        if (!edubasicFsRemove($path . DIRECTORY_SEPARATOR . $item)) {
            return false;
        }
    }
    return @rmdir($path);
}

/**
 * Strip local Valet/XAMPP PHP-FPM block from .htaccess.
 */
function edubasicStripLocalHtaccess(string $root, bool $apply): array
{
    $ht = $root . '/.htaccess';
    if (!is_file($ht)) {
        return ['status' => 'missing', 'path' => $ht];
    }
    $raw = file_get_contents($ht);
    if ($raw === false) {
        return ['status' => 'unreadable', 'path' => $ht];
    }
    if (!str_contains($raw, 'BEGIN EDUBASIC_LOCAL_PHP84')) {
        return ['status' => 'clean', 'path' => $ht];
    }
    $pattern = '/# BEGIN EDUBASIC_LOCAL_PHP84.*?# END EDUBASIC_LOCAL_PHP84\s*(?:# -+\s*)?/s';
    $cleaned = preg_replace($pattern, '', $raw);
    if (!is_string($cleaned) || $cleaned === $raw) {
        return ['status' => 'pattern_miss', 'path' => $ht];
    }
    if ($apply) {
        if (@file_put_contents($ht, $cleaned, LOCK_EX) === false) {
            return ['status' => 'write_failed', 'path' => $ht];
        }
        return ['status' => 'stripped', 'path' => $ht];
    }
    return ['status' => 'would_strip', 'path' => $ht];
}

/**
 * Collect glob junk files under root (shallow + recursive limited).
 *
 * @return list<string> absolute paths
 */
function edubasicFindGlobJunk(string $root): array
{
    $found = [];
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    );
    $iterator->setMaxDepth(12);

    $skipDirs = ['vendor', '.git', 'courses', 'node_modules'];
    foreach ($iterator as $info) {
        /** @var SplFileInfo $info */
        $abs = $info->getPathname();
        $rel = ltrim(str_replace('\\', '/', substr($abs, strlen($root))), '/');
        $parts = explode('/', $rel);
        if (isset($parts[0]) && in_array($parts[0], $skipDirs, true)) {
            continue;
        }
        if (!$info->isFile() && !$info->isLink()) {
            continue;
        }
        $base = $info->getBasename();
        $match = false;
        if ($base === '.DS_Store' || $base === 'Thumbs.db' || $base === 'desktop.ini') {
            $match = true;
        } elseif (str_ends_with($base, '.bak') || str_ends_with($base, '.old') || str_ends_with($base, '.orig')) {
            $match = true;
        } elseif (str_ends_with($base, '~') || str_ends_with($base, '.swp') || str_ends_with($base, '.swo')) {
            $match = true;
        } elseif (str_contains($base, '.pre_secure_')) {
            $match = true;
        }
        if ($match && !edubasicPathIsProtected($abs, $root)) {
            $found[] = $abs;
        }
    }
    return $found;
}

// ── Run ─────────────────────────────────────────────────────────────
echo "EduBasic Hostinger cleanup\n";
echo "Root: {$root}\n";
echo "Mode: " . ($apply ? "APPLY (will delete)" : "DRY-RUN (no deletes)") . "\n\n";

$toRemove = [];

// Exact paths
foreach (edubasicCleanupExactPaths() as $rel) {
    $abs = $root . '/' . str_replace(['\\', '..'], ['/', ''], $rel);
    $real = realpath($abs);
    // realpath fails if missing; still record if exists as link
    if (file_exists($abs) || is_link($abs)) {
        $check = $real !== false ? $real : $abs;
        if (!edubasicPathIsProtected($check, $root)) {
            // Ensure still under root
            $norm = str_replace('\\', '/', $check);
            $rootNorm = str_replace('\\', '/', $root);
            if (str_starts_with($norm, $rootNorm)) {
                $toRemove[$check] = $rel;
            }
        }
    }
}

// Glob junk
foreach (edubasicFindGlobJunk($root) as $abs) {
    $rel = ltrim(str_replace('\\', '/', substr($abs, strlen($root))), '/');
    $toRemove[$abs] = $rel;
}

// Optional: old release zips
if ($aggressive && is_dir($root . '/release')) {
    foreach (glob($root . '/release/*.zip') ?: [] as $zip) {
        if (is_file($zip) && (time() - (int) filemtime($zip)) > 14 * 86400) {
            $toRemove[$zip] = 'release/' . basename($zip) . ' (older than 14 days)';
        }
    }
}

ksort($toRemove);

$removed = 0;
$failed = 0;
$skipped = 0;

if ($toRemove === []) {
    echo "No known leftover files found.\n";
} else {
    echo "Candidates (" . count($toRemove) . "):\n";
    foreach ($toRemove as $abs => $label) {
        $type = is_dir($abs) ? 'dir ' : 'file';
        if (!$apply) {
            echo "  [dry-run] would remove {$type} {$label}\n";
            $skipped++;
            continue;
        }
        if (edubasicFsRemove($abs)) {
            echo "  [removed] {$type} {$label}\n";
            $removed++;
        } else {
            echo "  [FAILED ] {$type} {$label}\n";
            $failed++;
        }
    }
}

echo "\n";

// .htaccess local block
if ($stripHtaccess || !$apply) {
    $ht = edubasicStripLocalHtaccess($root, $apply && $stripHtaccess);
    echo ".htaccess local PHP-FPM block: {$ht['status']}\n";
    if ($ht['status'] === 'would_strip') {
        echo "  (run with --apply to strip EDUBASIC_LOCAL_PHP84 block)\n";
    }
}

echo "\nSummary: removed={$removed} failed={$failed} dry-run-listed={$skipped}\n";

if (!$apply) {
    echo "\nTo apply for real:\n";
    echo "  php scripts/hostinger_cleanup.php --apply\n";
    echo "  php scripts/hostinger_cleanup.php --apply --aggressive   # also old release/*.zip >14d\n";
}

echo "\nNever deleted by this tool: .env, uploads/, courses/, vendor/, src/, includes/, live app code.\n";
exit($failed > 0 ? 2 : 0);
