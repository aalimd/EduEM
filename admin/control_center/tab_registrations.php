<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
// Include-only: must be loaded via subscription control center / API dispatcher.
if (!defined('SUBSCRIPTION_CONTROL_CONTEXT')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    header('X-Robots-Tag: noindex, nofollow');
    exit("403 Forbidden\n");
}

$registrationData = $service->getRegistrationsOverview(200);
$pendingRegistrations = $registrationData['pending_registrations'] ?? [];
$activationQueue = $registrationData['activation_queue'] ?? [];
$adminActivationRequired = function_exists('getSystemSetting')
    ? (getSystemSetting('admin_activation_enabled', '1') === '1')
    : true;
?>

<div class="flex items-center justify-between gap-3 mb-4">
    <div>
        <h2 class="text-lg font-bold text-slate-900">Registrations & Activation Queue</h2>
        <p class="text-sm text-slate-500">Process pending verifications and activation decisions quickly.</p>
    </div>
    <a class="cc-link" href="user_activation.php"><i class="fas fa-arrow-up-right-from-square"></i>Open Legacy Activation Tools</a>
</div>

<?php if (!$adminActivationRequired): ?>
    <div class="cc-alert mb-4">
        Admin activation is currently disabled. Use this queue mainly for exceptions, payment-related holds, and recovery cases.
    </div>
<?php endif; ?>

<div class="grid grid-cols-1 xl:grid-cols-2 gap-4">
    <section class="cc-overview-card p-0">
        <div class="px-4 py-3 border-b border-slate-200">
            <h3 class="font-semibold text-slate-900">Pending Email Verifications (<?php echo count($pendingRegistrations); ?>)</h3>
        </div>
        <div class="cc-table-wrap">
            <?php if (empty($pendingRegistrations)): ?>
                <div class="p-4 text-sm text-slate-500">No pending registrations found.</div>
            <?php else: ?>
                <table class="cc-table">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Plan</th>
                            <th>Expires</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pendingRegistrations as $row): ?>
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
                                    <div><?php echo cc_h($row['plan_name'] ?? 'Not selected'); ?></div>
                                    <?php if (!empty($row['promotion_code'])): ?>
                                        <div class="text-xs text-emerald-700 mt-1">Code: <?php echo cc_h($row['promotion_code']); ?></div>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo cc_h(cc_fmt_datetime($row['verification_expires_at'] ?? null)); ?></td>
                                <td>
                                    <form method="post" data-cc-api data-cc-reload="true"
                                        data-confirm="Remove this pending registration entry?">
                                        <input type="hidden" name="action" value="pending_registration_delete">
                                        <input type="hidden" name="pending_registration_id" value="<?php echo (int) ($row['id'] ?? 0); ?>">
                                        <button type="submit" class="cc-link text-red-700 border-red-200 bg-red-50">Remove</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </section>

    <section class="cc-overview-card p-0">
        <div class="px-4 py-3 border-b border-slate-200">
            <h3 class="font-semibold text-slate-900">Activation Queue (<?php echo count($activationQueue); ?>)</h3>
        </div>
        <div class="cc-table-wrap">
            <?php if (empty($activationQueue)): ?>
                <div class="p-4 text-sm text-slate-500">No users waiting in activation queue.</div>
            <?php else: ?>
                <table class="cc-table">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Email</th>
                            <th>Plan</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
	                        <?php foreach ($activationQueue as $row): ?>
	                            <?php
	                            $emailVerified = (int) ($row['email_verified'] ?? 0) === 1;
	                            $adminApproved = (int) ($row['admin_approved'] ?? 0) === 1;
	                            $isActive = (int) ($row['is_active'] ?? 0) === 1;
                                $subscriptionStatus = strtolower((string) ($row['subscription_status'] ?? 'none'));
	                            $statusLabel = $emailVerified ? 'Email OK' : 'Email Pending';
	                            $statusClass = $emailVerified ? 'cc-badge-success' : 'cc-badge-warning';
                                $nextStep = 'Review and decide.';
	                            if ($emailVerified && !$adminApproved) {
	                                $statusLabel = 'Admin Pending';
	                                $statusClass = 'cc-badge-warning';
                                    $nextStep = $subscriptionStatus === 'pending'
                                        ? 'Payment or subscription review is still blocking activation.'
                                        : 'Approve and activate when the user details are verified.';
	                            } elseif ($adminApproved && !$isActive) {
	                                $statusLabel = 'Activation Pending';
	                                $statusClass = 'cc-badge-warning';
                                    $nextStep = 'Finish activation after checking the subscription state.';
	                            } elseif ($adminApproved && $isActive) {
	                                $statusLabel = 'Active';
	                                $statusClass = 'cc-badge-success';
                                    $nextStep = 'No action needed unless you are correcting a stuck state.';
                                } elseif (!$emailVerified) {
                                    $nextStep = 'Wait for verification or force-activate only for trusted exceptions.';
	                            }
	                            ?>
                            <tr>
                                <td>
                                    <div class="font-semibold text-slate-900">
                                        <?php
                                        $fullName = trim((string) ($row['first_name'] ?? '') . ' ' . (string) ($row['last_name'] ?? ''));
                                        echo cc_h($fullName !== '' ? $fullName : ($row['username'] ?? 'Unknown'));
                                        ?>
                                    </div>
                                    <div class="text-xs text-slate-500"><?php echo cc_h(cc_fmt_date($row['created_at'] ?? null)); ?></div>
                                </td>
                                <td><?php echo cc_h($row['email'] ?? '-'); ?></td>
                                <td><?php echo cc_h($row['plan_name'] ?? '-'); ?></td>
	                                <td>
                                        <span class="cc-badge <?php echo $statusClass; ?>"><?php echo cc_h($statusLabel); ?></span>
                                        <div class="text-xs text-slate-500 mt-1"><?php echo cc_h($nextStep); ?></div>
                                    </td>
	                                <td>
	                                    <form method="post" data-cc-api data-cc-reload="true" class="flex flex-wrap items-center gap-1">
	                                        <input type="hidden" name="action" value="registration_decision">
	                                        <input type="hidden" name="user_id" value="<?php echo (int) ($row['id'] ?? 0); ?>">
	                                        <input type="text" name="notes" placeholder="Reason / notes" class="border border-slate-300 rounded px-2 py-1 text-xs w-32">
	                                        <select name="decision" class="border border-slate-300 rounded px-2 py-1 text-xs">
	                                            <?php if ($emailVerified): ?>
	                                                <option value="approve">Approve & activate</option>
	                                            <?php else: ?>
	                                                <option value="force_activate">Force verify & activate</option>
	                                            <?php endif; ?>
	                                            <option value="reject">Reject registration</option>
	                                        </select>
	                                        <button type="submit" class="cc-link" data-confirm="Apply registration decision for this user?">Apply</button>
	                                    </form>
	                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </section>
</div>
