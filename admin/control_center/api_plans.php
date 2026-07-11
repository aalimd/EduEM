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
    if ($action === 'dashboard_snapshot') {
        ccApiSuccess([
            'snapshot' => $service->getDashboardSnapshot(),
            'feature_enabled' => (bool) $featureEnabled,
            'preview_mode' => (bool) $previewMode
        ]);
    }

    if ($action === 'plans_overview') {
        $limit = ccApiReadInt('limit', 120, 1, 1000);
        ccApiSuccess([
            'plans' => $service->getPlansOverview($limit),
            'features' => $service->getSubscriptionFeaturesOverview(300),
            'faqs' => $service->getSubscriptionFaqsOverview(300),
            'payment_methods' => $service->getPaymentMethodsOverview(300),
            'plan_options' => $service->getPlanOptions(),
            'plan_levels' => $service->getAvailablePlanLevels(),
            'system_settings' => $service->getSystemSettingsOverview(),
            'students' => $service->getStudentOptions(180),
            'feature_enabled' => (bool) $featureEnabled,
            'preview_mode' => (bool) $previewMode
        ]);
    }

    ccApiError('Unsupported action for plans endpoint', 400);
}

$adminId = (int) ($_SESSION['user_id'] ?? 0);
if ($adminId <= 0) {
    ccApiError('Unauthorized user context', 401);
}
$idempotencyKey = ccApiIdempotencyKey(true);

if ($action === 'control_center_toggle') {
    $enabled = ccApiReadBool('enabled', false, true);
    $result = $service->toggleControlCenterFeature($enabled, $adminId, $idempotencyKey);
    if (!($result['success'] ?? false)) {
        ccApiError((string) ($result['error'] ?? 'Failed to toggle control center.'), 422, ['result' => $result]);
    }
    ccApiSuccess([
        'result' => $result,
        'feature_enabled' => (bool) ($result['enabled'] ?? $enabled),
        'preview_mode' => !(bool) ($result['enabled'] ?? $enabled)
    ]);
}

if ($action === 'subscription_system_toggle') {
    $enabled = ccApiReadBool('enabled', false, true);
    $result = $service->toggleSubscriptionSystem($enabled, $adminId, $idempotencyKey);
    if (!($result['success'] ?? false)) {
        ccApiError((string) ($result['error'] ?? 'Failed to toggle subscription system.'), 422, ['result' => $result]);
    }
    ccApiSuccess(['result' => $result]);
}

if ($action === 'system_settings_update') {
    $payload = [
        'trial_auto_assign' => ccApiReadBool('trial_auto_assign', false, true) ? 1 : 0,
        'free_course_limit' => (int) ($_POST['free_course_limit'] ?? 0),
        'currency' => ccApiReadString('currency', 'SAR', true),
    ];
    $result = $service->updateSystemSettings($payload, $adminId, $idempotencyKey);
    if (!($result['success'] ?? false)) {
        ccApiError((string) ($result['error'] ?? 'Failed to update system settings.'), 422, ['result' => $result]);
    }
    ccApiSuccess(['result' => $result]);
}

if ($action === 'pricing_settings_update') {
    $payload = [
        'default_currency' => ccApiReadString('default_currency', 'SAR', true),
        'price_update_mode' => ccApiReadString('price_update_mode', 'manual', true),
        'currency_display_mode' => ccApiReadString('currency_display_mode', 'system', true),
    ];
    $result = $service->updatePricingSettings($payload, $adminId, $idempotencyKey);
    if (!($result['success'] ?? false)) {
        ccApiError((string) ($result['error'] ?? 'Failed to update pricing settings.'), 422, ['result' => $result]);
    }
    ccApiSuccess(['result' => $result]);
}

