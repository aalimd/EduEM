<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Subscription Management Functions
 * Handles subscription plans, user subscriptions, and course access permissions
 * Compatible with Hostinger shared hosting
 */

require_once __DIR__ . '/../config/env.php'; // registers EduBasic autoload (Composer + src/)
require_once __DIR__ . '/session_manager.php';
require_once __DIR__ . '/../config/db.php';

$scriptName = basename($_SERVER['SCRIPT_FILENAME'] ?? '');
if (PHP_SAPI !== 'cli' && $scriptName === 'subscription_functions.php') {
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

function getAllowedCourseLevels(): array
{
    return \EduBasic\Subscription\Levels::allowedCourseLevels();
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
function getSupportedCurrencies(): array
{
    return \EduBasic\Subscription\Currency::supported();
}



/**
 * Get all active subscription plans
 */
function getSubscriptionPlans($activeOnly = true, $includeUpcoming = false): array
{
    return \EduBasic\Subscription\Plans::list((bool) $activeOnly, (bool) $includeUpcoming);
}


function getPlanDateWindowSql($db, $alias = '', $includeUpcoming = false)
{
    return \EduBasic\Subscription\Schema::planDateWindowSql($db, (string) $alias, (bool) $includeUpcoming);
}

function getSubscriptionPaymentStatusOptions($db)
{
    return \EduBasic\Subscription\PaymentStatus::optionsForDb($db);
}

function normalizeSubscriptionPaymentStatus($db, $status)
{
    return \EduBasic\Subscription\PaymentStatus::normalizeForDb($db, (string) $status);
}

function getPaidPaymentStatusValue($db)
{
    return \EduBasic\Subscription\PaymentStatus::paidValueForDb($db);
}

function subscriptionTableHasColumn($db, $tableName, $columnName)
{
    return \EduBasic\Subscription\Schema::tableHasColumn($db, (string) $tableName, (string) $columnName);
}

function promotionCodeTablesReady($db)
{
    return \EduBasic\Subscription\Schema::promotionTablesReady($db instanceof PDO ? $db : null);
}

function normalizePromotionCodeValue($code)
{
    return \EduBasic\Subscription\Promotion::normalizeCode($code);
}

function cleanupExpiredPromotionReservations($db = null)
{
    return \EduBasic\Subscription\Promotion::cleanupExpiredReservations($db instanceof PDO ? $db : null);
}

function getPromotionCodeDetails($db, $promotionCode)
{
    if (!$db instanceof PDO) {
        return null;
    }
    return \EduBasic\Subscription\Promotion::codeDetails($db, $promotionCode);
}

function validatePromotionCodeForPlan($db, $promotionCode, $planId, $email = '')
{
    if (!$db instanceof PDO) {
        return \EduBasic\Subscription\Promotion::emptyValidationResult('Discount codes are not available right now.');
    }
    return \EduBasic\Subscription\Promotion::validateForPlan($db, $promotionCode, (int) $planId, (string) $email);
}

function reservePromotionCodeRedemption($db, array $validationResult, $pendingRegistrationId, $email, $reservationExpiresAt)
{
    if (!$db instanceof PDO) {
        return 0;
    }
    return \EduBasic\Subscription\Promotion::reserveRedemption(
        $db,
        $validationResult,
        (int) $pendingRegistrationId,
        (string) $email,
        $reservationExpiresAt
    );
}

function getPromotionRedemptionByPendingRegistration($db, $pendingRegistrationId)
{
    if (!$db instanceof PDO) {
        return null;
    }
    return \EduBasic\Subscription\Promotion::redemptionByPendingRegistration($db, (int) $pendingRegistrationId);
}

function getPromotionRedemptionById($db, $redemptionId)
{
    if (!$db instanceof PDO) {
        return null;
    }
    return \EduBasic\Subscription\Promotion::redemptionById($db, (int) $redemptionId);
}

function attachPromotionRedemptionToUser($db, $redemptionId, $userId)
{
    if (!$db instanceof PDO) {
        return false;
    }
    return \EduBasic\Subscription\Promotion::attachToUser($db, (int) $redemptionId, (int) $userId);
}

function markPromotionRedemptionApplied($db, $redemptionId, $userId = null, $paymentTransactionId = null, $notes = '')
{
    if (!$db instanceof PDO) {
        return false;
    }
    return \EduBasic\Subscription\Promotion::markApplied(
        $db,
        (int) $redemptionId,
        $userId !== null ? (int) $userId : null,
        $paymentTransactionId !== null ? (int) $paymentTransactionId : null,
        (string) $notes
    );
}

function releasePromotionRedemptionById($db, $redemptionId, $notes = '', $allowAppliedRelease = false)
{
    if (!$db instanceof PDO) {
        return false;
    }
    return \EduBasic\Subscription\Promotion::releaseById($db, (int) $redemptionId, (string) $notes, (bool) $allowAppliedRelease);
}

function releasePromotionRedemptionsForPendingRegistration($db, $pendingRegistrationId, $notes = '')
{
    if (!$db instanceof PDO) {
        return 0;
    }
    return \EduBasic\Subscription\Promotion::releaseForPendingRegistration($db, (int) $pendingRegistrationId, (string) $notes);
}
function extractPromotionDetailsFromPaymentData($paymentData): array
{
    return \EduBasic\Subscription\Promotion::extractDetailsFromPaymentData($paymentData);
}

function updateUserSubscriptionRecord($db, $subscriptionId, array $fieldValues)
{
    if (!$db instanceof PDO) {
        return false;
    }
    return \EduBasic\Subscription\Payment::updateUserSubscriptionRecord($db, (int) $subscriptionId, $fieldValues);
}

/**
 * Get user's current subscription
 */
function getUserSubscription($userId): ?array
{
    return \EduBasic\Subscription\UserSubscriptions::current((int) $userId);
}


/**
 * Check if there are any active payment methods available
 */
function hasActivePaymentMethods()
{
    return \EduBasic\Subscription\UserSubscriptions::hasActivePaymentMethods();
}


/**
 * Create a user subscription
 */
function createUserSubscription($userId, $planId, $paymentStatus = 'pending'): bool
{
    return \EduBasic\Subscription\UserSubscriptions::create((int) $userId, (int) $planId, (string) $paymentStatus);
}


function processPaymentStatusUpdate($transactionId, $status, $adminId, $options = []): array
{
    return \EduBasic\Subscription\Payment::processStatusUpdate(
        (int) $transactionId,
        (string) $status,
        (int) $adminId,
        is_array($options) ? $options : []
    );
}


/**
 * Check if user has access to a specific course based on their subscription
 * Enhanced with course_subscription_permissions table support
 */
/** BC wrapper — implementation: EduBasic\Course\Access::hasAccess */
function hasAccessToCourse($userId, $courseId): bool
{
    return \EduBasic\Course\Access::hasAccess((int) $userId, (int) $courseId);
}

/**
 * Assign a subscription plan to a user
 */
function assignUserSubscription($userId, $planId, $source = 'admin'): bool
{
    return \EduBasic\Subscription\UserSubscriptions::assign((int) $userId, (int) $planId, (string) $source);
}


/**
 * Get user's subscription history
 */
function getUserSubscriptionHistory($userId): array
{
    return \EduBasic\Subscription\UserSubscriptions::history((int) $userId);
}


/**
 * Cancel user's subscription
 */
function cancelUserSubscription($subscriptionId, $userId = null): bool
{
    return \EduBasic\Subscription\UserSubscriptions::cancel(
        (int) $subscriptionId,
        $userId !== null ? (int) $userId : null
    );
}


/**
 * Get subscription features
 */
function getSubscriptionFeatures()
{
    return \EduBasic\Subscription\Content::features();
}


/**
 * Get subscription FAQs
 */
function getSubscriptionFaqs()
{
    return \EduBasic\Subscription\Content::faqs();
}


/**
 * Check if subscription system is enabled
 * Guarded so the course_auth.php fallback cannot trigger a redeclare fatal
 * when this file is included after it in the same request.
 * @return bool True if subscription system is enabled
 */
if (!function_exists('isSubscriptionSystemEnabled')) {
    function isSubscriptionSystemEnabled(): bool
    {
        return \EduBasic\Subscription\System::isEnabled();
    }
}

/**
 * Get all courses (subscription system disabled - returns all active courses)
 * @return array Array of all active courses
 */
function getAllCourses()
{
    return \EduBasic\Subscription\Content::activeCourses();
}


/**
 * Get subscription statistics
 */
function getSubscriptionStatistics(): array
{
    return \EduBasic\Subscription\Content::statistics();
}


/**
 * Get a single subscription plan by ID
 * @param int $planId Plan ID
 * @return array|null Plan data or null if not found
 */
function getSubscriptionPlan($planId, $activeOnly = true): ?array
{
    return \EduBasic\Subscription\Plans::find((int) $planId, (bool) $activeOnly);
}


/**
 * Get user subscription statistics
 * @param int $userId User ID
 * @return array User subscription statistics
 */
function getUserSubscriptionStats($userId): array
{
    return \EduBasic\Subscription\UserSubscriptions::stats((int) $userId);
}


function getDisplayCurrency($planCurrency = null): string
{
    return \EduBasic\Subscription\Currency::display($planCurrency !== null ? (string) $planCurrency : null);
}

/**
 * Format currency amount with currency symbol
 * @param float $amount Amount to format
 * @param string $currency Currency code (default: USD)
 * @return string Formatted currency string
 */
function formatCurrency($amount, $currency = 'USD'): string
{
    return \EduBasic\Subscription\Currency::format($amount, (string) $currency);
}

/**
 * Get features for a specific plan
 * @param array $plan Plan data array
 * @return array Array of feature strings
 */
function getPlanFeatures($plan)
{
    return \EduBasic\Subscription\Content::planFeatures(is_array($plan) ? $plan : []);
}


// ================================
// Course-Plan Assignment Functions
// ================================

function isEditableCoursePlan($db, $planId)
{
    return \EduBasic\Subscription\PlanCourses::isEditablePlan($db instanceof PDO ? $db : null, (int) $planId);
}


function isEditableCourse($db, $courseId)
{
    return \EduBasic\Subscription\PlanCourses::isEditableCourse($db instanceof PDO ? $db : null, (int) $courseId);
}


function getCoursePermissionTarget($db, $courseId)
{
    return \EduBasic\Subscription\PlanCourses::coursePermissionTarget($db instanceof PDO ? $db : null, (int) $courseId);
}


function courseSupportsPlanOverrides(array $course)
{
    return \EduBasic\Subscription\Levels::courseSupportsPlanOverrides($course);
}

function normalizePlanCourseAccessType($accessType)
{
    return \EduBasic\Subscription\Levels::normalizeAccessType($accessType);
}

function getCourseAccessLevelHierarchy()
{
    return \EduBasic\Subscription\Levels::accessHierarchy();
}

function resolvePlanCourseEffectiveAccess(array $plan, array $course)
{
    return \EduBasic\Subscription\Levels::resolvePlanCourseEffectiveAccess($plan, $course);
}

function buildPlanCourseMatrixRows($planId)
{
    return \EduBasic\Subscription\PlanCourses::matrixRows((int) $planId);
}


/**
 * Get all courses assigned to a specific plan
 * @param int $planId Plan ID
 * @return array Array of course data
 */
function getPlanCourses($planId)
{
    return \EduBasic\Subscription\PlanCourses::planCourses((int) $planId);
}


/**
 * Get all plans that include a specific course
 * @param int $courseId Course ID
 * @return array Array of plan data
 */
function getCoursePlans($courseId)
{
    return \EduBasic\Subscription\PlanCourses::coursePlans((int) $courseId);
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
    return \EduBasic\Subscription\PlanCourses::assignCourse((int) $planId, (int) $courseId, (string) $permissionLevel, (string) $permissionType);
}


function setCoursePlanPermission($courseId, $planId, $permissionType)
{
    return \EduBasic\Subscription\PlanCourses::setPermission((int) $courseId, (int) $planId, (string) $permissionType);
}


function bulkSetCoursePermissions($planId, $coursePermissions)
{
    return \EduBasic\Subscription\PlanCourses::bulkSetPermissions((int) $planId, is_array($coursePermissions) ? $coursePermissions : []);
}


function copyCoursePermissions($fromPlanId, $toPlanId)
{
    return \EduBasic\Subscription\PlanCourses::copyPermissions((int) $fromPlanId, (int) $toPlanId);
}


function getPlanAccessibleCourses($planId)
{
    return \EduBasic\Subscription\PlanCourses::accessibleCourses((int) $planId);
}


function getCoursePermissionStats($planId)
{
    return \EduBasic\Subscription\PlanCourses::permissionStats((int) $planId);
}


/**
 * Remove a course from a subscription plan
 * @param int $planId Plan ID
 * @param int $courseId Course ID
 * @return bool Success status
 */
function removeCourseFromPlan($planId, $courseId)
{
    return \EduBasic\Subscription\PlanCourses::removeCourse((int) $planId, (int) $courseId);
}


/**
 * Set a course as free (accessible to all) or restricted
 * @param int $courseId Course ID
 * @param bool $isFree True to make free, false to require subscription
 * @return bool Success status
 */
function setCourseAccessMode($courseId, $isFree)
{
    return \EduBasic\Subscription\PlanCourses::setCourseAccessMode((int) $courseId, (bool) $isFree);
}


/**
 * Sync course assignments for a plan (replace all current assignments)
 * @param int $planId Plan ID
 * @param array $courseIds Array of course IDs to assign
 * @return bool Success status
 */
function syncCoursePlanAssignments($planId, $courseIds)
{
    return \EduBasic\Subscription\PlanCourses::syncAssignments((int) $planId, is_array($courseIds) ? $courseIds : []);
}


/**
 * Get all course-plan assignments for admin display
 * @return array Array of all assignments with course and plan details
 */
function getAllCourseAssignments()
{
    return \EduBasic\Subscription\PlanCourses::allAssignments();
}

?>
