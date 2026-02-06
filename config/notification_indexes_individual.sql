-- Performance indexes for notifications table (INDIVIDUAL STATEMENTS)
-- 
-- IMPORTANT: Some indexes already exist (idx_created_at, idx_user_id)
-- 
-- STEP 1: First check what exists:
-- Run: SHOW INDEXES FROM notifications;
--
-- STEP 2: Then run ONLY the statements below for indexes that DON'T exist
-- Skip any that give "Duplicate key" error

-- 1. Index for user_id (most common query) - SKIP (already exists)
-- CREATE INDEX `idx_user_id` ON `notifications` (`user_id`);

-- 2. Index for is_read status (for unread count queries)
CREATE INDEX `idx_is_read` ON `notifications` (`is_read`);

-- 3. Composite index for user_id + is_read (optimizes unread count queries)
CREATE INDEX `idx_user_read` ON `notifications` (`user_id`, `is_read`);

-- 4. Index for expires_at (for cleanup queries)
CREATE INDEX `idx_expires_at` ON `notifications` (`expires_at`);

-- 5. Composite index for user_id + expires_at + is_read (optimizes main queries)
CREATE INDEX `idx_user_expires_read` ON `notifications` (`user_id`, `expires_at`, `is_read`);

-- 6. Index for created_at (for sorting) - SKIP (already exists)
-- CREATE INDEX `idx_created_at` ON `notifications` (`created_at`);

-- 7. Composite index for user_id + created_at (optimizes recent notifications)
CREATE INDEX `idx_user_created` ON `notifications` (`user_id`, `created_at`);

-- 8. Index for priority (for filtering high priority notifications)
CREATE INDEX `idx_priority` ON `notifications` (`priority`);

-- Instructions:
-- 1. Run "SHOW INDEXES FROM notifications;" first
-- 2. Copy and paste each CREATE INDEX statement one at a time
-- 3. If you get "Duplicate key" error, skip that statement
-- 4. Better option: Use create_missing_indexes.php script (automatic)

