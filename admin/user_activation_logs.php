<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
require_once '../includes/auth.php';
checkRole('admin');
require_once '../includes/csrf.php';

$db = getDB();
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['export_csv'])) {
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        die('Security validation failed. Please refresh the page and try again.');
    }

    $filters = [
        'user_id' => $_POST['user_filter'] ?? '',
        'actor_id' => $_POST['actor_filter'] ?? '',
        'action' => $_POST['action_filter'] ?? '',
        'date_from' => $_POST['date_from'] ?? '',
        'date_to' => $_POST['date_to'] ?? '',
        'search' => trim($_POST['search'] ?? '')
    ];

    $where = [];
    $params = [];
    if (!empty($filters['user_id'])) {
        $where[] = "ual.user_id = ?";
        $params[] = (int) $filters['user_id'];
    }
    if (!empty($filters['actor_id'])) {
        $where[] = "ual.performed_by = ?";
        $params[] = (int) $filters['actor_id'];
    }
    if (!empty($filters['action'])) {
        $where[] = "ual.action = ?";
        $params[] = $filters['action'];
    }
    if (!empty($filters['date_from'])) {
        $where[] = "ual.created_at >= ?";
        $params[] = $filters['date_from'];
    }
    if (!empty($filters['date_to'])) {
        $where[] = "ual.created_at <= ?";
        $params[] = $filters['date_to'];
    }
    if (!empty($filters['search'])) {
        $where[] = "(u.email LIKE ? OR a.email LIKE ? OR ual.notes LIKE ? OR ual.action LIKE ?)";
        $params[] = '%' . $filters['search'] . '%';
        $params[] = '%' . $filters['search'] . '%';
        $params[] = '%' . $filters['search'] . '%';
        $params[] = '%' . $filters['search'] . '%';
    }
    $whereClause = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="activation_logs_' . date('Y-m-d_H-i-s') . '.csv"');
    $output = fopen('php://output', 'w');
    fputcsv($output, ['ID', 'Timestamp', 'User', 'User Email', 'Action', 'Actor', 'Actor Email', 'Notes']);
    $sanitizeCsvCell = static function ($value) {
        $value = (string) $value;
        return preg_match('/^[=\+\-@]/', $value) ? "\t" . $value : $value;
    };

    $query = "
        SELECT ual.*, u.first_name as user_first_name, u.last_name as user_last_name, u.email as user_email,
               a.first_name as actor_first_name, a.last_name as actor_last_name, a.email as actor_email
        FROM user_activation_logs ual
        LEFT JOIN users u ON ual.user_id = u.id
        LEFT JOIN users a ON ual.performed_by = a.id
        $whereClause
        ORDER BY ual.created_at DESC
    ";
    $stmt = $db->prepare($query);
    $stmt->execute($params);
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $userName = trim(($row['user_first_name'] ?? '') . ' ' . ($row['user_last_name'] ?? ''));
        $actorName = trim(($row['actor_first_name'] ?? '') . ' ' . ($row['actor_last_name'] ?? ''));
        $csvRow = [
            $row['id'],
            $row['created_at'],
            $userName ?: 'Unknown',
            $row['user_email'] ?? '',
            $row['action'],
            $actorName ?: 'System',
            $row['actor_email'] ?? '',
            $row['notes'] ?? ''
        ];
        $csvRow = array_map($sanitizeCsvCell, $csvRow);
        fputcsv($output, $csvRow);
    }
    exit;
}

$pageTitle = 'User Activation Logs';
require_once '../includes/header.php';

$filters = [
    'user_id' => $_GET['user'] ?? '',
    'actor_id' => $_GET['actor'] ?? '',
    'action' => $_GET['action'] ?? '',
    'date_from' => $_GET['date_from'] ?? '',
    'date_to' => $_GET['date_to'] ?? '',
    'search' => trim($_GET['search'] ?? '')
];

