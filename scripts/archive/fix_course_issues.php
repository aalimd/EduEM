<?php
/**
 * Fix Course Issues Script
 * This script identifies and fixes common issues with recently created courses
 * including missing database entries, permissions, and directory problems.
 */

require_once __DIR__ . '/../bootstrap.php';

// Only allow CLI or admin access
$user = getCurrentUser();
if (php_sapi_name() !== 'cli' && (!$user || $user['role'] !== 'admin')) {
    header('HTTP/1.1 403 Forbidden');
    die('Access denied. Admin only.');
}

echo "=== Course Issue Fixer ===\n\n";

try {
    $db = getDB();
    
    // 1. Check for courses in filesystem that aren't in database
    echo "1. Checking for courses in filesystem but missing from database...\n";
    
    $coursesDir = __DIR__ . '/../courses';
    $dirs = array_filter(glob($coursesDir . '/*'), 'is_dir');
    
    $missingCourses = [];
    foreach ($dirs as $dir) {
        $dirName = basename($dir);
        
        // Skip hidden directories
        if (substr($dirName, 0, 1) === '.') {
            continue;
        }
        
        // Check if course exists in database
        $stmt = $db->prepare("SELECT id FROM courses WHERE directory_name = ?");
        $stmt->execute([$dirName]);
        $course = $stmt->fetch();
        
        if (!$course) {
            $missingCourses[] = $dirName;
            echo "   Found missing course: $dirName\n";
        }
    }
    
    if (empty($missingCourses)) {
        echo "   No missing courses found.\n";
    } else {
        echo "   Found " . count($missingCourses) . " missing courses.\n";
        
        // Attempt to fix missing courses
        foreach ($missingCourses as $dirName) {
            echo "   Attempting to fix: $dirName...";
            
            // Check if index.php exists
            $indexPath = __DIR__ . "/../courses/$dirName/index.php";
            if (!file_exists($indexPath)) {
                echo " FAILED (no index.php found)\n";
                continue;
            }
            
            // Try to extract title from the file
            $content = file_get_contents($indexPath);
            $title = $dirName; // Default to directory name
            
            // Try to extract title from <title> tag
            if (preg_match('/<title>([^<]+)<\/title>/', $content, $matches)) {
                $title = trim($matches[1]);
            }
            
            // Insert course into database
            try {
                $stmt = $db->prepare("
                    INSERT INTO courses (
                        title, description, instructor_id, category, level,
                        duration_hours, directory_name, subscription_level, is_active, created_at
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())
                ");
                
                $stmt->execute([
                    $title,
                    "Course content for $title",
                    1, // Default instructor
                    'Emergency Medicine',
                    'intermediate',
                    8, // Default duration
                    $dirName,
                    'all',
                    1
                ]);
                
                $courseId = $db->lastInsertId();
                echo " SUCCESS (ID: $courseId)\n";
                
                // Add subscription permissions for all plans
                $plans = [1, 2, 3]; // Free, Premium, VIP
                foreach ($plans as $planId) {
                    $stmt = $db->prepare("
                        INSERT INTO course_subscription_permissions 
                        (plan_id, course_id, permission_level, permission_type, created_at) 
                        VALUES (?, ?, 'full', 'read', NOW())
                    ");
                    $stmt->execute([$planId, $courseId]);
                }
                
                echo "     Added subscription permissions\n";
                
            } catch (Exception $e) {
                echo " FAILED (" . $e->getMessage() . ")\n";
            }
        }
    }
    
    echo "\n2. Checking for database courses without directories...\n";
    
    // 2. Check for courses in database without directories
    $stmt = $db->prepare("SELECT id, title, directory_name FROM courses ORDER BY id");
    $stmt->execute();
    $dbCourses = $stmt->fetchAll();
    
    $missingDirs = [];
    foreach ($dbCourses as $course) {
        $dirPath = __DIR__ . "/../courses/" . $course['directory_name'];
        if (!is_dir($dirPath)) {
            $missingDirs[] = $course;
            echo "   Missing directory for course ID {$course['id']}: {$course['title']} ({$course['directory_name']})\n";
        }
    }
    
    if (empty($missingDirs)) {
        echo "   No missing directories found.\n";
    }
    
    echo "\n3. Checking course permissions...\n";
    
    // 3. Check for courses without subscription permissions
    $stmt = $db->prepare("
        SELECT c.id, c.title, c.directory_name 
        FROM courses c 
        LEFT JOIN course_subscription_permissions csp ON c.id = csp.course_id 
        WHERE csp.course_id IS NULL
    ");
    $stmt->execute();
    $coursesWithoutPermissions = $stmt->fetchAll();
    
    if (empty($coursesWithoutPermissions)) {
        echo "   All courses have subscription permissions.\n";
    } else {
        echo "   Found " . count($coursesWithoutPermissions) . " courses without permissions.\n";
        
        // Add missing permissions
        foreach ($coursesWithoutPermissions as $course) {
            echo "   Adding permissions for: {$course['title']}...";
            
            try {
                $plans = [1, 2, 3]; // Free, Premium, VIP
                foreach ($plans as $planId) {
                    $stmt = $db->prepare("
                        INSERT INTO course_subscription_permissions 
                        (plan_id, course_id, permission_level, permission_type, created_at) 
                        VALUES (?, ?, 'full', 'read', NOW())
                    ");
                    $stmt->execute([$planId, $course['id']]);
                }
                
                echo " SUCCESS\n";
            } catch (Exception $e) {
                echo " FAILED (" . $e->getMessage() . ")\n";
            }
        }
    }
    
    echo "\n4. Checking course index files...\n";
    
    // 4. Check for courses with missing or invalid index.php files
    foreach ($dbCourses as $course) {
        $indexPath = __DIR__ . "/../courses/{$course['directory_name']}/index.php";
        
        if (!file_exists($indexPath)) {
            echo "   Missing index.php for: {$course['title']} ({$course['directory_name']})\n";
            continue;
        }
        
        // Check if file has proper authentication
        $content = file_get_contents($indexPath);
        if (strpos($content, 'course_auth.php') === false) {
            echo "   Missing authentication in: {$course['title']} ({$course['directory_name']})\n";
        }
    }
    
    echo "\n5. Fixing database AUTO_INCREMENT...\n";
    
    // 5. Fix AUTO_INCREMENT value
    $stmt = $db->prepare("SELECT MAX(id) as max_id FROM courses");
    $stmt->execute();
    $result = $stmt->fetch();
    $maxId = $result['max_id'] ?? 0;
    
    if ($maxId > 0) {
        $newAutoIncrement = $maxId + 1;
        $stmt = $db->prepare("ALTER TABLE courses AUTO_INCREMENT = $newAutoIncrement");
        $stmt->execute();
        echo "   Set AUTO_INCREMENT to $newAutoIncrement\n";
    }
    
    echo "\n=== Fix Process Complete ===\n";
    
} catch (Exception $e) {
    echo "ERROR: " . $e->getMessage() . "\n";
    echo "Stack trace: " . $e->getTraceAsString() . "\n";
}
?>