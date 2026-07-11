<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * AJAX endpoint to get subscription-related data for editing
 * Handles FAQs, features, payment methods, etc.
 */

require_once '../includes/auth.php';
checkRole('admin');
requireFullActivation();

require_once '../config/db.php';

header('Content-Type: application/json');
header('X-Content-Type-Options: nosniff');

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

$type = $_GET['type'] ?? '';
$id = (int)($_GET['id'] ?? 0);

if (empty($type) || $id <= 0) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Invalid parameters']);
    exit;
}

try {
    $db = getDB();

    switch ($type) {
        case 'faq':
            $stmt = $db->prepare("SELECT * FROM subscription_faqs WHERE id = ?");
            $stmt->execute([$id]);
            $data = $stmt->fetch(PDO::FETCH_ASSOC);
            break;

        case 'feature':
            $stmt = $db->prepare("SELECT * FROM subscription_features WHERE id = ?");
            $stmt->execute([$id]);
            $data = $stmt->fetch(PDO::FETCH_ASSOC);
            break;

        case 'payment_method':
            $stmt = $db->prepare("SELECT * FROM payment_methods WHERE id = ?");
            $stmt->execute([$id]);
            $data = $stmt->fetch(PDO::FETCH_ASSOC);
            break;

        default:
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Invalid type']);
            exit;
    }

    if ($data) {
        echo json_encode(['success' => true, 'data' => $data]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Item not found']);
    }

} catch (PDOException $e) {
    error_log('get_subscription_data database error: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Database error']);
}
?>
