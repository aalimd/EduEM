-- Migration: Add TOTP backup/recovery codes column to users table
-- Date: 2026-07-11
ALTER TABLE `users`
ADD COLUMN `totp_backup_codes` TEXT NULL DEFAULT NULL
AFTER `totp_confirmed_at`;
