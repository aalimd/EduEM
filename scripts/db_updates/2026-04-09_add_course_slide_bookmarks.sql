-- Database Update: Add course slide bookmarks
-- Generated on: 2026-04-09
-- Description: Stores per-user saved shell slides for the "My Clinical Pearls" experience.

CREATE TABLE IF NOT EXISTS course_slide_bookmarks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    course_id INT NOT NULL,
    slide_id VARCHAR(80) NOT NULL,
    slide_kind VARCHAR(32) NOT NULL DEFAULT 'content',
    slide_index INT UNSIGNED NULL DEFAULT NULL,
    nav_label VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_course_slide_bookmark (user_id, course_id, slide_id),
    KEY idx_course_slide_bookmarks_user_updated (user_id, updated_at),
    KEY idx_course_slide_bookmarks_course_created (course_id, created_at),
    CONSTRAINT fk_course_slide_bookmarks_user
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_course_slide_bookmarks_course
        FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
