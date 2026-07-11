<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Get Transaction Details (AJAX)
 * Returns transaction details for viewing
 */

require_once __DIR__ . '/../bootstrap.php';
checkRole('admin');
requireFullActivation();

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

try {
    $id = (int) ($_GET['id'] ?? 0);
    if ($id <= 0) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Invalid transaction ID']);
        exit;
    }

    $db = getDB();

    $stmt = $db->prepare("SELECT pt.*, u.first_name, u.last_name, u.email, pm.name as payment_method_name, pm.provider
                         FROM payment_transactions pt
                         LEFT JOIN users u ON pt.user_id = u.id
                         LEFT JOIN payment_methods pm ON pt.payment_method_id = pm.id
                         WHERE pt.id = ?");
    $stmt->execute([$id]);
    $transaction = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$transaction) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Transaction not found']);
        exit;
    }

    echo json_encode([
        'success' => true,
        'transaction' => $transaction
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error'
    ]);
}
?>
