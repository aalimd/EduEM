-- Database Cleanup and Optimization Script
-- Run this periodically to maintain database health
-- BACKUP YOUR DATABASE BEFORE RUNNING!

-- ============================================
-- 1. CLEAN UP EXPIRED DATA
-- ============================================

-- Delete expired notifications
DELETE FROM notifications 
WHERE expires_at IS NOT NULL 
  AND expires_at < NOW();

-- Delete old audit logs (older than 90 days)
-- Adjust the interval as needed
DELETE FROM audit_logs 
WHERE created_at < DATE_SUB(NOW(), INTERVAL 90 DAY);

-- Delete expired password reset tokens (if table is used)
DELETE FROM password_resets 
WHERE expires_at < NOW() 
  OR used = 1;

-- ============================================
-- 2. CLEAN UP ORPHANED RECORDS
-- ============================================

-- Find enrollments for deleted courses
SELECT e.id, e.student_id, e.course_id 
FROM enrollments e
LEFT JOIN courses c ON e.course_id = c.id
WHERE c.id IS NULL;

-- Delete orphaned enrollments (uncomment to execute)
-- DELETE e FROM enrollments e
-- LEFT JOIN courses c ON e.course_id = c.id
-- WHERE c.id IS NULL;

-- Find progress records for deleted enrollments
SELECT p.id, p.enrollment_id 
FROM progress p
LEFT JOIN enrollments e ON p.enrollment_id = e.id
WHERE e.id IS NULL AND p.enrollment_id IS NOT NULL;

-- Delete orphaned progress records (uncomment to execute)
-- DELETE p FROM progress p
-- LEFT JOIN enrollments e ON p.enrollment_id = e.id
-- WHERE e.id IS NULL AND p.enrollment_id IS NOT NULL;

-- ============================================
-- 3. UPDATE STATISTICS
-- ============================================

-- Update enrollment progress percentages
UPDATE enrollments e
SET progress_percentage = (
    SELECT ROUND(
        (COUNT(CASE WHEN p.completed = 1 THEN 1 END) * 100.0) / 
        NULLIF(COUNT(*), 0)
    )
    FROM progress p
    WHERE p.enrollment_id = e.id
)
WHERE EXISTS (
    SELECT 1 FROM progress p WHERE p.enrollment_id = e.id
);

-- Mark completed enrollments
UPDATE enrollments e
SET completion_status = 'completed',
    completion_date = NOW()
WHERE progress_percentage = 100 
  AND completion_status != 'completed';

-- ============================================
-- 4. OPTIMIZE TABLES
-- ============================================

-- Analyze tables for query optimization
ANALYZE TABLE users;
ANALYZE TABLE courses;
ANALYZE TABLE enrollments;
ANALYZE TABLE progress;
ANALYZE TABLE notifications;
ANALYZE TABLE audit_logs;
ANALYZE TABLE certificates_issued;
ANALYZE TABLE user_subscriptions;

-- Optimize tables to reclaim space
OPTIMIZE TABLE audit_logs;
OPTIMIZE TABLE notifications;
OPTIMIZE TABLE user_activation_logs;

-- ============================================
-- 5. CHECK FOR DUPLICATES
-- ============================================

-- Find duplicate enrollments (same student, same course)
SELECT student_id, course_id, COUNT(*) as count
FROM enrollments
GROUP BY student_id, course_id
HAVING count > 1;

-- Find duplicate notifications (same user, same title, same time)
SELECT user_id, title, created_at, COUNT(*) as count
FROM notifications
GROUP BY user_id, title, DATE(created_at)
HAVING count > 1;

-- ============================================
-- 6. VERIFY DATA INTEGRITY
-- ============================================

-- Check for users without subscriptions
SELECT u.id, u.username, u.email
FROM users u
LEFT JOIN user_subscriptions us ON u.id = us.user_id AND us.status = 'active'
WHERE u.role = 'student' 
  AND us.id IS NULL
LIMIT 10;

-- Check for certificates without enrollments
SELECT c.id, c.user_id, c.course_id
FROM certificates_issued c
LEFT JOIN enrollments e ON c.enrollment_id = e.id
WHERE e.id IS NULL;

-- ============================================
-- 7. PERFORMANCE CHECKS
-- ============================================

-- Find tables without primary keys (should be none)
SELECT TABLE_NAME
FROM INFORMATION_SCHEMA.TABLES
WHERE TABLE_SCHEMA = DATABASE()
  AND TABLE_TYPE = 'BASE TABLE'
  AND TABLE_NAME NOT IN (
      SELECT TABLE_NAME
      FROM INFORMATION_SCHEMA.TABLE_CONSTRAINTS
      WHERE CONSTRAINT_TYPE = 'PRIMARY KEY'
        AND TABLE_SCHEMA = DATABASE()
  );

-- Find tables without indexes on foreign keys
SELECT 
    TABLE_NAME,
    COLUMN_NAME
FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE
WHERE REFERENCED_TABLE_NAME IS NOT NULL
  AND TABLE_SCHEMA = DATABASE()
  AND CONCAT(TABLE_NAME, '.', COLUMN_NAME) NOT IN (
      SELECT CONCAT(TABLE_NAME, '.', COLUMN_NAME)
      FROM INFORMATION_SCHEMA.STATISTICS
      WHERE TABLE_SCHEMA = DATABASE()
  );

-- ============================================
-- 8. GENERATE STATISTICS REPORT
-- ============================================

SELECT 'Database Statistics' as Report;

SELECT 
    'Total Users' as Metric,
    COUNT(*) as Value
FROM users
UNION ALL
SELECT 
    'Active Students',
    COUNT(*)
FROM users
WHERE role = 'student' AND is_active = 1
UNION ALL
SELECT 
    'Total Courses',
    COUNT(*)
FROM courses
UNION ALL
SELECT 
    'Active Courses',
    COUNT(*)
FROM courses
WHERE is_active = 1
UNION ALL
SELECT 
    'Total Enrollments',
    COUNT(*)
FROM enrollments
UNION ALL
SELECT 
    'Completed Enrollments',
    COUNT(*)
FROM enrollments
WHERE completion_status = 'completed'
UNION ALL
SELECT 
    'Certificates Issued',
    COUNT(*)
FROM certificates_issued
UNION ALL
SELECT 
    'Active Subscriptions',
    COUNT(*)
FROM user_subscriptions
WHERE status = 'active' AND end_date >= CURDATE()
UNION ALL
SELECT 
    'Unread Notifications',
    COUNT(*)
FROM notifications
WHERE is_read = 0
UNION ALL
SELECT 
    'Audit Log Entries',
    COUNT(*)
FROM audit_logs;

-- ============================================
-- 9. TABLE SIZE ANALYSIS
-- ============================================

SELECT 
    TABLE_NAME,
    ROUND(((DATA_LENGTH + INDEX_LENGTH) / 1024 / 1024), 2) AS 'Size (MB)',
    TABLE_ROWS as 'Row Count'
FROM INFORMATION_SCHEMA.TABLES
WHERE TABLE_SCHEMA = DATABASE()
  AND TABLE_TYPE = 'BASE TABLE'
ORDER BY (DATA_LENGTH + INDEX_LENGTH) DESC
LIMIT 20;

-- ============================================
-- CLEANUP COMPLETE
-- ============================================

SELECT 'Database cleanup and optimization complete!' as Status;
