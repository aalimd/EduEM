<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
// Include-only: must be loaded via subscription control center / API dispatcher.
if (!defined('SUBSCRIPTION_CONTROL_CONTEXT')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    header('X-Robots-Tag: noindex, nofollow');
    exit("403 Forbidden\n");
}

$statusFilter = trim((string) ($_GET['status'] ?? ''));
$providerFilter = trim((string) ($_GET['provider'] ?? ''));
$methodFilter = (int) ($_GET['payment_method'] ?? 0);
$dateFrom = trim((string) ($_GET['date_from'] ?? ''));
$dateTo = trim((string) ($_GET['date_to'] ?? ''));
$search = trim((string) ($_GET['search'] ?? ''));

$filters = [
    'status' => $statusFilter,
    'provider' => $providerFilter,
    'payment_method' => $methodFilter,
    'date_from' => $dateFrom,
    'date_to' => $dateTo,
    'search' => $search,
];

$payments = $service->getPaymentsOverview(200, $filters);
$stats = $service->getPaymentStats($filters);
$paymentMethods = $service->getPaymentMethodsFilterOptions(300);
$paymentAudit = $service->getPaymentAuditOverview(20);

$providerOptions = [];
foreach ($paymentMethods as $method) {
    $provider = strtolower(trim((string) ($method['provider'] ?? '')));
    if ($provider !== '') {
        $providerOptions[$provider] = $provider;
    }
}
if (empty($providerOptions)) {
    $providerOptions = [
        'stripe' => 'stripe',
        'paypal' => 'paypal',
        'bank_transfer' => 'bank_transfer',
        'manual' => 'manual',
        'cash' => 'cash',
        'other' => 'other'
    ];
}
ksort($providerOptions);

$pendingCount = (int) ($stats['pending'] ?? 0);
$failedCount = (int) ($stats['failed'] ?? 0) + (int) ($stats['cancelled'] ?? 0) + (int) ($stats['refunded'] ?? 0);
$statusOptions = ['pending', 'processing', 'completed', 'failed', 'cancelled', 'refunded', 'rejected', 'chargeback'];
$manualReviewOnly = !empty($paymentMethods);
foreach ($paymentMethods as $method) {
    $provider = strtolower(trim((string) ($method['provider'] ?? '')));
    if (in_array($provider, ['stripe', 'paypal'], true)) {
        $manualReviewOnly = false;
        break;
    }
}
?>

<div class="flex items-center justify-between gap-3 mb-4">
    <div>
        <h2 class="text-lg font-bold text-slate-900">Payments</h2>
        <p class="text-sm text-slate-500">Track payment transactions, approve or reject them quickly, and audit the result.</p>
    </div>
    <a class="cc-link" href="payment_center.php"><i class="fas fa-arrow-up-right-from-square"></i>Open Legacy Payment Tools</a>
</div>

<?php if ($pendingCount > 0 || $failedCount > 0): ?>
    <div class="cc-alert mb-4">
        Pending approvals: <strong><?php echo $pendingCount; ?></strong>
        <span class="mx-2">•</span>
        Failed/Cancelled/Refunded: <strong><?php echo $failedCount; ?></strong>
    </div>
<?php endif; ?>

<?php if ($manualReviewOnly): ?>
    <div class="cc-alert mb-4">
        Live self-serve checkout is not enabled. New payment requests arrive here as manual review tasks.
    </div>
<?php endif; ?>

<section class="cc-overview-grid mb-4">
    <article class="cc-overview-card kpi indigo">
        <div class="cc-overview-top">
            <div class="cc-overview-label">Total</div>
            <i class="fas fa-receipt"></i>
        </div>
        <div class="cc-overview-value"><?php echo (int) ($stats['total'] ?? 0); ?></div>
    </article>
    <article class="cc-overview-card kpi amber">
        <div class="cc-overview-top">
            <div class="cc-overview-label">Pending</div>
            <i class="fas fa-hourglass-half"></i>
        </div>
        <div class="cc-overview-value"><?php echo (int) ($stats['pending'] ?? 0); ?></div>
    </article>
    <article class="cc-overview-card kpi emerald">
        <div class="cc-overview-top">
            <div class="cc-overview-label">Completed</div>
            <i class="fas fa-circle-check"></i>
        </div>
        <div class="cc-overview-value"><?php echo (int) ($stats['completed'] ?? 0); ?></div>
    </article>
    <article class="cc-overview-card kpi red">
        <div class="cc-overview-top">
            <div class="cc-overview-label">Failed Bucket</div>
            <i class="fas fa-circle-xmark"></i>
        </div>
        <div class="cc-overview-value"><?php echo $failedCount; ?></div>
    </article>
