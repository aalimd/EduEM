<?php
/**
 * Admin Subscription Management
 * Requires admin role authentication
 */

// Include authentication first
require_once '../includes/auth.php';
checkRole('admin');

// Validate authentication and session
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

// Set page title
$pageTitle = 'Subscription Management';

// Subscription system is now enabled for admin management
define('IN_SUBSCRIPTION_ADMIN', true);
require_once '../includes/subscription_functions.php';
require_once '../includes/header.php';

// Include CSRF protection
require_once '../includes/csrf.php';
$csrfToken = generateCSRFToken();

// Handle form submissions (Moved to top to prevent header issues)
$message = '';
$error = '';
$redirectPlanId = 0;

function computePlanDurationDays($startDate, $endDate, $fallback)
{
    if (!$startDate || !$endDate) {
        return $fallback;
    }
    try {
        $start = new DateTime($startDate);
        $end = new DateTime($endDate);
        if ($end < $start) {
            return $fallback;
        }
        $days = (int) $start->diff($end)->days + 1;
        return $days > 0 ? $days : $fallback;
    } catch (Exception $e) {
        return $fallback;
    }
}

function getPlanLevelOptions($db)
{
    $fallback = ['free', 'basic', 'premium', 'vip'];
    if (!$db) {
        return $fallback;
    }
    try {
        $stmt = $db->query("SHOW COLUMNS FROM subscription_plans LIKE 'level'");
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row || !isset($row['Type'])) {
            return $fallback;
        }
        if (preg_match("/^enum\((.*)\)$/", $row['Type'], $matches)) {
            $values = str_getcsv($matches[1], ',', "'");
            $values = array_values(array_filter(array_map(function ($value) {
                return strtolower(trim($value));
            }, $values), 'strlen'));
            if (!empty($values)) {
                return $values;
            }
        }
    } catch (Exception $e) {
        return $fallback;
    }
    return $fallback;
}

function formatPlanLevelLabel($level)
{
    $normalized = strtolower((string) $level);
    if ($normalized === 'vip') {
        return 'VIP';
    }
    return ucfirst($normalized);
}

function getPlanAccessibleCourseCount($planId)
{
    static $cache = [];

    $planId = (int) $planId;
    if ($planId <= 0) {
        return 0;
    }
    if (array_key_exists($planId, $cache)) {
        return $cache[$planId];
    }

    $stats = function_exists('getCoursePermissionStats') ? getCoursePermissionStats($planId) : [];
    $cache[$planId] = (int) ($stats['accessible_courses'] ?? $stats['allowed_courses'] ?? 0);

    return $cache[$planId];
}

function formatPlanAccessibleCourseLabel($count)
{
    $count = max(0, (int) $count);
    return $count . ' accessible course' . ($count === 1 ? '' : 's');
}

