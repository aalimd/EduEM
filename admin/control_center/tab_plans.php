<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
// Include-only: must be loaded via subscription control center / API dispatcher.
if (!defined('SUBSCRIPTION_CONTROL_CONTEXT')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    header('X-Robots-Tag: noindex, nofollow');
    exit("403 Forbidden\n");
}

$plans = $service->getPlansOverview(200);
$features = $service->getSubscriptionFeaturesOverview(300);
$faqs = $service->getSubscriptionFaqsOverview(300);
$paymentMethods = $service->getPaymentMethodsOverview(300);
$planLevelOptions = method_exists($service, 'getAvailablePlanLevels')
    ? $service->getAvailablePlanLevels()
    : ['free', 'basic', 'premium', 'vip'];
if (!is_array($planLevelOptions) || empty($planLevelOptions)) {
    $planLevelOptions = ['free', 'basic', 'premium', 'vip'];
}
$planLevelOptions = array_values(array_unique(array_filter(array_map(function ($value) {
    return strtolower(trim((string) $value));
}, $planLevelOptions), 'strlen')));

$systemSettings = method_exists($service, 'getSystemSettingsOverview')
    ? $service->getSystemSettingsOverview()
    : [];
$supportedCurrencies = $systemSettings['supported_currencies'] ?? (function_exists('getSupportedCurrencies') ? getSupportedCurrencies() : []);
if (!is_array($supportedCurrencies)) {
    $supportedCurrencies = [];
}

$normalizedCurrencies = [];
foreach ($supportedCurrencies as $currencyCode => $currencyMeta) {
    if (is_array($currencyMeta)) {
        $code = strtoupper(trim((string) $currencyCode));
        if ($code === '' && isset($currencyMeta['code'])) {
            $code = strtoupper(trim((string) $currencyMeta['code']));
        }
        if ($code === '') {
            continue;
        }
        $normalizedCurrencies[$code] = [
            'name' => trim((string) ($currencyMeta['name'] ?? $currencyMeta['name_ar'] ?? $code)),
            'symbol' => trim((string) ($currencyMeta['symbol'] ?? $code))
        ];
        continue;
    }

    $code = strtoupper(trim((string) (is_string($currencyCode) ? $currencyCode : $currencyMeta)));
    if ($code === '') {
        continue;
    }
    $normalizedCurrencies[$code] = ['name' => $code, 'symbol' => $code];
}

if (empty($normalizedCurrencies)) {
    $normalizedCurrencies = [
        'SAR' => ['name' => 'Saudi Riyal', 'symbol' => 'SAR'],
        'USD' => ['name' => 'US Dollar', 'symbol' => '$'],
        'EUR' => ['name' => 'Euro', 'symbol' => 'EUR']
    ];
}

$supportedCurrencies = $normalizedCurrencies;
$currencyCodes = array_keys($supportedCurrencies);
$defaultCurrency = strtoupper((string) ($systemSettings['currency'] ?? $currencyCodes[0]));
if (!isset($supportedCurrencies[$defaultCurrency])) {
    $defaultCurrency = $currencyCodes[0];
}
$subscriptionSystemEnabled = (bool) ($systemSettings['subscription_system_enabled'] ?? true);
$trialAutoAssign = (bool) ($systemSettings['trial_auto_assign'] ?? false);
$freeCourseLimit = max(0, (int) ($systemSettings['free_course_limit'] ?? 0));
$pricingDefaultCurrency = strtoupper((string) ($systemSettings['default_currency'] ?? $defaultCurrency));
if (!isset($supportedCurrencies[$pricingDefaultCurrency])) {
    $pricingDefaultCurrency = $defaultCurrency;
}
$priceUpdateMode = strtolower((string) ($systemSettings['price_update_mode'] ?? 'manual'));
if (!in_array($priceUpdateMode, ['manual', 'automatic', 'scheduled'], true)) {
    $priceUpdateMode = 'manual';
}
$currencyDisplayMode = strtolower((string) ($systemSettings['currency_display_mode'] ?? 'system'));
if (!in_array($currencyDisplayMode, ['system', 'plan'], true)) {
    $currencyDisplayMode = 'system';
}
$providerOptions = ['stripe', 'paypal', 'bank_transfer', 'cash', 'other'];
$planAccessibleCounts = [];
if (method_exists($service, 'getCourseMatrixStats')) {
    foreach ($plans as $planRow) {
        $planRowId = (int) ($planRow['id'] ?? 0);
        if ($planRowId <= 0) {
            continue;
        }
        $stats = $service->getCourseMatrixStats($planRowId);
        $planAccessibleCounts[$planRowId] = (int) ($stats['accessible_courses'] ?? $stats['allowed_courses'] ?? 0);
    }
}

if (!function_exists('ccPlanEnrollmentLimitLabel')) {
    function ccPlanEnrollmentLimitLabel($maxCourses)
    {
        $maxCourses = (int) $maxCourses;
        if ($maxCourses < 0) {
            return 'Unlimited enrollments';
        }
        if ($maxCourses === 0) {
            return 'No new enrollments';
        }
        return 'Enroll in up to ' . $maxCourses . ' course' . ($maxCourses === 1 ? '' : 's');
    }
}
?>

