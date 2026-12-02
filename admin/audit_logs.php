<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Audit Logs Viewer
 * Admin interface for viewing system audit logs
 */

require_once '../bootstrap.php';
require_once '../includes/audit_log.php';
checkRole('admin');

$pageTitle = 'Audit Logs';
require_once '../includes/header.php';

/**
 * Format JSON details into readable key-value pairs
 */
function formatJsonDetails($data, $prefix = '')
{
    $result = '';

    if (is_array($data)) {
        foreach ($data as $key => $value) {
            $formattedKey = ucwords(str_replace(['_', '-'], ' ', $key));

            if (is_array($value) || is_object($value)) {
                $result .= $prefix . $formattedKey . ":\n";
                $result .= formatJsonDetails($value, $prefix . '  ') . "\n";
            } else {
                // Format specific known keys nicely
                switch (strtolower($key)) {
                    case 'username':
                    case 'first_name':
                    case 'last_name':
                    case 'email':
                        $result .= $prefix . $formattedKey . ': ' . $value . "\n";
                        break;
                    case 'role':
                        $result .= $prefix . $formattedKey . ': ' . ucfirst($value) . "\n";
                        break;
                    case 'ip_address':
                        $result .= $prefix . 'IP Address: ' . $value . "\n";
                        break;
                    case 'user_agent':
                        $result .= $prefix . 'Browser: ' . substr($value, 0, 50) . (strlen($value) > 50 ? '...' : '') . "\n";
                        break;
                    case 'updated_by':
                    case 'cleared_by':
                    case 'created_by':
                        $result .= $prefix . 'Performed by: ' . $value . "\n";
                        break;
                    case 'settings_count':
                        $result .= $prefix . 'Settings updated: ' . $value . "\n";
                        break;
                    case 'old_status':
                        $result .= $prefix . 'Previous status: ' . ucfirst($value) . "\n";
                        break;
                    case 'new_status':
                        $result .= $prefix . 'New status: ' . ucfirst($value) . "\n";
                        break;
                    default:
                        $result .= $prefix . $formattedKey . ': ' . $value . "\n";
                }
            }
        }
    } elseif (is_object($data)) {
        $result = formatJsonDetails((array) $data, $prefix);
    } else {
        $result = $prefix . $data . "\n";
    }

    return trim($result);
}

$db = getDB();
$error = '';
$success = '';

// CSRF Protection for all POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        die('Security validation failed. Please refresh the page and try again.');
    }
}

// Handle export action
if (isset($_POST['export_csv'])) {
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="audit_logs_' . date('Y-m-d_H-i-s') . '.csv"');

    $output = fopen('php://output', 'w');

    // CSV headers
    fputcsv($output, ['ID', 'Timestamp', 'User', 'Action', 'Resource Type', 'Resource ID', 'Severity', 'IP Address', 'Details']);
    $sanitizeCsvCell = static function ($value) {
        $value = (string) $value;
        return preg_match('/^[=\+\-@]/', $value) ? "\t" . $value : $value;
    };

    // Build filters for export
    $filters = [];
    if (!empty($_POST['user_filter']))
        $filters['user_id'] = $_POST['user_filter'];
    if (!empty($_POST['action_filter']))
        $filters['action'] = $_POST['action_filter'];
    if (!empty($_POST['resource_filter']))
        $filters['resource_type'] = $_POST['resource_filter'];
    if (!empty($_POST['severity_filter']))
        $filters['severity'] = $_POST['severity_filter'];
    if (!empty($_POST['date_from']))
        $filters['date_from'] = $_POST['date_from'];
    if (!empty($_POST['date_to']))
        $filters['date_to'] = $_POST['date_to'];

    $logs = AuditLog::getLogs($filters, 10000); // Export up to 10k records

    foreach ($logs as $log) {
        $row = [
            $log['id'],
            $log['created_at'],
            $log['username'] ?? 'System',
            $log['action'],
            $log['resource_type'],
            $log['resource_id'] ?? '',
            $log['severity'],
            $log['ip_address'],
            substr($log['details'] ?? '', 0, 500) // Truncate details for CSV
        ];
        $row = array_map($sanitizeCsvCell, $row);
        fputcsv($output, $row);
    }

    fclose($output);
    exit;
}

