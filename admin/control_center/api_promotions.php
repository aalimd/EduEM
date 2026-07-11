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
    if ($action !== 'promotions_overview') {
        ccApiError('Unsupported action for promotions endpoint', 400);
    }

    $limit = ccApiReadInt('limit', 120, 1, 1000);
    ccApiSuccess([
        'promotions' => method_exists($service, 'getPromotionCodesOverview')
            ? $service->getPromotionCodesOverview($limit)
            : [],
        'plan_options' => method_exists($service, 'getPlanOptions')
            ? $service->getPlanOptions()
            : [],
        'feature_enabled' => (bool) $featureEnabled,
        'preview_mode' => (bool) $previewMode
    ]);
}

$adminId = (int) ($_SESSION['user_id'] ?? 0);
if ($adminId <= 0) {
    ccApiError('Unauthorized user context', 401);
}
$idempotencyKey = ccApiIdempotencyKey(true);

if ($action === 'promotion_code_create') {
    $payload = [
        'code' => ccApiReadString('code', '', true),
        'name' => ccApiReadString('name', '', true),
        'description' => ccApiReadString('description', '', true),
        'plan_id' => $_POST['plan_id'] ?? '',
        'discount_type' => ccApiReadString('discount_type', 'percent', true),
        'discount_value' => $_POST['discount_value'] ?? 0,
        'max_total_uses' => $_POST['max_total_uses'] ?? '',
        'max_uses_per_email' => $_POST['max_uses_per_email'] ?? '',
        'starts_at' => ccApiReadString('starts_at', '', true),
        'ends_at' => ccApiReadString('ends_at', '', true),
        'is_active' => ccApiReadBool('is_active', false, true) ? 1 : 0,
    ];
    $result = $service->createPromotionCode($payload, $adminId, $idempotencyKey);
    if (!($result['success'] ?? false)) {
        ccApiError((string) ($result['error'] ?? 'Failed to create discount code.'), 422, ['result' => $result]);
    }
    ccApiSuccess(['result' => $result]);
}

if ($action === 'promotion_code_update') {
    $promotionCodeId = (int) ($_POST['promotion_code_id'] ?? 0);
    if ($promotionCodeId <= 0) {
        ccApiError('promotion_code_id is required', 400);
    }

    $payload = [];
    $fields = [
        'code',
        'name',
        'description',
        'plan_id',
        'discount_type',
        'discount_value',
        'max_total_uses',
        'max_uses_per_email',
        'starts_at',
        'ends_at',
        'is_active',
        'expected_updated_at'
    ];
    foreach ($fields as $field) {
        if (array_key_exists($field, $_POST)) {
            $payload[$field] = $_POST[$field];
        }
    }

    $result = $service->updatePromotionCode($promotionCodeId, $payload, $adminId, $idempotencyKey);
    if (!($result['success'] ?? false)) {
        ccApiError((string) ($result['error'] ?? 'Failed to update discount code.'), 422, ['result' => $result]);
    }
    ccApiSuccess(['result' => $result]);
}

if ($action === 'promotion_code_delete') {
    $promotionCodeId = (int) ($_POST['promotion_code_id'] ?? 0);
    $expectedUpdatedAt = ccApiReadString('expected_updated_at', '', true);
    $result = $service->deletePromotionCode($promotionCodeId, $adminId, $idempotencyKey, $expectedUpdatedAt);
    if (!($result['success'] ?? false)) {
        ccApiError((string) ($result['error'] ?? 'Failed to delete discount code.'), 422, ['result' => $result]);
    }
    ccApiSuccess(['result' => $result]);
}

ccApiError('Unsupported action for promotions endpoint', 400);