<div class="flex items-center justify-between gap-3 mb-4">
    <div>
        <h2 class="text-lg font-bold text-slate-900">Plans Overview</h2>
        <p class="text-sm text-slate-500">Manage plan configuration, pricing, limits, and lifecycle.</p>
    </div>
    <a class="cc-link" href="subscriptions.php"><i class="fas fa-arrow-up-right-from-square"></i>Open Legacy Plan Manager</a>
</div>

<section class="cc-overview-card mb-4">
    <h3 class="font-semibold text-slate-900 mb-3">Create New Plan</h3>
    <form method="post" data-cc-api class="grid grid-cols-1 md:grid-cols-6 gap-2">
        <input type="hidden" name="action" value="plan_create">
        <input type="text" name="name" placeholder="Plan Name" required class="border border-slate-300 rounded px-3 py-2 text-sm md:col-span-2">
        <select name="level" class="border border-slate-300 rounded px-3 py-2 text-sm">
            <?php foreach ($planLevelOptions as $levelOption): ?>
                <option value="<?php echo cc_h($levelOption); ?>" <?php echo $levelOption === 'basic' ? 'selected' : ''; ?>>
                    <?php echo cc_h(strtoupper($levelOption)); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <input type="number" name="price" step="0.01" min="0" placeholder="Price" class="border border-slate-300 rounded px-3 py-2 text-sm">
        <input type="number" name="duration_days" min="1" value="30" class="border border-slate-300 rounded px-3 py-2 text-sm">
        <input type="number" name="max_courses" min="-1" value="-1" class="border border-slate-300 rounded px-3 py-2 text-sm">
        <select name="currency" class="border border-slate-300 rounded px-3 py-2 text-sm">
            <?php foreach ($supportedCurrencies as $currencyCode => $currencyMeta): ?>
                <option value="<?php echo cc_h($currencyCode); ?>" <?php echo $currencyCode === $defaultCurrency ? 'selected' : ''; ?>>
                    <?php echo cc_h($currencyCode . ' - ' . ($currencyMeta['name'] ?? $currencyCode)); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <input type="number" name="sort_order" min="0" value="0" class="border border-slate-300 rounded px-3 py-2 text-sm">
        <input type="text" name="description" placeholder="Description (optional)" class="border border-slate-300 rounded px-3 py-2 text-sm md:col-span-2">
        <label class="inline-flex items-center gap-2 text-sm text-slate-700 px-2">
            <input type="checkbox" name="is_active" value="1" checked>
            Active
        </label>
        <button type="submit" class="inline-flex items-center justify-center gap-2 bg-slate-900 text-white rounded px-3 py-2 text-sm font-semibold md:col-span-1">
            <i class="fas fa-plus"></i>Create
        </button>
        <div class="text-xs text-slate-500 md:col-span-6">Use <code>-1</code> for unlimited enrollments, or <code>0+</code> for explicit enrollment limits. Accessible course count is calculated automatically from Course Access Management.</div>
    </form>
</section>

<section class="cc-overview-card mt-5">
    <div class="flex items-center justify-between gap-3 mb-3">
        <div>
            <h3 class="font-semibold text-slate-900">System Control</h3>
            <p class="text-xs text-slate-500">Global subscription enforcement and registration defaults.</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-3">
        <form method="post" data-cc-api data-cc-reload="true" class="border border-slate-200 rounded-lg p-3 bg-slate-50">
            <input type="hidden" name="action" value="subscription_system_toggle">
            <input type="hidden" name="enabled" value="0">
            <div class="flex items-start justify-between gap-2 mb-2">
                <div>
                    <div class="font-semibold text-slate-900 text-sm">Subscription Enforcement</div>
                    <p class="text-xs text-slate-500">Disable only for emergency free-access fallback.</p>
                </div>
                <label class="inline-flex items-center gap-2 text-sm text-slate-700">
                    <input type="checkbox" name="enabled" value="1" <?php echo $subscriptionSystemEnabled ? 'checked' : ''; ?>>
                    <span class="cc-badge <?php echo $subscriptionSystemEnabled ? 'cc-badge-success' : 'cc-badge-warning'; ?>">
                        <?php echo $subscriptionSystemEnabled ? 'Enabled' : 'Disabled'; ?>
                    </span>
                </label>
            </div>
            <button type="submit" class="cc-link">Save System Status</button>
        </form>

        <form method="post" data-cc-api data-cc-reload="true" class="border border-slate-200 rounded-lg p-3 bg-slate-50 grid grid-cols-1 md:grid-cols-3 gap-2">
            <input type="hidden" name="action" value="system_settings_update">
            <label class="inline-flex items-center gap-2 text-sm text-slate-700 md:col-span-1">
                <input type="hidden" name="trial_auto_assign" value="0">
                <input type="checkbox" name="trial_auto_assign" value="1" <?php echo $trialAutoAssign ? 'checked' : ''; ?>>
                Trial Auto-Assign
            </label>
            <input type="number" min="0" name="free_course_limit" value="<?php echo $freeCourseLimit; ?>" class="border border-slate-300 rounded px-3 py-2 text-sm" placeholder="Free course limit">
            <select name="currency" class="border border-slate-300 rounded px-3 py-2 text-sm">
                <?php foreach ($supportedCurrencies as $currencyCode => $currencyMeta): ?>
                    <option value="<?php echo cc_h($currencyCode); ?>" <?php echo $currencyCode === $defaultCurrency ? 'selected' : ''; ?>>
                        <?php echo cc_h($currencyCode . ' - ' . ($currencyMeta['name'] ?? $currencyCode)); ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <div class="md:col-span-3">
                <button type="submit" class="cc-link">Save General Settings</button>
            </div>
        </form>
    </div>