function formatPlanEnrollmentLimitLabel($maxCourses)
{
    $maxCourses = (int) $maxCourses;
    if ($maxCourses < 0) {
        return 'Unlimited enrollments';
    }
    if ($maxCourses === 0) {
        return 'No new enrollments';
    }
    return 'Enroll in up to ' . $maxCourses . ' course' . ($maxCourses === 1 ? '' : 's');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF token
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $error = 'Security validation failed (CSRF). Please refresh and try again.';
    } else {
        if (isset($_POST['action'])) {
            try {
                $db = getDB();

                switch ($_POST['action']) {
                    case 'create_faq':
                        $question = trim($_POST['question']);
                        $answer = trim($_POST['answer']);
                        $sortOrder = (int) $_POST['sort_order'];

                        $stmt = $db->prepare("
                            INSERT INTO subscription_faqs (question, answer, sort_order, created_at, updated_at)
                            VALUES (?, ?, ?, NOW(), NOW())
                        ");
                        $stmt->execute([$question, $answer, $sortOrder]);
                        $message = 'FAQ added successfully.';
                        break;

                    case 'update_faq':
                        $faqId = (int) $_POST['faq_id'];
                        $question = trim($_POST['question']);
                        $answer = trim($_POST['answer']);
                        $sortOrder = (int) $_POST['sort_order'];

                        $stmt = $db->prepare("
                            UPDATE subscription_faqs
                            SET question = ?, answer = ?, sort_order = ?, updated_at = NOW()
                            WHERE id = ?
                        ");
                        $stmt->execute([$question, $answer, $sortOrder, $faqId]);
                        $message = 'FAQ updated successfully.';
                        break;

                    case 'delete_faq':
                        $faqId = (int) $_POST['faq_id'];

                        $stmt = $db->prepare("DELETE FROM subscription_faqs WHERE id = ?");
                        $stmt->execute([$faqId]);
                        $message = 'FAQ deleted successfully.';
                        break;

                    case 'create_feature':
                        $title = trim($_POST['title']);
                        $description = trim($_POST['description']);
                        $icon = trim($_POST['icon']);
                        $iconColor = trim($_POST['icon_color']);
                        $sortOrder = (int) $_POST['sort_order'];

                        $stmt = $db->prepare("
                            INSERT INTO subscription_features (title, description, icon, icon_color, sort_order, created_at, updated_at)
                            VALUES (?, ?, ?, ?, ?, NOW(), NOW())
                        ");
                        $stmt->execute([$title, $description, $icon, $iconColor, $sortOrder]);
                        $message = 'Feature added successfully.';
                        break;

                    case 'update_feature':
                        $featureId = (int) $_POST['feature_id'];
                        $title = trim($_POST['title']);
                        $description = trim($_POST['description']);
                        $icon = trim($_POST['icon']);
                        $iconColor = trim($_POST['icon_color']);
                        $sortOrder = (int) $_POST['sort_order'];

                        $stmt = $db->prepare("
                            UPDATE subscription_features
                            SET title = ?, description = ?, icon = ?, icon_color = ?, sort_order = ?, updated_at = NOW()
                            WHERE id = ?
                        ");
                        $stmt->execute([$title, $description, $icon, $iconColor, $sortOrder, $featureId]);
                        $message = 'Feature updated successfully.';
                        break;

                    case 'delete_feature':
                        $featureId = (int) $_POST['feature_id'];

                        $stmt = $db->prepare("DELETE FROM subscription_features WHERE id = ?");
                        $stmt->execute([$featureId]);
                        $message = 'Feature deleted successfully.';
                        break;

                    case 'toggle_system':
                        $enabled = isset($_POST['subscription_enabled']) ? 'true' : 'false';
                        updateSystemSetting('subscription_system_enabled', $enabled);
                        $message = 'Subscription system ' . ($enabled === 'true' ? 'enabled' : 'disabled') . ' successfully.';
                        break;

                    case 'create_plan':
                        $name = trim($_POST['name']);
                        $nameAr = trim($_POST['name_ar'] ?? '');
                        $description = trim($_POST['description']);
                        $descriptionAr = trim($_POST['description_ar'] ?? '');
                        $price = (float) $_POST['price'];
                        $currency = trim($_POST['currency'] ?? 'SAR');
                        $level = strtolower(trim($_POST['level'] ?? 'basic'));
                        $allowedLevels = getPlanLevelOptions($db);
                        if (!in_array($level, $allowedLevels, true)) {
                            $level = $allowedLevels[0] ?? 'basic';
                        }
                        $duration = (int) $_POST['duration_days'];
                        $maxCourses = (int) $_POST['max_courses'];
                        $isActive = isset($_POST['is_active']) ? 1 : 0;
                        $sortOrder = (int) $_POST['sort_order'];
                        $startDate = trim($_POST['start_date'] ?? '');
                        $endDate = trim($_POST['end_date'] ?? '');
                        $startDate = $startDate !== '' ? $startDate : null;
                        $endDate = $endDate !== '' ? $endDate : null;
                        $duration = computePlanDurationDays($startDate, $endDate, $duration);

                        $stmt = $db->prepare("
                            INSERT INTO subscription_plans
                            (name, name_ar, description, description_ar, price, currency, level, duration_days, max_courses, start_date, end_date, is_active, sort_order, created_at, updated_at)
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
                        ");
                        $stmt->execute([$name, $nameAr, $description, $descriptionAr, $price, $currency, $level, $duration, $maxCourses, $startDate, $endDate, $isActive, $sortOrder]);
                        $message = 'Subscription plan created successfully.';
                        if (isset($_POST['open_course_access'])) {
                            $redirectPlanId = (int) $db->lastInsertId();
                        }
                        break;

                    case 'delete_plan':
                        $planId = (int) $_POST['plan_id'];

                        // Check if any users or transactions still reference this plan
                        $stmt = $db->prepare("SELECT COUNT(*) as count FROM user_subscriptions WHERE plan_id = ?");
                        $stmt->execute([$planId]);
                        $result = $stmt->fetch();

                        if ($result['count'] > 0) {
                            $error = 'Cannot delete this plan because ' . $result['count'] . ' user(s) have this subscription. Please cancel their subscriptions first.';
                        } else {
                            $stmt = $db->prepare("SELECT COUNT(*) as count FROM payment_transactions WHERE plan_id = ?");
                            $stmt->execute([$planId]);
                            $paymentCount = (int) ($stmt->fetch()['count'] ?? 0);

                            if ($paymentCount > 0) {
                                $error = 'Cannot delete this plan because it has payment history.';
                                break;
                            }

                            $stmt = $db->prepare("SELECT COUNT(*) as count FROM pending_registrations WHERE plan_id = ?");
                            $stmt->execute([$planId]);
                            $pendingCount = (int) ($stmt->fetch()['count'] ?? 0);
                            if ($pendingCount > 0) {
                                $error = 'Cannot delete this plan because pending registrations still reference it.';
                                break;
                            }

                            $stmt = $db->prepare("SELECT COUNT(*) as count FROM users WHERE current_plan_id = ?");
                            $stmt->execute([$planId]);
                            $userCount = (int) ($stmt->fetch()['count'] ?? 0);
                            if ($userCount > 0) {
                                $error = 'Cannot delete this plan because user accounts still reference it.';
                                break;
                            }

                            $stmt = $db->prepare("DELETE FROM subscription_plans WHERE id = ?");
                            $stmt->execute([$planId]);
                            $message = 'Subscription plan deleted successfully.';
                        }
                        break;

                    case 'update_plan':
                        $planId = (int) $_POST['plan_id'];
                        $name = trim($_POST['name']);
                        $nameAr = trim($_POST['name_ar'] ?? '');
                        $description = trim($_POST['description']);
                        $descriptionAr = trim($_POST['description_ar'] ?? '');
                        $price = (float) $_POST['price'];
                        $currency = trim($_POST['currency'] ?? 'SAR');
                        $level = strtolower(trim($_POST['level'] ?? 'basic'));
                        $allowedLevels = getPlanLevelOptions($db);
                        if (!in_array($level, $allowedLevels, true)) {
                            $level = $allowedLevels[0] ?? 'basic';
                        }
                        $duration = (int) $_POST['duration_days'];
                        $maxCourses = (int) $_POST['max_courses'];
                        $isActive = isset($_POST['is_active']) ? 1 : 0;
                        $sortOrder = (int) $_POST['sort_order'];
                        $startDate = trim($_POST['start_date'] ?? '');
                        $endDate = trim($_POST['end_date'] ?? '');
                        $startDate = $startDate !== '' ? $startDate : null;
                        $endDate = $endDate !== '' ? $endDate : null;
                        $duration = computePlanDurationDays($startDate, $endDate, $duration);

                        $stmt = $db->prepare("
                            UPDATE subscription_plans SET
                            name = ?, name_ar = ?, description = ?, description_ar = ?,
                            price = ?, currency = ?, level = ?, duration_days = ?, max_courses = ?, start_date = ?, end_date = ?, is_active = ?, sort_order = ?, updated_at = NOW()
                            WHERE id = ?
                        ");
                        $stmt->execute([$name, $nameAr, $description, $descriptionAr, $price, $currency, $level, $duration, $maxCourses, $startDate, $endDate, $isActive, $sortOrder, $planId]);
                        $message = 'Subscription plan updated successfully.';
                        if (isset($_POST['open_course_access'])) {
                            $redirectPlanId = $planId;
                        }
                        break;

                    case 'bulk_set_plan_level':
                        $level = strtolower(trim($_POST['level'] ?? ''));
                        $allowedLevels = getPlanLevelOptions($db);
                        if (!in_array($level, $allowedLevels, true)) {
                            throw new Exception('Invalid level selected.');
                        }
                        $planIdsRaw = trim($_POST['plan_ids'] ?? '');
                        $planIds = array_values(array_filter(array_map('intval', explode(',', $planIdsRaw))));
                        if (empty($planIds)) {
                            throw new Exception('Select at least one plan.');
                        }
                        $placeholders = implode(',', array_fill(0, count($planIds), '?'));
                        $stmt = $db->prepare("UPDATE subscription_plans SET level = ?, updated_at = NOW() WHERE id IN ($placeholders)");
                        $stmt->execute(array_merge([$level], $planIds));
                        $message = 'Plan levels updated successfully.';
                        break;

                    case 'assign_subscription':
                        $userId = (int) $_POST['user_id'];
                        $planId = (int) $_POST['plan_id'];
                        $notes = trim($_POST['notes']);

                        $plan = getSubscriptionPlan($planId);
                        if (!$plan) {
                            $error = 'Selected plan is not active or no longer available.';
                            break;
                        }
                        $planPrice = (float) ($plan['price'] ?? 0);
                        if ($planPrice > 0) {
                            $error = 'Cannot assign a paid plan without a completed payment. Approve payment first.';
                            break;
                        }

                        $activeSubscription = getUserSubscription($userId);
                        if ($activeSubscription) {
                            $activePlanId = (int) ($activeSubscription['plan_id'] ?? 0);
                            if ($activePlanId === $planId) {
                                $message = 'User already has this active subscription.';
                                break;
                            }

                            $error = 'User already has an active subscription. Cancel it before assigning a new plan.';
                            break;
                        }

                        if (!assignUserSubscription($userId, $planId, 'admin')) {
                            $error = 'Failed to assign subscription.';
                            break;
                        }

                        $message = 'Subscription assigned successfully.';
                        break;

                    case 'cancel_subscription':
                        $subscriptionId = (int) $_POST['subscription_id'];
                        if (cancelUserSubscription($subscriptionId)) {
                            $message = 'Subscription cancelled successfully.';
                        } else {
                            $error = 'Failed to cancel subscription.';
                        }
                        break;

                    case 'delete_subscription':
                        $subscriptionId = (int) $_POST['subscription_id'];

                        // First, check if subscription exists
                        $stmt = $db->prepare("SELECT * FROM user_subscriptions WHERE id = ?");
                        $stmt->execute([$subscriptionId]);
                        $subscription = $stmt->fetch();

                        if (!$subscription) {
                            $error = 'Subscription not found.';
                        } else {
                            $paymentStatus = strtolower((string) ($subscription['payment_status'] ?? 'pending'));
                            $status = strtolower((string) ($subscription['status'] ?? ''));
                            if (!in_array($status, ['pending', 'cancelled'], true) || $paymentStatus !== 'pending') {
                                $error = 'Permanent deletion is only allowed for unpaid pending or cancelled subscriptions.';
                                break;
                            }

                            $stmt = $db->prepare("SELECT COUNT(*) as count FROM payment_transactions WHERE subscription_id = ?");
                            $stmt->execute([$subscriptionId]);
                            $paymentCount = (int) ($stmt->fetch()['count'] ?? 0);
                            if ($paymentCount > 0) {
                                $error = 'Subscription has payment history and cannot be deleted permanently. Cancel it instead.';
                                break;
                            }

                            $stmt = $db->prepare("DELETE FROM user_subscriptions WHERE id = ?");
                            $stmt->execute([$subscriptionId]);

                            $userId = (int) ($subscription['user_id'] ?? 0);
                            if ($userId > 0) {
                                $stmt = $db->prepare("SELECT COUNT(*) as count FROM user_subscriptions WHERE user_id = ? AND status = 'active' AND end_date >= CURDATE()");
                                $stmt->execute([$userId]);
                                $activeCount = (int) ($stmt->fetch()['count'] ?? 0);
                                if ($activeCount === 0) {
                                    $stmt = $db->prepare("UPDATE users SET subscription_status = 'none', current_plan_id = NULL, subscription_end_date = NULL WHERE id = ?");
                                    $stmt->execute([$userId]);
                                }
                            }

                            $message = 'Subscription deleted permanently.';
                        }
                        break;

                    case 'update_settings':
                        $settings = [
                            'trial_auto_assign' => isset($_POST['trial_auto_assign']) ? 'true' : 'false',
                            'free_course_limit' => (int) $_POST['free_course_limit'],
                            'currency' => trim($_POST['currency'])
                        ];

                        foreach ($settings as $key => $value) {
                            updateSystemSetting($key, $value);
                        }
                        $message = 'System settings updated successfully.';
                        break;

                    case 'update_pricing_settings':
                        $settings = [
                            'currency' => trim($_POST['default_currency']),
                            'price_update_mode' => trim($_POST['price_update_mode']),
                            'currency_display_mode' => trim($_POST['currency_display_mode'] ?? 'system')
                        ];

                        foreach ($settings as $key => $value) {
                            updateSystemSetting($key, $value);
                        }
                        $message = 'Pricing settings updated successfully.';
                        break;

                    case 'bulk_update_prices':
                        $fromCurrency = trim($_POST['bulk_currency_from']);
                        $toCurrency = trim($_POST['bulk_currency_to']);
                        $customRate = !empty($_POST['bulk_conversion_rate']) ? (float) $_POST['bulk_conversion_rate'] : null;

                        try {
                            $db = getDB();
                            if ($customRate === null || $customRate <= 0) {
                                throw new Exception('Provide a conversion rate greater than zero before updating plan currencies.');
                            }

                            // Get all plans
                            $stmt = $db->prepare("SELECT id, price, currency FROM subscription_plans WHERE is_active = 1");
                            $stmt->execute();
                            $plans = $stmt->fetchAll();

                            $updatedCount = 0;
                            foreach ($plans as $plan) {
                                if ($plan['currency'] === $fromCurrency) {
                                    // Convert price
                                    $newPrice = $plan['price'] * $customRate;

                                    // Update plan
                                    $stmt = $db->prepare("UPDATE subscription_plans SET price = ?, currency = ? WHERE id = ?");
                                    $stmt->execute([$newPrice, $toCurrency, $plan['id']]);
                                    $updatedCount++;
                                }
                            }

                            $message = "Successfully updated prices for {$updatedCount} subscription plans.";
                        } catch (Exception $e) {
                            $error = ($e instanceof PDOException)
                                ? 'Database operation failed while updating prices.'
                                : ('Error updating prices: ' . $e->getMessage());
                            error_log("subscriptions bulk_update_prices error: " . $e->getMessage());
                        }
                        break;

                    case 'create_payment_method':
                        $name = trim($_POST['name']);
                        $description = trim($_POST['description']);
                        $provider = trim($_POST['provider']);
                        $providerConfig = trim($_POST['provider_config'] ?? '');
                        $currency = trim($_POST['currency']);
                        $processingFee = (float) $_POST['processing_fee'];
                        $minAmount = (float) $_POST['min_amount'];
                        $maxAmount = (float) $_POST['max_amount'];
                        $isActive = isset($_POST['is_active']) ? 1 : 0;
                        $sortOrder = (int) $_POST['sort_order'];
                        $testMode = isset($_POST['test_mode']) ? 1 : 0;

                        $stmt = $db->prepare("
                            INSERT INTO payment_methods
                            (name, description, provider, provider_config, currency, processing_fee, min_amount, max_amount, is_active, sort_order, test_mode, created_at, updated_at)
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
                        ");
                        $stmt->execute([$name, $description, $provider, $providerConfig, $currency, $processingFee, $minAmount, $maxAmount, $isActive, $sortOrder, $testMode]);
                        $message = 'Payment method created successfully.';
                        break;

                    case 'update_payment_method':
                        $methodId = (int) $_POST['method_id'];
                        $name = trim($_POST['name']);
                        $description = trim($_POST['description']);
                        $provider = trim($_POST['provider']);
                        $providerConfig = trim($_POST['provider_config'] ?? '');
                        $currency = trim($_POST['currency']);
                        $processingFee = (float) $_POST['processing_fee'];
                        $minAmount = (float) $_POST['min_amount'];
                        $maxAmount = (float) $_POST['max_amount'];
                        $isActive = isset($_POST['is_active']) ? 1 : 0;
                        $sortOrder = (int) $_POST['sort_order'];
                        $testMode = isset($_POST['test_mode']) ? 1 : 0;

                        $stmt = $db->prepare("
                            UPDATE payment_methods SET
                            name = ?, description = ?, provider = ?, provider_config = ?, currency = ?,
                            processing_fee = ?, min_amount = ?, max_amount = ?,
                            is_active = ?, sort_order = ?, test_mode = ?, updated_at = NOW()
                            WHERE id = ?
                        ");
                        $stmt->execute([$name, $description, $provider, $providerConfig, $currency, $processingFee, $minAmount, $maxAmount, $isActive, $sortOrder, $testMode, $methodId]);
                        $message = 'Payment method updated successfully.';
                        break;

                    case 'delete_payment_method':
                        $methodId = (int) $_POST['method_id'];

                        // Check if payment_transactions table exists and if any transactions use this method
                        try {
                            $stmt = $db->prepare("SELECT COUNT(*) as count FROM payment_transactions WHERE payment_method_id = ?");
                            $stmt->execute([$methodId]);
                            $result = $stmt->fetch();

                            if ($result['count'] > 0) {
                                $error = 'Cannot delete this payment method because it has ' . $result['count'] . ' transaction(s). Please disable it instead.';
                                break;
                            }
                        } catch (PDOException $e) {
                            // Only ignore if the payment_transactions table doesn't exist (SQLSTATE 42S02)
                            if ($e->getCode() !== '42S02') {
                                $error = function_exists('publicErrorMessage') ? publicErrorMessage($e, 'Unable to check payment transactions. Please try again.') : 'Unable to check payment transactions. Please try again.';
                                break;
                            }
                        }

                        $stmt = $db->prepare("DELETE FROM payment_methods WHERE id = ?");
                        $stmt->execute([$methodId]);
                        $message = 'Payment method deleted successfully.';
                        break;
                }
            } catch (Exception $e) {
                $error = ($e instanceof PDOException)
                    ? 'Database operation failed. Please try again.'
                    : ('Error: ' . $e->getMessage());
                error_log("subscriptions action error: " . $e->getMessage());
            }
        }
    }
}

// Smart auto-setup function (runs expensive setup only once)
function autoSetupSubscriptionSystem()
{
    $allowWebSetup = php_sapi_name() === 'cli';
    if (!$allowWebSetup && class_exists('EnvLoader') && method_exists('EnvLoader', 'isLocal') && method_exists('EnvLoader', 'isDebug')) {
        $allowWebSetup = EnvLoader::isLocal() && EnvLoader::isDebug();
    }
    if (!$allowWebSetup) {
        return true;
    }

    $db = getDB();

    // Skip expensive setup if already initialized
    try {
        $stmt = $db->query("SELECT setting_value FROM system_settings WHERE setting_key = 'subscription_system_initialized' LIMIT 1");
        if ($stmt && $row = $stmt->fetch()) {
            if ($row['setting_value'] === 'true') {
                return true;
            }
        }
    } catch (PDOException $e) {
        // system_settings table may not exist yet, continue with setup
    }

    try {
        // Check if tables exist
        $tablesExist = true;
        $requiredTables = ['subscription_plans', 'subscription_features', 'plan_features', 'system_settings'];

        foreach ($requiredTables as $table) {
            if (!(function_exists('dbTableExists') ? dbTableExists($db, $table) : false)) {
                $tablesExist = false;
                break;
            }
        }

        if (!$tablesExist) {
            // Execute schema
            $schemaFile = '../config/subscription_schema.sql';
            if (file_exists($schemaFile)) {
                $schema = file_get_contents($schemaFile);
                $statements = array_filter(array_map('trim', explode(';', $schema)));

                foreach ($statements as $statement) {
                    if (!empty($statement) && !preg_match('/^--/', $statement)) {
                        try {
                            $db->exec($statement);
                        } catch (PDOException $e) {
                            // Ignore some errors on re-run
                            if (!preg_match('/already exists|duplicate key/i', $e->getMessage())) {
                                error_log("Schema error: " . $e->getMessage());
                            }
                        }
                    }
                }
            }
        }
        if ($tablesExist) {
            $stmt = $db->query("SHOW COLUMNS FROM subscription_plans LIKE 'start_date'");
            if (!$stmt || $stmt->fetchColumn() === false) {
                $db->exec("ALTER TABLE subscription_plans ADD COLUMN start_date DATE NULL AFTER max_courses");
            }
            $stmt = $db->query("SHOW COLUMNS FROM subscription_plans LIKE 'end_date'");
            if (!$stmt || $stmt->fetchColumn() === false) {
                $db->exec("ALTER TABLE subscription_plans ADD COLUMN end_date DATE NULL AFTER start_date");
            }
        }

        // Ensure default data exists
        $stmt = $db->query("SELECT COUNT(*) as count FROM subscription_plans");
        if ($stmt->fetch()['count'] == 0) {
            // Insert default plans
            $plans = [
                [1, 'Free Plan', 'Free Plan', 'Basic access to selected courses', 'Basic access to selected courses', 0.00, 'USD', 30, 'basic', 5, 1, 1],
                [2, 'Basic Plan', 'Basic Plan', 'Access to all basic courses with progress tracking', 'Access to all basic courses with progress tracking', 9.99, 'USD', 30, 'premium', 50, 1, 2],
                [3, 'Premium Plan', 'Premium Plan', 'Full access to all courses with advanced features', 'Full access to all courses with advanced features', 19.99, 'USD', 30, 'vip', NULL, 1, 3]
            ];

            $stmt = $db->prepare("INSERT IGNORE INTO subscription_plans (id, name, name_ar, description, description_ar, price, currency, duration_days, level, max_courses, is_active, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            foreach ($plans as $plan) {
                $stmt->execute($plan);
            }
        }

        // Ensure features exist
        $stmt = $db->query("SELECT COUNT(*) as count FROM subscription_features");
        if ($stmt->fetch()['count'] == 0) {
            $features = [
                [1, 'Course Access', 'Course Access', 'Access to courses based on your plan', 'Access to courses based on your plan', 'fas fa-graduation-cap', 'blue', 1, 1],
                [2, 'Progress Tracking', 'Progress Tracking', 'Track your learning progress', 'Track your learning progress', 'fas fa-chart-line', 'green', 1, 2],
                [3, 'Certificates', 'Certificates', 'Download completion certificates', 'Download completion certificates', 'fas fa-certificate', 'purple', 1, 3],
                [4, 'Priority Support', 'Priority Support', 'Get help faster with priority support', 'Get help faster with priority support', 'fas fa-headset', 'orange', 1, 4],
                [5, 'Downloadable Materials', 'Downloadable Materials', 'Download course materials for offline access', 'Download course materials for offline access', 'fas fa-download', 'teal', 1, 5]
            ];

            $stmt = $db->prepare("INSERT IGNORE INTO subscription_features (id, title, title_ar, description, description_ar, icon, icon_color, is_active, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
            foreach ($features as $feature) {
                $stmt->execute($feature);
            }
        }

        // Link features to plans
        $stmt = $db->query("SELECT COUNT(*) as count FROM plan_features");
        if ($stmt->fetch()['count'] == 0) {
            $planFeatures = [
                [1, 1, 1],
                [1, 2, 2],
                [1, 3, 3], // Free plan features
                [2, 1, 1],
                [2, 2, 2],
                [2, 3, 3],
                [2, 4, 4], // Basic plan features
                [3, 1, 1],
                [3, 2, 2],
                [3, 3, 3],
                [3, 4, 4],
                [3, 5, 5] // Premium plan features
            ];

            $stmt = $db->prepare("INSERT IGNORE INTO plan_features (plan_id, feature_id, sort_order) VALUES (?, ?, ?)");
            foreach ($planFeatures as $feature) {
                $stmt->execute($feature);
            }
        }

        // Mark as initialized so this doesn't run again
        try {
            $db->exec("INSERT INTO system_settings (setting_key, setting_value) VALUES ('subscription_system_initialized', 'true') ON DUPLICATE KEY UPDATE setting_value = 'true'");
        } catch (PDOException $e) {
            // Non-critical, will just re-run setup next time
        }

        return true;
    } catch (Exception $e) {
        error_log("Auto-setup error: " . $e->getMessage());
        return false;
    }
}

// Run auto-setup
autoSetupSubscriptionSystem();

// Ensure subscription system defaults exist
initializeSubscriptionSettings();
clearSystemSettingsCache();

$stats = getSubscriptionStatistics();
$systemEnabled = getSystemSetting('subscription_system_enabled', 'true') === 'true';
$activationRequired = getSystemSetting('subscription_activation_required', 'false') === 'true';
$plans = getSubscriptionPlans(false);
$features = getSubscriptionFeatures();
$faqs = getSubscriptionFaqs();
$dbForLevels = getDB();
$planLevelOptions = getPlanLevelOptions($dbForLevels);

$nonCompliantCount = 0;
$nonCompliantUsers = [];
try {
    $db = getDB();
    if ($db) {
        $countStmt = $db->query("
            SELECT COUNT(*) 
            FROM users u
            LEFT JOIN user_subscriptions us
                ON us.user_id = u.id
                AND us.status = 'active'
                AND us.end_date >= CURDATE()
            WHERE u.role = 'student'
              AND u.is_active = 1
              AND u.admin_approved = 1
              AND u.email_verified = 1
              AND us.id IS NULL
        ");
        $nonCompliantCount = (int) $countStmt->fetchColumn();

        $stmt = $db->prepare("
            SELECT u.id, u.first_name, u.last_name, u.email, u.username, u.created_at
            FROM users u
            LEFT JOIN user_subscriptions us
                ON us.user_id = u.id
                AND us.status = 'active'
                AND us.end_date >= CURDATE()
            WHERE u.role = 'student'
              AND u.is_active = 1
              AND u.admin_approved = 1
              AND u.email_verified = 1
              AND us.id IS NULL
            ORDER BY u.created_at DESC
            LIMIT 25
        ");
        $stmt->execute();
        $nonCompliantUsers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
} catch (Exception $e) {
    $nonCompliantCount = 0;
    $nonCompliantUsers = [];
}

// Handle form submissions
// (Moved to top)

// Get recent subscriptions
$recentSubscriptions = [];
try {
    $db = getDB();
    $stmt = $db->prepare("
        SELECT us.*, u.first_name, u.last_name, sp.name as plan_name
        FROM user_subscriptions us
        JOIN users u ON us.user_id = u.id
        JOIN subscription_plans sp ON us.plan_id = sp.id
        ORDER BY us.created_at DESC
        LIMIT 10
    ");
    $stmt->execute();
    $recentSubscriptions = $stmt->fetchAll();
} catch (PDOException $e) {
    $recentSubscriptions = [];
}
?>

<?php if ($message): ?>
    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded relative mb-4">
        <strong class="font-bold">Success!</strong>
        <span class="block sm:inline"><?php echo htmlspecialchars($message); ?></span>
    </div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded relative mb-4">
        <strong class="font-bold">Error!</strong>
        <span class="block sm:inline"><?php echo htmlspecialchars($error); ?></span>
    </div>
<?php endif; ?>

<?php if ($redirectPlanId): ?>
    <script>
        window.location.href = 'course_plan_assignment.php?tab=plan&plan_id=<?php echo (int) $redirectPlanId; ?>';
    </script>
<?php endif; ?>

<?php if (empty($plans) && empty($features) && empty($faqs) && empty($recentSubscriptions)): ?>
    <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 px-4 py-3 rounded relative mb-6">
        <strong class="font-bold">Notice:</strong>
        <span class="block sm:inline">No subscription data found yet. You can run the setup script
            <code>scripts/setup_subscription_system.php</code> or add plans and features manually.</span>
    </div>
<?php endif; ?>

<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <i class="fas fa-crown text-yellow-500 text-2xl"></i>
            </div>
            <div class="ml-4">
                <div class="text-sm font-medium text-gray-500">Total Subscriptions</div>
                <div class="text-2xl font-bold text-gray-900">
                    <?php echo number_format($stats['total_subscriptions']); ?>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <i class="fas fa-check-circle text-green-500 text-2xl"></i>
            </div>
            <div class="ml-4">
                <div class="text-sm font-medium text-gray-500">Active Subscriptions</div>
                <div class="text-2xl font-bold text-gray-900">
                    <h3 class="stat-number"><?php echo number_format($stats['active_subscriptions'] ?? 0); ?></h3>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <i class="fas fa-dollar-sign text-blue-500 text-2xl"></i>
            </div>
            <div class="ml-4">
                <div class="text-sm font-medium text-gray-500">Total Revenue</div>
                <div class="text-2xl font-bold text-gray-900">
                    <?php echo formatCurrency($stats['total_revenue'], getDisplayCurrency()); ?>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center">
            <div class="flex-shrink-0">
                <i
                    class="fas fa-toggle-<?php echo $systemEnabled ? 'on' : 'off'; ?> text-<?php echo $systemEnabled ? 'green' : 'gray'; ?>-500 text-2xl"></i>
            </div>
            <div class="ml-4">
                <div class="text-sm font-medium text-gray-500">System Status</div>
                <div class="text-lg font-bold text-gray-900"><?php echo $systemEnabled ? 'Enabled' : 'Disabled'; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- System Control -->
<div class="bg-white rounded-lg shadow overflow-hidden mb-8">
    <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="text-lg font-medium text-gray-900">System Control</h2>
    </div>

    <div class="p-6">
        <form method="POST" class="space-y-4">
            <?php echo csrfTokenField(); ?>
            <input type="hidden" name="action" value="toggle_system">

            <div class="flex items-center">
                <input type="checkbox" id="subscription_enabled" name="subscription_enabled" value="1" <?php echo $systemEnabled ? 'checked' : ''; ?>
                    class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                <label for="subscription_enabled" class="ml-2 block text-sm text-gray-900">
                    Enable Subscription System
                </label>
            </div>

            <p class="text-sm text-gray-500">
                When disabled, all users will have access to all courses (free access mode).
                When enabled, course access will be controlled by subscription levels.
            </p>

            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                <i class="fas fa-save mr-2"></i>Update System Status
            </button>
        </form>
    </div>
</div>

<!-- Subscription Compliance -->
<div class="bg-white rounded-lg shadow overflow-hidden mb-8">
    <div class="px-6 py-4 border-b border-gray-200 flex items-center justify-between">
        <div>
            <h2 class="text-lg font-medium text-gray-900">Subscription Compliance</h2>
            <p class="text-sm text-gray-500 mt-1">Active students without an active plan</p>
        </div>
        <span class="text-sm font-semibold <?php echo $activationRequired ? 'text-green-600' : 'text-gray-500'; ?>">
            <?php echo $activationRequired ? 'Enforcement enabled' : 'Enforcement disabled'; ?>
        </span>
    </div>
    <div class="p-6">
        <div class="flex items-center justify-between mb-4">
            <div class="text-sm text-gray-600">Non-compliant active students</div>
            <div class="text-2xl font-bold text-gray-900"><?php echo number_format($nonCompliantCount); ?></div>
        </div>
        <?php if ($nonCompliantCount > 0): ?>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Student</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Registered</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        <?php foreach ($nonCompliantUsers as $user): ?>
                            <tr>
                                <td class="px-6 py-4 text-sm text-gray-800">
                                    <?php echo htmlspecialchars(trim(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')) ?: ($user['username'] ?? 'Unknown')); ?>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    <?php echo htmlspecialchars($user['email'] ?? ''); ?>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    <?php echo htmlspecialchars($user['created_at'] ?? ''); ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-sm text-gray-600">No non-compliant accounts found.</div>
        <?php endif; ?>
    </div>
</div>

<!-- Subscription Plans -->
<div class="bg-white rounded-lg shadow overflow-hidden mb-8">
    <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
        <h2 class="text-lg font-medium text-gray-900">Subscription Plans</h2>
        <button onclick="openCreatePlanModal()" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
            <i class="fas fa-plus mr-2"></i>Create New Plan
        </button>
    </div>

    <div class="px-6 py-4 border-b border-gray-200 bg-gray-50">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            <div class="bg-white border border-gray-200 rounded-md p-4">
                <div class="text-sm font-semibold text-gray-900 mb-2">Level Rules</div>
                <div class="text-sm text-gray-700">
                    Order:
                    <span class="font-medium">
                        <?php echo htmlspecialchars(implode(' → ', array_map('formatPlanLevelLabel', $planLevelOptions))); ?>
                    </span>
                </div>
                <div class="text-xs text-gray-600 mt-2">
                    Inherit uses this order. Allow/Deny in Course Access overrides levels.
                </div>
            </div>
            <div class="bg-white border border-gray-200 rounded-md p-4">
                <form method="POST" id="bulkLevelForm" class="flex flex-wrap items-end gap-3">
                    <?php echo csrfTokenField(); ?>
                    <input type="hidden" name="action" value="bulk_set_plan_level">
                    <input type="hidden" name="plan_ids" id="bulk_plan_ids">
                    <div class="text-sm font-semibold text-gray-900">Bulk Level Update</div>
                    <div>
                        <label class="block text-xs text-gray-600">Selected</label>
                        <div class="text-sm font-medium text-gray-900"><span id="bulk_selected_count">0</span> plans
                        </div>
                    </div>
                    <div>
                        <label for="bulk_level" class="block text-xs text-gray-600">Level</label>
                        <select name="level" id="bulk_level"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-1.5 px-2">
                            <option value="">Select level</option>
                            <?php foreach ($planLevelOptions as $levelOption): ?>
                                <option value="<?php echo htmlspecialchars($levelOption); ?>">
                                    <?php echo htmlspecialchars(formatPlanLevelLabel($levelOption)); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="flex items-center gap-2">
                        <label class="inline-flex items-center text-sm text-gray-700">
                            <input type="checkbox" id="plan_select_all"
                                class="h-4 w-4 text-indigo-600 border-gray-300 rounded">
                            <span class="ml-2">Select all</span>
                        </label>
                    </div>
                    <button type="submit"
                        class="px-3 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 text-sm">
                        Apply to selected
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="divide-y divide-gray-200">
        <?php foreach ($plans as $plan): ?>
            <?php
            $accessibleCourses = getPlanAccessibleCourseCount((int) ($plan['id'] ?? 0));
            $enrollmentLimitLabel = formatPlanEnrollmentLimitLabel($plan['max_courses'] ?? -1);
            ?>
            <div class="p-6">
                <div class="flex items-center justify-between">
                    <div class="flex-1">
                        <div class="flex items-center gap-3">
                            <input type="checkbox" class="plan-select h-4 w-4 text-indigo-600 border-gray-300 rounded"
                                data-plan-id="<?php echo $plan['id']; ?>" onchange="updateSelectedPlans()">
                            <h3 class="text-lg font-medium text-gray-900">
                                <?php echo htmlspecialchars($plan['name']); ?>
                                <?php if (isset($plan['name_ar']) && !empty($plan['name_ar'])): ?>
                                    <span
                                        class="text-sm text-gray-500">(<?php echo htmlspecialchars($plan['name_ar']); ?>)</span>
                                <?php endif; ?>
                            </h3>
                        </div>
                        <p class="text-sm text-gray-500 mt-1"><?php echo htmlspecialchars($plan['description']); ?></p>

                        <div class="mt-2 flex items-center space-x-4 text-sm">
                            <span
                                class="text-green-600 font-medium"><?php echo formatCurrency($plan['price'], $plan['currency']); ?></span>
                            <span class="text-gray-500">•</span>
                            <span><?php echo $plan['duration_days']; ?> days</span>
                            <span class="text-gray-500">•</span>
                            <span><?php echo htmlspecialchars(formatPlanAccessibleCourseLabel($accessibleCourses)); ?></span>
                            <span class="text-gray-500">•</span>
                            <span><?php echo htmlspecialchars($enrollmentLimitLabel); ?></span>
                            <span class="text-gray-500">•</span>
                            <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-purple-100 text-purple-800">
                                <?php echo htmlspecialchars(formatPlanLevelLabel($plan['level'] ?? '')); ?>
                            </span>
                            <span class="text-gray-500">•</span>
                            <span class="<?php echo $plan['is_active'] ? 'text-green-600' : 'text-red-600'; ?>">
                                <?php echo $plan['is_active'] ? 'Active' : 'Inactive'; ?>
                            </span>
                            <span class="text-gray-500">•</span>
                            <span>
                                Start:
                                <?php echo !empty($plan['start_date']) ? date('M d, Y', strtotime($plan['start_date'])) : 'Any'; ?>
                            </span>
                            <span class="text-gray-500">•</span>
                            <span>
                                End:
                                <?php echo !empty($plan['end_date']) ? date('M d, Y', strtotime($plan['end_date'])) : 'Any'; ?>
                            </span>
                        </div>
                    </div>

                    <div class="ml-4 flex space-x-2">
                        <button onclick="editPlan(<?php echo $plan['id']; ?>)" class="text-blue-600 hover:text-blue-900">
                            <i class="fas fa-edit"></i> Edit
                        </button>
                        <form method="POST" class="inline"
                            onsubmit="return confirm('Are you sure you want to delete this plan? This action cannot be undone.')">
                            <?php echo csrfTokenField(); ?>
                            <input type="hidden" name="action" value="delete_plan">
                            <input type="hidden" name="plan_id" value="<?php echo $plan['id']; ?>">
                            <button type="submit" class="text-red-600 hover:text-red-900">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Course Plan Assignment Link -->
<div class="bg-white rounded-lg shadow overflow-hidden mb-8">
    <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
        <div>
            <h2 class="text-lg font-medium text-gray-900"><i class="fas fa-book-open mr-2 text-purple-500"></i>Course
                Access Management</h2>
            <p class="text-sm text-gray-600 mt-1">Assign courses to subscription plans and control access</p>
        </div>
        <div class="flex gap-2">
            <a href="course_plan_assignment.php?tab=course"
                class="px-4 py-2 bg-purple-600 text-white rounded-md hover:bg-purple-700"><i
                    class="fas fa-cog mr-2"></i>By Course</a>
            <a href="course_plan_assignment.php?tab=plan"
                class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700"><i
                    class="fas fa-sliders-h mr-2"></i>By Plan</a>
        </div>
    </div>
</div>

<!-- User Subscription Management -->
<div class="bg-white rounded-lg shadow overflow-hidden mb-8">
    <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="text-lg font-medium text-gray-900">User Subscription Management</h2>
        <p class="text-sm text-gray-600 mt-1">Search for users and manage their subscriptions</p>
    </div>

    <div class="p-6">
        <!-- Search Form -->
        <form method="GET" class="mb-6">
            <div class="flex gap-4">
                <div class="flex-1">
                    <input type="text" name="search" placeholder="Search by name, email, or username..."
                        value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>"
                        class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <select name="subscription_status"
                        class="px-3 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500">
                        <option value="">All Status</option>
                        <option value="active" <?php echo (isset($_GET['subscription_status']) && $_GET['subscription_status'] === 'active') ? 'selected' : ''; ?>>Active</option>
                        <option value="expired" <?php echo (isset($_GET['subscription_status']) && $_GET['subscription_status'] === 'expired') ? 'selected' : ''; ?>>Expired</option>
                        <option value="cancelled" <?php echo (isset($_GET['subscription_status']) && $_GET['subscription_status'] === 'cancelled') ? 'selected' : ''; ?>>Cancelled</option>
                        <option value="none" <?php echo (isset($_GET['subscription_status']) && $_GET['subscription_status'] === 'none') ? 'selected' : ''; ?>>No Subscription
                        </option>
                    </select>
                </div>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                    <i class="fas fa-search mr-2"></i>Search
                </button>
            </div>
        </form>

        <!-- Users List -->
        <?php
        // Build query based on search
        $whereConditions = ["u.role = 'student'"];
        $params = [];

        if (!empty($_GET['search'])) {
            $search = $_GET['search'];
            $whereConditions[] = "(u.first_name LIKE ? OR u.last_name LIKE ? OR u.email LIKE ? OR u.username LIKE ?)";
            $params = array_fill(0, 4, "%$search%");
        }

        if (!empty($_GET['subscription_status'])) {
            $status = $_GET['subscription_status'];
            $allowedStatuses = ['active', 'expired', 'cancelled', 'pending', 'none'];

            if (!in_array($status, $allowedStatuses, true)) {
                $status = null; // Whitelist check: ignore invalid statuses
            }

            if ($status === 'none') {
                $whereConditions[] = "us.id IS NULL";
            } elseif ($status) {
                $whereConditions[] = "us.status = ?";
                $params[] = $status;
            }
        }

        try {
            $db = getDB();
            $query = "
                    SELECT u.id, u.username, u.email, u.first_name, u.last_name, u.created_at,
                           us.id as subscription_id, us.status as sub_status, us.start_date, us.end_date,
                           sp.name as plan_name, sp.price
                    FROM users u
                    LEFT JOIN (
                        SELECT user_id, MAX(id) as latest_id 
                        FROM user_subscriptions 
                        GROUP BY user_id
                    ) latest ON u.id = latest.user_id
                    LEFT JOIN user_subscriptions us ON us.id = latest.latest_id
                    LEFT JOIN subscription_plans sp ON us.plan_id = sp.id
                    WHERE " . implode(' AND ', $whereConditions) . "
                    ORDER BY u.created_at DESC
                    LIMIT 50
                ";

            $stmt = $db->prepare($query);
            $stmt->execute($params);
            $users = $stmt->fetchAll();
        } catch (PDOException $e) {
            $users = [];
            $error = 'Error loading users. Please try again.';
            error_log("subscriptions users load error: " . $e->getMessage());
        }
        ?>

        <?php if (!empty($error)): ?>
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded mb-4">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            User</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Subscription</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">
                                    <?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?>
                                </div>
                                <div class="text-sm text-gray-500">
                                    <?php echo htmlspecialchars($user['email']); ?>
                                </div>
                                <div class="text-xs text-gray-400">
                                    Joined: <?php echo date('M d, Y', strtotime($user['created_at'])); ?>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php if ($user['subscription_id']): ?>
                                    <div class="text-sm font-medium text-gray-900">
                                        <?php echo htmlspecialchars($user['plan_name']); ?>
                                    </div>
                                    <div class="text-sm text-gray-500">
                                        <?php echo formatCurrency($user['price'], $user['currency'] ?? 'SAR') . '/month'; ?>
                                    </div>
                                    <div class="text-xs text-gray-400">
                                        <?php echo date('M d', strtotime($user['start_date'])); ?> -
                                        <?php echo date('M d', strtotime($user['end_date'])); ?>
                                    </div>
                                <?php else: ?>
                                    <span class="text-gray-400">No subscription</span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <?php if ($user['subscription_id']): ?>
                                    <span
                                        class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                            <?php echo $user['sub_status'] === 'active' ? 'bg-green-100 text-green-800' :
                                                ($user['sub_status'] === 'expired' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800'); ?>">
                                        <?php echo ucfirst($user['sub_status']); ?>
                                    </span>
                                <?php else: ?>
                                    <span
                                        class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">
                                        No Subscription
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex space-x-2">
                                    <?php if ($user['subscription_id']): ?>
                                        <!-- Cancel Subscription -->
                                        <form method="POST" class="inline"
                                            onsubmit="return confirm('Cancel this user\'s subscription?')">
                                            <?php echo csrfTokenField(); ?>
                                            <input type="hidden" name="action" value="cancel_subscription">
                                            <input type="hidden" name="subscription_id"
                                                value="<?php echo $user['subscription_id']; ?>">
                                            <button type="submit" class="text-red-600 hover:text-red-900">
                                                <i class="fas fa-times"></i> Cancel
                                            </button>
                                        </form>
                                        <!-- Delete Subscription -->
                                        <form method="POST" class="inline"
                                            onsubmit="return confirm('Are you sure you want to permanently delete this subscription? This action cannot be undone.')">
                                            <?php echo csrfTokenField(); ?>
                                            <input type="hidden" name="action" value="delete_subscription">
                                            <input type="hidden" name="subscription_id"
                                                value="<?php echo $user['subscription_id']; ?>">
                                            <button type="submit" class="text-red-800 hover:text-red-900">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <!-- Assign Subscription -->
                                        <button
                                            onclick="assignSubscription(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['first_name'] . ' ' . $user['last_name']); ?>')"
                                            class="text-green-600 hover:text-green-900">
                                            <i class="fas fa-plus"></i> Assign
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <?php if (empty($users)): ?>
                <div class="text-center py-8 text-gray-500">
                    <i class="fas fa-users text-4xl mb-4"></i>
                    <p>No users found matching your search criteria.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Recent Subscriptions -->
<div class="bg-white rounded-lg shadow overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="text-lg font-medium text-gray-900">Recent Subscriptions</h2>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        User</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Plan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Start Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        End Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                <?php foreach ($recentSubscriptions as $sub): ?>
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">
                                <?php echo htmlspecialchars($sub['first_name'] . ' ' . $sub['last_name']); ?>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <?php echo htmlspecialchars($sub['plan_name']); ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span
                                class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                <?php echo $sub['status'] === 'active' ? 'bg-green-100 text-green-800' :
                                    ($sub['status'] === 'expired' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800'); ?>">
                                <?php echo ucfirst($sub['status']); ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <?php echo date('M d, Y', strtotime($sub['start_date'])); ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                            <?php echo $sub['end_date'] ? date('M d, Y', strtotime($sub['end_date'])) : 'N/A'; ?>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <?php if ($sub['status'] === 'active'): ?>
                                <form method="POST" class="inline" onsubmit="return confirm('Cancel this subscription?')">
                                    <?php echo csrfTokenField(); ?>
                                    <input type="hidden" name="action" value="cancel_subscription">
                                    <input type="hidden" name="subscription_id" value="<?php echo $sub['id']; ?>">
                                    <button type="submit" class="text-red-600 hover:text-red-900">
                                        <i class="fas fa-times"></i> Cancel
                                    </button>
                                </form>
                                <form method="POST" class="inline"
                                    onsubmit="return confirm('Are you sure you want to permanently delete this subscription? This action cannot be undone.')">
                                    <?php echo csrfTokenField(); ?>
                                    <input type="hidden" name="action" value="delete_subscription">
                                    <input type="hidden" name="subscription_id" value="<?php echo $sub['id']; ?>">
                                    <button type="submit" class="text-red-800 hover:text-red-900">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Assign Subscription Modal -->
<div id="assignSubscriptionModal"
    class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4" id="assignModalTitle">Assign Subscription</h3>

            <form method="POST" id="assignSubscriptionForm"><?php echo csrfTokenField(); ?>
                <input type="hidden" name="action" value="assign_subscription">
                <input type="hidden" name="user_id" id="assign_user_id">

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Assigning subscription
                        to:</label>
                    <div class="bg-gray-50 p-3 rounded-md">
                        <span id="assign_user_name" class="font-medium text-gray-900"></span>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="assign_plan_id" class="block text-sm font-medium text-gray-700">Select
                        Subscription Plan</label>
                    <select name="plan_id" id="assign_plan_id" required
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Choose a plan...</option>
                        <?php $today = date('Y-m-d'); ?>
                        <?php foreach ($plans as $plan): ?>
                            <?php
                            $startOk = empty($plan['start_date']) || $plan['start_date'] <= $today;
                            $endOk = empty($plan['end_date']) || $plan['end_date'] >= $today;
                            ?>
                            <?php if ($plan['is_active'] && $startOk && $endOk): ?>
                                <?php
                                $accessibleCourses = getPlanAccessibleCourseCount((int) ($plan['id'] ?? 0));
                                $enrollmentLimitLabel = formatPlanEnrollmentLimitLabel($plan['max_courses'] ?? -1);
                                ?>
                                <option value="<?php echo $plan['id']; ?>">
                                    <?php echo htmlspecialchars($plan['name']); ?> -
                                    <?php echo formatCurrency($plan['price'], $plan['currency'] ?? 'SAR'); ?>/<?php echo $plan['duration_days']; ?>
                                    days -
                                    <?php echo htmlspecialchars(formatPlanAccessibleCourseLabel($accessibleCourses)); ?> -
                                    <?php echo htmlspecialchars($enrollmentLimitLabel); ?>
                                </option>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-4">
                    <label for="assign_notes" class="block text-sm font-medium text-gray-700">Notes
                        (Optional)</label>
                    <textarea name="notes" id="assign_notes" rows="3"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                        placeholder="Admin notes about this subscription assignment..."></textarea>
                </div>

                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeAssignModal()"
                        class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                        <i class="fas fa-plus mr-2"></i>Assign Subscription
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Plan Modal -->
<div id="editPlanModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Edit Subscription Plan</h3>

            <form method="POST" id="editPlanForm"><?php echo csrfTokenField(); ?>
                <input type="hidden" name="action" value="update_plan">
                <input type="hidden" name="plan_id" id="edit_plan_id">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Plan Name (English)</label>
                        <input type="text" name="name" id="edit_name" required
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Plan Name (Arabic)</label>
                        <input type="text" name="name_ar" id="edit_name_ar"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Description (English)</label>
                    <textarea name="description" id="edit_description" rows="2"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3"></textarea>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Description (Arabic)</label>
                    <textarea name="description_ar" id="edit_description_ar" rows="2"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3"></textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Price ($)</label>
                        <input type="number" name="price" id="edit_price" step="0.01" min="0" required
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Duration (Days)</label>
                        <input type="number" name="duration_days" id="edit_duration_days" min="1" required
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3">
                        <div class="text-xs text-gray-500 mt-1" id="edit_duration_hint">Auto from dates when set</div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Enrollment Limit (-1 =
                            unlimited)</label>
                        <input type="number" name="max_courses" id="edit_max_courses" value="-1"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3">
                        <div class="text-xs text-gray-500 mt-1">Manual limit for how many courses a student may enroll in.</div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Sort Order</label>
                        <input type="number" name="sort_order" id="edit_sort_order" min="0"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Accessible Courses (Auto)</label>
                    <div id="edit_accessible_courses"
                        class="mt-1 block w-full border border-gray-200 rounded-md bg-gray-50 py-2 px-3 text-sm text-gray-900">
                        --
                    </div>
                    <div class="text-xs text-gray-500 mt-1">Calculated automatically from Course Access Management. You do not need to type this number manually.</div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Level</label>
                        <select name="level" id="edit_level"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3">
                            <?php foreach ($planLevelOptions as $levelOption): ?>
                                <option value="<?php echo htmlspecialchars($levelOption); ?>">
                                    <?php echo htmlspecialchars(formatPlanLevelLabel($levelOption)); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Start Date</label>
                        <input type="date" name="start_date" id="edit_start_date"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">End Date</label>
                        <input type="date" name="end_date" id="edit_end_date"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Active</label>
                    <input type="checkbox" name="is_active" id="edit_is_active" class="mt-1">
                </div>

                <div class="mb-4">
                    <label class="inline-flex items-center text-sm text-gray-700">
                        <input type="checkbox" name="open_course_access"
                            class="h-4 w-4 text-blue-600 border-gray-300 rounded">
                        <span class="ml-2">Open course access after save</span>
                    </label>
                </div>

                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeEditModal()"
                        class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                        Update Plan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Create Plan Modal -->
<div id="createPlanModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Create New Subscription Plan</h3>

            <form method="POST" id="createPlanForm"><?php echo csrfTokenField(); ?>
                <input type="hidden" name="action" value="create_plan">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Plan Name (English)</label>
                        <input type="text" name="name" id="create_name" required
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Plan Name (Arabic)</label>
                        <input type="text" name="name_ar" id="create_name_ar"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Description (English)</label>
                    <textarea name="description" id="create_description" rows="2"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3"></textarea>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Description (Arabic)</label>
                    <textarea name="description_ar" id="create_description_ar" rows="2"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3"></textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Price ($)</label>
                        <input type="number" name="price" id="create_price" step="0.01" min="0" required
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Duration (Days)</label>
                        <input type="number" name="duration_days" id="create_duration_days" min="1" required
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3">
                        <div class="text-xs text-gray-500 mt-1" id="create_duration_hint">Auto from dates when set</div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Enrollment Limit (-1 =
                            unlimited)</label>
                        <input type="number" name="max_courses" id="create_max_courses" value="-1"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3">
                        <div class="text-xs text-gray-500 mt-1">Manual limit for enrollments, separate from automatic course access.</div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Sort Order</label>
                        <input type="number" name="sort_order" id="create_sort_order" min="0"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Accessible Courses (Auto)</label>
                    <div
                        class="mt-1 block w-full border border-gray-200 rounded-md bg-gray-50 py-2 px-3 text-sm text-gray-500">
                        Calculated automatically after save from Course Access Management.
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Start Date</label>
                        <input type="date" name="start_date" id="create_start_date"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">End Date</label>
                        <input type="date" name="end_date" id="create_end_date"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Currency</label>
                        <select name="currency" id="create_currency"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3">
                            <option value="USD">USD</option>
                            <option value="EUR">EUR</option>
                            <option value="SAR">SAR</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Level</label>
                        <select name="level" id="create_level"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3">
                            <?php foreach ($planLevelOptions as $levelOption): ?>
                                <option value="<?php echo htmlspecialchars($levelOption); ?>">
                                    <?php echo htmlspecialchars(formatPlanLevelLabel($levelOption)); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Active</label>
                    <input type="checkbox" name="is_active" id="create_is_active" checked class="mt-1">
                </div>

                <div class="mb-4">
                    <label class="inline-flex items-center text-sm text-gray-700">
                        <input type="checkbox" name="open_course_access"
                            class="h-4 w-4 text-blue-600 border-gray-300 rounded">
                        <span class="ml-2">Open course access after save</span>
                    </label>
                </div>

                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeCreatePlanModal()"
                        class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                        Create Plan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Currency and Pricing Management Section -->
<div class="bg-white rounded-lg shadow overflow-hidden mb-8">
    <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="text-lg font-medium text-gray-900">Currency and Pricing Management</h2>
    </div>

    <div class="p-6">
        <form method="POST" class="space-y-6"><?php echo csrfTokenField(); ?>
            <input type="hidden" name="action" value="update_pricing_settings">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Default Currency -->
                <div>
                    <label for="default_currency" class="block text-sm font-medium text-gray-700">
                        Default Currency
                    </label>
                    <select name="default_currency" id="default_currency"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                        <?php
                        $supportedCurrencies = getSupportedCurrencies();
                        $currentCurrency = getSystemSetting('currency', 'USD');
                        foreach ($supportedCurrencies as $code => $currency): ?>
                            <option value="<?php echo $code; ?>" <?php echo $currentCurrency === $code ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($currency['name'] . ' (' . $currency['symbol'] . ')'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label for="currency_display_mode" class="block text-sm font-medium text-gray-700">
                        Client Currency Display
                    </label>
                    <?php $currentDisplayMode = getSystemSetting('currency_display_mode', 'system'); ?>
                    <select name="currency_display_mode" id="currency_display_mode"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="system" <?php echo $currentDisplayMode === 'system' ? 'selected' : ''; ?>>
                            Use Default Currency
                        </option>
                        <option value="plan" <?php echo $currentDisplayMode === 'plan' ? 'selected' : ''; ?>>
                            Use Plan Currency
                        </option>
                    </select>
                </div>

                <!-- Price Update Settings -->
                <div>
                    <label for="price_update_mode" class="block text-sm font-medium text-gray-700">
                        Price Update Mode
                    </label>
                    <select name="price_update_mode" id="price_update_mode"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                        <option value="manual">Manual</option>
                        <option value="automatic">Automatic</option>
                        <option value="scheduled">Scheduled</option>
                    </select>
                </div>
            </div>

            <!-- Bulk Price Update -->
            <div class="border-t border-gray-200 pt-6">
                <h3 class="text-md font-medium text-gray-900 mb-4">Bulk Price Update</h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label for="bulk_currency_from" class="block text-sm font-medium text-gray-700">
                            From Currency
                        </label>
                        <select name="bulk_currency_from" id="bulk_currency_from"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="USD">USD</option>
                            <option value="EUR">EUR</option>
                            <option value="SAR">SAR</option>
                        </select>
                    </div>

                    <div>
                        <label for="bulk_currency_to" class="block text-sm font-medium text-gray-700">
                            To Currency
                        </label>
                        <select name="bulk_currency_to" id="bulk_currency_to"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                            <?php foreach ($supportedCurrencies as $code => $currency): ?>
                                <option value="<?php echo $code; ?>">
                                    <?php echo htmlspecialchars($currency['name'] . ' (' . $currency['symbol'] . ')'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label for="bulk_conversion_rate" class="block text-sm font-medium text-gray-700">
                            Conversion Rate (Optional)
                        </label>
                        <input type="number" step="0.0001" name="bulk_conversion_rate" id="bulk_conversion_rate"
                            class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                            placeholder="Leave blank for automatic calculation">
                    </div>
                </div>

                <div class="mt-4">
                    <button type="submit" name="bulk_update_prices"
                        class="bg-yellow-600 text-white px-4 py-2 rounded-md hover:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500">
                        <i class="fas fa-sync mr-2"></i>Update All Prices
                    </button>
                    <p class="text-sm text-gray-500 mt-2">
                        All plan prices will be converted from the selected currency to the new currency.
                    </p>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    <i class="fas fa-save mr-2"></i>Save Settings
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Pricing Analytics -->
<div class="bg-white rounded-lg shadow overflow-hidden mb-8">
    <div class="px-6 py-4 border-b border-gray-200">
        <h2 class="text-lg font-medium text-gray-900">Pricing and Revenue Analytics</h2>
    </div>

    <div class="p-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <!-- Total Revenue -->
            <div class="text-center">
                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-dollar-sign text-green-600"></i>
                </div>
                <div class="text-2xl font-bold text-gray-900">
                    <?php
                    $totalRevenue = 0;
                    if (isset($stats['plans']) && is_array($stats['plans'])) {
                        foreach ($stats['plans'] as $plan) {
                            if (isset($plan['revenue']) && is_numeric($plan['revenue'])) {
                                $totalRevenue += $plan['revenue'];
                            }
                        }
                    }
                    echo formatCurrency($totalRevenue);
                    ?>
                </div>
                <div class="text-sm text-gray-500">Total Revenue</div>
            </div>

            <!-- Active Subscriptions -->
            <div class="text-center">
                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-users text-blue-600"></i>
                </div>
                <div class="text-2xl font-bold text-gray-900">
                    <?php echo isset($stats['total_active']) ? $stats['total_active'] : 0; ?>
                </div>
                <div class="text-sm text-gray-500">Active Subscriptions</div>
            </div>

            <!-- Average Revenue Per User -->
            <div class="text-center">
                <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-chart-line text-purple-600"></i>
                </div>
                <div class="text-2xl font-bold text-gray-900">
                    <?php
                    $activeCount = isset($stats['total_active']) ? $stats['total_active'] : 0;
                    $avgRevenue = $activeCount > 0 ? $totalRevenue / $activeCount : 0;
                    echo formatCurrency($avgRevenue);
                    ?>
                </div>
                <div class="text-sm text-gray-500">Average Revenue Per User</div>
            </div>

            <!-- Most Popular Plan -->
            <div class="text-center">
                <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-star text-yellow-600"></i>
                </div>
                <div class="text-lg font-bold text-gray-900">
                    <?php
                    $popularPlan = null;
                    $maxUsers = 0;
                    if (isset($stats['plans']) && is_array($stats['plans'])) {
                        foreach ($stats['plans'] as $plan) {
                            if (isset($plan['active_users']) && is_numeric($plan['active_users']) && $plan['active_users'] > $maxUsers) {
                                $maxUsers = $plan['active_users'];
                                $popularPlan = $plan;
                            }
                        }
                    }
                    echo $popularPlan && isset($popularPlan['name']) ? htmlspecialchars($popularPlan['name']) : 'No data available';
                    ?>
                </div>
                <div class="text-sm text-gray-500">Most Popular Plan</div>
            </div>
        </div>
    </div>
</div>

<!-- FAQ Management Section -->
<div class="bg-white rounded-lg shadow overflow-hidden mb-8">
    <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
        <h2 class="text-lg font-medium text-gray-900">FAQ Management</h2>
        <button onclick="openCreateFaqModal()" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
            <i class="fas fa-plus mr-2"></i>Add New Question
        </button>
    </div>

    <div class="p-6">
        <?php
        // Get FAQs from database
        $faqs = [];
        try {
            $db = getDB();
            $stmt = $db->query("SELECT * FROM subscription_faqs ORDER BY sort_order ASC");
            $faqs = $stmt->fetchAll();
        } catch (PDOException $e) {
            $faqs = [];
        }
        ?>

        <?php if (empty($faqs)): ?>
            <div class="text-center py-8 text-gray-500">
                <i class="fas fa-question-circle text-4xl mb-4"></i>
                <p>No FAQs added yet.</p>
            </div>
        <?php else: ?>
            <div class="space-y-4">
                <?php foreach ($faqs as $faq): ?>
                    <div class="border border-gray-200 rounded-lg p-4">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <h3 class="font-medium text-gray-900"><?php echo htmlspecialchars($faq['question']); ?>
                                </h3>
                                <p class="text-gray-600 mt-2"><?php echo htmlspecialchars($faq['answer']); ?></p>
                            </div>
                            <div class="ml-4 flex space-x-2">
                                <button onclick="editFaq(<?php echo $faq['id']; ?>)" class="text-blue-600 hover:text-blue-900">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <form method="POST" class="inline"
                                    onsubmit="return confirm('Are you sure you want to delete this FAQ?')">
                                    <?php echo csrfTokenField(); ?>
                                    <input type="hidden" name="action" value="delete_faq">
                                    <input type="hidden" name="faq_id" value="<?php echo $faq['id']; ?>">
                                    <button type="submit" class="text-red-600 hover:text-red-900">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Create FAQ Modal -->
<div id="createFaqModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Add New Question</h3>

            <form method="POST" id="createFaqForm"><?php echo csrfTokenField(); ?>
                <input type="hidden" name="action" value="create_faq">

                <div class="mb-4">
                    <label for="create_faq_question" class="block text-sm font-medium text-gray-700">Question</label>
                    <input type="text" name="question" id="create_faq_question" required
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3">
                </div>

                <div class="mb-4">
                    <label for="create_faq_answer" class="block text-sm font-medium text-gray-700">Answer</label>
                    <textarea name="answer" id="create_faq_answer" rows="4" required
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3"></textarea>
                </div>

                <div class="mb-4">
                    <label for="create_faq_sort_order" class="block text-sm font-medium text-gray-700">Display
                        Order</label>
                    <input type="number" name="sort_order" id="create_faq_sort_order" min="0"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3">
                </div>

                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeCreateFaqModal()"
                        class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                        Add Question
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit FAQ Modal -->
<div id="editFaqModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Edit Question</h3>

            <form method="POST" id="editFaqForm"><?php echo csrfTokenField(); ?>
                <input type="hidden" name="action" value="update_faq">
                <input type="hidden" name="faq_id" id="edit_faq_id">

                <div class="mb-4">
                    <label for="edit_faq_question" class="block text-sm font-medium text-gray-700">Question</label>
                    <input type="text" name="question" id="edit_faq_question" required
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3">
                </div>

                <div class="mb-4">
                    <label for="edit_faq_answer" class="block text-sm font-medium text-gray-700">Answer</label>
                    <textarea name="answer" id="edit_faq_answer" rows="4" required
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3"></textarea>
                </div>

                <div class="mb-4">
                    <label for="edit_faq_sort_order" class="block text-sm font-medium text-gray-700">Display
                        Order</label>
                    <input type="number" name="sort_order" id="edit_faq_sort_order" min="0"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3">
                </div>

                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeEditFaqModal()"
                        class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                        Update Question
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Subscription Features Management Section -->
<div class="bg-white rounded-lg shadow overflow-hidden mb-8">
    <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
        <h2 class="text-lg font-medium text-gray-900">Subscription Features Management</h2>
        <button onclick="openCreateFeatureModal()"
            class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
            <i class="fas fa-plus mr-2"></i>Add New Feature
        </button>
    </div>

    <div class="p-6">
        <?php
        // Get features from database
        $features = [];
        try {
            $db = getDB();
            $stmt = $db->query("SELECT * FROM subscription_features ORDER BY sort_order ASC");
            $features = $stmt->fetchAll();
        } catch (PDOException $e) {
            $features = [];
        }
        ?>

        <?php if (empty($features)): ?>
            <div class="text-center py-8 text-gray-500">
                <i class="fas fa-star text-4xl mb-4"></i>
                <p>No features added yet.</p>
            </div>
        <?php else: ?>
            <div class="space-y-4">
                <?php foreach ($features as $feature): ?>
                    <div class="border border-gray-200 rounded-lg p-4">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <div class="flex items-center">
                                    <div
                                        class="w-10 h-10 bg-<?php echo $feature['icon_color']; ?>-100 rounded-full flex items-center justify-center mr-3">
                                        <i
                                            class="<?php echo $feature['icon']; ?> text-<?php echo $feature['icon_color']; ?>-600"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-medium text-gray-900">
                                            <?php echo htmlspecialchars($feature['title']); ?>
                                        </h3>
                                        <p class="text-gray-600 mt-1">
                                            <?php echo htmlspecialchars($feature['description']); ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                            <div class="ml-4 flex space-x-2">
                                <button onclick="editFeature(<?php echo $feature['id']; ?>)"
                                    class="text-blue-600 hover:text-blue-900">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <form method="POST" class="inline"
                                    onsubmit="return confirm('Are you sure you want to delete this feature?')">
                                    <?php echo csrfTokenField(); ?>
                                    <input type="hidden" name="action" value="delete_feature">
                                    <input type="hidden" name="feature_id" value="<?php echo $feature['id']; ?>">
                                    <button type="submit" class="text-red-600 hover:text-red-900">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Create Feature Modal -->
<div id="createFeatureModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Add New Feature</h3>

            <form method="POST" id="createFeatureForm"><?php echo csrfTokenField(); ?>
                <input type="hidden" name="action" value="create_feature">

                <div class="mb-4">
                    <label for="create_feature_title" class="block text-sm font-medium text-gray-700">Feature
                        Title</label>
                    <input type="text" name="title" id="create_feature_title" required
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3">
                </div>

                <div class="mb-4">
                    <label for="create_feature_description" class="block text-sm font-medium text-gray-700">Feature
                        Description</label>
                    <textarea name="description" id="create_feature_description" rows="3" required
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3"></textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="create_feature_icon" class="block text-sm font-medium text-gray-700">Icon</label>
                        <select name="icon" id="create_feature_icon" required
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3">
                            <option value="fas fa-graduation-cap">Course Access</option>
                            <option value="fas fa-certificate">Certificate</option>
                            <option value="fas fa-headset">Support</option>
                            <option value="fas fa-video">Video</option>
                            <option value="fas fa-download">Download</option>
                            <option value="fas fa-mobile-alt">Mobile</option>
                            <option value="fas fa-users">Users</option>
                            <option value="fas fa-star">Premium</option>
                            <option value="fas fa-chart-line">Analytics</option>
                            <option value="fas fa-book">Book</option>
                        </select>
                    </div>
                    <div>
                        <label for="create_feature_icon_color" class="block text-sm font-medium text-gray-700">Icon
                            Color</label>
                        <select name="icon_color" id="create_feature_icon_color" required
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3">
                            <option value="blue">Blue</option>
                            <option value="green">Green</option>
                            <option value="purple">Purple</option>
                            <option value="red">Red</option>
                            <option value="yellow">Yellow</option>
                            <option value="indigo">Indigo</option>
                            <option value="teal">Teal</option>
                            <option value="orange">Orange</option>
                        </select>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="create_feature_sort_order" class="block text-sm font-medium text-gray-700">Display
                        Order</label>
                    <input type="number" name="sort_order" id="create_feature_sort_order" min="0"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3">
                </div>

                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeCreateFeatureModal()"
                        class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                        Add Feature
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Feature Modal -->
<div id="editFeatureModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Edit Feature</h3>

            <form method="POST" id="editFeatureForm"><?php echo csrfTokenField(); ?>
                <input type="hidden" name="action" value="update_feature">
                <input type="hidden" name="feature_id" id="edit_feature_id">

                <div class="mb-4">
                    <label for="edit_feature_title" class="block text-sm font-medium text-gray-700">Feature
                        Title</label>
                    <input type="text" name="title" id="edit_feature_title" required
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3">
                </div>

                <div class="mb-4">
                    <label for="edit_feature_description" class="block text-sm font-medium text-gray-700">Feature
                        Description</label>
                    <textarea name="description" id="edit_feature_description" rows="3" required
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3"></textarea>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="edit_feature_icon" class="block text-sm font-medium text-gray-700">Icon</label>
                        <select name="icon" id="edit_feature_icon" required
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3">
                            <option value="fas fa-graduation-cap">Course Access</option>
                            <option value="fas fa-certificate">Certificate</option>
                            <option value="fas fa-headset">Support</option>
                            <option value="fas fa-video">Video</option>
                            <option value="fas fa-download">Download</option>
                            <option value="fas fa-mobile-alt">Mobile</option>
                            <option value="fas fa-users">Users</option>
                            <option value="fas fa-star">Premium</option>
                            <option value="fas fa-chart-line">Analytics</option>
                            <option value="fas fa-book">Book</option>
                        </select>
                    </div>
                    <div>
                        <label for="edit_feature_icon_color" class="block text-sm font-medium text-gray-700">Icon
                            Color</label>
                        <select name="icon_color" id="edit_feature_icon_color" required
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3">
                            <option value="blue">Blue</option>
                            <option value="green">Green</option>
                            <option value="purple">Purple</option>
                            <option value="red">Red</option>
                            <option value="yellow">Yellow</option>
                            <option value="indigo">Indigo</option>
                            <option value="teal">Teal</option>
                            <option value="orange">Orange</option>
                        </select>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="edit_feature_sort_order" class="block text-sm font-medium text-gray-700">Display
                        Order</label>
                    <input type="number" name="sort_order" id="edit_feature_sort_order" min="0"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3">
                </div>

                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeEditFeatureModal()"
                        class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                        Update Feature
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Payment Methods Management Section -->
<div class="bg-white rounded-lg shadow overflow-hidden mb-8">
    <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
        <h2 class="text-lg font-medium text-gray-900">Payment Methods Management</h2>
        <button onclick="openCreatePaymentMethodModal()"
            class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
            <i class="fas fa-plus mr-2"></i>Add New Payment Method
        </button>
    </div>

    <div class="p-6">
        <?php
        // Get payment methods from database
        $paymentMethods = [];
        try {
            $db = getDB();
            if ($db) {
                // Check if payment_methods table exists
                $stmt = $db->query("SHOW TABLES LIKE 'payment_methods'");
                if ($stmt && $stmt->fetchColumn() !== false) {
                    $stmt = $db->query("SELECT * FROM payment_methods ORDER BY sort_order ASC, name ASC");
                    $paymentMethods = $stmt->fetchAll(PDO::FETCH_ASSOC);
                } else {
                    // Use default payment methods if table doesn't exist
                    $paymentMethods = [
                        [
                            'id' => 1,
                            'name' => 'Credit Card',
                            'gateway' => 'stripe',
                            'description' => 'Visa, Mastercard, American Express',
                            'processing_fee' => 2.90,
                            'min_amount' => 1.00,
                            'max_amount' => 10000.00,
                            'currency' => 'USD',
                            'is_active' => 1,
                            'test_mode' => 0
                        ],
                        [
                            'id' => 2,
                            'name' => 'PayPal',
                            'gateway' => 'paypal',
                            'description' => 'Pay with your PayPal account',
                            'processing_fee' => 2.90,
                            'min_amount' => 1.00,
                            'max_amount' => 10000.00,
                            'currency' => 'USD',
                            'is_active' => 1,
                            'test_mode' => 0
                        ],
                        [
                            'id' => 3,
                            'name' => 'Bank Transfer',
                            'gateway' => 'manual',
                            'description' => 'Direct bank transfer (manual processing)',
                            'processing_fee' => 0.00,
                            'min_amount' => 10.00,
                            'max_amount' => NULL,
                            'currency' => 'USD',
                            'is_active' => 1,
                            'test_mode' => 0
                        ]
                    ];
                }
            }
        } catch (PDOException $e) {
            // Use default payment methods if database error
            $paymentMethods = [
                [
                    'id' => 1,
                    'name' => 'Credit Card',
                    'gateway' => 'stripe',
                    'description' => 'Visa, Mastercard, American Express',
                    'processing_fee' => 2.90,
                    'min_amount' => 1.00,
                    'max_amount' => 10000.00,
                    'currency' => 'USD',
                    'is_active' => 1,
                    'test_mode' => 0
                ],
                [
                    'id' => 2,
                    'name' => 'PayPal',
                    'gateway' => 'paypal',
                    'description' => 'Pay with your PayPal account',
                    'processing_fee' => 2.90,
                    'min_amount' => 1.00,
                    'max_amount' => 10000.00,
                    'currency' => 'USD',
                    'is_active' => 1,
                    'test_mode' => 0
                ],
                [
                    'id' => 3,
                    'name' => 'Bank Transfer',
                    'gateway' => 'manual',
                    'description' => 'Direct bank transfer (manual processing)',
                    'processing_fee' => 0.00,
                    'min_amount' => 10.00,
                    'max_amount' => NULL,
                    'currency' => 'USD',
                    'is_active' => 1,
                    'test_mode' => 0
                ]
            ];
        }
        ?>

        <?php if (empty($paymentMethods)): ?>
            <div class="text-center py-8 text-gray-500">
                <i class="fas fa-credit-card text-4xl mb-4"></i>
                <p>No payment methods added yet.</p>
            </div>
        <?php else: ?>
            <div class="space-y-4">
                <?php foreach ($paymentMethods as $method): ?>
                    <div class="border border-gray-200 rounded-lg p-4">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center mr-3">
                                        <i class="fas fa-credit-card text-gray-600"></i>
                                    </div>
                                    <div>
                                        <h3 class="font-medium text-gray-900">
                                            <?php echo htmlspecialchars($method['name']); ?>
                                            <?php if (isset($method['is_active']) && !$method['is_active']): ?>
                                                <span
                                                    class="ml-2 inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                    Inactive
                                                </span>
                                            <?php endif; ?>
                                            <?php if (isset($method['test_mode']) && $method['test_mode']): ?>
                                                <span
                                                    class="ml-2 inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                    Test Mode
                                                </span>
                                            <?php endif; ?>
                                        </h3>
                                        <p class="text-gray-600 mt-1">
                                            <?php echo htmlspecialchars($method['description']); ?>
                                        </p>
                                        <div class="flex items-center space-x-4 mt-2 text-sm text-gray-500">
                                            <span>Provider:
                                                <?php
                                                $providerValue = $method['provider'] ?? ($method['gateway'] ?? null);
                                                echo $providerValue ? ucfirst(str_replace('_', ' ', $providerValue)) : 'Unknown';
                                                ?></span>
                                            <span>Currency:
                                                <?php echo isset($method['currency']) ? $method['currency'] : 'USD'; ?></span>
                                            <span>Min:
                                                <?php echo isset($method['min_amount']) ? formatCurrency($method['min_amount'], $method['currency'] ?? 'SAR') : 'N/A'; ?></span>
                                            <span>Max:
                                                <?php echo isset($method['max_amount']) ? formatCurrency($method['max_amount'], $method['currency'] ?? 'SAR') : 'N/A'; ?></span>
                                            <?php if (isset($method['processing_fee']) && $method['processing_fee'] > 0): ?>
                                                <span>Processing Fee: <?php echo $method['processing_fee']; ?>%</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="ml-4 flex space-x-2">
                                <button onclick="editPaymentMethod(<?php echo $method['id']; ?>)"
                                    class="text-blue-600 hover:text-blue-900">
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <form method="POST" class="inline"
                                    onsubmit="return confirm('Are you sure you want to delete this payment method?')">
                                    <?php echo csrfTokenField(); ?>
                                    <input type="hidden" name="action" value="delete_payment_method">
                                    <input type="hidden" name="method_id" value="<?php echo $method['id']; ?>">
                                    <button type="submit" class="text-red-600 hover:text-red-900">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Create Payment Method Modal -->
<div id="createPaymentMethodModal"
    class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Add New Payment Method</h3>

            <form method="POST" id="createPaymentMethodForm"><?php echo csrfTokenField(); ?>
                <input type="hidden" name="action" value="create_payment_method">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="create_method_name" class="block text-sm font-medium text-gray-700">Payment
                            Method Name</label>
                        <input type="text" name="name" id="create_method_name" required
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3">
                    </div>
                    <div>
                        <label for="create_method_provider"
                            class="block text-sm font-medium text-gray-700">Provider</label>
                        <select name="provider" id="create_method_provider" required
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3">
                            <option value="credit_card">Credit Card</option>
                            <option value="mada">Mada</option>
                            <option value="apple_pay">Apple Pay</option>
                            <option value="google_pay">Google Pay</option>
                            <option value="stc_pay">STC Pay</option>
                            <option value="paypal">PayPal</option>
                            <option value="stripe">Stripe</option>
                            <option value="bank_transfer">Bank Transfer</option>
                            <option value="cash">Cash</option>
                            <option value="other" selected>Other</option>
                        </select>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="create_method_description"
                        class="block text-sm font-medium text-gray-700">Description</label>
                    <textarea name="description" id="create_method_description" rows="3"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3"></textarea>
                </div>

                <div class="mb-4">
                    <label for="create_method_provider_config" class="block text-sm font-medium text-gray-700">Provider
                        Configuration (JSON)</label>
                    <textarea name="provider_config" id="create_method_provider_config" rows="2" placeholder="{}"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 font-mono text-sm"></textarea>
                    <div id="create_bank_transfer_hint" class="mt-1 text-sm text-blue-600 hidden">
                        {"bank_name":"X","account_name":"Y","account_number":"123","iban":"SA123","swift":"ABC","instructions":"..."}
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                    <div>
                        <label for="create_method_currency"
                            class="block text-sm font-medium text-gray-700">Currency</label>
                        <select name="currency" id="create_method_currency"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3">
                            <option value="USD">USD</option>
                            <option value="EUR">EUR</option>
                            <option value="SAR">SAR</option>
                        </select>
                    </div>
                    <div>
                        <label for="create_method_processing_fee"
                            class="block text-sm font-medium text-gray-700">Processing Fee (%)</label>
                        <input type="number" step="0.01" name="processing_fee" id="create_method_processing_fee" min="0"
                            max="100" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3">
                    </div>
                    <div>
                        <label for="create_method_sort_order" class="block text-sm font-medium text-gray-700">Display
                            Order</label>
                        <input type="number" name="sort_order" id="create_method_sort_order" min="0"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="create_method_min_amount" class="block text-sm font-medium text-gray-700">Minimum
                            Amount</label>
                        <input type="number" step="0.01" name="min_amount" id="create_method_min_amount" min="0"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3">
                    </div>
                    <div>
                        <label for="create_method_max_amount" class="block text-sm font-medium text-gray-700">Maximum
                            Amount</label>
                        <input type="number" step="0.01" name="max_amount" id="create_method_max_amount" min="0"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Settings</label>
                    <div class="mt-2 space-y-2">
                        <div class="flex items-center">
                            <input type="checkbox" id="create_method_is_active" name="is_active" checked
                                class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <label for="create_method_is_active" class="ml-2 block text-sm text-gray-900">
                                Active
                            </label>
                        </div>
                        <div class="flex items-center">
                            <input type="checkbox" id="create_method_test_mode" name="test_mode" checked
                                class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <label for="create_method_test_mode" class="ml-2 block text-sm text-gray-900">
                                Test Mode
                            </label>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeCreatePaymentMethodModal()"
                        class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                        Add Payment Method
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Payment Method Modal -->
<div id="editPaymentMethodModal"
    class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
    <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Edit Payment Method</h3>

            <form method="POST" id="editPaymentMethodForm"><?php echo csrfTokenField(); ?>
                <input type="hidden" name="action" value="update_payment_method">
                <input type="hidden" name="method_id" id="edit_method_id">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="edit_method_name" class="block text-sm font-medium text-gray-700">Payment
                            Method Name</label>
                        <input type="text" name="name" id="edit_method_name" required
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3">
                    </div>
                    <div>
                        <label for="edit_method_provider"
                            class="block text-sm font-medium text-gray-700">Provider</label>
                        <select name="provider" id="edit_method_provider" required
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3">
                            <option value="credit_card">Credit Card</option>
                            <option value="mada">Mada</option>
                            <option value="apple_pay">Apple Pay</option>
                            <option value="google_pay">Google Pay</option>
                            <option value="stc_pay">STC Pay</option>
                            <option value="paypal">PayPal</option>
                            <option value="stripe">Stripe</option>
                            <option value="bank_transfer">Bank Transfer</option>
                            <option value="cash">Cash</option>
                            <option value="other" selected>Other</option>
                        </select>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="edit_method_description"
                        class="block text-sm font-medium text-gray-700">Description</label>
                    <textarea name="description" id="edit_method_description" rows="3"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3"></textarea>
                </div>

                <div class="mb-4">
                    <label for="edit_method_provider_config" class="block text-sm font-medium text-gray-700">Provider
                        Configuration (JSON)</label>
                    <textarea name="provider_config" id="edit_method_provider_config" rows="2" placeholder="{}"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 font-mono text-sm"></textarea>
                    <div id="edit_bank_transfer_hint" class="mt-1 text-sm text-blue-600 hidden">
                        {"bank_name":"X","account_name":"Y","account_number":"123","iban":"SA123","swift":"ABC","instructions":"..."}
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                    <div>
                        <label for="edit_method_currency"
                            class="block text-sm font-medium text-gray-700">Currency</label>
                        <select name="currency" id="edit_method_currency"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3">
                            <option value="USD">USD</option>
                            <option value="EUR">EUR</option>
                            <option value="SAR">SAR</option>
                        </select>
                    </div>
                    <div>
                        <label for="edit_method_processing_fee"
                            class="block text-sm font-medium text-gray-700">Processing Fee (%)</label>
                        <input type="number" step="0.01" name="processing_fee" id="edit_method_processing_fee" min="0"
                            max="100" class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3">
                    </div>
                    <div>
                        <label for="edit_method_sort_order" class="block text-sm font-medium text-gray-700">Display
                            Order</label>
                        <input type="number" name="sort_order" id="edit_method_sort_order" min="0"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label for="edit_method_min_amount" class="block text-sm font-medium text-gray-700">Minimum
                            Amount</label>
                        <input type="number" step="0.01" name="min_amount" id="edit_method_min_amount" min="0"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3">
                    </div>
                    <div>
                        <label for="edit_method_max_amount" class="block text-sm font-medium text-gray-700">Maximum
                            Amount</label>
                        <input type="number" step="0.01" name="max_amount" id="edit_method_max_amount" min="0"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Settings</label>
                    <div class="mt-2 space-y-2">
                        <div class="flex items-center">
                            <input type="checkbox" id="edit_method_is_active" name="is_active"
                                class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <label for="edit_method_is_active" class="ml-2 block text-sm text-gray-900">
                                Active
                            </label>
                        </div>
                        <div class="flex items-center">
                            <input type="checkbox" id="edit_method_test_mode" name="test_mode"
                                class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                            <label for="edit_method_test_mode" class="ml-2 block text-sm text-gray-900">
                                Test Mode
                            </label>
                        </div>
                    </div>
                </div>

                <div class="flex justify-end space-x-3">
                    <button type="button" onclick="closeEditPaymentMethodModal()"
                        class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                        Update Payment Method
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function editPlan(planId) {
        // Fetch plan data and populate form
        fetch('get_plan_data.php?id=' + planId)
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    const plan = result.data;
                    document.getElementById('edit_plan_id').value = plan.id;
                    document.getElementById('edit_name').value = plan.name || '';
                    document.getElementById('edit_name_ar').value = plan.name_ar || '';
                    document.getElementById('edit_description').value = plan.description || '';
                    document.getElementById('edit_description_ar').value = plan.description_ar || '';
                    document.getElementById('edit_price').value = plan.price || 0;
                    document.getElementById('edit_duration_days').value = plan.duration_days || 30;
                    document.getElementById('edit_max_courses').value = plan.max_courses ?? -1;
                    document.getElementById('edit_sort_order').value = plan.sort_order || 0;
                    document.getElementById('edit_start_date').value = plan.start_date || '';
                    document.getElementById('edit_end_date').value = plan.end_date || '';
                    const accessibleEl = document.getElementById('edit_accessible_courses');
                    if (accessibleEl) {
                        const accessibleCount = Number(plan.accessible_course_count ?? 0);
                        accessibleEl.textContent = `${accessibleCount} accessible course${accessibleCount === 1 ? '' : 's'}`;
                    }
                    document.getElementById('edit_is_active').checked = plan.is_active == 1;
                    const editLevel = document.getElementById('edit_level');
                    if (editLevel) {
                        editLevel.value = (plan.level || 'basic').toLowerCase();
                    }
                    updateDurationFromDates('edit');

                    document.getElementById('editPlanModal').classList.remove('hidden');
                } else {
                    alert('Error loading plan data: ' + result.error);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error loading plan data');
            });
    }

    function closeEditModal() {
        document.getElementById('editPlanModal').classList.add('hidden');
    }

    function assignSubscription(userId, userName) {
        document.getElementById('assign_user_id').value = userId;
        document.getElementById('assign_user_name').textContent = userName;
        document.getElementById('assignSubscriptionModal').classList.remove('hidden');
    }

    function closeAssignModal() {
        document.getElementById('assignSubscriptionModal').classList.add('hidden');
        // Reset form
        document.getElementById('assignSubscriptionForm').reset();
    }

    function openCreatePlanModal() {
        document.getElementById('createPlanModal').classList.remove('hidden');
    }

    function closeCreatePlanModal() {
        document.getElementById('createPlanModal').classList.add('hidden');
        // Reset form
        document.getElementById('createPlanForm').reset();
    }

    function updateDurationFromDates(prefix) {
        const startInput = document.getElementById(prefix + '_start_date');
        const endInput = document.getElementById(prefix + '_end_date');
        const durationInput = document.getElementById(prefix + '_duration_days');
        if (!startInput || !endInput || !durationInput) {
            return;
        }
        const startValue = startInput.value;
        const endValue = endInput.value;
        if (!startValue || !endValue) {
            durationInput.readOnly = false;
            return;
        }
        const startParts = startValue.split('-').map(Number);
        const endParts = endValue.split('-').map(Number);
        if (startParts.length !== 3 || endParts.length !== 3) {
            durationInput.readOnly = false;
            return;
        }
        const startUtc = Date.UTC(startParts[0], startParts[1] - 1, startParts[2]);
        const endUtc = Date.UTC(endParts[0], endParts[1] - 1, endParts[2]);
        if (Number.isNaN(startUtc) || Number.isNaN(endUtc) || endUtc < startUtc) {
            durationInput.readOnly = false;
            return;
        }
        const days = Math.floor((endUtc - startUtc) / (1000 * 60 * 60 * 24)) + 1;
        if (days > 0) {
            durationInput.value = days;
            durationInput.readOnly = true;
        } else {
            durationInput.readOnly = false;
        }
    }

    function getSelectedPlanIds() {
        return Array.from(document.querySelectorAll('.plan-select:checked'))
            .map(el => parseInt(el.getAttribute('data-plan-id')))
            .filter(id => !Number.isNaN(id));
    }

    function updateSelectedPlans() {
        const ids = getSelectedPlanIds();
        const countEl = document.getElementById('bulk_selected_count');
        if (countEl) countEl.textContent = ids.length;
        const hidden = document.getElementById('bulk_plan_ids');
        if (hidden) hidden.value = ids.join(',');
        const allCheckbox = document.getElementById('plan_select_all');
        if (allCheckbox) {
            const total = document.querySelectorAll('.plan-select').length;
            allCheckbox.checked = total > 0 && ids.length === total;
        }
    }

    function toggleSelectAllPlans(checked) {
        document.querySelectorAll('.plan-select').forEach(cb => {
            cb.checked = checked;
        });
        updateSelectedPlans();
    }

    // Close modal when clicking outside
    document.getElementById('editPlanModal').addEventListener('click', function (e) {
        if (e.target === this) {
            closeEditModal();
        }
    });

    document.getElementById('assignSubscriptionModal').addEventListener('click', function (e) {
        if (e.target === this) {
            closeAssignModal();
        }
    });

    document.getElementById('createPlanModal').addEventListener('click', function (e) {
        if (e.target === this) {
            closeCreatePlanModal();
        }
    });

    const createStartDate = document.getElementById('create_start_date');
    const createEndDate = document.getElementById('create_end_date');
    if (createStartDate) {
        createStartDate.addEventListener('change', function () {
            updateDurationFromDates('create');
        });
    }
    if (createEndDate) {
        createEndDate.addEventListener('change', function () {
            updateDurationFromDates('create');
        });
    }

    const editStartDate = document.getElementById('edit_start_date');
    const editEndDate = document.getElementById('edit_end_date');
    if (editStartDate) {
        editStartDate.addEventListener('change', function () {
            updateDurationFromDates('edit');
        });
    }
    if (editEndDate) {
        editEndDate.addEventListener('change', function () {
            updateDurationFromDates('edit');
        });
    }

    const planSelectAll = document.getElementById('plan_select_all');
    if (planSelectAll) {
        planSelectAll.addEventListener('change', function () {
            toggleSelectAllPlans(this.checked);
        });
    }

    const bulkLevelForm = document.getElementById('bulkLevelForm');
    if (bulkLevelForm) {
        bulkLevelForm.addEventListener('submit', function (e) {
            updateSelectedPlans();
            const ids = document.getElementById('bulk_plan_ids').value;
            const level = document.getElementById('bulk_level').value;
            if (!ids) {
                e.preventDefault();
                alert('Select at least one plan.');
                return;
            }
            if (!level) {
                e.preventDefault();
                alert('Select a level.');
            }
        });
    }

    updateSelectedPlans();
    updateDurationFromDates('create');
    updateDurationFromDates('edit');

    function openCreateFaqModal() {
        document.getElementById('createFaqModal').classList.remove('hidden');
    }

    function closeCreateFaqModal() {
        document.getElementById('createFaqModal').classList.add('hidden');
        // Reset form
        document.getElementById('createFaqForm').reset();
    }

    function editFaq(faqId) {
        // Fetch FAQ data and populate form
        fetch('get_subscription_data.php?type=faq&id=' + faqId)
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    const faq = result.data;
                    document.getElementById('edit_faq_id').value = faq.id;
                    document.getElementById('edit_faq_question').value = faq.question || '';
                    document.getElementById('edit_faq_answer').value = faq.answer || '';
                    document.getElementById('edit_faq_sort_order').value = faq.sort_order || 0;

                    document.getElementById('editFaqModal').classList.remove('hidden');
                } else {
                    alert('Error loading FAQ data: ' + result.error);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error loading FAQ data');
            });
    }

    function closeEditFaqModal() {
        document.getElementById('editFaqModal').classList.add('hidden');
    }

    // Close modal when clicking outside
    document.getElementById('createFaqModal').addEventListener('click', function (e) {
        if (e.target === this) {
            closeCreateFaqModal();
        }
    });

    document.getElementById('editFaqModal').addEventListener('click', function (e) {
        if (e.target === this) {
            closeEditFaqModal();
        }
    });

    function openCreateFeatureModal() {
        document.getElementById('createFeatureModal').classList.remove('hidden');
    }

    function closeCreateFeatureModal() {
        document.getElementById('createFeatureModal').classList.add('hidden');
        // Reset form
        document.getElementById('createFeatureForm').reset();
    }

    function editFeature(featureId) {
        // Fetch feature data and populate form
        fetch('get_subscription_data.php?type=feature&id=' + featureId)
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    const feature = result.data;
                    document.getElementById('edit_feature_id').value = feature.id;
                    document.getElementById('edit_feature_title').value = feature.title || '';
                    document.getElementById('edit_feature_description').value = feature.description || '';
                    document.getElementById('edit_feature_icon').value = feature.icon || 'fas fa-star';
                    document.getElementById('edit_feature_icon_color').value = feature.icon_color || 'blue';
                    document.getElementById('edit_feature_sort_order').value = feature.sort_order || 0;

                    document.getElementById('editFeatureModal').classList.remove('hidden');
                } else {
                    alert('Error loading feature data: ' + result.error);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error loading feature data');
            });
    }

    function closeEditFeatureModal() {
        document.getElementById('editFeatureModal').classList.add('hidden');
    }

    function openCreatePaymentMethodModal() {
        document.getElementById('createPaymentMethodModal').classList.remove('hidden');
        // Reset form
        document.getElementById('createPaymentMethodForm').reset();
        // Set defaults
        document.getElementById('create_method_sort_order').value = '0';
        document.getElementById('create_method_min_amount').value = '1.00';
        document.getElementById('create_method_max_amount').value = '10000.00';
        document.getElementById('create_method_processing_fee').value = '0.00';
        document.getElementById('create_bank_transfer_hint').classList.add('hidden');
    }

    function closeCreatePaymentMethodModal() {
        document.getElementById('createPaymentMethodModal').classList.add('hidden');
        // Reset form
        document.getElementById('createPaymentMethodForm').reset();
        document.getElementById('create_bank_transfer_hint').classList.add('hidden');
    }

    function editPaymentMethod(methodId) {
        // Fetch payment method data and populate form
        fetch('get_subscription_data.php?type=payment_method&id=' + methodId)
            .then(response => response.json())
            .then(result => {
                if (result.success) {
                    const method = result.data;
                    document.getElementById('edit_method_id').value = method.id;
                    document.getElementById('edit_method_name').value = method.name || '';
                    document.getElementById('edit_method_provider').value = method.provider || 'other';
                    document.getElementById('edit_method_description').value = method.description || '';
                    document.getElementById('edit_method_currency').value = method.currency || 'USD';
                    document.getElementById('edit_method_processing_fee').value = method.processing_fee || 0;
                    document.getElementById('edit_method_min_amount').value = method.min_amount || 1;
                    document.getElementById('edit_method_max_amount').value = method.max_amount || 10000;
                    document.getElementById('edit_method_sort_order').value = method.sort_order || 0;
                    document.getElementById('edit_method_is_active').checked = method.is_active == 1;
                    document.getElementById('edit_method_test_mode').checked = method.test_mode == 1;
                    document.getElementById('edit_method_provider_config').value = method.provider_config || '';
                    if ((method.provider || '') === 'bank_transfer') {
                        document.getElementById('edit_bank_transfer_hint').classList.remove('hidden');
                    } else {
                        document.getElementById('edit_bank_transfer_hint').classList.add('hidden');
                    }

                    document.getElementById('editPaymentMethodModal').classList.remove('hidden');
                } else {
                    alert('Error loading payment method data: ' + result.error);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Error loading payment method data');
            });
    }

    function closeEditPaymentMethodModal() {
        document.getElementById('editPaymentMethodModal').classList.add('hidden');
        document.getElementById('edit_bank_transfer_hint').classList.add('hidden');
    }

    document.getElementById('create_method_provider').addEventListener('change', function () {
        if (this.value === 'bank_transfer') {
            document.getElementById('create_bank_transfer_hint').classList.remove('hidden');
        } else {
            document.getElementById('create_bank_transfer_hint').classList.add('hidden');
        }
    });

    document.getElementById('edit_method_provider').addEventListener('change', function () {
        if (this.value === 'bank_transfer') {
            document.getElementById('edit_bank_transfer_hint').classList.remove('hidden');
        } else {
            document.getElementById('edit_bank_transfer_hint').classList.add('hidden');
        }
    });

    // Close modal when clicking outside
    document.getElementById('createFeatureModal').addEventListener('click', function (e) {
        if (e.target === this) {
            closeCreateFeatureModal();
        }
    });

    document.getElementById('editFeatureModal').addEventListener('click', function (e) {
        if (e.target === this) {
            closeEditFeatureModal();
        }
    });

    document.getElementById('createPaymentMethodModal').addEventListener('click', function (e) {
        if (e.target === this) {
            closeCreatePaymentMethodModal();
        }
    });

    document.getElementById('editPaymentMethodModal').addEventListener('click', function (e) {
        if (e.target === this) {
            closeEditPaymentMethodModal();
        }
    });
</script>

<?php
require_once '../includes/footer.php';
?>
