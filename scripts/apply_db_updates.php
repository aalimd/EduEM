<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Database Update Script
 * Applies database schema updates and migrations
 */

if (!defined('CLI_ACCESS') && PHP_SAPI !== 'cli') {
    die('This script can only be run from command line or with CLI_ACCESS defined');
}

if (!defined('CLI_ACCESS')) {
    define('CLI_ACCESS', true);
}

require_once __DIR__ . '/../config/env.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/hostinger_compatibility.php';
require_once __DIR__ . '/../install/bootstrap_tables.php';

/**
 * Database Update Manager
 */
class DatabaseUpdateManager
{
    private $db;
    private $updateDir;
    private $appliedUpdates = [];
    private $bootstrapVerified = false;

    public function __construct()
    {
        $this->db = function_exists('getDB') ? getDB() : getOptimizedDBConnection();
        $this->updateDir = __DIR__ . '/db_updates';
        $this->ensureUpdateDir();
        $this->loadAppliedUpdates();
    }

    private function ensureUpdateDir()
    {
        if (!is_dir($this->updateDir)) {
            mkdir($this->updateDir, 0755, true);
        }
    }

    private function loadAppliedUpdates()
    {
        try {
            $stmt = $this->db->query("SHOW TABLES LIKE 'db_updates'");
            if ($stmt->rowCount() === 0) {
                $this->createUpdatesTable();
                return;
            }

            $stmt = $this->db->query("SELECT update_file FROM db_updates ORDER BY applied_at");
            $this->appliedUpdates = $stmt->fetchAll(PDO::FETCH_COLUMN);
        } catch (Exception $e) {
            echo "Warning: Could not load applied updates: " . $e->getMessage() . "\n";
        }
    }