</section>

<section class="cc-overview-card mt-5">
    <div class="flex items-center justify-between gap-3 mb-3">
        <div>
            <h3 class="font-semibold text-slate-900">Pricing Management</h3>
            <p class="text-xs text-slate-500">Currency behavior, update policy, and safe bulk conversion.</p>
        </div>
    </div>

    <form method="post" data-cc-api data-cc-reload="true" class="grid grid-cols-1 md:grid-cols-4 gap-2 mb-3">
        <input type="hidden" name="action" value="pricing_settings_update">
        <select name="default_currency" class="border border-slate-300 rounded px-3 py-2 text-sm">
            <?php foreach ($supportedCurrencies as $currencyCode => $currencyMeta): ?>
                <option value="<?php echo cc_h($currencyCode); ?>" <?php echo $currencyCode === $pricingDefaultCurrency ? 'selected' : ''; ?>>
                    <?php echo cc_h($currencyCode . ' - ' . ($currencyMeta['name'] ?? $currencyCode)); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <select name="currency_display_mode" class="border border-slate-300 rounded px-3 py-2 text-sm">
            <option value="system" <?php echo $currencyDisplayMode === 'system' ? 'selected' : ''; ?>>Use Default Currency</option>
            <option value="plan" <?php echo $currencyDisplayMode === 'plan' ? 'selected' : ''; ?>>Use Plan Currency</option>
        </select>
        <select name="price_update_mode" class="border border-slate-300 rounded px-3 py-2 text-sm">
            <option value="manual" <?php echo $priceUpdateMode === 'manual' ? 'selected' : ''; ?>>Manual</option>
            <option value="automatic" <?php echo $priceUpdateMode === 'automatic' ? 'selected' : ''; ?>>Automatic</option>
            <option value="scheduled" <?php echo $priceUpdateMode === 'scheduled' ? 'selected' : ''; ?>>Scheduled</option>
        </select>
        <button type="submit" class="cc-link">Save Pricing Settings</button>
    </form>

    <form method="post" data-cc-api data-cc-reload="true" data-confirm="Apply bulk currency update to active plans?" class="grid grid-cols-1 md:grid-cols-5 gap-2">
        <input type="hidden" name="action" value="bulk_update_plan_prices">
        <select name="bulk_currency_from" class="border border-slate-300 rounded px-3 py-2 text-sm">
            <?php foreach ($supportedCurrencies as $currencyCode => $currencyMeta): ?>
                <option value="<?php echo cc_h($currencyCode); ?>" <?php echo $currencyCode === $defaultCurrency ? 'selected' : ''; ?>>
                    <?php echo cc_h($currencyCode); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <select name="bulk_currency_to" class="border border-slate-300 rounded px-3 py-2 text-sm">
            <?php foreach ($supportedCurrencies as $currencyCode => $currencyMeta): ?>
                <option value="<?php echo cc_h($currencyCode); ?>"><?php echo cc_h($currencyCode); ?></option>
            <?php endforeach; ?>
        </select>
        <input type="number" step="0.0001" min="0.0001" name="bulk_conversion_rate" class="border border-slate-300 rounded px-3 py-2 text-sm" placeholder="Required conversion rate">
        <div class="text-xs text-slate-500 flex items-center">Provide the exact conversion rate before changing plan currencies.</div>
        <button type="submit" class="cc-link">Update Plan Prices</button>
    </form>
</section>

<section class="cc-overview-card mt-5">
    <div class="flex items-center justify-between gap-3 mb-3">
        <div>
            <h3 class="font-semibold text-slate-900">Bulk Plan Level</h3>
            <p class="text-xs text-slate-500">Apply one level to multiple plans in one request.</p>
        </div>
    </div>
    <form method="post" data-cc-api data-cc-reload="true" class="grid grid-cols-1 md:grid-cols-4 gap-2">
        <input type="hidden" name="action" value="bulk_set_plan_level">
        <select name="level" required class="border border-slate-300 rounded px-3 py-2 text-sm">
            <option value="">Select level</option>
            <?php foreach ($planLevelOptions as $levelOption): ?>
                <option value="<?php echo cc_h($levelOption); ?>">
                    <?php echo cc_h(strtoupper($levelOption)); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <select name="plan_ids[]" multiple required size="5" class="border border-slate-300 rounded px-3 py-2 text-sm md:col-span-2">
            <?php foreach ($plans as $plan): ?>
                <option value="<?php echo (int) ($plan['id'] ?? 0); ?>">
                    <?php echo cc_h(($plan['name'] ?? 'Untitled') . ' #' . (int) ($plan['id'] ?? 0)); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit" class="cc-link">Apply Level</button>
    </form>
