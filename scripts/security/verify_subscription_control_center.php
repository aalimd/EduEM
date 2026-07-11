<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
if (PHP_SAPI !== 'cli' && !defined('CLI_ACCESS')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit("403 Forbidden: This script is CLI-only.\n");
}

/**
 * Subscription Control Center verification script.
 *
 * Usage:
 *   php scripts/security/verify_subscription_control_center.php
 */

require_once __DIR__ . '/../../includes/services/subscription_control_service.php';

function vsc_log($message)
{
    echo $message . PHP_EOL;
}

function vsc_fail($message)
{
    vsc_log('[FAIL] ' . $message);
    exit(1);
}

function vsc_pass($message)
{
    vsc_log('[PASS] ' . $message);
}

try {
    $service = new SubscriptionControlService();
    $service->ensureFeatureFlagSetting();
} catch (Throwable $e) {
    vsc_fail('Unable to initialize service: ' . $e->getMessage());
}

$snapshot = $service->getDashboardSnapshot();
if (!is_array($snapshot) || !array_key_exists('total_plans', $snapshot)) {
    vsc_fail('Dashboard snapshot did not return expected keys.');
}
vsc_pass('Dashboard snapshot read check');

$plans = $service->getPlansOverview(20);
if (!is_array($plans)) {
    vsc_fail('Plans overview is not an array.');
}
vsc_pass('Plans overview read check');

$suffix = 'VERIFY_' . time();
$create = $service->createPlan([
    'name' => 'Temp Verify ' . $suffix,
    'description' => 'Temporary verification plan',
    'price' => 0,
    'currency' => 'SAR',
    'level' => 'basic',
    'duration_days' => 5,
    'max_courses' => 2,
    'sort_order' => 9999,
    'is_active' => 0
], 1, 'verify-create-' . $suffix);

if (!($create['success'] ?? false)) {
    vsc_fail('Plan create operation failed: ' . ($create['error'] ?? 'unknown'));
}

$planId = (int) ($create['plan_id'] ?? 0);
if ($planId <= 0) {
    vsc_fail('Plan create did not return a valid plan_id.');
}
vsc_pass('Plan create write check');

$update = $service->updatePlan($planId, [
    'max_courses' => 3,
    'is_active' => 1
], 1, 'verify-update-' . $suffix);
if (!($update['success'] ?? false)) {
    vsc_fail('Plan update operation failed: ' . ($update['error'] ?? 'unknown'));
}
vsc_pass('Plan update write check');

$delete = $service->deletePlan($planId, 1, 'verify-delete-' . $suffix);
if (!($delete['success'] ?? false)) {
    vsc_fail('Plan delete operation failed: ' . ($delete['error'] ?? 'unknown'));
}
vsc_pass('Plan delete write check');

vsc_log('Subscription Control Center verification completed successfully.');
exit(0);
