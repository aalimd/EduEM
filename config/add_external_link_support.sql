-- Migration: Add External Link Support to Course Files
-- Date: 2025-01-XX
-- Description: Adds support for external file links (Google Drive, OneDrive, etc.)
--              without affecting existing uploaded files

-- Add file_type column to distinguish between uploaded files and external links
ALTER TABLE `course_files` 
ADD COLUMN `file_type` ENUM('uploaded', 'external_link') NOT NULL DEFAULT 'uploaded' AFTER `mime_type`;

-- Add external_url column to store the external link
ALTER TABLE `course_files` 
ADD COLUMN `external_url` VARCHAR(1000) NULL AFTER `file_path`;

-- Add index for better query performance when filtering by file_type
ALTER TABLE `course_files` 
ADD INDEX `idx_file_type` (`file_type`);

-- Update existing records to ensure they are marked as 'uploaded' (should be default, but being explicit)
UPDATE `course_files` SET `file_type` = 'uploaded' WHERE `file_type` IS NULL OR `file_type` = '';