$where = [];
$params = [];
if (!empty($filters['user_id'])) {
    $where[] = "ual.user_id = ?";
    $params[] = (int) $filters['user_id'];
}
if (!empty($filters['actor_id'])) {
    $where[] = "ual.performed_by = ?";
    $params[] = (int) $filters['actor_id'];
}
if (!empty($filters['action'])) {
    $where[] = "ual.action = ?";
    $params[] = $filters['action'];
}
if (!empty($filters['date_from'])) {
    $where[] = "ual.created_at >= ?";
    $params[] = $filters['date_from'];
}
if (!empty($filters['date_to'])) {
    $where[] = "ual.created_at <= ?";
    $params[] = $filters['date_to'];
}
if (!empty($filters['search'])) {
    $where[] = "(u.email LIKE ? OR a.email LIKE ? OR ual.notes LIKE ? OR ual.action LIKE ?)";
    $params[] = '%' . $filters['search'] . '%';
    $params[] = '%' . $filters['search'] . '%';
    $params[] = '%' . $filters['search'] . '%';
    $params[] = '%' . $filters['search'] . '%';
}

$whereClause = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

$page = (int) ($_GET['page'] ?? 1);
$page = max(1, $page);
$limit = 50;
$offset = ($page - 1) * $limit;

$totalRows = 0;
try {
    $countQuery = "SELECT COUNT(*) FROM user_activation_logs ual LEFT JOIN users u ON ual.user_id = u.id LEFT JOIN users a ON ual.performed_by = a.id $whereClause";
    $stmt = $db->prepare($countQuery);
    $stmt->execute($params);
    $totalRows = (int) $stmt->fetchColumn();
} catch (Exception $e) {
    $error = 'Failed to load logs count.';
}

$logs = [];
try {
    $query = "
        SELECT ual.*, u.first_name as user_first_name, u.last_name as user_last_name, u.email as user_email,
               a.first_name as actor_first_name, a.last_name as actor_last_name, a.email as actor_email
        FROM user_activation_logs ual
        LEFT JOIN users u ON ual.user_id = u.id
        LEFT JOIN users a ON ual.performed_by = a.id
        $whereClause
        ORDER BY ual.created_at DESC
        LIMIT ? OFFSET ?
    ";
    $stmt = $db->prepare($query);
    $execParams = array_merge($params, [$limit, $offset]);
    $stmt->execute($execParams);
    $logs = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $error = 'Failed to load activation logs.';
}

