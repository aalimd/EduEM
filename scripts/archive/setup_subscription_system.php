<?php
if (PHP_SAPI !== 'cli' && !defined('CLI_ACCESS')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit("403 Forbidden: This script is CLI-only.\n");
}

/**
 * Subscription System Setup Script
 * Initializes the subscription system database schema and default data
 */

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';

// Only allow admin or CLI execution
if (php_sapi_name() !== 'cli' && (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin')) {
    die('Access denied. Admin privileges required.');
}

class SubscriptionSetup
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
        echo "🔧 Setting up Subscription System...\n\n";

        try {
            // Execute schema file
            $this->executeSchema();

            // Verify tables were created
            $this->verifyTables();

            // Insert default data
            $this->insertDefaultData();

            // Update existing courses
            $this->updateExistingCourses();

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
        echo "📄 Executing database schema...\n";

        $schemaFile = __DIR__ . '/../../config/subscription_schema.sql';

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

        $this->success[] = "Database schema executed successfully";
    }

    private function verifyTables()
    {
        echo "🔍 Verifying database tables...\n";

        $requiredTables = [
            'system_settings',
            'subscription_plans',
            'user_subscriptions'
        ];

        foreach ($requiredTables as $table) {
            try {
                if (!preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', (string) $table)) {
                    throw new InvalidArgumentException('Invalid table name');
                }
                $quoted = '`' . str_replace('`', '``', $table) . '`';
                $stmt = $this->db->query("SELECT 1 FROM {$quoted} LIMIT 1");
                if ($stmt === false) {
                    $this->errors[] = "Table '{$table}' was not created";
                }
            } catch (PDOException $e) {
                $this->errors[] = "Table '{$table}' verification failed: " . $e->getMessage();
            }
        }

        // Check if courses table has new columns
        try {
            $stmt = $this->db->query("DESCRIBE courses");
            $columns = $stmt->fetchAll(PDO::FETCH_COLUMN, 0);

            if (!in_array('subscription_level', $columns)) {
                $this->errors[] = "Column 'subscription_level' not added to courses table";
            }

            if (!in_array('is_free', $columns)) {
                $this->errors[] = "Column 'is_free' not added to courses table";
            }
        } catch (PDOException $e) {
            $this->errors[] = "Courses table verification failed: " . $e->getMessage();
        }

        if (empty($this->errors)) {
            $this->success[] = "All database tables verified successfully";
        }
    }

    private function insertDefaultData()
    {
        echo "📝 Inserting default subscription data...\n";

        // Check if default plans exist
        $stmt = $this->db->query("SELECT COUNT(*) as count FROM subscription_plans");
        $result = $stmt->fetch();

        if ($result['count'] == 0) {
            $this->errors[] = "Default subscription plans were not inserted";
        } else {
            $this->success[] = "Default subscription plans inserted (" . $result['count'] . " plans)";
        }

        // Check system settings
        $stmt = $this->db->query("SELECT COUNT(*) as count FROM system_settings");
        $result = $stmt->fetch();

        if ($result['count'] == 0) {
            $this->errors[] = "System settings were not inserted";
        } else {
            $this->success[] = "System settings configured (" . $result['count'] . " settings)";
        }
    }

    private function updateExistingCourses()
    {
        echo "📚 Updating existing courses...\n";

        try {
            // Get count of updated courses
            $stmt = $this->db->query("SELECT COUNT(*) as count FROM courses WHERE subscription_level != 'all'");
            $result = $stmt->fetch();

            if ($result['count'] > 0) {
                $this->success[] = "Updated {$result['count']} existing courses with subscription levels";
            } else {
                $this->success[] = "Existing courses ready for subscription levels";
            }
        } catch (PDOException $e) {
            $this->errors[] = "Failed to verify course updates: " . $e->getMessage();
        }
    }

    private function reportResults()
    {
        echo "\n" . str_repeat("=", 60) . "\n";
        echo "📊 SUBSCRIPTION SYSTEM SETUP RESULTS\n";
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
            echo "🎉 Subscription system setup completed successfully!\n\n";
            echo "📋 NEXT STEPS:\n";
            echo "  1. Configure subscription plans in admin panel\n";
            echo "  2. Set subscription system to enabled in system settings\n";
            echo "  3. Test subscription functionality\n";
            echo "  4. Set up payment integration (if needed)\n\n";
        } else {
            echo "⚠️  Setup completed with errors. Please review and fix issues.\n\n";
        }
    }
}

// Execute setup
if (php_sapi_name() === 'cli') {
    $setup = new SubscriptionSetup();
    $success = $setup->runSetup();
    exit($success ? 0 : 1);
} else {
    echo "<h1>🔧 Subscription System Setup</h1>";
    echo "<pre>";

    $setup = new SubscriptionSetup();
    $success = $setup->runSetup();

    echo "</pre>";

    if ($success) {
        echo "<div style='background:#d1fae5; color:#065f46; padding:15px; border-radius:5px; margin:20px 0;'>";
        echo "✅ <strong>Setup completed successfully!</strong><br>";
        echo "You can now configure the subscription system in the admin panel.";
        echo "</div>";
    } else {
        echo "<div style='background:#fee2e2; color:#991b1b; padding:15px; border-radius:5px; margin:20px 0;'>";
        echo "❌ <strong>Setup completed with errors.</strong><br>";
        echo "Please check the output above and fix any issues before proceeding.";
        echo "</div>";
    }

    echo "<br><a href='../admin/dashboard.php'>← Back to Admin Dashboard</a>";
}
?>
