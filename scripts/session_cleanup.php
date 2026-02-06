<?php
/**
 * Session Cleanup Script
 * Cleans up expired sessions and temporary files
 */

if (!defined('CLI_ACCESS') && php_sapi_name() !== 'cli') {
    die('This script can only be run from command line or with CLI_ACCESS defined');
}

define('CLI_ACCESS', true);

require_once '../config/env.php';
require_once '../includes/session_manager.php';
require_once '../includes/hostinger_compatibility.php';

/**
 * Session Cleanup Manager
 */
class SessionCleanupManager {
    private $db;
    private $sessionDir;

    public function __construct() {
        $this->db = getOptimizedDBConnection();

        // Get session save path
        $this->sessionDir = session_save_path();
        if (!$this->sessionDir) {
            $this->sessionDir = sys_get_temp_dir();
        }
    }

    /**
     * Clean expired database sessions
     */
    public function cleanExpiredDatabaseSessions($maxAge = 86400) { // 24 hours
        try {
            $stmt = $this->db->prepare("
                DELETE FROM sessions
                WHERE last_activity < DATE_SUB(NOW(), INTERVAL ? SECOND)
            ");
            $stmt->execute([$maxAge]);
            $deleted = $stmt->rowCount();

            echo "Cleaned $deleted expired database sessions\n";
            return $deleted;

        } catch (Exception $e) {
            echo "Error cleaning database sessions: " . $e->getMessage() . "\n";
            return 0;
        }
    }

    /**
     * Clean expired file-based sessions
     */
    public function cleanExpiredFileSessions($maxAge = 86400) {
        if (!is_dir($this->sessionDir)) {
            echo "Session directory not found: {$this->sessionDir}\n";
            return 0;
        }

        $files = glob($this->sessionDir . '/sess_*');
        $deleted = 0;

        foreach ($files as $file) {
            if (is_file($file)) {
                $fileAge = time() - filemtime($file);

                if ($fileAge > $maxAge) {
                    if (unlink($file)) {
                        $deleted++;
                    } else {
                        echo "Failed to delete session file: $file\n";
                    }
                }
            }
        }

        echo "Cleaned $deleted expired file-based sessions\n";
        return $deleted;
    }

    /**
     * Clean orphaned sessions (sessions without users)
     */
    public function cleanOrphanedSessions() {
        try {
            $stmt = $this->db->prepare("
                DELETE s FROM sessions s
                LEFT JOIN users u ON s.user_id = u.id
                WHERE s.user_id IS NOT NULL AND u.id IS NULL
            ");
            $stmt->execute();
            $deleted = $stmt->rowCount();

            echo "Cleaned $deleted orphaned sessions\n";
            return $deleted;

        } catch (Exception $e) {
            echo "Error cleaning orphaned sessions: " . $e->getMessage() . "\n";
            return 0;
        }
    }

    /**
     * Clean old audit logs
     */
    public function cleanOldAuditLogs($daysOld = 90) {
        try {
            require_once '../includes/audit_log.php';
            $deleted = AuditLog::cleanOldLogs($daysOld);
            echo "Cleaned $deleted old audit log entries\n";
            return $deleted;
        } catch (Exception $e) {
            echo "Error cleaning audit logs: " . $e->getMessage() . "\n";
            return 0;
        }
    }

    /**
     * Clean expired notifications
     */
    public function cleanExpiredNotifications() {
        try {
            require_once '../includes/notifications.php';
            $deleted = NotificationManager::cleanExpired();
            echo "Cleaned $deleted expired notifications\n";
            return $deleted;
        } catch (Exception $e) {
            echo "Error cleaning notifications: " . $e->getMessage() . "\n";
            return 0;
        }
    }

    /**
     * Clean temporary files
     */
    public function cleanTempFiles($maxAge = 3600) { // 1 hour
        $tempDirs = [
            sys_get_temp_dir(),
            __DIR__ . '/../uploads/temp',
            __DIR__ . '/../backups/temp'
        ];

        $deleted = 0;

        foreach ($tempDirs as $tempDir) {
            if (is_dir($tempDir)) {
                $files = glob($tempDir . '/*');
                foreach ($files as $file) {
                    if (is_file($file)) {
                        $fileAge = time() - filemtime($file);
                        if ($fileAge > $maxAge) {
                            if (unlink($file)) {
                                $deleted++;
                            }
                        }
                    }
                }
            }
        }

        echo "Cleaned $deleted temporary files\n";
        return $deleted;
    }

    /**
     * Get session statistics
     */
    public function getSessionStats() {
        $stats = [];

        try {
            // Database sessions
            $stmt = $this->db->query("SELECT COUNT(*) as count FROM sessions");
            $stats['database_sessions'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

            // Active sessions (last activity within 1 hour)
            $stmt = $this->db->query("SELECT COUNT(*) as count FROM sessions WHERE last_activity > DATE_SUB(NOW(), INTERVAL 1 HOUR)");
            $stats['active_sessions'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

            // Old sessions (older than 24 hours)
            $stmt = $this->db->query("SELECT COUNT(*) as count FROM sessions WHERE last_activity < DATE_SUB(NOW(), INTERVAL 24 HOUR)");
            $stats['old_sessions'] = $stmt->fetch(PDO::FETCH_ASSOC)['count'];

        } catch (Exception $e) {
            $stats['error'] = $e->getMessage();
        }

        // File-based sessions
        if (is_dir($this->sessionDir)) {
            $files = glob($this->sessionDir . '/sess_*');
            $stats['file_sessions'] = count($files);

            $oldFiles = 0;
            foreach ($files as $file) {
                if (is_file($file)) {
                    $fileAge = time() - filemtime($file);
                    if ($fileAge > 86400) { // 24 hours
                        $oldFiles++;
                    }
                }
            }
            $stats['old_file_sessions'] = $oldFiles;
        } else {
            $stats['file_sessions'] = 0;
            $stats['old_file_sessions'] = 0;
        }

        return $stats;
    }

    /**
     * Run full cleanup
     */
    public function runFullCleanup() {
        echo "Starting session cleanup process...\n";
        echo "Time: " . date('Y-m-d H:i:s') . "\n\n";

        $totalDeleted = 0;

        // Show stats before cleanup
        echo "Session statistics before cleanup:\n";
        $stats = $this->getSessionStats();
        foreach ($stats as $key => $value) {
            echo "  $key: $value\n";
        }
        echo "\n";

        // Clean database sessions
        $totalDeleted += $this->cleanExpiredDatabaseSessions(86400); // 24 hours
        $totalDeleted += $this->cleanOrphanedSessions();

        // Clean file-based sessions
        $totalDeleted += $this->cleanExpiredFileSessions(86400); // 24 hours

        // Clean audit logs
        $totalDeleted += $this->cleanOldAuditLogs(90); // 90 days

        // Clean notifications
        $totalDeleted += $this->cleanExpiredNotifications();

        // Clean temp files
        $totalDeleted += $this->cleanTempFiles(3600); // 1 hour

        echo "\nCleanup completed!\n";
        echo "Total items cleaned: $totalDeleted\n";

        // Show stats after cleanup
        echo "\nSession statistics after cleanup:\n";
        $stats = $this->getSessionStats();
        foreach ($stats as $key => $value) {
            echo "  $key: $value\n";
        }

        return $totalDeleted;
    }
}

/**
 * Main cleanup function
 */
function runSessionCleanup() {
    $cleanup = new SessionCleanupManager();
    return $cleanup->runFullCleanup();
}

/**
 * Show session statistics
 */
function showSessionStats() {
    $cleanup = new SessionCleanupManager();
    $stats = $cleanup->getSessionStats();

    echo "Session Statistics:\n";
    echo str_repeat('-', 40) . "\n";
    foreach ($stats as $key => $value) {
        printf("%-25s %s\n", ucwords(str_replace('_', ' ', $key)) . ':', $value);
    }
}

// Command line interface
if (php_sapi_name() === 'cli') {
    $command = $argv[1] ?? 'cleanup';

    switch ($command) {
        case 'cleanup':
            runSessionCleanup();
            break;

        case 'stats':
            showSessionStats();
            break;

        case 'full':
            runSessionCleanup();
            echo "\n";
            showSessionStats();
            break;

        default:
            echo "Usage: php session_cleanup.php [cleanup|stats|full]\n";
            echo "  cleanup - Run cleanup process\n";
            echo "  stats   - Show session statistics\n";
            echo "  full    - Run cleanup and show statistics\n";
    }
}
?>
