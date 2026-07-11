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
    if ($action !== 'subscriptions_overview') {
        ccApiError('Unsupported action for subscriptions endpoint', 400);
    }

    $limit = ccApiReadInt('limit', 120, 1, 1000);

    ccApiSuccess([
        'subscriptions' => $service->getSubscriptionsOverview($limit),
        'feature_enabled' => (bool) $featureEnabled,
        'preview_mode' => (bool) $previewMode
    ]);
}

$adminId = (int) ($_SESSION['user_id'] ?? 0);
if ($adminId <= 0) {
    ccApiError('Unauthorized user context', 401);
}
$idempotencyKey = ccApiIdempotencyKey(true);

if ($action === 'subscription_assign') {
    $userId = (int) ($_POST['user_id'] ?? 0);
    $planId = (int) ($_POST['plan_id'] ?? 0);
    $result = $service->assignSubscription($userId, $planId, $adminId, $idempotencyKey);
    if (!($result['success'] ?? false)) {
        ccApiError((string) ($result['error'] ?? 'Failed to assign subscription.'), 422, ['result' => $result]);
    }
    ccApiSuccess(['result' => $result]);
}

if ($action === 'subscription_cancel') {
    $subscriptionId = (int) ($_POST['subscription_id'] ?? 0);
    $expectedUpdatedAt = ccApiReadString('expected_updated_at', '', true);
    $result = $service->cancelSubscription($subscriptionId, $adminId, $idempotencyKey, $expectedUpdatedAt);
    if (!($result['success'] ?? false)) {
        ccApiError((string) ($result['error'] ?? 'Failed to cancel subscription.'), 422, ['result' => $result]);
    }
    ccApiSuccess(['result' => $result]);
}

if ($action === 'subscription_delete') {
    $subscriptionId = (int) ($_POST['subscription_id'] ?? 0);
    $expectedUpdatedAt = ccApiReadString('expected_updated_at', '', true);
    $result = $service->deleteSubscription($subscriptionId, $adminId, $idempotencyKey, $expectedUpdatedAt);
    if (!($result['success'] ?? false)) {
        ccApiError((string) ($result['error'] ?? 'Failed to delete subscription.'), 422, ['result' => $result]);
    }
    ccApiSuccess(['result' => $result]);
}

ccApiError('Unsupported action for subscriptions endpoint', 400);
