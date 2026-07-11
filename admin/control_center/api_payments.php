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
    if ($action !== 'payments_overview') {
        ccApiError('Unsupported action for payments endpoint', 400);
    }

    $limit = ccApiReadInt('limit', 120, 1, 1000);
    $filters = [
        'status' => ccApiReadString('status', '', false),
        'provider' => ccApiReadString('provider', '', false),
        'payment_method' => ccApiReadInt('payment_method', 0, 0, 1000000),
        'date_from' => ccApiReadString('date_from', '', false),
        'date_to' => ccApiReadString('date_to', '', false),
        'search' => ccApiReadString('search', '', false),
    ];

    ccApiSuccess([
        'payments' => $service->getPaymentsOverview($limit, $filters),
        'stats' => $service->getPaymentStats($filters),
        'payment_methods' => $service->getPaymentMethodsFilterOptions(300),
        'payment_audit' => $service->getPaymentAuditOverview(20),
        'filters' => $filters,
        'feature_enabled' => (bool) $featureEnabled,
        'preview_mode' => (bool) $previewMode
    ]);
}

$adminId = (int) ($_SESSION['user_id'] ?? 0);
if ($adminId <= 0) {
    ccApiError('Unauthorized user context', 401);
}

if ($action === 'payment_export_csv') {
    $filters = [
        'status' => ccApiReadString('status', '', true),
        'provider' => ccApiReadString('provider', '', true),
        'payment_method' => (int) ($_POST['payment_method'] ?? 0),
        'date_from' => ccApiReadString('date_from', '', true),
        'date_to' => ccApiReadString('date_to', '', true),
        'search' => ccApiReadString('search', '', true),
    ];

    $rows = $service->getPaymentExportRows($filters);

    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="payments_export_' . date('Y-m-d_H-i-s') . '.csv"');
    header('Cache-Control: no-store, no-cache, must-revalidate');

    $output = fopen('php://output', 'w');
    if (!$output) {
        exit;
    }

    fputcsv($output, ['Transaction ID', 'Date', 'Student', 'Email', 'Plan', 'Payment Method', 'Amount', 'Currency', 'Status']);

    foreach ($rows as $row) {
        $studentName = trim((string) ($row['first_name'] ?? '') . ' ' . (string) ($row['last_name'] ?? ''));
        if ($studentName === '') {
            $studentName = 'Unknown';
        }

        $csvRow = [
            (string) ($row['transaction_id'] ?? ''),
            (string) ($row['created_at'] ?? ''),
            $studentName,
            (string) ($row['email'] ?? ''),
            (string) ($row['plan_name'] ?? ''),
            (string) ($row['payment_method_name'] ?? ''),
            (string) ($row['amount'] ?? ''),
            (string) ($row['currency'] ?? ''),
            (string) ($row['status'] ?? '')
        ];

        $csvRow = array_map(function ($value) {
            $value = (string) $value;
            if ($value !== '' && preg_match('/^[=\+\-@]/', $value)) {
                return "\t" . $value;
            }
            return $value;
        }, $csvRow);

        fputcsv($output, $csvRow);
    }

    fclose($output);
    exit;
}

$idempotencyKey = ccApiIdempotencyKey(true);

if ($action === 'payment_status_update') {
    $transactionId = (int) ($_POST['transaction_id'] ?? 0);
    $status = ccApiReadString('status', '', true);
    $expectedUpdatedAt = ccApiReadString('expected_updated_at', '', true);
    $result = $service->updatePaymentStatus($transactionId, $status, $adminId, $idempotencyKey, $expectedUpdatedAt);
    if (!($result['success'] ?? false)) {
        ccApiError((string) ($result['error'] ?? 'Failed to update payment status.'), 422, ['result' => $result]);
    }
    ccApiSuccess(['result' => $result]);
}

if ($action === 'payment_notify_not_received') {
    $transactionId = (int) ($_POST['transaction_id'] ?? 0);
    $result = $service->notifyPaymentNotReceived($transactionId, $adminId, $idempotencyKey);
    if (!($result['success'] ?? false)) {
        ccApiError((string) ($result['error'] ?? 'Failed to send notification.'), 422, ['result' => $result]);
    }
    ccApiSuccess(['result' => $result]);
}

ccApiError('Unsupported action for payments endpoint', 400);
