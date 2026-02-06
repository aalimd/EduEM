-- Performance indexes for notifications table
-- ONLY RUN THE INDEXES THAT DON'T EXIST
-- 
-- STEP 1: First run this to see existing indexes:
-- SHOW INDEXES FROM notifications;
--
-- STEP 2: Then run ONLY the CREATE INDEX statements below for indexes that DON'T exist
-- Skip any that give "Duplicate key" error

-- Index for user_id (most common query)
-- SKIP if you see idx_user_id in the SHOW INDEXES result
CREATE INDEX `idx_user_id` ON `notifications` (`user_id`);

-- Index for is_read status (for unread count queries)
-- SKIP if you see idx_is_read in the SHOW INDEXES result
CREATE INDEX `idx_is_read` ON `notifications` (`is_read`);

-- Composite index for user_id + is_read (optimizes unread count queries)
-- SKIP if you see idx_user_read in the SHOW INDEXES result
CREATE INDEX `idx_user_read` ON `notifications` (`user_id`, `is_read`);

-- Index for expires_at (for cleanup queries)
-- SKIP if you see idx_expires_at in the SHOW INDEXES result
CREATE INDEX `idx_expires_at` ON `notifications` (`expires_at`);

-- Composite index for user_id + expires_at + is_read (optimizes main queries)
-- SKIP if you see idx_user_expires_read in the SHOW INDEXES result
CREATE INDEX `idx_user_expires_read` ON `notifications` (`user_id`, `expires_at`, `is_read`);

-- Index for created_at (for sorting)
-- SKIP if you see idx_created_at in the SHOW INDEXES result (you already got error for this)
-- CREATE INDEX `idx_created_at` ON `notifications` (`created_at`);

-- Composite index for user_id + created_at (optimizes recent notifications)
-- SKIP if you see idx_user_created in the SHOW INDEXES result
CREATE INDEX `idx_user_created` ON `notifications` (`user_id`, `created_at`);

-- Index for priority (for filtering high priority notifications)
-- SKIP if you see idx_priority in the SHOW INDEXES result
CREATE INDEX `idx_priority` ON `notifications` (`priority`);

