<?php
/**
 * Subscription Management Functions
 * Handles subscription plans, user subscriptions, and course access permissions
 * Compatible with Hostinger shared hosting
 */

require_once __DIR__ . '/../config/env.php';
require_once __DIR__ . '/session_manager.php';
require_once __DIR__ . '/../config/db.php';

$scriptName = basename($_SERVER['SCRIPT_FILENAME'] ?? '');
if (php_sapi_name() !== 'cli' && $scriptName === 'subscription_functions.php') {
    header('Location: ../admin/subscriptions.php');
    exit;
}

// Include auth.php for getSystemSetting function
// Check if it exists to avoid fatal errors
$authFile = __DIR__ . '/auth.php';
if (file_exists($authFile)) {
    require_once $authFile;
}

// Note: Session initialization is handled in auth.php to prevent conflicts
// Do not initialize here as it can cause issues with include order

function getAllowedCourseLevels()
{
    $setting = getSystemSetting('allowed_course_levels', 'beginner, intermediate, advanced');
    return array_map('trim', explode(',', $setting));
}

/**
 * System Settings Cache
 */
$systemSettingsCache = [];

/**
 * Initialize system settings for subscription system
 */
function initializeSubscriptionSettings()
{
    // Only initialize if not already done
    static $initialized = false;
    if ($initialized) {
        return;
    }

    // Initialize database tables if they don't exist
    initializeSystemTables();

    $settings = [
        'subscription_system_enabled' => 'true',
        'default_subscription_plan' => '1',
        'subscription_required_for_registration' => 'false',
        'subscription_activation_required' => 'false',
        'currency' => 'SAR',
        'currency_display_mode' => 'system'
    ];

    foreach ($settings as $key => $value) {
        $current = getSystemSetting($key, null);
        if ($current === null) {
            updateSystemSetting($key, $value);
        }
    }

    $initialized = true;
}

/**
 * Initialize system tables if they don't exist
 */
