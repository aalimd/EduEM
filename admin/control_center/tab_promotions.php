<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
// Include-only: must be loaded via subscription control center / API dispatcher.
if (!defined('SUBSCRIPTION_CONTROL_CONTEXT')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    header('X-Robots-Tag: noindex, nofollow');
    exit("403 Forbidden\n");
}

$promotionCodes = method_exists($service, 'getPromotionCodesOverview')
    ? $service->getPromotionCodesOverview(200)
    : [];
$planOptions = method_exists($service, 'getPlanOptions')
    ? $service->getPlanOptions()
    : [];

if (!function_exists('cc_fmt_datetime_local_value')) {
    function cc_fmt_datetime_local_value($value)
    {
        if (!$value) {
            return '';
        }
        $timestamp = strtotime((string) $value);
        if ($timestamp === false) {
            return '';
        }
        return date('Y-m-d\TH:i', $timestamp);
    }
}
?>

<div class="flex items-center justify-between gap-3 mb-4">
    <div>
        <h2 class="text-lg font-bold text-slate-900">Promo Codes</h2>
        <p class="text-sm text-slate-500">Create discount and free-access codes for registration, with limits and full admin control.</p>
    </div>
</div>

<section class="cc-overview-card mb-4">
    <h3 class="font-semibold text-slate-900 mb-3">Create Discount Code</h3>
    <form method="post" data-cc-api data-cc-reload="true" class="grid grid-cols-1 md:grid-cols-6 gap-2">
        <input type="hidden" name="action" value="promotion_code_create">
        <input type="text" name="code" placeholder="WELCOME50" required class="border border-slate-300 rounded px-3 py-2 text-sm">
        <input type="text" name="name" placeholder="Welcome discount" required class="border border-slate-300 rounded px-3 py-2 text-sm md:col-span-2">
        <select name="plan_id" class="border border-slate-300 rounded px-3 py-2 text-sm">
            <option value="">Any eligible plan</option>
            <?php foreach ($planOptions as $planOption): ?>
                <option value="<?php echo (int) ($planOption['id'] ?? 0); ?>">
                    <?php echo cc_h(($planOption['name'] ?? 'Untitled') . ' #' . (int) ($planOption['id'] ?? 0) . ((int) ($planOption['is_active'] ?? 1) === 1 ? '' : ' (inactive)')); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <select name="discount_type" class="border border-slate-300 rounded px-3 py-2 text-sm">
            <option value="percent">Percent off</option>
            <option value="fixed">Fixed amount off</option>
        </select>
        <input type="number" name="discount_value" min="0.01" step="0.01" placeholder="50" required class="border border-slate-300 rounded px-3 py-2 text-sm">
        <input type="number" name="max_total_uses" min="1" placeholder="Max total uses" class="border border-slate-300 rounded px-3 py-2 text-sm">
        <input type="number" name="max_uses_per_email" min="1" placeholder="Per email limit" class="border border-slate-300 rounded px-3 py-2 text-sm">
        <input type="datetime-local" name="starts_at" class="border border-slate-300 rounded px-3 py-2 text-sm">
        <input type="datetime-local" name="ends_at" class="border border-slate-300 rounded px-3 py-2 text-sm">
        <label class="inline-flex items-center gap-2 text-sm text-slate-700 px-2">
            <input type="checkbox" name="is_active" value="1" checked>
            Active
        </label>
        <input type="text" name="description" placeholder="Optional admin note or public description" class="border border-slate-300 rounded px-3 py-2 text-sm md:col-span-4">
        <button type="submit" class="inline-flex items-center justify-center gap-2 bg-slate-900 text-white rounded px-3 py-2 text-sm font-semibold">
            <i class="fas fa-plus"></i>Create Code
        </button>
        <div class="text-xs text-slate-500 md:col-span-6">
            Leave usage limits blank for unlimited use. A 100% code or a fixed discount equal to the plan price will skip payment automatically after email verification.
        </div>
    </form>
