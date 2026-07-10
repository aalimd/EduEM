<?php
if (PHP_SAPI !== 'cli' && !defined('CLI_ACCESS')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit("403 Forbidden: This script is CLI-only.
");
}

/**
 * Get Transaction Details API
 * Returns detailed information about a specific payment transaction
 */

require_once '../includes/auth.php';
require_once '../config/env.php';

checkRole('admin');

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

// Get transaction ID from POST or GET
$transactionId = (int) ($_POST['transaction_id'] ?? $_GET['transaction_id'] ?? 0);

if ($transactionId <= 0) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Transaction ID required']);
    exit;
}

try {
    $db = getDB();

    // Get transaction details with related data
    $stmt = $db->prepare("
        SELECT
            t.*,
            u.username,
            u.first_name,
            u.last_name,
            u.email,
            pm.name as payment_method_name,
            pm.provider as payment_method_type
        FROM payment_transactions t
        LEFT JOIN users u ON t.user_id = u.id
        LEFT JOIN payment_methods pm ON t.payment_method_id = pm.id
        WHERE t.id = ?
    ");
    $stmt->execute([$transactionId]);
    $transaction = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$transaction) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Transaction not found']);
        exit;
    }

    // Get transaction metadata if any
    $metadata = json_decode($transaction['metadata'] ?? '{}', true);

    // Get related transactions (same user, same day)
    $stmt = $db->prepare("
        SELECT id, amount, status, created_at
        FROM payment_transactions
        WHERE user_id = ? AND DATE(created_at) = DATE(?) AND id != ?
        ORDER BY created_at DESC
    ");
    $stmt->execute([$transaction['user_id'], $transaction['created_at'], $transactionId]);
    $relatedTransactions = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $response = [
        'success' => true,
        'transaction' => $transaction,
        'metadata' => $metadata,
        'related_transactions' => $relatedTransactions,
        'user_info' => [
            'id' => $transaction['user_id'],
            'username' => $transaction['username'],
            'name' => $transaction['first_name'] . ' ' . $transaction['last_name'],
            'email' => $transaction['email']
        ],
        'payment_info' => [
            'method_id' => $transaction['payment_method_id'],
            'method_name' => $transaction['payment_method_name'],
            'method_type' => $transaction['payment_method_type']
        ]
    ];

    echo json_encode($response);

} catch (Exception $e) {
    error_log("Error getting transaction details: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error']);
}
?>