function initializeSystemTables()
{
    try {
        $db = getDB();
        if ($db === null) {
            error_log("Database connection failed in initializeSystemTables");
            return false;
        }

        // Create user_activation_logs table if it doesn't exist
        $db->exec("CREATE TABLE IF NOT EXISTS user_activation_logs (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            action VARCHAR(50) NOT NULL,
            performed_by INT DEFAULT NULL,
            admin_id INT DEFAULT NULL,
            notes TEXT DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            KEY user_id (user_id),
            KEY performed_by (performed_by),
            KEY admin_id (admin_id)
        )");

        // Create email_templates table if it doesn't exist
        $db->exec("CREATE TABLE IF NOT EXISTS email_templates (
            id INT AUTO_INCREMENT PRIMARY KEY,
            template_key VARCHAR(100) NOT NULL UNIQUE,
            subject VARCHAR(255) NOT NULL,
            body TEXT NOT NULL,
            variables TEXT DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        )");

        $db->exec("CREATE TABLE IF NOT EXISTS pending_registrations (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(255) NOT NULL,
            email VARCHAR(255) NOT NULL,
            password_hash VARCHAR(255) NOT NULL,
            first_name VARCHAR(255) NOT NULL,
            last_name VARCHAR(255) NOT NULL,
            plan_id INT DEFAULT NULL,
            verification_code VARCHAR(10) NOT NULL,
            verification_expires_at DATETIME NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            UNIQUE KEY pending_registrations_username (username),
            UNIQUE KEY pending_registrations_email (email)
        )");

        // Ensure users table has required columns
        $db->exec("ALTER TABLE users
            ADD COLUMN IF NOT EXISTS email_verified TINYINT(1) NOT NULL DEFAULT 0,
            ADD COLUMN IF NOT EXISTS admin_approved TINYINT(1) NOT NULL DEFAULT 0,
            ADD COLUMN IF NOT EXISTS is_active TINYINT(1) NOT NULL DEFAULT 0");

        // Insert default email templates if they don't exist
        $db->exec("INSERT IGNORE INTO email_templates (id, template_key, subject, body, variables) VALUES
            (1, 'email_verification', 'Verify Your Email - Edu EM Platform', 'Hello {first_name},\n\nWelcome to Edu EM Platform! Please verify your email address by entering this code:\n\nVerification Code: {verification_code}\n\nThis code will expire in {expiry_hours} hours.\n\nIf you did not create an account, please ignore this email.\n\nBest regards,\nEdu EM Platform Team', '[\"first_name\", \"verification_code\", \"expiry_hours\"]'),
            (2, 'admin_approval_notification', 'New User Registration Requires Approval', 'Hello Admin,\n\nA new user has registered and completed email verification:\n\nName: {first_name} {last_name}\nEmail: {email}\nRegistration Date: {registration_date}\n\nPlease review and approve the account in the admin panel.\n\nBest regards,\nEdu EM Platform', '[\"first_name\", \"last_name\", \"email\", \"registration_date\"]'),
            (3, 'account_approved', 'Your Account Has Been Approved', 'Hello {first_name},\n\nCongratulations! Your account has been approved and is now active.\n\nYou can now log in and start using Edu EM Platform.\n\nBest regards,\nEdu EM Platform Team', '[\"first_name\"]'),
            (4, 'account_rejected', 'Account Activation Update', 'Hello {first_name},\n\nWe regret to inform you that your account activation request has been reviewed.\n\nIf you have any questions, please contact our support team.\n\nBest regards,\nEdu EM Platform Team', '[\"first_name\"]')");

        $tableCheck = $db->query("SHOW TABLES LIKE 'course_subscription_permissions'");
        if ($tableCheck && $tableCheck->fetch()) {
            $db->exec("ALTER TABLE course_subscription_permissions ADD COLUMN IF NOT EXISTS access_type ENUM('inherit','allow','deny') NOT NULL DEFAULT 'inherit'");
            $db->exec("UPDATE course_subscription_permissions SET access_type = 'allow' WHERE access_type IS NULL OR access_type = ''");
        }

        return true;

    } catch (PDOException $e) {
        error_log("Error initializing system tables: " . $e->getMessage());
        return false;
    }
}

// Initialize settings on first load
initializeSubscriptionSettings();

/**
 * Get supported currencies for the subscription system
 * @return array Array of currency information
 */
function getSupportedCurrencies()
{
    return [
        'USD' => [
            'name' => 'US Dollar',
            'symbol' => '$',
            'name_ar' => 'US Dollar'
        ],
        'EUR' => [
            'name' => 'Euro',
            'symbol' => '€',
            'name_ar' => 'Euro'
        ],
        'GBP' => [
            'name' => 'British Pound',
            'symbol' => '£',
            'name_ar' => 'British Pound'
        ],
        'SAR' => [
            'name' => 'Saudi Riyal',
            'symbol' => 'SAR',
            'name_ar' => 'Saudi Riyal'
        ],
        'AED' => [
            'name' => 'UAE Dirham',
            'symbol' => 'AED',
            'name_ar' => 'UAE Dirham'
        ]
    ];
}

/**
 * Fallback function for getSystemSetting if not defined in auth.php
 * This prevents fatal errors when the function is not available
 */
if (!function_exists('getSystemSetting')) {
    function getSystemSetting($key, $default = null)
    {
        // Use global cache that can be cleared (same as auth.php)
        if (!isset($GLOBALS['_system_settings_cache'])) {
            $GLOBALS['_system_settings_cache'] = [];
        }

        // Check cache first
        if (isset($GLOBALS['_system_settings_cache'][$key])) {
            return $GLOBALS['_system_settings_cache'][$key];
        }

        // Try to get from environment variables first (highest priority)
        $envKey = strtoupper($key);
        $envValue = EnvLoader::get($envKey, null);

        if ($key === 'subscription_system_enabled') {
            if ($envValue === 'true') {
                $GLOBALS['_system_settings_cache'][$key] = $envValue;
                return $envValue;
            }
        } elseif ($envValue !== null) {
            $GLOBALS['_system_settings_cache'][$key] = $envValue;
            return $envValue;
        }

        // If not found in environment, try database
        try {
            $db = getDB();
            if ($db) {
                $stmt = $db->prepare("SELECT setting_value FROM system_settings WHERE setting_key = ?");
                $stmt->execute([$key]);
                $result = $stmt->fetch();
                if ($result) {
                    $value = $result['setting_value'];
                    // Cache the value
                    $GLOBALS['_system_settings_cache'][$key] = $value;
                    return $value;
                }
            }
        } catch (Exception $e) {
            error_log("Error getting system setting from database: " . $e->getMessage());
        }

        // Return default if not found anywhere
        $GLOBALS['_system_settings_cache'][$key] = $default;
        return $default;
    }
}

/**
 * Update system setting value
 * @param string $key Setting key
 * @param mixed $value Setting value
 * @param string $description Optional description
 * @return bool Success status
 */
function updateSystemSetting($key, $value, $description = null)
{
    try {
        $db = getDB();
        if ($db === null) {
            return false;
        }

        // Check if setting exists
        $stmt = $db->prepare("SELECT id FROM system_settings WHERE setting_key = ?");
        $stmt->execute([$key]);
        $exists = $stmt->fetch();

        if ($exists) {
            // Update existing setting
            if ($description) {
                $stmt = $db->prepare("UPDATE system_settings SET setting_value = ?, setting_description = ?, updated_at = NOW() WHERE setting_key = ?");
                $stmt->execute([$value, $description, $key]);
            } else {
                $stmt = $db->prepare("UPDATE system_settings SET setting_value = ?, updated_at = NOW() WHERE setting_key = ?");
                $stmt->execute([$value, $key]);
            }
        } else {
            // Insert new setting
            $stmt = $db->prepare("INSERT INTO system_settings (setting_key, setting_value, setting_description) VALUES (?, ?, ?)");
            $stmt->execute([$key, $value, $description]);
        }

        // Clear cache to ensure fresh data on next read
        clearSystemSettingsCache();

        return true;

    } catch (PDOException $e) {
        error_log("Error updating system setting '{$key}': " . $e->getMessage());
        return false;
    }
}

/**
 * Clear system settings cache
 * This function should be defined in auth.php, but we provide a fallback here
 */
if (!function_exists('clearSystemSettingsCache')) {
    function clearSystemSettingsCache()
    {
        $GLOBALS['_system_settings_cache'] = [];
    }
}

/**
 * Get all system settings as associative array
 * @return array All settings as key => value pairs
 */
function getAllSystemSettings()
{
    try {
        $db = getDB();
        if ($db === null) {
            return [];
        }
        $stmt = $db->query("SELECT setting_key, setting_value FROM system_settings");
        $settings = [];

        while ($row = $stmt->fetch()) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }

        return $settings;

    } catch (PDOException $e) {
        error_log("Error getting all system settings: " . $e->getMessage());
        return [];
    }
}

/**
 * Get all active subscription plans
 */
function getSubscriptionPlans($activeOnly = true, $includeUpcoming = false)
{
    try {
        $db = getDB();
        if ($db === null) {
            return [];
        }
        $dateSql = getPlanDateWindowSql($db, '', $includeUpcoming);
        if ($activeOnly) {
            $stmt = $db->prepare("
                SELECT * FROM subscription_plans
                WHERE is_active = 1
                {$dateSql}
                ORDER BY sort_order, price
            ");
            $stmt->execute();
        } else {
            $stmt = $db->prepare("SELECT * FROM subscription_plans ORDER BY sort_order, price");
            $stmt->execute();
        }
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error getting subscription plans: " . $e->getMessage());
        return [];
    }
}

function getPlanDateWindowSql($db, $alias = '', $includeUpcoming = false)
{
    static $cache = null;
    if ($cache === null) {
        $cache = [
            'start_date' => false,
            'end_date' => false
        ];
        try {
            $stmt = $db->prepare("
                SELECT COLUMN_NAME
                FROM information_schema.columns
                WHERE TABLE_SCHEMA = DATABASE()
                AND TABLE_NAME = 'subscription_plans'
                AND COLUMN_NAME IN ('start_date', 'end_date')
            ");
            $stmt->execute();
            $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
            $cache['start_date'] = in_array('start_date', $columns, true);
            $cache['end_date'] = in_array('end_date', $columns, true);
        } catch (Exception $e) {
            $cache['start_date'] = false;
            $cache['end_date'] = false;
        }
    }
    $prefix = $alias !== '' ? $alias . '.' : '';
    $conditions = [];
    if ($cache['start_date'] && !$includeUpcoming) {
        $conditions[] = "({$prefix}start_date IS NULL OR {$prefix}start_date = '0000-00-00' OR {$prefix}start_date <= CURDATE())";
    }
    if ($cache['end_date']) {
        $conditions[] = "({$prefix}end_date IS NULL OR {$prefix}end_date = '0000-00-00' OR {$prefix}end_date >= CURDATE())";
    }
    if (empty($conditions)) {
        return '';
    }
    return ' AND ' . implode(' AND ', $conditions);
}

function getSubscriptionPaymentStatusOptions($db)
{
    static $options = null;
    if ($options !== null) {
        return $options;
    }
    $options = ['pending', 'paid', 'completed', 'failed', 'refunded'];
    try {
        $stmt = $db->prepare("
            SELECT COLUMN_TYPE
            FROM information_schema.columns
            WHERE TABLE_SCHEMA = DATABASE()
            AND TABLE_NAME = 'user_subscriptions'
            AND COLUMN_NAME = 'payment_status'
            LIMIT 1
        ");
        $stmt->execute();
        $columnType = $stmt->fetchColumn();
        if ($columnType) {
            preg_match_all("/'([^']+)'/", $columnType, $matches);
            if (!empty($matches[1])) {
                $options = $matches[1];
            }
        }
    } catch (Exception $e) {
        $options = ['pending', 'paid', 'completed', 'failed', 'refunded'];
    }
    return $options;
}

function normalizeSubscriptionPaymentStatus($db, $status)
{
    $options = getSubscriptionPaymentStatusOptions($db);
    $normalized = strtolower(trim((string) $status));
    if ($normalized === '') {
        $normalized = 'pending';
    }
    if ($normalized === 'paid' && !in_array('paid', $options, true) && in_array('completed', $options, true)) {
        $normalized = 'completed';
    }
    if ($normalized === 'completed' && !in_array('completed', $options, true) && in_array('paid', $options, true)) {
        $normalized = 'paid';
    }
    if ($normalized === 'refunded' && !in_array('refunded', $options, true)) {
        $normalized = 'failed';
    }
    if (!in_array($normalized, $options, true)) {
        $normalized = in_array('pending', $options, true) ? 'pending' : ($options[0] ?? 'pending');
    }
    return $normalized;
}

function getPaidPaymentStatusValue($db)
{
    $options = getSubscriptionPaymentStatusOptions($db);
    if (in_array('paid', $options, true)) {
        return 'paid';
    }
    if (in_array('completed', $options, true)) {
        return 'completed';
    }
    return $options[0] ?? 'pending';
}

/**
 * Get user's current subscription
 */
function getUserSubscription($userId)
{
    try {
        $db = getDB();
        if ($db === null) {
            return null;
        }
        $dateSql = getPlanDateWindowSql($db, 'sp');
        $stmt = $db->prepare("
            SELECT us.*, sp.name as plan_name, sp.level
            FROM user_subscriptions us
            JOIN subscription_plans sp ON us.plan_id = sp.id
            WHERE us.user_id = ? AND us.status = 'active' AND us.end_date >= CURDATE()
            AND sp.is_active = 1
            {$dateSql}
            ORDER BY us.end_date DESC LIMIT 1
        ");
        $stmt->execute([$userId]);
        $subscription = $stmt->fetch();
        if ($subscription) {
            return $subscription;
        }

        $dateSql = getPlanDateWindowSql($db, 'sp');
        // Second pass: find active subscriptions that may need date repair (never initialized)
        $stmt = $db->prepare("
            SELECT us.*, sp.name as plan_name, sp.level, sp.duration_days
            FROM user_subscriptions us
            JOIN subscription_plans sp ON us.plan_id = sp.id
            WHERE us.user_id = ? AND us.status = 'active'
            AND sp.is_active = 1
            {$dateSql}
            ORDER BY COALESCE(us.end_date, '0000-00-00') DESC, us.created_at DESC, us.id DESC
            LIMIT 1
        ");
        $stmt->execute([$userId]);
        $subscription = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($subscription) {
            $today = date('Y-m-d');
            $endDate = $subscription['end_date'] ?? null;

            // If end_date exists and is in the past, this subscription is genuinely expired — mark it so
            if (!empty($endDate) && $endDate !== '0000-00-00' && strtotime($endDate) < strtotime($today)) {
                $stmt = $db->prepare("UPDATE user_subscriptions SET status = 'expired', updated_at = NOW() WHERE id = ?");
                $stmt->execute([$subscription['id']]);
                // Fall through to check users table below
            } else {
                // Only repair if end_date was never set (NULL or 0000-00-00)
                $needsDateRepair = empty($endDate) || $endDate === '0000-00-00';

                if ($needsDateRepair) {
                    $startDate = $subscription['start_date'] ?? null;
                    $createdAt = $subscription['created_at'] ?? null;
                    $durationDays = (int) ($subscription['duration_days'] ?? 0);

                    if (empty($startDate) || $startDate === '0000-00-00') {
                        $startDate = $createdAt ? date('Y-m-d', strtotime($createdAt)) : $today;
                    }

                    if ($durationDays <= 0) {
                        $durationDays = 30;
                    }

                    $endDate = date('Y-m-d', strtotime($startDate . ' + ' . $durationDays . ' days'));

                    try {
                        $db->beginTransaction();

                        $stmt = $db->prepare("UPDATE user_subscriptions SET start_date = ?, end_date = ?, status = 'active', updated_at = NOW() WHERE id = ?");
                        $stmt->execute([$startDate, $endDate, $subscription['id']]);

                        // Expire any other active subscriptions for this user
                        $stmt = $db->prepare("UPDATE user_subscriptions SET status = 'expired', updated_at = NOW() WHERE user_id = ? AND status = 'active' AND id <> ?");
                        $stmt->execute([$userId, $subscription['id']]);

                        $stmt = $db->prepare("UPDATE users SET subscription_status = 'active', current_plan_id = ?, subscription_end_date = ? WHERE id = ?");
                        $stmt->execute([(int) $subscription['plan_id'], $endDate, $userId]);

                        $db->commit();
                    } catch (Exception $e) {
                        if ($db->inTransaction()) {
                            $db->rollBack();
                        }
                        throw $e;
                    }

                    $dateSql = getPlanDateWindowSql($db, 'sp');
                    $stmt = $db->prepare("
                    SELECT us.*, sp.name as plan_name, sp.level
                    FROM user_subscriptions us
                    JOIN subscription_plans sp ON us.plan_id = sp.id
                    WHERE us.id = ?
                    AND sp.is_active = 1
                    {$dateSql}
                    LIMIT 1
                ");
                    $stmt->execute([$subscription['id']]);
                    return $stmt->fetch();
                } // end needsDateRepair

                // Dates are set and valid, return the subscription directly
                return $subscription;
            } // end else (not expired)
        } // end if subscription found

        $stmt = $db->prepare("SELECT subscription_status, current_plan_id FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $userRow = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$userRow || ($userRow['subscription_status'] ?? '') !== 'active') {
            return null;
        }

        $planId = (int) ($userRow['current_plan_id'] ?? 0);
        if ($planId <= 0) {
            return null;
        }

        $dateSql = getPlanDateWindowSql($db);
        $stmt = $db->prepare("
            SELECT id, name, price, duration_days, is_active
            FROM subscription_plans
            WHERE id = ?
            AND is_active = 1
            {$dateSql}
        ");
        $stmt->execute([$planId]);
        $plan = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$plan) {
            return null;
        }

        $planPrice = (float) ($plan['price'] ?? 0);
        if ($planPrice <= 0) {
            // Check if user already has an active subscription for this plan to prevent duplicates
            $stmt = $db->prepare("SELECT id FROM user_subscriptions WHERE user_id = ? AND plan_id = ? AND status = 'active' AND end_date >= CURDATE() LIMIT 1");
            $stmt->execute([$userId, $planId]);
            if ($stmt->fetch()) {
                // Already has an active subscription for this plan
                $stmt = $db->prepare("
                    SELECT us.*, sp.name as plan_name, sp.level
                    FROM user_subscriptions us
                    JOIN subscription_plans sp ON us.plan_id = sp.id
                    WHERE us.user_id = ? AND us.plan_id = ? AND us.status = 'active' AND us.end_date >= CURDATE()
                    ORDER BY us.end_date DESC LIMIT 1
                ");
                $stmt->execute([$userId, $planId]);
                return $stmt->fetch();
            }

            if (createUserSubscription($userId, $planId, getPaidPaymentStatusValue($db))) {
                $stmt = $db->prepare("
                    SELECT us.*, sp.name as plan_name, sp.level
                    FROM user_subscriptions us
                    JOIN subscription_plans sp ON us.plan_id = sp.id
                    WHERE us.user_id = ? AND us.status = 'active' AND us.end_date >= CURDATE()
                    ORDER BY us.end_date DESC LIMIT 1
                ");
                $stmt->execute([$userId]);
                return $stmt->fetch();
            }
            return null;
        }

        $stmt = $db->prepare("
            SELECT id
            FROM payment_transactions
            WHERE user_id = ? AND status = 'completed'
            AND (subscription_id IS NOT NULL OR description LIKE ?)
            AND amount >= ?
            ORDER BY created_at DESC
            LIMIT 1
        ");
        $stmt->execute([$userId, '%' . ($plan['name'] ?? '') . '%', $planPrice]);
        $transactionId = $stmt->fetchColumn();

        if ($transactionId && createUserSubscription($userId, $planId, getPaidPaymentStatusValue($db))) {
            $stmt = $db->prepare("
                SELECT us.*, sp.name as plan_name, sp.level
                FROM user_subscriptions us
                JOIN subscription_plans sp ON us.plan_id = sp.id
                WHERE us.user_id = ? AND us.status = 'active' AND us.end_date >= CURDATE()
                ORDER BY us.end_date DESC LIMIT 1
            ");
            $stmt->execute([$userId]);
            $subscription = $stmt->fetch();
            if ($subscription) {
                $stmt = $db->prepare("UPDATE payment_transactions SET subscription_id = ? WHERE id = ? AND subscription_id IS NULL");
                $stmt->execute([$subscription['id'], $transactionId]);
            }
            return $subscription;
        }

        return null;
    } catch (PDOException $e) {
        error_log("Error getting user subscription: " . $e->getMessage());
        return null;
    }
}

/**
 * Check if there are any active payment methods available
 */
function hasActivePaymentMethods()
{
    try {
        $db = getDB();
        if ($db === null) {
            return false;
        }
        $stmt = $db->prepare("SELECT COUNT(*) as count FROM payment_methods WHERE is_active = 1");
        $stmt->execute();
        $result = $stmt->fetch();
        return $result['count'] > 0;
    } catch (PDOException $e) {
        error_log("Error checking active payment methods: " . $e->getMessage());
        return false;
    }
}

/**
 * Create a user subscription
 */
function createUserSubscription($userId, $planId, $paymentStatus = 'pending')
{
    try {
        $db = getDB();
        if ($db === null) {
            return false;
        }

        $dateSql = getPlanDateWindowSql($db);
        $stmt = $db->prepare("
            SELECT * FROM subscription_plans
            WHERE id = ?
            AND is_active = 1
            {$dateSql}
        ");
        $stmt->execute([$planId]);
        $plan = $stmt->fetch();

        if (!$plan) {
            return false;
        }

        $normalizedStatus = normalizeSubscriptionPaymentStatus($db, $paymentStatus);

        $planPrice = (float) ($plan['price'] ?? 0);
        $paidValue = getPaidPaymentStatusValue($db);
        if ($planPrice > 0 && $normalizedStatus !== $paidValue) {
            return false;
        }

        $startDate = date('Y-m-d');
        $durationDays = (int) ($plan['duration_days'] ?? 0);
        if ($durationDays <= 0) {
            $durationDays = 30;
        }
        $endDate = date('Y-m-d', strtotime($startDate . ' + ' . $durationDays . ' days'));

        $stmt = $db->prepare("
            INSERT INTO user_subscriptions (user_id, plan_id, start_date, end_date, status, payment_status, created_at, updated_at)
            VALUES (?, ?, ?, ?, 'active', ?, NOW(), NOW())
        ");
        $stmt->execute([$userId, $planId, $startDate, $endDate, $normalizedStatus]);

        $stmt = $db->prepare("
            UPDATE users SET subscription_status = 'active', current_plan_id = ?, subscription_end_date = ?
            WHERE id = ?
        ");
        $stmt->execute([$planId, $endDate, $userId]);

        return true;
    } catch (PDOException $e) {
        error_log("Error creating user subscription: " . $e->getMessage());
        return false;
    }
}

function processPaymentStatusUpdate($transactionId, $status, $adminId, $options = [])
{
    $db = getDB();
    if ($db === null) {
        return ['success' => false, 'message' => 'Database connection failed.'];
    }

    $validStatuses = ['pending', 'processing', 'completed', 'failed', 'cancelled', 'refunded', 'rejected', 'chargeback'];
    if (!in_array($status, $validStatuses, true)) {
        return ['success' => false, 'message' => 'Invalid status.'];
    }

    $stmt = $db->prepare("
        SELECT pt.*, pm.provider, pm.name as payment_method_name,
               u.id as user_id, u.email, u.first_name, u.last_name, u.current_plan_id,
               sp.name as plan_name
        FROM payment_transactions pt
        LEFT JOIN payment_methods pm ON pt.payment_method_id = pm.id
        LEFT JOIN users u ON pt.user_id = u.id
        LEFT JOIN subscription_plans sp ON pt.plan_id = sp.id
        WHERE pt.id = ?
    ");
    $stmt->execute([$transactionId]);
    $transaction = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$transaction) {
        return ['success' => false, 'message' => 'Transaction not found.'];
    }

    $userId = (int) ($transaction['user_id'] ?? 0);
    $planId = (int) ($transaction['plan_id'] ?? $transaction['current_plan_id'] ?? 0);
    $fullName = trim(($transaction['first_name'] ?? '') . ' ' . ($transaction['last_name'] ?? ''));

    if ($status === 'completed') {
        if ($userId <= 0) {
            return ['success' => false, 'message' => 'Invalid user for this transaction.'];
        }

        if ($planId <= 0 && !empty($transaction['subscription_id'])) {
            $stmt = $db->prepare("SELECT plan_id FROM user_subscriptions WHERE id = ?");
            $stmt->execute([(int) $transaction['subscription_id']]);
            $planId = (int) ($stmt->fetchColumn() ?: 0);
        }

        if ($planId <= 0 && !empty($transaction['description'])) {
            $planName = '';
            if (preg_match('/Subscription to\s+(.*)$/i', $transaction['description'], $matches)) {
                $planName = trim($matches[1]);
            }
            if ($planName !== '') {
                $stmt = $db->prepare("SELECT id FROM subscription_plans WHERE name = ? OR name_ar = ? LIMIT 1");
                $stmt->execute([$planName, $planName]);
                $planId = (int) ($stmt->fetchColumn() ?: 0);
            }
        }

        if ($planId <= 0) {
            return ['success' => true, 'message' => 'Transaction updated, but subscription plan is missing for activation.'];
        }

        try {
            $db->beginTransaction();

            $stmt = $db->prepare("SELECT id FROM user_subscriptions WHERE user_id = ? AND plan_id = ? AND status = 'active' AND end_date >= CURDATE() ORDER BY id DESC LIMIT 1");
            $stmt->execute([$userId, $planId]);
            $subscriptionId = $stmt->fetchColumn();

            if (!$subscriptionId && function_exists('createUserSubscription')) {
                $created = createUserSubscription($userId, $planId, 'paid');
                if (!$created) {
                    throw new Exception('Subscription creation failed. Check plan status.');
                }
                $stmt = $db->prepare("SELECT id FROM user_subscriptions WHERE user_id = ? AND plan_id = ? AND status = 'active' ORDER BY id DESC LIMIT 1");
                $stmt->execute([$userId, $planId]);
                $subscriptionId = $stmt->fetchColumn();
            }

            if (!$subscriptionId) {
                throw new Exception('Subscription record not found after confirmation.');
            }

            $stmt = $db->prepare("UPDATE payment_transactions SET status = ?, processed_at = COALESCE(processed_at, NOW()), subscription_id = ?, updated_at = NOW() WHERE id = ?");
            $stmt->execute([$status, $subscriptionId, $transactionId]);

            // Update user_subscriptions with payment details
            $stmt = $db->prepare("UPDATE user_subscriptions SET status = 'active', payment_status = 'paid', amount_paid = ?, currency = ?, transaction_id = ?, updated_at = NOW() WHERE id = ?");
            $stmt->execute([$transaction['amount'], $transaction['currency'], $transactionId, $subscriptionId]);

            $stmt = $db->prepare("UPDATE users SET is_active = 1, admin_approved = 1, subscription_status = 'active', current_plan_id = ? WHERE id = ?");
            $stmt->execute([$planId, $userId]);

            $stmt = $db->prepare("INSERT INTO user_activation_logs (user_id, action, performed_by, notes) VALUES (?, 'approved', ?, 'Payment confirmed')");
            $stmt->execute([$userId, $adminId]);

            if (function_exists('sendAccountActivatedEmail') && !empty($transaction['email'])) {
                sendAccountActivatedEmail($transaction['email'], $fullName ?: 'User');
            }
            if (function_exists('sendEmail')) {
                if (!empty($transaction['email'])) {
                    $subject = 'Subscription activated';
                    $body = "<p>Your payment was confirmed and your subscription is now active.</p>
                        <p><strong>Transaction ID:</strong> " . htmlspecialchars($transaction['transaction_id'] ?? 'N/A') . "</p>";
                    $message = function_exists('buildEmailLayout')
                        ? buildEmailLayout('Subscription Activated', "Hello {$fullName}", $body, '', '', '#16a34a', 'Subscription activated')
                        : $body;
                    sendEmail($transaction['email'], $subject, $message);
                }

                $adminEmail = getSystemSetting('admin_email', '');
                if (empty($adminEmail)) {
                    $adminEmail = getSystemSetting('support_email', '');
                }
                if (!empty($adminEmail)) {
                    $subject = 'Payment confirmed';
                    $adminBody = "<p>Subscription activated after payment confirmation.</p>
                        <p><strong>Student:</strong> " . htmlspecialchars($fullName ?: 'User') . "</p>
                        <p><strong>Email:</strong> " . htmlspecialchars($transaction['email'] ?? 'N/A') . "</p>
                        <p><strong>Plan:</strong> " . htmlspecialchars($transaction['plan_name'] ?? 'Subscription') . "</p>
                        <p><strong>Transaction ID:</strong> " . htmlspecialchars($transaction['transaction_id'] ?? 'N/A') . "</p>";
                    $message = function_exists('buildEmailLayout')
                        ? buildEmailLayout('Payment Confirmed', 'Admin Notification', $adminBody, '', '', '#0ea5e9', 'Payment confirmed')
                        : $adminBody;
                    sendEmail($adminEmail, $subject, $message);
                }
            }

            $db->commit();
        } catch (Exception $activationError) {
            if ($db && $db->inTransaction()) {
                $db->rollBack();
            }
            return ['success' => false, 'message' => $activationError->getMessage()];
        }
    } else {
        $stmt = $db->prepare("UPDATE payment_transactions SET status = ?, updated_at = NOW() WHERE id = ?");
        $stmt->execute([$status, $transactionId]);

        if ($userId > 0) {
            if (in_array($status, ['failed', 'rejected', 'refunded', 'chargeback'], true)) {
                $stmt = $db->prepare("UPDATE users SET is_active = 0, admin_approved = 0, subscription_status = 'pending' WHERE id = ?");
                $stmt->execute([$userId]);

                $stmt = $db->prepare("INSERT INTO user_activation_logs (user_id, action, performed_by, notes) VALUES (?, 'rejected', ?, 'Payment not confirmed')");
                $stmt->execute([$userId, $adminId]);
            }

            if (in_array($status, ['failed', 'cancelled', 'refunded', 'rejected', 'chargeback'], true) && function_exists('sendEmail') && !empty($transaction['email'])) {
                $subject = 'Payment Not Confirmed';
                $body = "<p>We could not confirm your payment.</p>
                    <p>Please contact support if you have already paid.</p>";
                $message = function_exists('buildEmailLayout')
                    ? buildEmailLayout('Payment Not Confirmed', 'Hello', $body, '', '', '#dc2626', 'Payment not confirmed')
                    : $body;
                sendEmail($transaction['email'], $subject, $message);
            }
        }
    }

    if (file_exists(__DIR__ . '/audit_log.php')) {
        require_once __DIR__ . '/audit_log.php';
        if (class_exists('AuditLog')) {
            AuditLog::logSystemAction('payment_status_updated', $adminId, [
                'transaction_id' => $transactionId,
                'status' => $status,
                'user_id' => $userId
            ]);
        }
    }

    return ['success' => true, 'message' => 'Transaction status updated successfully.'];
}

/**
 * Check if user has access to a specific course based on their subscription
 * Enhanced with course_subscription_permissions table support
 */
function hasAccessToCourse($userId, $courseId)
{
    try {
        $db = getDB();
        if ($db === null) {
            return false;
        }

        $userId = (int) $userId;
        $courseId = (int) $courseId;
        if ($courseId <= 0) {
            return false;
        }

        // Get course details
        $stmt = $db->prepare("SELECT subscription_level, is_free, is_active FROM courses WHERE id = ?");
        $stmt->execute([$courseId]);
        $course = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$course || (int) ($course['is_active'] ?? 0) !== 1) {
            return false; // Course not found
        }

        // Check if subscription system is enabled
        $subscriptionSystemEnabled = getSystemSetting('subscription_system_enabled', 'true') === 'true';
        if (!$subscriptionSystemEnabled) {
            // When subscriptions are disabled, all active courses are accessible.
            return true;
        }

        // Course access for anonymous users is limited to explicitly free courses.
        if ($userId <= 0) {
            return ($course['is_free'] == 1 || $course['subscription_level'] == 'free');
        }

        // Enforce account activation state before checking subscription entitlements.
        static $userStatusCache = [];
        if (!array_key_exists($userId, $userStatusCache)) {
            $stmt = $db->prepare("
                SELECT role, is_active, email_verified, admin_approved, subscription_status, current_plan_id, subscription_end_date
                FROM users
                WHERE id = ?
                LIMIT 1
            ");
            $stmt->execute([$userId]);
            $userStatusCache[$userId] = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
        }
        $userStatus = $userStatusCache[$userId];
        if (!$userStatus) {
            return false;
        }

        $role = strtolower((string) ($userStatus['role'] ?? ''));
        if ($role === 'admin') {
            return true;
        }
        if ($role !== 'student') {
            return false;
        }
        if (
            (int) ($userStatus['is_active'] ?? 0) !== 1 ||
            (int) ($userStatus['email_verified'] ?? 0) !== 1 ||
            (int) ($userStatus['admin_approved'] ?? 0) !== 1
        ) {
            return false;
        }

        // Activated student accounts can always access explicitly free courses.
        if ($course['is_free'] == 1 || $course['subscription_level'] == 'free') {
            return true;
        }

        // Strict active-subscription lookup for access control.
        $dateSql = getPlanDateWindowSql($db, 'sp');
        $stmt = $db->prepare("
            SELECT us.id, us.plan_id, us.end_date, us.status, sp.level
            FROM user_subscriptions us
            JOIN subscription_plans sp ON us.plan_id = sp.id
            WHERE us.user_id = ?
            AND us.status = 'active'
            AND us.end_date >= CURDATE()
            AND sp.is_active = 1
            {$dateSql}
            ORDER BY us.end_date DESC, us.id DESC
            LIMIT 1
        ");
        $stmt->execute([$userId]);
        $subscription = $stmt->fetch(PDO::FETCH_ASSOC);

        // Legacy fallback: trust users table only when it has a non-expired end date.
        if (!$subscription) {
            $legacyStatus = strtolower((string) ($userStatus['subscription_status'] ?? ''));
            $legacyPlanId = (int) ($userStatus['current_plan_id'] ?? 0);
            $legacyEndRaw = (string) ($userStatus['subscription_end_date'] ?? '');
            $legacyEndTs = $legacyEndRaw !== '' ? strtotime($legacyEndRaw) : false;
            $todayStartTs = strtotime(date('Y-m-d 00:00:00'));

            if (
                $legacyStatus !== 'active' ||
                $legacyPlanId <= 0 ||
                $legacyEndTs === false ||
                $legacyEndTs < $todayStartTs
            ) {
                return false;
            }

            $dateSql = getPlanDateWindowSql($db);
            $stmt = $db->prepare("
                SELECT id, level
                FROM subscription_plans
                WHERE id = ?
                AND is_active = 1
                {$dateSql}
                LIMIT 1
            ");
            $stmt->execute([$legacyPlanId]);
            $legacyPlan = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$legacyPlan) {
                return false;
            }

            $subscription = [
                'id' => null,
                'plan_id' => (int) $legacyPlan['id'],
                'level' => (string) ($legacyPlan['level'] ?? ''),
                'status' => 'active',
                'end_date' => date('Y-m-d', $legacyEndTs)
            ];
        }

        if (!$subscription) {
            return false; // No active subscription
        }

        $subscriptionPlanId = (int) ($subscription['plan_id'] ?? 0);
        if ($subscriptionPlanId <= 0) {
            return false;
        }

        $stmt = $db->prepare("SELECT access_type FROM course_subscription_permissions WHERE course_id = ? AND plan_id = ? LIMIT 1");
        $stmt->execute([$courseId, $subscriptionPlanId]);
        $planAccess = $stmt->fetch();

        if ($planAccess && $planAccess['access_type'] === 'deny') {
            return false;
        }

        if ($planAccess && $planAccess['access_type'] === 'allow') {
            return true;
        }

        $stmt = $db->prepare("SELECT COUNT(*) FROM course_subscription_permissions WHERE course_id = ? AND access_type IN ('allow','deny')");
        $stmt->execute([$courseId]);
        $hasExplicitPermissions = (int) $stmt->fetchColumn() > 0;
        if ($hasExplicitPermissions) {
            return false;
        }

        $levelHierarchy = [
            'trial' => 1,
            'free' => 1,
            'basic' => 2,
            'intermediate' => 3,
            'advanced' => 4,
            'premium' => 4,
            'enterprise' => 5,
            'vip' => 5,
            'all' => 0
        ];

        $courseLevelKey = strtolower((string) ($course['subscription_level'] ?? ''));
        if ($courseLevelKey === '') {
            return false;
        }
        if ($courseLevelKey === 'all') {
            // Any active subscription may access "all" level courses.
            return true;
        }
        if (!array_key_exists($courseLevelKey, $levelHierarchy)) {
            return false;
        }
        $courseLevel = $levelHierarchy[$courseLevelKey];
        $planLevelKey = strtolower((string) ($subscription['level'] ?? ''));
        if (!$planLevelKey && $subscriptionPlanId > 0) {
            $stmt = $db->prepare("SELECT level FROM subscription_plans WHERE id = ?");
            $stmt->execute([$subscriptionPlanId]);
            $planRow = $stmt->fetch();
            $planLevelKey = strtolower((string) ($planRow['level'] ?? ''));
        }
        if (!array_key_exists($planLevelKey, $levelHierarchy)) {
            return false;
        }
        $planLevel = $levelHierarchy[$planLevelKey];

        return $planLevel >= $courseLevel;

    } catch (PDOException $e) {
        error_log("Error checking course access: " . $e->getMessage());
        return false;
    }
}

/**
 * Assign a subscription plan to a user
 */
function assignUserSubscription($userId, $planId, $source = 'admin')
{
    try {
        return createUserSubscription($userId, $planId, 'paid');

    } catch (PDOException $e) {
        error_log("Error assigning user subscription: " . $e->getMessage());
        return false;
    } catch (Exception $e) {
        return false;
    }
}

/**
 * Get user's subscription history
 */
function getUserSubscriptionHistory($userId)
{
    try {
        $db = getDB();
        if ($db === null) {
            return [];
        }

        $stmt = $db->prepare("
            SELECT us.*, sp.name, sp.level, sp.price, sp.currency
            FROM user_subscriptions us
            JOIN subscription_plans sp ON us.plan_id = sp.id
            WHERE us.user_id = ?
            ORDER BY us.created_at DESC
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll();

    } catch (PDOException $e) {
        error_log("Error getting user subscription history: " . $e->getMessage());
        return [];
    }
}

/**
 * Cancel user's subscription
 */
function cancelUserSubscription($subscriptionId, $userId = null)
{
    try {
        $db = getDB();
        if ($db === null) {
            return false;
        }

        // Get the user_id from the subscription if not provided
        $actualUserId = $userId;
        if (!$actualUserId) {
            $stmt = $db->prepare("SELECT user_id FROM user_subscriptions WHERE id = ?");
            $stmt->execute([$subscriptionId]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $actualUserId = $row ? (int) $row['user_id'] : null;
        }

        // Cancel the subscription
        if ($userId) {
            $stmt = $db->prepare("UPDATE user_subscriptions SET status = 'cancelled', updated_at = NOW() WHERE id = ? AND user_id = ?");
            $stmt->execute([$subscriptionId, $userId]);
        } else {
            $stmt = $db->prepare("UPDATE user_subscriptions SET status = 'cancelled', updated_at = NOW() WHERE id = ?");
            $stmt->execute([$subscriptionId]);
        }

        $cancelled = $stmt->rowCount() > 0;

        // Also update the users table so the user loses access immediately
        if ($cancelled && $actualUserId) {
            // Only reset users table if the user has no other active subscriptions
            $stmt = $db->prepare("SELECT COUNT(*) as cnt FROM user_subscriptions WHERE user_id = ? AND status = 'active' AND end_date >= CURDATE() AND id <> ?");
            $stmt->execute([$actualUserId, $subscriptionId]);
            $otherActive = (int) $stmt->fetch(PDO::FETCH_ASSOC)['cnt'];

            if ($otherActive === 0) {
                $stmt = $db->prepare("UPDATE users SET subscription_status = 'cancelled', current_plan_id = NULL, subscription_end_date = NULL WHERE id = ?");
                $stmt->execute([$actualUserId]);
            }
        }

        return $cancelled;

    } catch (PDOException $e) {
        error_log("Error cancelling subscription: " . $e->getMessage());
        return false;
    }
}

/**
 * Get subscription features
 */
function getSubscriptionFeatures()
{
    try {
        $db = getDB();
        if ($db === null) {
            return [];
        }
        $stmt = $db->prepare("SELECT * FROM subscription_features WHERE is_active = 1 ORDER BY sort_order");
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error getting subscription features: " . $e->getMessage());
        return [];
    }
}

/**
 * Get subscription FAQs
 */
function getSubscriptionFaqs()
{
    try {
        $db = getDB();
        if ($db === null) {
            return [];
        }
        $stmt = $db->prepare("SELECT * FROM subscription_faqs ORDER BY sort_order");
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Error getting subscription FAQs: " . $e->getMessage());
        return [];
    }
}

/**
 * Check if subscription system is enabled
 * @return bool True if subscription system is enabled
 */
function isSubscriptionSystemEnabled()
{
    try {
        $envSetting = EnvLoader::get('SUBSCRIPTION_SYSTEM_ENABLED', null);
        if ($envSetting === 'true') {
            return true;
        }

        $db = getDB();
        if ($db) {
            $stmt = $db->prepare("SELECT setting_value FROM system_settings WHERE setting_key = ?");
            $stmt->execute(['subscription_system_enabled']);
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($result && ($result['setting_value'] ?? '') === 'true') {
                return true;
            }
        }

        return $envSetting === 'true';
    } catch (Exception $e) {
        error_log("Error checking subscription system status: " . $e->getMessage());
        return false; // Default to disabled if error
    }
}

/**
 * Get all courses (subscription system disabled - returns all active courses)
 * @return array Array of all active courses
 */
function getAllCourses()
{
    try {
        $db = getDB();
        if (!$db) {
            error_log('Database connection failed in getAllCourses');
            return [];
        }

        $stmt = $db->prepare("
            SELECT id, title, description, category, level, duration_hours,
                   directory_name, is_active, created_at, updated_at
            FROM courses
            WHERE is_active = 1
            ORDER BY category, title
        ");
        $stmt->execute();
        $courses = $stmt->fetchAll();

        // Add default values for subscription system compatibility
        foreach ($courses as &$course) {
            $course['has_access'] = true; // All courses accessible
            $course['enrolled'] = false; // Will be set by calling code
            $course['completed'] = false; // Will be set by calling code
        }

        return $courses;

    } catch (Exception $e) {
        error_log("Error getting all courses: " . $e->getMessage());
        return [];
    }
}

/**
 * Get subscription statistics
 */
function getSubscriptionStatistics()
{
    try {
        $db = getDB();
        if ($db === null) {
            return [
                'total_subscriptions' => 0,
                'active_subscriptions' => 0,
                'total_active' => 0,
                'total_revenue' => 0,
                'plans' => []
            ];
        }

        // Total subscriptions
        $stmt = $db->query("SELECT COUNT(*) as total FROM user_subscriptions");
        $totalSubscriptions = $stmt->fetch()['total'];

        // Active subscriptions
        $stmt = $db->query("SELECT COUNT(*) as active FROM user_subscriptions WHERE status = 'active' AND end_date >= CURDATE()");
        $activeSubscriptions = $stmt->fetch()['active'];

        // Total revenue
        $stmt = $db->query("SELECT SUM(amount_paid) as revenue FROM user_subscriptions WHERE payment_status IN ('paid','completed')");
        $totalRevenue = $stmt->fetch()['revenue'] ?: 0;

        // Plans statistics with keys expected by admin UI
        $stmt = $db->query("
            SELECT sp.id, sp.name, sp.price, sp.currency,
                   COUNT(us.id) as active_users,
                   COALESCE(SUM(us.amount_paid), 0) as revenue
            FROM subscription_plans sp
            LEFT JOIN user_subscriptions us ON sp.id = us.plan_id AND us.status = 'active' AND us.end_date >= CURDATE()
            GROUP BY sp.id, sp.name, sp.price, sp.currency
            ORDER BY active_users DESC
        ");
        $plans = $stmt->fetchAll();

        return [
            'total_subscriptions' => $totalSubscriptions,
            'active_subscriptions' => $activeSubscriptions,
            'total_active' => $activeSubscriptions,  // Alias for admin UI compatibility
            'total_revenue' => $totalRevenue,
            'plans' => $plans
        ];

    } catch (PDOException $e) {
        error_log("Error getting subscription statistics: " . $e->getMessage());
        return [
            'total_subscriptions' => 0,
            'active_subscriptions' => 0,
            'total_active' => 0,
            'total_revenue' => 0,
            'plans' => []
        ];
    }
}

/**
 * Get a single subscription plan by ID
 * @param int $planId Plan ID
 * @return array|null Plan data or null if not found
 */
function getSubscriptionPlan($planId, $activeOnly = true)
{
    try {
        $db = getDB();
        if ($db === null) {
            return null;
        }
        if ($activeOnly) {
            $dateSql = getPlanDateWindowSql($db);
            $stmt = $db->prepare("
                SELECT * FROM subscription_plans
                WHERE id = ?
                AND is_active = 1
                {$dateSql}
            ");
            $stmt->execute([$planId]);
        } else {
            $stmt = $db->prepare("SELECT * FROM subscription_plans WHERE id = ?");
            $stmt->execute([$planId]);
        }
        return $stmt->fetch(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        error_log("Error getting subscription plan: " . $e->getMessage());
        return null;
    }
}

/**
 * Get user subscription statistics
 * @param int $userId User ID
 * @return array User subscription statistics
 */
function getUserSubscriptionStats($userId)
{
    try {
        $db = getDB();
        if ($db === null) {
            return [
                'total_subscriptions' => 0,
                'active_subscription' => null,
                'total_spent' => 0,
                'last_subscription_date' => null
            ];
        }

        // Total subscriptions count
        $stmt = $db->prepare("SELECT COUNT(*) as total FROM user_subscriptions WHERE user_id = ?");
        $stmt->execute([$userId]);
        $totalSubscriptions = $stmt->fetch()['total'];

        // Active subscription
        $activeSubscription = getUserSubscription($userId);

        // Total spent
        $stmt = $db->prepare("SELECT SUM(amount_paid) as total FROM user_subscriptions WHERE user_id = ? AND payment_status IN ('paid','completed')");
        $stmt->execute([$userId]);
        $totalSpent = $stmt->fetch()['total'] ?: 0;

        // Last subscription date
        $stmt = $db->prepare("SELECT MAX(created_at) as last_date FROM user_subscriptions WHERE user_id = ?");
        $stmt->execute([$userId]);
        $lastDate = $stmt->fetch()['last_date'];

        return [
            'total_subscriptions' => $totalSubscriptions,
            'active_subscription' => $activeSubscription,
            'total_spent' => $totalSpent,
            'last_subscription_date' => $lastDate
        ];

    } catch (PDOException $e) {
        error_log("Error getting user subscription stats: " . $e->getMessage());
        return [
            'total_subscriptions' => 0,
            'active_subscription' => null,
            'total_spent' => 0,
            'last_subscription_date' => null
        ];
    }
}

function getDisplayCurrency($planCurrency = null)
{
    $displayMode = getSystemSetting('currency_display_mode', 'system');
    $systemCurrency = getSystemSetting('currency', 'USD');
    if ($displayMode === 'system') {
        return $systemCurrency;
    }
    return $planCurrency ?: $systemCurrency;
}

/**
 * Format currency amount with currency symbol
 * @param float $amount Amount to format
 * @param string $currency Currency code (default: USD)
 * @return string Formatted currency string
 */
function formatCurrency($amount, $currency = 'USD')
{
    // Define currency symbols
    $symbols = [
        'USD' => '$',
        'EUR' => '€',
        'GBP' => '£',
        'SAR' => 'SAR',
        'EGP' => 'EGP',
        'AED' => 'AED'
    ];

    $symbol = $symbols[$currency] ?? $currency;

    // Handle different currencies and their formatting
    switch ($currency) {
        case 'SAR':
        case 'EGP':
        case 'AED':
            // Regional currencies - standard formatting
            return number_format($amount, 2, '.', ',') . ' ' . $symbol;

        default:
            // Standard Western currencies
            return $symbol . number_format($amount, 2);
    }
}

/**
 * Get features for a specific plan
 * @param array $plan Plan data array
 * @return array Array of feature strings
 */
function getPlanFeatures($plan)
{
    try {
        $db = getDB();
        if ($db === null) {
            return [];
        }

        // Get plan-specific features from plan_features table
        $stmt = $db->prepare("
            SELECT sf.title, sf.description, sf.icon
            FROM plan_features pf
            JOIN subscription_features sf ON pf.feature_id = sf.id
            WHERE pf.plan_id = ? AND sf.is_active = 1
            ORDER BY pf.sort_order
        ");
        $stmt->execute([$plan['id']]);
        $specificFeatures = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if (!empty($specificFeatures)) {
            return array_column($specificFeatures, 'title');
        }

        // Fallback: return default features based on plan level or price
        $features = [];

        if ($plan['price'] == 0) {
            $features = [
                'Access to basic courses',
                'Progress tracking',
                'Certificate of completion'
            ];
        } elseif ($plan['price'] < 20) {
            $features = [
                'Access to all courses',
                'Progress tracking',
                'Certificate of completion',
                'Priority support'
            ];
        } else {
            $features = [
                'Access to all courses',
                'Advanced content',
                'Progress tracking',
                'Certificate of completion',
                'Priority support',
                'Downloadable materials',
                'Offline access'
            ];
        }

        // Add duration-based feature
        if ($plan['duration_days'] > 0) {
            $features[] = $plan['duration_days'] . ' days access';
        }

        return $features;

    } catch (PDOException $e) {
        error_log("Error getting plan features: " . $e->getMessage());
        // Return basic fallback features
        return [
            'Access to courses',
            'Progress tracking',
            'Certificate of completion'
        ];
    }
}

// ================================
// Course-Plan Assignment Functions
// ================================

/**
 * Get all courses assigned to a specific plan
 * @param int $planId Plan ID
 * @return array Array of course data
 */
function getPlanCourses($planId)
{
    try {
        $db = getDB();
        if ($db === null) {
            return [];
        }

        $stmt = $db->prepare("
            SELECT c.*, csp.permission_level, csp.permission_type, csp.access_type
            FROM courses c
            INNER JOIN course_subscription_permissions csp ON c.id = csp.course_id
            WHERE csp.plan_id = ? AND c.is_active = 1
            ORDER BY c.title
        ");
        $stmt->execute([$planId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        error_log("Error getting plan courses: " . $e->getMessage());
        return [];
    }
}

/**
 * Get all plans that include a specific course
 * @param int $courseId Course ID
 * @return array Array of plan data
 */
function getCoursePlans($courseId)
{
    try {
        $db = getDB();
        if ($db === null) {
            return [];
        }

        $dateSql = getPlanDateWindowSql($db, 'sp');
        $stmt = $db->prepare("
            SELECT sp.*, csp.permission_level, csp.permission_type, csp.access_type
            FROM subscription_plans sp
            INNER JOIN course_subscription_permissions csp ON sp.id = csp.plan_id
            WHERE csp.course_id = ? AND sp.is_active = 1
            {$dateSql}
            ORDER BY sp.sort_order
        ");
        $stmt->execute([$courseId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        error_log("Error getting course plans: " . $e->getMessage());
        return [];
    }
}

/**
 * Assign a course to a subscription plan
 * @param int $planId Plan ID
 * @param int $courseId Course ID
 * @param string $permissionLevel Permission level (view, access, full)
 * @param string $permissionType Permission type (read, write, admin)
 * @return bool Success status
 */
function assignCourseToPlan($planId, $courseId, $permissionLevel = 'full', $permissionType = 'read')
{
    try {
        $db = getDB();
        if ($db === null) {
            return false;
        }

        // Check if assignment already exists
        $stmt = $db->prepare("SELECT id FROM course_subscription_permissions WHERE plan_id = ? AND course_id = ?");
        $stmt->execute([$planId, $courseId]);
        $exists = $stmt->fetch();

        if ($exists) {
            $stmt = $db->prepare("UPDATE course_subscription_permissions SET access_type = 'allow', permission_level = ?, permission_type = ? WHERE plan_id = ? AND course_id = ?");
            $stmt->execute([$permissionLevel, $permissionType, $planId, $courseId]);
        } else {
            $stmt = $db->prepare("INSERT INTO course_subscription_permissions (plan_id, course_id, access_type, permission_level, permission_type) VALUES (?, ?, 'allow', ?, ?)");
            $stmt->execute([$planId, $courseId, $permissionLevel, $permissionType]);
        }

        return true;

    } catch (PDOException $e) {
        error_log("Error assigning course to plan: " . $e->getMessage());
        return false;
    }
}

function setCoursePlanPermission($courseId, $planId, $permissionType)
{
    try {
        $db = getDB();
        if ($db === null) {
            return false;
        }

        $allowed = ['inherit', 'allow', 'deny'];
        if (!in_array($permissionType, $allowed, true)) {
            $permissionType = 'inherit';
        }

        $stmt = $db->prepare("SELECT id FROM course_subscription_permissions WHERE plan_id = ? AND course_id = ?");
        $stmt->execute([$planId, $courseId]);
        $exists = $stmt->fetch();

        if ($permissionType === 'inherit') {
            if ($exists) {
                $stmt = $db->prepare("DELETE FROM course_subscription_permissions WHERE plan_id = ? AND course_id = ?");
                $stmt->execute([$planId, $courseId]);
            }
        } else {
            if ($exists) {
                $stmt = $db->prepare("UPDATE course_subscription_permissions SET access_type = ? WHERE plan_id = ? AND course_id = ?");
                $stmt->execute([$permissionType, $planId, $courseId]);
            } else {
                $stmt = $db->prepare("INSERT INTO course_subscription_permissions (plan_id, course_id, access_type, permission_level, permission_type) VALUES (?, ?, ?, 'full', 'read')");
                $stmt->execute([$planId, $courseId, $permissionType]);
            }
        }

        return true;
    } catch (PDOException $e) {
        error_log("Error setting course plan permission: " . $e->getMessage());
        return false;
    }
}

function bulkSetCoursePermissions($planId, $coursePermissions)
{
    try {
        $db = getDB();
        if ($db === null) {
            return false;
        }

        $allowed = ['inherit', 'allow', 'deny'];
        $db->beginTransaction();

        if (isset($coursePermissions['all'])) {
            $permissionType = $coursePermissions['all'];
            if (!in_array($permissionType, $allowed, true)) {
                $permissionType = 'inherit';
            }

            if ($permissionType === 'inherit') {
                $stmt = $db->prepare("DELETE FROM course_subscription_permissions WHERE plan_id = ?");
                $stmt->execute([$planId]);
            } else {
                $stmt = $db->prepare("SELECT id FROM courses WHERE is_active = 1");
                $stmt->execute();
                $courses = $stmt->fetchAll(PDO::FETCH_COLUMN);

                foreach ($courses as $courseId) {
                    $stmt = $db->prepare("SELECT id FROM course_subscription_permissions WHERE plan_id = ? AND course_id = ?");
                    $stmt->execute([$planId, $courseId]);
                    $exists = $stmt->fetch();

                    if ($exists) {
                        $stmt = $db->prepare("UPDATE course_subscription_permissions SET access_type = ? WHERE plan_id = ? AND course_id = ?");
                        $stmt->execute([$permissionType, $planId, $courseId]);
                    } else {
                        $stmt = $db->prepare("INSERT INTO course_subscription_permissions (plan_id, course_id, access_type, permission_level, permission_type) VALUES (?, ?, ?, 'full', 'read')");
                        $stmt->execute([$planId, $courseId, $permissionType]);
                    }
                }
            }
        } else {
            foreach ($coursePermissions as $courseId => $permissionType) {
                $courseId = (int) $courseId;
                if ($courseId <= 0) {
                    continue;
                }
                if (!in_array($permissionType, $allowed, true)) {
                    $permissionType = 'inherit';
                }

                if ($permissionType === 'inherit') {
                    $stmt = $db->prepare("DELETE FROM course_subscription_permissions WHERE plan_id = ? AND course_id = ?");
                    $stmt->execute([$planId, $courseId]);
                } else {
                    $stmt = $db->prepare("SELECT id FROM course_subscription_permissions WHERE plan_id = ? AND course_id = ?");
                    $stmt->execute([$planId, $courseId]);
                    $exists = $stmt->fetch();

                    if ($exists) {
                        $stmt = $db->prepare("UPDATE course_subscription_permissions SET access_type = ? WHERE plan_id = ? AND course_id = ?");
                        $stmt->execute([$permissionType, $planId, $courseId]);
                    } else {
                        $stmt = $db->prepare("INSERT INTO course_subscription_permissions (plan_id, course_id, access_type, permission_level, permission_type) VALUES (?, ?, ?, 'full', 'read')");
                        $stmt->execute([$planId, $courseId, $permissionType]);
                    }
                }
            }
        }

        $db->commit();
        return true;
    } catch (PDOException $e) {
        if ($db && $db->inTransaction()) {
            $db->rollBack();
        }
        error_log("Error bulk setting course permissions: " . $e->getMessage());
        return false;
    }
}

function copyCoursePermissions($fromPlanId, $toPlanId)
{
    try {
        $db = getDB();
        if ($db === null) {
            return false;
        }

        $db->beginTransaction();

        $stmt = $db->prepare("SELECT course_id, access_type, permission_level, permission_type FROM course_subscription_permissions WHERE plan_id = ? AND access_type IN ('allow','deny')");
        $stmt->execute([$fromPlanId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $stmt = $db->prepare("DELETE FROM course_subscription_permissions WHERE plan_id = ?");
        $stmt->execute([$toPlanId]);

        if (!empty($rows)) {
            $insert = $db->prepare("INSERT INTO course_subscription_permissions (plan_id, course_id, access_type, permission_level, permission_type) VALUES (?, ?, ?, ?, ?)");
            foreach ($rows as $row) {
                $insert->execute([$toPlanId, $row['course_id'], $row['access_type'], $row['permission_level'], $row['permission_type']]);
            }
        }

        $db->commit();
        return true;
    } catch (PDOException $e) {
        if ($db && $db->inTransaction()) {
            $db->rollBack();
        }
        error_log("Error copying course permissions: " . $e->getMessage());
        return false;
    }
}

function getPlanAccessibleCourses($planId)
{
    try {
        $db = getDB();
        if ($db === null) {
            return [];
        }

        $stmt = $db->prepare("
            SELECT c.id, c.title, c.directory_name, c.category, c.subscription_level, c.is_free,
                   COALESCE(csp.access_type, 'inherit') as permission_type
            FROM courses c
            LEFT JOIN course_subscription_permissions csp
                ON c.id = csp.course_id AND csp.plan_id = ?
            WHERE c.is_active = 1
            ORDER BY c.category, c.title
        ");
        $stmt->execute([$planId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error getting plan accessible courses: " . $e->getMessage());
        return [];
    }
}

function getCoursePermissionStats($planId)
{
    try {
        $db = getDB();
        if ($db === null) {
            return [
                'total_courses' => 0,
                'allowed_courses' => 0,
                'explicit_permissions' => 0,
                'inherited_permissions' => 0
            ];
        }

        $stmt = $db->prepare("SELECT COUNT(*) as total FROM courses WHERE is_active = 1");
        $stmt->execute();
        $totalCourses = (int) $stmt->fetch()['total'];

        $stmt = $db->prepare("
            SELECT access_type, COUNT(*) as count
            FROM course_subscription_permissions
            WHERE plan_id = ?
            GROUP BY access_type
        ");
        $stmt->execute([$planId]);
        $counts = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

        $explicitPermissions = 0;
        foreach ($counts as $accessType => $count) {
            if ($accessType !== 'inherit') {
                $explicitPermissions += (int) $count;
            }
        }

        $inheritedPermissions = $totalCourses - $explicitPermissions;

        $stmt = $db->prepare("SELECT COUNT(*) as count FROM course_subscription_permissions WHERE plan_id = ? AND access_type = 'allow'");
        $stmt->execute([$planId]);
        $allowedCourses = (int) $stmt->fetch()['count'];

        return [
            'total_courses' => $totalCourses,
            'allowed_courses' => $allowedCourses,
            'explicit_permissions' => $explicitPermissions,
            'inherited_permissions' => $inheritedPermissions
        ];
    } catch (PDOException $e) {
        error_log("Error getting course permission stats: " . $e->getMessage());
        return [
            'total_courses' => 0,
            'allowed_courses' => 0,
            'explicit_permissions' => 0,
            'inherited_permissions' => 0
        ];
    }
}

/**
 * Remove a course from a subscription plan
 * @param int $planId Plan ID
 * @param int $courseId Course ID
 * @return bool Success status
 */
function removeCourseFromPlan($planId, $courseId)
{
    try {
        $db = getDB();
        if ($db === null) {
            return false;
        }

        $stmt = $db->prepare("DELETE FROM course_subscription_permissions WHERE plan_id = ? AND course_id = ?");
        $stmt->execute([$planId, $courseId]);

        return true;

    } catch (PDOException $e) {
        error_log("Error removing course from plan: " . $e->getMessage());
        return false;
    }
}

/**
 * Set a course as free (accessible to all) or restricted
 * @param int $courseId Course ID
 * @param bool $isFree True to make free, false to require subscription
 * @return bool Success status
 */
function setCourseAccessMode($courseId, $isFree)
{
    try {
        $db = getDB();
        if ($db === null) {
            return false;
        }

        $stmt = $db->prepare("UPDATE courses SET is_free = ?, subscription_level = ? WHERE id = ?");
        $subscriptionLevel = $isFree ? 'free' : 'all';
        $stmt->execute([$isFree ? 1 : 0, $subscriptionLevel, $courseId]);

        // If making restricted, remove from course_subscription_permissions to enforce plan-based access
        // If no specific plans are assigned after this, course will be accessible to all logged-in users

        return true;

    } catch (PDOException $e) {
        error_log("Error setting course access mode: " . $e->getMessage());
        return false;
    }
}

/**
 * Sync course assignments for a plan (replace all current assignments)
 * @param int $planId Plan ID
 * @param array $courseIds Array of course IDs to assign
 * @return bool Success status
 */
function syncCoursePlanAssignments($planId, $courseIds)
{
    try {
        $db = getDB();
        if ($db === null) {
            return false;
        }

        $db->beginTransaction();

        // Remove all existing assignments for this plan
        $stmt = $db->prepare("DELETE FROM course_subscription_permissions WHERE plan_id = ?");
        $stmt->execute([$planId]);

        // Add new assignments
        if (!empty($courseIds)) {
            $stmt = $db->prepare("INSERT INTO course_subscription_permissions (plan_id, course_id, access_type, permission_level, permission_type) VALUES (?, ?, 'allow', 'full', 'read')");
            foreach ($courseIds as $courseId) {
                $stmt->execute([$planId, $courseId]);
            }
        }

        $db->commit();
        return true;

    } catch (PDOException $e) {
        $db->rollBack();
        error_log("Error syncing course plan assignments: " . $e->getMessage());
        return false;
    }
}

/**
 * Get all course-plan assignments for admin display
 * @return array Array of all assignments with course and plan details
 */
function getAllCourseAssignments()
{
    try {
        $db = getDB();
        if ($db === null) {
            return [];
        }

        $dateSql = getPlanDateWindowSql($db, 'sp');
        $stmt = $db->query("
            SELECT 
                c.id as course_id, 
                c.title as course_title, 
                c.is_free,
                c.subscription_level,
                sp.id as plan_id, 
                sp.name as plan_name,
                sp.level as plan_level,
                csp.access_type,
                csp.permission_level,
                csp.permission_type
            FROM courses c
            LEFT JOIN course_subscription_permissions csp ON c.id = csp.course_id
            LEFT JOIN subscription_plans sp
                ON csp.plan_id = sp.id
                AND sp.is_active = 1
                {$dateSql}
            WHERE c.is_active = 1
            ORDER BY c.title, sp.sort_order
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);

    } catch (PDOException $e) {
        error_log("Error getting all course assignments: " . $e->getMessage());
        return [];
    }
}
?>