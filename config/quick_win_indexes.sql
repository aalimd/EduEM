-- Quick Win Performance Indexes
-- Add missing critical indexes for immediate performance boost
-- Safe to run multiple times

-- Progress table indexes (heavily used for course tracking)
CREATE INDEX IF NOT EXISTS idx_progress_student_course ON progress(student_id, course_id);
CREATE INDEX IF NOT EXISTS idx_progress_status ON progress(status);
CREATE INDEX IF NOT EXISTS idx_progress_last_accessed ON progress(last_accessed);

-- Forum table indexes (for discussion features)
CREATE INDEX IF NOT EXISTS idx_forum_posts_course_user ON forum_posts(course_id, user_id);
CREATE INDEX IF NOT EXISTS idx_forum_posts_created_at ON forum_posts(created_at);
CREATE INDEX IF NOT EXISTS idx_forum_replies_post_id ON forum_replies(post_id);
CREATE INDEX IF NOT EXISTS idx_forum_replies_user_id ON forum_replies(user_id);

-- User activation logs (for authentication tracking)
CREATE INDEX IF NOT EXISTS idx_activation_logs_user_action ON user_activation_logs(user_id, action);
CREATE INDEX IF NOT EXISTS idx_activation_logs_created_at ON user_activation_logs(created_at);

-- Course files indexes
CREATE INDEX IF NOT EXISTS idx_course_files_course_id ON course_files(course_id);
CREATE INDEX IF NOT EXISTS idx_course_files_uploaded_by ON course_files(uploaded_by);

-- Composite indexes for common query patterns
CREATE INDEX IF NOT EXISTS idx_enrollments_student_status_accessed 
ON enrollments(student_id, completion_status, last_accessed);

CREATE INDEX IF NOT EXISTS idx_progress_student_course_status 
ON progress(student_id, course_id, status);

CREATE INDEX IF NOT EXISTS idx_notifications_user_read_created 
ON notifications(user_id, is_read, created_at);

COMMIT;
