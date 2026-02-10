-- Migration: Add Two-Factor Authentication columns to users table
-- Date: 2026-02-10
ALTER TABLE `users`
ADD COLUMN `two_factor_enabled` TINYINT(1) NOT NULL DEFAULT 0
AFTER `can_change_password`,
    ADD COLUMN `two_factor_code` VARCHAR(10) DEFAULT NULL
AFTER `two_factor_enabled`,
    ADD COLUMN `two_factor_expires_at` DATETIME DEFAULT NULL
AFTER `two_factor_code`;