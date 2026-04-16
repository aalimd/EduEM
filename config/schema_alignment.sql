-- Schema alignment updates for EM Edu Platform
-- Apply this after install/fresh_structure.sql to bring the database in line
-- with the current runtime codebase.

-- Courses: support category joins and database-backed HTML course content.
ALTER TABLE `courses`
  ADD COLUMN IF NOT EXISTS `category_id` INT(11) DEFAULT NULL AFTER `category`,
  ADD COLUMN IF NOT EXISTS `html_content` LONGTEXT DEFAULT NULL AFTER `directory_name`;

UPDATE `courses` c
LEFT JOIN `categories` cat ON cat.`name` = c.`category`
SET c.`category_id` = cat.`id`
WHERE c.`category_id` IS NULL
  AND c.`category` IS NOT NULL
  AND cat.`id` IS NOT NULL;

-- Normalize legacy duplicate rows and retire orphaned course entries.
UPDATE `courses` stale
SET stale.`directory_name` = 'AdultFever',
    stale.`title` = 'Fever in Adult',
    stale.`updated_at` = NOW()
WHERE stale.`directory_name` = 'feverinadult'
  AND NOT EXISTS (
    SELECT 1
    FROM (
      SELECT `id` FROM `courses` WHERE `directory_name` = 'AdultFever' LIMIT 1
    ) canonical
  );

UPDATE `courses` stale
SET stale.`is_active` = 0,
    stale.`updated_at` = NOW()
WHERE stale.`directory_name` = 'feverinadult'
  AND EXISTS (
    SELECT 1
    FROM (
      SELECT `id` FROM `courses` WHERE `directory_name` = 'AdultFever' LIMIT 1
    ) canonical
  );

UPDATE `courses` stale
SET stale.`directory_name` = 'Seizures',
    stale.`updated_at` = NOW()
WHERE stale.`directory_name` = 'Seizure'
  AND NOT EXISTS (
    SELECT 1
    FROM (
      SELECT `id` FROM `courses` WHERE `directory_name` = 'Seizures' LIMIT 1
    ) canonical
  );

UPDATE `courses` stale
SET stale.`is_active` = 0,
    stale.`updated_at` = NOW()
WHERE stale.`directory_name` = 'Seizure'
  AND EXISTS (
    SELECT 1
    FROM (
      SELECT `id` FROM `courses` WHERE `directory_name` = 'Seizures' LIMIT 1
    ) canonical
  );

UPDATE `courses` stale
SET stale.`directory_name` = 'BackPainManagement',
    stale.`updated_at` = NOW()
WHERE stale.`directory_name` = 'mybackhurts'
  AND NOT EXISTS (
    SELECT 1
    FROM (
      SELECT `id` FROM `courses` WHERE `directory_name` = 'BackPainManagement' LIMIT 1
    ) canonical
  );

UPDATE `courses` stale
SET stale.`is_active` = 0,
    stale.`updated_at` = NOW()
WHERE stale.`directory_name` = 'mybackhurts'
  AND EXISTS (
    SELECT 1
    FROM (
      SELECT `id` FROM `courses` WHERE `directory_name` = 'BackPainManagement' LIMIT 1
    ) canonical
  );

UPDATE `courses`
SET `is_active` = 0,
    `updated_at` = NOW()
WHERE `directory_name` IN ('rrr', 'testnewname', 'StandardTemplate')
  AND `is_active` <> 0;

UPDATE `courses`
SET `title` = 'Standard Lesson Template (Internal)',
    `description` = 'Internal standardized lesson template for future course authors. Not for student publication.',
    `category` = 'Templates',
    `category_id` = COALESCE((SELECT `id` FROM `categories` WHERE `name` = 'Templates' LIMIT 1), `category_id`),
    `level` = 'beginner',
    `duration_hours` = 1,
    `subscription_level` = 'all',
    `is_free` = 0,
    `is_active` = 0,
    `updated_at` = NOW()
WHERE `directory_name` = 'StandardTemplate';

INSERT INTO `courses` (
  `title`, `description`, `instructor_id`, `category`, `category_id`,
  `level`, `duration_hours`, `price`, `currency`, `directory_name`,
  `subscription_level`, `is_free`, `course_order`, `is_active`, `created_at`, `updated_at`
)
SELECT
  'Allergy and Anaphylaxis',
  'Comprehensive guide to recognizing and managing Anaphylaxis, including Epinephrine administration.',
  1,
  'Emergency Medicine',
  COALESCE((SELECT `id` FROM `categories` WHERE `name` = 'Emergency Medicine' LIMIT 1), 1),
  'beginner',
  1,
  0.00,
  'USD',
  'AllergyAnaphylaxis',
  'free',
  1,
  0,
  1,
  NOW(),
  NOW()
FROM DUAL
WHERE NOT EXISTS (
  SELECT 1 FROM `courses` WHERE `directory_name` = 'AllergyAnaphylaxis'
);

INSERT INTO `courses` (
  `title`, `description`, `instructor_id`, `category`, `category_id`,
  `level`, `duration_hours`, `price`, `currency`, `directory_name`,
  `subscription_level`, `is_free`, `course_order`, `is_active`, `created_at`, `updated_at`
)
SELECT
  'Burn Management',
  'Comprehensive management of thermal, chemical, and electrical burns, including Parkland Formula and ABA referral criteria.',
  1,
  'Emergency Medicine',
  COALESCE((SELECT `id` FROM `categories` WHERE `name` = 'Emergency Medicine' LIMIT 1), 1),
  'advanced',
  3,
  0.00,
  'USD',
  'BurnManagement',
  'free',
  1,
  0,
  1,
  NOW(),
  NOW()
