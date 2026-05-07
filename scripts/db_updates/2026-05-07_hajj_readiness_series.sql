-- Migration: Add Hajj Readiness Series category and courses
-- Date: 2026-05-07

-- 1. Ensure the Mass Gathering Medicine category exists
INSERT IGNORE INTO categories (name, slug, description, icon, color, is_active, display_order) 
VALUES ('Mass Gathering Medicine', 'mass-gathering-medicine', 'Courses specialized for pilgrims, crowds, and large events.', 'fa-people-group', '#10B981', 1, 10);

-- 2. Insert Hajj Readiness Series Courses
-- These insertions use a subquery to resolve the category_id and handle duplicates gracefully.

INSERT INTO courses (title, description, instructor_id, category, category_id, level, duration_hours, price, currency, directory_name, subscription_level, is_free, is_active, created_at, updated_at)
SELECT 'Hajj Heat-Related Illnesses', 'Heat exhaustion, heatstroke, dehydration, and field response planning for Hajj pilgrims and frontline teams.', 1, 'Mass Gathering Medicine', id, 'advanced', 2, 0.00, 'USD', 'HajjHeatIllnesses', 'free', 1, 1, NOW(), NOW()
FROM categories WHERE slug = 'mass-gathering-medicine'
ON DUPLICATE KEY UPDATE 
    title = VALUES(title),
    description = VALUES(description),
    category = VALUES(category),
    category_id = VALUES(category_id),
    updated_at = NOW();

INSERT INTO courses (title, description, instructor_id, category, category_id, level, duration_hours, price, currency, directory_name, subscription_level, is_free, is_active, created_at, updated_at)
SELECT 'Hajj Cardiovascular Emergencies', 'Pilgrimage-focused recognition and early management of chest pain, heart failure, syncope, and arrhythmia risk during Hajj.', 1, 'Mass Gathering Medicine', id, 'advanced', 2, 0.00, 'USD', 'HajjCardiovascularEmergencies', 'free', 1, 1, NOW(), NOW()
FROM categories WHERE slug = 'mass-gathering-medicine'
ON DUPLICATE KEY UPDATE 
    title = VALUES(title),
    description = VALUES(description),
    category = VALUES(category),
    category_id = VALUES(category_id),
    updated_at = NOW();

INSERT INTO courses (title, description, instructor_id, category, category_id, level, duration_hours, price, currency, directory_name, subscription_level, is_free, is_active, created_at, updated_at)
SELECT 'Hajj Respiratory Infection Control', 'Vaccination, masking, asthma optimization, pneumonia recognition, and respiratory triage for Hajj mass-gathering care.', 1, 'Mass Gathering Medicine', id, 'intermediate', 2, 0.00, 'USD', 'HajjRespiratoryInfectionControl', 'free', 1, 1, NOW(), NOW()
FROM categories WHERE slug = 'mass-gathering-medicine'
ON DUPLICATE KEY UPDATE 
    title = VALUES(title),
    description = VALUES(description),
    category = VALUES(category),
    category_id = VALUES(category_id),
    updated_at = NOW();

INSERT INTO courses (title, description, instructor_id, category, category_id, level, duration_hours, price, currency, directory_name, subscription_level, is_free, is_active, created_at, updated_at)
SELECT 'Hajj Crowd Trauma and First Response', 'First response for falls, sprains, nosebleeds, hypoglycemia, crush risk, and escalation during Hajj movement.', 1, 'Mass Gathering Medicine', id, 'intermediate', 2, 0.00, 'USD', 'HajjCrowdTraumaFirstResponse', 'free', 1, 1, NOW(), NOW()
FROM categories WHERE slug = 'mass-gathering-medicine'
ON DUPLICATE KEY UPDATE 
    title = VALUES(title),
    description = VALUES(description),
    category = VALUES(category),
    category_id = VALUES(category_id),
    updated_at = NOW();