</section>

<?php if (empty($plans)): ?>
    <div class="cc-alert">No plans found.</div>
<?php else: ?>
    <div class="cc-table-wrap">
        <table class="cc-table">
            <thead>
                <tr>
                    <th>Plan</th>
                    <th>Level</th>
                    <th>Price</th>
                    <th>Duration</th>
                    <th>Accessible Courses</th>
                    <th>Enrollment Limit</th>
                    <th>Active Students</th>
                    <th>Status</th>
                    <th>Window</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($plans as $plan): ?>
                    <?php
                    $isActive = (int) ($plan['is_active'] ?? 0) === 1;
                    $maxCourses = (int) ($plan['max_courses'] ?? -1);
                    $planId = (int) ($plan['id'] ?? 0);
                    $accessibleCourses = (int) ($planAccessibleCounts[$planId] ?? 0);
                    $formId = 'plan-update-' . $planId;
                    $expectedUpdatedAt = (string) ($plan['updated_at'] ?? '');
                    ?>
                    <tr>
                        <td>
                            <input type="text" name="name" form="<?php echo cc_h($formId); ?>"
                                value="<?php echo cc_h($plan['name'] ?? ''); ?>"
                                class="border border-slate-300 rounded px-2 py-1 text-xs w-40">
                            <?php if (!empty($plan['name_ar'])): ?>
                                <div class="text-xs text-slate-500 mt-1"><?php echo cc_h($plan['name_ar']); ?></div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php $levelValue = strtolower((string) ($plan['level'] ?? 'basic')); ?>
                            <select name="level" form="<?php echo cc_h($formId); ?>" class="border border-slate-300 rounded px-2 py-1 text-xs">
                                <?php foreach ($planLevelOptions as $levelOption): ?>
                                    <option value="<?php echo cc_h($levelOption); ?>" <?php echo $levelValue === $levelOption ? 'selected' : ''; ?>>
                                        <?php echo cc_h(strtoupper($levelOption)); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </td>
                        <td>
                            <div class="flex items-center gap-1">
                                <input type="number" step="0.01" min="0" name="price" form="<?php echo cc_h($formId); ?>"
                                    value="<?php echo cc_h((string) ($plan['price'] ?? '0')); ?>"
                                    class="border border-slate-300 rounded px-2 py-1 text-xs w-20">
                                <?php $planCurrency = strtoupper((string) ($plan['currency'] ?? $defaultCurrency)); ?>
                                <select name="currency" form="<?php echo cc_h($formId); ?>" class="border border-slate-300 rounded px-2 py-1 text-xs w-24">
                                    <?php if (!isset($supportedCurrencies[$planCurrency])): ?>
                                        <option value="<?php echo cc_h($planCurrency); ?>" selected><?php echo cc_h($planCurrency); ?></option>
                                    <?php endif; ?>
                                    <?php foreach ($supportedCurrencies as $currencyCode => $currencyMeta): ?>
                                        <option value="<?php echo cc_h($currencyCode); ?>" <?php echo $planCurrency === $currencyCode ? 'selected' : ''; ?>>
                                            <?php echo cc_h($currencyCode); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </td>
                        <td>
                            <input type="number" min="1" name="duration_days" form="<?php echo cc_h($formId); ?>"
                                value="<?php echo (int) ($plan['duration_days'] ?? 0); ?>"
                                class="border border-slate-300 rounded px-2 py-1 text-xs w-16">
                        </td>
                        <td>
                            <div class="text-xs font-semibold text-slate-900"><?php echo $accessibleCourses; ?></div>
                            <div class="text-[10px] text-slate-400 mt-1">Auto from course access</div>
                        </td>
                        <td>
                            <input type="number" min="-1" name="max_courses" form="<?php echo cc_h($formId); ?>"
                                value="<?php echo (int) ($plan['max_courses'] ?? -1); ?>"
                                class="border border-slate-300 rounded px-2 py-1 text-xs w-16">
                            <div class="text-[10px] text-slate-400 mt-1">
                                <?php echo cc_h(ccPlanEnrollmentLimitLabel($maxCourses)); ?>
                            </div>
                        </td>
                        <td><?php echo (int) ($plan['active_subscribers'] ?? 0); ?></td>
                        <td>
                            <div class="flex items-center gap-1">
                                <input type="hidden" name="is_active" value="0" form="<?php echo cc_h($formId); ?>">
                                <label class="inline-flex items-center gap-1 text-xs">
                                    <input type="checkbox" name="is_active" value="1" form="<?php echo cc_h($formId); ?>" <?php echo $isActive ? 'checked' : ''; ?>>
                                    <span class="cc-badge <?php echo $isActive ? 'cc-badge-success' : 'cc-badge-muted'; ?>">
                                        <?php echo $isActive ? 'Active' : 'Inactive'; ?>
                                    </span>
                                </label>
                            </div>
                        </td>
                        <td>
                            <div class="text-xs"><?php echo cc_h(cc_fmt_date($plan['start_date'] ?? null)); ?></div>
                            <div class="text-xs text-slate-400"><?php echo cc_h(cc_fmt_date($plan['end_date'] ?? null)); ?></div>
                        </td>
                        <td>
                            <div class="flex flex-wrap gap-1">
                                <form id="<?php echo cc_h($formId); ?>" method="post" data-cc-api data-cc-reload="true">
                                    <input type="hidden" name="action" value="plan_update">
                                    <input type="hidden" name="plan_id" value="<?php echo $planId; ?>">
                                    <input type="hidden" name="expected_updated_at" value="<?php echo cc_h($expectedUpdatedAt); ?>">
                                    <button type="submit" class="cc-link">Save</button>
                                </form>
                                <form method="post" data-cc-api data-cc-reload="true" data-confirm="Delete this plan? This cannot be undone.">
                                    <input type="hidden" name="action" value="plan_delete">
                                    <input type="hidden" name="plan_id" value="<?php echo $planId; ?>">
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

