-- Certificate System Enhancement - Database Schema
-- Phase 1: Core Tables

-- Certificate Settings Table
CREATE TABLE IF NOT EXISTS certificate_settings (
    id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    
    -- Design Settings
    primary_color VARCHAR(7) DEFAULT '#1e40af',
    secondary_color VARCHAR(7) DEFAULT '#3b82f6',
    accent_color VARCHAR(7) DEFAULT '#60a5fa',
    background_color VARCHAR(7) DEFAULT '#ffffff',
    text_color VARCHAR(7) DEFAULT '#374151',
    
    -- Logo & Images
    logo_path VARCHAR(255) DEFAULT NULL,
    watermark_path VARCHAR(255) DEFAULT NULL,
    background_pattern VARCHAR(50) DEFAULT 'none',
    
    -- Typography
    title_font VARCHAR(100) DEFAULT 'Playfair Display',
    body_font VARCHAR(100) DEFAULT 'Inter',
    title_size INT(11) DEFAULT 48,
    body_size INT(11) DEFAULT 18,
    
    -- Content
    certificate_title VARCHAR(255) DEFAULT 'Certificate of Completion',
    certificate_subtitle VARCHAR(255) DEFAULT 'Awarded for Successful Course Completion',
    body_text TEXT DEFAULT 'has successfully completed the course requirements and demonstrated proficiency in',
    footer_text VARCHAR(255) DEFAULT 'Through dedication, perseverance, and commitment to excellence in medical education.',
    organization_name VARCHAR(255) DEFAULT 'EM Edu Platform',
    
    -- Border & Layout
    border_style VARCHAR(50) DEFAULT 'solid',
    border_width INT(11) DEFAULT 0,
    border_color VARCHAR(7) DEFAULT '#1e40af',
    padding INT(11) DEFAULT 40,
    
    -- Features
    show_qr_code TINYINT(1) DEFAULT 1,
    show_certificate_number TINYINT(1) DEFAULT 1,
    show_completion_date TINYINT(1) DEFAULT 1,
    show_course_details TINYINT(1) DEFAULT 1,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default settings
INSERT INTO certificate_settings (id) VALUES (1)
ON DUPLICATE KEY UPDATE id=id;

-- Certificate Signatures Table
CREATE TABLE IF NOT EXISTS certificate_signatures (
    id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    title VARCHAR(255) NOT NULL,
    signature_image VARCHAR(255) DEFAULT NULL,
    signature_text TEXT DEFAULT NULL,
    is_active TINYINT(1) DEFAULT 1,
    sort_order INT(11) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_active (is_active),
    INDEX idx_sort_order (sort_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Certificates Issued Table
CREATE TABLE IF NOT EXISTS certificates_issued (
    id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    certificate_number VARCHAR(50) UNIQUE NOT NULL,
    user_id INT(11) NOT NULL,
    course_id INT(11) NOT NULL,
    enrollment_id INT(11) NOT NULL,
    
    -- Certificate Data (snapshot at time of issue)
    student_name VARCHAR(255) NOT NULL,
    course_title VARCHAR(255) NOT NULL,
    course_category VARCHAR(100) DEFAULT NULL,
    course_level VARCHAR(50) DEFAULT NULL,
    completion_date DATE NOT NULL,
    issue_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    -- File Storage
    pdf_path VARCHAR(255) DEFAULT NULL,
    
    -- Verification
    verification_code VARCHAR(100) UNIQUE NOT NULL,
    is_valid TINYINT(1) DEFAULT 1,
    
    -- Tracking
    download_count INT(11) DEFAULT 0,
    last_downloaded TIMESTAMP NULL DEFAULT NULL,
    emailed_count INT(11) DEFAULT 0,
    last_emailed TIMESTAMP NULL DEFAULT NULL,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (course_id) REFERENCES courses(id) ON DELETE CASCADE,
    FOREIGN KEY (enrollment_id) REFERENCES enrollments(id) ON DELETE CASCADE,
    
    INDEX idx_user_id (user_id),
    INDEX idx_course_id (course_id),
    INDEX idx_certificate_number (certificate_number),
    INDEX idx_verification_code (verification_code),
    INDEX idx_is_valid (is_valid)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

COMMIT;
