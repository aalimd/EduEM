<?php
/**
 * Get Transaction Details (AJAX)
 * Returns transaction details for viewing
 */

require_once '../includes/auth.php';
checkRole('admin');

header('Content-Type: application/json');

try {
    if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
        throw new Exception('Invalid transaction ID');
    }

    $id = (int)$_GET['id'];
    $db = getDB();

    $stmt = $db->prepare("SELECT pt.*, u.first_name, u.last_name, u.email, pm.name as payment_method_name, pm.provider
                         FROM payment_transactions pt
                         LEFT JOIN users u ON pt.user_id = u.id
                         LEFT JOIN payment_methods pm ON pt.payment_method_id = pm.id
                         WHERE pt.id = ?");
    $stmt->execute([$id]);
    $transaction = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$transaction) {
        throw new Exception('Transaction not found');
    }

    echo json_encode([
        'success' => true,
        'transaction' => $transaction
    ]);

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>
