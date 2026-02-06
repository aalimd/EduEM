-- =====================================================
-- Upgrade Script: Fix Floating Button Colors
-- Update floating course button colors
-- 
-- Run this SQL on your hosting database via phpMyAdmin
-- Run this query in phpMyAdmin on the hosting server
-- =====================================================
-- Update home button - Blue
UPDATE course_floating_buttons
SET background_color = '#3b82f6'
WHERE name = 'home';
-- Update forum button - Purple
UPDATE course_floating_buttons
SET background_color = '#8b5cf6'
WHERE name = 'forum';
-- Update copyright button - Rose
UPDATE course_floating_buttons
SET background_color = '#f43f5e'
WHERE name = 'copyright';
-- Update author button - Orange
UPDATE course_floating_buttons
SET background_color = '#f97316'
WHERE name = 'author';
-- Update complete button - Green (already correct, but ensure)
UPDATE course_floating_buttons
SET background_color = '#10b981'
WHERE name = 'complete';
-- Verify the changes
SELECT id,
    name,
    background_color,
    text_color,
    is_active
FROM course_floating_buttons
ORDER BY display_order;
