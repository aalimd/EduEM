<?php
if (PHP_SAPI !== 'cli' && !defined('CLI_ACCESS')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit("403 Forbidden: This script is CLI-only.\n");
}

/**
 * Fix Course Permissions Script
 * This script ensures all courses have proper subscription permissions
 */

require_once __DIR__ . '/../../bootstrap.php';

// Only allow CLI or admin access
$user = getCurrentUser();
if (php_sapi_name() !== 'cli' && (!$user || $user['role'] !== 'admin')) {
    header('HTTP/1.1 403 Forbidden');
    die('Access denied. Admin only.');
}

echo "=== Course Permission Fixer ===\n\n";

try {
    $db = getDB();
    
    // Get all active courses
    $stmt = $db->prepare("SELECT id, title, directory_name FROM courses WHERE is_active = 1 ORDER BY id");
    $stmt->execute();
    $courses = $stmt->fetchAll();
    
    echo "Found " . count($courses) . " active courses.\n\n";
    
    $fixedCount = 0;
    $errorCount = 0;
    
    // Subscription plans (Free, Premium, VIP)
    $plans = [1, 2, 3];
    
    foreach ($courses as $course) {
        echo "Checking permissions for: {$course['title']}... ";
        
        // Check existing permissions
        $stmt = $db->prepare("SELECT COUNT(*) as count FROM course_subscription_permissions WHERE course_id = ?");
        $stmt->execute([$course['id']]);
        $result = $stmt->fetch();
        
        if ($result['count'] == 0) {
            // No permissions exist, add them
            try {
                foreach ($plans as $planId) {
                    $stmt = $db->prepare("
                        INSERT INTO course_subscription_permissions 
                        (plan_id, course_id, permission_level, permission_type, created_at) 
                        VALUES (?, ?, 'full', 'read', NOW())
                    ");
                    $stmt->execute([$planId, $course['id']]);
                }
                
                echo "FIXED (added permissions)\n";
                $fixedCount++;
            } catch (Exception $e) {
                echo "ERROR: " . $e->getMessage() . "\n";
                $errorCount++;
            }
        } elseif ($result['count'] < 3) {
            // Incomplete permissions, fix them
            try {
                // Delete existing permissions
                $stmt = $db->prepare("DELETE FROM course_subscription_permissions WHERE course_id = ?");
                $stmt->execute([$course['id']]);
                
                // Add all permissions
                foreach ($plans as $planId) {
                    $stmt = $db->prepare("
                        INSERT INTO course_subscription_permissions 
                        (plan_id, course_id, permission_level, permission_type, created_at) 
                        VALUES (?, ?, 'full', 'read', NOW())
                    ");
                    $stmt->execute([$planId, $course['id']]);
                }
                
                echo "FIXED (completed permissions)\n";
                $fixedCount++;
            } catch (Exception $e) {
                echo "ERROR: " . $e->getMessage() . "\n";
                $errorCount++;
            }
        } else {
            echo "OK\n";
        }
    }
    
    echo "\n=== Permission Fix Complete ===\n";
    echo "Fixed: $fixedCount courses\n";
    echo "Errors: $errorCount courses\n";
    
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
}
?>