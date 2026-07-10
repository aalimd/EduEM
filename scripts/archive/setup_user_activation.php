<?php
if (PHP_SAPI !== 'cli' && !defined('CLI_ACCESS')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit("403 Forbidden: This script is CLI-only.\n");
}

/**
 * Setup User Activation System
 * Initializes the user activation and email verification features
 */

require_once __DIR__ . '/../../config/db.php';
require_once __DIR__ . '/../../includes/auth.php';

// Only allow admin or CLI execution
if (php_sapi_name() !== 'cli' && (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin')) {
    die('Access denied. Admin privileges required.');
}

class UserActivationSetup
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
        echo "🔐 Setting up User Activation System...\n\n";

        try {
            // Execute schema
            $this->executeSchema();

            // Verify table creation
            $this->verifyTables();

            // Initialize default settings and templates
            $this->initializeDefaults();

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
        echo "📄 Executing user activation schema...\n";

        $schemaFile = __DIR__ . '/../../config/user_activation_schema.sql';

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

        $this->success[] = "User activation schema executed successfully";
    }

    private function verifyTables()
    {
        echo "🔍 Verifying activation tables...\n";

        $requiredTables = [
            'email_templates',
            'user_activation_logs'
        ];

        foreach ($requiredTables as $table) {
            try {
                if (!preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', (string) $table)) {
                    throw new InvalidArgumentException('Invalid table name');
                }
                $quoted = '`' . str_replace('`', '``', $table) . '`';
                $stmt = $this->db->query("SELECT 1 FROM {$quoted} LIMIT 1");
                if ($stmt === false) {
                    $this->errors[] = "{$table} table was not created";
                }
            } catch (PDOException $e) {
                $this->errors[] = "{$table} table verification failed: " . $e->getMessage();
            }
        }

        // Check if user table has new columns
        $requiredColumns = [
            'email_verified',
            'email_verification_code',
            'email_verification_expires',
            'admin_approved',
            'approved_at',
            'approved_by'
        ];

        try {
            $stmt = $this->db->query("DESCRIBE users");
            $columns = $stmt->fetchAll(PDO::FETCH_COLUMN, 0);

            foreach ($requiredColumns as $col) {
                if (!in_array($col, $columns)) {
                    $this->errors[] = "Column '{$col}' not added to users table";
                }
            }

            if (empty($this->errors)) {
                $this->success[] = "All user table columns verified successfully";
            }
        } catch (PDOException $e) {
            $this->errors[] = "Users table verification failed: " . $e->getMessage();
        }
    }

    private function initializeDefaults()
    {
        echo "🎯 Initializing default activation settings...\n";

        try {
            // Check if settings exist
            $stmt = $this->db->query("SELECT COUNT(*) as count FROM system_settings WHERE setting_key LIKE '%activation%' OR setting_key LIKE '%email%'");
            $settingsCount = $stmt->fetch()['count'];

            if ($settingsCount > 0) {
                $this->success[] = "System settings already initialized ({$settingsCount} settings found)";
            } else {
                $this->errors[] = "System settings were not initialized properly";
            }

            // Check email templates
            $stmt = $this->db->query("SELECT COUNT(*) as count FROM email_templates");
            $templatesCount = $stmt->fetch()['count'];

            if ($templatesCount > 0) {
                $this->success[] = "Email templates initialized ({$templatesCount} templates)";
            } else {
                $this->errors[] = "Email templates were not initialized";
            }

        } catch (PDOException $e) {
            $this->errors[] = "Failed to verify initialization: " . $e->getMessage();
        }
    }

    private function reportResults()
    {
        echo "\n" . str_repeat("=", 60) . "\n";
        echo "🔐 USER ACTIVATION SYSTEM SETUP RESULTS\n";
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
            echo "🎉 User activation system setup completed successfully!\n\n";
            echo "📋 NEXT STEPS:\n";
            echo "  1. Configure activation settings in admin/user_activation.php\n";
            echo "  2. Set up email SMTP settings for verification emails\n";
            echo "  3. Test the registration and activation flow\n";
            echo "  4. Monitor pending approvals and user activations\n\n";
        } else {
            echo "⚠️  Setup completed with errors. Please review and fix issues.\n\n";
        }
    }
}

// Execute setup
if (php_sapi_name() === 'cli') {
    $setup = new UserActivationSetup();
    $success = $setup->runSetup();
    exit($success ? 0 : 1);
} else {
    echo "<h1>🔐 User Activation Setup</h1>";
    echo "<pre>";

    $setup = new UserActivationSetup();
    $success = $setup->runSetup();

    echo "</pre>";

    if ($success) {
        echo "<div style='background:#d1fae5; color:#065f46; padding:15px; border-radius:5px; margin:20px 0;'>";
        echo "✅ <strong>Setup completed successfully!</strong><br>";
        echo "You can now configure the user activation system in the admin panel.";
        echo "</div>";
    } else {
        echo "<div style='background:#fee2e2; color:#991b1b; padding:15px; border-radius:5px; margin:20px 0;'>";
        echo "❌ <strong>Setup completed with errors.</strong><br>";
        echo "Please check the output above and fix any issues before proceeding.";
        echo "</div>";
    }

    echo "<br><a href='../admin/user_activation.php'>← Go to User Activation Management</a>";
}
?>
