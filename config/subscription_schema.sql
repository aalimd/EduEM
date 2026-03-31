-- Subscription System Database Schema
-- Compatible with Hostinger shared hosting MySQL/MariaDB
-- Updated to match finalized schema v2.0
-- Import this only after the core application schema already exists.
-- Create subscription_plans table
CREATE TABLE IF NOT EXISTS `subscription_plans` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `name_ar` varchar(255) DEFAULT NULL,
  `description` text,
  `description_ar` text,
  `price` decimal(10, 2) NOT NULL DEFAULT 0.00,
  `currency` varchar(10) NOT NULL DEFAULT 'USD',
  `duration_days` int(11) NOT NULL DEFAULT 30,
  `level` enum('free', 'basic', 'premium', 'vip') NOT NULL DEFAULT 'free',
  `max_courses` int(11) DEFAULT NULL COMMENT 'NULL means unlimited',
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `is_active` (`is_active`),
  KEY `sort_order` (`sort_order`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- Create system_settings table
CREATE TABLE IF NOT EXISTS `system_settings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text,
  `setting_description` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- Create user_subscriptions table
CREATE TABLE IF NOT EXISTS `user_subscriptions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `plan_id` int(11) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `status` enum('pending', 'active', 'cancelled', 'expired') NOT NULL DEFAULT 'pending',
  `payment_status` enum(
    'pending',
    'paid',
    'completed',
    'failed',
    'refunded'
  ) NOT NULL DEFAULT 'pending',
  `amount_paid` decimal(10, 2) DEFAULT 0.00,
  `currency` varchar(10) DEFAULT 'USD',
  `payment_method` varchar(50) DEFAULT NULL,
  `transaction_id` varchar(255) DEFAULT NULL,
  `notes` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `plan_id` (`plan_id`),
  KEY `status` (`status`),
  KEY `end_date` (`end_date`),
  CONSTRAINT `user_subscriptions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `user_subscriptions_ibfk_2` FOREIGN KEY (`plan_id`) REFERENCES `subscription_plans` (`id`) ON DELETE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- Create pending_registrations table
CREATE TABLE IF NOT EXISTS `pending_registrations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `plan_id` int(11) DEFAULT NULL,
  `verification_code` varchar(10) NOT NULL,
  `verification_expires_at` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pending_registrations_username` (`username`),
  UNIQUE KEY `pending_registrations_email` (`email`),
  KEY `pending_registrations_plan` (`plan_id`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- Create subscription_features table
CREATE TABLE IF NOT EXISTS `subscription_features` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `title_ar` varchar(255) DEFAULT NULL,
  `description` text,
  `description_ar` text,
  `icon` varchar(50) DEFAULT 'fas fa-check',
  `icon_color` varchar(20) DEFAULT 'green',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `is_active` (`is_active`),
  KEY `sort_order` (`sort_order`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- Create plan_features table (many-to-many relationship)
CREATE TABLE IF NOT EXISTS `plan_features` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `plan_id` int(11) NOT NULL,
  `feature_id` int(11) NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `plan_feature_unique` (`plan_id`, `feature_id`),
  KEY `plan_id` (`plan_id`),
  KEY `feature_id` (`feature_id`),
  CONSTRAINT `plan_features_ibfk_1` FOREIGN KEY (`plan_id`) REFERENCES `subscription_plans` (`id`) ON DELETE CASCADE,
  CONSTRAINT `plan_features_ibfk_2` FOREIGN KEY (`feature_id`) REFERENCES `subscription_features` (`id`) ON DELETE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- Create subscription_faqs table
CREATE TABLE IF NOT EXISTS `subscription_faqs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `question` varchar(500) NOT NULL,
  `question_ar` varchar(500) DEFAULT NULL,
  `answer` text NOT NULL,
  `answer_ar` text,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `is_active` (`is_active`),
  KEY `sort_order` (`sort_order`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- Create payment_methods table
CREATE TABLE IF NOT EXISTS `payment_methods` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `name_ar` varchar(100) DEFAULT NULL,
  `description` text,
  `description_ar` text,
  `provider` varchar(50) NOT NULL DEFAULT 'manual',
  `provider_config` text,
  `processing_fee` decimal(5, 2) DEFAULT 0.00,
  `min_amount` decimal(10, 2) DEFAULT 0.00,
  `max_amount` decimal(10, 2) DEFAULT NULL,
  `currency` varchar(10) NOT NULL DEFAULT 'USD',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `test_mode` tinyint(1) NOT NULL DEFAULT 0,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `is_active` (`is_active`),
  KEY `sort_order` (`sort_order`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- Create course_subscription_permissions table
CREATE TABLE IF NOT EXISTS `course_subscription_permissions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `plan_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `access_type` enum('inherit', 'allow', 'deny') NOT NULL DEFAULT 'inherit',
  `permission_level` enum('read', 'write', 'full') NOT NULL DEFAULT 'read',
  `permission_type` enum('access', 'download', 'certificate') NOT NULL DEFAULT 'access',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `plan_course_perm_unique` (`plan_id`, `course_id`, `permission_type`),
  KEY `plan_id` (`plan_id`),
  KEY `course_id` (`course_id`),
  CONSTRAINT `course_subscription_permissions_ibfk_1` FOREIGN KEY (`plan_id`) REFERENCES `subscription_plans` (`id`) ON DELETE CASCADE,
  CONSTRAINT `course_subscription_permissions_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- Create payment_transactions table
CREATE TABLE IF NOT EXISTS `payment_transactions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `subscription_id` int(11) DEFAULT NULL,
  `plan_id` int(11) DEFAULT NULL,
  `payment_method_id` int(11) NOT NULL,
  `transaction_id` varchar(255) NOT NULL,
  `amount` decimal(10, 2) NOT NULL,
  `currency` varchar(10) NOT NULL DEFAULT 'USD',
  `status` enum(
    'pending',
    'processing',
    'completed',
    'failed',
    'cancelled',
    'refunded',
    'rejected',
    'chargeback'
  ) NOT NULL DEFAULT 'pending',
  `description` varchar(255) DEFAULT NULL,
  `payment_data` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `processed_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_transaction_id` (`transaction_id`),
  KEY `user_id` (`user_id`),
  KEY `payment_method_id` (`payment_method_id`),
  KEY `subscription_id` (`subscription_id`),
  KEY `status` (`status`),
  CONSTRAINT `payment_transactions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `payment_transactions_ibfk_2` FOREIGN KEY (`payment_method_id`) REFERENCES `payment_methods` (`id`) ON DELETE CASCADE,
  CONSTRAINT `payment_transactions_ibfk_3` FOREIGN KEY (`subscription_id`) REFERENCES `user_subscriptions` (`id`) ON DELETE
  SET NULL,
    CONSTRAINT `payment_transactions_ibfk_4` FOREIGN KEY (`plan_id`) REFERENCES `subscription_plans` (`id`) ON DELETE
  SET NULL
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;
-- Insert default subscription plans
INSERT IGNORE INTO `subscription_plans` (
    `id`,
    `name`,
    `name_ar`,
    `description`,
    `description_ar`,
    `price`,
    `currency`,
    `duration_days`,
    `level`,
    `max_courses`,
    `is_active`,
    `sort_order`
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
    NULL,
    1,
    1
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
    NULL,
    1,
    2
  );
-- Insert default subscription features
INSERT IGNORE INTO `subscription_features` (
    `id`,
    `title`,
    `title_ar`,
    `description`,
    `description_ar`,
    `icon`,
    `icon_color`,
    `is_active`,
    `sort_order`
  )
VALUES (
    1,
    'Course Access',
    'Course Access',
    'Access to courses based on your plan',
    'Access to courses based on your plan',
    'fas fa-graduation-cap',
    'blue',
    1,
    1
  ),
  (
    2,
    'Progress Tracking',
    'Progress Tracking',
    'Track your learning progress',
    'Track your learning progress',
    'fas fa-chart-line',
    'green',
    1,
    2
  ),
  (
    3,
    'Certificates',
    'Certificates',
    'Download completion certificates',
    'Download completion certificates',
    'fas fa-certificate',
    'purple',
    1,
    3
  ),
  (
    4,
    'Priority Support',
    'Priority Support',
    'Get help faster with priority support',
    'Get help faster with priority support',
    'fas fa-headset',
    'orange',
    1,
    4
  ),
  (
    5,
    'Downloadable Materials',
    'Downloadable Materials',
    'Download course materials for offline access',
    'Download course materials for offline access',
    'fas fa-download',
    'teal',
    1,
    5
  );
-- Link features to plans
INSERT IGNORE INTO `plan_features` (`plan_id`, `feature_id`, `sort_order`)
VALUES (1, 1, 1),
  (1, 2, 2),
  (1, 3, 3),
  (2, 1, 1),
  (2, 2, 2),
  (2, 3, 3),
  (2, 4, 4),
  (2, 5, 5);
-- Insert default FAQs
INSERT IGNORE INTO `subscription_faqs` (
    `id`,
    `question`,
    `question_ar`,
    `answer`,
    `answer_ar`,
    `is_active`,
    `sort_order`
  )
VALUES (
    1,
    'How do I subscribe to a plan?',
    'How do I subscribe to a plan?',
    'Choose a plan from the subscription page and complete the payment process. Your subscription will be activated immediately.',
    'Choose a plan from the subscription page and complete the payment process. Your subscription will be activated immediately.',
    1,
    1
  ),
  (
    2,
    'Can I change my subscription plan?',
    'Can I change my subscription plan?',
    'Yes, you can upgrade or downgrade your plan at any time. Changes will be reflected in your next billing cycle.',
    'Yes, you can upgrade or downgrade your plan at any time. Changes will be reflected in your next billing cycle.',
    1,
    2
  ),
  (
    3,
    'What payment methods do you accept?',
    'What payment methods do you accept?',
    'We accept various payment methods including credit cards, PayPal, and bank transfers.',
    'We accept various payment methods including credit cards, PayPal, and bank transfers.',
    1,
    3
  ),
  (
    4,
    'Can I cancel my subscription anytime?',
    'Can I cancel my subscription anytime?',
    'Yes, you can cancel your subscription at any time. You will continue to have access until the end of your current billing period.',
    'Yes, you can cancel your subscription at any time. You will continue to have access until the end of your current billing period.',
    1,
    4
  ),
  (
    5,
    'Do you offer refunds?',
    'Do you offer refunds?',
    'We offer refunds within 30 days of purchase for eligible subscriptions. Please contact support for assistance.',
    'We offer refunds within 30 days of purchase for eligible subscriptions. Please contact support for assistance.',
    1,
    5
  );
-- Insert default payment methods
INSERT IGNORE INTO `payment_methods` (
    `id`,
    `name`,
    `name_ar`,
    `description`,
    `description_ar`,
    `provider`,
    `provider_config`,
    `processing_fee`,
    `min_amount`,
    `max_amount`,
    `currency`,
    `is_active`,
    `test_mode`,
    `sort_order`
  )
VALUES (
    1,
    'Credit Card',
    'Credit Card',
    'Visa, Mastercard, American Express',
    'Visa, Mastercard, American Express',
    'stripe',
    '{}',
    2.90,
    1.00,
    10000.00,
    'USD',
    1,
    0,
    1
  ),
  (
    2,
    'PayPal',
    'PayPal',
    'Pay with your PayPal account',
    'Pay with your PayPal account',
    'paypal',
    '{}',
    2.90,
    1.00,
    10000.00,
    'USD',
    1,
    0,
    2
  ),
  (
    3,
    'Bank Transfer',
    'Bank Transfer',
    'Direct bank transfer (manual processing)',
    'Direct bank transfer (manual processing)',
    'bank_transfer',
    '{}',
    0.00,
    10.00,
    NULL,
    'USD',
    1,
    0,
    3
  );
