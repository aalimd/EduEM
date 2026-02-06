<?php
require_once '../includes/auth.php';
checkRole('admin');
header('Location: payment_center.php');
exit;
require_once '../includes/email_functions.php';
require_once '../includes/subscription_functions.php';
require_once '../includes/csrf.php';

$pageTitle = 'Subscription Orders';
require_once '../includes/header.php';

$db = getDB();
$error = '';
$success = '';
$csrfToken = generateCSRFToken();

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
        error_log("Subscription orders error: " . $e->getMessage());
    }
}

$where = ["(u.current_plan_id IS NOT NULL OR pt.subscription_id IS NOT NULL)"];
$params = [];

if (isset($_GET['status']) && $_GET['status'] !== '') {
    $where[] = "pt.status = ?";
    $params[] = $_GET['status'];
}

if (isset($_GET['provider']) && $_GET['provider'] !== '') {
    $where[] = "pm.provider = ?";
    $params[] = $_GET['provider'];
}

if (isset($_GET['date_from']) && $_GET['date_from'] !== '') {
    $where[] = "DATE(pt.created_at) >= ?";
    $params[] = $_GET['date_from'];
}

if (isset($_GET['date_to']) && $_GET['date_to'] !== '') {
    $where[] = "DATE(pt.created_at) <= ?";
    $params[] = $_GET['date_to'];
}

$whereClause = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

$stats = [
    'total' => 0,
    'pending' => 0,
    'processing' => 0,
    'completed' => 0
];

try {
    $statsQuery = "
        SELECT
            COUNT(*) as total,
            SUM(CASE WHEN pt.status = 'pending' THEN 1 ELSE 0 END) as pending,
            SUM(CASE WHEN pt.status = 'processing' THEN 1 ELSE 0 END) as processing,
            SUM(CASE WHEN pt.status = 'completed' THEN 1 ELSE 0 END) as completed
        FROM payment_transactions pt
        LEFT JOIN users u ON pt.user_id = u.id
        LEFT JOIN payment_methods pm ON pt.payment_method_id = pm.id
        $whereClause
    ";
    $stmt = $db->prepare($statsQuery);
    $stmt->execute($params);
    $stats = $stmt->fetch(PDO::FETCH_ASSOC) ?: $stats;
} catch (Exception $e) {
    error_log("Subscription orders stats error: " . $e->getMessage());
}

