<?php
if (PHP_SAPI !== 'cli' && !defined('CLI_ACCESS')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit("403 Forbidden: This script is CLI-only.
");
}

/**
 * Get Payment Method Details API
 * Returns details about a specific payment method
 */

require_once '../includes/auth.php';
require_once '../config/env.php';

checkRole('admin');

// Get payment method ID from POST or GET
$methodId = $_POST['method_id'] ?? $_GET['method_id'] ?? null;

if (!$methodId) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Payment method ID required']);
    exit;
}

try {
    $db = getDB();

    // Get payment method details
    $stmt = $db->prepare("
        SELECT * FROM payment_methods WHERE id = ?
    ");
    $stmt->execute([$methodId]);
    $method = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$method) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Payment method not found']);
        exit;
    }

    // Get usage statistics
    $stmt = $db->prepare("
        SELECT
            COUNT(*) as total_transactions,
            SUM(CASE WHEN status = 'completed' THEN amount ELSE 0 END) as total_amount,
            AVG(CASE WHEN status = 'completed' THEN amount ELSE NULL END) as avg_transaction,
            MAX(created_at) as last_used
        FROM payment_transactions
        WHERE payment_method_id = ?
    ");
    $stmt->execute([$methodId]);
    $stats = $stmt->fetch(PDO::FETCH_ASSOC);

    // Get recent transactions
    $stmt = $db->prepare("
        SELECT id, user_id, amount, status, created_at
        FROM payment_transactions
        WHERE payment_method_id = ?
        ORDER BY created_at DESC
        LIMIT 5
    ");
    $stmt->execute([$methodId]);
    $recentTransactions = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $response = [
        'success' => true,
        'method' => $method,
        'stats' => $stats,
        'recent_transactions' => $recentTransactions
    ];

    echo json_encode($response);

} catch (Exception $e) {
    error_log("Error getting payment method details: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error']);
}
?>
