-- Fix missing columns in users table
ALTER TABLE `users`
ADD COLUMN `last_login` timestamp NULL DEFAULT NULL;
ALTER TABLE `users`
ADD COLUMN `login_count` int(11) DEFAULT 0;
-- Also verify is_active exists (just in case)
-- ALTER TABLE `users` ADD COLUMN `is_active` tinyint(1) NOT NULL DEFAULT 1;