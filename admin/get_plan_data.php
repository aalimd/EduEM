<?php
/**
 * AJAX endpoint to get plan data for editing
 * Used by admin interface to populate edit forms
 */

require_once '../includes/auth.php';
checkRole('admin');

require_once '../config/db.php';
require_once '../includes/subscription_functions.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['id'])) {
    $planId = (int)$_GET['id'];

    try {
        $db = getDB();
        $stmt = $db->prepare("SELECT * FROM subscription_plans WHERE id = ?");
        $stmt->execute([$planId]);
        $plan = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($plan) {
            echo json_encode([
                'success' => true,
                'data' => $plan
            ]);
        } else {
            echo json_encode([
                'success' => false,
                'error' => 'Plan not found'
            ]);
        }
    } catch (PDOException $e) {
        echo json_encode([
            'success' => false,
            'error' => 'Database error: ' . $e->getMessage()
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'error' => 'Invalid request'
    ]);
}
?>
