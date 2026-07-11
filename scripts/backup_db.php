<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
if (PHP_SAPI !== 'cli' && !defined('CLI_ACCESS')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit("403 Forbidden: This script is CLI-only.
");
}

/**
 * Database backup script for Hostinger cron jobs
 * This script should be run via cron job for automated backups
 * 
 * ⚠️ IMPORTANT: Database credentials must be set in .env file
 * ⚠️ Never hardcode credentials in this file
 */

// Load environment configuration
require_once __DIR__ . '/../config/env.php';
require_once __DIR__ . '/../config/db.php';

// Use database constants from db.php (which reads from .env)
// These are already defined by db.php, but we'll use them directly
if (!defined('DB_HOST') || !defined('DB_USER') || !defined('DB_NAME')) {
    error_log("Backup script error: Database configuration not found. Please set DB_HOST, DB_USER, DB_PASS, and DB_NAME in .env file.");
    die("Database configuration error. Please set database credentials in .env file.\n");
}

// Password from config/db.php constants (loaded from .env / LOCAL_* / HOSTINGER_* only).
// Prefer DB_PASS constant so local/production env mapping stays consistent.
$db_pass = defined('DB_PASS') ? DB_PASS : EnvLoader::get('DB_PASS', EnvLoader::get('LOCAL_DB_PASS', EnvLoader::get('HOSTINGER_DB_PASS', null)));
if ($db_pass === null) {
    error_log('Backup script error: database password not set in .env (DB_PASS / LOCAL_DB_PASS / HOSTINGER_DB_PASS).');
    die("Database password not configured. Please set credentials in .env file.\n");
}

// Backup directory
$backup_dir = __DIR__ . '/../backups';
if (!file_exists($backup_dir)) {
    mkdir($backup_dir, 0755, true);
}

// Create backup filename with timestamp
$timestamp = date('Y-m-d_H-i-s');
$backup_file = $backup_dir . '/edu_em_backup_' . $timestamp . '.sql';

try {
    // Prefer mysqldump with a temporary defaults file so the password is not
    // exposed on the process command line (ps / shell history).
    $return_var = 1;
    $output = [];
    $defaultsFile = tempnam(sys_get_temp_dir(), 'edubasic_my_');
    if ($defaultsFile !== false) {
        @chmod($defaultsFile, 0600);
        $cnf = "[client]\n"
            . "host=" . DB_HOST . "\n"
            . "user=" . DB_USER . "\n"
            . "password=" . str_replace(["\n", "\r"], '', (string) $db_pass) . "\n";
        if (@file_put_contents($defaultsFile, $cnf) !== false) {
            $command = "mysqldump --defaults-extra-file=" . escapeshellarg($defaultsFile)
                . " --single-transaction --routines --triggers "
                . escapeshellarg(DB_NAME)
                . " > " . escapeshellarg($backup_file) . " 2>&1";
            exec($command, $output, $return_var);
        }
        @unlink($defaultsFile);
    }

    if ($return_var === 0) {
        // mysqldump succeeded
        file_put_contents($backup_dir . '/last_backup.log', date('Y-m-d H:i:s') . " - Backup successful (mysqldump): " . $backup_file . "\n", FILE_APPEND);
    } else {
        // mysqldump failed, try PHP-only backup
        error_log("mysqldump failed, trying PHP backup method");

        $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4", DB_USER, $db_pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Get all tables
        $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);

        $sql = "-- EM Edu Platform Database Backup\n";
        $sql .= "-- Generated: " . date('Y-m-d H:i:s') . "\n\n";
        $sql .= "SET FOREIGN_KEY_CHECKS = 0;\n\n";

        foreach ($tables as $table) {
            // Only allow safe MySQL identifiers from SHOW TABLES
            if (!preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', (string) $table)) {
                continue;
            }
            $quotedTable = '`' . str_replace('`', '``', $table) . '`';

            // Get table structure
            $stmt = $pdo->query("SHOW CREATE TABLE {$quotedTable}");
            $createTable = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
            if (empty($createTable['Create Table'])) {
                continue;
            }
            $sql .= $createTable['Create Table'] . ";\n\n";

            // Get table data
            $stmt = $pdo->query("SELECT * FROM {$quotedTable}");
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (!empty($rows)) {
                $sql .= "INSERT INTO {$quotedTable} VALUES\n";
                $values = [];
                foreach ($rows as $row) {
                    $rowValues = [];
                    foreach ($row as $value) {
                        $rowValues[] = $pdo->quote($value);
                    }
                    $values[] = "(" . implode(", ", $rowValues) . ")";
                }
                $sql .= implode(",\n", $values) . ";\n\n";
            }
        }

        $sql .= "SET FOREIGN_KEY_CHECKS = 1;\n";

        if (file_put_contents($backup_file, $sql)) {
            file_put_contents($backup_dir . '/last_backup.log', date('Y-m-d H:i:s') . " - Backup successful (PHP method): " . $backup_file . "\n", FILE_APPEND);
        } else {
            throw new Exception("Failed to write backup file");
        }
    }

    // Keep only last 7 backups
    cleanupOldBackups($backup_dir, 7);

} catch (Exception $e) {
    file_put_contents($backup_dir . '/backup_error.log', date('Y-m-d H:i:s') . " - Exception during backup: " . $e->getMessage() . "\n", FILE_APPEND);
}

/**
 * Clean up old backups, keeping only the specified number
 */
function cleanupOldBackups($backup_dir, $keep_count) {
    $files = glob($backup_dir . '/edu_em_backup_*.sql');
    if (count($files) > $keep_count) {
        // Sort by modification time (oldest first)
        usort($files, function($a, $b) {
            return filemtime($a) - filemtime($b);
        });
        
        // Delete oldest files
        $delete_count = count($files) - $keep_count;
        for ($i = 0; $i < $delete_count; $i++) {
            unlink($files[$i]);
        }
    }
}
?>