if ($action === 'bulk_update_plan_prices') {
    $payload = [
        'bulk_currency_from' => ccApiReadString('bulk_currency_from', '', true),
        'bulk_currency_to' => ccApiReadString('bulk_currency_to', '', true),
        'bulk_conversion_rate' => ccApiReadString('bulk_conversion_rate', '', true),
    ];
    $result = $service->bulkUpdatePlanPrices($payload, $adminId, $idempotencyKey);
    if (!($result['success'] ?? false)) {
        ccApiError((string) ($result['error'] ?? 'Failed to bulk update prices.'), 422, ['result' => $result]);
    }
    ccApiSuccess(['result' => $result]);
}

if ($action === 'bulk_set_plan_level') {
    $payload = [
        'level' => ccApiReadString('level', '', true),
        'plan_ids' => $_POST['plan_ids'] ?? '',
    ];
    $result = $service->bulkSetPlanLevel($payload, $adminId, $idempotencyKey);
    if (!($result['success'] ?? false)) {
        ccApiError((string) ($result['error'] ?? 'Failed to bulk set plan level.'), 422, ['result' => $result]);
    }
    ccApiSuccess(['result' => $result]);
}

if ($action === 'plan_create') {
    $payload = [
        'name' => ccApiReadString('name', '', true),
        'name_ar' => ccApiReadString('name_ar', '', true),
        'description' => ccApiReadString('description', '', true),
        'description_ar' => ccApiReadString('description_ar', '', true),
        'price' => (float) ($_POST['price'] ?? 0),
        'currency' => ccApiReadString('currency', 'SAR', true),
        'level' => ccApiReadString('level', 'basic', true),
        'duration_days' => (int) ($_POST['duration_days'] ?? 30),
        'max_courses' => (int) ($_POST['max_courses'] ?? -1),
        'start_date' => ccApiReadString('start_date', '', true),
        'end_date' => ccApiReadString('end_date', '', true),
        'sort_order' => (int) ($_POST['sort_order'] ?? 0),
        'is_active' => ccApiReadBool('is_active', false, true) ? 1 : 0,
    ];
    $result = $service->createPlan($payload, $adminId, $idempotencyKey);
    if (!($result['success'] ?? false)) {
        ccApiError((string) ($result['error'] ?? 'Failed to create plan.'), 422, ['result' => $result]);
    }
    ccApiSuccess(['result' => $result]);
}

if ($action === 'plan_update') {
    $planId = (int) ($_POST['plan_id'] ?? 0);
    if ($planId <= 0) {
        ccApiError('plan_id is required', 400);
    }
    $payload = [];
    $fields = [
        'name',
        'name_ar',
        'description',
        'description_ar',
        'price',
        'currency',
        'level',
        'duration_days',
        'max_courses',
        'start_date',
        'end_date',
        'sort_order',
        'is_active',
        'expected_updated_at'
    ];
    foreach ($fields as $field) {
        if (array_key_exists($field, $_POST)) {
            $payload[$field] = $_POST[$field];
        }
    }
    $result = $service->updatePlan($planId, $payload, $adminId, $idempotencyKey);
    if (!($result['success'] ?? false)) {
        ccApiError((string) ($result['error'] ?? 'Failed to update plan.'), 422, ['result' => $result]);
    }
    ccApiSuccess(['result' => $result]);
}

if ($action === 'plan_delete') {
    $planId = (int) ($_POST['plan_id'] ?? 0);
    $expectedUpdatedAt = ccApiReadString('expected_updated_at', '', true);
    $result = $service->deletePlan($planId, $adminId, $idempotencyKey, $expectedUpdatedAt);
    if (!($result['success'] ?? false)) {
        ccApiError((string) ($result['error'] ?? 'Failed to delete plan.'), 422, ['result' => $result]);
    }
    ccApiSuccess(['result' => $result]);
}

