<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
if (PHP_SAPI !== 'cli' && !defined('CLI_ACCESS')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit("403 Forbidden: This script is CLI-only.\n");
}

/**
 * Enrollment Integrity Hardening
 *
 * Purpose:
 * 1) Ensure no duplicate (student_id, course_id) enrollment rows exist.
 * 2) Add a unique index for (student_id, course_id) when safe.
 *
 * Usage:
 *   php scripts/security/harden_enrollment_integrity.php
 */

require_once __DIR__ . '/../../config/db.php';

function out($message)
{
    echo $message . PHP_EOL;
}

try {
    $db = getDB();
    out('[INFO] Connected to database');

    // 1) Detect duplicates first. Do not auto-delete to avoid accidental data loss.
    $dupStmt = $db->query("
        SELECT student_id, course_id, COUNT(*) AS dup_count
        FROM enrollments
        GROUP BY student_id, course_id
        HAVING COUNT(*) > 1
        ORDER BY dup_count DESC, student_id ASC, course_id ASC
    ");
    $duplicates = $dupStmt->fetchAll(PDO::FETCH_ASSOC);

    if (!empty($duplicates)) {
        out('[ERROR] Duplicate enrollment rows found. Unique index was NOT added.');
        foreach ($duplicates as $row) {
            out(
                sprintf(
                    '  student_id=%d course_id=%d duplicates=%d',
                    (int) $row['student_id'],
                    (int) $row['course_id'],
                    (int) $row['dup_count']
                )
            );
        }
        out('[ACTION] Clean duplicates first, then re-run this script.');
        exit(1);
    }

    out('[OK] No duplicate enrollments found');

    // 2) Check if a unique index already exists for (student_id, course_id).
    $idxStmt = $db->query("SHOW INDEX FROM enrollments");
    $indexes = $idxStmt->fetchAll(PDO::FETCH_ASSOC);

    $uniqueCompositeExists = false;
    $indexColumns = [];

    foreach ($indexes as $idx) {
        $keyName = (string) ($idx['Key_name'] ?? '');
        $nonUnique = (int) ($idx['Non_unique'] ?? 1);
        $seq = (int) ($idx['Seq_in_index'] ?? 0);
        $col = (string) ($idx['Column_name'] ?? '');

        if (!isset($indexColumns[$keyName])) {
            $indexColumns[$keyName] = ['non_unique' => $nonUnique, 'cols' => []];
        }

        $indexColumns[$keyName]['non_unique'] = $nonUnique;
        $indexColumns[$keyName]['cols'][$seq] = $col;
    }

    foreach ($indexColumns as $keyName => $meta) {
        ksort($meta['cols']);
        $cols = array_values($meta['cols']);
        if ($meta['non_unique'] === 0 && $cols === ['student_id', 'course_id']) {
            $uniqueCompositeExists = true;
            out('[OK] Unique index already exists: ' . $keyName);
            break;
        }
    }

    if (!$uniqueCompositeExists) {
        out('[INFO] Adding unique index ux_enrollments_student_course...');
        $db->exec("ALTER TABLE enrollments ADD UNIQUE KEY ux_enrollments_student_course (student_id, course_id)");
        out('[OK] Added unique index ux_enrollments_student_course');
    }

    out('[DONE] Enrollment integrity hardening completed successfully');
    exit(0);
} catch (Exception $e) {
    out('[ERROR] ' . $e->getMessage());
    exit(1);
}

