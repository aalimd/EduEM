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
 * @deprecated Use install/bootstrap_tables.php instead
 * @internal For legacy logic only, will be removed
 */
function initializeSubscriptionSettings()
{
    // Only initialize if not already done
    static $initialized = false;
    if ($initialized) {
        return;
    }

    try {
        $db = getDB();
        if ($db) {
            $stmt = $db->query("SHOW TABLES LIKE 'system_settings'");
            if (!$stmt || !$stmt->fetch()) {
                error_log("CRITICAL: system_settings table does not exist. Please run install/bootstrap_tables.php");
                return;
            }
        }
    } catch (Exception $e) {
        error_log("Error checking tables: " . $e->getMessage());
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
 * @deprecated Use install/bootstrap_tables.php instead
 * @internal For legacy logic only, will be removed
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
        $appNameSql = addslashes(function_exists('getAppBrandName') ? getAppBrandName() : 'EM Edu Platform');
        $appTeamSql = addslashes(function_exists('getAppTeamLabel') ? getAppTeamLabel() : 'EM Edu Platform Team');
        $db->exec("INSERT IGNORE INTO email_templates (id, template_key, subject, body, variables) VALUES
            (1, 'email_verification', 'Verify Your Email - {$appNameSql}', 'Hello {first_name},\n\nWelcome to {$appNameSql}! Please verify your email address by entering this code:\n\nVerification Code: {verification_code}\n\nThis code will expire in {expiry_hours} hours.\n\nIf you did not create an account, please ignore this email.\n\nBest regards,\n{$appTeamSql}', '[\"first_name\", \"verification_code\", \"expiry_hours\"]'),
            (2, 'admin_approval_notification', 'New User Registration Requires Approval', 'Hello Admin,\n\nA new user has registered and completed email verification:\n\nName: {first_name} {last_name}\nEmail: {email}\nRegistration Date: {registration_date}\n\nPlease review and approve the account in the admin panel.\n\nBest regards,\n{$appNameSql}', '[\"first_name\", \"last_name\", \"email\", \"registration_date\"]'),
            (3, 'account_approved', 'Your Account Has Been Approved', 'Hello {first_name},\n\nCongratulations! Your account has been approved and is now active.\n\nYou can now log in and start using {$appNameSql}.\n\nBest regards,\n{$appTeamSql}', '[\"first_name\"]'),
            (4, 'account_rejected', 'Account Activation Update', 'Hello {first_name},\n\nWe regret to inform you that your account activation request has been reviewed.\n\nIf you have any questions, please contact our support team.\n\nBest regards,\n{$appTeamSql}', '[\"first_name\"]')");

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

// Initialization of settings has been removed from global load to prevent DDL statements running on every request.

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

function subscriptionTableHasColumn($db, $tableName, $columnName)
{
    static $cache = [];

    $tableName = trim((string) $tableName);
    $columnName = trim((string) $columnName);
    $cacheKey = $tableName . '.' . $columnName;

    if (array_key_exists($cacheKey, $cache)) {
        return $cache[$cacheKey];
    }

    try {
        $stmt = $db->prepare("
            SELECT 1
            FROM information_schema.columns
            WHERE TABLE_SCHEMA = DATABASE()
              AND TABLE_NAME = ?
              AND COLUMN_NAME = ?
            LIMIT 1
        ");
        $stmt->execute([$tableName, $columnName]);
        $cache[$cacheKey] = (bool) $stmt->fetchColumn();
    } catch (Exception $e) {
        $cache[$cacheKey] = false;
    }

    return $cache[$cacheKey];
}

function promotionCodeTablesReady($db)
{
    if (!$db) {
        return false;
    }

    return subscriptionTableHasColumn($db, 'promotion_codes', 'code')
        && subscriptionTableHasColumn($db, 'promotion_code_redemptions', 'status');
}

function normalizePromotionCodeValue($code)
{
    $normalized = strtoupper(trim((string) $code));
    $normalized = preg_replace('/[^A-Z0-9_-]+/', '', $normalized);
    return substr($normalized, 0, 64);
}

function cleanupExpiredPromotionReservations($db = null)
{
    $db = $db ?: getDB();
    if (!$db || !promotionCodeTablesReady($db)) {
        return 0;
    }

    try {
        $stmt = $db->prepare("
            UPDATE promotion_code_redemptions
            SET
                status = 'released',
                notes = CASE
                    WHEN notes IS NULL OR notes = '' THEN 'Reservation expired'
                    ELSE CONCAT(notes, '\nReservation expired')
                END,
                updated_at = NOW()
            WHERE status = 'reserved'
              AND reservation_expires_at IS NOT NULL
              AND reservation_expires_at < NOW()
        ");
        $stmt->execute();
        return (int) $stmt->rowCount();
    } catch (Exception $e) {
        error_log('cleanupExpiredPromotionReservations failed: ' . $e->getMessage());
        return 0;
    }
}

function getPromotionCodeDetails($db, $promotionCode)
{
    if (!$db || !promotionCodeTablesReady($db)) {
        return null;
    }

    $normalizedCode = normalizePromotionCodeValue($promotionCode);
    if ($normalizedCode === '') {
        return null;
    }

    try {
        $stmt = $db->prepare("
            SELECT pc.*, sp.name AS scoped_plan_name
            FROM promotion_codes pc
            LEFT JOIN subscription_plans sp ON sp.id = pc.plan_id
            WHERE pc.code = ?
              AND pc.is_active = 1
              AND (pc.starts_at IS NULL OR pc.starts_at <= NOW())
              AND (pc.ends_at IS NULL OR pc.ends_at >= NOW())
            LIMIT 1
        ");
        $stmt->execute([$normalizedCode]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    } catch (Exception $e) {
        error_log('getPromotionCodeDetails failed: ' . $e->getMessage());
        return null;
    }
}

function validatePromotionCodeForPlan($db, $promotionCode, $planId, $email = '')
{
    $result = [
        'success' => false,
        'message' => 'Invalid discount code.',
        'promotion_code_id' => 0,
        'code' => '',
        'name' => '',
        'description' => '',
        'plan_id' => 0,
        'original_amount' => 0.0,
        'discount_amount' => 0.0,
        'final_amount' => 0.0,
        'currency' => 'SAR',
        'discount_type' => '',
        'discount_value' => 0.0,
    ];

    if (!$db || !promotionCodeTablesReady($db)) {
        $result['message'] = 'Discount codes are not available right now.';
        return $result;
    }

    cleanupExpiredPromotionReservations($db);

    $normalizedCode = normalizePromotionCodeValue($promotionCode);
    if ($normalizedCode === '') {
        $result['message'] = 'Please enter a valid discount code.';
        return $result;
    }

    $planId = (int) $planId;
    if ($planId <= 0) {
        $result['message'] = 'Please select a subscription plan before applying a discount code.';
        return $result;
    }

    $promo = getPromotionCodeDetails($db, $normalizedCode);
    if (!$promo) {
        $result['message'] = 'This discount code is invalid, inactive, or expired.';
        return $result;
    }

    $dateSql = getPlanDateWindowSql($db);
    $stmt = $db->prepare("
        SELECT id, name, price, currency
        FROM subscription_plans
        WHERE id = ?
          AND is_active = 1
          {$dateSql}
        LIMIT 1
    ");
    $stmt->execute([$planId]);
    $plan = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$plan) {
        $result['message'] = 'The selected subscription plan is no longer available.';
        return $result;
    }

    $scopedPlanId = (int) ($promo['plan_id'] ?? 0);
    if ($scopedPlanId > 0 && $scopedPlanId !== $planId) {
        $result['message'] = 'This discount code does not apply to the selected plan.';
        return $result;
    }

    $originalAmount = (float) ($plan['price'] ?? 0);
    if ($originalAmount <= 0) {
        $result['message'] = 'This plan is already free and does not need a discount code.';
        return $result;
    }

    $maxTotalUses = isset($promo['max_total_uses']) ? (int) $promo['max_total_uses'] : 0;
    if ($maxTotalUses > 0) {
        $stmt = $db->prepare("
            SELECT COUNT(*)
            FROM promotion_code_redemptions
            WHERE promotion_code_id = ?
              AND (
                    status = 'applied'
                    OR (
                        status = 'reserved'
                        AND (reservation_expires_at IS NULL OR reservation_expires_at >= NOW())
                    )
                  )
        ");
        $stmt->execute([(int) $promo['id']]);
        if ((int) $stmt->fetchColumn() >= $maxTotalUses) {
            $result['message'] = 'This discount code has reached its usage limit.';
            return $result;
        }
    }

    $email = strtolower(trim((string) $email));
    $maxUsesPerEmail = isset($promo['max_uses_per_email']) ? (int) $promo['max_uses_per_email'] : 0;
    if ($email !== '' && $maxUsesPerEmail > 0) {
        $stmt = $db->prepare("
            SELECT COUNT(*)
            FROM promotion_code_redemptions
            WHERE promotion_code_id = ?
              AND LOWER(email) = ?
              AND (
                    status = 'applied'
                    OR (
                        status = 'reserved'
                        AND (reservation_expires_at IS NULL OR reservation_expires_at >= NOW())
                    )
                  )
        ");
        $stmt->execute([(int) $promo['id'], $email]);
        if ((int) $stmt->fetchColumn() >= $maxUsesPerEmail) {
            $result['message'] = 'This discount code has already been used for this email address.';
            return $result;
        }
    }

    $discountType = strtolower(trim((string) ($promo['discount_type'] ?? '')));
    $discountValue = (float) ($promo['discount_value'] ?? 0);
    if ($discountValue <= 0) {
        $result['message'] = 'This discount code is not configured correctly.';
        return $result;
    }

    if ($discountType === 'percent') {
        $discountAmount = round($originalAmount * min(100, max(0, $discountValue)) / 100, 2);
    } else {
        $discountAmount = min($originalAmount, round($discountValue, 2));
        $discountType = 'fixed';
    }

    $discountAmount = min($originalAmount, max(0, round($discountAmount, 2)));
    $finalAmount = max(0, round($originalAmount - $discountAmount, 2));

    $result['success'] = true;
    $result['message'] = $finalAmount <= 0
        ? 'Code applied. This registration will not require payment after verification.'
        : 'Discount code applied successfully.';
    $result['promotion_code_id'] = (int) ($promo['id'] ?? 0);
    $result['code'] = (string) ($promo['code'] ?? $normalizedCode);
    $result['name'] = (string) ($promo['name'] ?? 'Promotion');
    $result['description'] = (string) ($promo['description'] ?? '');
    $result['plan_id'] = $planId;
    $result['original_amount'] = $originalAmount;
    $result['discount_amount'] = $discountAmount;
    $result['final_amount'] = $finalAmount;
    $result['currency'] = (string) ($plan['currency'] ?? 'SAR');
    $result['discount_type'] = $discountType;
    $result['discount_value'] = $discountValue;

    return $result;
}

function reservePromotionCodeRedemption($db, array $validationResult, $pendingRegistrationId, $email, $reservationExpiresAt)
{
    if (
        !$db
        || !promotionCodeTablesReady($db)
        || !($validationResult['success'] ?? false)
        || (int) ($validationResult['promotion_code_id'] ?? 0) <= 0
    ) {
        return 0;
    }

    try {
        $stmt = $db->prepare("
            INSERT INTO promotion_code_redemptions (
                promotion_code_id,
                pending_registration_id,
                email,
                plan_id,
                code_snapshot,
                status,
                original_amount,
                discount_amount,
                final_amount,
                currency,
                reservation_expires_at,
                created_at,
                updated_at
            ) VALUES (?, ?, ?, ?, ?, 'reserved', ?, ?, ?, ?, ?, NOW(), NOW())
        ");
        $stmt->execute([
            (int) $validationResult['promotion_code_id'],
            (int) $pendingRegistrationId,
            trim((string) $email),
            (int) ($validationResult['plan_id'] ?? 0) ?: null,
            (string) ($validationResult['code'] ?? ''),
            (float) ($validationResult['original_amount'] ?? 0),
            (float) ($validationResult['discount_amount'] ?? 0),
            (float) ($validationResult['final_amount'] ?? 0),
            strtoupper((string) ($validationResult['currency'] ?? 'SAR')),
            $reservationExpiresAt ?: null,
        ]);
        return (int) $db->lastInsertId();
    } catch (Exception $e) {
        error_log('reservePromotionCodeRedemption failed: ' . $e->getMessage());
        return 0;
    }
}

function getPromotionRedemptionByPendingRegistration($db, $pendingRegistrationId)
{
    if (!$db || !promotionCodeTablesReady($db)) {
        return null;
    }

    try {
        $stmt = $db->prepare("
            SELECT pr.*, pc.code, pc.name AS promotion_name, pc.description AS promotion_description
            FROM promotion_code_redemptions pr
            LEFT JOIN promotion_codes pc ON pc.id = pr.promotion_code_id
            WHERE pr.pending_registration_id = ?
            ORDER BY pr.created_at DESC, pr.id DESC
            LIMIT 1
        ");
        $stmt->execute([(int) $pendingRegistrationId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    } catch (Exception $e) {
        error_log('getPromotionRedemptionByPendingRegistration failed: ' . $e->getMessage());
        return null;
    }
}

function getPromotionRedemptionById($db, $redemptionId)
{
    if (!$db || !promotionCodeTablesReady($db)) {
        return null;
    }

    try {
        $stmt = $db->prepare("
            SELECT pr.*, pc.code, pc.name AS promotion_name, pc.description AS promotion_description
            FROM promotion_code_redemptions pr
            LEFT JOIN promotion_codes pc ON pc.id = pr.promotion_code_id
            WHERE pr.id = ?
            LIMIT 1
        ");
        $stmt->execute([(int) $redemptionId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    } catch (Exception $e) {
        error_log('getPromotionRedemptionById failed: ' . $e->getMessage());
        return null;
    }
}

function attachPromotionRedemptionToUser($db, $redemptionId, $userId)
{
    if (!$db || !promotionCodeTablesReady($db) || (int) $redemptionId <= 0 || (int) $userId <= 0) {
        return false;
    }

    try {
        $stmt = $db->prepare("
            UPDATE promotion_code_redemptions
            SET user_id = ?, updated_at = NOW()
            WHERE id = ?
        ");
        return $stmt->execute([(int) $userId, (int) $redemptionId]);
    } catch (Exception $e) {
        error_log('attachPromotionRedemptionToUser failed: ' . $e->getMessage());
        return false;
    }
}

function markPromotionRedemptionApplied($db, $redemptionId, $userId = null, $paymentTransactionId = null, $notes = '')
{
    if (!$db || !promotionCodeTablesReady($db) || (int) $redemptionId <= 0) {
        return false;
    }

    try {
        $stmt = $db->prepare("
            UPDATE promotion_code_redemptions
            SET
                status = 'applied',
                user_id = COALESCE(?, user_id),
                payment_transaction_id = COALESCE(?, payment_transaction_id),
                applied_at = COALESCE(applied_at, NOW()),
                notes = CASE
                    WHEN ? = '' THEN notes
                    WHEN notes IS NULL OR notes = '' THEN ?
                    ELSE CONCAT(notes, '\n', ?)
                END,
                updated_at = NOW()
            WHERE id = ?
        ");
        return $stmt->execute([
            $userId !== null ? (int) $userId : null,
            $paymentTransactionId !== null ? (int) $paymentTransactionId : null,
            trim((string) $notes),
            trim((string) $notes),
            trim((string) $notes),
            (int) $redemptionId
        ]);
    } catch (Exception $e) {
        error_log('markPromotionRedemptionApplied failed: ' . $e->getMessage());
        return false;
    }
}

function releasePromotionRedemptionById($db, $redemptionId, $notes = '', $allowAppliedRelease = false)
{
    if (!$db || !promotionCodeTablesReady($db) || (int) $redemptionId <= 0) {
        return false;
    }

    $allowedStatuses = $allowAppliedRelease ? ['reserved', 'applied'] : ['reserved'];
    $placeholders = implode(',', array_fill(0, count($allowedStatuses), '?'));
    $params = array_merge(
        [
            trim((string) $notes),
            trim((string) $notes),
            trim((string) $notes),
        ],
        $allowedStatuses,
        [(int) $redemptionId]
    );

    try {
        $stmt = $db->prepare("
            UPDATE promotion_code_redemptions
            SET
                status = 'released',
                notes = CASE
                    WHEN ? = '' THEN notes
                    WHEN notes IS NULL OR notes = '' THEN ?
                    ELSE CONCAT(notes, '\n', ?)
                END,
                updated_at = NOW()
            WHERE status IN ({$placeholders})
              AND id = ?
        ");
        return $stmt->execute($params);
    } catch (Exception $e) {
        error_log('releasePromotionRedemptionById failed: ' . $e->getMessage());
        return false;
    }
}

function releasePromotionRedemptionsForPendingRegistration($db, $pendingRegistrationId, $notes = '')
{
    if (!$db || !promotionCodeTablesReady($db) || (int) $pendingRegistrationId <= 0) {
        return 0;
    }

    try {
        $stmt = $db->prepare("
            UPDATE promotion_code_redemptions
            SET
                status = 'released',
                notes = CASE
                    WHEN ? = '' THEN notes
                    WHEN notes IS NULL OR notes = '' THEN ?
                    ELSE CONCAT(notes, '\n', ?)
                END,
                updated_at = NOW()
            WHERE pending_registration_id = ?
              AND status = 'reserved'
        ");
        $stmt->execute([
            trim((string) $notes),
            trim((string) $notes),
            trim((string) $notes),
            (int) $pendingRegistrationId
        ]);
        return (int) $stmt->rowCount();
    } catch (Exception $e) {
        error_log('releasePromotionRedemptionsForPendingRegistration failed: ' . $e->getMessage());
        return 0;
    }
}

function extractPromotionDetailsFromPaymentData($paymentData)
{
    if (is_array($paymentData)) {
        return $paymentData;
    }

    $raw = trim((string) $paymentData);
    if ($raw === '') {
        return [];
    }

    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : [];
}

function updateUserSubscriptionRecord($db, $subscriptionId, array $fieldValues)
{
    $subscriptionId = (int) $subscriptionId;
    if ($subscriptionId <= 0) {
        return false;
    }

    $assignments = [];
    $params = [];
    foreach ($fieldValues as $column => $value) {
        if (!subscriptionTableHasColumn($db, 'user_subscriptions', $column)) {
            continue;
        }

        $assignments[] = "{$column} = ?";
        $params[] = $value;
    }

    if (subscriptionTableHasColumn($db, 'user_subscriptions', 'updated_at')) {
        $assignments[] = "updated_at = NOW()";
    }

    if (empty($assignments)) {
        return true;
    }

    $params[] = $subscriptionId;
    $stmt = $db->prepare("UPDATE user_subscriptions SET " . implode(', ', $assignments) . " WHERE id = ?");
    return $stmt->execute($params);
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
    $transactionSubscriptionId = (int) ($transaction['subscription_id'] ?? 0);
    $paymentData = extractPromotionDetailsFromPaymentData($transaction['payment_data'] ?? '');
    $promotionRedemptionId = (int) ($paymentData['promotion_redemption_id'] ?? 0);
    $today = date('Y-m-d');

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
            return ['success' => false, 'message' => 'Subscription plan could not be resolved for this transaction.'];
        }

        try {
            $db->beginTransaction();

            $stmt = $db->prepare("
                SELECT id, status, processed_at, subscription_id
                FROM payment_transactions
                WHERE id = ?
                LIMIT 1
                FOR UPDATE
            ");
            $stmt->execute([$transactionId]);
            $lockedTransaction = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$lockedTransaction) {
                throw new Exception('Transaction not found for processing.');
            }

            $alreadyCompleted = (($lockedTransaction['status'] ?? '') === 'completed' && !empty($lockedTransaction['processed_at']));
            $linkedSubscriptionId = (int) ($lockedTransaction['subscription_id'] ?? 0);
            $linkedSubscription = null;

            if ($linkedSubscriptionId > 0) {
                $stmt = $db->prepare("
                    SELECT id, user_id, plan_id, status, start_date, end_date
                    FROM user_subscriptions
                    WHERE id = ?
                    LIMIT 1
                    FOR UPDATE
                ");
                $stmt->execute([$linkedSubscriptionId]);
                $linkedSubscription = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
            }

            $plan = getSubscriptionPlan($planId, false);
            if (!$plan) {
                throw new Exception('Subscription plan could not be loaded for activation.');
            }

            $durationDays = (int) ($plan['duration_days'] ?? 0);
            if ($durationDays <= 0) {
                $durationDays = 30;
            }

            $paidStatus = normalizeSubscriptionPaymentStatus($db, getPaidPaymentStatusValue($db));
            $metadataFields = [
                'status' => 'active',
                'payment_status' => $paidStatus,
                'amount_paid' => $transaction['amount'],
                'currency' => $transaction['currency'],
                'transaction_id' => $transactionId,
            ];

            $stmt = $db->prepare("
                SELECT id, user_id, plan_id, status, start_date, end_date
                FROM user_subscriptions
                WHERE user_id = ? AND plan_id = ? AND status = 'active' AND end_date >= CURDATE()
                ORDER BY end_date DESC, id DESC
                LIMIT 1
                FOR UPDATE
            ");
            $stmt->execute([$userId, $planId]);
            $activeSubscription = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
            $subscription = $activeSubscription;

            if ($alreadyCompleted && $activeSubscription) {
                $activeSubscriptionId = (int) ($activeSubscription['id'] ?? 0);
                $activeSubscriptionEndDate = $activeSubscription['end_date'] ?? null;

                $stmt = $db->prepare("UPDATE payment_transactions SET status = 'completed', processed_at = COALESCE(processed_at, NOW()), subscription_id = ?, updated_at = NOW() WHERE id = ?");
                $stmt->execute([$activeSubscriptionId, $transactionId]);

                if (subscriptionTableHasColumn($db, 'users', 'subscription_end_date')) {
                    $stmt = $db->prepare("
                        UPDATE users
                        SET is_active = 1, admin_approved = 1, subscription_status = 'active', current_plan_id = ?, subscription_end_date = ?
                        WHERE id = ?
                    ");
                    $stmt->execute([$planId, $activeSubscriptionEndDate, $userId]);
                } else {
                    $stmt = $db->prepare("UPDATE users SET is_active = 1, admin_approved = 1, subscription_status = 'active', current_plan_id = ? WHERE id = ?");
                    $stmt->execute([$planId, $userId]);
                }

                $db->commit();
                return ['success' => true, 'message' => 'Payment was already confirmed.'];
            }

            if (!$subscription && $linkedSubscription && (int) ($linkedSubscription['user_id'] ?? 0) === $userId && (int) ($linkedSubscription['plan_id'] ?? 0) === $planId) {
                $subscription = $linkedSubscription;
            }

            if (!$subscription && function_exists('createUserSubscription')) {
                $created = createUserSubscription($userId, $planId, $paidStatus);
                if (!$created) {
                    throw new Exception('Subscription creation failed. Check plan status.');
                }
                $stmt = $db->prepare("
                    SELECT id, user_id, plan_id, status, start_date, end_date
                    FROM user_subscriptions
                    WHERE user_id = ? AND plan_id = ? AND status = 'active'
                    ORDER BY end_date DESC, id DESC
                    LIMIT 1
                    FOR UPDATE
                ");
                $stmt->execute([$userId, $planId]);
                $subscription = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
            }

            if (!$subscription) {
                throw new Exception('Subscription record not found after confirmation.');
            }

            $subscriptionId = (int) ($subscription['id'] ?? 0);
            if ($subscriptionId <= 0) {
                throw new Exception('Subscription record is invalid after confirmation.');
            }

            $subscriptionEndDate = $subscription['end_date'] ?? null;
            $currentEndTimestamp = (!empty($subscriptionEndDate) && $subscriptionEndDate !== '0000-00-00')
                ? strtotime((string) $subscriptionEndDate)
                : false;

            if ($activeSubscription) {
                $baseDate = ($currentEndTimestamp && $currentEndTimestamp > strtotime($today))
                    ? $subscriptionEndDate
                    : $today;
                $subscriptionEndDate = date('Y-m-d', strtotime($baseDate . ' + ' . $durationDays . ' days'));
                $metadataFields['end_date'] = $subscriptionEndDate;
            } elseif ($alreadyCompleted && $linkedSubscription && $currentEndTimestamp && $currentEndTimestamp >= strtotime($today)) {
                $subscriptionEndDate = (string) $linkedSubscription['end_date'];
            } else {
                $baseDate = ($currentEndTimestamp && $currentEndTimestamp > strtotime($today))
                    ? $subscriptionEndDate
                    : $today;
                $subscriptionEndDate = date('Y-m-d', strtotime($baseDate . ' + ' . $durationDays . ' days'));
                $metadataFields['end_date'] = $subscriptionEndDate;
            }

            if (!updateUserSubscriptionRecord($db, $subscriptionId, $metadataFields)) {
                throw new Exception('Failed to update subscription payment details.');
            }

            if ($subscriptionEndDate === null || $subscriptionEndDate === '' || $subscriptionEndDate === '0000-00-00') {
                $stmt = $db->prepare("SELECT end_date FROM user_subscriptions WHERE id = ? LIMIT 1");
                $stmt->execute([$subscriptionId]);
                $subscriptionEndDate = $stmt->fetchColumn() ?: null;
            }

            $stmt = $db->prepare("UPDATE payment_transactions SET status = ?, processed_at = COALESCE(processed_at, NOW()), subscription_id = ?, updated_at = NOW() WHERE id = ?");
            $stmt->execute([$status, $subscriptionId, $transactionId]);

            if (subscriptionTableHasColumn($db, 'users', 'subscription_end_date')) {
                $stmt = $db->prepare("
                    UPDATE users
                    SET is_active = 1, admin_approved = 1, subscription_status = 'active', current_plan_id = ?, subscription_end_date = ?
                    WHERE id = ?
                ");
                $stmt->execute([$planId, $subscriptionEndDate, $userId]);
            } else {
                $stmt = $db->prepare("UPDATE users SET is_active = 1, admin_approved = 1, subscription_status = 'active', current_plan_id = ? WHERE id = ?");
                $stmt->execute([$planId, $userId]);
            }

            $stmt = $db->prepare("INSERT INTO user_activation_logs (user_id, action, performed_by, notes) VALUES (?, 'approved', ?, 'Payment confirmed')");
            $stmt->execute([$userId, $adminId]);

            if ($promotionRedemptionId > 0) {
                markPromotionRedemptionApplied($db, $promotionRedemptionId, $userId > 0 ? $userId : null, (int) $transactionId, 'Payment confirmed');
            }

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
        try {
            $db->beginTransaction();

            $stmt = $db->prepare("UPDATE payment_transactions SET status = ?, updated_at = NOW() WHERE id = ?");
            $stmt->execute([$status, $transactionId]);

            if ($transactionSubscriptionId > 0) {
                if (!updateUserSubscriptionRecord($db, $transactionSubscriptionId, [
                    'payment_status' => normalizeSubscriptionPaymentStatus($db, $status),
                ])) {
                    throw new Exception('Failed to update linked subscription payment status.');
                }
            }

            if (
                $promotionRedemptionId > 0
                && in_array($status, ['failed', 'cancelled', 'rejected'], true)
                && $transactionSubscriptionId <= 0
            ) {
                releasePromotionRedemptionById(
                    $db,
                    $promotionRedemptionId,
                    'Payment request was not completed.',
                    true
                );
            }

            if ($userId > 0 && in_array($status, ['failed', 'rejected', 'refunded', 'chargeback'], true)) {
                $stmt = $db->prepare("INSERT INTO user_activation_logs (user_id, action, performed_by, notes) VALUES (?, 'rejected', ?, 'Payment not confirmed')");
                $stmt->execute([$userId, $adminId]);
            }

            $db->commit();
        } catch (Exception $paymentError) {
            if ($db && $db->inTransaction()) {
                $db->rollBack();
            }
            return ['success' => false, 'message' => $paymentError->getMessage()];
        }

        if ($userId > 0 && in_array($status, ['failed', 'cancelled', 'refunded', 'rejected', 'chargeback'], true) && function_exists('sendEmail') && !empty($transaction['email'])) {
            $subject = 'Payment Not Confirmed';
            $body = "<p>We could not confirm your payment.</p>
                <p>Please contact support if you have already paid.</p>";
            $message = function_exists('buildEmailLayout')
                ? buildEmailLayout('Payment Not Confirmed', 'Hello', $body, '', '', '#dc2626', 'Payment not confirmed')
                : $body;
            sendEmail($transaction['email'], $subject, $message);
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
            SELECT us.id, us.plan_id, us.end_date, us.status, sp.level, sp.price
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
                SELECT id, level, price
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
                'price' => (float) ($legacyPlan['price'] ?? 0),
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
            // "all" represents the paid catalog. Free plans still need explicit allow rules.
            $planPrice = (float) ($subscription['price'] ?? 0);
            if ($planPrice <= 0 && $subscriptionPlanId > 0) {
                $stmt = $db->prepare("SELECT price FROM subscription_plans WHERE id = ?");
                $stmt->execute([$subscriptionPlanId]);
                $planPrice = (float) $stmt->fetchColumn();
            }
            return $planPrice > 0;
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
        $db = getDB();
        if ($db === null) {
            return false;
        }

        $userId = (int) $userId;
        $planId = (int) $planId;
        if ($userId <= 0 || $planId <= 0) {
            return false;
        }

        $plan = getSubscriptionPlan($planId, true);
        if (!$plan) {
            return false;
        }

        $planPrice = (float) ($plan['price'] ?? 0);
        if ($planPrice > 0) {
            error_log("Refusing to assign paid subscription plan {$planId} from source {$source} without payment confirmation.");
            return false;
        }

        $stmt = $db->prepare("
            SELECT id
            FROM user_subscriptions
            WHERE user_id = ?
              AND plan_id = ?
              AND status = 'active'
              AND end_date >= CURDATE()
            LIMIT 1
        ");
        $stmt->execute([$userId, $planId]);
        if ($stmt->fetchColumn()) {
            return true;
        }

        $paidStatus = getPaidPaymentStatusValue($db);
        return createUserSubscription($userId, $planId, $paidStatus);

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

        // Total revenue should come from completed payment transactions, not subscription metadata.
        $totalRevenue = 0;
        try {
            $stmt = $db->query("SELECT COALESCE(SUM(amount), 0) as revenue FROM payment_transactions WHERE status = 'completed'");
            $totalRevenue = (float) ($stmt->fetch()['revenue'] ?? 0);
        } catch (PDOException $ignored) {
            $totalRevenue = 0;
        }

        // Plans statistics with keys expected by admin UI
        $stmt = $db->query("
            SELECT
                sp.id,
                sp.name,
                sp.price,
                sp.currency,
                COALESCE(active_counts.active_users, 0) as active_users,
                COALESCE(revenue_counts.revenue, 0) as revenue
            FROM subscription_plans sp
            LEFT JOIN (
                SELECT plan_id, COUNT(*) as active_users
                FROM user_subscriptions
                WHERE status = 'active' AND end_date >= CURDATE()
                GROUP BY plan_id
            ) active_counts ON active_counts.plan_id = sp.id
            LEFT JOIN (
                SELECT plan_id, SUM(amount) as revenue
                FROM payment_transactions
                WHERE status = 'completed' AND plan_id IS NOT NULL
                GROUP BY plan_id
            ) revenue_counts ON revenue_counts.plan_id = sp.id
            ORDER BY active_users DESC, sp.id ASC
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

        // Total spent should come from completed payment transactions when available.
        $totalSpent = 0;
        try {
            $stmt = $db->prepare("SELECT COALESCE(SUM(amount), 0) as total FROM payment_transactions WHERE user_id = ? AND status = 'completed'");
            $stmt->execute([$userId]);
            $totalSpent = (float) ($stmt->fetch()['total'] ?? 0);
        } catch (PDOException $ignored) {
            $totalSpent = 0;
        }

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

function isEditableCoursePlan($db, $planId)
{
    $planId = (int) $planId;
    if ($db === null || $planId <= 0) {
        return false;
    }

    $dateSql = getPlanDateWindowSql($db);
    $stmt = $db->prepare("
        SELECT id
        FROM subscription_plans
        WHERE id = ?
          AND is_active = 1
          {$dateSql}
        LIMIT 1
    ");
    $stmt->execute([$planId]);
    return (bool) $stmt->fetchColumn();
}

function isEditableCourse($db, $courseId)
{
    $courseId = (int) $courseId;
    if ($db === null || $courseId <= 0) {
        return false;
    }

    $stmt = $db->prepare("
        SELECT id
        FROM courses
        WHERE id = ?
          AND is_active = 1
        LIMIT 1
    ");
    $stmt->execute([$courseId]);
    return (bool) $stmt->fetchColumn();
}

function getCoursePermissionTarget($db, $courseId)
{
    $courseId = (int) $courseId;
    if ($db === null || $courseId <= 0) {
        return null;
    }

    $stmt = $db->prepare("
        SELECT id, title, is_free, subscription_level
        FROM courses
        WHERE id = ?
          AND is_active = 1
        LIMIT 1
    ");
    $stmt->execute([$courseId]);
    $course = $stmt->fetch(PDO::FETCH_ASSOC);

    return $course ?: null;
}

function courseSupportsPlanOverrides(array $course)
{
    return (int) ($course['is_free'] ?? 0) !== 1
        && strtolower((string) ($course['subscription_level'] ?? '')) !== 'free';
}

function normalizePlanCourseAccessType($accessType)
{
    $accessType = strtolower(trim((string) $accessType));
    return in_array($accessType, ['inherit', 'allow', 'deny'], true) ? $accessType : 'inherit';
}

function getCourseAccessLevelHierarchy()
{
    return [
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
}

function resolvePlanCourseEffectiveAccess(array $plan, array $course)
{
    $accessType = normalizePlanCourseAccessType($course['access_type'] ?? 'inherit');
    $courseLevelKey = strtolower((string) ($course['subscription_level'] ?? ''));
    $supportsOverrides = courseSupportsPlanOverrides($course);
    $hasAnyExplicitPermissions = (int) ($course['has_any_explicit_permissions'] ?? 0) > 0;

    if (!$supportsOverrides) {
        return [
            'effective_access' => 1,
            'effective_source' => 'free',
            'effective_reason' => 'Always included because this course is free.',
            'supports_plan_overrides' => 0
        ];
    }

    if ($accessType === 'allow') {
        return [
            'effective_access' => 1,
            'effective_source' => 'plan_allow',
            'effective_reason' => 'Included by an explicit plan override.',
            'supports_plan_overrides' => 1
        ];
    }

    if ($accessType === 'deny') {
        return [
            'effective_access' => 0,
            'effective_source' => 'plan_deny',
            'effective_reason' => 'Blocked by an explicit plan override.',
            'supports_plan_overrides' => 1
        ];
    }

    if ($hasAnyExplicitPermissions) {
        return [
            'effective_access' => 0,
            'effective_source' => 'other_plan_override',
            'effective_reason' => 'Uses explicit plan targeting, so plans without an explicit include are blocked.',
            'supports_plan_overrides' => 1
        ];
    }

    if ($courseLevelKey === 'all') {
        $planPrice = (float) ($plan['price'] ?? 0);
        $hasAccess = $planPrice > 0;
        return [
            'effective_access' => $hasAccess ? 1 : 0,
            'effective_source' => $hasAccess ? 'paid_catalog' : 'paid_catalog_blocked',
            'effective_reason' => $hasAccess
                ? 'Included by the paid catalog default for this plan.'
                : 'Free plans need an explicit include for paid catalog courses.',
            'supports_plan_overrides' => 1
        ];
    }

    $levelHierarchy = getCourseAccessLevelHierarchy();
    $courseLevel = $levelHierarchy[$courseLevelKey] ?? null;
    $planLevelKey = strtolower((string) ($plan['level'] ?? ''));
    if ($planLevelKey === '' && isset($plan['is_trial'])) {
        $planLevelKey = ((int) $plan['is_trial'] === 1) ? 'trial' : 'basic';
    }
    $planLevel = $levelHierarchy[$planLevelKey] ?? null;
    $hasAccess = $courseLevel !== null && $planLevel !== null && $planLevel >= $courseLevel;

    return [
        'effective_access' => $hasAccess ? 1 : 0,
        'effective_source' => $hasAccess ? 'course_default' : 'course_default_blocked',
        'effective_reason' => $hasAccess
            ? 'Included by the plan level and course default rule.'
            : 'Not included by the plan level and course default rule.',
        'supports_plan_overrides' => 1
    ];
}

function buildPlanCourseMatrixRows($planId)
{
    try {
        $db = getDB();
        if ($db === null) {
            return [];
        }

        $planId = (int) $planId;
        if ($planId <= 0) {
            return [];
        }

        $plan = getSubscriptionPlan($planId, false);
        if (!$plan) {
            return [];
        }

        $stmt = $db->prepare("
            SELECT
                c.id,
                c.title,
                c.directory_name,
                c.category,
                c.level,
                c.subscription_level,
                c.is_free,
                c.is_active,
                COALESCE(csp.access_type, 'inherit') AS access_type,
                COALESCE(explicit_rules.explicit_count, 0) AS has_any_explicit_permissions
            FROM courses c
            LEFT JOIN course_subscription_permissions csp
                ON csp.course_id = c.id
               AND csp.plan_id = ?
            LEFT JOIN (
                SELECT course_id, COUNT(*) AS explicit_count
                FROM course_subscription_permissions
                WHERE access_type IN ('allow', 'deny')
                GROUP BY course_id
            ) AS explicit_rules ON explicit_rules.course_id = c.id
            WHERE c.is_active = 1
            ORDER BY c.category, c.title
        ");
        $stmt->execute([$planId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($rows as &$row) {
            $row['access_type'] = normalizePlanCourseAccessType($row['access_type'] ?? 'inherit');
            $resolved = resolvePlanCourseEffectiveAccess($plan, $row);
            $row = array_merge($row, $resolved);
        }
        unset($row);

        return $rows;
    } catch (PDOException $e) {
        error_log("Error building plan course matrix rows: " . $e->getMessage());
        return [];
    }
}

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

        if (!isEditableCoursePlan($db, $planId) || !isEditableCourse($db, $courseId)) {
            throw new Exception('Cannot manage course permissions for an inactive plan or course.');
        }

        $course = getCoursePermissionTarget($db, $courseId);
        if (!$course || !courseSupportsPlanOverrides($course)) {
            $stmt = $db->prepare("DELETE FROM course_subscription_permissions WHERE plan_id = ? AND course_id = ?");
            $stmt->execute([$planId, $courseId]);
            return true;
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
    } catch (Exception $e) {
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

        if (!isEditableCoursePlan($db, $planId) || !isEditableCourse($db, $courseId)) {
            throw new Exception('Cannot manage course permissions for an inactive plan or course.');
        }

        $course = getCoursePermissionTarget($db, $courseId);
        if (!$course) {
            throw new Exception('Course not found.');
        }

        if (!courseSupportsPlanOverrides($course)) {
            $stmt = $db->prepare("DELETE FROM course_subscription_permissions WHERE plan_id = ? AND course_id = ?");
            $stmt->execute([$planId, $courseId]);
            return true;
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
    } catch (Exception $e) {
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
        if (!isEditableCoursePlan($db, $planId)) {
            throw new Exception('Cannot update course permissions for an inactive plan.');
        }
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
                $stmt = $db->prepare("
                    SELECT id
                    FROM courses
                    WHERE is_active = 1
                      AND is_free = 0
                      AND COALESCE(subscription_level, '') != 'free'
                ");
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
                if (!isEditableCourse($db, $courseId)) {
                    throw new Exception('One or more selected courses are no longer active.');
                }
                $course = getCoursePermissionTarget($db, $courseId);
                if (!$course) {
                    throw new Exception('One or more selected courses are no longer active.');
                }
                if (!in_array($permissionType, $allowed, true)) {
                    $permissionType = 'inherit';
                }

                if (!courseSupportsPlanOverrides($course)) {
                    $stmt = $db->prepare("DELETE FROM course_subscription_permissions WHERE plan_id = ? AND course_id = ?");
                    $stmt->execute([$planId, $courseId]);
                    continue;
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
    } catch (Exception $e) {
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

        if ((int) $fromPlanId === (int) $toPlanId) {
            return false;
        }
        if (!isEditableCoursePlan($db, $fromPlanId) || !isEditableCoursePlan($db, $toPlanId)) {
            throw new Exception('Cannot copy permissions from or to an inactive plan.');
        }

        $db->beginTransaction();

        $stmt = $db->prepare("
            SELECT csp.course_id, csp.access_type, csp.permission_level, csp.permission_type
            FROM course_subscription_permissions csp
            INNER JOIN courses c ON c.id = csp.course_id
            WHERE csp.plan_id = ?
              AND csp.access_type IN ('allow', 'deny')
              AND c.is_active = 1
              AND c.is_free = 0
              AND COALESCE(c.subscription_level, '') != 'free'
        ");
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
    } catch (Exception $e) {
        if ($db && $db->inTransaction()) {
            $db->rollBack();
        }
        error_log("Error copying course permissions: " . $e->getMessage());
        return false;
    }
}

function getPlanAccessibleCourses($planId)
{
    return buildPlanCourseMatrixRows($planId);
}

function getCoursePermissionStats($planId)
{
    try {
        $rows = buildPlanCourseMatrixRows($planId);
        if (empty($rows)) {
            return [
                'total_courses' => 0,
                'allowed_courses' => 0,
                'accessible_courses' => 0,
                'denied_courses' => 0,
                'explicit_permissions' => 0,
                'explicit_allowed_courses' => 0,
                'inherited_permissions' => 0,
                'inherited_courses' => 0,
                'free_courses' => 0,
                'default_accessible_courses' => 0,
                'default_blocked_courses' => 0
            ];
        }

        $stats = [
            'total_courses' => count($rows),
            'allowed_courses' => 0,
            'accessible_courses' => 0,
            'denied_courses' => 0,
            'explicit_permissions' => 0,
            'explicit_allowed_courses' => 0,
            'inherited_permissions' => 0,
            'inherited_courses' => 0,
            'free_courses' => 0,
            'default_accessible_courses' => 0,
            'default_blocked_courses' => 0
        ];

        foreach ($rows as $row) {
            $accessType = normalizePlanCourseAccessType($row['access_type'] ?? 'inherit');
            $effectiveAccess = (int) ($row['effective_access'] ?? 0) === 1;
            $supportsOverrides = (int) ($row['supports_plan_overrides'] ?? 0) === 1;

            if ($effectiveAccess) {
                $stats['allowed_courses']++;
                $stats['accessible_courses']++;
            }

            if (!$supportsOverrides) {
                $stats['free_courses']++;
            }

            if ($accessType === 'allow') {
                $stats['explicit_permissions']++;
                $stats['explicit_allowed_courses']++;
                continue;
            }

            if ($accessType === 'deny') {
                $stats['explicit_permissions']++;
                $stats['denied_courses']++;
                continue;
            }

            $stats['inherited_permissions']++;
            $stats['inherited_courses']++;
            if ($effectiveAccess) {
                $stats['default_accessible_courses']++;
            } else {
                $stats['default_blocked_courses']++;
            }
        }

        return $stats;
    } catch (PDOException $e) {
        error_log("Error getting course permission stats: " . $e->getMessage());
        return [
            'total_courses' => 0,
            'allowed_courses' => 0,
            'accessible_courses' => 0,
            'denied_courses' => 0,
            'explicit_permissions' => 0,
            'explicit_allowed_courses' => 0,
            'inherited_permissions' => 0,
            'inherited_courses' => 0,
            'free_courses' => 0,
            'default_accessible_courses' => 0,
            'default_blocked_courses' => 0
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

        $db->beginTransaction();

        $stmt = $db->prepare("UPDATE courses SET is_free = ?, subscription_level = ? WHERE id = ?");
        $subscriptionLevel = $isFree ? 'free' : 'all';
        $stmt->execute([$isFree ? 1 : 0, $subscriptionLevel, $courseId]);

        if ($isFree) {
            $stmt = $db->prepare("DELETE FROM course_subscription_permissions WHERE course_id = ?");
            $stmt->execute([$courseId]);
        }

        // Restricted courses remain in the paid catalog unless a plan matrix overrides access explicitly.

        $db->commit();

        return true;

    } catch (PDOException $e) {
        if ($db && $db->inTransaction()) {
            $db->rollBack();
        }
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

        if (!isEditableCoursePlan($db, $planId)) {
            throw new Exception('Cannot sync courses for an inactive plan.');
        }

        $db->beginTransaction();

        // Remove all existing assignments for this plan
        $stmt = $db->prepare("DELETE FROM course_subscription_permissions WHERE plan_id = ?");
        $stmt->execute([$planId]);

        // Add new assignments
        if (!empty($courseIds)) {
            $stmt = $db->prepare("INSERT INTO course_subscription_permissions (plan_id, course_id, access_type, permission_level, permission_type) VALUES (?, ?, 'allow', 'full', 'read')");
            foreach ($courseIds as $courseId) {
                if (!isEditableCourse($db, $courseId)) {
                    throw new Exception('One or more selected courses are no longer active.');
                }
                $course = getCoursePermissionTarget($db, $courseId);
                if (!$course) {
                    throw new Exception('One or more selected courses are no longer active.');
                }
                if (!courseSupportsPlanOverrides($course)) {
                    continue;
                }
                $stmt->execute([$planId, $courseId]);
            }
        }

        $db->commit();
        return true;

    } catch (PDOException $e) {
        $db->rollBack();
        error_log("Error syncing course plan assignments: " . $e->getMessage());
        return false;
    } catch (Exception $e) {
        if ($db && $db->inTransaction()) {
            $db->rollBack();
        }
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

        $stmt = $db->query("
            SELECT 
                c.id as course_id, 
                c.title as course_title, 
                c.is_free,
                c.subscription_level,
                sp.id as plan_id, 
                sp.name as plan_name,
                sp.level as plan_level,
                sp.is_active as plan_is_active,
                csp.access_type,
                csp.permission_level,
                csp.permission_type
            FROM courses c
            LEFT JOIN course_subscription_permissions csp ON c.id = csp.course_id
            LEFT JOIN subscription_plans sp
                ON csp.plan_id = sp.id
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
