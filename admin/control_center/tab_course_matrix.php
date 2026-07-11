<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
// Include-only: must be loaded via subscription control center / API dispatcher.
if (!defined('SUBSCRIPTION_CONTROL_CONTEXT')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    header('X-Robots-Tag: noindex, nofollow');
    exit("403 Forbidden\n");
}

$allPlanOptions = is_array($plansForFilter) ? $plansForFilter : [];
$plansForFilter = array_values(array_filter($allPlanOptions, static function ($planOption) {
    return (int) ($planOption['is_active'] ?? 0) === 1;
}));
$archivedPlanCount = max(0, count($allPlanOptions) - count($plansForFilter));

$planId = (int) $selectedPlanId;
$editablePlanIds = array_map(static function ($planOption) {
    return (int) ($planOption['id'] ?? 0);
}, $plansForFilter);

if ($planId <= 0 || !in_array($planId, $editablePlanIds, true)) {
    $planId = !empty($plansForFilter) ? (int) $plansForFilter[0]['id'] : 0;
}

$selectedPlan = null;
foreach ($plansForFilter as $planOption) {
    if ((int) ($planOption['id'] ?? 0) === $planId) {
        $selectedPlan = $planOption;
        break;
    }
}

$matrixStats = $planId > 0 ? $service->getCourseMatrixStats($planId) : [];
$matrixRows = $planId > 0 ? $service->getCourseMatrixOverview($planId, 500) : [];
$copySourceCount = 0;
foreach ($plansForFilter as $planOption) {
    if ((int) ($planOption['id'] ?? 0) !== $planId) {
        $copySourceCount++;
    }
}
?>

<div class="flex flex-col gap-3 mb-4">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-lg font-bold text-slate-900">Plan Course Matrix</h2>
            <p class="text-sm text-slate-500">Manage per-plan course overrides using the same access rules students actually receive.</p>
        </div>
        <?php if ($planId > 0): ?>
            <a class="cc-link"
                href="course_plan_assignment.php?tab=plan&plan_id=<?php echo (int) $planId; ?>">
                <i class="fas fa-arrow-up-right-from-square"></i>Edit In Legacy Matrix
            </a>
        <?php endif; ?>
    </div>

    <form method="get" class="flex flex-wrap items-center gap-2">
        <input type="hidden" name="tab" value="course_matrix">
        <label for="cc-plan-id" class="text-sm font-semibold text-slate-700">Plan:</label>
        <select id="cc-plan-id" name="plan_id" class="border border-slate-300 rounded px-3 py-2 text-sm">
            <?php foreach ($plansForFilter as $planOption): ?>
                <option value="<?php echo (int) ($planOption['id'] ?? 0); ?>" <?php echo (int) ($planOption['id'] ?? 0) === $planId ? 'selected' : ''; ?>>
                    <?php echo cc_h($planOption['name'] ?? 'Untitled'); ?> (<?php echo cc_h(strtoupper((string) ($planOption['level'] ?? '-'))); ?>)
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit"
            class="inline-flex items-center gap-2 bg-slate-900 text-white rounded px-3 py-2 text-sm font-semibold">
            <i class="fas fa-filter"></i>Load
        </button>
    </form>
</div>

<?php if ($archivedPlanCount > 0): ?>
    <div class="cc-alert mb-4">
        <?php echo (int) $archivedPlanCount; ?> archived or inactive plan<?php echo $archivedPlanCount === 1 ? '' : 's'; ?> hidden from editing here. Use plan management if you need to review old catalog history.
    </div>
<?php endif; ?>

<?php if ($planId <= 0): ?>
    <div class="cc-alert">No subscription plans available.</div>
