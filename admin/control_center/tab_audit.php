<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
// Include-only: must be loaded via subscription control center / API dispatcher.
if (!defined('SUBSCRIPTION_CONTROL_CONTEXT')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    header('X-Robots-Tag: noindex, nofollow');
    exit("403 Forbidden\n");
}

$limit = (int) ($_GET['limit'] ?? 50);
if ($limit <= 0) {
    $limit = 50;
}
if ($limit > 200) {
    $limit = 200;
}

$page = (int) ($_GET['page'] ?? 1);
if ($page <= 0) {
    $page = 1;
}

$rawFilters = [
    'user_id' => (int) ($_GET['user_id'] ?? 0),
    'action' => trim((string) ($_GET['action'] ?? '')),
    'resource_type' => trim((string) ($_GET['resource_type'] ?? '')),
    'severity' => trim((string) ($_GET['severity'] ?? '')),
    'date_from' => trim((string) ($_GET['date_from'] ?? '')),
    'date_to' => trim((string) ($_GET['date_to'] ?? '')),
];

$filters = array_filter($rawFilters, function ($value) {
    if (is_int($value)) {
        return $value > 0;
    }
    return $value !== '';
});

$stats = $service->getAuditStatisticsOverview(30);
$filterOptions = $service->getAuditFilterOptions(250);
$totalRows = $service->countAuditOverview($filters);
$totalPages = $totalRows > 0 ? (int) ceil($totalRows / $limit) : 1;
if ($page > $totalPages) {
    $page = $totalPages;
}
$offset = ($page - 1) * $limit;
$auditRows = $service->getAuditOverview($limit, $filters, $offset);

$queryBase = [
    'tab' => 'audit',
    'limit' => $limit,
];
foreach ($rawFilters as $key => $value) {
    if (is_int($value) && $value <= 0) {
        continue;
    }
    if (is_string($value) && $value === '') {
        continue;
    }
    $queryBase[$key] = $value;
}
?>

<div class="flex items-center justify-between gap-3 mb-4">
    <div>
        <h2 class="text-lg font-bold text-slate-900">Audit Timeline</h2>
        <p class="text-sm text-slate-500">Filter and trace admin activity across plans, payments, and registration actions.</p>
    </div>
    <div class="flex flex-wrap gap-2">
        <a class="cc-link" href="audit_logs.php"><i class="fas fa-arrow-up-right-from-square"></i>Audit Logs</a>
        <a class="cc-link" href="user_activation_logs.php"><i class="fas fa-arrow-up-right-from-square"></i>Activation Logs</a>
    </div>
</div>

<section class="cc-overview-grid mb-4">
    <article class="cc-overview-card kpi indigo">
        <div class="cc-overview-top">
            <div class="cc-overview-label">Total (30d)</div>
            <i class="fas fa-list"></i>
        </div>
        <div class="cc-overview-value"><?php echo (int) ($stats['total_logs'] ?? 0); ?></div>
    </article>
    <article class="cc-overview-card kpi red">
        <div class="cc-overview-top">
            <div class="cc-overview-label">Errors (30d)</div>
            <i class="fas fa-triangle-exclamation"></i>
        </div>
        <div class="cc-overview-value"><?php echo (int) ($stats['error_logs'] ?? 0); ?></div>
    </article>
    <article class="cc-overview-card kpi amber">
        <div class="cc-overview-top">
            <div class="cc-overview-label">Warnings (30d)</div>
            <i class="fas fa-circle-exclamation"></i>
        </div>
        <div class="cc-overview-value"><?php echo (int) ($stats['warning_logs'] ?? 0); ?></div>
    </article>
    <article class="cc-overview-card kpi emerald">
        <div class="cc-overview-top">
            <div class="cc-overview-label">Active Users (30d)</div>
            <i class="fas fa-user-shield"></i>
        </div>
        <div class="cc-overview-value"><?php echo (int) ($stats['active_users'] ?? 0); ?></div>
    </article>
</section>

