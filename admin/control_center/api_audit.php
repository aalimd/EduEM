<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
// Include-only: must be loaded via subscription control center / API dispatcher.
if (!defined('SUBSCRIPTION_CONTROL_CONTEXT')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    header('X-Robots-Tag: noindex, nofollow');
    exit("403 Forbidden\n");
}

require_once __DIR__ . '/api_helpers.php';

if (!isset($service, $action, $requestMethod)) {
    ccApiError('Invalid dispatcher context', 500);
}

if ($requestMethod !== 'GET') {
    ccApiError('Audit endpoint is read-only.', 405);
}

if ($action !== 'audit_overview') {
    ccApiError('Unsupported action for audit endpoint', 400);
}

$limit = ccApiReadInt('limit', 50, 1, 500);
$page = ccApiReadInt('page', 1, 1, 1000000);
$statsDays = ccApiReadInt('stats_days', 30, 1, 365);
$offset = ($page - 1) * $limit;
$actionFilter = ccApiReadString('log_action', '', false);
if ($actionFilter === '' && isset($_GET['action_filter'])) {
    $actionFilter = trim((string) $_GET['action_filter']);
}

$filters = [
    'user_id' => ccApiReadInt('user_id', 0, 0, 1000000),
    'action' => $actionFilter,
    'resource_type' => ccApiReadString('resource_type', '', false),
    'severity' => ccApiReadString('severity', '', false),
    'date_from' => ccApiReadString('date_from', '', false),
    'date_to' => ccApiReadString('date_to', '', false),
];
$filters = array_filter($filters, function ($value) {
    if (is_int($value)) {
        return $value > 0;
    }
    return trim((string) $value) !== '';
});

$totalRows = $service->countAuditOverview($filters);
$totalPages = $totalRows > 0 ? (int) ceil($totalRows / $limit) : 1;
if ($page > $totalPages) {
    $page = $totalPages;
    $offset = ($page - 1) * $limit;
}

ccApiSuccess([
    'audit_rows' => $service->getAuditOverview($limit, $filters, $offset),
    'stats' => $service->getAuditStatisticsOverview($statsDays),
    'filter_options' => $service->getAuditFilterOptions(250),
    'filters' => $filters,
    'pagination' => [
        'page' => $page,
        'limit' => $limit,
        'total_rows' => $totalRows,
        'total_pages' => $totalPages
    ],
    'stats_days' => $statsDays,
    'feature_enabled' => (bool) $featureEnabled,
    'preview_mode' => (bool) $previewMode
]);