FROM DUAL
WHERE NOT EXISTS (
  SELECT 1 FROM `courses` WHERE `directory_name` = 'BurnManagement'
);

INSERT INTO `courses` (
  `title`, `description`, `instructor_id`, `category`, `category_id`,
  `level`, `duration_hours`, `price`, `currency`, `directory_name`,
  `subscription_level`, `is_free`, `course_order`, `is_active`, `created_at`, `updated_at`
)
SELECT
  'Aortic Dissection',
  'Critical assessment and rapid management of acute aortic dissection.',
  1,
  'Emergency Medicine',
  COALESCE((SELECT `id` FROM `categories` WHERE `name` = 'Emergency Medicine' LIMIT 1), 1),
  'advanced',
  2,
  0.00,
  'USD',
  'AorticDissection',
  'free',
  1,
  0,
  1,
  NOW(),
  NOW()
FROM DUAL
WHERE NOT EXISTS (
  SELECT 1 FROM `courses` WHERE `directory_name` = 'AorticDissection'
);

INSERT INTO `courses` (
  `title`, `description`, `instructor_id`, `category`, `category_id`,
  `level`, `duration_hours`, `price`, `currency`, `directory_name`,
  `subscription_level`, `is_free`, `course_order`, `is_active`, `created_at`, `updated_at`
)
SELECT
  'Acute Coronary Syndrome',
  'Recognition, risk stratification, and early emergency management of acute coronary syndrome.',
  1,
  'Emergency Medicine',
  COALESCE((SELECT `id` FROM `categories` WHERE `name` = 'Emergency Medicine' LIMIT 1), 1),
  'advanced',
  3,
  0.00,
  'USD',
  'AcuteCoronarySyndrome',
  'free',
  1,
  0,
  1,
  NOW(),
  NOW()
FROM DUAL
WHERE NOT EXISTS (
  SELECT 1 FROM `courses` WHERE `directory_name` = 'AcuteCoronarySyndrome'
);

-- Payment methods: admin UI and payment flow both support "manual".
ALTER TABLE `payment_methods`
  MODIFY COLUMN `provider` ENUM('stripe', 'paypal', 'bank_transfer', 'manual', 'cash', 'other') NOT NULL DEFAULT 'other';

-- Payment transactions: runtime stores plan linkage and additional statuses.
ALTER TABLE `payment_transactions`
  ADD COLUMN IF NOT EXISTS `plan_id` INT(11) DEFAULT NULL AFTER `subscription_id`;

UPDATE `payment_transactions` pt
INNER JOIN `user_subscriptions` us ON pt.`subscription_id` = us.`id`
SET pt.`plan_id` = us.`plan_id`
WHERE pt.`plan_id` IS NULL
  AND pt.`subscription_id` IS NOT NULL;

ALTER TABLE `payment_transactions`
  MODIFY COLUMN `status` ENUM('pending', 'processing', 'completed', 'failed', 'cancelled', 'refunded', 'rejected', 'chargeback') NOT NULL DEFAULT 'pending';

-- User subscriptions: payment confirmation writes these fields.
ALTER TABLE `user_subscriptions`
  ADD COLUMN IF NOT EXISTS `amount_paid` DECIMAL(10, 2) DEFAULT 0.00 AFTER `payment_status`,
  ADD COLUMN IF NOT EXISTS `currency` VARCHAR(10) DEFAULT 'USD' AFTER `amount_paid`,
  ADD COLUMN IF NOT EXISTS `transaction_id` VARCHAR(255) DEFAULT NULL AFTER `currency`,
  ADD COLUMN IF NOT EXISTS `notes` TEXT DEFAULT NULL AFTER `transaction_id`;

-- Users: shared-account and 2FA preferences are queried across auth/profile flows.
ALTER TABLE `users`
  ADD COLUMN IF NOT EXISTS `is_shared_account` TINYINT(1) NOT NULL DEFAULT 0 AFTER `role`,
  ADD COLUMN IF NOT EXISTS `two_factor_enabled` TINYINT(1) NOT NULL DEFAULT 0 AFTER `can_change_password`,
  ADD COLUMN IF NOT EXISTS `two_factor_code` VARCHAR(10) DEFAULT NULL AFTER `two_factor_enabled`,
  ADD COLUMN IF NOT EXISTS `two_factor_expires_at` DATETIME DEFAULT NULL AFTER `two_factor_code`,
  ADD COLUMN IF NOT EXISTS `can_change_2fa` TINYINT(1) NOT NULL DEFAULT 1 AFTER `two_factor_expires_at`;

-- Beta acknowledgement storage should exist before auth flows use it.
CREATE TABLE IF NOT EXISTS `user_acknowledgements` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) NOT NULL,
  `ack_key` VARCHAR(100) NOT NULL,
  `ack_version` VARCHAR(50) NOT NULL,
  `acknowledged_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `user_agent` VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_user_ack` (`user_id`, `ack_key`, `ack_version`),
  KEY `idx_ack_key` (`ack_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
