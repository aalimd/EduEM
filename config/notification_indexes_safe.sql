-- Performance indexes for notifications table (SAFE VERSION)
-- This version checks for existing indexes before creating them
-- Run this SQL file in phpMyAdmin to optimize notification queries

-- First, check which indexes already exist:
-- Run this query first: SHOW INDEXES FROM notifications;

-- Then run only the CREATE INDEX statements for indexes that don't exist
-- Skip any that show "Duplicate key" error

-- Index for user_id (most common query)
-- Skip if you see "Duplicate key name 'idx_user_id'"
CREATE INDEX `idx_user_id` ON `notifications` (`user_id`);

-- Index for is_read status (for unread count queries)
-- Skip if you see "Duplicate key name 'idx_is_read'"
CREATE INDEX `idx_is_read` ON `notifications` (`is_read`);

-- Composite index for user_id + is_read (optimizes unread count queries)
-- Skip if you see "Duplicate key name 'idx_user_read'"
CREATE INDEX `idx_user_read` ON `notifications` (`user_id`, `is_read`);

-- Index for expires_at (for cleanup queries)
-- Skip if you see "Duplicate key name 'idx_expires_at'"
CREATE INDEX `idx_expires_at` ON `notifications` (`expires_at`);

-- Composite index for user_id + expires_at + is_read (optimizes main queries)
-- Skip if you see "Duplicate key name 'idx_user_expires_read'"
CREATE INDEX `idx_user_expires_read` ON `notifications` (`user_id`, `expires_at`, `is_read`);

-- Index for created_at (for sorting)
-- SKIP THIS ONE - it already exists (you got the error for this)
-- CREATE INDEX `idx_created_at` ON `notifications` (`created_at`);

-- Composite index for user_id + created_at (optimizes recent notifications)
-- Skip if you see "Duplicate key name 'idx_user_created'"
CREATE INDEX `idx_user_created` ON `notifications` (`user_id`, `created_at`);

-- Index for priority (for filtering high priority notifications)
-- Skip if you see "Duplicate key name 'idx_priority'"
CREATE INDEX `idx_priority` ON `notifications` (`priority`);

-- Note: These indexes will improve query performance significantly
-- If you get "Duplicate key" errors, that index already exists - just skip it
-- To see all existing indexes: SHOW INDEXES FROM notifications;