// Handle cleanup action
if (isset($_POST['cleanup_logs'])) {
    $daysToKeep = (int) ($_POST['days_to_keep'] ?? 90);
    $deleted = AuditLog::cleanOldLogs($daysToKeep);
    $success = "Cleaned up $deleted audit log entries older than $daysToKeep days.";
}

// Build filters for display
$filters = [];
if (isset($_GET['user']) && !empty($_GET['user']))
    $filters['user_id'] = $_GET['user'];
if (isset($_GET['action']) && !empty($_GET['action']))
    $filters['action'] = $_GET['action'];
if (isset($_GET['resource']) && !empty($_GET['resource']))
    $filters['resource_type'] = $_GET['resource'];
if (isset($_GET['severity']) && !empty($_GET['severity']))
    $filters['severity'] = $_GET['severity'];
if (isset($_GET['date_from']) && !empty($_GET['date_from']))
    $filters['date_from'] = $_GET['date_from'];
if (isset($_GET['date_to']) && !empty($_GET['date_to']))
    $filters['date_to'] = $_GET['date_to'];

$page = (int) ($_GET['page'] ?? 1);
$page = max(1, $page);
$limit = 50;
$offset = ($page - 1) * $limit;

$logs = AuditLog::getLogs($filters, $limit, $offset);

// Get total count for pagination
$totalLogs = count(AuditLog::getLogs($filters, 10000)); // Rough count
$totalPages = ceil($totalLogs / $limit);

// Get statistics
$stats = AuditLog::getStatistics(30);

// Get unique values for filters
$uniqueUsers = $db->query("SELECT DISTINCT u.id, u.username, u.first_name, u.last_name FROM audit_logs al LEFT JOIN users u ON al.user_id = u.id WHERE al.user_id IS NOT NULL ORDER BY u.username")->fetchAll(PDO::FETCH_ASSOC);
$uniqueActions = $db->query("SELECT DISTINCT action FROM audit_logs ORDER BY action")->fetchAll(PDO::FETCH_ASSOC);
$uniqueResources = $db->query("SELECT DISTINCT resource_type FROM audit_logs ORDER BY resource_type")->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- Success/Error Messages -->
<?php if (!empty($success)): ?>
    <div
        class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg mb-6 flex items-center justify-between">
        <div class="flex items-center">
            <i class="fas fa-check-circle mr-2"></i>
            <span><?php echo htmlspecialchars($success); ?></span>
        </div>
        <button onclick="this.parentElement.remove()" class="text-green-600 hover:text-green-800">
            <i class="fas fa-times"></i>
        </button>
    </div>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg mb-6 flex items-center justify-between">
        <div class="flex items-center">
            <i class="fas fa-exclamation-circle mr-2"></i>
            <span><?php echo htmlspecialchars($error); ?></span>
        </div>
        <button onclick="this.parentElement.remove()" class="text-red-600 hover:text-red-800">
            <i class="fas fa-times"></i>
        </button>
    </div>
<?php endif; ?>

<!-- Statistics Section -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600">Total Logs (30 days)</p>
                <p class="text-2xl font-bold text-gray-900 mt-1"><?php echo number_format($stats['total_logs'] ?? 0); ?>
                </p>
            </div>
            <div class="bg-blue-100 rounded-full p-3">
                <i class="fas fa-list text-blue-600"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600">Error Logs</p>
                <p class="text-2xl font-bold text-red-600 mt-1"><?php echo number_format($stats['error_logs'] ?? 0); ?>
                </p>
            </div>
            <div class="bg-red-100 rounded-full p-3">
                <i class="fas fa-exclamation-triangle text-red-600"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600">Warning Logs</p>
                <p class="text-2xl font-bold text-yellow-600 mt-1">
                    <?php echo number_format($stats['warning_logs'] ?? 0); ?>
                </p>
            </div>
            <div class="bg-yellow-100 rounded-full p-3">
                <i class="fas fa-exclamation-circle text-yellow-600"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600">Active Users</p>
                <p class="text-2xl font-bold text-green-600 mt-1">
                    <?php echo number_format($stats['active_users'] ?? 0); ?>
                </p>
            </div>
            <div class="bg-green-100 rounded-full p-3">
                <i class="fas fa-users text-green-600"></i>
            </div>
        </div>
    </div>
