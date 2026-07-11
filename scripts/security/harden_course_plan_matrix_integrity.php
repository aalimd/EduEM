<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
if (PHP_SAPI !== 'cli') {
    fwrite(STDERR, "This script must be run from the command line.\n");
    exit(1);
}

require_once __DIR__ . '/../../bootstrap.php';

$db = getDB();
if ($db === null) {
    fwrite(STDERR, "Database connection is unavailable.\n");
    exit(1);
}

function fetchSingleValue(PDO $db, $sql)
{
    $stmt = $db->query($sql);
    return $stmt ? $stmt->fetchColumn() : null;
}

try {
    $db->beginTransaction();

    $before = [
        'free_course_rows' => (int) fetchSingleValue(
            $db,
            "SELECT COUNT(*) FROM course_subscription_permissions csp
             INNER JOIN courses c ON c.id = csp.course_id
             WHERE c.is_free = 1 OR COALESCE(c.subscription_level, '') = 'free'"
        ),
        'inherit_rows' => (int) fetchSingleValue(
            $db,
            "SELECT COUNT(*) FROM course_subscription_permissions WHERE access_type = 'inherit'"
        ),
        'duplicate_pairs' => (int) fetchSingleValue(
            $db,
            "SELECT COUNT(*) FROM (
                SELECT plan_id, course_id
                FROM course_subscription_permissions
                GROUP BY plan_id, course_id
                HAVING COUNT(*) > 1
            ) AS duplicate_pairs"
        )
    ];

    $db->exec(
        "DELETE csp FROM course_subscription_permissions csp
         INNER JOIN courses c ON c.id = csp.course_id
         WHERE c.is_free = 1 OR COALESCE(c.subscription_level, '') = 'free'"
    );

    $db->exec("DELETE FROM course_subscription_permissions WHERE access_type = 'inherit'");

    $duplicatesStmt = $db->query(
        "SELECT plan_id, course_id
         FROM course_subscription_permissions
         GROUP BY plan_id, course_id
         HAVING COUNT(*) > 1"
    );

    if ($duplicatesStmt) {
        $duplicatePairs = $duplicatesStmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($duplicatePairs as $pair) {
            $detailStmt = $db->prepare(
                "SELECT id, access_type, permission_level, permission_type
                 FROM course_subscription_permissions
                 WHERE plan_id = ? AND course_id = ?
                 ORDER BY
                     CASE access_type
                         WHEN 'deny' THEN 3
                         WHEN 'allow' THEN 2
                         ELSE 1
                     END DESC,
                     id ASC"
            );
            $detailStmt->execute([(int) $pair['plan_id'], (int) $pair['course_id']]);
            $rows = $detailStmt->fetchAll(PDO::FETCH_ASSOC);
            if (count($rows) <= 1) {
                continue;
            }

            $keeper = $rows[0];
            $updateStmt = $db->prepare(
                "UPDATE course_subscription_permissions
                 SET access_type = ?, permission_level = ?, permission_type = ?
                 WHERE id = ?"
            );
            $updateStmt->execute([
                $keeper['access_type'],
                $keeper['permission_level'],
                $keeper['permission_type'],
                (int) $keeper['id']
            ]);

            $deleteStmt = $db->prepare(
                "DELETE FROM course_subscription_permissions
                 WHERE plan_id = ? AND course_id = ? AND id <> ?"
            );
            $deleteStmt->execute([
                (int) $pair['plan_id'],
                (int) $pair['course_id'],
                (int) $keeper['id']
            ]);
        }
    }

    $db->commit();

    $indexStmt = $db->query("SHOW INDEX FROM course_subscription_permissions WHERE Key_name = 'uniq_plan_course'");
    $hasUniqueIndex = $indexStmt && $indexStmt->fetch(PDO::FETCH_ASSOC);
    if (!$hasUniqueIndex) {
        $db->exec("ALTER TABLE course_subscription_permissions ADD UNIQUE KEY uniq_plan_course (plan_id, course_id)");
    }

    $after = [
        'free_course_rows' => (int) fetchSingleValue(
            $db,
            "SELECT COUNT(*) FROM course_subscription_permissions csp
             INNER JOIN courses c ON c.id = csp.course_id
             WHERE c.is_free = 1 OR COALESCE(c.subscription_level, '') = 'free'"
        ),
        'inherit_rows' => (int) fetchSingleValue(
            $db,
            "SELECT COUNT(*) FROM course_subscription_permissions WHERE access_type = 'inherit'"
        ),
        'duplicate_pairs' => (int) fetchSingleValue(
            $db,
            "SELECT COUNT(*) FROM (
                SELECT plan_id, course_id
                FROM course_subscription_permissions
                GROUP BY plan_id, course_id
                HAVING COUNT(*) > 1
            ) AS duplicate_pairs"
        ),
        'unique_index_present' => (int) (fetchSingleValue(
            $db,
            "SELECT COUNT(*) FROM information_schema.statistics
             WHERE table_schema = DATABASE()
               AND table_name = 'course_subscription_permissions'
               AND index_name = 'uniq_plan_course'"
        ) > 0)
    ];

    echo json_encode([
        'success' => true,
        'before' => $before,
        'after' => $after
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . PHP_EOL;
    exit(0);
} catch (Throwable $e) {
    if ($db instanceof PDO && $db->inTransaction()) {
        $db->rollBack();
    }
    fwrite(STDERR, "Failed to harden course-plan matrix integrity: " . $e->getMessage() . PHP_EOL);
    exit(1);
}