<section class="cc-overview-card mt-5">
    <div class="flex items-center justify-between gap-3 mb-3">
        <div>
            <h3 class="font-semibold text-slate-900">Plan Features</h3>
            <p class="text-xs text-slate-500">Manage marketing or entitlement feature records used across plans.</p>
        </div>
    </div>
    <form method="post" data-cc-api class="grid grid-cols-1 md:grid-cols-8 gap-2 mb-3">
        <input type="hidden" name="action" value="feature_create">
        <input type="text" name="title" placeholder="Feature title" required class="border border-slate-300 rounded px-3 py-2 text-sm md:col-span-2">
        <input type="text" name="description" placeholder="Description" class="border border-slate-300 rounded px-3 py-2 text-sm md:col-span-2">
        <input type="text" name="icon" value="fas fa-star" class="border border-slate-300 rounded px-3 py-2 text-sm">
        <input type="text" name="icon_color" value="blue" class="border border-slate-300 rounded px-3 py-2 text-sm">
        <input type="number" name="sort_order" min="0" value="0" class="border border-slate-300 rounded px-3 py-2 text-sm">
        <label class="inline-flex items-center gap-2 text-sm text-slate-700">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" value="1" checked>
            Active
        </label>
        <button type="submit" class="inline-flex items-center justify-center gap-2 bg-slate-900 text-white rounded px-3 py-2 text-sm font-semibold md:col-span-1">
            <i class="fas fa-plus"></i>Add Feature
        </button>
    </form>
    <?php if (empty($features)): ?>
        <div class="text-sm text-slate-500">No features configured.</div>
    <?php else: ?>
        <div class="cc-table-wrap">
            <table class="cc-table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Icon</th>
                        <th>Order</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($features as $feature): ?>
                        <?php
                        $featureId = (int) ($feature['id'] ?? 0);
                        $featureFormId = 'feature-update-' . $featureId;
                        $featureIsActive = (int) ($feature['is_active'] ?? 1) === 1;
                        ?>
                        <tr>
                            <td>
                                <input type="text" name="title" form="<?php echo cc_h($featureFormId); ?>"
                                    value="<?php echo cc_h((string) ($feature['title'] ?? '')); ?>"
                                    class="border border-slate-300 rounded px-2 py-1 text-xs w-48">
                            </td>
                            <td>
                                <input type="text" name="description" form="<?php echo cc_h($featureFormId); ?>"
                                    value="<?php echo cc_h((string) ($feature['description'] ?? '')); ?>"
                                    class="border border-slate-300 rounded px-2 py-1 text-xs w-64">
                            </td>
                            <td>
                                <div class="flex items-center gap-1">
                                    <input type="text" name="icon" form="<?php echo cc_h($featureFormId); ?>"
                                        value="<?php echo cc_h((string) ($feature['icon'] ?? 'fas fa-star')); ?>"
                                        class="border border-slate-300 rounded px-2 py-1 text-xs w-28">
                                    <input type="text" name="icon_color" form="<?php echo cc_h($featureFormId); ?>"
                                        value="<?php echo cc_h((string) ($feature['icon_color'] ?? 'blue')); ?>"
                                        class="border border-slate-300 rounded px-2 py-1 text-xs w-20">
                                </div>
                            </td>
                            <td>
                                <input type="number" min="0" name="sort_order" form="<?php echo cc_h($featureFormId); ?>"
                                    value="<?php echo (int) ($feature['sort_order'] ?? 0); ?>"
                                    class="border border-slate-300 rounded px-2 py-1 text-xs w-16">
                            </td>
                            <td>
                                <input type="hidden" name="is_active" value="0" form="<?php echo cc_h($featureFormId); ?>">
                                <label class="inline-flex items-center gap-1 text-xs">
                                    <input type="checkbox" name="is_active" value="1" form="<?php echo cc_h($featureFormId); ?>" <?php echo $featureIsActive ? 'checked' : ''; ?>>
                                    <span class="cc-badge <?php echo $featureIsActive ? 'cc-badge-success' : 'cc-badge-muted'; ?>">
                                        <?php echo $featureIsActive ? 'Active' : 'Inactive'; ?>
                                    </span>
                                </label>
                            </td>
                            <td>
                                <div class="flex flex-wrap gap-1">
                                    <form id="<?php echo cc_h($featureFormId); ?>" method="post" data-cc-api data-cc-reload="true">
                                        <input type="hidden" name="action" value="feature_update">
                                        <input type="hidden" name="feature_id" value="<?php echo $featureId; ?>">
                                        <input type="hidden" name="expected_updated_at" value="<?php echo cc_h((string) ($feature['updated_at'] ?? '')); ?>">
                                        <button type="submit" class="cc-link">Save</button>
                                    </form>
                                    <form method="post" data-cc-api data-cc-reload="true" data-confirm="Delete this feature?">
                                        <input type="hidden" name="action" value="feature_delete">
                                        <input type="hidden" name="feature_id" value="<?php echo $featureId; ?>">
                                        <input type="hidden" name="expected_updated_at" value="<?php echo cc_h((string) ($feature['updated_at'] ?? '')); ?>">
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
</section>

