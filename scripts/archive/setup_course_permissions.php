<?php
if (PHP_SAPI !== 'cli' && !defined('CLI_ACCESS')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit("403 Forbidden: This script is CLI-only.\n");
}

/**
 * Setup Course Permissions System
 * Initializes the granular course permissions for subscription plans
 */

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/subscription_functions.php';

// Only allow admin or CLI execution
if (php_sapi_name() !== 'cli' && (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin')) {
    die('Access denied. Admin privileges required.');
}

class CoursePermissionsSetup
{
    private $db;
    private $errors = [];
    private $success = [];

    public function __construct()
    {
        $this->db = getDB();
    }

    public function runSetup()
    {
        echo "🔐 Setting up Course Permissions System...\n\n";

        try {
            // Execute schema
            $this->executeSchema();

            // Verify table creation
            $this->verifyTables();

            // Initialize default permissions
            $this->initializeDefaultPermissions();

            // Report results
            $this->reportResults();

            return empty($this->errors);

        } catch (Exception $e) {
            $this->errors[] = "Setup failed: " . $e->getMessage();
            $this->reportResults();
            return false;
        }
    }

    private function executeSchema()
    {
        echo "📄 Executing course permissions schema...\n";

        $schemaFile = __DIR__ . '/../../config/course_subscription_permissions.sql';

        if (!file_exists($schemaFile)) {
            throw new Exception("Schema file not found: {$schemaFile}");
        }

        $schema = file_get_contents($schemaFile);

        if ($schema === false) {
            throw new Exception("Failed to read schema file");
        }

        // Split into individual statements
        $statements = array_filter(array_map('trim', explode(';', $schema)));

        foreach ($statements as $statement) {
            if (!empty($statement) && !preg_match('/^--/', $statement)) {
                try {
                    $this->db->exec($statement);
                } catch (PDOException $e) {
                    // Ignore some errors that might occur on re-runs
                    if (!preg_match('/already exists|duplicate key/i', $e->getMessage())) {
                        $this->errors[] = "SQL Error: " . $e->getMessage();
                    }
                }
            }
        }

        $this->success[] = "Course permissions schema executed successfully";
    }

    private function verifyTables()
    {
        echo "🔍 Verifying permissions table...\n";

        try {
            $stmt = $this->db->query("SELECT 1 FROM course_subscription_permissions LIMIT 1");
            if ($stmt === false) {
                $this->errors[] = "course_subscription_permissions table was not created";
            } else {
                $this->success[] = "Course permissions table verified successfully";
            }
        } catch (PDOException $e) {
            $this->errors[] = "Course permissions table verification failed: " . $e->getMessage();
        }
    }

    private function initializeDefaultPermissions()
    {
        echo "🎯 Initializing default course permissions...\n";

        try {
            // Get all active plans
            $plans = getSubscriptionPlans(true);
            if (empty($plans)) {
                $this->errors[] = "No active subscription plans found";
                return;
            }

            // Get all courses
            $stmt = $this->db->query("SELECT id, subscription_level, is_free FROM courses WHERE is_active = 1");
            $courses = $stmt->fetchAll();

            if (empty($courses)) {
                $this->errors[] = "No active courses found";
                return;
            }

            $permissionsInserted = 0;

            foreach ($plans as $plan) {
                $planLevel = $plan['is_trial'] ? 'trial' : 'basic';

                foreach ($courses as $course) {
                    // Skip free courses (they're always accessible)
                    if ($course['is_free']) {
                        continue;
                    }

                    // Determine if plan should have access based on level hierarchy
                    $levelHierarchy = [
                        'trial' => 1,
                        'basic' => 2,
                        'intermediate' => 3,
                        'advanced' => 4,
                        'all' => 5
                    ];

                    $courseLevel = $levelHierarchy[$course['subscription_level']] ?? 0;
                    $userLevel = $levelHierarchy[$planLevel] ?? 0;

                    // If plan level is equal or higher than course level, allow access
                    if ($userLevel >= $courseLevel) {
                        $stmt = $this->db->prepare("
                            INSERT IGNORE INTO course_subscription_permissions
                            (course_id, plan_id, permission_type) VALUES (?, ?, 'allow')
                        ");
                        $stmt->execute([$course['id'], $plan['id']]);
                        $permissionsInserted++;
                    }
                }
            }

            $this->success[] = "Initialized {$permissionsInserted} default course permissions";

        } catch (PDOException $e) {
            $this->errors[] = "Failed to initialize default permissions: " . $e->getMessage();
        }
    }

    private function reportResults()
    {
        echo "\n" . str_repeat("=", 60) . "\n";
        echo "🎯 COURSE PERMISSIONS SETUP RESULTS\n";
        echo str_repeat("=", 60) . "\n";

        if (!empty($this->success)) {
            echo "✅ SUCCESS:\n";
            foreach ($this->success as $msg) {
                echo "  • {$msg}\n";
            }
        }

        if (!empty($this->errors)) {
            echo "\n❌ ERRORS:\n";
            foreach ($this->errors as $error) {
                echo "  • {$error}\n";
            }
        }

        echo "\n" . str_repeat("=", 60) . "\n";

        if (empty($this->errors)) {
            echo "🎉 Course permissions system setup completed successfully!\n\n";
            echo "🔧 NEXT STEPS:\n";
            echo "  1. Visit admin/course_plan_assignment.php?tab=plan to customize permissions\n";
            echo "  2. Test the permission system with different user accounts\n";
            echo "  3. Monitor access patterns and adjust as needed\n\n";
        } else {
            echo "⚠️  Setup completed with errors. Please review and fix issues.\n\n";
        }
    }
}

// Execute setup
if (php_sapi_name() === 'cli') {
    $setup = new CoursePermissionsSetup();
    $success = $setup->runSetup();
    exit($success ? 0 : 1);
} else {
    echo "<h1>🔐 Course Permissions Setup</h1>";
    echo "<pre>";

    $setup = new CoursePermissionsSetup();
    $success = $setup->runSetup();

    echo "</pre>";

    if ($success) {
        echo "<div style='background:#d1fae5; color:#065f46; padding:15px; border-radius:5px; margin:20px 0;'>";
        echo "✅ <strong>Setup completed successfully!</strong><br>";
        echo "You can now manage detailed course permissions for each subscription plan.";
        echo "</div>";
    } else {
        echo "<div style='background:#fee2e2; color:#991b1b; padding:15px; border-radius:5px; margin:20px 0;'>";
        echo "❌ <strong>Setup completed with errors.</strong><br>";
        echo "Please check the output above and fix any issues before proceeding.";
        echo "</div>";
    }

    echo "<br><a href='../admin/course_plan_assignment.php?tab=plan'>← Go to Course Permissions Management</a>";
}
?>