    private function createUpdatesTable()
    {
        try {
            $this->db->exec("
                CREATE TABLE db_updates (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    update_file VARCHAR(255) NOT NULL UNIQUE,
                    applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    status ENUM('success', 'failed') DEFAULT 'success',
                    error_message TEXT NULL
                )
            ");
            echo "Created db_updates tracking table\n";
        } catch (Exception $e) {
            echo "Error creating updates table: " . $e->getMessage() . "\n";
        }
    }

    private function recordUpdate($filename, $status, $error = null)
    {
        try {
            $stmt = $this->db->prepare("
                INSERT INTO db_updates (update_file, status, error_message)
                VALUES (?, ?, ?)
                ON DUPLICATE KEY UPDATE
                status = VALUES(status),
                error_message = VALUES(error_message),
                applied_at = CURRENT_TIMESTAMP
            ");
            $stmt->execute([$filename, $status, $error]);
        } catch (Exception $e) {
            echo "Warning: Could not record update: " . $e->getMessage() . "\n";
        }
    }

    private function ensureBootstrapPrerequisites()
    {
        if ($this->bootstrapVerified) {
            return true;
        }

        if (!function_exists('bootstrapTables')) {
            throw new Exception('bootstrapTables() is unavailable.');
        }

        ob_start();
        $success = bootstrapTables();
        $output = trim((string) ob_get_clean());

        if ($output !== '') {
            echo $output . "\n";
        }

        if (!$success) {
            throw new Exception('System table bootstrap failed.');
        }

        $this->bootstrapVerified = true;
        return true;
    }

    /**
     * Get all available update files
     */
    public function getAvailableUpdates()
    {
        $files = glob($this->updateDir . '/*.sql');
        sort($files);
        return array_map('basename', $files);
    }

    /**
     * Check if update has been applied
     */
    public function isUpdateApplied($filename)
    {
        return in_array($filename, $this->appliedUpdates);
    }

    /**
     * Apply a single update file
     */
    public function applyUpdate($filename)
    {
        $filepath = $this->updateDir . '/' . $filename;

        if (!file_exists($filepath)) {
            echo "Update file not found: $filename\n";
            return false;
        }

        if ($this->isUpdateApplied($filename)) {
            echo "Update already applied: $filename\n";
            return true;
        }

        echo "Applying update: $filename\n";

        try {
            $this->ensureBootstrapPrerequisites();
            $sql = file_get_contents($filepath);

            if (empty($sql)) {
                throw new Exception("Update file is empty");
            }

            // MySQL auto-commits many DDL statements, so wrapping update files in
            // transactions causes false failures during commit/rollback handling.
            $statements = array_filter(array_map('trim', explode(';', $sql)));

            foreach ($statements as $statement) {
                if (!empty($statement)) {
                    $this->db->exec($statement);
                }
            }

            $this->recordUpdate($filename, 'success');
            echo "✓ Update applied successfully: $filename\n";
            return true;

        } catch (Exception $e) {
            $this->recordUpdate($filename, 'failed', $e->getMessage());
            echo "✗ Update failed: $filename\n";
            echo "Error: " . $e->getMessage() . "\n";
            return false;
        }
    }

    /**
     * Apply all pending updates
     */
    public function applyAllPendingUpdates()
    {
        $this->ensureBootstrapPrerequisites();
        $availableUpdates = $this->getAvailableUpdates();
        $applied = 0;
        $failed = 0;

        echo "Checking for pending updates...\n";
        echo "Found " . count($availableUpdates) . " update files\n\n";

        foreach ($availableUpdates as $update) {
            if (!$this->isUpdateApplied($update)) {
                if ($this->applyUpdate($update)) {
                    $applied++;
                } else {
                    $failed++;
                }
                echo "\n";
            } else {
                echo "Already applied: $update\n";
            }
        }

        echo "Update process completed\n";
        echo "Applied: $applied\n";
        echo "Failed: $failed\n";

        return ['applied' => $applied, 'failed' => $failed];
    }

    /**
     * Create a new update file template
     */
    public function createUpdateTemplate($name)
    {
        $filename = date('Y-m-d_H-i-s') . '_' . preg_replace('/[^a-zA-Z0-9_-]/', '_', $name) . '.sql';
        $filepath = $this->updateDir . '/' . $filename;

        $template = "-- Database Update: $name
-- Generated on: " . date('Y-m-d H:i:s') . "
-- Description: [Add description here]

-- Add your SQL statements here
-- Example:
-- ALTER TABLE users ADD COLUMN new_field VARCHAR(255) DEFAULT NULL;
-- UPDATE users SET new_field = 'default_value' WHERE new_field IS NULL;

";

        if (file_put_contents($filepath, $template)) {
            echo "Created update template: $filename\n";
            return $filename;
        } else {
            echo "Failed to create update template\n";
            return false;
        }
    }

    /**
     * Show update status
     */
    public function showStatus()
    {
        $available = $this->getAvailableUpdates();
        $applied = $this->appliedUpdates;

        echo "Database Update Status\n";
        echo str_repeat('=', 50) . "\n";

        echo "Available updates: " . count($available) . "\n";
        echo "Applied updates: " . count($applied) . "\n";
        echo "Pending updates: " . (count($available) - count(array_intersect($available, $applied))) . "\n\n";

        if (!empty($available)) {
            echo "Available Updates:\n";
            foreach ($available as $update) {
                $status = in_array($update, $applied) ? '[APPLIED]' : '[PENDING]';
                echo "  $status $update\n";
            }
        } else {
            echo "No update files found in {$this->updateDir}\n";
        }
    }
}

/**
 * Main update function
 */
function runDatabaseUpdates($command = 'apply', $param = null)
{
    $updater = new DatabaseUpdateManager();

    switch ($command) {
        case 'apply':
            return $updater->applyAllPendingUpdates();

        case 'status':
            $updater->showStatus();
            break;

        case 'create':
            if (!$param) {
                echo "Usage: php apply_db_updates.php create \"Update Name\"\n";
                return false;
            }
            $updater->createUpdateTemplate($param);
            break;

        case 'apply-single':
            if (!$param) {
                echo "Usage: php apply_db_updates.php apply-single filename.sql\n";
                return false;
            }
            return $updater->applyUpdate($param);

        default:
            echo "Usage: php apply_db_updates.php [apply|status|create \"name\"|apply-single filename.sql]\n";
            echo "  apply          - Apply all pending updates\n";
            echo "  status         - Show update status\n";
            echo "  create \"name\"   - Create a new update template\n";
            echo "  apply-single file - Apply a specific update file\n";
            return false;
    }

    return true;
}

// Command line interface
if (PHP_SAPI === 'cli') {
    $command = $argv[1] ?? 'apply';
    $param = $argv[2] ?? null;

    runDatabaseUpdates($command, $param);
}
?>
