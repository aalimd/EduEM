<?php
/**
 * AJAX endpoint to get subscription-related data for editing
 * Handles FAQs, features, payment methods, etc.
 */

require_once '../includes/auth.php';
checkRole('admin');

require_once '../config/db.php';

header('Content-Type: application/json');

$type = $_GET['type'] ?? '';
$id = (int)($_GET['id'] ?? 0);

if (empty($type) || $id <= 0) {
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
            echo json_encode(['success' => false, 'error' => 'Invalid type']);
            exit;
    }

    if ($data) {
        echo json_encode(['success' => true, 'data' => $data]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Item not found']);
    }

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'error' => 'Database error: ' . $e->getMessage()]);
}
?>
