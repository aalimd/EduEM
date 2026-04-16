-- User Activation System Schema
-- This file contains the database schema for the user activation and email verification system
-- Create email_templates table if it doesn't exist
CREATE TABLE IF NOT EXISTS `email_templates` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `template_key` varchar(100) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `body` text NOT NULL,
  `variables` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `template_key` (`template_key`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- Create user_activation_logs table if it doesn't exist
CREATE TABLE IF NOT EXISTS `user_activation_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `action` varchar(50) NOT NULL,
  `performed_by` int(11) DEFAULT NULL,
  `admin_id` int(11) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `performed_by` (`performed_by`),
  KEY `admin_id` (`admin_id`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- Add activation-related columns to users table if they don't exist
-- MySQL/MariaDB compatible syntax (IF NOT EXISTS not supported in ALTER TABLE)
-- Check and add email_verified column
SET @dbname = DATABASE();
SET @tablename = 'users';
SET @columnname = 'email_verified';
SET @preparedStatement = (
    SELECT IF(
        (
          SELECT COUNT(*)
          FROM INFORMATION_SCHEMA.COLUMNS
          WHERE (TABLE_SCHEMA = @dbname)
            AND (TABLE_NAME = @tablename)
            AND (COLUMN_NAME = @columnname)
        ) > 0,
        'SELECT 1',
        CONCAT(
          'ALTER TABLE ',
          @tablename,
          ' ADD COLUMN `',
          @columnname,
          '` tinyint(1) NOT NULL DEFAULT 0 AFTER `role`'
        )
      )
  );
PREPARE alterIfNotExists
FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;
-- Check and add admin_approved column
SET @columnname = 'admin_approved';
SET @preparedStatement = (
    SELECT IF(
        (
          SELECT COUNT(*)
          FROM INFORMATION_SCHEMA.COLUMNS
          WHERE (TABLE_SCHEMA = @dbname)
            AND (TABLE_NAME = @tablename)
            AND (COLUMN_NAME = @columnname)
        ) > 0,
        'SELECT 1',
        CONCAT(
          'ALTER TABLE ',
          @tablename,
          ' ADD COLUMN `',
          @columnname,
          '` tinyint(1) NOT NULL DEFAULT 0 AFTER `email_verified`'
        )
      )
  );
PREPARE alterIfNotExists
FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;
-- Check and add is_active column
SET @columnname = 'is_active';
SET @preparedStatement = (
    SELECT IF(
        (
          SELECT COUNT(*)
          FROM INFORMATION_SCHEMA.COLUMNS
          WHERE (TABLE_SCHEMA = @dbname)
            AND (TABLE_NAME = @tablename)
            AND (COLUMN_NAME = @columnname)
        ) > 0,
        'SELECT 1',
        CONCAT(
          'ALTER TABLE ',
          @tablename,
          ' ADD COLUMN `',
          @columnname,
          '` tinyint(1) NOT NULL DEFAULT 0 AFTER `admin_approved`'
        )
      )
  );
PREPARE alterIfNotExists
FROM @preparedStatement;
EXECUTE alterIfNotExists;
DEALLOCATE PREPARE alterIfNotExists;
-- Create system_settings table if it doesn't exist
CREATE TABLE IF NOT EXISTS `system_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `setting_description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- Insert default email templates if they don't exist
INSERT IGNORE INTO `email_templates` (
    `id`,
    `template_key`,
    `subject`,
    `body`,
    `variables`
  )
VALUES (
    1,
    'email_verification',
    'Verify Your Email - EM Edu Platform',
    'Hello {first_name},\n\nWelcome to EM Edu Platform! Please verify your email address by entering this code:\n\nVerification Code: {verification_code}\n\nThis code will expire in {expiry_hours} hours.\n\nIf you did not create an account, please ignore this email.\n\nBest regards,\nEM Edu Platform Team',
    '["first_name", "verification_code", "expiry_hours"]'
  ),
  (
    2,
    'admin_approval_notification',
    'New User Registration Requires Approval',
    'Hello Admin,\n\nA new user has registered and completed email verification:\n\nName: {first_name} {last_name}\nEmail: {email}\nRegistration Date: {registration_date}\n\nPlease review and approve the account in the admin panel.\n\nBest regards,\nEM Edu Platform',
    '["first_name", "last_name", "email", "registration_date"]'
  ),
  (
    3,
    'account_approved',
    'Your Account Has Been Approved',
    'Hello {first_name},\n\nCongratulations! Your account has been approved and is now active.\n\nYou can now log in and start using EM Edu Platform.\n\nBest regards,\nEM Edu Platform Team',
    '["first_name"]'
  ),
  (
    4,
    'account_rejected',
    'Account Activation Update',
    'Hello {first_name},\n\nWe regret to inform you that your account activation request has been reviewed.\n\nIf you have any questions, please contact our support team.\n\nBest regards,\nEM Edu Platform Team',
    '["first_name"]'
  );
-- Insert default system settings if they don't exist
INSERT IGNORE INTO `system_settings` (
    `id`,
    `setting_key`,
    `setting_value`,
    `setting_description`
  )
VALUES (
    1,
    'activation_system_enabled',
    'true',
    'Master switch for user activation system'
  ),
  (
    2,
    'email_verification_enabled',
    'true',
    'Require email verification for new users'
  ),
  (
    3,
    'admin_activation_enabled',
    'true',
    'Require admin approval for new users'
  ),
  (
    4,
    'auto_activation_enabled',
    'false',
    'Automatically activate new users (overrides other settings)'
  ),
  (
    5,
    'subscription_system_enabled',
    'true',
    'Enable subscription system'
  ),
  (
    6,
    'email_verification_expiry_hours',
    '24',
    'Hours before email verification code expires'
  ),
  (
    7,
    'from_email',
    'noreply@aamd.sa',
    'Default from email address'
  ),
  (
    8,
    'from_name',
    'EM Edu Platform',
    'Default from name'
  );