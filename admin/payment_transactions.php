<?php
/**
 * Payment Transactions History
 * Admin interface for viewing payment transaction history
 */

require_once '../includes/auth.php';
checkRole('admin');
header('Location: payment_center.php');
exit;
require_once '../includes/email_functions.php';
require_once '../includes/subscription_functions.php';
require_once '../includes/csrf.php';

$pageTitle = 'Payment Transactions';
require_once '../includes/header.php';

$db = getDB();
$error = '';
$success = '';
$csrfToken = generateCSRFToken();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'notify_not_received') {
    try {
        if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
            throw new Exception('Security validation failed. Please refresh the page and try again.');
        }
        $id = (int) $_POST['transaction_id'];
        $stmt = $db->prepare("
            SELECT pt.*, pm.provider, u.email, u.first_name, u.last_name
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
        $error = $e->getMessage();
        error_log("Payment transactions notify error: " . $e->getMessage());
    }
}

// Handle status update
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
        $error = $e->getMessage();
        error_log("Payment transactions error: " . $e->getMessage());
    }
}

// Build query with filters
$where = [];
$params = [];

if (isset($_GET['status']) && !empty($_GET['status'])) {
    $where[] = "pt.status = ?";
    $params[] = $_GET['status'];
}

if (isset($_GET['payment_method']) && !empty($_GET['payment_method'])) {
    $where[] = "pm.id = ?";
    $params[] = (int) $_GET['payment_method'];
}

if (isset($_GET['provider']) && !empty($_GET['provider'])) {
    $where[] = "pm.provider = ?";
    $params[] = $_GET['provider'];
}

if (isset($_GET['date_from']) && !empty($_GET['date_from'])) {
    $where[] = "DATE(pt.created_at) >= ?";
    $params[] = $_GET['date_from'];
}

if (isset($_GET['date_to']) && !empty($_GET['date_to'])) {
    $where[] = "DATE(pt.created_at) <= ?";
    $params[] = $_GET['date_to'];
}

$whereClause = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

// Fetch payment transactions with related data
try {
    $query = "SELECT pt.*, u.first_name, u.last_name, u.email, pm.name as payment_method_name, pm.provider
              FROM payment_transactions pt
              LEFT JOIN users u ON pt.user_id = u.id
              LEFT JOIN payment_methods pm ON pt.payment_method_id = pm.id
              $whereClause
              ORDER BY pt.created_at DESC";

    $stmt = $db->prepare($query);
    $stmt->execute($params);
    $transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    error_log("Error fetching payment transactions: " . $e->getMessage());
    $transactions = [];
}

// Fetch payment methods for filter
try {
    $stmt = $db->query("SELECT id, name FROM payment_methods ORDER BY name");
    $paymentMethods = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $paymentMethods = [];
}