<section class="cc-overview-card mt-5">
    <div class="flex items-center justify-between gap-3 mb-3">
        <div>
            <h3 class="font-semibold text-slate-900">Subscription FAQs</h3>
            <p class="text-xs text-slate-500">Manage common billing and plan questions shown to students.</p>
        </div>
    </div>
    <form method="post" data-cc-api class="grid grid-cols-1 md:grid-cols-8 gap-2 mb-3">
        <input type="hidden" name="action" value="faq_create">
        <input type="text" name="question" placeholder="Question" required class="border border-slate-300 rounded px-3 py-2 text-sm md:col-span-3">
        <input type="text" name="answer" placeholder="Answer" required class="border border-slate-300 rounded px-3 py-2 text-sm md:col-span-3">
        <input type="number" name="sort_order" min="0" value="0" class="border border-slate-300 rounded px-3 py-2 text-sm">
        <label class="inline-flex items-center gap-2 text-sm text-slate-700">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" value="1" checked>
            Active
        </label>
        <button type="submit" class="inline-flex items-center justify-center gap-2 bg-slate-900 text-white rounded px-3 py-2 text-sm font-semibold md:col-span-1">
            <i class="fas fa-plus"></i>Add FAQ
        </button>
    </form>
    <?php if (empty($faqs)): ?>
        <div class="text-sm text-slate-500">No FAQs configured.</div>
    <?php else: ?>
        <div class="cc-table-wrap">
            <table class="cc-table">
                <thead>
                    <tr>
                        <th>Question</th>
                        <th>Answer</th>
                        <th>Order</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($faqs as $faq): ?>
                        <?php
                        $faqId = (int) ($faq['id'] ?? 0);
                        $faqFormId = 'faq-update-' . $faqId;
                        $faqIsActive = (int) ($faq['is_active'] ?? 1) === 1;
                        ?>
                        <tr>
                            <td>
                                <input type="text" name="question" form="<?php echo cc_h($faqFormId); ?>"
                                    value="<?php echo cc_h((string) ($faq['question'] ?? '')); ?>"
                                    class="border border-slate-300 rounded px-2 py-1 text-xs w-72">
                            </td>
                            <td>
                                <input type="text" name="answer" form="<?php echo cc_h($faqFormId); ?>"
                                    value="<?php echo cc_h((string) ($faq['answer'] ?? '')); ?>"
                                    class="border border-slate-300 rounded px-2 py-1 text-xs w-72">
                            </td>
                            <td>
                                <input type="number" min="0" name="sort_order" form="<?php echo cc_h($faqFormId); ?>"
                                    value="<?php echo (int) ($faq['sort_order'] ?? 0); ?>"
                                    class="border border-slate-300 rounded px-2 py-1 text-xs w-16">
                            </td>
                            <td>
                                <input type="hidden" name="is_active" value="0" form="<?php echo cc_h($faqFormId); ?>">
                                <label class="inline-flex items-center gap-1 text-xs">
                                    <input type="checkbox" name="is_active" value="1" form="<?php echo cc_h($faqFormId); ?>" <?php echo $faqIsActive ? 'checked' : ''; ?>>
                                    <span class="cc-badge <?php echo $faqIsActive ? 'cc-badge-success' : 'cc-badge-muted'; ?>">
                                        <?php echo $faqIsActive ? 'Active' : 'Inactive'; ?>
                                    </span>
                                </label>
                            </td>
                            <td>
                                <div class="flex flex-wrap gap-1">
                                    <form id="<?php echo cc_h($faqFormId); ?>" method="post" data-cc-api data-cc-reload="true">
                                        <input type="hidden" name="action" value="faq_update">
                                        <input type="hidden" name="faq_id" value="<?php echo $faqId; ?>">
                                        <input type="hidden" name="expected_updated_at" value="<?php echo cc_h((string) ($faq['updated_at'] ?? '')); ?>">
                                        <button type="submit" class="cc-link">Save</button>
                                    </form>
                                    <form method="post" data-cc-api data-cc-reload="true" data-confirm="Delete this FAQ?">
                                        <input type="hidden" name="action" value="faq_delete">
                                        <input type="hidden" name="faq_id" value="<?php echo $faqId; ?>">
                                        <input type="hidden" name="expected_updated_at" value="<?php echo cc_h((string) ($faq['updated_at'] ?? '')); ?>">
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
</section>

