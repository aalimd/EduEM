<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Get Payment Method Data (AJAX)
 * Returns payment method data for editing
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
        echo json_encode(['success' => false, 'message' => 'Invalid payment method ID']);
        exit;
    }

    $db = getDB();

    $stmt = $db->prepare("SELECT * FROM payment_methods WHERE id = ?");
    $stmt->execute([$id]);
    $method = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$method) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Payment method not found']);
        exit;
    }

    echo json_encode([
        'success' => true,
        'method' => $method
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Database error'
    ]);
}
?>