// Calculate summary statistics
try {
    $statsQuery = "SELECT
        COUNT(*) as total_transactions,
        SUM(CASE WHEN status = 'completed' THEN amount ELSE 0 END) as total_revenue,
        AVG(CASE WHEN status = 'completed' THEN amount ELSE NULL END) as avg_transaction,
        COUNT(CASE WHEN status = 'completed' THEN 1 END) as completed_transactions,
        COUNT(CASE WHEN status = 'failed' THEN 1 END) as failed_transactions,
        COUNT(CASE WHEN status = 'pending' THEN 1 END) as pending_transactions
        FROM payment_transactions pt $whereClause";

    $stmt = $db->prepare($statsQuery);
    $stmt->execute($params);
    $stats = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $stats = [
        'total_transactions' => 0,
        'total_revenue' => 0,
        'avg_transaction' => 0,
        'completed_transactions' => 0,
        'failed_transactions' => 0,
        'pending_transactions' => 0
    ];
}
?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800"><?php echo $pageTitle; ?></h1>
        <p class="text-gray-600 mt-2">View and manage payment transaction history</p>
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

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-2 bg-blue-100 rounded-lg">
                    <i class="fas fa-credit-card text-blue-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Transactions</p>
                    <p class="text-2xl font-bold text-gray-900">
                        <?php echo number_format($stats['total_transactions']); ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-2 bg-green-100 rounded-lg">
                    <i class="fas fa-dollar-sign text-green-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Revenue</p>
                    <p class="text-2xl font-bold text-gray-900">
                        $<?php echo number_format($stats['total_revenue'], 2); ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-2 bg-purple-100 rounded-lg">
                    <i class="fas fa-chart-line text-purple-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Avg Transaction</p>
                    <p class="text-2xl font-bold text-gray-900">
                        $<?php echo number_format($stats['avg_transaction'], 2); ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-2 bg-yellow-100 rounded-lg">
                    <i class="fas fa-clock text-yellow-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Pending</p>
                    <p class="text-2xl font-bold text-gray-900">
                        <?php echo number_format($stats['pending_transactions']); ?>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Filters -->
    <div class="bg-white rounded-lg shadow-md p-4 mb-6 flex flex-wrap gap-3">
        <a href="<?php echo basename($_SERVER['PHP_SELF']); ?>?status=pending"
            class="px-4 py-2 rounded-lg text-sm font-medium bg-yellow-100 text-yellow-800 hover:bg-yellow-200">
            Pending
        </a>
        <a href="<?php echo basename($_SERVER['PHP_SELF']); ?>?status=processing"
            class="px-4 py-2 rounded-lg text-sm font-medium bg-blue-100 text-blue-800 hover:bg-blue-200">
            Processing
        </a>
        <a href="<?php echo basename($_SERVER['PHP_SELF']); ?>?status=completed"
            class="px-4 py-2 rounded-lg text-sm font-medium bg-green-100 text-green-800 hover:bg-green-200">
            Completed
        </a>
        <a href="<?php echo basename($_SERVER['PHP_SELF']); ?>?status=pending&provider=manual"
            class="px-4 py-2 rounded-lg text-sm font-medium bg-gray-100 text-gray-800 hover:bg-gray-200">
            Pending Manual
        </a>
        <a href="<?php echo basename($_SERVER['PHP_SELF']); ?>?status=pending&provider=bank_transfer"
            class="px-4 py-2 rounded-lg text-sm font-medium bg-gray-100 text-gray-800 hover:bg-gray-200">
            Pending Bank Transfers
        </a>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-lg font-semibold text-gray-800 mb-4">Filters</h2>
        <form method="get" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Status</label>
                <select name="status"
                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    <option value="">All Statuses</option>
                    <option value="pending" <?php echo (isset($_GET['status']) && $_GET['status'] === 'pending') ? 'selected' : ''; ?>>Pending</option>
                    <option value="processing" <?php echo (isset($_GET['status']) && $_GET['status'] === 'processing') ? 'selected' : ''; ?>>Processing</option>
                    <option value="completed" <?php echo (isset($_GET['status']) && $_GET['status'] === 'completed') ? 'selected' : ''; ?>>Completed</option>
                    <option value="failed" <?php echo (isset($_GET['status']) && $_GET['status'] === 'failed') ? 'selected' : ''; ?>>Failed</option>
                    <option value="cancelled" <?php echo (isset($_GET['status']) && $_GET['status'] === 'cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                    <option value="refunded" <?php echo (isset($_GET['status']) && $_GET['status'] === 'refunded') ? 'selected' : ''; ?>>Refunded</option>
                    <option value="rejected" <?php echo (isset($_GET['status']) && $_GET['status'] === 'rejected') ? 'selected' : ''; ?>>Rejected</option>
                    <option value="chargeback" <?php echo (isset($_GET['status']) && $_GET['status'] === 'chargeback') ? 'selected' : ''; ?>>Chargeback</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Payment Method</label>
                <select name="payment_method"
                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    <option value="">All Methods</option>
                    <?php foreach ($paymentMethods as $method): ?>
                        <option value="<?php echo $method['id']; ?>" <?php echo (isset($_GET['payment_method']) && $_GET['payment_method'] == $method['id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($method['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">From Date</label>
                <input type="date" name="date_from" value="<?php echo htmlspecialchars($_GET['date_from'] ?? ''); ?>"
                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">To Date</label>
                <input type="date" name="date_to" value="<?php echo htmlspecialchars($_GET['date_to'] ?? ''); ?>"
                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
            </div>

            <div class="md:col-span-2 lg:col-span-4 flex space-x-4">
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

    <!-- Transactions Table -->
    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-xl font-semibold text-gray-800">Transactions</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Transaction ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Payment Method</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Amount</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date
                        </th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php foreach ($transactions as $transaction): ?>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">
                                    <?php echo htmlspecialchars($transaction['transaction_id'] ?? 'N/A'); ?>
                                </div>
                                <div class="text-sm text-gray-500">ID: <?php echo $transaction['id']; ?></div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">
                                    <?php echo htmlspecialchars(($transaction['first_name'] ?? '') . ' ' . ($transaction['last_name'] ?? '')); ?>
                                </div>
                                <div class="text-sm text-gray-500">
                                    <?php echo htmlspecialchars($transaction['email'] ?? ''); ?>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">
                                    <?php echo htmlspecialchars($transaction['payment_method_name'] ?? 'Unknown'); ?>
                                </div>
                                <div class="text-sm text-gray-500">
                                    <?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $transaction['provider'] ?? ''))); ?>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">
                                    <?php echo htmlspecialchars($transaction['currency']); ?>
                                    <?php echo number_format($transaction['amount'], 2); ?>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php
                                $statusColors = [
                                    'pending' => 'bg-yellow-100 text-yellow-800',
                                    'processing' => 'bg-blue-100 text-blue-800',
                                    'completed' => 'bg-green-100 text-green-800',
                                    'failed' => 'bg-red-100 text-red-800',
                                    'cancelled' => 'bg-gray-100 text-gray-800',
                                    'refunded' => 'bg-purple-100 text-purple-800',
                                    'rejected' => 'bg-red-100 text-red-800',
                                    'chargeback' => 'bg-rose-100 text-rose-800'
                                ];
                                $statusColor = $statusColors[$transaction['status']] ?? 'bg-gray-100 text-gray-800';
                                ?>
                                <span
                                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo $statusColor; ?>">
                                    <?php echo ucfirst($transaction['status']); ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <div><?php echo date('M j, Y', strtotime($transaction['created_at'])); ?></div>
                                <div class="text-xs"><?php echo date('H:i:s', strtotime($transaction['created_at'])); ?>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <button onclick="viewTransaction(<?php echo $transaction['id']; ?>)"
                                    class="text-blue-600 hover:text-blue-900 mr-4">
                                    <i class="fas fa-eye"></i> View
                                </button>
                                <button
                                    onclick="updateStatus(<?php echo $transaction['id']; ?>, '<?php echo $transaction['status']; ?>')"
                                    class="text-green-600 hover:text-green-900">
                                    <i class="fas fa-edit"></i> Update Status
                                </button>
                                <?php
                                $isBankTransfer = ($transaction['provider'] ?? '') === 'bank_transfer' || ($transaction['provider'] ?? '') === 'manual';
                                $canNotify = $isBankTransfer && in_array($transaction['status'], ['pending', 'processing'], true);
                                ?>
                                <?php if ($canNotify): ?>
                                    <form method="post" class="inline"
                                        onsubmit="return confirm('Approve this bank transfer and activate subscription?');">
                                        <input type="hidden" name="action" value="update_status">
                                        <input type="hidden" name="transaction_id" value="<?php echo $transaction['id']; ?>">
                                        <input type="hidden" name="status" value="completed">
                                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
                                        <button type="submit" class="text-emerald-600 hover:text-emerald-900 ml-4">
                                            <i class="fas fa-check-circle"></i> Approve
                                        </button>
                                    </form>
                                    <form method="post" class="inline"
                                        onsubmit="return confirm('Send a bank transfer not received notice?');">
                                        <input type="hidden" name="action" value="notify_not_received">
                                        <input type="hidden" name="transaction_id" value="<?php echo $transaction['id']; ?>">
                                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
                                        <button type="submit" class="text-red-600 hover:text-red-900 ml-4">
                                            <i class="fas fa-envelope"></i> Notify Not Received
                                        </button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php if (empty($transactions)): ?>
            <div class="px-6 py-4 text-center text-gray-500">
                No transactions found matching the current filters.
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Transaction Details Modal -->
<div id="transactionModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div
        class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white max-h-96 overflow-y-auto">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Transaction Details</h3>
                <button onclick="closeModal('transactionModal')" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div id="transactionDetails">
                <!-- Transaction details will be loaded here -->
            </div>
        </div>
    </div>
