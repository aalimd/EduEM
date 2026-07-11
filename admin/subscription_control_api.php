<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Subscription Control Center API
 * Phase 1: read-only endpoint dispatcher.
 */

require_once '../bootstrap.php';
requireLoginAndRole('admin');

// Allow include-only control_center fragments for this request.
if (!defined('SUBSCRIPTION_CONTROL_CONTEXT')) {
    define('SUBSCRIPTION_CONTROL_CONTEXT', true);
}

require_once '../includes/services/subscription_control_service.php';
require_once __DIR__ . '/control_center/api_helpers.php';

header('Content-Type: application/json');
header('X-Content-Type-Options: nosniff');

$requestMethod = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));
if (!in_array($requestMethod, ['GET', 'POST'], true)) {
    ccApiError('Method not allowed', 405);
}

$service = new SubscriptionControlService();
$service->ensureFeatureFlagSetting();

$featureEnabled = $service->isControlCenterEnabled();
$previewMode = !$featureEnabled;
$action = trim((string) (($requestMethod === 'POST' ? ($_POST['action'] ?? '') : ($_GET['action'] ?? ''))));

if ($action === '') {
    ccApiError('Missing action parameter', 400);
}

$readRoutes = [
    'dashboard_snapshot' => __DIR__ . '/control_center/api_plans.php',
    'plans_overview' => __DIR__ . '/control_center/api_plans.php',
    'course_matrix_overview' => __DIR__ . '/control_center/api_course_matrix.php',
    'subscriptions_overview' => __DIR__ . '/control_center/api_subscriptions.php',
    'payments_overview' => __DIR__ . '/control_center/api_payments.php',
    'promotions_overview' => __DIR__ . '/control_center/api_promotions.php',
    'registrations_overview' => __DIR__ . '/control_center/api_registrations.php',
    'audit_overview' => __DIR__ . '/control_center/api_audit.php',
];

$writeRoutes = [
    'control_center_toggle' => __DIR__ . '/control_center/api_plans.php',
    'subscription_system_toggle' => __DIR__ . '/control_center/api_plans.php',
    'system_settings_update' => __DIR__ . '/control_center/api_plans.php',
    'pricing_settings_update' => __DIR__ . '/control_center/api_plans.php',
    'bulk_update_plan_prices' => __DIR__ . '/control_center/api_plans.php',
    'bulk_set_plan_level' => __DIR__ . '/control_center/api_plans.php',
    'plan_create' => __DIR__ . '/control_center/api_plans.php',
    'plan_update' => __DIR__ . '/control_center/api_plans.php',
    'plan_delete' => __DIR__ . '/control_center/api_plans.php',
    'feature_create' => __DIR__ . '/control_center/api_plans.php',
    'feature_update' => __DIR__ . '/control_center/api_plans.php',
    'feature_delete' => __DIR__ . '/control_center/api_plans.php',
    'faq_create' => __DIR__ . '/control_center/api_plans.php',
    'faq_update' => __DIR__ . '/control_center/api_plans.php',
    'faq_delete' => __DIR__ . '/control_center/api_plans.php',
    'payment_method_create' => __DIR__ . '/control_center/api_plans.php',
    'payment_method_update' => __DIR__ . '/control_center/api_plans.php',
    'payment_method_delete' => __DIR__ . '/control_center/api_plans.php',
    'course_permission_set' => __DIR__ . '/control_center/api_course_matrix.php',
    'course_permission_bulk_all' => __DIR__ . '/control_center/api_course_matrix.php',
    'course_permissions_copy' => __DIR__ . '/control_center/api_course_matrix.php',
    'subscription_assign' => __DIR__ . '/control_center/api_subscriptions.php',
    'subscription_cancel' => __DIR__ . '/control_center/api_subscriptions.php',
    'subscription_delete' => __DIR__ . '/control_center/api_subscriptions.php',
    'payment_status_update' => __DIR__ . '/control_center/api_payments.php',
    'payment_notify_not_received' => __DIR__ . '/control_center/api_payments.php',
    'payment_export_csv' => __DIR__ . '/control_center/api_payments.php',
    'promotion_code_create' => __DIR__ . '/control_center/api_promotions.php',
    'promotion_code_update' => __DIR__ . '/control_center/api_promotions.php',
    'promotion_code_delete' => __DIR__ . '/control_center/api_promotions.php',
    'registration_decision' => __DIR__ . '/control_center/api_registrations.php',
    'pending_registration_delete' => __DIR__ . '/control_center/api_registrations.php',
];

if ($requestMethod === 'GET') {
    if (!isset($readRoutes[$action])) {
        ccApiError('Unsupported action', 400);
    }
    require $readRoutes[$action];
}

requireCSRFToken();

$previewSafeActions = ['control_center_toggle', 'payment_export_csv'];
if ($previewMode && !in_array($action, $previewSafeActions, true)) {
    ccApiError('Control center write actions are disabled in preview mode.', 403, ['preview_mode' => true]);
}

if (!isset($writeRoutes[$action])) {
    ccApiError('Unsupported action', 400);
}

require $writeRoutes[$action];