$orders = [];
try {
    $query = "
        SELECT pt.*, u.first_name, u.last_name, u.email, u.current_plan_id,
               sp.name as plan_name, pm.name as payment_method_name, pm.provider
        FROM payment_transactions pt
        LEFT JOIN users u ON pt.user_id = u.id
        LEFT JOIN subscription_plans sp ON u.current_plan_id = sp.id
        LEFT JOIN payment_methods pm ON pt.payment_method_id = pm.id
        $whereClause
        ORDER BY pt.created_at DESC
    ";
    $stmt = $db->prepare($query);
    $stmt->execute($params);
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    error_log("Subscription orders fetch error: " . $e->getMessage());
    $orders = [];
}
?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800"><?php echo $pageTitle; ?></h1>
        <p class="text-gray-600 mt-2">Review paid subscriptions and confirm payments</p>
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

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-2 bg-blue-100 rounded-lg">
                    <i class="fas fa-receipt text-blue-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Orders</p>
                    <p class="text-2xl font-bold text-gray-900"><?php echo number_format((int) ($stats['total'] ?? 0)); ?></p>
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
                    <p class="text-2xl font-bold text-gray-900"><?php echo number_format((int) ($stats['pending'] ?? 0)); ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-2 bg-blue-100 rounded-lg">
                    <i class="fas fa-hourglass-half text-blue-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Processing</p>
                    <p class="text-2xl font-bold text-gray-900"><?php echo number_format((int) ($stats['processing'] ?? 0)); ?></p>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center">
                <div class="p-2 bg-green-100 rounded-lg">
                    <i class="fas fa-check-circle text-green-600 text-xl"></i>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Completed</p>
                    <p class="text-2xl font-bold text-gray-900"><?php echo number_format((int) ($stats['completed'] ?? 0)); ?></p>
                </div>
            </div>
        </div>
    </div>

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
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700">Provider</label>
                <select name="provider"
                    class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                    <option value="">All Providers</option>
                    <option value="manual" <?php echo (isset($_GET['provider']) && $_GET['provider'] === 'manual') ? 'selected' : ''; ?>>Manual</option>
                    <option value="bank_transfer" <?php echo (isset($_GET['provider']) && $_GET['provider'] === 'bank_transfer') ? 'selected' : ''; ?>>Bank Transfer</option>
                    <option value="stripe" <?php echo (isset($_GET['provider']) && $_GET['provider'] === 'stripe') ? 'selected' : ''; ?>>Stripe</option>
                    <option value="paypal" <?php echo (isset($_GET['provider']) && $_GET['provider'] === 'paypal') ? 'selected' : ''; ?>>PayPal</option>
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

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-xl font-semibold text-gray-800">Subscription Orders</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Transaction</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Plan</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Payment</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">
                                    <?php echo htmlspecialchars($order['transaction_id'] ?? 'N/A'); ?>
                                </div>
                                <div class="text-sm text-gray-500">ID: <?php echo $order['id']; ?></div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">
                                    <?php echo htmlspecialchars(trim(($order['first_name'] ?? '') . ' ' . ($order['last_name'] ?? ''))); ?>
                                </div>
                                <div class="text-sm text-gray-500">
                                    <?php echo htmlspecialchars($order['email'] ?? ''); ?>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">
                                    <?php echo htmlspecialchars($order['plan_name'] ?? 'Subscription'); ?>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">
                                    <?php echo htmlspecialchars($order['payment_method_name'] ?? 'Unknown'); ?>
                                </div>
                                <div class="text-sm text-gray-500">
                                    <?php echo htmlspecialchars(ucfirst(str_replace('_', ' ', $order['provider'] ?? ''))); ?>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">
                                    <?php echo htmlspecialchars($order['currency']); ?>
                                    <?php echo number_format($order['amount'], 2); ?>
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
                                    'refunded' => 'bg-purple-100 text-purple-800'
                                ];
                                $statusColor = $statusColors[$order['status']] ?? 'bg-gray-100 text-gray-800';
                                ?>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?php echo $statusColor; ?>">
                                    <?php echo ucfirst($order['status']); ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                <div><?php echo date('M j, Y', strtotime($order['created_at'])); ?></div>
                                <div class="text-xs"><?php echo date('H:i:s', strtotime($order['created_at'])); ?></div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <?php if (in_array($order['status'], ['pending', 'processing'], true)): ?>
                                    <button type="button" onclick="openOrderConfirm('<?php echo $order['id']; ?>', 'completed', 'Confirm payment and activate subscription?')" class="text-emerald-600 hover:text-emerald-900">
                                            <i class="fas fa-check-circle"></i> Approve
                                    </button>
                                    <button type="button" onclick="openOrderConfirm('<?php echo $order['id']; ?>', 'failed', 'Reject this payment and keep subscription pending?')" class="text-red-600 hover:text-red-900 ml-4">
                                            <i class="fas fa-times-circle"></i> Reject
                                    </button>
                                <?php else: ?>
                                    <span class="text-gray-400">No actions</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php if (empty($orders)): ?>
            <div class="px-6 py-4 text-center text-gray-500">
                No subscription orders found matching the current filters.
            </div>
        <?php endif; ?>
    </div>
</div>

<form id="orderActionForm" method="post">
    <input type="hidden" name="action" value="update_status">
    <input type="hidden" name="transaction_id" id="orderActionTransactionId" value="">
    <input type="hidden" name="status" id="orderActionStatus" value="">
    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrfToken); ?>">
</form>

<div id="orderConfirmModal" class="fixed inset-0 bg-gray-900 bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen px-4">
        <div class="bg-white rounded-lg shadow-lg w-full max-w-md p-6">
            <div class="text-lg font-semibold text-gray-900 mb-3">Confirm Action</div>
            <div id="orderConfirmMessage" class="text-sm text-gray-600 mb-6"></div>
            <div class="flex justify-end space-x-3">
                <button type="button" onclick="closeOrderConfirm()" class="px-4 py-2 rounded-md border border-gray-300 text-gray-700 hover:bg-gray-50">
                    Cancel
                </button>
                <button type="button" onclick="submitOrderConfirm()" class="px-4 py-2 rounded-md bg-blue-600 text-white hover:bg-blue-700">
                    Confirm
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    function openOrderConfirm(transactionId, status, message) {
        document.getElementById('orderActionTransactionId').value = transactionId;
        document.getElementById('orderActionStatus').value = status;
        document.getElementById('orderConfirmMessage').textContent = message;
        document.getElementById('orderConfirmModal').classList.remove('hidden');
    }

    function closeOrderConfirm() {
        document.getElementById('orderConfirmModal').classList.add('hidden');
    }

    function submitOrderConfirm() {
        document.getElementById('orderActionForm').submit();
    }
</script>
