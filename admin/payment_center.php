<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
require_once '../includes/auth.php';
checkRole('admin');
require_once '../includes/email_functions.php';
require_once '../includes/subscription_functions.php';
require_once '../includes/csrf.php';

$pageTitle = 'Payments Center';
$db = getDB();
$error = '';
$success = '';
$csrfToken = generateCSRFToken();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'export_csv') {
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        die('Security validation failed. Please refresh the page and try again.');
    }

    $statusFilter = $_POST['status'] ?? '';
    $providerFilter = $_POST['provider'] ?? '';
    $methodFilter = $_POST['payment_method'] ?? '';
    $dateFrom = $_POST['date_from'] ?? '';
    $dateTo = $_POST['date_to'] ?? '';
    $search = trim($_POST['search'] ?? '');

    $where = [];
    $params = [];
    if ($statusFilter !== '') {
        $where[] = "pt.status = ?";
        $params[] = $statusFilter;
    }
    if ($providerFilter !== '') {
        $where[] = "pm.provider = ?";
        $params[] = $providerFilter;
    }
    if ($methodFilter !== '') {
        $where[] = "pm.id = ?";
        $params[] = (int) $methodFilter;
    }
    if ($dateFrom !== '') {
        $where[] = "DATE(pt.created_at) >= ?";
        $params[] = $dateFrom;
    }
    if ($dateTo !== '') {
        $where[] = "DATE(pt.created_at) <= ?";
        $params[] = $dateTo;
    }
    if ($search !== '') {
        $where[] = "(pt.transaction_id LIKE ? OR u.email LIKE ? OR CONCAT(u.first_name, ' ', u.last_name) LIKE ?)";
        $params[] = '%' . $search . '%';
        $params[] = '%' . $search . '%';
        $params[] = '%' . $search . '%';
    }

    $whereClause = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="payments_export_' . date('Y-m-d_H-i-s') . '.csv"');

    $output = fopen('php://output', 'w');
    fputcsv($output, ['Transaction ID', 'Date', 'Student', 'Email', 'Plan', 'Payment Method', 'Amount', 'Currency', 'Status']);

    $query = "
        SELECT pt.transaction_id, pt.created_at, pt.amount, pt.currency, pt.status,
               u.first_name, u.last_name, u.email, sp.name as plan_name, pm.name as payment_method_name
        FROM payment_transactions pt
        LEFT JOIN users u ON pt.user_id = u.id
        LEFT JOIN subscription_plans sp ON pt.plan_id = sp.id
        LEFT JOIN payment_methods pm ON pt.payment_method_id = pm.id
        $whereClause
        ORDER BY pt.created_at DESC
    ";
    $stmt = $db->prepare($query);
    $stmt->execute($params);
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $studentName = trim(($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? ''));
        // Sanitize to prevent CSV formula injection
        $csvRow = array_map(function ($value) {
            $value = (string) $value;
            if (preg_match('/^[=\+\-@]/', $value)) {
                return "\t" . $value;
            }
            return $value;
        }, [
            $row['transaction_id'],
            $row['created_at'],
            $studentName ?: 'Unknown',
            $row['email'],
            $row['plan_name'],
            $row['payment_method_name'],
            $row['amount'],
            $row['currency'],
            $row['status']
        ]);
        fputcsv($output, $csvRow);
    }
    exit;
}

