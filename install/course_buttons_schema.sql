-- =====================================================
-- Course Floating Buttons System
-- Allows admin to manage course action buttons
-- =====================================================

-- Create the main table for floating buttons
CREATE TABLE IF NOT EXISTS `course_floating_buttons` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL COMMENT 'Button identifier name',
  `title` varchar(255) DEFAULT NULL COMMENT 'Tooltip/title for the button',
  `icon` varchar(50) NOT NULL COMMENT 'Font Awesome icon class (e.g., fa-copyright)',
  `position` enum('bottom-left','bottom-right','top-left','top-right') DEFAULT 'bottom-right',
  `offset_bottom` int(11) DEFAULT 20 COMMENT 'Pixels from bottom',
  `offset_right` int(11) DEFAULT 20 COMMENT 'Pixels from right/left edge',
  `background_color` varchar(20) DEFAULT '#e11d48',
  `text_color` varchar(20) DEFAULT '#ffffff',
  `button_type` enum('modal','link','function') DEFAULT 'modal' COMMENT 'What happens on click',
  `action_content` text DEFAULT NULL COMMENT 'Modal HTML content, URL, or function name',
  `modal_title` varchar(255) DEFAULT NULL COMMENT 'Title for modal popups',
  `display_order` int(11) DEFAULT 0 COMMENT 'Order of buttons (lower = closer to edge)',
  `is_active` tinyint(1) DEFAULT 1,
  `show_on_all_courses` tinyint(1) DEFAULT 1,
  `specific_course_ids` text DEFAULT NULL COMMENT 'JSON array of course IDs if not all',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_name` (`name`),
  KEY `idx_active_order` (`is_active`, `display_order`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- Insert default buttons
-- =====================================================

-- Home button
INSERT IGNORE INTO `course_floating_buttons` 
(`name`, `title`, `icon`, `position`, `offset_bottom`, `background_color`, `button_type`, `action_content`, `display_order`, `is_active`) 
VALUES 
('home', 'Back to Courses', 'fa-home', 'bottom-right', 20, '#e11d48', 'link', '../../student/courses.php', 1, 1);

-- Forum button
INSERT IGNORE INTO `course_floating_buttons` 
(`name`, `title`, `icon`, `position`, `offset_bottom`, `background_color`, `button_type`, `action_content`, `display_order`, `is_active`) 
VALUES 
('forum', 'Course Discussion Forum', 'fa-comments', 'bottom-right', 80, '#e11d48', 'function', 'openCourseForum', 2, 1);

-- Copyright button
INSERT IGNORE INTO `course_floating_buttons` 
(`name`, `title`, `icon`, `position`, `offset_bottom`, `background_color`, `button_type`, `action_content`, `modal_title`, `display_order`, `is_active`) 
VALUES 
('copyright', 'Copyright Information', 'fa-copyright', 'bottom-right', 140, '#e11d48', 'modal', 
'<div class="text-center">
<p class="text-lg font-semibold mb-4">© 2025 Emergency Medicine Education Platform</p>
<p class="mb-3">All content is for educational purposes only and is not intended as medical advice.</p>
<p class="mb-3">Created by <a href="https://x.com/I_am_Doctor" target="_blank" class="text-blue-500 hover:underline">AAliMD</a> 🇸🇦</p>
<p class="text-sm text-gray-500">References and guidelines cited are current as of 2025.</p>
</div>', 
'Copyright & Legal', 3, 1);

-- Author info button (positioned on left)
INSERT IGNORE INTO `course_floating_buttons` 
(`name`, `title`, `icon`, `position`, `offset_bottom`, `offset_right`, `background_color`, `button_type`, `action_content`, `modal_title`, `display_order`, `is_active`) 
VALUES 
('author', 'About the Author', 'fa-user-md', 'bottom-left', 20, 20, '#10b981', 'modal', 
'<div class="text-center">
<div class="text-5xl mb-4">👨‍⚕️</div>
<h3 class="text-xl font-bold mb-2">AAliMD</h3>
<p class="text-gray-600 mb-4">Emergency Medicine Education</p>
<a href="https://x.com/I_am_Doctor" target="_blank" class="inline-flex items-center gap-2 px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition">
<i class="fab fa-twitter"></i> Follow on X
</a>
</div>', 
'About the Author', 1, 1);

-- Complete button (special - uses function)
INSERT IGNORE INTO `course_floating_buttons` 
(`name`, `title`, `icon`, `position`, `offset_bottom`, `background_color`, `text_color`, `button_type`, `action_content`, `display_order`, `is_active`) 
VALUES 
('complete', 'Mark Course as Complete', 'fa-check-circle', 'bottom-right', 200, '#10b981', '#ffffff', 'function', 'handleCourseCompletion', 4, 1);
