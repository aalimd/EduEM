-- Check which notification indexes already exist
-- Run this first to see what indexes you have

SHOW INDEXES FROM notifications;

-- Look at the "Key_name" column to see which indexes exist
-- Common existing indexes might be:
-- - PRIMARY (on id column)
-- - idx_created_at
-- - idx_user_id
-- etc.