</section>

<section class="cc-overview-card mb-4">
    <form method="get" class="grid grid-cols-1 md:grid-cols-7 gap-2">
        <input type="hidden" name="tab" value="payments">
        <select name="status" class="border border-slate-300 rounded px-3 py-2 text-sm">
            <option value="">All statuses</option>
            <?php foreach ($statusOptions as $statusOption): ?>
                <option value="<?php echo cc_h($statusOption); ?>" <?php echo $statusFilter === $statusOption ? 'selected' : ''; ?>>
                    <?php echo cc_h($statusOption); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <select name="provider" class="border border-slate-300 rounded px-3 py-2 text-sm">
            <option value="">All providers</option>
            <?php foreach ($providerOptions as $providerOption): ?>
                <option value="<?php echo cc_h($providerOption); ?>" <?php echo $providerFilter === $providerOption ? 'selected' : ''; ?>>
                    <?php echo cc_h($providerOption); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <select name="payment_method" class="border border-slate-300 rounded px-3 py-2 text-sm">
            <option value="">All methods</option>
            <?php foreach ($paymentMethods as $method): ?>
                <?php $methodId = (int) ($method['id'] ?? 0); ?>
                <option value="<?php echo $methodId; ?>" <?php echo $methodFilter === $methodId ? 'selected' : ''; ?>>
                    <?php echo cc_h((string) ($method['name'] ?? 'Method') . ' (' . (string) ($method['provider'] ?? '-') . ')'); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <input type="date" name="date_from" value="<?php echo cc_h($dateFrom); ?>" class="border border-slate-300 rounded px-3 py-2 text-sm">
        <input type="date" name="date_to" value="<?php echo cc_h($dateTo); ?>" class="border border-slate-300 rounded px-3 py-2 text-sm">
        <input type="text" name="search" value="<?php echo cc_h($search); ?>" placeholder="Search transaction or email" class="border border-slate-300 rounded px-3 py-2 text-sm">
        <div class="flex items-center gap-2">
            <button type="submit" class="cc-link">Apply</button>
            <a class="cc-link" href="subscription_control_center.php?tab=payments">Reset</a>
        </div>
    </form>

    <div class="flex flex-wrap items-center gap-2 mt-3">
        <form method="post" action="subscription_control_api.php" class="inline-flex items-center gap-2">
            <?php if (function_exists('csrfTokenField')): ?>
                <?php echo csrfTokenField(); ?>
            <?php endif; ?>
            <input type="hidden" name="action" value="payment_export_csv">
            <input type="hidden" name="status" value="<?php echo cc_h($statusFilter); ?>">
            <input type="hidden" name="provider" value="<?php echo cc_h($providerFilter); ?>">
            <input type="hidden" name="payment_method" value="<?php echo $methodFilter; ?>">
            <input type="hidden" name="date_from" value="<?php echo cc_h($dateFrom); ?>">
            <input type="hidden" name="date_to" value="<?php echo cc_h($dateTo); ?>">
            <input type="hidden" name="search" value="<?php echo cc_h($search); ?>">
            <button type="submit" class="cc-link"><i class="fas fa-file-csv"></i>Export CSV</button>
        </form>
        <a class="cc-link" href="payment_center_print.php?<?php echo cc_h(http_build_query([
            'status' => $statusFilter,
            'provider' => $providerFilter,
            'payment_method' => $methodFilter > 0 ? $methodFilter : '',
            'date_from' => $dateFrom,
            'date_to' => $dateTo,
            'search' => $search
        ])); ?>"><i class="fas fa-print"></i>Print/PDF</a>
    </div>
</section>

<?php if (empty($payments)): ?>
    <div class="cc-alert mb-4">No payment transactions found for the current filter set.</div>