$uniqueUsers = [];
try {
    $stmt = $db->query("
        SELECT DISTINCT u.id, u.username, u.first_name, u.last_name
        FROM user_activation_logs ual
        LEFT JOIN users u ON ual.user_id = u.id
        WHERE u.id IS NOT NULL
        ORDER BY u.first_name, u.last_name
    ");
    $uniqueUsers = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $uniqueUsers = [];
}

$uniqueActors = [];
try {
    $stmt = $db->query("
        SELECT DISTINCT a.id, a.username, a.first_name, a.last_name
        FROM user_activation_logs ual
        LEFT JOIN users a ON ual.performed_by = a.id
        WHERE a.id IS NOT NULL
        ORDER BY a.first_name, a.last_name
    ");
    $uniqueActors = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $uniqueActors = [];
}

$actions = [];
try {
    $stmt = $db->query("SELECT DISTINCT action FROM user_activation_logs ORDER BY action");
    $actions = $stmt->fetchAll(PDO::FETCH_COLUMN);
} catch (Exception $e) {
    $actions = [];
}

$totalPages = (int) ceil(max($totalRows, 1) / $limit);
$csrfToken = generateCSRFToken();
?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800"><?php echo $pageTitle; ?></h1>
        <p class="text-gray-600 mt-2">Track account activation and subscription approval events</p>
    </div>

    <?php if ($error): ?>
        <div class="bg-red-50 text-red-700 p-4 rounded-lg mb-6 flex items-center">
            <i class="fas fa-exclamation-circle mr-2"></i>
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-semibold text-gray-800">Filters</h2>
            <form method="post" class="inline">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
                <input type="hidden" name="export_csv" value="1">
                <input type="hidden" name="user_filter" value="<?php echo htmlspecialchars($filters['user_id']); ?>">
                <input type="hidden" name="actor_filter" value="<?php echo htmlspecialchars($filters['actor_id']); ?>">
                <input type="hidden" name="action_filter" value="<?php echo htmlspecialchars($filters['action']); ?>">
                <input type="hidden" name="date_from" value="<?php echo htmlspecialchars($filters['date_from']); ?>">
                <input type="hidden" name="date_to" value="<?php echo htmlspecialchars($filters['date_to']); ?>">
                <input type="hidden" name="search" value="<?php echo htmlspecialchars($filters['search']); ?>">
                <button type="submit"
                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium transition-colors duration-200">
                    <i class="fas fa-download mr-2"></i>Export CSV
                </button>
            </form>
        </div>

        <form method="get" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">User</label>
                <select name="user" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    <option value="">All Users</option>
                    <?php foreach ($uniqueUsers as $user): ?>
                        <option value="<?php echo (int) $user['id']; ?>" <?php echo ($filters['user_id'] !== '' && (int) $filters['user_id'] === (int) $user['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars(trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')) . ' (' . ($user['username'] ?? 'unknown') . ')'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Actor</label>
                <select name="actor" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    <option value="">All Actors</option>
                    <?php foreach ($uniqueActors as $actor): ?>
                        <option value="<?php echo (int) $actor['id']; ?>" <?php echo ($filters['actor_id'] !== '' && (int) $filters['actor_id'] === (int) $actor['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars(trim(($actor['first_name'] ?? '') . ' ' . ($actor['last_name'] ?? '')) . ' (' . ($actor['username'] ?? 'unknown') . ')'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Action</label>
                <select name="action" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    <option value="">All Actions</option>
                    <?php foreach ($actions as $action): ?>
                        <option value="<?php echo htmlspecialchars($action); ?>" <?php echo ($filters['action'] === $action) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars(ucwords(str_replace('_', ' ', $action))); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                <input type="text" name="search" value="<?php echo htmlspecialchars($filters['search']); ?>"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500" placeholder="Email or notes">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Date From</label>
                <input type="date" name="date_from" value="<?php echo htmlspecialchars($filters['date_from']); ?>"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Date To</label>
                <input type="date" name="date_to" value="<?php echo htmlspecialchars($filters['date_to']); ?>"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div class="md:col-span-2 flex items-end gap-2">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors duration-200">
                    <i class="fas fa-filter mr-2"></i>Apply Filters
                </button>
                <a href="<?php echo basename($_SERVER['PHP_SELF']); ?>" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg font-medium transition-colors duration-200">
                    <i class="fas fa-times mr-2"></i>Clear Filters
                </a>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
            <h2 class="text-xl font-semibold text-gray-800">Activation Logs</h2>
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
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actor</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Notes</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php if (empty($logs)): ?>
                        <tr>
                            <td colspan="5" class="px-6 py-8 text-center text-gray-500">No activation logs found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($logs as $log): ?>
                            <?php
                            $userName = trim(($log['user_first_name'] ?? '') . ' ' . ($log['user_last_name'] ?? ''));
                            $actorName = trim(($log['actor_first_name'] ?? '') . ' ' . ($log['actor_last_name'] ?? ''));
                            ?>
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-700"><?php echo htmlspecialchars($log['created_at']); ?></td>
                                <td class="px-6 py-4 text-sm text-gray-800">
                                    <div class="font-semibold"><?php echo htmlspecialchars($userName ?: 'Unknown'); ?></div>
                                    <div class="text-xs text-gray-500"><?php echo htmlspecialchars($log['user_email'] ?? ''); ?></div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700"><?php echo htmlspecialchars(ucwords(str_replace('_', ' ', $log['action']))); ?></td>
                                <td class="px-6 py-4 text-sm text-gray-800">
                                    <div class="font-semibold"><?php echo htmlspecialchars($actorName ?: 'System'); ?></div>
                                    <div class="text-xs text-gray-500"><?php echo htmlspecialchars($log['actor_email'] ?? ''); ?></div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700"><?php echo htmlspecialchars($log['notes'] ?? ''); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