</div>

<!-- Update Status Modal -->
<div id="statusModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-medium text-gray-900">Update Transaction Status</h3>
                <button onclick="closeModal('statusModal')" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <form method="post" id="statusForm">
                <input type="hidden" name="action" value="update_status">
                <input type="hidden" name="transaction_id" id="statusTransactionId">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">New Status</label>
                    <select name="status" id="statusSelect"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="pending">Pending</option>
                        <option value="processing">Processing</option>
                        <option value="completed">Completed</option>
                        <option value="failed">Failed</option>
                        <option value="cancelled">Cancelled</option>
                        <option value="refunded">Refunded</option>
                        <option value="rejected">Rejected</option>
                        <option value="chargeback">Chargeback</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="flex items-center">
                        <input type="checkbox" name="no_processed_at" id="noProcessedAt"
                            class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                        <span class="ml-2 text-sm text-gray-700">Don't update processed timestamp</span>
                    </label>
                </div>

                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeModal('statusModal')"
                        class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Cancel
                    </button>
                    <button type="submit"
                        class="px-4 py-2 bg-blue-600 border border-transparent rounded-md text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Update Status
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

    function viewTransaction(id) {
        fetch(`get_transaction_details.php?id=${id}`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const transaction = data.transaction;
                    const detailsHtml = `
                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div><strong>Transaction ID:</strong> ${transaction.transaction_id || 'N/A'}</div>
                            <div><strong>Internal ID:</strong> ${transaction.id}</div>
                            <div><strong>User:</strong> ${transaction.first_name || ''} ${transaction.last_name || ''}</div>
                            <div><strong>Email:</strong> ${transaction.email || ''}</div>
                            <div><strong>Payment Method:</strong> ${transaction.payment_method_name || 'Unknown'}</div>
                            <div><strong>Provider:</strong> ${transaction.provider || 'Unknown'}</div>
                            <div><strong>Amount:</strong> ${transaction.currency} ${parseFloat(transaction.amount).toFixed(2)}</div>
                            <div><strong>Status:</strong> <span class="px-2 py-1 rounded text-xs font-medium ${transaction.status === 'completed' ? 'bg-green-100 text-green-800' :
                            transaction.status === 'failed' ? 'bg-red-100 text-red-800' :
                                transaction.status === 'pending' ? 'bg-yellow-100 text-yellow-800' :
                                    'bg-gray-100 text-gray-800'
                        }">${transaction.status}</span></div>
                            <div><strong>Created:</strong> ${new Date(transaction.created_at).toLocaleString()}</div>
                            <div><strong>Processed:</strong> ${transaction.processed_at ? new Date(transaction.processed_at).toLocaleString() : 'Not processed'}</div>
                        </div>
                        ${transaction.payment_data ? `
                            <div>
                                <strong>Payment Data:</strong>
                                <pre class="mt-2 p-2 bg-gray-100 rounded text-xs overflow-x-auto">${JSON.stringify(JSON.parse(transaction.payment_data), null, 2)}</pre>
                            </div>
                        ` : ''}
                    </div>
                `;
                    document.getElementById('transactionDetails').innerHTML = detailsHtml;
                    document.getElementById('transactionModal').classList.remove('hidden');
                } else {
                    alert('Error loading transaction details');
                }
            })
            .catch(error => {
                alert('Error loading transaction details');
                console.error('Error:', error);
            });
    }

    function updateStatus(id, currentStatus) {
        document.getElementById('statusTransactionId').value = id;
        document.getElementById('statusSelect').value = currentStatus;
        document.getElementById('noProcessedAt').checked = false;
        document.getElementById('statusModal').classList.remove('hidden');
    }

    // Close modals when clicking outside
    document.getElementById('transactionModal').addEventListener('click', function (e) {
        if (e.target === this) {
            closeModal('transactionModal');
        }
    });

    document.getElementById('statusModal').addEventListener('click', function (e) {
        if (e.target === this) {
            closeModal('statusModal');
        }
    });
</script>

<?php require_once '../includes/footer.php'; ?>
