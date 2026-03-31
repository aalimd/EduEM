-- Database Setup Script for Edu EM Platform
-- Use this with the MySQL CLI (`source config/setup_database.sql`).
-- For phpMyAdmin, import these files individually in order:
--   1. install/fresh_structure.sql
--   2. config/schema_alignment.sql
--   3. install/course_buttons_schema.sql

CREATE DATABASE IF NOT EXISTS `edu_platform_local` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `edu_platform_local`;

SOURCE install/fresh_structure.sql;
SOURCE config/schema_alignment.sql;
SOURCE install/course_buttons_schema.sql;

-- Optional local admin account for testing.
INSERT IGNORE INTO `users` (`id`, `username`, `first_name`, `last_name`, `email`, `password`, `role`, `email_verified`, `admin_approved`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'Admin', 'User', 'admin@local.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 1, 1, 1, NOW(), NOW());