</section>

<?php if (empty($promotionCodes)): ?>
    <div class="cc-alert">No promo codes have been created yet.</div>
<?php else: ?>
    <div class="cc-table-wrap">
        <table class="cc-table">
            <thead>
                <tr>
                    <th>Code</th>
                    <th>Scope</th>
                    <th>Offer</th>
                    <th>Usage</th>
                    <th>Window</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($promotionCodes as $row): ?>
                    <?php
                    $promotionCodeId = (int) ($row['id'] ?? 0);
                    $formId = 'promotion-code-' . $promotionCodeId;
                    $expectedUpdatedAt = (string) ($row['updated_at'] ?? '');
                    $maxTotalUses = isset($row['max_total_uses']) && $row['max_total_uses'] !== null ? (int) $row['max_total_uses'] : null;
                    $maxPerEmail = isset($row['max_uses_per_email']) && $row['max_uses_per_email'] !== null ? (int) $row['max_uses_per_email'] : null;
                    $discountType = strtolower((string) ($row['discount_type'] ?? 'percent'));
                    $discountValue = (float) ($row['discount_value'] ?? 0);
                    $isActive = (int) ($row['is_active'] ?? 0) === 1;
                    ?>
                    <tr>
                        <td>
                            <input type="text" name="code" form="<?php echo cc_h($formId); ?>" value="<?php echo cc_h($row['code'] ?? ''); ?>" class="border border-slate-300 rounded px-2 py-1 text-xs w-28 font-semibold uppercase tracking-wide">
                            <input type="text" name="name" form="<?php echo cc_h($formId); ?>" value="<?php echo cc_h($row['name'] ?? ''); ?>" class="border border-slate-300 rounded px-2 py-1 text-xs w-40 mt-1" placeholder="Name">
                            <input type="text" name="description" form="<?php echo cc_h($formId); ?>" value="<?php echo cc_h($row['description'] ?? ''); ?>" class="border border-slate-300 rounded px-2 py-1 text-xs w-40 mt-1" placeholder="Description">
                        </td>
                        <td>
                            <select name="plan_id" form="<?php echo cc_h($formId); ?>" class="border border-slate-300 rounded px-2 py-1 text-xs w-36">
                                <option value="">Any eligible plan</option>
                                <?php foreach ($planOptions as $planOption): ?>
                                    <?php $planOptionId = (int) ($planOption['id'] ?? 0); ?>
                                    <option value="<?php echo $planOptionId; ?>" <?php echo $planOptionId === (int) ($row['plan_id'] ?? 0) ? 'selected' : ''; ?>>
                                        <?php echo cc_h(($planOption['name'] ?? ('Plan #' . $planOptionId)) . ((int) ($planOption['is_active'] ?? 1) === 1 ? '' : ' (inactive)')); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="text-[10px] text-slate-400 mt-1">
                                <?php echo !empty($row['plan_name']) ? cc_h($row['plan_name']) : 'Applies to any eligible plan'; ?>
                            </div>
                        </td>
                        <td>
                            <div class="flex items-center gap-1">
                                <select name="discount_type" form="<?php echo cc_h($formId); ?>" class="border border-slate-300 rounded px-2 py-1 text-xs">
                                    <option value="percent" <?php echo $discountType === 'percent' ? 'selected' : ''; ?>>%</option>
                                    <option value="fixed" <?php echo $discountType === 'fixed' ? 'selected' : ''; ?>>Fixed</option>
                                </select>
                                <input type="number" min="0.01" step="0.01" name="discount_value" form="<?php echo cc_h($formId); ?>" value="<?php echo cc_h(number_format($discountValue, 2, '.', '')); ?>" class="border border-slate-300 rounded px-2 py-1 text-xs w-20">
                            </div>
                            <div class="text-[10px] text-slate-400 mt-1">
                                <?php echo $discountType === 'percent' ? 'Percent off the selected plan' : 'Fixed amount deducted from the plan price'; ?>
                            </div>
                        </td>
                        <td>
                            <div class="text-xs text-slate-900 font-semibold">
                                <?php echo (int) ($row['applied_redemptions'] ?? 0); ?> used
                                <?php if ($maxTotalUses !== null): ?>
                                    / <?php echo $maxTotalUses; ?>
                                <?php endif; ?>
                            </div>
                            <div class="text-[10px] text-slate-500 mt-1"><?php echo (int) ($row['active_reservations'] ?? 0); ?> active reservations</div>
                            <div class="grid grid-cols-2 gap-1 mt-2">
                                <input type="number" min="1" name="max_total_uses" form="<?php echo cc_h($formId); ?>" value="<?php echo $maxTotalUses !== null ? $maxTotalUses : ''; ?>" placeholder="Total" class="border border-slate-300 rounded px-2 py-1 text-xs">
                                <input type="number" min="1" name="max_uses_per_email" form="<?php echo cc_h($formId); ?>" value="<?php echo $maxPerEmail !== null ? $maxPerEmail : ''; ?>" placeholder="Per email" class="border border-slate-300 rounded px-2 py-1 text-xs">
                            </div>
                        </td>
                        <td>
                            <div class="grid grid-cols-1 gap-1">
                                <input type="datetime-local" name="starts_at" form="<?php echo cc_h($formId); ?>" value="<?php echo cc_h(cc_fmt_datetime_local_value($row['starts_at'] ?? null)); ?>" class="border border-slate-300 rounded px-2 py-1 text-xs">
                                <input type="datetime-local" name="ends_at" form="<?php echo cc_h($formId); ?>" value="<?php echo cc_h(cc_fmt_datetime_local_value($row['ends_at'] ?? null)); ?>" class="border border-slate-300 rounded px-2 py-1 text-xs">
                            </div>
                            <div class="text-[10px] text-slate-400 mt-1">
                                Last use: <?php echo cc_h(cc_fmt_datetime($row['last_applied_at'] ?? null)); ?>
                            </div>
                        </td>
                        <td>
                            <label class="inline-flex items-center gap-2 text-xs text-slate-700">
                                <input type="hidden" name="is_active" value="0" form="<?php echo cc_h($formId); ?>">
                                <input type="checkbox" name="is_active" value="1" form="<?php echo cc_h($formId); ?>" <?php echo $isActive ? 'checked' : ''; ?>>
                                <span class="cc-badge <?php echo $isActive ? 'cc-badge-success' : 'cc-badge-warning'; ?>">
                                    <?php echo $isActive ? 'Active' : 'Inactive'; ?>
                                </span>
                            </label>
                            <div class="text-[10px] text-slate-500 mt-2">
                                <?php echo (int) ($row['total_redemptions'] ?? 0); ?> total redemption records
                            </div>
                        </td>
                        <td>
                            <form id="<?php echo cc_h($formId); ?>" method="post" data-cc-api data-cc-reload="true">
                                <input type="hidden" name="action" value="promotion_code_update">
                                <input type="hidden" name="promotion_code_id" value="<?php echo $promotionCodeId; ?>">
                                <input type="hidden" name="expected_updated_at" value="<?php echo cc_h($expectedUpdatedAt); ?>">
                            </form>
                            <div class="flex flex-wrap items-center gap-1">
                                <button type="submit" form="<?php echo cc_h($formId); ?>" class="cc-link">Save</button>
                                <form method="post" data-cc-api data-cc-reload="true" data-confirm="Delete this discount code? This is only allowed when there is no usage history.">
                                    <input type="hidden" name="action" value="promotion_code_delete">
                                    <input type="hidden" name="promotion_code_id" value="<?php echo $promotionCodeId; ?>">
                                    <input type="hidden" name="expected_updated_at" value="<?php echo cc_h($expectedUpdatedAt); ?>">
                                    <button type="submit" class="cc-link text-red-700 border-red-200 bg-red-50">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
