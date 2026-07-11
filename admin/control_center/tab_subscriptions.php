<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
// Include-only: must be loaded via subscription control center / API dispatcher.
if (!defined('SUBSCRIPTION_CONTROL_CONTEXT')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    header('X-Robots-Tag: noindex, nofollow');
    exit("403 Forbidden\n");
}

$subscriptions = $service->getSubscriptionsOverview(200);
$students = $service->getStudentOptions(200);
$planOptions = $service->getPlanOptions();
$assignablePlanOptions = array_values(array_filter($planOptions, function ($plan) {
    return ((float) ($plan['price'] ?? 0) <= 0)
        && (int) ($plan['is_active'] ?? 0) === 1;
}));
?>

<div class="flex items-center justify-between gap-3 mb-4">
    <div>
        <h2 class="text-lg font-bold text-slate-900">User Subscriptions</h2>
        <p class="text-sm text-slate-500">Assign, review, and cancel user subscriptions from one table.</p>
    </div>
    <a class="cc-link" href="subscriptions.php"><i class="fas fa-arrow-up-right-from-square"></i>Open Legacy Subscriptions</a>
</div>

<section class="cc-overview-card mb-4">
    <h3 class="font-semibold text-slate-900 mb-3">Assign Subscription To Student</h3>
    <p class="text-xs text-slate-500 mb-3">Only active free plans can be assigned here. Paid plans must be activated from the Payments tab after payment confirmation.</p>
    <form method="post" data-cc-api class="grid grid-cols-1 md:grid-cols-5 gap-2">
        <input type="hidden" name="action" value="subscription_assign">
        <select name="user_id" required class="border border-slate-300 rounded px-3 py-2 text-sm md:col-span-3">
            <option value="">Select student</option>
            <?php foreach ($students as $student): ?>
                <?php
                $fullName = trim((string) ($student['first_name'] ?? '') . ' ' . (string) ($student['last_name'] ?? ''));
                $label = $fullName !== '' ? $fullName : ((string) ($student['username'] ?? 'Unknown'));
                $meta = trim((string) ($student['email'] ?? ''));
                ?>
                <option value="<?php echo (int) ($student['id'] ?? 0); ?>">
                    <?php echo cc_h($label . ' - ' . $meta . ' (#' . (int) ($student['id'] ?? 0) . ')'); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <select name="plan_id" required class="border border-slate-300 rounded px-3 py-2 text-sm">
            <option value=""><?php echo empty($assignablePlanOptions) ? 'No active free plans available' : 'Select free plan'; ?></option>
            <?php foreach ($assignablePlanOptions as $plan): ?>
                <option value="<?php echo (int) ($plan['id'] ?? 0); ?>">
                    <?php echo cc_h(($plan['name'] ?? 'Untitled') . ' (' . strtoupper((string) ($plan['level'] ?? '-')) . ')'); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="inline-flex items-center justify-center gap-2 bg-slate-900 text-white rounded px-3 py-2 text-sm font-semibold" <?php echo empty($assignablePlanOptions) ? 'disabled' : ''; ?>>
            <i class="fas fa-user-plus"></i>Assign
        </button>
    </form>
</section>

<?php if (empty($subscriptions)): ?>
    <div class="cc-alert">No subscription records found.</div>
<?php else: ?>
    <div class="cc-table-wrap">
        <table class="cc-table">
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Plan</th>
                    <th>Period</th>
                    <th>Payment</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($subscriptions as $row): ?>
                    <?php
                    $status = strtolower((string) ($row['status'] ?? 'unknown'));
                    $statusClass = 'cc-badge-muted';
                    if ($status === 'active') {
                        $statusClass = 'cc-badge-success';
                    } elseif (in_array($status, ['expired', 'cancelled'], true)) {
                        $statusClass = 'cc-badge-danger';
                    } elseif ($status === 'pending') {
                        $statusClass = 'cc-badge-warning';
                    }

                    $paymentStatus = strtolower((string) ($row['payment_status'] ?? 'unknown'));
                    ?>
                    <tr>
                        <td>
                            <div class="font-semibold text-slate-900">
                                <?php
                                $fullName = trim((string) ($row['first_name'] ?? '') . ' ' . (string) ($row['last_name'] ?? ''));
                                echo cc_h($fullName !== '' ? $fullName : ($row['username'] ?? 'Unknown'));
                                ?>
                            </div>
                            <div class="text-xs text-slate-500"><?php echo cc_h($row['email'] ?? '-'); ?></div>
                        </td>
                        <td>
                            <div class="font-semibold text-slate-900"><?php echo cc_h($row['plan_name'] ?? '-'); ?></div>
                            <div class="text-xs text-slate-500"><?php echo cc_h(strtoupper((string) ($row['plan_level'] ?? '-'))); ?></div>
                        </td>
                        <td>
                            <div class="text-xs"><?php echo cc_h(cc_fmt_date($row['start_date'] ?? null)); ?></div>
                            <div class="text-xs text-slate-400"><?php echo cc_h(cc_fmt_date($row['end_date'] ?? null)); ?></div>
                        </td>
                        <td>
                            <div class="font-semibold text-slate-900">
                                <?php echo cc_h(number_format((float) ($row['amount_paid'] ?? 0), 2) . ' ' . ($row['currency'] ?? '')); ?>
                            </div>
                            <div class="text-xs text-slate-500"><?php echo cc_h($paymentStatus); ?></div>
                        </td>
                        <td><span class="cc-badge <?php echo $statusClass; ?>"><?php echo cc_h($status); ?></span></td>
                        <td><?php echo cc_h(cc_fmt_datetime($row['created_at'] ?? null)); ?></td>
                        <td>
                            <div class="flex flex-wrap gap-1">
                                <?php if ($status !== 'cancelled'): ?>
                                    <form method="post" data-cc-api data-cc-reload="true" data-confirm="Cancel this subscription now?">
                                        <input type="hidden" name="action" value="subscription_cancel">
                                        <input type="hidden" name="subscription_id" value="<?php echo (int) ($row['id'] ?? 0); ?>">
                                        <input type="hidden" name="expected_updated_at" value="<?php echo cc_h((string) ($row['updated_at'] ?? '')); ?>">
                                        <button type="submit" class="cc-link text-red-700 border-red-200 bg-red-50">Cancel</button>
                                    </form>
                                <?php endif; ?>
                                <?php if ($status === 'pending' && $paymentStatus === 'pending'): ?>
                                    <form method="post" data-cc-api data-cc-reload="true"
                                        data-confirm="Delete this unpaid pending subscription permanently? This cannot be undone.">
                                        <input type="hidden" name="action" value="subscription_delete">
                                        <input type="hidden" name="subscription_id" value="<?php echo (int) ($row['id'] ?? 0); ?>">
                                        <input type="hidden" name="expected_updated_at" value="<?php echo cc_h((string) ($row['updated_at'] ?? '')); ?>">
                                        <button type="submit" class="cc-link text-red-700 border-red-200 bg-red-50">Delete</button>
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
