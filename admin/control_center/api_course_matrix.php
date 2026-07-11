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

if ($requestMethod === 'GET') {
    if ($action !== 'course_matrix_overview') {
        ccApiError('Unsupported action for course matrix endpoint', 400);
    }

    $planId = ccApiReadInt('plan_id', 0, 0, 1000000);
    if ($planId <= 0) {
        ccApiError('plan_id is required', 400);
    }

    $limit = ccApiReadInt('limit', 250, 1, 1200);

    ccApiSuccess([
        'plan_id' => $planId,
        'matrix_stats' => $service->getCourseMatrixStats($planId),
        'matrix_rows' => $service->getCourseMatrixOverview($planId, $limit),
        'feature_enabled' => (bool) $featureEnabled,
        'preview_mode' => (bool) $previewMode
    ]);
}

$adminId = (int) ($_SESSION['user_id'] ?? 0);
if ($adminId <= 0) {
    ccApiError('Unauthorized user context', 401);
}
$idempotencyKey = ccApiIdempotencyKey(true);

if ($action === 'course_permission_set') {
    $planId = (int) ($_POST['plan_id'] ?? 0);
    $courseId = (int) ($_POST['course_id'] ?? 0);
    $accessType = ccApiReadString('access_type', 'inherit', true);
    $result = $service->setCoursePermission($planId, $courseId, $accessType, $adminId, $idempotencyKey);
    if (!($result['success'] ?? false)) {
        ccApiError((string) ($result['error'] ?? 'Failed to set course permission.'), 422, ['result' => $result]);
    }
    ccApiSuccess([
        'result' => $result,
        'matrix_stats' => $service->getCourseMatrixStats($planId)
    ]);
}

if ($action === 'course_permission_bulk_all') {
    $planId = (int) ($_POST['plan_id'] ?? 0);
    $accessType = ccApiReadString('access_type', 'inherit', true);
    $result = $service->bulkSetCoursePermissionAll($planId, $accessType, $adminId, $idempotencyKey);
    if (!($result['success'] ?? false)) {
        ccApiError((string) ($result['error'] ?? 'Failed to apply bulk course permissions.'), 422, ['result' => $result]);
    }
    ccApiSuccess([
        'result' => $result,
        'matrix_stats' => $service->getCourseMatrixStats($planId)
    ]);
}

if ($action === 'course_permissions_copy') {
    $fromPlanId = (int) ($_POST['from_plan_id'] ?? 0);
    $toPlanId = (int) ($_POST['to_plan_id'] ?? 0);
    $result = $service->copyCoursePermissionsBetweenPlans($fromPlanId, $toPlanId, $adminId, $idempotencyKey);
    if (!($result['success'] ?? false)) {
        ccApiError((string) ($result['error'] ?? 'Failed to copy course permissions.'), 422, ['result' => $result]);
    }
    ccApiSuccess([
        'result' => $result,
        'matrix_stats' => $service->getCourseMatrixStats($toPlanId)
    ]);
}

ccApiError('Unsupported action for course matrix endpoint', 400);