<section class="cc-overview-card mb-4">
    <form method="get" class="grid grid-cols-1 md:grid-cols-8 gap-2">
        <input type="hidden" name="tab" value="audit">
        <select name="user_id" class="border border-slate-300 rounded px-3 py-2 text-sm">
            <option value="">All users</option>
            <?php foreach (($filterOptions['users'] ?? []) as $user): ?>
                <?php
                $userId = (int) ($user['id'] ?? 0);
                $userName = trim((string) ($user['first_name'] ?? '') . ' ' . (string) ($user['last_name'] ?? ''));
                if ($userName === '') {
                    $userName = (string) ($user['username'] ?? ('User #' . $userId));
                }
                ?>
                <option value="<?php echo $userId; ?>" <?php echo $rawFilters['user_id'] === $userId ? 'selected' : ''; ?>>
                    <?php echo cc_h($userName . ' (#' . $userId . ')'); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <select name="action" class="border border-slate-300 rounded px-3 py-2 text-sm">
            <option value="">All actions</option>
            <?php foreach (($filterOptions['actions'] ?? []) as $action): ?>
                <option value="<?php echo cc_h($action); ?>" <?php echo $rawFilters['action'] === $action ? 'selected' : ''; ?>>
                    <?php echo cc_h($action); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <select name="resource_type" class="border border-slate-300 rounded px-3 py-2 text-sm">
            <option value="">All resources</option>
            <?php foreach (($filterOptions['resources'] ?? []) as $resourceType): ?>
                <option value="<?php echo cc_h($resourceType); ?>" <?php echo $rawFilters['resource_type'] === $resourceType ? 'selected' : ''; ?>>
                    <?php echo cc_h($resourceType); ?>
                </option>
            <?php endforeach; ?>
        </select>

        <select name="severity" class="border border-slate-300 rounded px-3 py-2 text-sm">
            <option value="">All severities</option>
            <option value="info" <?php echo $rawFilters['severity'] === 'info' ? 'selected' : ''; ?>>Info</option>
            <option value="warning" <?php echo $rawFilters['severity'] === 'warning' ? 'selected' : ''; ?>>Warning</option>
            <option value="error" <?php echo $rawFilters['severity'] === 'error' ? 'selected' : ''; ?>>Error</option>
        </select>

        <input type="date" name="date_from" value="<?php echo cc_h($rawFilters['date_from']); ?>" class="border border-slate-300 rounded px-3 py-2 text-sm">
        <input type="date" name="date_to" value="<?php echo cc_h($rawFilters['date_to']); ?>" class="border border-slate-300 rounded px-3 py-2 text-sm">

        <select name="limit" class="border border-slate-300 rounded px-3 py-2 text-sm">
            <?php foreach ([25, 50, 100, 200] as $pageSize): ?>
                <option value="<?php echo $pageSize; ?>" <?php echo $limit === $pageSize ? 'selected' : ''; ?>>
                    <?php echo $pageSize; ?> / page
                </option>
            <?php endforeach; ?>
        </select>

        <div class="flex items-center gap-2">
            <button type="submit" class="cc-link">Apply</button>
            <a class="cc-link" href="subscription_control_center.php?tab=audit">Reset</a>
        </div>
    </form>
</section>

<?php if (empty($auditRows)): ?>
    <div class="cc-alert">No audit records found for the current filter set.</div>
<?php else: ?>
    <div class="cc-table-wrap">
        <table class="cc-table">
            <thead>
                <tr>
                    <th>When</th>
                    <th>Actor</th>
                    <th>Action</th>
                    <th>Resource</th>
                    <th>Severity</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($auditRows as $row): ?>
                    <?php
                    $severity = strtolower((string) ($row['severity'] ?? 'info'));
                    $severityClass = 'cc-badge-muted';
                    if ($severity === 'error') {
                        $severityClass = 'cc-badge-danger';
                    } elseif ($severity === 'warning') {
                        $severityClass = 'cc-badge-warning';
                    } elseif ($severity === 'info') {
                        $severityClass = 'cc-badge-success';
                    }
                    $fullName = trim((string) ($row['first_name'] ?? '') . ' ' . (string) ($row['last_name'] ?? ''));
                    ?>
                    <tr>
                        <td><?php echo cc_h(cc_fmt_datetime($row['created_at'] ?? null)); ?></td>
                        <td>
                            <div class="font-semibold text-slate-900"><?php echo cc_h($fullName !== '' ? $fullName : ($row['username'] ?? 'System')); ?></div>
                            <div class="text-xs text-slate-500"><?php echo cc_h($row['username'] ?? '-'); ?></div>
                        </td>
                        <td><?php echo cc_h($row['action'] ?? '-'); ?></td>
                        <td>
                            <div class="text-xs"><?php echo cc_h($row['resource_type'] ?? '-'); ?></div>
                            <div class="text-xs text-slate-400">#<?php echo (int) ($row['resource_id'] ?? 0); ?></div>
                        </td>
                        <td><span class="cc-badge <?php echo $severityClass; ?>"><?php echo cc_h($severity); ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <div class="flex items-center justify-between mt-3">
        <div class="text-xs text-slate-500">
            Showing page <?php echo $page; ?> of <?php echo $totalPages; ?> (<?php echo $totalRows; ?> total rows)
        </div>
        <div class="flex items-center gap-2">
            <?php if ($page > 1): ?>
                <a class="cc-link" href="subscription_control_center.php?<?php echo cc_h(http_build_query(array_merge($queryBase, ['page' => $page - 1]))); ?>">Previous</a>
            <?php endif; ?>
            <?php if ($page < $totalPages): ?>
                <a class="cc-link" href="subscription_control_center.php?<?php echo cc_h(http_build_query(array_merge($queryBase, ['page' => $page + 1]))); ?>">Next</a>
            <?php endif; ?>
        </div>
    </div>
<?php endif; ?>
