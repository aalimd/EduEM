-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 14, 2025 at 08:27 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4
START TRANSACTION;
SET time_zone = "+00:00";
/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */
;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */
;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */
;
/*!40101 SET NAMES utf8mb4 */
;
--
-- Database: `edu_platform_local`
--

-- --------------------------------------------------------
--
-- Table structure for table `audit_logs`
--

DROP TABLE IF EXISTS `audit_logs`;
CREATE TABLE `audit_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `resource_type` varchar(50) NOT NULL,
  `resource_id` int(11) DEFAULT NULL,
  `details` text DEFAULT NULL,
  `old_values` text DEFAULT NULL,
  `new_values` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `severity` enum('info', 'warning', 'error') NOT NULL DEFAULT 'info',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
--
-- Dumping data for table `audit_logs`
--

-- --------------------------------------------------------
--
-- Table structure for table `certificates_issued`
--

DROP TABLE IF EXISTS `certificates_issued`;
CREATE TABLE `certificates_issued` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `certificate_number` varchar(50) NOT NULL,
  `user_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `enrollment_id` int(11) NOT NULL,
  `student_name` varchar(255) NOT NULL,
  `course_title` varchar(255) NOT NULL,
  `course_category` varchar(100) DEFAULT NULL,
  `course_level` varchar(50) DEFAULT NULL,
  `completion_date` date NOT NULL,
  `issue_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `pdf_path` varchar(255) DEFAULT NULL,
  `verification_code` varchar(100) NOT NULL,
  `is_valid` tinyint(1) DEFAULT 1,
  `download_count` int(11) DEFAULT 0,
  `last_downloaded` timestamp NULL DEFAULT NULL,
  `emailed_count` int(11) DEFAULT 0,
  `last_emailed` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
--
-- Dumping data for table `certificates_issued`
--

-- --------------------------------------------------------
--
-- Table structure for table `certificate_settings`
--

DROP TABLE IF EXISTS `certificate_settings`;
CREATE TABLE `certificate_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `primary_color` varchar(7) DEFAULT '#1e40af',
  `secondary_color` varchar(7) DEFAULT '#3b82f6',
  `accent_color` varchar(7) DEFAULT '#60a5fa',
  `background_color` varchar(7) DEFAULT '#ffffff',
  `text_color` varchar(7) DEFAULT '#374151',
  `logo_path` varchar(255) DEFAULT NULL,
  `watermark_path` varchar(255) DEFAULT NULL,
  `background_pattern` varchar(50) DEFAULT 'none',
  `title_font` varchar(100) DEFAULT 'Playfair Display',
  `body_font` varchar(100) DEFAULT 'Inter',
  `title_size` int(11) DEFAULT 48,
  `body_size` int(11) DEFAULT 18,
  `certificate_title` varchar(255) DEFAULT 'Certificate of Completion',
  `certificate_subtitle` varchar(255) DEFAULT 'Awarded for Successful Course Completion',
  `body_text` text DEFAULT 'has successfully completed the course requirements and demonstrated proficiency in',
  `footer_text` varchar(255) DEFAULT 'Through dedication, perseverance, and commitment to excellence in medical education.',
  `organization_name` varchar(255) DEFAULT 'EM Edu Platform',
  `border_style` varchar(50) DEFAULT 'solid',
  `border_width` int(11) DEFAULT 0,
  `border_color` varchar(7) DEFAULT '#1e40af',
  `padding` int(11) DEFAULT 40,
  `show_qr_code` tinyint(1) DEFAULT 1,
  `show_certificate_number` tinyint(1) DEFAULT 1,
  `show_completion_date` tinyint(1) DEFAULT 1,
  `show_course_details` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
--
-- Dumping data for table `certificate_settings`
--

INSERT INTO `certificate_settings` (
    `id`,
    `primary_color`,
    `secondary_color`,
    `accent_color`,
    `background_color`,
    `text_color`,
    `logo_path`,
    `watermark_path`,
    `background_pattern`,
    `title_font`,
    `body_font`,
    `title_size`,
    `body_size`,
    `certificate_title`,
    `certificate_subtitle`,
    `body_text`,
    `footer_text`,
    `organization_name`,
    `border_style`,
    `border_width`,
    `border_color`,
    `padding`,
    `show_qr_code`,
    `show_certificate_number`,
    `show_completion_date`,
    `show_course_details`,
    `created_at`,
    `updated_at`
  )
VALUES (
    1,
    '#1e40af',
    '#3b82f6',
    '#60a5fa',
    '#ffffff',
    '#374151',
    NULL,
    NULL,
    'none',
    'Playfair Display',
    'Inter',
    48,
    18,
    'Certificate of Completion',
    'Awarded for Successful Course Completion',
    'has successfully completed the course requirements and demonstrated proficiency in',
    'Through dedication, perseverance, and commitment to excellence in medical education.',
    'EM Edu Platform',
    'solid',
    0,
    '#1e40af',
    40,
    1,
    1,
    1,
    1,
    '2025-11-22 22:49:30',
    '2025-11-22 22:49:30'
  );
-- --------------------------------------------------------
--
-- Table structure for table `certificate_signatures`
--

DROP TABLE IF EXISTS `certificate_signatures`;
CREATE TABLE `certificate_signatures` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `name` varchar(255) NOT NULL,
  `title` varchar(255) NOT NULL,
  `signature_image` varchar(255) DEFAULT NULL,
  `signature_text` text DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `sort_order` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- --------------------------------------------------------
