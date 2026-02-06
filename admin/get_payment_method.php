<?php
/**
 * Get Payment Method Data (AJAX)
 * Returns payment method data for editing
 */

require_once '../includes/auth.php';
checkRole('admin');

header('Content-Type: application/json');

try {
    if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
        throw new Exception('Invalid payment method ID');
    }

    $id = (int)$_GET['id'];
    $db = getDB();

    $stmt = $db->prepare("SELECT * FROM payment_methods WHERE id = ?");
    $stmt->execute([$id]);
    $method = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$method) {
        throw new Exception('Payment method not found');
    }

    echo json_encode([
        'success' => true,
        'method' => $method
    ]);

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>