<?php else: ?>
    <div class="cc-overview-card mb-4">
        <div class="text-sm text-slate-700">
            Free courses are always included. Plan overrides only apply to paid-catalog courses, and <strong>Use default</strong> follows the same runtime access rules students actually receive.
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-3 mb-4">
        <form method="post" data-cc-api data-cc-reload="true" class="cc-overview-card flex flex-wrap items-center gap-2">
            <input type="hidden" name="action" value="course_permission_bulk_all">
            <input type="hidden" name="plan_id" value="<?php echo (int) $planId; ?>">
            <span class="text-sm font-semibold text-slate-700">Apply to all paid-catalog courses:</span>
            <select name="access_type" class="border border-slate-300 rounded px-2 py-1 text-sm">
                <option value="inherit">Use default</option>
                <option value="allow">Include</option>
                <option value="deny">Exclude</option>
            </select>
            <button type="submit" class="cc-link" data-confirm="Apply this access type to all courses in this plan?">Apply</button>
        </form>

        <form method="post" data-cc-api data-cc-reload="true" class="cc-overview-card flex flex-wrap items-center gap-2">
            <input type="hidden" name="action" value="course_permissions_copy">
            <input type="hidden" name="to_plan_id" value="<?php echo (int) $planId; ?>">
            <span class="text-sm font-semibold text-slate-700">Copy from plan:</span>
            <select name="from_plan_id" class="border border-slate-300 rounded px-2 py-1 text-sm" <?php echo $copySourceCount <= 0 ? 'disabled' : ''; ?>>
                <?php if ($copySourceCount <= 0): ?>
                    <option value="">No source plans</option>
                <?php else: ?>
                    <?php foreach ($plansForFilter as $planOption): ?>
                        <?php if ((int) ($planOption['id'] ?? 0) === $planId)
                            continue; ?>
                        <option value="<?php echo (int) ($planOption['id'] ?? 0); ?>">
                            <?php echo cc_h($planOption['name'] ?? ('Plan #' . (int) ($planOption['id'] ?? 0))); ?>
                        </option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
            <button type="submit" class="cc-link" data-confirm="Replace current plan matrix by copied permissions?" <?php echo $copySourceCount <= 0 ? 'disabled' : ''; ?>>Copy</button>
        </form>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-4">
        <div class="cc-overview-card">
            <div class="cc-overview-label">Plan</div>
            <div class="cc-overview-value text-base"><?php echo cc_h($selectedPlan['name'] ?? ('#' . $planId)); ?></div>
        </div>
        <div class="cc-overview-card">
            <div class="cc-overview-label">Accessible Now</div>
            <div class="cc-overview-value"><?php echo (int) ($matrixStats['accessible_courses'] ?? ($matrixStats['allowed_courses'] ?? 0)); ?></div>
        </div>
        <div class="cc-overview-card">
            <div class="cc-overview-label">Explicit Allow</div>
            <div class="cc-overview-value"><?php echo (int) ($matrixStats['explicit_allowed_courses'] ?? 0); ?></div>
        </div>
        <div class="cc-overview-card">
            <div class="cc-overview-label">Explicit Deny</div>
            <div class="cc-overview-value"><?php echo (int) ($matrixStats['denied_courses'] ?? 0); ?></div>
        </div>
        <div class="cc-overview-card">
            <div class="cc-overview-label">Using Default</div>
            <div class="cc-overview-value"><?php echo (int) ($matrixStats['inherited_permissions'] ?? ($matrixStats['inherited_courses'] ?? 0)); ?></div>
        </div>
    </div>

    <?php if (empty($matrixRows)): ?>
        <div class="cc-alert">No active courses found for matrix rendering.</div>
    <?php else: ?>
        <div class="cc-table-wrap">
            <table class="cc-table">
                <thead>
                    <tr>
                        <th>Course</th>
                        <th>Category</th>
                        <th>Course Default</th>
                        <th>Override</th>
                        <th>Effective Access</th>
                        <th>Set Override</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($matrixRows as $row): ?>
                        <?php
                        $accessType = strtolower((string) ($row['access_type'] ?? 'inherit'));
                        $supportsOverrides = (int) ($row['supports_plan_overrides'] ?? 1) === 1;
                        $effectiveAccess = (int) ($row['effective_access'] ?? 0) === 1;
                        $effectiveReason = trim((string) ($row['effective_reason'] ?? ''));
                        $badgeClass = 'cc-badge-muted';
                        if ($accessType === 'allow') {
                            $badgeClass = 'cc-badge-success';
                        } elseif ($accessType === 'deny') {
                            $badgeClass = 'cc-badge-danger';
                        }

                        $defaultLabel = ((int) ($row['is_free'] ?? 0) === 1 || strtolower((string) ($row['subscription_level'] ?? '')) === 'free')
                            ? 'Free'
                            : (strtolower((string) ($row['subscription_level'] ?? '')) === 'all'
                                ? 'Paid Catalog'
                                : ucwords(str_replace('_', ' ', (string) ($row['subscription_level'] ?? 'Restricted'))));
                        ?>
                        <tr>
                            <td>
                                <div class="font-semibold text-slate-900"><?php echo cc_h($row['title'] ?? 'Untitled'); ?></div>
                                <div class="text-xs text-slate-500">#<?php echo (int) ($row['id'] ?? 0); ?></div>
                            </td>
                            <td><?php echo cc_h($row['category'] ?? '-'); ?></td>
                            <td>
                                <span class="cc-badge <?php echo ((int) ($row['is_free'] ?? 0) === 1) ? 'cc-badge-success' : 'cc-badge-muted'; ?>">
                                    <?php echo cc_h($defaultLabel); ?>
                                </span>
                            </td>
                            <td>
                                <span class="cc-badge <?php echo $badgeClass; ?>">
                                    <?php echo $accessType === 'inherit' ? 'USE DEFAULT' : cc_h(strtoupper($accessType)); ?>
                                </span>
                            </td>
                            <td>
                                <div class="flex flex-col gap-1">
                                    <span class="cc-badge <?php echo $effectiveAccess ? 'cc-badge-success' : 'cc-badge-danger'; ?>">
                                        <?php echo $effectiveAccess ? 'INCLUDED' : 'BLOCKED'; ?>
                                    </span>
                                    <?php if ($effectiveReason !== ''): ?>
                                        <div class="text-xs text-slate-500"><?php echo cc_h($effectiveReason); ?></div>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <?php if (!$supportsOverrides): ?>
                                    <div class="text-xs text-slate-500">Locked for free courses</div>
                                <?php else: ?>
                                    <form method="post" data-cc-api data-cc-reload="true" class="flex items-center gap-1">
                                        <input type="hidden" name="action" value="course_permission_set">
                                        <input type="hidden" name="plan_id" value="<?php echo (int) $planId; ?>">
                                        <input type="hidden" name="course_id" value="<?php echo (int) ($row['id'] ?? 0); ?>">
                                        <select name="access_type" class="border border-slate-300 rounded px-2 py-1 text-xs">
                                            <option value="inherit" <?php echo $accessType === 'inherit' ? 'selected' : ''; ?>>Use default</option>
                                            <option value="allow" <?php echo $accessType === 'allow' ? 'selected' : ''; ?>>Include</option>
                                            <option value="deny" <?php echo $accessType === 'deny' ? 'selected' : ''; ?>>Exclude</option>
                                        </select>
                                        <button type="submit" class="cc-link">Save</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
<?php endif; ?>
