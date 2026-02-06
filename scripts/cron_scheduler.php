<?php
/**
 * Cron Job Scheduler
 * Manages and executes scheduled tasks
 */

if (!defined('CLI_ACCESS') && php_sapi_name() !== 'cli') {
    die('This script can only be run from command line or with CLI_ACCESS defined');
}

define('CLI_ACCESS', true);

require_once '../config/env.php';
require_once '../includes/hostinger_compatibility.php';

/**
 * Cron Job Manager
 */
class CronJobManager {
    private $db;

    public function __construct() {
        $this->db = getOptimizedDBConnection();
    }

    /**
     * Get all active cron jobs
     */
    public function getActiveJobs() {
        try {
            $stmt = $this->db->prepare("
                SELECT * FROM cron_jobs
                WHERE enabled = 1
                ORDER BY name
            ");
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            echo "Error getting active jobs: " . $e->getMessage() . "\n";
            return [];
        }
    }

    /**
     * Check if job should run based on schedule
     */
    public function shouldRun($schedule) {
        // Simple schedule parser (supports basic cron format)
        $parts = explode(' ', $schedule);

        if (count($parts) !== 5) {
            echo "Invalid schedule format: $schedule\n";
            return false;
        }

        list($minute, $hour, $day, $month, $weekday) = $parts;

        $now = getdate();
        $currentMinute = $now['minutes'];
        $currentHour = $now['hours'];
        $currentDay = $now['mday'];
        $currentMonth = $now['mon'];
        $currentWeekday = $now['wday'];

        // Check minute
        if (!$this->matchesCronPart($minute, $currentMinute, 0, 59)) return false;

        // Check hour
        if (!$this->matchesCronPart($hour, $currentHour, 0, 23)) return false;

        // Check day
        if (!$this->matchesCronPart($day, $currentDay, 1, 31)) return false;

        // Check month
        if (!$this->matchesCronPart($month, $currentMonth, 1, 12)) return false;

        // Check weekday
        if (!$this->matchesCronPart($weekday, $currentWeekday, 0, 6)) return false;

        return true;
    }

    /**
     * Check if a cron part matches current value
     */
    private function matchesCronPart($cronPart, $currentValue, $min, $max) {
        if ($cronPart === '*') return true;
        if (is_numeric($cronPart)) return (int)$cronPart === $currentValue;

        // Handle ranges like 1-5
        if (strpos($cronPart, '-') !== false) {
            list($start, $end) = explode('-', $cronPart);
            return $currentValue >= (int)$start && $currentValue <= (int)$end;
        }

        // Handle comma-separated values like 1,3,5
        if (strpos($cronPart, ',') !== false) {
            $values = explode(',', $cronPart);
            return in_array($currentValue, array_map('intval', $values));
        }

        // Handle step values like */5
        if (strpos($cronPart, '/') !== false) {
            list($base, $step) = explode('/', $cronPart);
            if ($base === '*') {
                return $currentValue % (int)$step === 0;
            }
        }

        return false;
    }

    /**
     * Execute a cron job
     */
    public function executeJob($job) {
        $jobId = $job['id'];
        $command = $job['command'];

        echo "Executing job: {$job['name']}\n";
        echo "Command: $command\n";

        // Log job start
        $logId = $this->logJobExecution($jobId, 'running');

        $startTime = microtime(true);

        try {
            // Execute the command
            $output = [];
            $returnCode = 0;

            if (function_exists('exec')) {
                exec($command . ' 2>&1', $output, $returnCode);
            } else {
                // Fallback for systems without exec
                echo "Warning: exec() function not available\n";
                $output = ['Command execution not supported'];
                $returnCode = 1;
            }

            $endTime = microtime(true);
            $executionTime = round($endTime - $startTime, 2);

            $status = $returnCode === 0 ? 'success' : 'failed';
            $outputText = implode("\n", $output);

            // Log job completion
            $this->updateJobLog($logId, $status, "Execution time: {$executionTime}s\n\n" . $outputText);

            echo "Job completed with status: $status\n";
            echo "Execution time: {$executionTime}s\n";

            if (!empty($outputText)) {
                echo "Output:\n$outputText\n";
            }

            return $status === 'success';

        } catch (Exception $e) {
            $this->updateJobLog($logId, 'failed', $e->getMessage());
            echo "Job failed: " . $e->getMessage() . "\n";
            return false;
        }
    }

    /**
     * Log job execution start
     */
    private function logJobExecution($jobId, $status) {
        try {
            $stmt = $this->db->prepare("
                INSERT INTO cron_job_logs (job_id, status, executed_at)
                VALUES (?, ?, NOW())
            ");
            $stmt->execute([$jobId, $status]);
            return $this->db->lastInsertId();
        } catch (Exception $e) {
            echo "Error logging job execution: " . $e->getMessage() . "\n";
            return null;
        }
    }

    /**
     * Update job log with results
     */
    private function updateJobLog($logId, $status, $message) {
        try {
            $stmt = $this->db->prepare("
                UPDATE cron_job_logs
                SET status = ?, message = ?
                WHERE id = ?
            ");
            $stmt->execute([$status, $message, $logId]);
        } catch (Exception $e) {
            echo "Error updating job log: " . $e->getMessage() . "\n";
        }
    }

    /**
     * Get job execution history
     */
    public function getJobHistory($jobId, $limit = 10) {
        try {
            $stmt = $this->db->prepare("
                SELECT * FROM cron_job_logs
                WHERE job_id = ?
                ORDER BY executed_at DESC
                LIMIT ?
            ");
            $stmt->execute([$jobId, $limit]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            echo "Error getting job history: " . $e->getMessage() . "\n";
            return [];
        }
    }

    /**
     * Clean old job logs
     */
    public function cleanOldLogs($daysOld = 30) {
        try {
            $stmt = $this->db->prepare("
                DELETE FROM cron_job_logs
                WHERE executed_at < DATE_SUB(NOW(), INTERVAL ? DAY)
            ");
            $stmt->execute([$daysOld]);
            $deleted = $stmt->rowCount();
            echo "Cleaned up $deleted old job logs\n";
            return $deleted;
        } catch (Exception $e) {
            echo "Error cleaning job logs: " . $e->getMessage() . "\n";
            return 0;
        }
    }
}

/**
 * Run the cron scheduler
 */
function runCronScheduler() {
    echo "Edu EM Platform Cron Scheduler\n";
    echo "Started at: " . date('Y-m-d H:i:s') . "\n\n";

    $scheduler = new CronJobManager();
    $jobs = $scheduler->getActiveJobs();

    echo "Found " . count($jobs) . " active cron jobs\n\n";

    $executed = 0;
    $successful = 0;

    foreach ($jobs as $job) {
        echo "Checking job: {$job['name']}\n";
        echo "Schedule: {$job['schedule']}\n";

        if ($scheduler->shouldRun($job['schedule'])) {
            echo "→ Job should run now\n";
            $executed++;

            if ($scheduler->executeJob($job)) {
                $successful++;
            }

            echo "\n";
        } else {
            echo "→ Job skipped (not scheduled to run now)\n\n";
        }
    }

    echo "Scheduler completed\n";
    echo "Jobs checked: " . count($jobs) . "\n";
    echo "Jobs executed: $executed\n";
    echo "Jobs successful: $successful\n";

    // Clean old logs
    echo "\nCleaning old job logs...\n";
    $scheduler->cleanOldLogs(30);
}

// Command line interface
if (php_sapi_name() === 'cli') {
    $command = $argv[1] ?? 'run';

    switch ($command) {
        case 'run':
            runCronScheduler();
            break;

        case 'list':
            $scheduler = new CronJobManager();
            $jobs = $scheduler->getActiveJobs();

            echo "Active Cron Jobs:\n";
            echo str_repeat('-', 80) . "\n";
            printf("%-20s %-15s %-30s\n", "Name", "Schedule", "Description");
            echo str_repeat('-', 80) . "\n";

            foreach ($jobs as $job) {
                printf("%-20s %-15s %-30s\n",
                    substr($job['name'], 0, 19),
                    substr($job['schedule'], 0, 14),
                    substr($job['description'], 0, 29)
                );
            }
            break;

        case 'history':
            $jobId = $argv[2] ?? null;
            if (!$jobId) {
                echo "Usage: php cron_scheduler.php history <job_id>\n";
                exit(1);
            }

            $scheduler = new CronJobManager();
            $history = $scheduler->getJobHistory($jobId);

            echo "Job execution history for ID: $jobId\n";
            echo str_repeat('-', 80) . "\n";

            foreach ($history as $log) {
                echo "Date: {$log['executed_at']}\n";
                echo "Status: {$log['status']}\n";
                if ($log['message']) {
                    echo "Message: " . substr($log['message'], 0, 200) . "...\n";
                }
                echo "\n";
            }
            break;

        default:
            echo "Usage: php cron_scheduler.php [run|list|history <job_id>]\n";
            echo "  run    - Execute scheduled jobs\n";
            echo "  list   - List all active cron jobs\n";
            echo "  history <job_id> - Show execution history for a job\n";
    }
}
?>