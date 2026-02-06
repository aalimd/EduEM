-- Add html_content column to courses table for storing course content in database
-- This removes the need for static PHP file generation (security fix)
ALTER TABLE `courses`
ADD COLUMN `html_content` LONGTEXT DEFAULT NULL
AFTER `directory_name`;
ALTER TABLE `courses`
ADD COLUMN `category_id` INT(11) DEFAULT NULL
AFTER `category`;
-- Add index for category_id
ALTER TABLE `courses`
ADD INDEX `idx_category_id` (`category_id`);
-- Note: Run this migration on your database before deploying the new code