--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `icon` varchar(50) DEFAULT 'fa-folder',
  `color` varchar(20) DEFAULT '#3B82F6',
  `is_active` tinyint(1) DEFAULT 1,
  `display_order` int(11) DEFAULT 0,
  `parent_id` int(11) DEFAULT NULL,
  `courses_count` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  UNIQUE KEY `unique_name` (`name`),
  UNIQUE KEY `unique_slug` (`slug`),
  KEY `idx_active` (`is_active`),
  KEY `idx_order` (`display_order`),
  KEY `idx_parent` (`parent_id`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (
    `id`,
    `name`,
    `slug`,
    `description`,
    `icon`,
    `color`,
    `is_active`,
    `display_order`
  )
VALUES (
    1,
    'Emergency Medicine',
    'emergency-medicine',
    'Emergency and acute care courses',
    'fa-ambulance',
    '#EF4444',
    1,
    1
  ),
  (
    2,
    'Cardiology',
    'cardiology',
    'Heart and cardiovascular system courses',
    'fa-heartbeat',
    '#EC4899',
    1,
    2
  ),
  (
    3,
    'Neurology',
    'neurology',
    'Brain and nervous system courses',
    'fa-brain',
    '#8B5CF6',
    1,
    3
  ),
  (
    4,
    'Pediatrics',
    'pediatrics',
    'Child health and pediatric care courses',
    'fa-baby',
    '#10B981',
    1,
    4
  ),
  (
    5,
    'Pharmacology',
    'pharmacology',
    'Drug and medication courses',
    'fa-pills',
    '#F59E0B',
    1,
    5
  ),
  (
    6,
    'General Medicine',
    'general-medicine',
    'General medical topics and courses',
    'fa-stethoscope',
    '#3B82F6',
    1,
    6
  ),
  (
    7,
    'Templates',
    'templates',
    'Template courses for development',
    'fa-file-alt',
    '#6B7280',
    1,
    7
  );
-- --------------------------------------------------------
--
-- Table structure for table `courses`
--

DROP TABLE IF EXISTS `courses`;
CREATE TABLE `courses` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `instructor_id` int(11) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `level` enum('beginner', 'intermediate', 'advanced') NOT NULL DEFAULT 'beginner',
  `duration_hours` int(11) DEFAULT NULL,
  `price` decimal(10, 2) DEFAULT 0.00,
  `currency` varchar(3) DEFAULT 'USD',
  `directory_name` varchar(100) DEFAULT NULL,
  `subscription_level` enum('free', 'premium', 'vip', 'all') NOT NULL DEFAULT 'free',
  `is_free` tinyint(1) NOT NULL DEFAULT 1,
  `course_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
--
-- Dumping data for table `courses`
--

-- --------------------------------------------------------
--
-- Table structure for table `course_files`
--

DROP TABLE IF EXISTS `course_files`;
CREATE TABLE `course_files` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `course_id` int(11) NOT NULL,
  `filename` varchar(255) NOT NULL,
  `original_name` varchar(255) NOT NULL,
  `file_path` varchar(500) NOT NULL,
  `external_url` varchar(1000) DEFAULT NULL,
  `file_size` int(11) NOT NULL,
  `mime_type` varchar(100) NOT NULL,
  `file_type` enum('uploaded', 'external_link') NOT NULL DEFAULT 'uploaded',
  `uploaded_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
--
-- Dumping data for table `course_files`
--

-- --------------------------------------------------------
--
-- Table structure for table `course_permissions`
--

DROP TABLE IF EXISTS `course_permissions`;
CREATE TABLE `course_permissions` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `course_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `permission_level` enum('view', 'edit', 'admin') NOT NULL DEFAULT 'view',
  `granted_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- --------------------------------------------------------
--
-- Table structure for table `course_subscription_permissions`
--

DROP TABLE IF EXISTS `course_subscription_permissions`;
CREATE TABLE `course_subscription_permissions` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `plan_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `access_type` enum('inherit','allow','deny') NOT NULL DEFAULT 'inherit',
  `permission_level` enum('read','write','full') NOT NULL DEFAULT 'read',
  `permission_type` enum('access','download','certificate') NOT NULL DEFAULT 'access',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  UNIQUE KEY `plan_course_perm_unique` (`plan_id`,`course_id`,`permission_type`),
  KEY `plan_id` (`plan_id`),
  KEY `course_id` (`course_id`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
--
-- Dumping data for table `course_subscription_permissions`
--

-- --------------------------------------------------------
--
-- Table structure for table `course_floating_buttons`
--

DROP TABLE IF EXISTS `course_floating_buttons`;
CREATE TABLE `course_floating_buttons` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `name` varchar(50) NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `icon` varchar(50) NOT NULL DEFAULT 'fa-circle',
  `position` enum(
    'top-left',
    'top-right',
    'bottom-left',
    'bottom-right'
  ) NOT NULL DEFAULT 'bottom-right',
  `offset_bottom` int(11) NOT NULL DEFAULT 20,
  `offset_right` int(11) NOT NULL DEFAULT 20,
  `background_color` varchar(20) NOT NULL DEFAULT '#e11d48',
  `text_color` varchar(20) NOT NULL DEFAULT '#ffffff',
  `button_type` enum('modal', 'link', 'function') NOT NULL DEFAULT 'modal',
  `action_content` text DEFAULT NULL COMMENT 'HTML for modal, URL for link, function name for JS',
  `modal_title` varchar(255) DEFAULT NULL,
  `display_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `show_on_all_courses` tinyint(1) NOT NULL DEFAULT 1,
  `specific_course_ids` text DEFAULT NULL COMMENT 'JSON array of course IDs if not showing on all',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  UNIQUE KEY `uniq_name` (`name`),
  KEY `idx_active_order` (`is_active`, `display_order`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
--
-- Default floating buttons
--

INSERT INTO `course_floating_buttons` (
    `id`,
    `name`,
    `title`,
    `icon`,
    `position`,
    `offset_bottom`,
    `offset_right`,
    `background_color`,
    `text_color`,
    `button_type`,
    `action_content`,
    `modal_title`,
    `display_order`,
    `is_active`,
    `show_on_all_courses`
  )
VALUES (
    1,
    'home',
    'Back to Courses',
    'fa-home',
    'bottom-right',
    20,
    20,
    '#3b82f6',
    '#ffffff',
    'link',
    '../../student/courses.php',
    NULL,
    1,
    1,
    1
  ),
  (
    2,
    'forum',
    'Course Discussion Forum',
    'fa-comments',
    'bottom-right',
    80,
    20,
    '#8b5cf6',
    '#ffffff',
    'function',
    'openCourseForum',
    NULL,
    2,
    1,
    1
  ),
  (
    3,
    'copyright',
    'Copyright Information',
    'fa-copyright',
    'bottom-right',
    140,
    20,
    '#f43f5e',
    '#ffffff',
    'modal',
    '<div class=\"text-center\">\n<p class=\"text-lg font-semibold mb-4\">© 2025 Emergency Medicine Education Platform</p>\n<p class=\"mb-3\">All content is for educational purposes only and is not intended as medical advice.</p>\n<p class=\"mb-3\">Created by <a href=\"https://x.com/I_am_Doctor\" target=\"_blank\" class=\"text-blue-500 hover:underline\">AAliMD</a> 🇸🇦</p>\n<p class=\"text-sm text-gray-500\">References and guidelines cited are current as of 2025.</p>\n</div>',
    'Copyright & Legal',
    3,
    1,
    1
  ),
  (
    4,
    'author',
    'About the Author',
    'fa-user-md',
    'bottom-left',
    20,
    20,
    '#f97316',
    '#ffffff',
    'modal',
    '<div class=\"text-center\">\n<div class=\"text-5xl mb-4\">👨‍⚕️</div>\n<h3 class=\"text-xl font-bold mb-2\">AAliMD</h3>\n<p class=\"text-gray-600 mb-4\">Emergency Medicine Education</p>\n<a href=\"https://x.com/I_am_Doctor\" target=\"_blank\" class=\"inline-flex items-center gap-2 px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition\">\n<i class=\"fab fa-twitter\"></i> Follow on X\n</a>\n</div>',
    'About the Author',
    1,
    1,
    1
  ),
  (
    5,
    'complete',
    'Mark Course as Complete',
    'fa-check-circle',
    'bottom-right',
    200,
    20,
    '#10b981',
    '#ffffff',
    'function',
    'handleCourseCompletion',
    NULL,
    4,
    1,
    1
  );
-- --------------------------------------------------------
--
-- Table structure for table `cron_jobs`
--

DROP TABLE IF EXISTS `cron_jobs`;
CREATE TABLE `cron_jobs` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `name` varchar(255) NOT NULL,
  `command` text NOT NULL,
  `schedule` varchar(100) NOT NULL COMMENT 'Cron schedule format: minute hour day month weekday',
  `description` text DEFAULT NULL,
  `enabled` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- --------------------------------------------------------
--
-- Table structure for table `cron_job_logs`
--

DROP TABLE IF EXISTS `cron_job_logs`;
CREATE TABLE `cron_job_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `job_id` int(11) NOT NULL,
  `status` enum('started', 'completed', 'failed') NOT NULL,
  `message` text DEFAULT NULL,
  `log_file` varchar(500) DEFAULT NULL,
  `executed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- --------------------------------------------------------
--
-- Table structure for table `email_templates`
--

DROP TABLE IF EXISTS `email_templates`;
CREATE TABLE `email_templates` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `template_key` varchar(100) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `body` text NOT NULL,
  `variables` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
--
-- Dumping data for table `email_templates`
--

INSERT INTO `email_templates` (
    `id`,
    `template_key`,
    `subject`,
    `body`,
    `variables`,
    `created_at`,
    `updated_at`
  )
VALUES (
    1,
    'email_verification',
    'Verify Your Email - EM Edu Platform',
    'Hello {first_name},\r\n\r\nWelcome to EM Edu Platform! Please verify your email address by entering this code:\r\n\r\nVerification Code: {verification_code}\r\n\r\nThis code will expire in {expiry_hours} hours.\r\n\r\nIf you did not create an account, please ignore this email.\r\n\r\nBest regards,\r\nEM Edu Platform Team',
    '[\"first_name\", \"verification_code\", \"expiry_hours\"]',
    '2025-09-23 21:58:32',
    '2025-09-23 21:58:32'
  ),
  (
    2,
    'admin_approval_notification',
    'New User Registration Requires Approval',
    'Hello Admin,\r\n\r\nA new user has registered and completed email verification:\r\n\r\nName: {first_name} {last_name}\r\nEmail: {email}\r\nRegistration Date: {registration_date}\r\n\r\nPlease review and approve the account in the admin panel.\r\n\r\nBest regards,\r\nEM Edu Platform',
    '[\"first_name\", \"last_name\", \"email\", \"registration_date\"]',
    '2025-09-23 21:58:32',
    '2025-09-23 21:58:32'
  ),
  (
    3,
    'account_approved',
    'Your Account Has Been Approved',
    'Hello {first_name},\r\n\r\nCongratulations! Your account has been approved and is now active.\r\n\r\nYou can now log in and start using EM Edu Platform.\r\n\r\nBest regards,\r\nEM Edu Platform Team',
    '[\"first_name\"]',
    '2025-09-23 21:58:32',
    '2025-09-23 21:58:32'
  ),
  (
    4,
    'account_rejected',
    'Account Activation Update',
    'Hello {first_name},\r\n\r\nWe regret to inform you that your account activation request has been reviewed.\r\n\r\nIf you have any questions, please contact our support team.\r\n\r\nBest regards,\r\nEM Edu Platform Team',
    '[\"first_name\"]',
    '2025-09-23 21:58:32',
    '2025-09-23 21:58:32'
  );
-- --------------------------------------------------------
--
-- Table structure for table `enrollments`
--

DROP TABLE IF EXISTS `enrollments`;
CREATE TABLE `enrollments` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `student_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `enrollment_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `completion_status` enum('not_started', 'in_progress', 'completed') NOT NULL DEFAULT 'not_started',
  `progress_percentage` int(11) NOT NULL DEFAULT 0,
  `completion_date` timestamp NULL DEFAULT NULL,
  `certificate_issued` tinyint(1) NOT NULL DEFAULT 0,
  `last_accessed` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
--
-- Dumping data for table `enrollments`
--

-- --------------------------------------------------------
--
-- Table structure for table `forum_posts`
--

DROP TABLE IF EXISTS `forum_posts`;
CREATE TABLE `forum_posts` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `course_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `is_pinned` tinyint(1) NOT NULL DEFAULT 0,
  `is_locked` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
--
-- Dumping data for table `forum_posts`
--

-- --------------------------------------------------------
--
-- Table structure for table `forum_replies`
--

DROP TABLE IF EXISTS `forum_replies`;
CREATE TABLE `forum_replies` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `post_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `content` text NOT NULL,
  `parent_reply_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
--
-- Dumping data for table `forum_replies`
--

-- --------------------------------------------------------
--
-- Table structure for table `gdpr_requests`
--

DROP TABLE IF EXISTS `gdpr_requests`;
CREATE TABLE `gdpr_requests` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `user_id` int(11) NOT NULL,
  `request_type` enum('export', 'deletion') NOT NULL,
  `status` enum('pending', 'processing', 'completed', 'rejected') NOT NULL DEFAULT 'pending',
  `file_path` varchar(500) DEFAULT NULL,
  `processed_by` int(11) DEFAULT NULL,
  `processed_at` datetime DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- --------------------------------------------------------
--
-- Table structure for table `mentor_assignments`
--

DROP TABLE IF EXISTS `mentor_assignments`;
CREATE TABLE `mentor_assignments` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `mentor_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `course_id` int(11) DEFAULT NULL,
  `assignment_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('active', 'completed', 'inactive') NOT NULL DEFAULT 'active',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- --------------------------------------------------------
--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
CREATE TABLE `notifications` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `type` enum('info', 'success', 'warning', 'error') NOT NULL DEFAULT 'info',
  `priority` enum('low', 'normal', 'high') NOT NULL DEFAULT 'normal',
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `read_at` datetime DEFAULT NULL,
  `expires_at` datetime DEFAULT NULL,
  `action_url` varchar(500) DEFAULT NULL,
  `action_text` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
--
-- Dumping data for table `notifications`
--

-- --------------------------------------------------------
--
-- Table structure for table `password_resets`
--

DROP TABLE IF EXISTS `password_resets`;
CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `user_id` int(11) NOT NULL,
  `token` varchar(255) NOT NULL,
  `expires_at` datetime NOT NULL,
  `used` tinyint(1) NOT NULL DEFAULT 0,
  `used_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- --------------------------------------------------------
--
-- Table structure for table `payment_methods`
--

DROP TABLE IF EXISTS `payment_methods`;
CREATE TABLE `payment_methods` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `provider` enum(
    'stripe',
    'paypal',
    'bank_transfer',
    'cash',
    'other'
  ) NOT NULL DEFAULT 'other',
  `provider_config` text DEFAULT NULL COMMENT 'JSON configuration for payment provider',
  `currency` varchar(3) NOT NULL DEFAULT 'USD',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `processing_fee` decimal(5, 2) NOT NULL DEFAULT 0.00,
  `min_amount` decimal(10, 2) NOT NULL DEFAULT 0.00,
  `max_amount` decimal(10, 2) NOT NULL DEFAULT 999999.99,
  `test_mode` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
--
-- Dumping data for table `payment_methods`
--

INSERT INTO `payment_methods` (
    `id`,
    `name`,
    `description`,
    `provider`,
    `provider_config`,
    `currency`,
    `is_active`,
    `sort_order`,
    `processing_fee`,
    `min_amount`,
    `max_amount`,
    `test_mode`,
    `created_at`,
    `updated_at`
  )
VALUES (
    1,
    'Credit Card',
    'Pay securely with Visa, MasterCard, or American Express',
    'stripe',
    '',
    'USD',
    1,
    1,
    2.90,
    1.00,
    10000.00,
    0,
    '2025-09-23 21:58:32',
    '2025-10-27 18:46:44'
  ),
  (
    2,
    'PayPal',
    'Fast and secure payment through PayPal',
    'paypal',
    '',
    'USD',
    1,
    2,
    2.90,
    1.00,
    10000.00,
    0,
    '2025-09-23 21:58:32',
    '2025-10-27 18:46:52'
  ),
  (
    3,
    'Bank Transfer',
    'Direct bank transfer for larger payments',
    'bank_transfer',
    '',
    'USD',
    1,
    3,
    0.00,
    50.00,
    50000.00,
    0,
    '2025-09-23 21:58:32',
    '2025-10-27 18:46:59'
  );
-- --------------------------------------------------------
--
-- Table structure for table `payment_transactions`
--

DROP TABLE IF EXISTS `payment_transactions`;
CREATE TABLE `payment_transactions` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `user_id` int(11) NOT NULL,
  `subscription_id` int(11) DEFAULT NULL,
  `payment_method_id` int(11) NOT NULL,
  `transaction_id` varchar(255) DEFAULT NULL COMMENT 'External transaction ID',
  `amount` decimal(10, 2) NOT NULL,
  `currency` varchar(3) NOT NULL DEFAULT 'USD',
  `status` enum(
    'pending',
    'processing',
    'completed',
    'failed',
    'cancelled',
    'refunded'
  ) NOT NULL DEFAULT 'pending',
  `description` varchar(255) DEFAULT NULL COMMENT 'Transaction description',
  `payment_data` text DEFAULT NULL COMMENT 'JSON payment details',
  `processed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
--
-- Dumping data for table `payment_transactions`
--

-- --------------------------------------------------------
--
-- Table structure for table `plan_features`
--

DROP TABLE IF EXISTS `plan_features`;
CREATE TABLE `plan_features` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `plan_id` int(11) NOT NULL,
  `feature_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- --------------------------------------------------------
--
-- Table structure for table `progress`
--

DROP TABLE IF EXISTS `progress`;
CREATE TABLE `progress` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `enrollment_id` int(11) DEFAULT NULL,
  `student_id` int(11) DEFAULT NULL,
  `course_id` int(11) DEFAULT NULL,
  `lesson_id` varchar(100) DEFAULT NULL,
  `lesson_title` varchar(255) DEFAULT NULL,
  `status` enum('not_started', 'in_progress', 'completed') NOT NULL DEFAULT 'not_started',
  `completed` tinyint(1) NOT NULL DEFAULT 0,
  `time_spent_minutes` int(11) NOT NULL DEFAULT 0,
  `completion_date` timestamp NULL DEFAULT NULL,
  `last_accessed` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
--
-- Dumping data for table `progress`
--

-- --------------------------------------------------------
--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `user_id` int(11) NOT NULL,
  `session_token` varchar(255) NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `login_time` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_activity` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- --------------------------------------------------------
--
-- Table structure for table `subscription_faqs`
--

DROP TABLE IF EXISTS `subscription_faqs`;
CREATE TABLE `subscription_faqs` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `question` text NOT NULL,
  `question_ar` text DEFAULT NULL,
  `answer` text NOT NULL,
  `answer_ar` text DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
--
-- Dumping data for table `subscription_faqs`
--

INSERT INTO `subscription_faqs` (
    `id`,
    `question`,
    `question_ar`,
    `answer`,
    `answer_ar`,
    `sort_order`,
    `is_active`,
    `created_at`,
    `updated_at`
  )
VALUES (
    1,
    'How do I subscribe to a plan?',
    'How do I subscribe to a plan?',
    'Simply choose your preferred plan and click the \"Subscribe Now\" button. You will be guided through the payment process.',
    'Simply choose your preferred plan and click the \"Subscribe Now\" button. You will be guided through the payment process.',
    1,
    1,
    '2025-09-23 21:58:32',
    '2025-09-23 21:58:32'
  ),
  (
    2,
    'Can I change my subscription plan?',
    'Can I change my subscription plan?',
    'Yes, you can upgrade or downgrade your plan at any time. Changes will be reflected in your next billing cycle.',
    'Yes, you can upgrade or downgrade your plan at any time. Changes will be reflected in your next billing cycle.',
    2,
    1,
    '2025-09-23 21:58:32',
    '2025-09-23 21:58:32'
  ),
  (
    3,
    'What payment methods do you accept?',
    'What payment methods do you accept?',
    'We accept credit cards, PayPal, and bank transfers depending on your location.',
    'We accept credit cards, PayPal, and bank transfers depending on your location.',
    3,
    1,
    '2025-09-23 21:58:32',
    '2025-09-23 21:58:32'
  ),
  (
    4,
    'Can I cancel my subscription anytime?',
    'Can I cancel my subscription anytime?',
    'Yes, you can cancel your subscription at any time. You will continue to have access until the end of your current billing period.',
    'Yes, you can cancel your subscription at any time. You will continue to have access until the end of your current billing period.',
    4,
    1,
    '2025-09-23 21:58:32',
    '2025-09-23 21:58:32'
  ),
  (
    5,
    'Do you offer refunds?',
    'Do you offer refunds?',
    'We offer refunds within 30 days of purchase if you are not satisfied with our courses.',
    'We offer refunds within 30 days of purchase if you are not satisfied with our courses.',
    5,
    1,
    '2025-09-23 21:58:32',
    '2025-09-23 21:58:32'
  );
-- --------------------------------------------------------
--
-- Table structure for table `subscription_features`
--

DROP TABLE IF EXISTS `subscription_features`;
CREATE TABLE `subscription_features` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `title` varchar(255) NOT NULL,
  `title_ar` varchar(255) DEFAULT NULL,
  `description` text NOT NULL,
  `description_ar` text DEFAULT NULL,
  `icon` varchar(50) NOT NULL DEFAULT 'fas fa-star',
  `icon_color` varchar(20) NOT NULL DEFAULT 'blue',
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
--
-- Dumping data for table `subscription_features`
--

INSERT INTO `subscription_features` (
    `id`,
    `title`,
    `title_ar`,
    `description`,
    `description_ar`,
    `icon`,
    `icon_color`,
    `sort_order`,
    `is_active`,
    `created_at`,
    `updated_at`
  )
VALUES (
    1,
    'Premium Courses',
    'Premium Courses',
    'Access to advanced medical courses and specializations',
    'Access to advanced medical courses and specializations',
    'fas fa-book',
    'blue',
    1,
    1,
    '2025-09-23 21:58:32',
    '2025-09-23 21:58:32'
  ),
  (
    2,
    'Certificates',
    'Certificates',
    'Downloadable completion certificates for your records',
    'Downloadable completion certificates for your records',
    'fas fa-certificate',
    'green',
    2,
    1,
    '2025-09-23 21:58:32',
    '2025-09-23 21:58:32'
  ),
  (
    3,
    'Priority Support',
    'Priority Support',
    'Get help faster with priority customer support',
    'Get help faster with priority customer support',
    'fas fa-headset',
    'purple',
    3,
    1,
    '2025-09-23 21:58:32',
    '2025-09-23 21:58:32'
  ),
  (
    4,
    'Mobile Access',
    'Mobile Access',
    'Learn on any device with our mobile-friendly platform',
    'Learn on any device with our mobile-friendly platform',
    'fas fa-mobile-alt',
    'indigo',
    4,
    1,
    '2025-09-23 21:58:32',
    '2025-09-23 21:58:32'
  ),
  (
    5,
    'Offline Access',
    'Offline Access',
    'Download courses for offline viewing',
    'Download courses for offline viewing',
    'fas fa-download',
    'yellow',
    5,
    1,
    '2025-09-23 21:58:32',
    '2025-09-23 21:58:32'
  );
-- --------------------------------------------------------
--
-- Table structure for table `subscription_plans`
--

DROP TABLE IF EXISTS `subscription_plans`;
CREATE TABLE `subscription_plans` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `name` varchar(100) NOT NULL,
  `name_ar` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `description_ar` text DEFAULT NULL,
  `price` decimal(10, 2) NOT NULL,
  `currency` varchar(3) NOT NULL DEFAULT 'USD',
  `duration_days` int(11) NOT NULL,
  `level` enum('free', 'basic', 'premium', 'vip', 'enterprise') NOT NULL DEFAULT 'basic',
  `max_courses` int(11) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
--
-- Dumping data for table `subscription_plans`
--

INSERT INTO `subscription_plans` (
    `id`,
    `name`,
    `name_ar`,
    `description`,
    `description_ar`,
    `price`,
    `currency`,
    `duration_days`,
    `level`,
    `sort_order`,
    `is_active`,
    `created_at`,
    `updated_at`
  )
VALUES (
    1,
    'Free Access',
    'Free Access',
    'Basic access to all courses',
    'Basic access to all courses',
    0.00,
    'USD',
    365,
    'free',
    1,
    1,
    '2025-09-23 21:58:32',
    '2025-09-23 21:58:32'
  ),
  (
    2,
    'Premium Access',
    'Premium Access',
    'Full access to all courses and features',
    'Full access to all courses and features',
    99.00,
    'USD',
    365,
    'premium',
    2,
    1,
    '2025-09-23 21:58:32',
    '2025-09-23 21:58:32'
  );
-- --------------------------------------------------------
--
-- Table structure for table `system_settings`
--

DROP TABLE IF EXISTS `system_settings`;
CREATE TABLE `system_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `setting_description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
--
-- Dumping data for table `system_settings`
--

INSERT INTO `system_settings` (
    `id`,
    `setting_key`,
    `setting_value`,
    `setting_description`,
    `created_at`,
    `updated_at`
  )
VALUES (
    1,
    'activation_system_enabled',
    'true',
    'Master switch for user activation system',
    '2025-09-23 21:58:32',
    '2025-09-27 05:49:25'
  ),
  (
    2,
    'email_verification_enabled',
    'true',
    'Require email verification for new users',
    '2025-09-23 21:58:32',
    '2025-09-27 05:49:25'
  ),
  (
    3,
    'admin_activation_enabled',
    'true',
    'Require admin approval for new users',
    '2025-09-23 21:58:32',
    '2025-09-27 05:49:25'
  ),
  (
    4,
    'auto_activation_enabled',
    'false',
    'Automatically activate new users (overrides other settings)',
    '2025-09-23 21:58:32',
    '2025-09-27 05:49:25'
  ),
  (
    5,
    'site_name',
    'EM Edu Platform',
    'Website name',
    '2025-09-23 21:58:32',
    '2025-12-03 22:11:32'
  ),
  (
    6,
    'site_description',
    'Educational Emergency Medicine Platform',
    'Website description',
    '2025-09-23 21:58:32',
    '2025-12-03 22:11:32'
  ),
  (
    7,
    'from_email',
    'support@ia3.io',
    'Default from email address',
    '2025-09-23 21:58:32',
    '2025-09-24 02:45:48'
  ),
  (
    8,
    'from_name',
    'EM Edu Platform',
    'Default from name',
    '2025-09-23 21:58:32',
    '2025-09-24 02:45:48'
  ),
  (
    9,
    'currency',
    'USD',
    'Default currency',
    '2025-09-23 21:58:32',
    '2025-09-23 21:59:06'
  ),
  (
    10,
    'price_update_mode',
    'manual',
    'How prices are updated',
    '2025-09-23 21:58:32',
    '2025-09-23 21:59:06'
  ),
  (
    11,
    'smtp_server',
    'smtp.zeptomail.com',
    'SMTP server for Hostinger',
    '2025-09-23 21:58:32',
    '2025-09-23 21:58:32'
  ),
  (
    12,
    'smtp_username',
    'emailapikey',
    'SMTP username',
    '2025-09-23 21:58:32',
    '2025-09-23 21:58:32'
  ),
  (
    13,
    'smtp_password',
    'wSsVR60krhD3DakszzOpc71qnlpWAginFRkoi1rw7n+uSvrC88dvnkWYVw71SvYXGGVqQjob8rspkUsCgDtf3twlzVxWCCiF9mqRe1U4J3x17qnvhDzIXG5flBKOJYwLzwlun2hpEsAr+g==',
    'SMTP password (configure in admin panel)',
    '2025-09-23 21:58:32',
    '2025-09-23 21:58:32'
  ),
  (
    14,
    'smtp_port',
    '587',
    'SMTP port',
    '2025-09-23 21:58:32',
    '2025-09-23 21:58:32'
  ),
  (
    15,
    'smtp_encryption',
    'tls',
    'SMTP encryption',
    '2025-09-23 21:58:32',
    '2025-09-23 21:58:32'
  ),
  (
    16,
    'subscription_system_enabled',
    'true',
    'Enable subscription system',
    '2025-09-23 21:58:32',
    '2025-12-03 22:11:32'
  ),
  (
    17,
    'default_subscription_plan',
    '1',
    NULL,
    '2025-09-23 22:59:42',
    '2025-12-03 22:11:32'
  ),
  (
    18,
    'subscription_required_for_registration',
    'false',
    NULL,
    '2025-09-23 22:59:42',
    '2025-12-03 22:11:32'
  ),
  (
    19,
    'email_verification_expiry_hours',
    '24',
    NULL,
    '2025-09-24 02:45:48',
    '2025-09-24 02:45:48'
  ),
  (
    26,
    'mail_host',
    'smtp.zeptomail.com',
    'Auto-initialized setting for mail_host',
    '2025-09-26 21:19:09',
    '2025-09-26 21:19:09'
  ),
  (
    27,
    'mail_port',
    '587',
    'Auto-initialized setting for mail_port',
    '2025-09-26 21:19:09',
    '2025-09-26 21:19:09'
  ),
  (
    28,
    'mail_username',
    'emailapikey',
    'Auto-initialized setting for mail_username',
    '2025-09-26 21:19:09',
    '2025-09-26 21:19:09'
  ),
  (
    29,
    'mail_password',
    'wSsVR60krhD3DakszzOpc71qnlpWAginFRkoi1rw7n+uSvrC88dvnkWYVw71SvYXGGVqQjob8rspkUsCgDtf3twlzVxWCCiF9mqRe1U4J3x17qnvhDzIXG5flBKOJYwLzwlun2hpEsAr+g==',
    'Auto-initialized setting for mail_password',
    '2025-09-26 21:19:09',
    '2025-09-26 21:19:09'
  ),
  (
    30,
    'mail_encryption',
    'tls',
    'Auto-initialized setting for mail_encryption',
    '2025-09-26 21:19:09',
    '2025-09-26 21:19:09'
  ),
  (
    35,
    'admin_email',
    'apps@aamd.sa',
    NULL,
    '2025-11-12 20:49:09',
    '2025-12-03 22:11:32'
  ),
  (
    36,
    'support_email',
    'apps@aamd.sa',
    NULL,
    '2025-11-12 20:49:09',
    '2025-12-03 22:11:32'
  ),
  (
    37,
    'max_upload_size',
    '10',
    NULL,
    '2025-11-12 20:49:09',
    '2025-12-03 22:11:32'
  ),
  (
    38,
    'session_timeout',
    '3600',
    NULL,
    '2025-11-12 20:49:09',
    '2025-12-03 22:11:32'
  ),
  (
    39,
    'maintenance_mode',
    '0',
    NULL,
    '2025-11-12 20:49:09',
    '2025-12-03 22:11:32'
  ),
  (
    40,
    'allow_registration',
    '0',
    NULL,
    '2025-11-12 20:49:09',
    '2025-12-03 22:11:32'
  ),
  (
    41,
    'email_verification_required',
    '1',
    NULL,
    '2025-11-12 20:49:09',
    '2025-12-03 22:11:32'
  ),
  (
    42,
    'default_course_access',
    'enrolled',
    NULL,
    '2025-11-12 20:49:09',
    '2025-12-03 22:11:32'
  ),
  (
    43,
    'backup_frequency',
    'daily',
    NULL,
    '2025-11-12 20:49:09',
    '2025-12-03 22:11:32'
  ),
  (
    44,
    'log_retention_days',
    '90',
    NULL,
    '2025-11-12 20:49:09',
    '2025-12-03 22:11:32'
  ),
  (
    45,
    'currency_display_mode',
    'system',
    'Currency display mode for clients',
    '2026-01-25 00:00:00',
    '2026-01-25 00:00:00'
  );
-- --------------------------------------------------------
--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `role` enum(
    'student',
    'mentor',
    'supervisor',
    'instructor',
    'admin'
  ) NOT NULL DEFAULT 'student',
  `subscription_status` enum(
    'none',
    'active',
    'expired',
    'cancelled',
    'pending'
  ) NOT NULL DEFAULT 'none',
  `current_plan_id` int(11) DEFAULT NULL,
  `subscription_end_date` timestamp NULL DEFAULT NULL,
  `email_verified` tinyint(1) NOT NULL DEFAULT 0,
  `admin_approved` tinyint(1) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 0,
  `can_change_email` tinyint(1) NOT NULL DEFAULT 1,
  `can_change_password` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_login` timestamp NULL DEFAULT NULL,
  `login_count` int(11) DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
--
-- Dumping data for table `users`
--

-- --------------------------------------------------------
--
-- Table structure for table `user_activation_logs`
--

DROP TABLE IF EXISTS `user_activation_logs`;
CREATE TABLE `user_activation_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `user_id` int(11) NOT NULL,
  `action` varchar(50) NOT NULL,
  `performed_by` int(11) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
--
-- Dumping data for table `user_activation_logs`
--

-- --------------------------------------------------------
--
-- Table structure for table `user_subscriptions`
--

DROP TABLE IF EXISTS `user_subscriptions`;
CREATE TABLE `user_subscriptions` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `user_id` int(11) NOT NULL,
  `plan_id` int(11) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `status` enum('active', 'expired', 'cancelled', 'pending') NOT NULL DEFAULT 'active',
  `payment_status` enum('pending', 'paid', 'completed', 'failed', 'refunded') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

DROP TABLE IF EXISTS `pending_registrations`;
CREATE TABLE `pending_registrations` (
  `id` int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `plan_id` int(11) DEFAULT NULL,
  `verification_code` varchar(10) NOT NULL,
  `verification_expires_at` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  UNIQUE KEY `pending_registrations_username` (`username`),
  UNIQUE KEY `pending_registrations_email` (`email`),
  KEY `pending_registrations_plan` (`plan_id`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
--
-- Dumping data for table `user_subscriptions`
--

--
-- Indexes for dumped tables
--

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
ADD KEY `user_id` (`user_id`),
  ADD KEY `action` (`action`),
  ADD KEY `resource_type` (`resource_type`),
  ADD KEY `resource_id` (`resource_id`),
  ADD KEY `severity` (`severity`),
  ADD KEY `created_at` (`created_at`),
  ADD KEY `user_action` (`user_id`, `action`),
  ADD KEY `resource_action` (`resource_type`, `action`),
  ADD KEY `idx_audit_logs_user_created` (`user_id`, `created_at`),
  ADD KEY `idx_audit_logs_action_created` (`action`, `created_at`);
--
-- Indexes for table `certificates_issued`
--
ALTER TABLE `certificates_issued`
ADD UNIQUE KEY `certificate_number` (`certificate_number`),
  ADD UNIQUE KEY `verification_code` (`verification_code`),
  ADD KEY `enrollment_id` (`enrollment_id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_course_id` (`course_id`),
  ADD KEY `idx_certificate_number` (`certificate_number`),
  ADD KEY `idx_verification_code` (`verification_code`),
  ADD KEY `idx_is_valid` (`is_valid`),
  ADD KEY `idx_certificates_user_course` (`user_id`, `course_id`);
--
-- Indexes for table `certificate_settings`
--
-- certificate_settings: PRIMARY KEY already defined in CREATE TABLE
--
-- Indexes for table `certificate_signatures`
--
ALTER TABLE `certificate_signatures`
ADD KEY `idx_active` (`is_active`),
  ADD KEY `idx_sort_order` (`sort_order`);
--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
ADD KEY `idx_instructor` (`instructor_id`),
  ADD UNIQUE KEY `idx_directory_name` (`directory_name`),
  ADD KEY `idx_is_active` (`is_active`),
  ADD KEY `idx_category` (`category`),
  ADD KEY `idx_level` (`level`);
--
-- Indexes for table `course_files`
--
ALTER TABLE `course_files`
ADD KEY `idx_course` (`course_id`),
  ADD KEY `idx_uploaded_by` (`uploaded_by`),
  ADD KEY `idx_filename` (`filename`),
  ADD KEY `idx_course_uploaded` (`course_id`, `uploaded_by`),
  ADD KEY `idx_created_at` (`created_at`),
  ADD KEY `idx_file_type` (`file_type`);
--
-- Indexes for table `course_permissions`
--
ALTER TABLE `course_permissions`
ADD KEY `course_id` (`course_id`),
  ADD KEY `user_id` (`user_id`);
--
-- Indexes for table `course_subscription_permissions`
--
ALTER TABLE `course_subscription_permissions`
ADD KEY `plan_id` (`plan_id`),
  ADD KEY `course_id` (`course_id`);
--
-- Indexes for table `cron_jobs`
--
ALTER TABLE `cron_jobs`
ADD UNIQUE KEY `name` (`name`);
--
-- Indexes for table `cron_job_logs`
--
ALTER TABLE `cron_job_logs`
ADD KEY `job_id` (`job_id`),
  ADD KEY `executed_at` (`executed_at`),
  ADD KEY `status` (`status`);
--
-- Indexes for table `email_templates`
--
ALTER TABLE `email_templates`
ADD UNIQUE KEY `template_key` (`template_key`);
--
-- Indexes for table `enrollments`
--
ALTER TABLE `enrollments`
ADD KEY `student_id` (`student_id`),
  ADD KEY `course_id` (`course_id`),
  ADD KEY `idx_student_course` (`student_id`, `course_id`),
  ADD KEY `idx_completion_status` (`completion_status`),
  ADD KEY `idx_enrollments_student_status_accessed` (
    `student_id`,
    `completion_status`,
    `last_accessed`
  );
--
-- Indexes for table `forum_posts`
--
ALTER TABLE `forum_posts`
ADD KEY `course_id` (`course_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `is_pinned` (`is_pinned`),
  ADD KEY `created_at` (`created_at`),
  ADD KEY `idx_course_created` (`course_id`, `created_at`),
  ADD KEY `idx_pinned_course` (`is_pinned`, `course_id`),
  ADD KEY `idx_forum_posts_course_user` (`course_id`, `user_id`);
--
-- Indexes for table `forum_replies`
--
ALTER TABLE `forum_replies`
ADD KEY `post_id` (`post_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `parent_reply_id` (`parent_reply_id`),
  ADD KEY `created_at` (`created_at`),
  ADD KEY `idx_post_created` (`post_id`, `created_at`);
--
-- Indexes for table `gdpr_requests`
--
ALTER TABLE `gdpr_requests`
ADD KEY `user_id` (`user_id`),
  ADD KEY `request_type` (`request_type`),
  ADD KEY `status` (`status`),
  ADD KEY `created_at` (`created_at`),
  ADD KEY `fk_gdpr_requests_processor` (`processed_by`);
--
-- Indexes for table `mentor_assignments`
--
ALTER TABLE `mentor_assignments`
ADD KEY `mentor_id` (`mentor_id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `course_id` (`course_id`);
--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
ADD KEY `user_id` (`user_id`),
  ADD KEY `type` (`type`),
  ADD KEY `priority` (`priority`),
  ADD KEY `is_read` (`is_read`),
  ADD KEY `expires_at` (`expires_at`),
  ADD KEY `created_at` (`created_at`),
  ADD KEY `user_read` (`user_id`, `is_read`),
  ADD KEY `idx_user_type` (`user_id`, `type`),
  ADD KEY `idx_notifications_user_read_created` (`user_id`, `is_read`, `created_at`),
  ADD KEY `idx_user_expires_read` (`user_id`, `expires_at`, `is_read`),
  ADD KEY `idx_user_created` (`user_id`, `created_at`);
--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
ADD UNIQUE KEY `token` (`token`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `expires_at` (`expires_at`);
--
-- Indexes for table `payment_methods`
--
ALTER TABLE `payment_methods`
ADD KEY `provider` (`provider`),
  ADD KEY `is_active` (`is_active`),
  ADD KEY `sort_order` (`sort_order`);
--
-- Indexes for table `payment_transactions`
--
ALTER TABLE `payment_transactions`
ADD KEY `user_id` (`user_id`),
  ADD KEY `subscription_id` (`subscription_id`),
  ADD KEY `payment_method_id` (`payment_method_id`),
  ADD KEY `status` (`status`),
  ADD KEY `processed_at` (`processed_at`),
  ADD KEY `idx_status_created` (`status`, `created_at`),
  ADD KEY `idx_user_status` (`user_id`, `status`);
--
-- Indexes for table `plan_features`
--
ALTER TABLE `plan_features`
ADD UNIQUE KEY `plan_feature` (`plan_id`, `feature_id`),
  ADD KEY `plan_id` (`plan_id`),
  ADD KEY `feature_id` (`feature_id`);
--
-- Indexes for table `progress`
--
ALTER TABLE `progress`
ADD KEY `enrollment_id` (`enrollment_id`),
  ADD KEY `idx_student_course` (`student_id`, `course_id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_progress_last_accessed` (`last_accessed`),
  ADD KEY `idx_progress_student_course_status` (`student_id`, `course_id`, `status`),
  ADD KEY `idx_progress_enrollment_status` (`enrollment_id`, `status`);
--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
ADD KEY `user_id` (`user_id`),
  ADD KEY `session_token` (`session_token`);
--
-- Indexes for table `subscription_faqs`
--
ALTER TABLE `subscription_faqs`
ADD KEY `sort_order` (`sort_order`),
  ADD KEY `is_active` (`is_active`);
--
-- Indexes for table `subscription_features`
--
ALTER TABLE `subscription_features`
ADD KEY `sort_order` (`sort_order`),
  ADD KEY `is_active` (`is_active`);
--
-- Indexes for table `subscription_plans`
--
ALTER TABLE `subscription_plans`
ADD KEY `idx_level` (`level`),
  ADD KEY `idx_is_active` (`is_active`);
--
-- Indexes for table `system_settings`
--
ALTER TABLE `system_settings`
ADD UNIQUE KEY `setting_key` (`setting_key`),
  ADD KEY `idx_setting_key` (`setting_key`);
--
-- Indexes for table `users`
--
ALTER TABLE `users`
ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_role` (`role`),
  ADD KEY `idx_email_verified` (`email_verified`),
  ADD KEY `idx_admin_approved` (`admin_approved`),
  ADD KEY `idx_is_active` (`is_active`);
--
-- Indexes for table `user_activation_logs`
--
ALTER TABLE `user_activation_logs`
ADD KEY `user_id` (`user_id`),
  ADD KEY `performed_by` (`performed_by`),
  ADD KEY `idx_user_action` (`user_id`, `action`),
  ADD KEY `idx_user_created` (`user_id`, `created_at`),
  ADD KEY `idx_activation_logs_created_at` (`created_at`);
--
-- Indexes for table `user_subscriptions`
--
ALTER TABLE `user_subscriptions`
ADD KEY `user_id` (`user_id`),
  ADD KEY `plan_id` (`plan_id`),
  ADD KEY `idx_user_active` (`user_id`, `status`),
  ADD KEY `idx_end_date` (`end_date`);
--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`,
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,
  AUTO_INCREMENT = 1;
--
-- AUTO_INCREMENT for table `certificates_issued`
--
ALTER TABLE `certificates_issued`,
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,
  AUTO_INCREMENT = 1;
--
-- AUTO_INCREMENT for table `certificate_settings`
--
ALTER TABLE `certificate_settings`,
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,
  AUTO_INCREMENT = 1;
--
-- AUTO_INCREMENT for table `certificate_signatures`
--
ALTER TABLE `certificate_signatures`,
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`,
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,
  AUTO_INCREMENT = 1;
--
-- AUTO_INCREMENT for table `course_files`
--
ALTER TABLE `course_files`,
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,
  AUTO_INCREMENT = 1;
--
-- AUTO_INCREMENT for table `course_permissions`
--
ALTER TABLE `course_permissions`,
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `course_subscription_permissions`
--
ALTER TABLE `course_subscription_permissions`,
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,
  AUTO_INCREMENT = 1;
--
-- AUTO_INCREMENT for table `cron_jobs`
--
ALTER TABLE `cron_jobs`,
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `cron_job_logs`
--
ALTER TABLE `cron_job_logs`,
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `email_templates`
--
ALTER TABLE `email_templates`,
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,
  AUTO_INCREMENT = 1;
--
-- AUTO_INCREMENT for table `enrollments`
--
ALTER TABLE `enrollments`,
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,
  AUTO_INCREMENT = 1;
--
-- AUTO_INCREMENT for table `forum_posts`
--
ALTER TABLE `forum_posts`,
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,
  AUTO_INCREMENT = 1;
--
-- AUTO_INCREMENT for table `forum_replies`
--
ALTER TABLE `forum_replies`,
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,
  AUTO_INCREMENT = 1;
--
-- AUTO_INCREMENT for table `gdpr_requests`
--
ALTER TABLE `gdpr_requests`,
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `mentor_assignments`
--
ALTER TABLE `mentor_assignments`,
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`,
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,
  AUTO_INCREMENT = 1;
--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`,
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `payment_methods`
--
ALTER TABLE `payment_methods`,
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,
  AUTO_INCREMENT = 1;
--
-- AUTO_INCREMENT for table `payment_transactions`
--
ALTER TABLE `payment_transactions`,
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,
  AUTO_INCREMENT = 1;
--
-- AUTO_INCREMENT for table `plan_features`
--
ALTER TABLE `plan_features`,
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `progress`
--
ALTER TABLE `progress`,
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,
  AUTO_INCREMENT = 1;
--
-- AUTO_INCREMENT for table `sessions`
--
ALTER TABLE `sessions`,
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `subscription_faqs`
--
ALTER TABLE `subscription_faqs`,
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,
  AUTO_INCREMENT = 1;
--
-- AUTO_INCREMENT for table `subscription_features`
--
ALTER TABLE `subscription_features`,
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,
  AUTO_INCREMENT = 1;
--
-- AUTO_INCREMENT for table `subscription_plans`
--
ALTER TABLE `subscription_plans`,
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,
  AUTO_INCREMENT = 1;
--
-- AUTO_INCREMENT for table `system_settings`
--
ALTER TABLE `system_settings`,
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,
  AUTO_INCREMENT = 1;
--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`,
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,
  AUTO_INCREMENT = 1;
--
-- AUTO_INCREMENT for table `user_activation_logs`
--
ALTER TABLE `user_activation_logs`,
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,
  AUTO_INCREMENT = 1;
--
-- AUTO_INCREMENT for table `user_subscriptions`
--
ALTER TABLE `user_subscriptions`,
MODIFY `id` int(11) NOT NULL AUTO_INCREMENT,
  AUTO_INCREMENT = 1;
--
-- Constraints for dumped tables
--

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`,
ADD CONSTRAINT `fk_audit_logs_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE
SET NULL;
--
-- Constraints for table `certificates_issued`
--
ALTER TABLE `certificates_issued`,
ADD CONSTRAINT `certificates_issued_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `certificates_issued_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `certificates_issued_ibfk_3` FOREIGN KEY (`enrollment_id`) REFERENCES `enrollments` (`id`) ON DELETE CASCADE;
--
-- Constraints for table `course_files`
--
ALTER TABLE `course_files`,
ADD CONSTRAINT `course_files_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `course_files_ibfk_2` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;
--
-- Constraints for table `cron_job_logs`
--
ALTER TABLE `cron_job_logs`,
ADD CONSTRAINT `fk_cron_job_logs_job` FOREIGN KEY (`job_id`) REFERENCES `cron_jobs` (`id`) ON DELETE CASCADE;
--
-- Constraints for table `forum_posts`
--
ALTER TABLE `forum_posts`,
ADD CONSTRAINT `forum_posts_ibfk_1` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `forum_posts_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
--
-- Constraints for table `forum_replies`
--
ALTER TABLE `forum_replies`,
ADD CONSTRAINT `forum_replies_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `forum_posts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `forum_replies_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `forum_replies_ibfk_3` FOREIGN KEY (`parent_reply_id`) REFERENCES `forum_replies` (`id`) ON DELETE CASCADE;
--
-- Constraints for table `gdpr_requests`
--
ALTER TABLE `gdpr_requests`,
ADD CONSTRAINT `fk_gdpr_requests_processor` FOREIGN KEY (`processed_by`) REFERENCES `users` (`id`) ON DELETE
SET NULL,
  ADD CONSTRAINT `fk_gdpr_requests_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
--
-- Constraints for table `mentor_assignments`
--
ALTER TABLE `mentor_assignments`,
ADD CONSTRAINT `fk_mentor_assignments_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE
SET NULL,
  ADD CONSTRAINT `fk_mentor_assignments_mentor` FOREIGN KEY (`mentor_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_mentor_assignments_student` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`,
ADD CONSTRAINT `fk_notifications_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
--
-- Constraints for table `payment_transactions`
--
ALTER TABLE `payment_transactions`,
ADD CONSTRAINT `fk_payment_transactions_method` FOREIGN KEY (`payment_method_id`) REFERENCES `payment_methods` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_payment_transactions_subscription` FOREIGN KEY (`subscription_id`) REFERENCES `user_subscriptions` (`id`) ON DELETE
SET NULL,
  ADD CONSTRAINT `fk_payment_transactions_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
--
-- Indexes for Constraints
--

-- courses
ALTER TABLE `courses`,
  ADD CONSTRAINT `fk_courses_instructor` FOREIGN KEY (`instructor_id`) REFERENCES `users` (`id`) ON DELETE
SET NULL;
-- enrollments
ALTER TABLE `enrollments`,
  ADD CONSTRAINT `fk_enrollments_student` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_enrollments_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;
-- progress
ALTER TABLE `progress`,
  ADD CONSTRAINT `fk_progress_enrollment` FOREIGN KEY (`enrollment_id`) REFERENCES `enrollments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_progress_student` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_progress_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;
-- password_resets
ALTER TABLE `password_resets`,
  ADD CONSTRAINT `fk_password_resets_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
-- sessions
ALTER TABLE `sessions`,
  ADD CONSTRAINT `fk_sessions_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
-- course_permissions
ALTER TABLE `course_permissions`,
  ADD CONSTRAINT `fk_course_permissions_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_course_permissions_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
-- course_subscription_permissions
-- Note: logic to check if constraint exists before adding is hard in plain SQL dump without procedure, 
-- but since we are recreating tables (DROP/CREATE), we can assume fresh add.
-- However, the dump ALREADY has some constraints at the end. We need to be careful not to duplicate.
-- The dump had constraints for: audit_logs, certificates_issued, course_files, cron_job_logs, forum_posts, forum_replies, etc.
-- It DID NOT have constraints for: courses, enrollments, progress, password_resets, sessions, course_permissions.
-- Adding missing constraints:
-- course_subscription_permissions
ALTER TABLE `course_subscription_permissions`,
  ADD CONSTRAINT `fk_course_subscription_permissions_plan` FOREIGN KEY (`plan_id`) REFERENCES `subscription_plans` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_course_subscription_permissions_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;
--
-- Table structure for table `assessments`
--
DROP TABLE IF EXISTS `assessments`;
CREATE TABLE `assessments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `course_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `type` enum('quiz', 'assignment', 'exam') NOT NULL DEFAULT 'quiz',
  `passing_score` int(11) NOT NULL DEFAULT 70,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `course_id` (`course_id`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
--
-- Table structure for table `assessment_questions`
--
DROP TABLE IF EXISTS `assessment_questions`;
CREATE TABLE `assessment_questions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `assessment_id` int(11) NOT NULL,
  `question_text` text NOT NULL,
  `question_type` enum('single_choice', 'multi_choice', 'text') NOT NULL DEFAULT 'single_choice',
  `points` int(11) NOT NULL DEFAULT 1,
  `order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `assessment_id` (`assessment_id`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
--
-- Table structure for table `assessment_options`
--
DROP TABLE IF EXISTS `assessment_options`;
CREATE TABLE `assessment_options` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `question_id` int(11) NOT NULL,
  `option_text` text NOT NULL,
  `is_correct` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `question_id` (`question_id`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
--
-- Table structure for table `student_assessment_attempts`
--
DROP TABLE IF EXISTS `student_assessment_attempts`;
CREATE TABLE `student_assessment_attempts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `student_id` int(11) NOT NULL,
  `assessment_id` int(11) NOT NULL,
  `start_time` datetime NOT NULL,
  `end_time` datetime DEFAULT NULL,
  `score` decimal(5, 2) DEFAULT NULL,
  `status` enum('in_progress', 'completed') NOT NULL DEFAULT 'in_progress',
  PRIMARY KEY (`id`),
  KEY `student_id` (`student_id`),
  KEY `assessment_id` (`assessment_id`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
--
-- Table structure for table `student_assessment_answers`
--
DROP TABLE IF EXISTS `student_assessment_answers`;
CREATE TABLE `student_assessment_answers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `attempt_id` int(11) NOT NULL,
  `question_id` int(11) NOT NULL,
  `option_id` int(11) DEFAULT NULL,
  `text_answer` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `attempt_id` (`attempt_id`),
  KEY `question_id` (`question_id`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
--
-- Table structure for table `course_revisions`
--
DROP TABLE IF EXISTS `course_revisions`;
CREATE TABLE `course_revisions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `course_id` int(11) NOT NULL,
  `revision_number` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `content` longtext DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `course_id` (`course_id`),
  KEY `created_by` (`created_by`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- --------------------------------------------------------
-- Adding constraints for assessment tables
-- --------------------------------------------------------
ALTER TABLE `assessments`
ADD CONSTRAINT `fk_assessments_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;
ALTER TABLE `assessment_questions`
ADD CONSTRAINT `fk_questions_assessment` FOREIGN KEY (`assessment_id`) REFERENCES `assessments` (`id`) ON DELETE CASCADE;
ALTER TABLE `assessment_options`
ADD CONSTRAINT `fk_options_question` FOREIGN KEY (`question_id`) REFERENCES `assessment_questions` (`id`) ON DELETE CASCADE;
ALTER TABLE `student_assessment_attempts`
ADD CONSTRAINT `fk_attempts_assessment` FOREIGN KEY (`assessment_id`) REFERENCES `assessments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_attempts_student` FOREIGN KEY (`student_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
ALTER TABLE `student_assessment_answers`
ADD CONSTRAINT `fk_answers_attempt` FOREIGN KEY (`attempt_id`) REFERENCES `student_assessment_attempts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_answers_question` FOREIGN KEY (`question_id`) REFERENCES `assessment_questions` (`id`) ON DELETE CASCADE;
ALTER TABLE `course_revisions`
ADD CONSTRAINT `fk_course_revisions_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_course_revisions_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE
SET NULL;
-- --------------------------------------------------------
-- Additional tables added on 2026-01-19
-- --------------------------------------------------------
--
-- Table structure for table `messages`
--

DROP TABLE IF EXISTS `messages`;
CREATE TABLE `messages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `content` text NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `messages_receiver_id_foreign` (`receiver_id`),
  KEY `messages_sender_id_receiver_id_index` (`sender_id`, `receiver_id`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- --------------------------------------------------------
--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- --------------------------------------------------------
--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
CREATE TABLE `payments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `transaction_id` varchar(255) NOT NULL,
  `amount` decimal(10, 2) NOT NULL,
  `currency` varchar(255) NOT NULL DEFAULT 'USD',
  `payment_method` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `payment_details` longtext DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `payments_transaction_id_unique` (`transaction_id`),
  KEY `payments_user_id_foreign` (`user_id`),
  KEY `payments_course_id_foreign` (`course_id`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- --------------------------------------------------------
--
-- Table structure for table `subscription_plan_features`
--

DROP TABLE IF EXISTS `subscription_plan_features`;
CREATE TABLE `subscription_plan_features` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `plan_id` bigint(20) unsigned NOT NULL,
  `feature` varchar(255) NOT NULL,
  `feature_ar` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- --------------------------------------------------------
-- Foreign key constraints for new tables
-- --------------------------------------------------------
ALTER TABLE `messages`
ADD CONSTRAINT `messages_receiver_id_foreign` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `messages_sender_id_foreign` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
ALTER TABLE `payments`
ADD CONSTRAINT `payments_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
-- Finalize transaction
COMMIT;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */
;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */
;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */
;
--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (
    `id`,
    `title`,
    `description`,
    `instructor_id`,
    `category`,
    `level`,
    `duration_hours`,
    `price`,
    `currency`,
    `directory_name`,
    `subscription_level`,
    `is_free`,
    `course_order`,
    `is_active`,
    `created_at`,
    `updated_at`
  )
VALUES (
    1,
    'Abdominal Pain Management',
    'Comprehensive course on abdominal pain assessment and management in emergency settings',
    1,
    'Emergency Medicine',
    'intermediate',
    8,
    0.00,
    'USD',
    'AbdominalPain',
    'all',
    0,
    0,
    1,
    '2025-09-23 21:58:32',
    '2025-12-06 13:31:49'
  ),
  (
    2,
    'Airway Management',
    'Advanced airway management techniques for emergency medical personnel',
    1,
    'Emergency Medicine',
    'advanced',
    12,
    0.00,
    'USD',
    'Airway',
    'all',
    0,
    0,
    1,
    '2025-09-23 21:58:32',
    '2025-12-06 13:31:49'
  ),
  (
    3,
    'Altered Mental Status',
    'Assessment and management of patients with altered mental status',
    1,
    'Emergency Medicine',
    'intermediate',
    6,
    0.00,
    'USD',
    'AlteredMentalStatus',
    'all',
    0,
    0,
    1,
    '2025-09-23 21:58:32',
    '2025-12-06 13:31:49'
  ),
  (
    4,
    'Chest Pain Evaluation',
    'Systematic approach to chest pain evaluation in emergency department',
    1,
    'Emergency Medicine',
    'intermediate',
    10,
    0.00,
    'USD',
    'ChestPain',
    'all',
    0,
    0,
    1,
    '2025-09-23 21:58:32',
    '2025-12-06 13:31:49'
  ),
  (
    5,
    'DKA Management',
    'Diabetic ketoacidosis diagnosis and treatment protocols',
    1,
    'Emergency Medicine',
    'advanced',
    8,
    0.00,
    'USD',
    'DKA',
    'all',
    0,
    0,
    1,
    '2025-09-23 21:58:32',
    '2025-12-06 13:31:49'
  ),
  (
    6,
    'Female Pelvic Pain',
    'Gynecological emergencies and pelvic pain management',
    1,
    'Emergency Medicine',
    'intermediate',
    6,
    0.00,
    'USD',
    'FemalePain',
    'all',
    1,
    0,
    1,
    '2025-09-23 21:58:32',
    '2025-12-06 13:31:49'
  ),
  (
    7,
    'Fever in Adults',
    'Fever evaluation and management in adult patients',
    1,
    'Emergency Medicine',
    'beginner',
    4,
    0.00,
    'USD',
    'feverinadult',
    'all',
    1,
    0,
    0,
    '2025-09-23 21:58:32',
    '2025-12-06 13:31:49'
  ),
  (
    8,
    'Headache Assessment',
    'Primary and secondary headache evaluation in emergency settings',
    1,
    'Emergency Medicine',
    'intermediate',
    5,
    0.00,
    'USD',
    'Headache',
    'all',
    1,
    0,
    1,
    '2025-09-23 21:58:32',
    '2025-12-06 13:31:49'
  ),
  (
    9,
    'Medical Ventilatory Management',
    'Mechanical ventilation principles and management',
    1,
    'Emergency Medicine',
    'advanced',
    15,
    0.00,
    'USD',
    'MV',
    'all',
    1,
    0,
    1,
    '2025-09-23 21:58:32',
    '2025-12-06 13:31:49'
  ),
  (
    10,
    'Neuroresuscitation',
    'Neurological emergencies and resuscitation protocols',
    1,
    'Emergency Medicine',
    'advanced',
    20,
    0.00,
    'USD',
    'Neuroresuscitation',
    'all',
    1,
    0,
    1,
    '2025-09-23 21:58:32',
    '2025-12-06 13:31:49'
  ),
  (
    11,
    'Pain Management',
    'Acute pain management strategies in emergency medicine',
    1,
    'Emergency Medicine',
    'intermediate',
    7,
    0.00,
    'USD',
    'PainManagement',
    'all',
    1,
    0,
    1,
    '2025-09-23 21:58:32',
    '2025-12-06 13:31:49'
  ),
  (
    12,
    'Comprehensive Resuscitation',
    'Comprehensive Resuscitation for different scenarios',
    1,
    'Emergency Medicine',
    'advanced',
    8,
    0.00,
    'USD',
    'Resuscitation',
    'all',
    1,
    0,
    1,
    '2025-09-23 21:58:32',
    '2025-12-12 21:12:47'
  ),
  (
    13,
    'Seizure Management',
    'Seizure assessment and treatment in emergency department',
    1,
    'Emergency Medicine',
    'intermediate',
    6,
    0.00,
    'USD',
    'Seizure',
    'all',
    1,
    0,
    0,
    '2025-09-23 21:58:32',
    '2025-12-06 13:31:49'
  ),
  (
    14,
    'Sepsis Recognition',
    'Early sepsis identification and management',
    1,
    'Emergency Medicine',
    'advanced',
    10,
    0.00,
    'USD',
    'Sepsis',
    'all',
    1,
    0,
    1,
    '2025-09-23 21:58:32',
    '2025-12-06 13:31:49'
  ),
  (
    15,
    'Shock Management',
    'Different types of shock and their management',
    1,
    'Emergency Medicine',
    'advanced',
    12,
    0.00,
    'USD',
    'Shock',
    'all',
    1,
    0,
    1,
    '2025-09-23 21:58:32',
    '2025-12-06 13:31:49'
  ),
  (
    16,
    'Shortness of Breath',
    'Acute dyspnea assessment and treatment',
    1,
    'Emergency Medicine',
    'intermediate',
    8,
    0.00,
    'USD',
    'ShortnessOfBreath',
    'all',
    1,
    0,
    1,
    '2025-09-23 21:58:32',
    '2025-12-06 13:31:49'
  ),
  (
    17,
    'Trauma Resuscitation',
    'Initial trauma assessment and resuscitation',
    1,
    'Emergency Medicine',
    'advanced',
    18,
    0.00,
    'USD',
    'TraumaResus',
    'all',
    1,
    0,
    1,
    '2025-09-23 21:58:32',
    '2025-12-06 13:31:49'
  ),
  (
    18,
    'Vaginal Bleeding',
    'Management of vaginal bleeding in emergency settings',
    1,
    'Emergency Medicine',
    'intermediate',
    5,
    0.00,
    'USD',
    'VaginalBleeding',
    'all',
    1,
    0,
    1,
    '2025-09-23 21:58:32',
    '2025-12-06 13:31:49'
  ),
  (
    19,
    'Back Pain',
    'Approach toBack Pain in ED',
    1,
    'Emergency Medicine',
    'beginner',
    0,
    0.00,
    'USD',
    'BackPain',
    'all',
    1,
    0,
    1,
    '2025-09-24 00:53:55',
    '2025-12-06 13:31:49'
  ),
  (
    20,
    'Fever in Adult',
    '',
    1,
    'Emergency Medicine',
    'beginner',
    0,
    0.00,
    'USD',
    'AdultFever',
    'all',
    1,
    0,
    1,
    '2025-09-24 01:21:02',
    '2025-12-06 13:31:49'
  ),
  (
    21,
    'Back Pain Management Strategies',
    'Course content for Back Pain Management Strategies',
    1,
    'Emergency Medicine',
    'intermediate',
    8,
    0.00,
    'USD',
    'BackPainManagement',
    'all',
    1,
    0,
    1,
    '2025-11-10 20:09:00',
    '2025-12-06 13:31:49'
  ),
  (
    22,
    'Blood Component Therapy',
    'Course content for Blood Component Therapy',
    1,
    'Emergency Medicine',
    'intermediate',
    8,
    0.00,
    'USD',
    'BloodComponents',
    'all',
    1,
    0,
    1,
    '2025-11-10 20:09:00',
    '2025-12-06 13:31:49'
  ),
  (
    23,
    'Brain Resuscitation Strategies',
    'Course content for Brain Resuscitation Strategies',
    1,
    'Emergency Medicine',
    'intermediate',
    8,
    0.00,
    'USD',
    'BrainResuscitation',
    'all',
    1,
    0,
    1,
    '2025-11-10 20:09:00',
    '2025-12-06 13:31:49'
  ),
  (
    24,
    'Cardiac Resuscitation Essentials',
    'Course content for Cardiac Resuscitation Essentials',
    1,
    'Emergency Medicine',
    'intermediate',
    8,
    0.00,
    'USD',
    'CardiacResuscitation',
    'all',
    1,
    0,
    1,
    '2025-11-10 20:09:00',
    '2025-12-06 13:31:49'
  ),
  (
    25,
    'Confusion Management',
    'Course content for Confusion Management',
    1,
    'Emergency Medicine',
    'intermediate',
    8,
    0.00,
    'USD',
    'Confusion',
    'all',
    1,
    0,
    1,
    '2025-11-10 20:09:00',
    '2025-12-06 13:31:49'
  ),
  (
    26,
    'Cyanosis Management',
    'Course content for Cyanosis Management',
    1,
    'Emergency Medicine',
    'intermediate',
    8,
    0.00,
    'USD',
    'Cyanosis',
    'all',
    1,
    0,
    1,
    '2025-11-10 20:09:00',
    '2025-12-06 13:31:49'
  ),
  (
    27,
    'Emergency Altered Mental Status',
    'Course content for Emergency Altered Mental Status',
    1,
    'Emergency Medicine',
    'intermediate',
    8,
    0.00,
    'USD',
    'DepressedConsciousness',
    'all',
    1,
    0,
    1,
    '2025-11-10 20:09:00',
    '2025-12-06 13:31:49'
  ),
  (
    28,
    'Emergency Diplopia Evaluation',
    'Course content for Emergency Diplopia Evaluation',
    1,
    'Emergency Medicine',
    'intermediate',
    8,
    0.00,
    'USD',
    'Diplopia',
    'all',
    1,
    0,
    1,
    '2025-11-10 20:09:00',
    '2025-12-06 13:31:49'
  ),
  (
    29,
    'DizzinessVertigo Management',
    'Course content for DizzinessVertigo Management',
    1,
    'Emergency Medicine',
    'intermediate',
    8,
    0.00,
    'USD',
    'DizzinessVertigo',
    'all',
    0,
    0,
    1,
    '2025-11-10 20:09:00',
    '2025-12-06 13:31:49'
  ),
  (
    30,
    'Dyspnea Management',
    'Course content for Dyspnea Management',
    1,
    'Emergency Medicine',
    'intermediate',
    8,
    0.00,
    'USD',
    'Dyspnea',
    'all',
    1,
    0,
    1,
    '2025-11-10 20:09:00',
    '2025-12-06 13:31:49'
  ),
  (
    31,
    'Hemoptysis Management',
    'Course content for Hemoptysis Management',
    1,
    'Emergency Medicine',
    'intermediate',
    8,
    0.00,
    'USD',
    'Hemoptysis',
    'all',
    1,
    0,
    1,
    '2025-11-10 20:09:00',
    '2025-12-06 13:31:49'
  ),
  (
    32,
    'Jaundice Management',
    'Course content for Jaundice Management',
    1,
    'Emergency Medicine',
    'intermediate',
    8,
    0.00,
    'USD',
    'Jaundice',
    'all',
    1,
    0,
    1,
    '2025-11-10 20:09:00',
    '2025-12-06 13:31:49'
  ),
  (
    33,
    'Patient Monitoring Essentials',
    'Guide to continuous monitoring, vital trends, and early warning in emergency patients',
    1,
    'Emergency Medicine',
    'intermediate',
    8,
    0.00,
    'USD',
    'MonitoringPatient',
    'all',
    1,
    0,
    1,
    '2025-11-10 20:09:00',
    '2025-12-06 23:06:45'
  ),
  (
    34,
    'Nausea and Vomiting Management',
    'Assessment and treatment pathways for nausea and vomiting in emergency care',
    1,
    'Emergency Medicine',
    'intermediate',
    8,
    0.00,
    'USD',
    'NauseaVomiting',
    'all',
    1,
    0,
    1,
    '2025-11-10 20:09:00',
    '2025-12-06 23:06:45'
  ),
  (
    35,
    'Neonatal Resuscitation',
    'Step-by-step neonatal resuscitation for emergency and delivery settings',
    1,
    'Emergency Medicine',
    'intermediate',
    8,
    0.00,
    'USD',
    'NeonatalResuscitation',
    'all',
    1,
    0,
    1,
    '2025-11-10 20:09:00',
    '2025-12-06 23:06:45'
  ),
  (
    36,
    'Pediatric Resuscitation',
    'Protocols for stabilizing and resuscitating critically ill children',
    1,
    'Emergency Medicine',
    'intermediate',
    8,
    0.00,
    'USD',
    'PediatricResuscitation',
    'all',
    1,
    0,
    1,
    '2025-11-10 20:09:00',
    '2025-12-06 23:06:45'
  ),
  (
    37,
    'Procedural Sedation',
    'Safe sedation planning, medication choices, and monitoring for ED procedures',
    1,
    'Emergency Medicine',
    'intermediate',
    8,
    0.00,
    'USD',
    'ProceduralSedation',
    'all',
    1,
    0,
    1,
    '2025-11-10 20:09:00',
    '2025-12-06 23:06:45'
  ),
  (
    38,
    'Seizures | Emergency Medicine Evaluation',
    'Course content for Seizures | Emergency Medicine Evaluation',
    1,
    'Emergency Medicine',
    'intermediate',
    8,
    0.00,
    'USD',
    'Seizures',
    'all',
    1,
    0,
    1,
    '2025-11-10 20:09:00',
    '2025-12-06 13:31:49'
  ),
  (
    39,
    'Sore Throat Evaluation',
    'Rapid evaluation of pharyngitis, red flags, and appropriate treatment choices',
    1,
    'Emergency Medicine',
    'intermediate',
    8,
    0.00,
    'USD',
    'SoreThroat',
    'all',
    1,
    0,
    1,
    '2025-11-10 20:09:00',
    '2025-12-06 23:06:45'
  ),
  (
    40,
    'Acute Stroke Management',
    'Recognition, imaging, and time-critical interventions for stroke patients',
    1,
    'Emergency Medicine',
    'intermediate',
    8,
    0.00,
    'USD',
    'StrokeManagement',
    'all',
    1,
    0,
    1,
    '2025-11-10 20:09:00',
    '2025-12-06 23:06:45'
  ),
  (
    41,
    'Syncope Evaluation',
    'Risk stratification and ED management of patients presenting with syncope',
    1,
    'Emergency Medicine',
    'intermediate',
    8,
    0.00,
    'USD',
    'Syncope',
    'all',
    1,
    0,
    1,
    '2025-11-10 20:09:00',
    '2025-12-06 23:06:45'
  ),
  (
    42,
    'Trauma Assessment',
    'Primary and secondary survey techniques for injured patients in the ED',
    1,
    'Emergency Medicine',
    'intermediate',
    8,
    0.00,
    'USD',
    'TraumaAssessment',
    'all',
    1,
    0,
    1,
    '2025-11-10 20:09:00',
    '2025-12-06 23:06:45'
  ),
  (
    43,
    'Weakness Evaluation',
    'Diagnostic approach to generalized weakness and neurologic deficits in emergency care',
    1,
    'Emergency Medicine',
    'intermediate',
    8,
    0.00,
    'USD',
    'Weakness',
    'all',
    1,
    0,
    1,
    '2025-11-10 20:09:00',
    '2025-12-06 23:06:45'
  ),
  (
    44,
    'Back Pain Management',
    'Course content for Back Pain Management',
    1,
    'Emergency Medicine',
    'intermediate',
    8,
    0.00,
    'USD',
    'mybackhurts',
    'all',
    1,
    0,
    0,
    '2025-11-10 20:09:00',
    '2025-12-06 13:31:49'
  ),
  (
    45,
    'Respiratory Rate & Rhythm',
    'Course content for Respiratory Rate & Rhythm',
    1,
    'Emergency Medicine',
    'intermediate',
    8,
    0.00,
    'USD',
    'rrr',
    'all',
    1,
    0,
    0,
    '2025-11-10 20:09:00',
    '2025-12-06 13:31:49'
  ),
  (
    46,
    'Medical Education Course',
    'Course content for Medical Education Course',
    1,
    'Emergency Medicine',
    'intermediate',
    8,
    0.00,
    'USD',
    'testnewname',
    'all',
    1,
    0,
    0,
    '2025-11-10 20:09:00',
    '2025-12-06 13:31:49'
  ),
  (
    47,
    'Standard Lesson Template (Internal)',
    'Internal standardized lesson template for future course authors. Not for student publication.',
    1,
    'Templates',
    'beginner',
    1,
    0.00,
    'USD',
    'StandardTemplate',
    'all',
    0,
    0,
    0,
    '2025-12-05 03:30:34',
    '2025-12-06 13:31:49'
  ),
  (
    48,
    'Hypertension Management',
    'The \"Silent Killer\": Comprehensive guide to diagnosis and management of hypertension (ACC/AHA Guidelines).',
    1,
    NULL,
    'beginner',
    NULL,
    0.00,
    'USD',
    'Hypertension',
    'all',
    1,
    0,
    1,
    '2025-12-07 13:59:11',
    '2025-12-07 13:59:11'
  ),
  (
    49,
    'Allergy and Anaphylaxis',
    'Comprehensive guide to recognizing and managing Anaphylaxis, including Epinephrine administration.',
    1,
    'Emergency Medicine',
    'beginner',
    1,
    0.00,
    'USD',
    'AllergyAnaphylaxis',
    'free',
    1,
    0,
    1,
    '2026-03-30 00:00:00',
    '2026-03-30 00:00:00'
  ),
  (
    50,
    'Burn Management',
    'Comprehensive management of thermal, chemical, and electrical burns, including Parkland Formula and ABA referral criteria.',
    1,
    'Emergency Medicine',
    'advanced',
    3,
    0.00,
    'USD',
    'BurnManagement',
    'free',
    1,
    0,
    1,
    '2026-03-30 00:00:00',
    '2026-03-30 00:00:00'
  ),
  (
    51,
    'Aortic Dissection',
    'Critical assessment and rapid management of acute aortic dissection.',
    1,
    'Emergency Medicine',
    'advanced',
    2,
    0.00,
    'USD',
    'AorticDissection',
    'free',
    1,
    0,
    1,
    '2026-03-30 00:00:00',
    '2026-03-30 00:00:00'
  ),
  (
    52,
    'Acute Coronary Syndrome',
    'Recognition, risk stratification, and early emergency management of acute coronary syndrome.',
    1,
    'Emergency Medicine',
    'advanced',
    3,
    0.00,
    'USD',
    'AcuteCoronarySyndrome',
    'free',
    1,
    0,
    1,
    '2026-04-01 00:00:00',
    '2026-04-01 00:00:00'
  );

UPDATE `courses` SET `subscription_level` = 'free' WHERE `is_free` = 1;
UPDATE `courses` SET `subscription_level` = 'premium' WHERE `is_free` = 0;

DROP TRIGGER IF EXISTS enforce_paid_subscription_insert;
DROP TRIGGER IF EXISTS enforce_paid_subscription_update;
DELIMITER //
CREATE TRIGGER enforce_paid_subscription_insert
BEFORE INSERT ON user_subscriptions
FOR EACH ROW
BEGIN
  DECLARE plan_price DECIMAL(10,2);
  SELECT price INTO plan_price FROM subscription_plans WHERE id = NEW.plan_id LIMIT 1;
  IF NEW.status = 'active' AND plan_price > 0 AND NEW.payment_status NOT IN ('paid','completed') THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Paid subscription requires paid payment_status';
  END IF;
END//
CREATE TRIGGER enforce_paid_subscription_update
BEFORE UPDATE ON user_subscriptions
FOR EACH ROW
BEGIN
  DECLARE plan_price DECIMAL(10,2);
  SELECT price INTO plan_price FROM subscription_plans WHERE id = NEW.plan_id LIMIT 1;
  IF NEW.status = 'active' AND plan_price > 0 AND NEW.payment_status NOT IN ('paid','completed') THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Paid subscription requires paid payment_status';
  END IF;
END//
CREATE TRIGGER enforce_user_deactivation_on_payment_insert
AFTER INSERT ON payment_transactions
FOR EACH ROW
BEGIN
  IF NEW.user_id IS NOT NULL AND NEW.user_id > 0 AND NEW.status <> 'completed' THEN
    UPDATE users SET is_active = 0, admin_approved = 0, subscription_status = 'pending' WHERE id = NEW.user_id;
  END IF;
END//
CREATE TRIGGER enforce_user_deactivation_on_payment_update
AFTER UPDATE ON payment_transactions
FOR EACH ROW
BEGIN
  IF NEW.user_id IS NOT NULL AND NEW.user_id > 0 AND NEW.status <> 'completed' THEN
    UPDATE users SET is_active = 0, admin_approved = 0, subscription_status = 'pending' WHERE id = NEW.user_id;
  END IF;
END//
DELIMITER ;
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
DROP TRIGGER IF EXISTS enforce_paid_subscription_insert;
DROP TRIGGER IF EXISTS enforce_paid_subscription_update;
DROP TRIGGER IF EXISTS enforce_user_deactivation_on_payment_insert;
DROP TRIGGER IF EXISTS enforce_user_deactivation_on_payment_update;
DELIMITER //
CREATE TRIGGER enforce_paid_subscription_insert
BEFORE INSERT ON user_subscriptions
FOR EACH ROW
BEGIN
  DECLARE plan_price DECIMAL(10,2);
  SELECT price INTO plan_price FROM subscription_plans WHERE id = NEW.plan_id LIMIT 1;
  IF NEW.status = 'active' AND plan_price > 0 AND NEW.payment_status NOT IN ('paid','completed') THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Paid subscription requires paid payment_status';
  END IF;
END//
CREATE TRIGGER enforce_paid_subscription_update
BEFORE UPDATE ON user_subscriptions
FOR EACH ROW
BEGIN
  DECLARE plan_price DECIMAL(10,2);
  SELECT price INTO plan_price FROM subscription_plans WHERE id = NEW.plan_id LIMIT 1;
  IF NEW.status = 'active' AND plan_price > 0 AND NEW.payment_status NOT IN ('paid','completed') THEN
    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Paid subscription requires paid payment_status';
  END IF;
END//
CREATE TRIGGER enforce_user_deactivation_on_payment_insert
AFTER INSERT ON payment_transactions
FOR EACH ROW
BEGIN
  IF NEW.user_id IS NOT NULL AND NEW.user_id > 0 AND NEW.status <> 'completed' THEN
    UPDATE users SET is_active = 0, admin_approved = 0, subscription_status = 'pending' WHERE id = NEW.user_id;
  END IF;
END//
CREATE TRIGGER enforce_user_deactivation_on_payment_update
AFTER UPDATE ON payment_transactions
FOR EACH ROW
BEGIN
  IF NEW.user_id IS NOT NULL AND NEW.user_id > 0 AND NEW.status <> 'completed' THEN
    UPDATE users SET is_active = 0, admin_approved = 0, subscription_status = 'pending' WHERE id = NEW.user_id;
  END IF;
END//
DELIMITER ;
