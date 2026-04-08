<?php

require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../includes/subscription_functions.php';

header('Content-Type: application/json');
header('X-Content-Type-Options: nosniff');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'error' => 'Method not allowed.'
    ]);
    exit;
}

if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
    http_response_code(403);
    echo json_encode([
        'success' => false,
        'error' => 'Security validation failed. Please refresh and try again.'
    ]);
    exit;
}

$code = trim((string) ($_POST['promotion_code'] ?? ''));
$planId = (int) ($_POST['plan_id'] ?? 0);
$email = trim((string) ($_POST['email'] ?? ''));

if ($planId <= 0) {
    http_response_code(422);
    echo json_encode([
        'success' => false,
        'error' => 'Please select a subscription plan first.'
    ]);
    exit;
}

if ($code === '') {
    http_response_code(422);
    echo json_encode([
        'success' => false,
        'error' => 'Please enter a discount code.'
    ]);
    exit;
}

$db = getDB();
if (!$db) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Database connection unavailable.'
    ]);
    exit;
}

$result = validatePromotionCodeForPlan($db, $code, $planId, $email);
if (!($result['success'] ?? false)) {
    http_response_code(422);
    echo json_encode([
        'success' => false,
        'error' => (string) ($result['message'] ?? 'Invalid discount code.')
    ]);
    exit;
}

$currency = (string) ($result['currency'] ?? 'SAR');
$displayCurrency = function_exists('getDisplayCurrency') ? getDisplayCurrency($currency) : $currency;

echo json_encode([
    'success' => true,
    'data' => [
        'message' => (string) ($result['message'] ?? 'Discount code applied successfully.'),
        'code' => (string) ($result['code'] ?? ''),
        'name' => (string) ($result['name'] ?? ''),
        'description' => (string) ($result['description'] ?? ''),
        'original_amount' => (float) ($result['original_amount'] ?? 0),
        'discount_amount' => (float) ($result['discount_amount'] ?? 0),
        'final_amount' => (float) ($result['final_amount'] ?? 0),
        'original_amount_formatted' => formatCurrency((float) ($result['original_amount'] ?? 0), $displayCurrency),
        'discount_amount_formatted' => formatCurrency((float) ($result['discount_amount'] ?? 0), $displayCurrency),
        'final_amount_formatted' => formatCurrency((float) ($result['final_amount'] ?? 0), $displayCurrency),
        'currency' => $currency,
        'is_free' => ((float) ($result['final_amount'] ?? 0) <= 0),
    ]
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
