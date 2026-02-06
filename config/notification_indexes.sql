-- Performance indexes for notifications table
-- IMPORTANT: Since idx_created_at already exists, run statements individually
-- Use notification_indexes_individual.sql for step-by-step execution

-- First, check existing indexes:
SHOW INDEXES FROM notifications;

-- Then run only the missing indexes from the list below
-- Skip idx_created_at (it already exists - you got the error for this one)

-- Index for user_id (most common query)
CREATE INDEX `idx_user_id` ON `notifications` (`user_id`);

-- Index for is_read status (for unread count queries)
CREATE INDEX `idx_is_read` ON `notifications` (`is_read`);

-- Composite index for user_id + is_read (optimizes unread count queries)
CREATE INDEX `idx_user_read` ON `notifications` (`user_id`, `is_read`);

-- Index for expires_at (for cleanup queries)
CREATE INDEX `idx_expires_at` ON `notifications` (`expires_at`);

-- Composite index for user_id + expires_at + is_read (optimizes main queries)
CREATE INDEX `idx_user_expires_read` ON `notifications` (`user_id`, `expires_at`, `is_read`);

-- Index for created_at (for sorting) - SKIP THIS ONE (already exists)
-- CREATE INDEX `idx_created_at` ON `notifications` (`created_at`);

-- Composite index for user_id + created_at (optimizes recent notifications)
CREATE INDEX `idx_user_created` ON `notifications` (`user_id`, `created_at`);

-- Index for priority (for filtering high priority notifications)
CREATE INDEX `idx_priority` ON `notifications` (`priority`);

-- Instructions:
-- 1. Run "SHOW INDEXES FROM notifications;" first to see what exists
-- 2. Copy and paste each CREATE INDEX statement one at a time
-- 3. If you get "Duplicate key" error, skip that statement
-- 4. Better option: Use notification_indexes_individual.sql for easier execution