require_once '../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'notify_not_received') {
    try {
        if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
            throw new Exception('Security validation failed. Please refresh the page and try again.');
        }
        $id = (int) $_POST['transaction_id'];
        $stmt = $db->prepare("
            SELECT pt.*, pm.provider, u.email, u.first_name, u.last_name, u.id as user_id
            FROM payment_transactions pt
            LEFT JOIN payment_methods pm ON pt.payment_method_id = pm.id
            LEFT JOIN users u ON pt.user_id = u.id
            WHERE pt.id = ?
        ");
        $stmt->execute([$id]);
        $transaction = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$transaction) {
            throw new Exception('Transaction not found');
        }

        $provider = $transaction['provider'] ?? '';
        $isBankTransfer = $provider === 'bank_transfer' || $provider === 'manual';
        if (!$isBankTransfer) {
            throw new Exception('Invalid payment method');
        }

        if (function_exists('sendEmail') && !empty($transaction['email'])) {
            $subject = 'Bank Transfer Notice';
            $body = "<p>We could not find the bank transfer for your subscription.</p>
                <p>Please review your transfer details or contact support.</p>
                <p>If you have a transfer receipt, please send it to our support team.</p>";
            $message = function_exists('buildEmailLayout')
                ? buildEmailLayout('Bank Transfer Notice', 'Hello', $body, '', '', '#dc2626', 'Bank transfer not found')
                : $body;
            sendEmail($transaction['email'], $subject, $message);
        }

        $adminId = $_SESSION['user_id'] ?? null;
        if (!empty($transaction['user_id'])) {
            $stmt = $db->prepare("INSERT INTO user_activation_logs (user_id, action, performed_by, notes) VALUES (?, 'bank_transfer_not_received_notice', ?, 'Bank transfer not received notice sent')");
            $stmt->execute([(int) $transaction['user_id'], $adminId]);
        }
        if (file_exists(__DIR__ . '/../includes/audit_log.php')) {
            require_once __DIR__ . '/../includes/audit_log.php';
            if (class_exists('AuditLog')) {
                AuditLog::logSystemAction('payment_notice_sent', $adminId, [
                    'transaction_id' => $id,
                    'user_id' => (int) ($transaction['user_id'] ?? 0)
                ]);
            }
        }

        $success = 'Notification email sent successfully.';
    } catch (Exception $e) {
        $error = ($e instanceof PDOException)
            ? 'Database operation failed. Please try again.'
            : $e->getMessage();
        error_log("Payment center notify error: " . $e->getMessage());
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_status') {
    try {
        if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
            throw new Exception('Security validation failed. Please refresh the page and try again.');
        }
        $id = (int) $_POST['transaction_id'];
        $status = $_POST['status'];
        $adminId = $_SESSION['user_id'] ?? null;
        $result = processPaymentStatusUpdate($id, $status, $adminId, [
            'no_processed_at' => isset($_POST['no_processed_at'])
        ]);
        if ($result['success']) {
            $success = $result['message'];
        } else {
            throw new Exception($result['message']);
        }
    } catch (Exception $e) {
        if ($db && $db->inTransaction()) {
            $db->rollBack();
        }
        $error = ($e instanceof PDOException)
            ? 'Database operation failed. Please try again.'
            : $e->getMessage();
        error_log("Payment center update error: " . $e->getMessage());
    }
}

$where = [];
$params = [];
$statusFilter = $_GET['status'] ?? '';
$providerFilter = $_GET['provider'] ?? '';
$methodFilter = $_GET['payment_method'] ?? '';
$dateFrom = $_GET['date_from'] ?? '';
$dateTo = $_GET['date_to'] ?? '';
$search = trim($_GET['search'] ?? '');

if ($statusFilter !== '') {
    $where[] = "pt.status = ?";
    $params[] = $statusFilter;
}
if ($providerFilter !== '') {
    $where[] = "pm.provider = ?";
    $params[] = $providerFilter;
}
if ($methodFilter !== '') {
    $where[] = "pm.id = ?";
    $params[] = (int) $methodFilter;
}
if ($dateFrom !== '') {
    $where[] = "DATE(pt.created_at) >= ?";
    $params[] = $dateFrom;
}
if ($dateTo !== '') {
    $where[] = "DATE(pt.created_at) <= ?";
    $params[] = $dateTo;
}
if ($search !== '') {
    $where[] = "(pt.transaction_id LIKE ? OR u.email LIKE ? OR CONCAT(u.first_name, ' ', u.last_name) LIKE ?)";
    $params[] = '%' . $search . '%';
    $params[] = '%' . $search . '%';
    $params[] = '%' . $search . '%';
}

