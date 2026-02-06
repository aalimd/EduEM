-- Create Missing Notification Indexes
-- Based on analysis of edu_platform_local (1).sql
-- 
-- Only 2 indexes are missing from the notifications table

-- 1. IMPORTANT: Optimizes recent notifications queries
-- This index is critical for the getRecent() method performance
CREATE INDEX `idx_user_created` ON `notifications` (`user_id`, `created_at`);

-- 2. Optional: For consistency (may give duplicate error since 'priority' index exists)
-- If you get duplicate error, skip this one - functionality is already covered
CREATE INDEX `idx_priority` ON `notifications` (`priority`);

-- Note: All other indexes already exist in your database
-- The most important missing index is idx_user_created for recent notifications

