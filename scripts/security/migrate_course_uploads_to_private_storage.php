<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
declare(strict_types=1);

/**
 * Move legacy course uploads from the public /uploads tree into private
 * storage. Safe to re-run.
 *
 * Usage:
 *   php scripts/security/migrate_course_uploads_to_private_storage.php
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit("This script can only be run from the command line.\n");
}

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/private_uploads.php';

$db = getDB();
if (!$db) {
    fwrite(STDERR, "Database connection unavailable.\n");
    exit(1);
}

$stmt = $db->query("
    SELECT id, course_id, file_path, original_name, COALESCE(file_type, 'uploaded') AS file_type
    FROM course_files
    WHERE file_path IS NOT NULL AND file_path <> ''
");

$files = $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];

$moved = 0;
$alreadyPrivate = 0;
$missing = 0;
$skipped = 0;
$errors = 0;

foreach ($files as $file) {
    if (($file['file_type'] ?? 'uploaded') === 'external_link') {
        $skipped++;
        continue;
    }

    $resolution = resolveCourseUploadStoragePath((string) ($file['file_path'] ?? ''));
    $relativePath = (string) ($resolution['relative_path'] ?? '');
    $legacyPath = (string) ($resolution['legacy_path'] ?? '');
    $privatePath = (string) ($resolution['private_path'] ?? '');

    if ($relativePath === '' || $legacyPath === '' || $privatePath === '') {
        $errors++;
        fwrite(STDERR, "Invalid stored upload path for course_files.id={$file['id']}\n");
        continue;
    }

    if (($resolution['source'] ?? null) === 'private') {
        $alreadyPrivate++;
        continue;
    }

    if (($resolution['source'] ?? null) !== 'legacy' || !is_file($legacyPath)) {
        $missing++;
        echo "Missing legacy file for course_files.id={$file['id']} path={$relativePath}\n";
        continue;
    }

    $privateDir = dirname($privatePath);
    if (!is_dir($privateDir) && !@mkdir($privateDir, 0700, true)) {
        $errors++;
        fwrite(STDERR, "Failed to create private directory for {$relativePath}\n");
        continue;
    }

    if (@rename($legacyPath, $privatePath) || (@copy($legacyPath, $privatePath) && @unlink($legacyPath))) {
        @chmod($privatePath, 0600);
        $moved++;
        echo "Moved course_files.id={$file['id']} -> {$relativePath}\n";
        continue;
    }

    $errors++;
    fwrite(STDERR, "Failed to move {$relativePath}\n");
}

echo "\nSummary\n";
echo "Moved: {$moved}\n";
echo "Already private: {$alreadyPrivate}\n";
echo "Missing: {$missing}\n";
echo "Skipped: {$skipped}\n";
echo "Errors: {$errors}\n";

exit($errors > 0 ? 1 : 0);

