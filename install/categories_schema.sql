-- =====================================================
-- Categories Table Schema
-- Advanced Categories Management System
-- =====================================================

-- Create categories table
CREATE TABLE IF NOT EXISTS categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL,
    description TEXT DEFAULT NULL,
    icon VARCHAR(50) DEFAULT 'fa-folder',
    color VARCHAR(20) DEFAULT '#3B82F6',
    is_active TINYINT(1) DEFAULT 1,
    display_order INT DEFAULT 0,
    parent_id INT DEFAULT NULL,
    courses_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_name (name),
    UNIQUE KEY unique_slug (slug),
    KEY idx_active (is_active),
    KEY idx_order (display_order),
    KEY idx_parent (parent_id),
    FOREIGN KEY (parent_id) REFERENCES categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Add category_id column to courses table if not exists
-- We keep the old 'category' column for backward compatibility during migration
ALTER TABLE courses 
ADD COLUMN IF NOT EXISTS category_id INT DEFAULT NULL,
ADD KEY IF NOT EXISTS idx_category_id (category_id);

-- Add foreign key (may fail if column already has FK, that's ok)
-- ALTER TABLE courses ADD FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL;

-- =====================================================
-- Migration: Move existing categories to new table
-- =====================================================

-- Insert unique categories from courses table
INSERT IGNORE INTO categories (name, slug, description, is_active, display_order)
SELECT DISTINCT 
    category as name,
    LOWER(REPLACE(REPLACE(REPLACE(category, ' ', '-'), '/', '-'), '&', 'and')) as slug,
    CONCAT('Courses related to ', category) as description,
    1 as is_active,
    0 as display_order
FROM courses 
WHERE category IS NOT NULL AND category != ''
ORDER BY category;

-- Update courses to use category_id
UPDATE courses c
JOIN categories cat ON c.category = cat.name
SET c.category_id = cat.id
WHERE c.category IS NOT NULL AND c.category != '';

-- Update courses_count in categories
UPDATE categories cat
SET courses_count = (
    SELECT COUNT(*) FROM courses c WHERE c.category_id = cat.id
);

-- =====================================================
-- Default Categories (if no existing categories)
-- =====================================================

INSERT IGNORE INTO categories (name, slug, description, icon, color, is_active, display_order) VALUES
('Emergency Medicine', 'emergency-medicine', 'Emergency and acute care courses', 'fa-ambulance', '#EF4444', 1, 1),
('Cardiology', 'cardiology', 'Heart and cardiovascular system courses', 'fa-heartbeat', '#EC4899', 1, 2),
('Neurology', 'neurology', 'Brain and nervous system courses', 'fa-brain', '#8B5CF6', 1, 3),
('Pediatrics', 'pediatrics', 'Child health and pediatric care courses', 'fa-baby', '#10B981', 1, 4),
('Pharmacology', 'pharmacology', 'Drug and medication courses', 'fa-pills', '#F59E0B', 1, 5),
('General Medicine', 'general-medicine', 'General medical topics and courses', 'fa-stethoscope', '#3B82F6', 1, 6);