$whereClause = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

$stats = [
    'total' => 0,
    'pending' => 0,
    'processing' => 0,
    'completed' => 0,
    'failed' => 0,
    'cancelled' => 0,
    'refunded' => 0,
    'rejected' => 0,
    'chargeback' => 0
];

try {
    $statsQuery = "
        SELECT
            COUNT(*) as total,
            SUM(CASE WHEN pt.status = 'pending' THEN 1 ELSE 0 END) as pending,
            SUM(CASE WHEN pt.status = 'processing' THEN 1 ELSE 0 END) as processing,
            SUM(CASE WHEN pt.status = 'completed' THEN 1 ELSE 0 END) as completed,
            SUM(CASE WHEN pt.status = 'failed' THEN 1 ELSE 0 END) as failed,
            SUM(CASE WHEN pt.status = 'cancelled' THEN 1 ELSE 0 END) as cancelled,
            SUM(CASE WHEN pt.status = 'refunded' THEN 1 ELSE 0 END) as refunded,
            SUM(CASE WHEN pt.status = 'rejected' THEN 1 ELSE 0 END) as rejected,
            SUM(CASE WHEN pt.status = 'chargeback' THEN 1 ELSE 0 END) as chargeback
        FROM payment_transactions pt
        LEFT JOIN users u ON pt.user_id = u.id
        LEFT JOIN payment_methods pm ON pt.payment_method_id = pm.id
        $whereClause
    ";
    $stmt = $db->prepare($statsQuery);
    $stmt->execute($params);
    $stats = $stmt->fetch(PDO::FETCH_ASSOC) ?: $stats;
} catch (Exception $e) {
    error_log("Payment center stats error: " . $e->getMessage());
}

$transactions = [];
try {
    $query = "
        SELECT pt.*, u.first_name, u.last_name, u.email, u.current_plan_id,
               sp.name as plan_name, pm.name as payment_method_name, pm.provider
        FROM payment_transactions pt
        LEFT JOIN users u ON pt.user_id = u.id
        LEFT JOIN subscription_plans sp ON pt.plan_id = sp.id
        LEFT JOIN payment_methods pm ON pt.payment_method_id = pm.id
        $whereClause
        ORDER BY pt.created_at DESC
    ";
    $stmt = $db->prepare($query);
    $stmt->execute($params);
    $transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    error_log("Payment center fetch error: " . $e->getMessage());
}

$paymentMethods = [];
try {
    $stmt = $db->query("SELECT id, name, provider FROM payment_methods ORDER BY sort_order ASC, name ASC");
    $paymentMethods = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $paymentMethods = [];
}

