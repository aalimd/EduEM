<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Backup Management
 * Admin interface for running and managing automated backups
 */

// Enable error display for debugging
// ini_set('display_errors', 1);
// error_reporting(E_ALL);

require_once '../includes/auth.php';
checkRole('admin');
require_once '../includes/csrf.php';
require_once '../includes/audit_log.php';

$pageTitle = 'Backup Management';
require_once '../includes/header.php';

$db = getDB();
$user = getCurrentUser();
$error = '';
$success = '';
$backupOutput = '';

// Handle backup action
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    requireCSRFToken();

    if ($_POST['action'] === 'run_backup') {
        try {
            // Path to backup script
            $backupScriptPath = __DIR__ . '/../scripts/automated_backup.php';

            if (!file_exists($backupScriptPath)) {
                throw new Exception("Backup script not found at: " . $backupScriptPath);
            }

            // Define constant
            if (!defined('IN_BACKUP_SCRIPT')) {
                define('IN_BACKUP_SCRIPT', true);
            }

            // Load the backup script
            require_once $backupScriptPath;

            // Check if function exists
            if (!function_exists('runBackup')) {
                throw new Exception("Backup function 'runBackup' not found in script");
            }

            // Capture output
            ob_start();
            $backupResult = runBackup();
            $backupOutput = ob_get_clean();

            // Check result
            if ($backupResult === false) {
                $error = 'Backup failed. Check output below for details.';
            } elseif (
                str_contains($backupOutput, 'SUCCESS') ||
                str_contains($backupOutput, 'created successfully') ||
                str_contains($backupOutput, 'Database backup created')
            ) {
                $success = 'Backup completed successfully!';
            } else {
                $error = 'Backup completed with warnings. Check output below.';
            }

            // Log the action
            try {
                if (class_exists('AuditLog')) {
                    AuditLog::log('backup', 'created', $user['id'] ?? null, 'backups', null, [
                        'message' => 'Manual backup triggered',
                        'success' => !empty($success)
                    ]);
                }
            } catch (Exception $logError) {
                // Silent fail on audit log
            }

        } catch (Throwable $e) {
            $error = 'Backup failed. Please try again.';
            $backupOutput = "Backup operation failed.\nPlease review server logs for technical details.";
            error_log("Backup error: " . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
        }

    } elseif ($_POST['action'] === 'delete_backup') {
        $filename = $_POST['filename'] ?? '';

        if (empty($filename)) {
            $error = 'No backup file specified.';
        } else {
            // Security: basename only
            $filename = basename($filename);
            if (!preg_match('/^[a-zA-Z0-9_.-]+\.(sql|sql\.gz|tar\.gz)$/', $filename)) {
                $error = 'Invalid backup file.';
                $filename = '';
            }
            $backupPath = __DIR__ . '/../backups/' . $filename;

            // Verify path
            $realPath = realpath($backupPath);
            $backupDirReal = realpath(__DIR__ . '/../backups');

            if ($filename !== '' && $realPath && $backupDirReal && strncmp($realPath, $backupDirReal . DIRECTORY_SEPARATOR, strlen($backupDirReal) + 1) === 0) {
                if (unlink($realPath)) {
                    $success = 'Backup deleted successfully.';

                    // Log deletion
                    try {
                        if (class_exists('AuditLog')) {
                            AuditLog::log('backup', 'deleted', $user['id'] ?? null, 'backups', null, [
                                'filename' => $filename
                            ]);
                        }
                    } catch (Exception $e) {
                        // Silent fail
                    }
                } else {
                    $error = 'Failed to delete backup file.';
                }
            } else {
                $error = 'Invalid backup file.';
            }
        }
    }
}

// Get existing backups
$backupDir = __DIR__ . '/../backups';
$backups = [];

if (is_dir($backupDir)) {
    $files = glob($backupDir . '/*.{sql,sql.gz,tar.gz}', GLOB_BRACE);
    if ($files) {
        foreach ($files as $file) {
            $backups[] = [
                'name' => basename($file),
                'size' => filesize($file),
                'date' => filemtime($file),
                'type' => (str_contains($file, 'database_')) ? 'Database' : 'Files'
            ];
        }
        // Sort by date descending
        usort($backups, function ($a, $b) {
            return $b['date'] - $a['date'];
        });
    }
}

