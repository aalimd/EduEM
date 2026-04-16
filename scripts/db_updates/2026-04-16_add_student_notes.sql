CREATE TABLE IF NOT EXISTS student_notes (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    course_id INT NOT NULL,
    scope_type ENUM('course', 'slide') NOT NULL DEFAULT 'slide',
    slide_id VARCHAR(80) NOT NULL DEFAULT '',
    slide_kind VARCHAR(32) NOT NULL DEFAULT '',
    slide_index INT DEFAULT NULL,
    nav_label VARCHAR(255) DEFAULT NULL,
    note_text TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_student_note_scope (user_id, course_id, scope_type, slide_id),
    KEY idx_student_notes_user_updated (user_id, updated_at),
    KEY idx_student_notes_course_scope (course_id, scope_type),
    CONSTRAINT fk_student_notes_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE,
    CONSTRAINT fk_student_notes_course
        FOREIGN KEY (course_id) REFERENCES courses(id)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
