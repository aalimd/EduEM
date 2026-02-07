-- Database Update: Add html_content column to courses table
-- Generated on: 2026-02-07
-- Description: Adds html_content column for storing course HTML content directly in DB
ALTER TABLE courses
ADD COLUMN IF NOT EXISTS html_content LONGTEXT NULL
AFTER description;
-- Also ensure other potentially missing columns exist
ALTER TABLE courses
ADD COLUMN IF NOT EXISTS directory_name VARCHAR(255) NULL
AFTER html_content;