if ($action === 'feature_create') {
    $payload = [
        'title' => ccApiReadString('title', '', true),
        'title_ar' => ccApiReadString('title_ar', '', true),
        'description' => ccApiReadString('description', '', true),
        'description_ar' => ccApiReadString('description_ar', '', true),
        'icon' => ccApiReadString('icon', 'fas fa-star', true),
        'icon_color' => ccApiReadString('icon_color', 'blue', true),
        'sort_order' => (int) ($_POST['sort_order'] ?? 0),
        'is_active' => ccApiReadBool('is_active', true, true) ? 1 : 0,
    ];
    $result = $service->createFeature($payload, $adminId, $idempotencyKey);
    if (!($result['success'] ?? false)) {
        ccApiError((string) ($result['error'] ?? 'Failed to create feature.'), 422, ['result' => $result]);
    }
    ccApiSuccess(['result' => $result]);
}

if ($action === 'feature_update') {
    $featureId = (int) ($_POST['feature_id'] ?? 0);
    if ($featureId <= 0) {
        ccApiError('feature_id is required', 400);
    }
    $payload = [
        'title' => ccApiReadString('title', '', true),
        'title_ar' => ccApiReadString('title_ar', '', true),
        'description' => ccApiReadString('description', '', true),
        'description_ar' => ccApiReadString('description_ar', '', true),
        'icon' => ccApiReadString('icon', 'fas fa-star', true),
        'icon_color' => ccApiReadString('icon_color', 'blue', true),
        'sort_order' => (int) ($_POST['sort_order'] ?? 0),
        'is_active' => ccApiReadBool('is_active', true, true) ? 1 : 0,
        'expected_updated_at' => ccApiReadString('expected_updated_at', '', true),
    ];
    $result = $service->updateFeature($featureId, $payload, $adminId, $idempotencyKey);
    if (!($result['success'] ?? false)) {
        ccApiError((string) ($result['error'] ?? 'Failed to update feature.'), 422, ['result' => $result]);
    }
    ccApiSuccess(['result' => $result]);
}

if ($action === 'feature_delete') {
    $featureId = (int) ($_POST['feature_id'] ?? 0);
    $expectedUpdatedAt = ccApiReadString('expected_updated_at', '', true);
    $result = $service->deleteFeature($featureId, $adminId, $idempotencyKey, $expectedUpdatedAt);
    if (!($result['success'] ?? false)) {
        ccApiError((string) ($result['error'] ?? 'Failed to delete feature.'), 422, ['result' => $result]);
    }
    ccApiSuccess(['result' => $result]);
}

if ($action === 'faq_create') {
    $payload = [
        'question' => ccApiReadString('question', '', true),
        'question_ar' => ccApiReadString('question_ar', '', true),
        'answer' => ccApiReadString('answer', '', true),
        'answer_ar' => ccApiReadString('answer_ar', '', true),
        'sort_order' => (int) ($_POST['sort_order'] ?? 0),
        'is_active' => ccApiReadBool('is_active', true, true) ? 1 : 0,
    ];
    $result = $service->createFaq($payload, $adminId, $idempotencyKey);
    if (!($result['success'] ?? false)) {
        ccApiError((string) ($result['error'] ?? 'Failed to create FAQ.'), 422, ['result' => $result]);
    }
    ccApiSuccess(['result' => $result]);
}

if ($action === 'faq_update') {
    $faqId = (int) ($_POST['faq_id'] ?? 0);
    if ($faqId <= 0) {
        ccApiError('faq_id is required', 400);
    }
    $payload = [
        'question' => ccApiReadString('question', '', true),
        'question_ar' => ccApiReadString('question_ar', '', true),
        'answer' => ccApiReadString('answer', '', true),
        'answer_ar' => ccApiReadString('answer_ar', '', true),
        'sort_order' => (int) ($_POST['sort_order'] ?? 0),
        'is_active' => ccApiReadBool('is_active', true, true) ? 1 : 0,
        'expected_updated_at' => ccApiReadString('expected_updated_at', '', true),
    ];
    $result = $service->updateFaq($faqId, $payload, $adminId, $idempotencyKey);
    if (!($result['success'] ?? false)) {
        ccApiError((string) ($result['error'] ?? 'Failed to update FAQ.'), 422, ['result' => $result]);
    }
    ccApiSuccess(['result' => $result]);
}