// Helper function
if (!function_exists('formatBytes')) {
    function formatBytes($bytes)
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        return round($bytes / pow(1024, $pow), 2) . ' ' . $units[$pow];
    }
}
?>

<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="text-lg font-medium text-gray-900">Backup Management</h2>
        <p class="text-sm text-gray-600 mt-1">Create and manage system backups</p>
    </div>

    <?php if ($success): ?>
        <div class="bg-green-50 p-4 border-b border-green-200">
            <div class="flex">
                <i class="fas fa-check-circle text-green-400 mt-0.5"></i>
                <p class="ml-3 text-sm text-green-800"><?php echo htmlspecialchars($success, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></p>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="bg-red-50 p-4 border-b border-red-200">
            <div class="flex">
                <i class="fas fa-exclamation-circle text-red-400 mt-0.5"></i>
                <p class="ml-3 text-sm text-red-800"><?php echo htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></p>
            </div>
        </div>
    <?php endif; ?>

    <!-- Create Backup -->
    <div class="p-6 border-b border-gray-200">
        <h3 class="text-md font-medium text-gray-900 mb-4">Create New Backup</h3>
        <form method="POST">
            <input type="hidden" name="action" value="run_backup">
            <?php echo csrfTokenField(); ?>
            <button type="submit"
                class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <i class="fas fa-save mr-2"></i>Run Backup Now
            </button>
        </form>
        <p class="text-sm text-gray-500 mt-2">Creates backups of database and configuration files</p>
    </div>

    <!-- Backup Output -->
    <?php if ($backupOutput): ?>
        <div class="p-6 border-b border-gray-200 bg-gray-50">
            <h3 class="text-md font-medium text-gray-900 mb-2">Backup Output</h3>
            <pre
                class="bg-gray-800 text-green-400 p-4 rounded text-sm overflow-x-auto"><?php echo htmlspecialchars($backupOutput, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></pre>
        </div>
    <?php endif; ?>

    <!-- Existing Backups -->
    <div class="p-6">
        <h3 class="text-md font-medium text-gray-900 mb-4">Existing Backups (<?php echo count($backups); ?>)</h3>

        <?php if (empty($backups)): ?>
            <div class="text-center py-8 text-gray-500">
                <i class="fas fa-inbox text-4xl mb-2"></i>
                <p>No backups found. Create your first backup above.</p>
            </div>
        <?php else: ?>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Filename</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Size</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php foreach ($backups as $backup): ?>
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span
                                        class="px-2 py-1 text-xs font-semibold rounded-full <?php echo $backup['type'] === 'Database' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800'; ?>">
                                        <?php echo $backup['type']; ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-900">
                                    <?php echo htmlspecialchars($backup['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <?php echo formatBytes($backup['size']); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <?php echo date('Y-m-d H:i:s', $backup['date']); ?>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <a href="download_backup.php?file=<?php echo urlencode($backup['name']); ?>"
                                        class="text-blue-600 hover:text-blue-900 mr-4">
                                        <i class="fas fa-download"></i> Download
                                    </a>
                                    <form method="POST" class="inline" onsubmit="return confirm('Delete this backup?');">
                                        <input type="hidden" name="action" value="delete_backup">
                                        <input type="hidden" name="filename"
                                            value="<?php echo htmlspecialchars($backup['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>">
                                        <?php echo csrfTokenField(); ?>
                                        <button type="submit" class="text-red-600 hover:text-red-900">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <!-- Info -->
    <div class="p-6 bg-blue-50 border-t border-blue-200">
        <div class="flex">
            <i class="fas fa-info-circle text-blue-400 mt-0.5"></i>
            <div class="ml-3">
                <h3 class="text-sm font-medium text-blue-800">Backup Information</h3>
                <ul class="mt-2 text-sm text-blue-700 list-disc list-inside space-y-1">
                    <li>Backups stored in <code class="bg-blue-100 px-1 rounded">backups/</code> directory</li>
                    <li>System keeps last 7 days automatically</li>
                    <li>Database backups include all tables and data</li>
                    <li>File backups include config, includes, and logs</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