<section class="cc-overview-card mt-5">
    <div class="flex items-center justify-between gap-3 mb-3">
        <div>
            <h3 class="font-semibold text-slate-900">Payment Methods</h3>
            <p class="text-xs text-slate-500">Create, update, and disable payment channels used for subscriptions.</p>
        </div>
    </div>
    <form method="post" data-cc-api class="grid grid-cols-1 md:grid-cols-12 gap-2 mb-3">
        <input type="hidden" name="action" value="payment_method_create">
        <input type="text" name="name" placeholder="Method name" required class="border border-slate-300 rounded px-3 py-2 text-sm md:col-span-2">
        <select name="provider" class="border border-slate-300 rounded px-3 py-2 text-sm">
            <?php foreach ($providerOptions as $provider): ?>
                <option value="<?php echo cc_h($provider); ?>"><?php echo cc_h($provider); ?></option>
            <?php endforeach; ?>
        </select>
        <select name="currency" class="border border-slate-300 rounded px-3 py-2 text-sm">
            <?php foreach ($supportedCurrencies as $currencyCode => $currencyMeta): ?>
                <option value="<?php echo cc_h($currencyCode); ?>" <?php echo $currencyCode === $defaultCurrency ? 'selected' : ''; ?>>
                    <?php echo cc_h($currencyCode . ' - ' . ($currencyMeta['name'] ?? $currencyCode)); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <input type="number" step="0.01" min="0" name="processing_fee" value="0" placeholder="Fee %" class="border border-slate-300 rounded px-3 py-2 text-sm">
        <input type="number" step="0.01" min="0" name="min_amount" value="0" placeholder="Min" class="border border-slate-300 rounded px-3 py-2 text-sm">
        <input type="number" step="0.01" min="0" name="max_amount" placeholder="Max" class="border border-slate-300 rounded px-3 py-2 text-sm">
        <input type="number" min="0" name="sort_order" value="0" class="border border-slate-300 rounded px-3 py-2 text-sm">
        <label class="inline-flex items-center gap-2 text-sm text-slate-700">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" value="1" checked>
            Active
        </label>
        <label class="inline-flex items-center gap-2 text-sm text-slate-700">
            <input type="hidden" name="test_mode" value="0">
            <input type="checkbox" name="test_mode" value="1">
            Test
        </label>
        <input type="text" name="provider_config" placeholder="Provider config (optional)" class="border border-slate-300 rounded px-3 py-2 text-sm md:col-span-2">
        <input type="text" name="description" placeholder="Description" class="border border-slate-300 rounded px-3 py-2 text-sm md:col-span-4">
        <button type="submit" class="inline-flex items-center justify-center gap-2 bg-slate-900 text-white rounded px-3 py-2 text-sm font-semibold md:col-span-2">
            <i class="fas fa-plus"></i>Add Method
        </button>
    </form>
    <?php if (empty($paymentMethods)): ?>
        <div class="text-sm text-slate-500">No payment methods configured.</div>
    <?php else: ?>
        <div class="cc-table-wrap">
            <table class="cc-table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Provider</th>
                        <th>Currency</th>
                        <th>Fees & Limits</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($paymentMethods as $method): ?>
                        <?php
                        $methodId = (int) ($method['id'] ?? 0);
                        $methodFormId = 'payment-method-update-' . $methodId;
                        $methodIsActive = (int) ($method['is_active'] ?? 1) === 1;
                        $methodTestMode = (int) ($method['test_mode'] ?? 0) === 1;
                        ?>
                        <tr>
                            <td>
                                <input type="text" name="name" form="<?php echo cc_h($methodFormId); ?>"
                                    value="<?php echo cc_h((string) ($method['name'] ?? '')); ?>"
                                    class="border border-slate-300 rounded px-2 py-1 text-xs w-44">
                                <input type="text" name="description" form="<?php echo cc_h($methodFormId); ?>"
                                    value="<?php echo cc_h((string) ($method['description'] ?? '')); ?>"
                                    class="border border-slate-300 rounded px-2 py-1 text-xs w-60 mt-1">
                            </td>
                            <td>
                                <?php $providerValue = strtolower((string) ($method['provider'] ?? 'other')); ?>
                                <select name="provider" form="<?php echo cc_h($methodFormId); ?>" class="border border-slate-300 rounded px-2 py-1 text-xs">
                                    <?php if (!in_array($providerValue, $providerOptions, true)): ?>
                                        <option value="<?php echo cc_h($providerValue); ?>" selected>
                                            <?php echo cc_h($providerValue); ?>
                                        </option>
                                    <?php endif; ?>
                                    <?php foreach ($providerOptions as $provider): ?>
                                        <option value="<?php echo cc_h($provider); ?>" <?php echo $providerValue === $provider ? 'selected' : ''; ?>>
                                            <?php echo cc_h($provider); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <input type="text" name="provider_config" form="<?php echo cc_h($methodFormId); ?>"
                                    value="<?php echo cc_h((string) ($method['provider_config'] ?? '')); ?>"
                                    class="border border-slate-300 rounded px-2 py-1 text-xs w-40 mt-1"
                                    placeholder="Config">
                            </td>
                            <td>
                                <?php $methodCurrency = strtoupper((string) ($method['currency'] ?? 'SAR')); ?>
                                <select name="currency" form="<?php echo cc_h($methodFormId); ?>" class="border border-slate-300 rounded px-2 py-1 text-xs">
                                    <?php if (!isset($supportedCurrencies[$methodCurrency])): ?>
                                        <option value="<?php echo cc_h($methodCurrency); ?>" selected>
                                            <?php echo cc_h($methodCurrency); ?>
                                        </option>
                                    <?php endif; ?>
                                    <?php foreach ($supportedCurrencies as $currencyCode => $currencyMeta): ?>
                                        <option value="<?php echo cc_h($currencyCode); ?>" <?php echo $currencyCode === $methodCurrency ? 'selected' : ''; ?>>
                                            <?php echo cc_h($currencyCode . ' - ' . ($currencyMeta['name'] ?? $currencyCode)); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <input type="number" min="0" name="sort_order" form="<?php echo cc_h($methodFormId); ?>"
                                    value="<?php echo (int) ($method['sort_order'] ?? 0); ?>"
                                    class="border border-slate-300 rounded px-2 py-1 text-xs w-16 mt-1">
                            </td>
                            <td>
                                <div class="flex items-center gap-1">
                                    <input type="number" step="0.01" min="0" name="processing_fee" form="<?php echo cc_h($methodFormId); ?>"
                                        value="<?php echo cc_h((string) ($method['processing_fee'] ?? '0')); ?>"
                                        class="border border-slate-300 rounded px-2 py-1 text-xs w-16" placeholder="Fee">
                                    <input type="number" step="0.01" min="0" name="min_amount" form="<?php echo cc_h($methodFormId); ?>"
                                        value="<?php echo cc_h((string) ($method['min_amount'] ?? '0')); ?>"
                                        class="border border-slate-300 rounded px-2 py-1 text-xs w-20" placeholder="Min">
                                    <input type="number" step="0.01" min="0" name="max_amount" form="<?php echo cc_h($methodFormId); ?>"
                                        value="<?php echo cc_h((string) ($method['max_amount'] ?? '')); ?>"
                                        class="border border-slate-300 rounded px-2 py-1 text-xs w-20" placeholder="Max">
                                </div>
                            </td>
                            <td>
                                <input type="hidden" name="is_active" value="0" form="<?php echo cc_h($methodFormId); ?>">
                                <label class="inline-flex items-center gap-1 text-xs">
                                    <input type="checkbox" name="is_active" value="1" form="<?php echo cc_h($methodFormId); ?>" <?php echo $methodIsActive ? 'checked' : ''; ?>>
                                    <span class="cc-badge <?php echo $methodIsActive ? 'cc-badge-success' : 'cc-badge-muted'; ?>">
                                        <?php echo $methodIsActive ? 'Active' : 'Inactive'; ?>
                                    </span>
                                </label>
                                <input type="hidden" name="test_mode" value="0" form="<?php echo cc_h($methodFormId); ?>">
                                <label class="inline-flex items-center gap-1 text-xs ml-2">
                                    <input type="checkbox" name="test_mode" value="1" form="<?php echo cc_h($methodFormId); ?>" <?php echo $methodTestMode ? 'checked' : ''; ?>>
                                    Test
                                </label>
                            </td>
                            <td>
                                <div class="flex flex-wrap gap-1">
                                    <form id="<?php echo cc_h($methodFormId); ?>" method="post" data-cc-api data-cc-reload="true">
                                        <input type="hidden" name="action" value="payment_method_update">
                                        <input type="hidden" name="method_id" value="<?php echo $methodId; ?>">
                                        <input type="hidden" name="expected_updated_at" value="<?php echo cc_h((string) ($method['updated_at'] ?? '')); ?>">
                                        <button type="submit" class="cc-link">Save</button>
                                    </form>
                                    <form method="post" data-cc-api data-cc-reload="true" data-confirm="Delete this payment method?">
                                        <input type="hidden" name="action" value="payment_method_delete">
                                        <input type="hidden" name="method_id" value="<?php echo $methodId; ?>">
                                        <input type="hidden" name="expected_updated_at" value="<?php echo cc_h((string) ($method['updated_at'] ?? '')); ?>">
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
</section>