$auditLogs = [];
try {
    $stmt = $db->prepare("
        SELECT al.*, u.username, u.first_name, u.last_name
        FROM audit_logs al
        LEFT JOIN users u ON al.user_id = u.id
        WHERE al.action IN ('payment_status_updated', 'payment_notice_sent')
        ORDER BY al.created_at DESC
        LIMIT 20
    ");
    $stmt->execute();
    $auditLogs = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $auditLogs = [];
}

$printQuery = http_build_query([
    'status' => $statusFilter,
    'provider' => $providerFilter,
    'payment_method' => $methodFilter,
    'date_from' => $dateFrom,
    'date_to' => $dateTo,
    'search' => $search
]);
$printUrl = 'payment_center_print.php' . ($printQuery ? '?' . $printQuery : '');
$pdfUrl = 'payment_center_print.php' . ($printQuery ? '?' . $printQuery . '&pdf=1' : '?pdf=1');

$pendingCount = (int) ($stats['pending'] ?? 0);
$failedCount = (int) ($stats['failed'] ?? 0) + (int) ($stats['cancelled'] ?? 0) + (int) ($stats['refunded'] ?? 0);
?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800"><?php echo $pageTitle; ?></h1>
        <p class="text-gray-600 mt-2">Unified payments and subscription approvals</p>
    </div>

    <?php if ($error): ?>
        <div class="bg-red-50 text-red-700 p-4 rounded-lg mb-6 flex items-center">
            <i class="fas fa-exclamation-circle mr-2"></i>
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="bg-green-50 text-green-700 p-4 rounded-lg mb-6 flex items-center">
            <i class="fas fa-check-circle mr-2"></i>
            <?php echo htmlspecialchars($success); ?>
        </div>
    <?php endif; ?>

    <?php if ($pendingCount > 0 || $failedCount > 0): ?>
        <div class="bg-yellow-50 text-yellow-800 p-4 rounded-lg mb-6 flex items-center justify-between">
            <div class="flex items-center">
                <i class="fas fa-exclamation-triangle mr-2"></i>
                <span>
                    Pending approvals: <?php echo $pendingCount; ?> • Failed/Cancelled/Refunded: <?php echo $failedCount; ?>
                </span>
            </div>
            <div class="flex items-center gap-3 text-sm">
                <a class="underline" href="<?php echo basename($_SERVER['PHP_SELF']); ?>?status=pending">View pending</a>
                <a class="underline" href="<?php echo basename($_SERVER['PHP_SELF']); ?>?status=failed">View failed</a>
            </div>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="bg-blue-100 p-3 rounded-full">
                    <i class="fas fa-receipt text-blue-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Total</p>
                    <p class="text-2xl font-bold text-gray-800"><?php echo (int) $stats['total']; ?></p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="bg-yellow-100 p-3 rounded-full">
                    <i class="fas fa-hourglass-half text-yellow-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Pending</p>
                    <p class="text-2xl font-bold text-gray-800"><?php echo (int) $stats['pending']; ?></p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="bg-green-100 p-3 rounded-full">
                    <i class="fas fa-check-circle text-green-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Completed</p>
                    <p class="text-2xl font-bold text-gray-800"><?php echo (int) $stats['completed']; ?></p>
                </div>
            </div>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="bg-red-100 p-3 rounded-full">
                    <i class="fas fa-times-circle text-red-600"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm text-gray-600">Failed/Cancelled</p>
                    <p class="text-2xl font-bold text-gray-800">
                        <?php echo (int) $stats['failed'] + (int) $stats['cancelled'] + (int) $stats['refunded'] + (int) $stats['rejected'] + (int) $stats['chargeback']; ?>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-4 items-end">
            <div>
                <label class="block text-sm font-medium text-gray-700">Status</label>
                <select name="status"
                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    <option value="">All</option>
                    <?php foreach (['pending', 'processing', 'completed', 'failed', 'cancelled', 'refunded', 'rejected', 'chargeback'] as $statusOption): ?>
                        <option value="<?php echo $statusOption; ?>" <?php echo $statusFilter === $statusOption ? 'selected' : ''; ?>>
                            <?php echo ucfirst($statusOption); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Provider</label>
                <select name="provider"
                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    <option value="">All</option>
                    <option value="manual" <?php echo $providerFilter === 'manual' ? 'selected' : ''; ?>>Manual</option>
                    <option value="bank_transfer" <?php echo $providerFilter === 'bank_transfer' ? 'selected' : ''; ?>>
                        Bank Transfer</option>
                    <option value="stripe" <?php echo $providerFilter === 'stripe' ? 'selected' : ''; ?>>Stripe</option>
                    <option value="paypal" <?php echo $providerFilter === 'paypal' ? 'selected' : ''; ?>>PayPal</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Payment Method</label>
                <select name="payment_method"
                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    <option value="">All</option>
                    <?php foreach ($paymentMethods as $method): ?>
                        <option value="<?php echo (int) $method['id']; ?>" <?php echo $methodFilter !== '' && (int) $methodFilter === (int) $method['id'] ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($method['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Date From</label>
                <input type="date" name="date_from" value="<?php echo htmlspecialchars($dateFrom); ?>"
                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Date To</label>
                <input type="date" name="date_to" value="<?php echo htmlspecialchars($dateTo); ?>"
                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Search</label>
                <input type="text" name="search" value="<?php echo htmlspecialchars($search); ?>"
                    placeholder="Email or TXN"
                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div class="lg:col-span-6 flex gap-3">
                <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium transition-colors duration-200">
                    <i class="fas fa-filter mr-2"></i>Apply Filters
                </button>
                <a href="<?php echo basename($_SERVER['PHP_SELF']); ?>"
                    class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg font-medium transition-colors duration-200">
                    <i class="fas fa-times mr-2"></i>Clear
                </a>

                <a href="<?php echo htmlspecialchars($printUrl); ?>" target="_blank"
                    class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg font-medium transition-colors duration-200">
                    <i class="fas fa-print mr-2"></i>Print
                </a>
                <a href="<?php echo htmlspecialchars($pdfUrl); ?>" target="_blank"
                    class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg font-medium transition-colors duration-200">
                    <i class="fas fa-file-pdf mr-2"></i>Export PDF
                </a>
            </div>
        </form>

        <!-- Separate Export Form to avoid nesting -->
        <form method="POST" class="mt-4">
            <input type="hidden" name="action" value="export_csv">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
            <input type="hidden" name="status" value="<?php echo htmlspecialchars($statusFilter); ?>">
            <input type="hidden" name="provider" value="<?php echo htmlspecialchars($providerFilter); ?>">
            <input type="hidden" name="payment_method" value="<?php echo htmlspecialchars($methodFilter); ?>">
            <input type="hidden" name="date_from" value="<?php echo htmlspecialchars($dateFrom); ?>">
            <input type="hidden" name="date_to" value="<?php echo htmlspecialchars($dateTo); ?>">
            <input type="hidden" name="search" value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit"
                class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium transition-colors duration-200">
                <i class="fas fa-download mr-2"></i>Export CSV
            </button>
        </form>
    </div>

    <div class="bg-white rounded-lg shadow-md overflow-hidden mb-8">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-xl font-semibold text-gray-800">Transactions</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Transaction</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Student</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Plan
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Payment</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Amount</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php if (empty($transactions)): ?>
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-gray-500">No transactions found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($transactions as $transaction): ?>
                            <?php
                            $status = $transaction['status'] ?? '';
                            $amount = (float) ($transaction['amount'] ?? 0);
                            $currency = $transaction['currency'] ?? 'SAR';
                            $fullName = trim(($transaction['first_name'] ?? '') . ' ' . ($transaction['last_name'] ?? ''));
                            $isBankTransfer = in_array($transaction['provider'] ?? '', ['manual', 'bank_transfer'], true);
                            ?>
                            <tr>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-semibold text-gray-900">
                                        <?php echo htmlspecialchars($transaction['transaction_id'] ?? 'N/A'); ?>
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        <?php echo htmlspecialchars($transaction['created_at'] ?? ''); ?>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-semibold text-gray-900">
                                        <?php echo htmlspecialchars($fullName ?: 'Unknown'); ?>
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        <?php echo htmlspecialchars($transaction['email'] ?? ''); ?>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700">
                                    <?php echo htmlspecialchars($transaction['plan_name'] ?? 'N/A'); ?>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700">
                                    <?php echo htmlspecialchars($transaction['payment_method_name'] ?? 'N/A'); ?>
                                </td>
                                <td class="px-6 py-4 text-sm font-semibold text-gray-800">
                                    <?php echo formatCurrency($amount, $currency); ?>
                                </td>
                                <td class="px-6 py-4">
                                    <span
                                        class="px-2 py-1 text-xs font-medium rounded-full
                                        <?php echo $status === 'completed' ? 'bg-green-100 text-green-800' : ($status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800'); ?>">
                                        <?php echo ucfirst($status); ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-col gap-2">
                                        <form method="POST" class="flex gap-2 items-center">
                                            <input type="hidden" name="action" value="update_status">
                                            <input type="hidden" name="transaction_id"
                                                value="<?php echo (int) $transaction['id']; ?>">
                                            <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                                            <select name="status" class="px-3 py-1 border border-gray-300 rounded-md text-xs">
                                                <?php foreach (['pending', 'processing', 'completed', 'failed', 'cancelled', 'refunded', 'rejected', 'chargeback'] as $statusOption): ?>
                                                    <option value="<?php echo $statusOption; ?>" <?php echo $statusOption === $status ? 'selected' : ''; ?>>
                                                        <?php echo ucfirst($statusOption); ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <button type="submit"
                                                class="px-3 py-1 bg-blue-600 text-white rounded-md text-xs">Update</button>
                                        </form>
                                        <?php if ($isBankTransfer): ?>
                                            <form method="POST">
                                                <input type="hidden" name="action" value="notify_not_received">
                                                <input type="hidden" name="transaction_id"
                                                    value="<?php echo (int) $transaction['id']; ?>">
                                                <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                                                <button type="submit"
                                                    class="px-3 py-1 bg-red-600 text-white rounded-md text-xs">Notify Not
                                                    Received</button>
                                            </form>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-xl font-semibold text-gray-800">Payment Audit Logs</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Action</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Admin
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Details</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php if (empty($auditLogs)): ?>
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-gray-500">No audit logs found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($auditLogs as $log): ?>
                            <?php
                            $adminName = trim(($log['first_name'] ?? '') . ' ' . ($log['last_name'] ?? ''));
                            $details = $log['details'] ? json_decode($log['details'], true) : [];

                            // Format action name with icon
                            $actionMap = [
                                'payment_status_updated' => ['icon' => 'fa-sync-alt', 'label' => 'Payment Status Updated', 'color' => 'text-blue-600'],
                                'payment_notice_sent' => ['icon' => 'fa-envelope', 'label' => 'Payment Notice Sent', 'color' => 'text-purple-600'],
                                'subscription_activated' => ['icon' => 'fa-check-circle', 'label' => 'Subscription Activated', 'color' => 'text-green-600'],
                                'subscription_cancelled' => ['icon' => 'fa-times-circle', 'label' => 'Subscription Cancelled', 'color' => 'text-red-600'],
                                'refund_processed' => ['icon' => 'fa-undo', 'label' => 'Refund Processed', 'color' => 'text-orange-600'],
                            ];
                            $actionKey = $log['action'] ?? '';
                            $actionInfo = $actionMap[$actionKey] ?? [
                                'icon' => 'fa-info-circle',
                                'label' => ucwords(str_replace('_', ' ', $actionKey)),
                                'color' => 'text-gray-600'
                            ];
                            ?>
                            <tr>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-2">
                                        <i
                                            class="fas <?php echo $actionInfo['icon']; ?> <?php echo $actionInfo['color']; ?>"></i>
                                        <span
                                            class="text-sm font-medium text-gray-900"><?php echo htmlspecialchars($actionInfo['label']); ?></span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700">
                                    <?php echo htmlspecialchars($adminName ?: ($log['username'] ?? 'System')); ?>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-700">
                                    <?php if (!empty($details)): ?>
                                        <div class="flex flex-wrap gap-2">
                                            <?php foreach ($details as $key => $value): ?>
                                                <span
                                                    class="inline-flex items-center px-2 py-1 rounded-md text-xs font-medium bg-gray-100 text-gray-800">
                                                    <span
                                                        class="text-gray-500 mr-1"><?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $key))); ?>:</span>
                                                    <?php if ($key === 'status'): ?>
                                                        <span
                                                            class="<?php echo $value === 'completed' ? 'text-green-600' : ($value === 'failed' ? 'text-red-600' : 'text-yellow-600'); ?> font-semibold">
                                                            <?php echo htmlspecialchars(ucfirst($value)); ?>
                                                        </span>
                                                    <?php else: ?>
                                                        <?php echo htmlspecialchars($value); ?>
                                                    <?php endif; ?>
                                                </span>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-gray-400">-</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500"><?php echo htmlspecialchars($log['created_at']); ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