</div>

<!-- Filters and Actions -->
<div class="bg-white rounded-lg shadow-md p-6 mb-6">
    <div class="flex flex-wrap items-center justify-between gap-4 mb-4">
        <h2 class="text-lg font-semibold text-gray-800">Filters & Actions</h2>
        <div class="flex gap-2">
            <form method="post" class="inline">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
                <input type="hidden" name="export_csv" value="1">
                <input type="hidden" name="user_filter" value="<?php echo htmlspecialchars($_GET['user'] ?? ''); ?>">
                <input type="hidden" name="action_filter"
                    value="<?php echo htmlspecialchars($_GET['action'] ?? ''); ?>">
                <input type="hidden" name="resource_filter"
                    value="<?php echo htmlspecialchars($_GET['resource'] ?? ''); ?>">
                <input type="hidden" name="severity_filter"
                    value="<?php echo htmlspecialchars($_GET['severity'] ?? ''); ?>">
                <input type="hidden" name="date_from" value="<?php echo htmlspecialchars($_GET['date_from'] ?? ''); ?>">
                <input type="hidden" name="date_to" value="<?php echo htmlspecialchars($_GET['date_to'] ?? ''); ?>">
                <button type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium transition-colors duration-200">
                    <i class="fas fa-download mr-2"></i>Export CSV
                </button>
            </form>

            <button onclick="showCleanupModal()"
                class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg font-medium transition-colors duration-200">
                <i class="fas fa-trash mr-2"></i>Cleanup Logs
            </button>
        </div>
    </div>

    <form method="get" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">User</label>
            <select name="user"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                <option value="">All Users</option>
                <?php foreach ($uniqueUsers as $user): ?>
                    <option value="<?php echo $user['id']; ?>" <?php echo (isset($_GET['user']) && $_GET['user'] == $user['id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '') . ' (' . ($user['username'] ?? 'unknown') . ')'); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Action</label>
            <select name="action"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                <option value="">All Actions</option>
                <?php foreach ($uniqueActions as $action): ?>
                    <option value="<?php echo htmlspecialchars($action['action']); ?>" <?php echo (isset($_GET['action']) && $_GET['action'] === $action['action']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($action['action']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Resource Type</label>
            <select name="resource"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                <option value="">All Resources</option>
                <?php foreach ($uniqueResources as $resource): ?>
                    <option value="<?php echo htmlspecialchars($resource['resource_type']); ?>" <?php echo (isset($_GET['resource']) && $_GET['resource'] === $resource['resource_type']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $resource['resource_type']))); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Severity</label>
            <select name="severity"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                <option value="">All Severities</option>
                <option value="info" <?php echo (isset($_GET['severity']) && $_GET['severity'] === 'info') ? 'selected' : ''; ?>>Info</option>
                <option value="warning" <?php echo (isset($_GET['severity']) && $_GET['severity'] === 'warning') ? 'selected' : ''; ?>>Warning</option>
                <option value="error" <?php echo (isset($_GET['severity']) && $_GET['severity'] === 'error') ? 'selected' : ''; ?>>Error</option>
            </select>
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Date From</label>
            <input type="date" name="date_from" value="<?php echo htmlspecialchars($_GET['date_from'] ?? ''); ?>"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
        </div>

        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Date To</label>
            <input type="date" name="date_to" value="<?php echo htmlspecialchars($_GET['date_to'] ?? ''); ?>"
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
        </div>

        <div class="md:col-span-4 flex gap-2">
            <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors duration-200">
                <i class="fas fa-filter mr-2"></i>Apply Filters
            </button>
            <a href="<?php echo basename($_SERVER['PHP_SELF']); ?>"
                class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg font-medium transition-colors duration-200">
                <i class="fas fa-times mr-2"></i>Clear Filters
            </a>
        </div>
    </form>
</div>

<!-- Audit Logs Table -->
<div class="bg-white rounded-lg shadow-md overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
        <h2 class="text-xl font-semibold text-gray-800">Audit Logs</h2>
        <?php if ($totalPages > 1): ?>
            <div class="flex items-center gap-2">
                <?php if ($page > 1): ?>
                    <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page - 1])); ?>"
                        class="px-3 py-1 border border-gray-300 rounded text-sm hover:bg-gray-50">Previous</a>
                <?php endif; ?>

                <span class="text-sm text-gray-600">Page <?php echo $page; ?> of <?php echo $totalPages; ?></span>

                <?php if ($page < $totalPages): ?>
                    <a href="?<?php echo http_build_query(array_merge($_GET, ['page' => $page + 1])); ?>"
                        class="px-3 py-1 border border-gray-300 rounded text-sm hover:bg-gray-50">Next</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Timestamp</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Action</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Resource</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Severity</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">IP
                        Address</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Details</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php foreach ($logs as $log): ?>
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            <?php echo date('M j, Y H:i:s', strtotime($log['created_at'])); ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">
                                <?php echo htmlspecialchars($log['username'] ?? 'System'); ?>
                            </div>
                            <?php if ($log['first_name'] || $log['last_name']): ?>
                                <div class="text-sm text-gray-500">
                                    <?php echo htmlspecialchars(trim(($log['first_name'] ?? '') . ' ' . ($log['last_name'] ?? ''))); ?>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                <?php echo htmlspecialchars(ucwords(str_replace('_', ' ', $log['action']))); ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <div><?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $log['resource_type']))); ?>
                            </div>
                            <?php if ($log['resource_id']): ?>
                                <div class="text-xs">ID: <?php echo $log['resource_id']; ?></div>
                            <?php endif; ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <?php
                            $severityColors = [
                                'info' => 'bg-gray-100 text-gray-800',
                                'warning' => 'bg-yellow-100 text-yellow-800',
                                'error' => 'bg-red-100 text-red-800'
                            ];
                            $severityColor = $severityColors[$log['severity']] ?? 'bg-gray-100 text-gray-800';
                            ?>
                            <span
                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo $severityColor; ?>">
                                <?php echo ucfirst($log['severity']); ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <?php echo htmlspecialchars($log['ip_address'] ?? 'N/A'); ?>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500 max-w-xs">
                            <?php
                            $details = $log['details'];
                            if ($details) {
                                // Try to decode JSON and format nicely
                                $decoded = json_decode($details, true);
                                if ($decoded !== null) {
                                    // Format JSON as readable key-value pairs
                                    $formatted = formatJsonDetails($decoded);
                                    if (strlen($formatted) > 100) {
                                        echo '<div class="truncate">' . htmlspecialchars(substr($formatted, 0, 100)) . '...</div>';
                                        echo '<button onclick="showDetails(' . $log['id'] . ', ' . htmlspecialchars(json_encode($decoded)) . ')" class="text-blue-600 hover:text-blue-800 text-xs ml-1">View Details</button>';
                                    } else {
                                        echo '<div class="whitespace-pre-line text-xs">' . htmlspecialchars($formatted) . '</div>';
                                    }
                                } else {
                                    // Not JSON, show as plain text
                                    if (strlen($details) > 100) {
                                        echo htmlspecialchars(substr($details, 0, 100)) . '...';
                                        echo ' <button onclick="showDetails(' . $log['id'] . ', ' . htmlspecialchars(json_encode(['raw' => $details])) . ')" class="text-blue-600 hover:text-blue-800">More</button>';
                                    } else {
                                        echo htmlspecialchars($details);
                                    }
                                }
                            } else {
                                echo '<span class="text-gray-400 italic">No details</span>';
                            }
                            ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if (empty($logs)): ?>
        <div class="px-6 py-4 text-center text-gray-500">
            No audit logs found matching the current filters.
        </div>
    <?php endif; ?>
