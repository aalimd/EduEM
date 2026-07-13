<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
require_once '../includes/auth.php';
checkRole('admin');
require_once '../includes/subscription_functions.php';

$db = getDB();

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

$transactions = [];
try {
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
    $transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    $transactions = [];
}

$statusTotals = [
    'pending' => 0,
    'processing' => 0,
    'completed' => 0,
    'failed' => 0,
    'cancelled' => 0,
    'refunded' => 0
];
foreach ($transactions as $transaction) {
    $statusKey = $transaction['status'] ?? '';
    if (isset($statusTotals[$statusKey])) {
        $statusTotals[$statusKey]++;
    }
}

$filtersSummary = [];
if ($statusFilter !== '') {
    $filtersSummary[] = 'Status: ' . $statusFilter;
}
if ($providerFilter !== '') {
    $filtersSummary[] = 'Provider: ' . $providerFilter;
}
if ($methodFilter !== '') {
    $filtersSummary[] = 'Method ID: ' . $methodFilter;
}
if ($dateFrom !== '') {
    $filtersSummary[] = 'From: ' . $dateFrom;
}
if ($dateTo !== '') {
    $filtersSummary[] = 'To: ' . $dateTo;
}
if ($search !== '') {
    $filtersSummary[] = 'Search: ' . $search;
}
$pdfMode = isset($_GET['pdf']) && $_GET['pdf'] === '1';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payments Report</title>
    <?php if (function_exists('renderFaviconTags')) { renderFaviconTags(); } ?>

    <style>
        body {
            font-family: Arial, sans-serif;
            color: #1f2937;
            margin: 24px;
        }

        h1 {
            font-size: 20px;
            margin-bottom: 8px;
        }

        .meta {
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 16px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        th,
        td {
            border: 1px solid #e5e7eb;
            padding: 8px;
            text-align: left;
        }

        th {
            background: #f3f4f6;
            text-transform: uppercase;
            font-size: 11px;
            letter-spacing: 0.04em;
        }

        .badge {
            padding: 2px 6px;
            border-radius: 12px;
            font-size: 11px;
        }

        .status-completed {
            background: #dcfce7;
            color: #166534;
        }

        .status-pending {
            background: #fef9c3;
            color: #854d0e;
        }

        .status-failed {
            background: #fee2e2;
            color: #991b1b;
        }
    </style>
</head>

<body>
    <h1>Payments Report</h1>
    <div class="meta">
        Generated: <?php echo htmlspecialchars(date('Y-m-d H:i:s')); ?> • Records: <?php echo count($transactions); ?>
    </div>
    <?php if (!empty($filtersSummary)): ?>
        <div class="meta">
            Filters: <?php echo htmlspecialchars(implode(' | ', $filtersSummary)); ?>
        </div>
    <?php endif; ?>
    <?php if ($pdfMode): ?>
        <div class="meta">
            Tip: Use your browser Print dialog and select "Save as PDF".
        </div>
    <?php endif; ?>
    <table style="margin-bottom: 16px;">
        <thead>
            <tr>
                <th>Pending</th>
                <th>Processing</th>
                <th>Completed</th>
                <th>Failed</th>
                <th>Cancelled</th>
                <th>Refunded</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><?php echo (int) $statusTotals['pending']; ?></td>
                <td><?php echo (int) $statusTotals['processing']; ?></td>
                <td><?php echo (int) $statusTotals['completed']; ?></td>
                <td><?php echo (int) $statusTotals['failed']; ?></td>
                <td><?php echo (int) $statusTotals['cancelled']; ?></td>
                <td><?php echo (int) $statusTotals['refunded']; ?></td>
            </tr>
        </tbody>
    </table>
    <table>
        <thead>
            <tr>
                <th>Transaction</th>
                <th>Date</th>
                <th>Student</th>
                <th>Email</th>
                <th>Plan</th>
                <th>Method</th>
                <th>Amount</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($transactions)): ?>
                <tr>
                    <td colspan="8">No transactions found.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($transactions as $transaction): ?>
                    <?php
                    $studentName = trim(($transaction['first_name'] ?? '') . ' ' . ($transaction['last_name'] ?? ''));
                    $status = $transaction['status'] ?? '';
                    $statusClass = $status === 'completed' ? 'status-completed' : ($status === 'pending' ? 'status-pending' : 'status-failed');
                    ?>
                    <tr>
                        <td><?php echo htmlspecialchars($transaction['transaction_id'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($transaction['created_at'] ?? ''); ?></td>
                        <td><?php echo htmlspecialchars($studentName ?: 'Unknown'); ?></td>
                        <td><?php echo htmlspecialchars($transaction['email'] ?? ''); ?></td>
                        <td><?php echo htmlspecialchars($transaction['plan_name'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars($transaction['payment_method_name'] ?? 'N/A'); ?></td>
                        <td><?php echo htmlspecialchars(formatCurrency((float) ($transaction['amount'] ?? 0), $transaction['currency'] ?? 'SAR')); ?>
                        </td>
                        <td><span
                                class="badge <?php echo $statusClass; ?>"><?php echo htmlspecialchars(ucfirst($status)); ?></span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
    <script>
        window.onload = function () { window.print(); };
    </script>
</body>

</html>