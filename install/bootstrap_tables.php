<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Database Bootstrap Script
 * Run this from CLI or include in installer to create required system tables.
 * This replaces the legacy runtime DDL behavior.
 */

require_once __DIR__ . '/install_access.php';
requireCliForInstallScript(true, 'This script must be run from the command line or the installer.');

require_once __DIR__ . '/../config/env.php';
require_once __DIR__ . '/../config/db.php';

function bootstrapTables()
{
    try {
        $db = getDB();
        if ($db === null) {
            echo "Error: Database connection failed.\n";
            return false;
        }

        echo "Bootstrapping system tables...\n";

        // Create user_activation_logs table if it doesn't exist
        $db->exec("CREATE TABLE IF NOT EXISTS user_activation_logs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            action VARCHAR(50) NOT NULL,
            performed_by INT DEFAULT NULL,
            admin_id INT DEFAULT NULL,
            notes TEXT DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            KEY user_id (user_id),
            KEY performed_by (performed_by),
            KEY admin_id (admin_id)
        )");
        echo "- user_activation_logs created/verified\n";

        // Create email_templates table if it doesn't exist
        $db->exec("CREATE TABLE IF NOT EXISTS email_templates (
            id INT AUTO_INCREMENT PRIMARY KEY,
            template_key VARCHAR(100) NOT NULL UNIQUE,
            subject VARCHAR(255) NOT NULL,
            body TEXT NOT NULL,
            variables TEXT DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )");
        echo "- email_templates created/verified\n";

        $db->exec("CREATE TABLE IF NOT EXISTS pending_registrations (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(255) NOT NULL,
            email VARCHAR(255) NOT NULL,
            password_hash VARCHAR(255) NOT NULL,
            first_name VARCHAR(255) NOT NULL,
            last_name VARCHAR(255) NOT NULL,
            plan_id INT DEFAULT NULL,
            verification_code VARCHAR(10) NOT NULL,
            verification_expires_at DATETIME NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY pending_registrations_username (username),
            UNIQUE KEY pending_registrations_email (email)
        )");
        echo "- pending_registrations created/verified\n";

        // Ensure users table has required columns
        $db->exec("ALTER TABLE users
            ADD COLUMN IF NOT EXISTS email_verified TINYINT(1) NOT NULL DEFAULT 0,
            ADD COLUMN IF NOT EXISTS admin_approved TINYINT(1) NOT NULL DEFAULT 0,
            ADD COLUMN IF NOT EXISTS is_active TINYINT(1) NOT NULL DEFAULT 0");
        echo "- users table columns verified\n";

        // Insert default email templates if they don't exist
        $db->exec("INSERT IGNORE INTO email_templates (id, template_key, subject, body, variables) VALUES
            (1, 'email_verification', 'Verify Your Email - EM Edu Platform', 'Hello {first_name},\n\nWelcome to EM Edu Platform! Please verify your email address by entering this code:\n\nVerification Code: {verification_code}\n\nThis code will expire in {expiry_hours} hours.\n\nIf you did not create an account, please ignore this email.\n\nBest regards,\nEM Edu Platform Team', '[\"first_name\", \"verification_code\", \"expiry_hours\"]'),
            (2, 'admin_approval_notification', 'New User Registration Requires Approval', 'Hello Admin,\n\nA new user has registered and completed email verification:\n\nName: {first_name} {last_name}\nEmail: {email}\nRegistration Date: {registration_date}\n\nPlease review and approve the account in the admin panel.\n\nBest regards,\nEM Edu Platform', '[\"first_name\", \"last_name\", \"email\", \"registration_date\"]'),
            (3, 'account_approved', 'Your Account Has Been Approved', 'Hello {first_name},\n\nCongratulations! Your account has been approved and is now active.\n\nYou can now log in and start using EM Edu Platform.\n\nBest regards,\nEM Edu Platform Team', '[\"first_name\"]'),
            (4, 'account_rejected', 'Account Activation Update', 'Hello {first_name},\n\nWe regret to inform you that your account activation request has been reviewed.\n\nIf you have any questions, please contact our support team.\n\nBest regards,\nEM Edu Platform Team', '[\"first_name\"]')");
        echo "- default email templates seeded\n";

        try {
            $tableCheck = $db->query("SHOW TABLES LIKE 'course_subscription_permissions'");
            if ($tableCheck && $tableCheck->fetch()) {
                $db->exec("ALTER TABLE course_subscription_permissions ADD COLUMN IF NOT EXISTS access_type ENUM('inherit','allow','deny') NOT NULL DEFAULT 'inherit'");
                $db->exec("UPDATE course_subscription_permissions SET access_type = 'allow' WHERE access_type IS NULL OR access_type = ''");
                echo "- course_subscription_permissions updated\n";
            }
        } catch (Exception $e) {
            echo "Skipping course_subscription_permissions column update: table may not exist.\n";
        }

        echo "Bootstrap complete successfully.\n";
        return true;

    } catch (PDOException $e) {
        echo "Error initializing system tables: " . $e->getMessage() . "\n";
        return false;
    }
}

// Run if called directly
if (basename(__FILE__) == basename($_SERVER["SCRIPT_FILENAME"])) {
    bootstrapTables();
}
