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
    if ($action !== 'registrations_overview') {
        ccApiError('Unsupported action for registrations endpoint', 400);
    }

    $limit = ccApiReadInt('limit', 120, 1, 1000);

    ccApiSuccess([
        'registrations' => $service->getRegistrationsOverview($limit),
        'feature_enabled' => (bool) $featureEnabled,
        'preview_mode' => (bool) $previewMode
    ]);
}

$adminId = (int) ($_SESSION['user_id'] ?? 0);
if ($adminId <= 0) {
    ccApiError('Unauthorized user context', 401);
}
$idempotencyKey = ccApiIdempotencyKey(true);

if ($action === 'registration_decision') {
    $userId = (int) ($_POST['user_id'] ?? 0);
    $decision = ccApiReadString('decision', '', true);
    $notes = ccApiReadString('notes', '', true);
    $result = $service->processRegistrationDecision($userId, $decision, $adminId, $notes, $idempotencyKey);
    if (!($result['success'] ?? false)) {
        ccApiError((string) ($result['error'] ?? 'Failed to process registration decision.'), 422, ['result' => $result]);
    }
    ccApiSuccess(['result' => $result]);
}

if ($action === 'pending_registration_delete') {
    $pendingRegistrationId = (int) ($_POST['pending_registration_id'] ?? 0);
    $result = $service->deletePendingRegistration($pendingRegistrationId, $adminId, $idempotencyKey);
    if (!($result['success'] ?? false)) {
        ccApiError((string) ($result['error'] ?? 'Failed to delete pending registration.'), 422, ['result' => $result]);
    }
    ccApiSuccess(['result' => $result]);
}

ccApiError('Unsupported action for registrations endpoint', 400);
