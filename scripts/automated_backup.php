<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Automated Backup System
 * Creates database and file backups
 */

// Prevent direct access
if (!defined('IN_BACKUP_SCRIPT')) {
    throw new Exception('Direct access not allowed');
}

// Configuration
$scriptDir = dirname(__FILE__);
$baseDir = dirname($scriptDir);

// Load environment
$envPath = $baseDir . '/config/env.php';
if (file_exists($envPath)) {
    require_once $envPath;
} else {
    throw new Exception("Cannot find env.php");
}

// Define constants only if not already defined
if (!defined('BACKUP_DIR')) {
    define('BACKUP_DIR', $baseDir . '/backups');
}
if (!defined('MAX_BACKUPS')) {
    define('MAX_BACKUPS', 7);
}
if (!defined('DB_HOST')) {
    define('DB_HOST', EnvLoader::get('DB_HOST', 'localhost'));
}
if (!defined('DB_USER')) {
    define('DB_USER', EnvLoader::get('DB_USER', 'root'));
}
if (!defined('DB_PASS')) {
    define('DB_PASS', EnvLoader::get('DB_PASS', ''));
}
if (!defined('DB_NAME')) {
    define('DB_NAME', EnvLoader::get('DB_NAME', 'edu_platform_local'));
}

// Create backup directory
if (!file_exists(BACKUP_DIR)) {
    mkdir(BACKUP_DIR, 0755, true);
}

/**
 * Database Backup
 */
function backupDatabase()
{
    $timestamp = date('Y-m-d_H-i-s');
    $backupFile = BACKUP_DIR . "/database_{$timestamp}.sql";

    // Find mysqldump
    $mysqldumpPath = 'mysqldump';
    if (file_exists('/Applications/XAMPP/xamppfiles/bin/mysqldump')) {
        $mysqldumpPath = '/Applications/XAMPP/xamppfiles/bin/mysqldump';
    } elseif (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
        // Only check Windows paths if actually on Windows
        if (file_exists('C:\\xampp\\mysql\\bin\\mysqldump.exe')) {
            $mysqldumpPath = 'C:\\xampp\\mysql\\bin\\mysqldump.exe';
        }
    }

    // Prefer defaults-extra-file so the DB password never appears on the process
    // command line (visible via ps / shell history). Credentials come from .env only.
    $returnCode = 1;
    $output = [];
    $defaultsFile = tempnam(sys_get_temp_dir(), 'edubasic_my_');
    if ($defaultsFile !== false) {
        @chmod($defaultsFile, 0600);
        $cnf = "[client]\n"
            . 'host=' . DB_HOST . "\n"
            . 'user=' . DB_USER . "\n";
        if (!empty(DB_PASS)) {
            $cnf .= 'password=' . str_replace(["\n", "\r"], '', (string) DB_PASS) . "\n";
        }
        if (@file_put_contents($defaultsFile, $cnf) !== false) {
            $command = escapeshellarg($mysqldumpPath)
                . ' --defaults-extra-file=' . escapeshellarg($defaultsFile)
                . ' --single-transaction --quick '
                . escapeshellarg(DB_NAME)
                . ' > ' . escapeshellarg($backupFile) . ' 2>&1';
            exec($command, $output, $returnCode);
        }
        @unlink($defaultsFile);
    }

    // Check result
    if (file_exists($backupFile) && filesize($backupFile) > 0) {
        echo "Database backup created successfully: " . basename($backupFile) . "\n";
        echo "Backup size: " . formatBytes(filesize($backupFile)) . "\n";
        return $backupFile;
    }

    echo "Database backup failed (code: {$returnCode})\n";
    return false;
}

/**
 * File Backup
 */
function backupImportantFiles()
{
    $timestamp = date('Y-m-d_H-i-s');
    $backupFile = BACKUP_DIR . "/files_{$timestamp}.tar.gz";
    $baseDir = dirname(dirname(__FILE__));

    $dirs = [
        $baseDir . '/config',
        $baseDir . '/includes'
    ];

    $tarCommand = "tar -czf " . escapeshellarg($backupFile) . " " . implode(' ', array_map('escapeshellarg', $dirs)) . " 2>&1";
    exec($tarCommand, $output, $returnCode);

    if ($returnCode === 0 && file_exists($backupFile)) {
        echo "File backup created: " . basename($backupFile) . "\n";
        return $backupFile;
    }

    echo "File backup failed\n";
    return false;
}

/**
 * Cleanup old backups
 */
function cleanupOldBackups()
{
    $files = glob(BACKUP_DIR . '/*.{sql,sql.gz,tar.gz}', GLOB_BRACE);
    $filesByDate = [];

    foreach ($files as $file) {
        $date = date('Y-m-d', filemtime($file));
        $filesByDate[$date][] = $file;
    }

    krsort($filesByDate);
    $daysToKeep = array_slice(array_keys($filesByDate), 0, MAX_BACKUPS);
    $filesToKeep = [];

    foreach ($daysToKeep as $date) {
        $filesToKeep = array_merge($filesToKeep, $filesByDate[$date]);
    }

    $deletedCount = 0;
    foreach ($files as $file) {
        if (!in_array($file, $filesToKeep)) {
            if (unlink($file)) {
                $deletedCount++;
            }
        }
    }

    return $deletedCount;
}

/**
 * Format bytes
 */
if (!function_exists('formatBytes')) {
    function formatBytes($bytes, $precision = 2)
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        return round($bytes / pow(1024, $pow), $precision) . ' ' . $units[$pow];
    }
}

/**
 * Main backup process
 */
function runBackup()
{
    echo "Starting backup process...\n";
    // Do not echo host/user/password — credentials stay in .env only.
    echo "Database backup target: configured via .env\n\n";

    $success = true;

    // Database backup
    echo "Creating database backup...\n";
    $dbBackup = backupDatabase();
    if (!$dbBackup) {
        $success = false;
        echo "Database backup FAILED!\n";
    }

    // File backup
    echo "\nCreating file backup...\n";
    $fileBackup = backupImportantFiles();
    if (!$fileBackup) {
        $success = false;
        echo "File backup FAILED!\n";
    }

    // Cleanup
    echo "\nCleaning up old backups...\n";
    $deleted = cleanupOldBackups();
    if ($deleted > 0) {
        echo "Cleaned up {$deleted} old backup files\n";
    }

    echo "\nBackup process completed. Status: " . ($success ? 'SUCCESS' : 'FAILED') . "\n";
    return $success;
}
?>