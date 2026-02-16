-- Manual Database Update Script (v2.0)
-- Run this in PHPMyAdmin to apply critical subscription system fixes
-- 1. Fix Bank Transfer Provider Value
-- This ensures the "Bank Transfer" payment method works correctly with the new logic.
UPDATE payment_methods
SET provider = 'bank_transfer'
WHERE name = 'Bank Transfer'
    AND provider = 'manual';
-- 2. Ensure System Settings Table Exists
-- This table is required for performance optimizations on the admin dashboard.
CREATE TABLE IF NOT EXISTS `system_settings` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `setting_key` varchar(100) NOT NULL,
    `setting_value` text,
    `setting_description` text,
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- 3. Ensure Other Critical Tables Exist (Safety Check)
CREATE TABLE IF NOT EXISTS `user_activation_logs` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `user_id` int(11) NOT NULL,
    `action` varchar(50) NOT NULL,
    `performed_by` int(11) DEFAULT NULL,
    `admin_id` int(11) DEFAULT NULL,
    `notes` text,
    `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `user_id` (`user_id`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- 4. Mark System as Initialized (Optimization)
-- This prevents the admin dashboard from running expensive checks on every load.
INSERT IGNORE INTO `system_settings` (
        `setting_key`,
        `setting_value`,
        `setting_description`
    )
VALUES (
        'subscription_system_initialized',
        'true',
        'Flag to skip repeated table checks'
    );