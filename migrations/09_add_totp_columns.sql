-- Migration: Add TOTP (Authenticator App) columns to users table
-- Date: 2026-07-11
ALTER TABLE `users`
ADD COLUMN `totp_secret` VARCHAR(64) DEFAULT NULL
AFTER `two_factor_expires_at`,
ADD COLUMN `totp_enabled` TINYINT(1) NOT NULL DEFAULT 0
AFTER `totp_secret`,
ADD COLUMN `totp_confirmed_at` DATETIME DEFAULT NULL
AFTER `totp_enabled`;
