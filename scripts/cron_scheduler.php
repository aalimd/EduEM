<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Cron Job Scheduler
 * Manages and executes scheduled tasks
 */

if (!defined('CLI_ACCESS') && PHP_SAPI !== 'cli') {
    die('This script can only be run from command line or with CLI_ACCESS defined');
}

if (!defined('CLI_ACCESS')) {
    define('CLI_ACCESS', true);
}

require_once __DIR__ . '/../config/db.php';

/**
 * Cron Job Manager
 */
class CronJobManager {
    private $db;

    public function __construct() {
        $this->db = getDB();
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
        if (str_contains($cronPart, '-')) {
            list($start, $end) = explode('-', $cronPart);
            return $currentValue >= (int)$start && $currentValue <= (int)$end;
        }

        // Handle comma-separated values like 1,3,5
        if (str_contains($cronPart, ',')) {
            $values = explode(',', $cronPart);
            return in_array($currentValue, array_map('intval', $values));
        }

        // Handle step values like */5
        if (str_contains($cronPart, '/')) {
            list($base, $step) = explode('/', $cronPart);
            if ($base === '*') {
                return $currentValue % (int)$step === 0;
            }
        }

        return false;
    }

    /**
     * Allow only local PHP scripts under scripts/ (defense-in-depth against DB-stored command abuse).
     */
    private function isAllowedCronCommand($command) {
        $command = trim((string) $command);
        if ($command === '' || strlen($command) > 1024) {
            return false;
        }
        // Reject shell metacharacters that enable chaining / injection.
        if (preg_match('/[;&|`$()<>\\\\\n\r]/', $command)) {
            return false;
        }

        // Expected forms:
        //   php /abs/path/scripts/foo.php
        //   php scripts/foo.php
        //   /usr/bin/php scripts/session_cleanup.php
        if (!preg_match('/^(?:[A-Za-z0-9_\\/.+-]*php(?:\\d+(?:\\.\\d+)*)?)\\s+(.+\\.php)$/', $command, $m)) {
            return false;
        }

        $scriptArg = trim($m[1], " \t\"'");
        $scriptsRoot = realpath(__DIR__);
        if ($scriptsRoot === false) {
            return false;
        }

        $candidate = $scriptArg;
        if ($scriptArg[0] !== '/' && !preg_match('/^[A-Za-z]:[\\\\\\/]/', $scriptArg)) {
            $candidate = $scriptsRoot . DIRECTORY_SEPARATOR . ltrim(str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $scriptArg), DIRECTORY_SEPARATOR);
            // Also allow project-relative "scripts/..."
            if (!is_file($candidate) && strpos($scriptArg, 'scripts/') === 0) {
                $candidate = dirname($scriptsRoot) . DIRECTORY_SEPARATOR . str_replace(['/', '\\'], DIRECTORY_SEPARATOR, $scriptArg);
            }
        }

        $resolved = realpath($candidate);
        if ($resolved === false || !is_file($resolved)) {
            return false;
        }

        $scriptsRootPrefix = $scriptsRoot . DIRECTORY_SEPARATOR;
        if (strpos($resolved, $scriptsRootPrefix) !== 0 && $resolved !== $scriptsRoot) {
            return false;
        }

        return true;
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

            if (!$this->isAllowedCronCommand($command)) {
                echo "Error: command rejected by allowlist (only php scripts under scripts/ are permitted)\n";
                $output = ['Command rejected by security allowlist'];
                $returnCode = 1;
            } elseif (function_exists('exec')) {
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
    echo "EM Edu Platform Cron Scheduler\n";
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
if (PHP_SAPI === 'cli') {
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
