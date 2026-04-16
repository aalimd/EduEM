<?php
/**
 * System Self-Check
 * Accessible via Hostinger File Manager
 * Provides self-checks for common failures as required by rules
 */

require_once '../includes/auth.php';
checkRole('admin');

$pageTitle = 'System Self-Check';
require_once '../includes/header.php';

$db = getDB();
$checks = [];
$overall_status = 'healthy';

// Check 1: Database Connection
try {
    $stmt = $db->query("SELECT 1");
    $checks[] = ['Database Connection', '✅ PASS', 'Database connection successful'];
} catch (Exception $e) {
    $checks[] = ['Database Connection', '❌ FAIL', 'Error: ' . $e->getMessage()];
    $overall_status = 'unhealthy';
}

// Check 2: Required Tables
$required_tables = ['users', 'courses', 'enrollments', 'notifications', 'audit_logs'];
try {
    $stmt = $db->query("SHOW TABLES");
    $existing_tables = $stmt->fetchAll(PDO::FETCH_COLUMN);

    foreach ($required_tables as $table) {
        if (in_array($table, $existing_tables)) {
            $checks[] = ["Table: $table", '✅ PASS', 'Table exists'];
        } else {
            $checks[] = ["Table: $table", '❌ FAIL', 'Table missing'];
            $overall_status = 'unhealthy';
        }
    }
} catch (Exception $e) {
    $checks[] = ['Database Tables', '❌ FAIL', 'Error checking tables: ' . $e->getMessage()];
    $overall_status = 'unhealthy';
}

// Check 3: Required Files
$required_files = [
    'includes/auth.php',
    'includes/session_manager.php',
    'includes/audit_log.php',
    'includes/notifications.php',
    'includes/csrf.php',
    'includes/validation.php',
    'includes/https_enforce.php'
];

foreach ($required_files as $file) {
    if (file_exists("../$file")) {
        $checks[] = ["File: $file", '✅ PASS', 'File exists'];
    } else {
        $checks[] = ["File: $file", '❌ FAIL', 'File missing'];
        $overall_status = 'unhealthy';
    }
}

// Check 4: User Count
try {
    $stmt = $db->query("SELECT COUNT(*) as count FROM users");
    $user_count = $stmt->fetch()['count'];
    $checks[] = ['User Count', $user_count > 0 ? '✅ PASS' : '⚠️ WARN', "Found $user_count users"];
} catch (Exception $e) {
    $checks[] = ['User Count', '❌ FAIL', 'Error: ' . $e->getMessage()];
}

// Check 5: Course Count
try {
    $stmt = $db->query("SELECT COUNT(*) as count FROM courses");
    $course_count = $stmt->fetch()['count'];
    $checks[] = ['Course Count', $course_count > 0 ? '✅ PASS' : '⚠️ WARN', "Found $course_count courses"];
} catch (Exception $e) {
    $checks[] = ['Course Count', '❌ FAIL', 'Error: ' . $e->getMessage()];
}

// Check 6: Recent Errors
$recent_errors = 0;
if (file_exists('../logs/error.log')) {
    $log_content = file_get_contents('../logs/error.log');
    $lines = explode("\n", $log_content);
    $recent_lines = array_slice($lines, -20);

    foreach ($recent_lines as $line) {
        if (strpos($line, 'Warning') !== false || strpos($line, 'Error') !== false || strpos($line, 'Fatal') !== false) {
            if (strpos($line, 'completion_date') === false) { // Ignore known completion_date warnings
                $recent_errors++;
            }
        }
    }
}

if ($recent_errors === 0) {
    $checks[] = ['Recent Errors', '✅ PASS', 'No recent errors found'];
} else {
    $checks[] = ['Recent Errors', '⚠️ WARN', "$recent_errors recent errors found"];
}

// Check 7: PHP Version
$php_version = PHP_VERSION;
$php_ok = version_compare($php_version, '7.4', '>=');
$checks[] = ['PHP Version', $php_ok ? '✅ PASS' : '⚠️ WARN', "PHP $php_version" . ($php_ok ? ' (Compatible)' : ' (Consider upgrading)')];

// Check 8: Disk Space
$disk_free = disk_free_space("/");
$disk_free_gb = round($disk_free / 1024 / 1024 / 1024, 2);
$disk_ok = $disk_free > 100 * 1024 * 1024; // 100MB
$checks[] = ['Disk Space', $disk_ok ? '✅ PASS' : '⚠️ WARN', "{$disk_free_gb}GB free" . ($disk_ok ? '' : ' (Low space)')];
?>

<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800">System Self-Check</h1>
        <p class="text-gray-600 mt-2">Automated health check for the <?php echo htmlspecialchars(function_exists('getAppBrandName') ? getAppBrandName() : 'EM Edu Platform', ENT_QUOTES); ?></p>
    </div>

    <!-- Overall Status -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6 <?php echo $overall_status === 'healthy' ? 'border-green-200' : 'border-red-200'; ?> border-l-4">
        <div class="flex items-center">
            <div class="text-2xl mr-3">
                <?php echo $overall_status === 'healthy' ? '✅' : '❌'; ?>
            </div>
            <div>
                <h2 class="text-xl font-semibold">Overall Status: <?php echo strtoupper($overall_status); ?></h2>
                <p class="text-gray-600">
                    <?php echo $overall_status === 'healthy' ? 'All systems are functioning properly.' : 'Some issues detected that need attention.'; ?>
                </p>
            </div>
        </div>
    </div>

    <!-- System Checks -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 border-b">
            <h3 class="text-lg font-semibold text-gray-800">Detailed Checks</h3>
        </div>

        <div class="divide-y divide-gray-200">
            <?php foreach ($checks as $check): ?>
            <div class="px-6 py-4 flex items-center justify-between">
                <div class="flex-1">
                    <div class="flex items-center">
                        <span class="text-lg mr-3"><?php echo $check[1]; ?></span>
                        <span class="font-medium text-gray-900"><?php echo $check[0]; ?></span>
                    </div>
                    <?php if (isset($check[2])): ?>
                    <p class="text-sm text-gray-600 mt-1"><?php echo $check[2]; ?></p>
                    <?php endif; ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="mt-8 flex flex-wrap gap-4">
        <a href="courses.php" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-medium">
            <i class="fas fa-book mr-2"></i>Manage Courses
        </a>

        <a href="users.php" class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-medium">
            <i class="fas fa-users mr-2"></i>Manage Users
        </a>

        <a href="../health_check.php" target="_blank" class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-3 rounded-lg font-medium">
            <i class="fas fa-heartbeat mr-2"></i>Full Health Check
        </a>

        <button onclick="clearCache()" class="bg-orange-600 hover:bg-orange-700 text-white px-6 py-3 rounded-lg font-medium">
            <i class="fas fa-broom mr-2"></i>Clear Cache
        </button>
    </div>

    <!-- Quick Tips -->
    <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-6">
        <h3 class="text-lg font-semibold text-blue-800 mb-3">Quick Maintenance Tips</h3>
        <ul class="text-blue-700 space-y-2">
            <li>• Run this check regularly to monitor system health</li>
            <li>• Check the <code>logs/error.log</code> file for detailed error information</li>
            <li>• Ensure backups are running via cron jobs</li>
            <li>• Monitor disk space and clean up old files when needed</li>
        </ul>
    </div>
</div>

<script>
function clearCache() {
    if (confirm('This will clear browser cache and reload the page. Continue?')) {
        // Clear local storage
        localStorage.clear();
        sessionStorage.clear();

        // Force reload
        window.location.reload(true);
    }
}
</script>

<?php require_once '../includes/footer.php'; ?>