<?php else: ?>
    <div class="cc-table-wrap mb-4">
        <table class="cc-table">
            <thead>
                <tr>
                    <th>Transaction</th>
                    <th>Student</th>
                    <th>Plan</th>
                    <th>Method</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
	                <?php foreach ($payments as $row): ?>
	                    <?php
	                    $status = strtolower((string) ($row['status'] ?? 'unknown'));
                    $statusClass = 'cc-badge-muted';
                    if ($status === 'completed') {
                        $statusClass = 'cc-badge-success';
                    } elseif (in_array($status, ['failed', 'cancelled', 'rejected', 'chargeback'], true)) {
                        $statusClass = 'cc-badge-danger';
                    } elseif (in_array($status, ['pending', 'processing'], true)) {
                        $statusClass = 'cc-badge-warning';
                    }
                    $provider = strtolower(trim((string) ($row['payment_provider'] ?? '')));
                    $methodName = strtolower(trim((string) ($row['payment_method_name'] ?? '')));
	                    $isBankTransfer = in_array($provider, ['bank_transfer', 'manual'], true) ||
	                        ($provider === '' && (str_contains($methodName, 'bank') || str_contains($methodName, 'manual')));
	                    $fullName = trim((string) ($row['first_name'] ?? '') . ' ' . (string) ($row['last_name'] ?? ''));
                        $paymentMeta = function_exists('extractPromotionDetailsFromPaymentData')
                            ? extractPromotionDetailsFromPaymentData($row['payment_data'] ?? '')
                            : [];
                        $promotionCode = trim((string) ($paymentMeta['promotion_code'] ?? ''));
                        $recommendedAction = 'No action needed.';
                        if (in_array($status, ['pending', 'processing'], true)) {
                            $recommendedAction = $isBankTransfer
                                ? 'Review the transfer, then approve or reject it.'
                                : 'Verify the payment, then approve or reject it.';
                        } elseif (in_array($status, ['failed', 'cancelled', 'rejected', 'chargeback'], true)) {
                            $recommendedAction = 'Confirm whether the student should retry or be contacted.';
                        } elseif ($status === 'refunded') {
                            $recommendedAction = 'Keep as historical record unless a replacement payment is needed.';
                        }
	                    ?>
                    <tr>
                        <td>
                            <div class="font-semibold text-slate-900"><?php echo cc_h($row['transaction_id'] ?? ('#' . (int) ($row['id'] ?? 0))); ?></div>
                            <div class="text-xs text-slate-500">#<?php echo (int) ($row['id'] ?? 0); ?></div>
                        </td>
                        <td>
                            <div class="font-semibold text-slate-900"><?php echo cc_h($fullName !== '' ? $fullName : ($row['username'] ?? 'Unknown')); ?></div>
                            <div class="text-xs text-slate-500"><?php echo cc_h($row['email'] ?? '-'); ?></div>
                        </td>
                        <td>
                            <div><?php echo cc_h($row['plan_name'] ?? '-'); ?></div>
                            <?php if ($promotionCode !== ''): ?>
                                <div class="text-xs text-emerald-700 mt-1">Code: <?php echo cc_h($promotionCode); ?></div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="font-semibold text-slate-900"><?php echo cc_h($row['payment_method_name'] ?? '-'); ?></div>
                            <div class="text-xs text-slate-500"><?php echo cc_h($row['payment_provider'] ?? '-'); ?></div>
                        </td>
                        <td><?php echo cc_h(number_format((float) ($row['amount'] ?? 0), 2) . ' ' . ($row['currency'] ?? '')); ?></td>
	                        <td>
                                <span class="cc-badge <?php echo $statusClass; ?>"><?php echo cc_h($status); ?></span>
                                <div class="text-xs text-slate-500 mt-1"><?php echo cc_h($recommendedAction); ?></div>
                            </td>
	                        <td><?php echo cc_h(cc_fmt_datetime($row['created_at'] ?? null)); ?></td>
	                        <td>
	                            <div class="flex flex-wrap gap-1">
                                    <?php if (in_array($status, ['pending', 'processing'], true)): ?>
                                        <form method="post" data-cc-api data-cc-reload="true" data-confirm="Approve this payment and activate the subscription?">
                                            <input type="hidden" name="action" value="payment_status_update">
                                            <input type="hidden" name="transaction_id" value="<?php echo (int) ($row['id'] ?? 0); ?>">
                                            <input type="hidden" name="expected_updated_at" value="<?php echo cc_h((string) ($row['updated_at'] ?? '')); ?>">
                                            <input type="hidden" name="status" value="completed">
                                            <button type="submit" class="cc-link">Approve</button>
                                        </form>
                                        <form method="post" data-cc-api data-cc-reload="true" data-confirm="Reject this payment request?">
                                            <input type="hidden" name="action" value="payment_status_update">
                                            <input type="hidden" name="transaction_id" value="<?php echo (int) ($row['id'] ?? 0); ?>">
                                            <input type="hidden" name="expected_updated_at" value="<?php echo cc_h((string) ($row['updated_at'] ?? '')); ?>">
                                            <input type="hidden" name="status" value="rejected">
                                            <button type="submit" class="cc-link text-red-700 border-red-200 bg-red-50">Reject</button>
                                        </form>
                                    <?php endif; ?>
	                                <form method="post" data-cc-api data-cc-reload="true" class="flex items-center gap-1">
	                                    <input type="hidden" name="action" value="payment_status_update">
	                                    <input type="hidden" name="transaction_id" value="<?php echo (int) ($row['id'] ?? 0); ?>">
                                    <input type="hidden" name="expected_updated_at" value="<?php echo cc_h((string) ($row['updated_at'] ?? '')); ?>">
                                    <select name="status" class="border border-slate-300 rounded px-2 py-1 text-xs">
                                        <?php foreach ($statusOptions as $statusOption): ?>
                                            <option value="<?php echo cc_h($statusOption); ?>" <?php echo $statusOption === $status ? 'selected' : ''; ?>>
                                                <?php echo cc_h($statusOption); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
	                                    <button type="submit" class="cc-link" data-confirm="Update payment status?">Save Status</button>
	                                </form>

                                <?php if ($isBankTransfer): ?>
                                    <form method="post" data-cc-api data-cc-reload="false" data-confirm="Send bank transfer not-received notice?">
                                        <input type="hidden" name="action" value="payment_notify_not_received">
                                        <input type="hidden" name="transaction_id" value="<?php echo (int) ($row['id'] ?? 0); ?>">
                                        <button type="submit" class="cc-link text-red-700 border-red-200 bg-red-50">Notify Not Received</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<section class="cc-overview-card">
    <div class="flex items-center justify-between gap-3 mb-3">
        <div>
            <h3 class="font-semibold text-slate-900">Payment Audit Trail</h3>
            <p class="text-xs text-slate-500">Recent status changes and payment notices.</p>
        </div>
    </div>
    <?php if (empty($paymentAudit)): ?>
        <div class="text-sm text-slate-500">No payment audit records found.</div>
    <?php else: ?>
        <div class="cc-table-wrap">
            <table class="cc-table">
                <thead>
                    <tr>
                        <th>When</th>
                        <th>Actor</th>
                        <th>Action</th>
                        <th>Severity</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($paymentAudit as $log): ?>
                        <?php
                        $severity = strtolower((string) ($log['severity'] ?? 'info'));
                        $severityClass = 'cc-badge-muted';
                        if ($severity === 'error') {
                            $severityClass = 'cc-badge-danger';
                        } elseif ($severity === 'warning') {
                            $severityClass = 'cc-badge-warning';
                        } elseif ($severity === 'info') {
                            $severityClass = 'cc-badge-success';
                        }
                        $actorName = trim((string) ($log['first_name'] ?? '') . ' ' . (string) ($log['last_name'] ?? ''));
                        $actionLabel = ucwords(str_replace('_', ' ', (string) ($log['action'] ?? '')));
                        ?>
                        <tr>
                            <td><?php echo cc_h(cc_fmt_datetime($log['created_at'] ?? null)); ?></td>
                            <td><?php echo cc_h($actorName !== '' ? $actorName : ((string) ($log['username'] ?? 'System'))); ?></td>
                            <td><?php echo cc_h($actionLabel); ?></td>
                            <td><span class="cc-badge <?php echo $severityClass; ?>"><?php echo cc_h($severity); ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
