-- Migration: Add current_slide column to enrollments table
-- Enables resume-from-last-position feature

ALTER TABLE `enrollments`
ADD COLUMN `current_slide` INT NOT NULL DEFAULT 1
AFTER `progress_percentage`;