if ($action === 'faq_delete') {
    $faqId = (int) ($_POST['faq_id'] ?? 0);
    $expectedUpdatedAt = ccApiReadString('expected_updated_at', '', true);
    $result = $service->deleteFaq($faqId, $adminId, $idempotencyKey, $expectedUpdatedAt);
    if (!($result['success'] ?? false)) {
        ccApiError((string) ($result['error'] ?? 'Failed to delete FAQ.'), 422, ['result' => $result]);
    }
    ccApiSuccess(['result' => $result]);
}

if ($action === 'payment_method_create') {
    $payload = [
        'name' => ccApiReadString('name', '', true),
        'description' => ccApiReadString('description', '', true),
        'provider' => ccApiReadString('provider', 'other', true),
        'provider_config' => ccApiReadString('provider_config', '', true),
        'currency' => ccApiReadString('currency', 'SAR', true),
        'processing_fee' => (float) ($_POST['processing_fee'] ?? 0),
        'min_amount' => (float) ($_POST['min_amount'] ?? 0),
        'max_amount' => ccApiReadString('max_amount', '', true),
        'is_active' => ccApiReadBool('is_active', true, true) ? 1 : 0,
        'sort_order' => (int) ($_POST['sort_order'] ?? 0),
        'test_mode' => ccApiReadBool('test_mode', false, true) ? 1 : 0,
    ];
    $result = $service->createPaymentMethod($payload, $adminId, $idempotencyKey);
    if (!($result['success'] ?? false)) {
        ccApiError((string) ($result['error'] ?? 'Failed to create payment method.'), 422, ['result' => $result]);
    }
    ccApiSuccess(['result' => $result]);
}

if ($action === 'payment_method_update') {
    $methodId = (int) ($_POST['method_id'] ?? 0);
    if ($methodId <= 0) {
        ccApiError('method_id is required', 400);
    }
    $payload = [
        'name' => ccApiReadString('name', '', true),
        'description' => ccApiReadString('description', '', true),
        'provider' => ccApiReadString('provider', 'other', true),
        'provider_config' => ccApiReadString('provider_config', '', true),
        'currency' => ccApiReadString('currency', 'SAR', true),
        'processing_fee' => (float) ($_POST['processing_fee'] ?? 0),
        'min_amount' => (float) ($_POST['min_amount'] ?? 0),
        'max_amount' => ccApiReadString('max_amount', '', true),
        'is_active' => ccApiReadBool('is_active', true, true) ? 1 : 0,
        'sort_order' => (int) ($_POST['sort_order'] ?? 0),
        'test_mode' => ccApiReadBool('test_mode', false, true) ? 1 : 0,
        'expected_updated_at' => ccApiReadString('expected_updated_at', '', true),
    ];
    $result = $service->updatePaymentMethod($methodId, $payload, $adminId, $idempotencyKey);
    if (!($result['success'] ?? false)) {
        ccApiError((string) ($result['error'] ?? 'Failed to update payment method.'), 422, ['result' => $result]);
    }
    ccApiSuccess(['result' => $result]);
}

if ($action === 'payment_method_delete') {
    $methodId = (int) ($_POST['method_id'] ?? 0);
    $expectedUpdatedAt = ccApiReadString('expected_updated_at', '', true);
    $result = $service->deletePaymentMethod($methodId, $adminId, $idempotencyKey, $expectedUpdatedAt);
    if (!($result['success'] ?? false)) {
        ccApiError((string) ($result['error'] ?? 'Failed to delete payment method.'), 422, ['result' => $result]);
    }
    ccApiSuccess(['result' => $result]);
}

ccApiError('Unsupported action for plans endpoint', 400);
