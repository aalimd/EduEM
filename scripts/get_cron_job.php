<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
if (PHP_SAPI !== 'cli' && !defined('CLI_ACCESS')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit("403 Forbidden: This script is CLI-only.
");
}

/**
 * Get Cron Job Details API
 * Returns details about a specific cron job
 */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/env.php';

checkRole('admin');

// Cron schedule resolution is provided by EduBasic\Support\Cron (PSR-4,
// unit-tested). Kept as thin wrappers for any legacy callers of these names.
if (!function_exists('eduCronNextRunTimestamp')) {
    function eduCronNextRunTimestamp(string $schedule, ?int $from = null): ?int
    {
        return \EduBasic\Support\Cron::nextRunTimestamp($schedule, $from);
    }
}

if (!function_exists('eduCronNextRunString')) {
    function eduCronNextRunString(string $schedule): ?string
    {
        return \EduBasic\Support\Cron::nextRunString($schedule);
    }
}

// Get job ID from POST or GET
$jobId = $_POST['job_id'] ?? $_GET['job_id'] ?? null;

if (!$jobId) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Job ID required']);
    exit;
}

try {
    $db = getDB();

    // Get job details
    $stmt = $db->prepare("
        SELECT * FROM cron_jobs WHERE id = ?
    ");
    $stmt->execute([$jobId]);
    $job = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$job) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Job not found']);
        exit;
    }

    // Get recent execution history
    $stmt = $db->prepare("
        SELECT * FROM cron_job_logs
        WHERE job_id = ?
        ORDER BY executed_at DESC
        LIMIT 10
    ");
    $stmt->execute([$jobId]);
    $history = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Calculate next run time from the cron schedule
    $nextRun = null;
    if (!empty($job['enabled'])) {
        $nextRun = eduCronNextRunString((string) ($job['schedule'] ?? ''));
    }

    $response = [
        'success' => true,
        'job' => $job,
        'history' => $history,
        'next_run' => $nextRun,
        'stats' => [
            'total_runs' => count($history),
            'successful_runs' => count(array_filter($history, function($log) {
                return $log['status'] === 'success';
            })),
            'failed_runs' => count(array_filter($history, function($log) {
                return $log['status'] === 'failed';
            }))
        ]
    ];

    echo json_encode($response);

} catch (Exception $e) {
    error_log("Error getting cron job details: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error']);
}
?>