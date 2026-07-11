<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
if (PHP_SAPI !== 'cli' && !defined('CLI_ACCESS')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit("403 Forbidden: This script is CLI-only.\n");
}

/**
 * Student Flow Schema Verifier
 *
 * Verifies critical tables/columns used by:
 * - enrollment
 * - progress dashboard
 * - assessments list/take flow
 *
 * Usage:
 *   php scripts/security/verify_student_schema.php
 */

require_once __DIR__ . '/../../config/db.php';

function logLine($level, $message)
{
    echo '[' . $level . '] ' . $message . PHP_EOL;
}

function tableColumns(PDO $db, $tableName)
{
    $stmt = $db->prepare("
        SELECT COLUMN_NAME
        FROM INFORMATION_SCHEMA.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE()
          AND TABLE_NAME = ?
    ");
    $stmt->execute([$tableName]);
    return array_column($stmt->fetchAll(PDO::FETCH_ASSOC), 'COLUMN_NAME');
}

try {
    $db = getDB();

    $required = [
        'enrollments' => ['id', 'student_id', 'course_id', 'completion_status', 'progress_percentage', 'last_accessed'],
        'progress' => ['id', 'enrollment_id', 'student_id', 'course_id', 'status', 'updated_at'],
        'student_assessment_attempts' => ['id', 'user_id', 'assessment_id', 'score'],
        'assessment_options' => ['id', 'assessment_question_id', 'is_correct'],
        'assessment_questions' => ['id', 'assessment_id', 'question_type', 'points']
    ];

    $hasError = false;

    foreach ($required as $table => $columns) {
        $existing = tableColumns($db, $table);
        if (empty($existing)) {
            logLine('ERROR', "Table missing: {$table}");
            $hasError = true;
            continue;
        }

        $missingCols = array_values(array_diff($columns, $existing));
        if (!empty($missingCols)) {
            logLine('ERROR', "Missing columns in {$table}: " . implode(', ', $missingCols));
            $hasError = true;
        } else {
            logLine('OK', "Schema verified for table {$table}");
        }
    }

    // Sanity check for duplicate enrollments
    $dupStmt = $db->query("
        SELECT COUNT(*) AS duplicate_groups
        FROM (
            SELECT student_id, course_id
            FROM enrollments
            GROUP BY student_id, course_id
            HAVING COUNT(*) > 1
        ) t
    ");
    $duplicateGroups = (int) $dupStmt->fetchColumn();
    if ($duplicateGroups > 0) {
        logLine('ERROR', "Duplicate enrollment groups detected: {$duplicateGroups}");
        $hasError = true;
    } else {
        logLine('OK', 'No duplicate enrollment groups detected');
    }

    if ($hasError) {
        logLine('FAIL', 'Student flow schema verification failed');
        exit(1);
    }

    logLine('PASS', 'Student flow schema verification passed');
    exit(0);
} catch (Exception $e) {
    logLine('ERROR', $e->getMessage());
    exit(1);
}