</div>
</div>

<!-- Details Modal -->
<div id="detailsModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div
        class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white max-h-96 overflow-y-auto">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Log Details</h3>
                <button onclick="closeModal('detailsModal')" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div id="logDetails" class="space-y-4">
                <!-- Log details will be loaded here -->
            </div>
        </div>
    </div>
</div>

<!-- Cleanup Modal -->
<div id="cleanupModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Cleanup Old Logs</h3>
                <button onclick="closeModal('cleanupModal')" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form method="post">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Keep logs for (days)</label>
                    <input type="number" name="days_to_keep" value="90" min="1" max="365" required
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    <p class="mt-1 text-sm text-gray-500">Logs older than this will be permanently deleted.</p>
                </div>

                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeModal('cleanupModal')"
                        class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Cancel
                    </button>
                    <button type="submit" name="cleanup_logs"
                        class="px-4 py-2 bg-red-600 border border-transparent rounded-md text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                        Cleanup Logs
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Modal functions
    function closeModal(modalId) {
        document.getElementById(modalId).classList.add('hidden');
    }

    function showDetails(logId, detailsData) {
        let formattedDetails = '';
        const esc = (v) => { const d = document.createElement('div'); d.textContent = (v == null ? '' : String(v)); return d.innerHTML; };
        const keyName = (k) => (k == null ? '' : String(k));
        const valueStr = (v) => (v == null ? '' : String(v));

        if (detailsData && typeof detailsData === 'object') {
            if (detailsData.raw) {
                // Plain text details
                formattedDetails = `<div class="bg-gray-50 p-4 rounded-lg border">
                <h4 class="font-semibold text-gray-800 mb-2">Details</h4>
                <pre class="text-sm text-gray-700 whitespace-pre-wrap">${esc(detailsData.raw)}</pre>
            </div>`;
            } else {
                // JSON details - format nicely
                formattedDetails = '<div class="space-y-3">';

                for (const [key, value] of Object.entries(detailsData)) {
                    const formattedKey = esc(keyName(key).replace(/[_-]/g, ' ').replace(/\b\w/g, l => l.toUpperCase()));

                    let displayValue = valueStr(value);
                    let valueClass = 'text-gray-700';
                    const lowerKey = keyName(key).toLowerCase();

                    // Special formatting for different types of values
                    if (typeof value === 'boolean') {
                        displayValue = value ? 'Yes' : 'No';
                        valueClass = value ? 'text-green-700 font-semibold' : 'text-red-700 font-semibold';
                    } else if (lowerKey.includes('status')) {
                        const s = valueStr(value);
                        displayValue = s.charAt(0).toUpperCase() + s.slice(1);
                        valueClass = s === 'active' ? 'text-green-700 font-semibold' :
                            s === 'inactive' ? 'text-red-700 font-semibold' : 'text-gray-700';
                    } else if (lowerKey.includes('count') || lowerKey.includes('id')) {
                        valueClass = 'text-blue-700 font-mono';
                    }

                    formattedDetails += `
                    <div class="flex justify-between items-center py-2 border-b border-gray-100 last:border-b-0">
                        <span class="font-medium text-gray-600">${formattedKey}:</span>
                        <span class="${valueClass}">${esc(displayValue)}</span>
                    </div>
                `;
                }

                formattedDetails += '</div>';
            }
        } else {
            formattedDetails = '<div class="bg-yellow-50 p-4 rounded-lg border border-yellow-200"><p class="text-yellow-800">No additional details available for this log entry.</p></div>';
        }

        document.getElementById('logDetails').innerHTML = `
        <div class="bg-white rounded-lg">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800">Log Details</h3>
                <p class="text-sm text-gray-600">Log ID: ${esc(logId)}</p>
            </div>
            <div class="px-6 py-4 max-h-96 overflow-y-auto">
                ${formattedDetails}
            </div>
        </div>
    `;

        document.getElementById('detailsModal').classList.remove('hidden');
    }

    function showCleanupModal() {
        document.getElementById('cleanupModal').classList.remove('hidden');
    }

    // Close modals when clicking outside
    document.getElementById('detailsModal').addEventListener('click', function (e) {
        if (e.target === this) {
            closeModal('detailsModal');
        }
    });

    document.getElementById('cleanupModal').addEventListener('click', function (e) {
        if (e.target === this) {
            closeModal('cleanupModal');
        }
    });
</script>

<?php require_once '../includes/footer.php'; ?>
