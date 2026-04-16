<?php
/**
 * Email Verification Page - Ultra-Robust Version
 * Handles all edge cases and provides maximum compatibility
 */

// SAFE FILE INCLUSION WITH FALLBACKS
$files_to_include = [
    __DIR__ . '/../config/env.php',
    __DIR__ . '/../includes/hostinger_compatibility.php',
    __DIR__ . '/../includes/session_manager.php',
    __DIR__ . '/../includes/csrf.php',
    __DIR__ . '/../includes/security.php',
    __DIR__ . '/../config/db.php',
    __DIR__ . '/../includes/subscription_functions.php',
    __DIR__ . '/../includes/email_functions.php'
];

foreach ($files_to_include as $file) {
    if (file_exists($file)) {
        try {
            require_once $file;
        } catch (Exception $e) {
            error_log("Failed to include $file: " . $e->getMessage());
        }
    } else {
        error_log("File not found: $file");
    }
}

// Initialize session manager EARLY to prevent undefined $_SESSION warnings
SessionManager::initialize();

// Log all session data for debugging AFTER session is initialized
// error_log("[VERIFY_EMAIL] Session data at start: " . print_r($_SESSION, true));

// Generate CSRF token if not exists (will be properly initialized by SessionManager)
if (!isset($_SESSION['csrf_token']) || empty($_SESSION['csrf_token'])) {
    if (function_exists('generateCSRFToken')) {
        generateCSRFToken();
    } else {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
}

$error = '';
$success = '';
$message = '';
$userId = null;
$showVerificationForm = true;
$pendingRegistrationId = $_SESSION['pending_registration_id'] ?? null;
$pendingMode = !empty($pendingRegistrationId);
$pendingRegistration = null;
$adminApprovalRequired = function_exists('getSystemSetting')
    ? (getSystemSetting('admin_activation_enabled', '1') === '1')
    : true;

if (!function_exists('buildVerificationLifecycleMessage')) {
    function buildVerificationLifecycleMessage($adminApprovalRequired, $isActive, $adminApproved, $subscriptionStatus = 'none', $justVerified = false)
    {
        $prefix = $justVerified ? 'Email verified successfully. ' : 'Your email has been verified. ';
        $subscriptionStatus = strtolower(trim((string) $subscriptionStatus));

        if ($subscriptionStatus === 'pending') {
            return $prefix . 'Your subscription request is pending review.';
        }

        if ((int) $isActive === 1 && ((int) $adminApproved === 1 || !$adminApprovalRequired)) {
            return $prefix . 'You can now log in.';
        }

        if (!$adminApprovalRequired) {
            return $prefix . 'Your account setup is finishing. Please try signing in shortly.';
        }

        return $prefix . 'Your account is awaiting activation.';
    }
}

if (!function_exists('logVerifyEmailDebug')) {
    function logVerifyEmailDebug($message)
    {
        if (class_exists('EnvLoader') && EnvLoader::isDebug()) {
            error_log('[VERIFY_EMAIL] ' . $message);
        }
    }
}

if (!function_exists('buildStoredVerificationCodeValue')) {
    function buildStoredVerificationCodeValue($verificationCode)
    {
        return 'hash:' . password_hash((string) $verificationCode, PASSWORD_DEFAULT);
    }
}

if (!function_exists('storedVerificationCodeMatches')) {
    function storedVerificationCodeMatches($storedCode, $submittedCode)
    {
        $storedCode = trim((string) $storedCode);
        $submittedCode = trim((string) $submittedCode);

        if ($storedCode === '' || $submittedCode === '') {
            return false;
        }

        if (strncmp($storedCode, 'hash:', 5) === 0) {
            $hash = substr($storedCode, 5);
            return $hash !== '' && password_verify($submittedCode, $hash);
        }

        return hash_equals($storedCode, $submittedCode);
    }
}

if (!function_exists('getEmailVerificationRateLimitConfig')) {
    function getEmailVerificationRateLimitConfig($pendingMode, $pendingRegistrationId, $userId)
    {
        $scope = $pendingMode
            ? 'pending_' . (int) $pendingRegistrationId
            : 'user_' . (int) $userId;
        $clientIp = function_exists('getClientIP')
            ? getClientIP()
            : (string) ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
        $clientFingerprint = hash('sha256', $scope . '|' . $clientIp);

        return [
            'scope_key' => 'verify_email_scope_' . $scope,
            'source_key' => 'verify_email_source_' . $clientFingerprint,
            'scope_limit' => 5,
            'source_limit' => 10,
            'window' => 900,
        ];
    }
}

if (!function_exists('consumeEmailVerificationAttempt')) {
    function consumeEmailVerificationAttempt($pendingMode, $pendingRegistrationId, $userId)
    {
        $config = getEmailVerificationRateLimitConfig($pendingMode, $pendingRegistrationId, $userId);
        $retryAfterMinutes = (int) ceil($config['window'] / 60);

        if (!function_exists('checkRateLimit')) {
            return [
                'allowed' => true,
                'remaining_attempts' => null,
                'retry_after_minutes' => $retryAfterMinutes,
            ];
        }

        if (!checkRateLimit($config['scope_key'], $config['scope_limit'], $config['window'])) {
            return [
                'allowed' => false,
                'remaining_attempts' => 0,
                'retry_after_minutes' => $retryAfterMinutes,
            ];
        }

        if (!checkRateLimit($config['source_key'], $config['source_limit'], $config['window'])) {
            return [
                'allowed' => false,
                'remaining_attempts' => 0,
                'retry_after_minutes' => $retryAfterMinutes,
            ];
        }

        $remainingAttempts = function_exists('getRateLimitRemaining')
            ? getRateLimitRemaining($config['scope_key'], $config['scope_limit'], $config['window'])
            : null;

        return [
            'allowed' => true,
            'remaining_attempts' => $remainingAttempts,
            'retry_after_minutes' => $retryAfterMinutes,
        ];
    }
}

if (!function_exists('resetEmailVerificationAttemptLimits')) {
    function resetEmailVerificationAttemptLimits($pendingMode, $pendingRegistrationId, $userId)
    {
        if (!function_exists('resetRateLimit')) {
            return;
        }

        $config = getEmailVerificationRateLimitConfig($pendingMode, $pendingRegistrationId, $userId);
        resetRateLimit($config['scope_key']);
        resetRateLimit($config['source_key']);
    }
}

if (!function_exists('buildInvalidVerificationCodeMessage')) {
    function buildInvalidVerificationCodeMessage($remainingAttempts)
    {
        if ($remainingAttempts === null) {
            return 'Invalid verification code. Please try again.';
        }

        if ($remainingAttempts <= 0) {
            return 'Too many verification attempts. Please request a new code or wait 15 minutes before trying again.';
        }

        $attemptLabel = $remainingAttempts === 1 ? 'attempt' : 'attempts';
        return 'Invalid verification code. ' . $remainingAttempts . ' ' . $attemptLabel . ' remaining before temporary lockout.';
    }
}

// Reset resend flag on non-resend requests.
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || (($_POST['action'] ?? '') !== 'resend_verification_code')) {
    unset($_SESSION['resend_requested']);
}

// Ignore legacy resend links so refreshes or crawlers cannot trigger state changes.
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET' && isset($_GET['resend'])) {
    header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
    exit;
}

// EMERGENCY SYSTEM TABLES INITIALIZATION
try {
    if (file_exists(__DIR__ . '/../includes/subscription_functions.php')) {
        require_once __DIR__ . '/../includes/subscription_functions.php';
        if (function_exists('initializeSystemTables')) {
            initializeSystemTables();
        }
    }
} catch (Exception $e) {
    error_log("System tables initialization failed: " . $e->getMessage());
    $error = 'System initialization failed. Please contact support.';
}

if (!$pendingMode) {
    if (isset($_SESSION['verification_user_id']) && !empty($_SESSION['verification_user_id'])) {
        $userId = (int) $_SESSION['verification_user_id'];
        logVerifyEmailDebug('Using verification user from dedicated session context.');
    } elseif (SessionManager::isLoggedIn()) {
        $userId = (int) $_SESSION['user_id'];
        logVerifyEmailDebug('Using currently authenticated session for verification.');
        $_SESSION['verification_user_id'] = $userId;
    } else {
        logVerifyEmailDebug('No valid verification session was found.');
        header('Location: login.php');
        exit;
    }

    if (!is_numeric($userId) || $userId <= 0) {
        logVerifyEmailDebug('Invalid verification user identifier encountered.');
        header('Location: login.php');
        exit;
    }
}

// ULTRA-ROBUST DATABASE CONNECTION WITH MULTIPLE FALLBACKS
$db = null;

try {
    // Primary: Try normal getDB function
    if (function_exists('getDB')) {
        $db = getDB();
    }
} catch (Exception $e) {
    error_log("Primary database connection failed: " . $e->getMessage());
}

try {
    // Fallback 1: Try emergency database function
    if (!$db && function_exists('emergencyGetDB')) {
        $db = call_user_func('emergencyGetDB');
    }
} catch (Exception $e) {
    error_log("Emergency database connection failed: " . $e->getMessage());
}

try {
    // Fallback 2: Manual PDO connection (only for local development)
    if (!$db) {
        // Use environment variables or safe local defaults only
        require_once __DIR__ . '/../config/env.php';
        $db_host = EnvLoader::get('DB_HOST', 'localhost');
        $db_user = EnvLoader::get('DB_USER', 'root');
        $db_pass = EnvLoader::get('DB_PASS', '');
        $db_name = EnvLoader::get('DB_NAME', 'edu_platform_local');

        // In production, credentials must be set in .env file
        if (EnvLoader::isProduction() && (empty($db_user) || $db_pass === null || empty($db_name))) {
            error_log("Database configuration error: Missing required environment variables in verify_email.php");
            die("Database configuration error. Please contact administrator.");
        }

        $dsn = "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_TIMEOUT => 10
        ];

        $db = new PDO($dsn, $db_user, $db_pass, $options);
        error_log("Manual database connection established as last resort");
    }
} catch (Exception $e) {
    error_log("All database connection attempts failed: " . $e->getMessage());
    $db = null;
}

if (!$db) {
    logVerifyEmailDebug('Database connection failed during verification flow.');
    $error = 'Database connection unavailable. Please try again later.';
} else {
    logVerifyEmailDebug('Database connection established for verification flow.');
}

// Check if user exists in database (only if DB connection is available)
if ($db) {
    try {
        if ($pendingMode) {
            $stmt = $db->prepare("SELECT * FROM pending_registrations WHERE id = ?");
            $stmt->execute([(int) $pendingRegistrationId]);
            $pendingRegistration = $stmt->fetch();
            if (!$pendingRegistration) {
                $error = 'Pending registration not found. Please register again.';
                $showVerificationForm = false;
            } elseif (strtotime($pendingRegistration['verification_expires_at']) < time()) {
                $error = 'Verification code expired. Please register again.';
                $showVerificationForm = false;
            }
        } else {
            $userCheckStmt = $db->prepare("SELECT id, username, email_verified, admin_approved, is_active, subscription_status FROM users WHERE id = ?");
            $userCheckStmt->execute([$userId]);
            $userExists = $userCheckStmt->fetch();

            if (!$userExists) {
                error_log("User $userId does not exist in users table");
                $error = 'User not found. Please register again.';
            } else {
                error_log("User $userId exists in users table. Email verified: " . $userExists['email_verified'] . ", Admin approved: " . $userExists['admin_approved'] . ", Is active: " . $userExists['is_active']);

                if ($userExists['email_verified'] && $userExists['admin_approved'] && $userExists['is_active']) {
                    $role = $_SESSION['role'] ?? 'student';
                    switch ($role) {
                        case 'admin':
                            header('Location: ../admin/dashboard.php');
                            break;
                        case 'supervisor':
                            header('Location: ../supervisor/dashboard.php');
                            break;
                        case 'mentor':
                            header('Location: ../mentor/dashboard.php');
                            break;
                        default:
                            header('Location: ../student/dashboard.php');
                    }
                    exit;
                }

                if ($userExists['email_verified']) {
                    $showVerificationForm = false;
                    $message = buildVerificationLifecycleMessage(
                        $adminApprovalRequired,
                        (int) ($userExists['is_active'] ?? 0),
                        (int) ($userExists['admin_approved'] ?? 0),
                        $userExists['subscription_status'] ?? 'none'
                    );
                }
            }
        }
    } catch (Exception $e) {
        error_log("Error checking user existence: " . $e->getMessage());
        $error = 'Database error. Please try again.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'GET' && $showVerificationForm && empty($error) && $db && !$pendingMode) {
    $alreadyAutoSent = isset($_SESSION['verification_auto_sent_for']) && (int) $_SESSION['verification_auto_sent_for'] === (int) $userId;
    if (!$alreadyAutoSent) {
        try {
            $recentStmt = $db->prepare("SELECT created_at FROM user_activation_logs WHERE user_id = ? AND action = 'email_sent' ORDER BY created_at DESC LIMIT 1");
            $recentStmt->execute([$userId]);
            $recent = $recentStmt->fetch(PDO::FETCH_ASSOC);

            if ($recent && isset($recent['created_at']) && strtotime($recent['created_at']) > (time() - 300)) {
                $message = $message ?: 'A verification code was recently sent. Please check your email.';
                $_SESSION['verification_auto_sent_for'] = (int) $userId;
            } else {
                $stmt = $db->prepare("SELECT email, first_name, last_name FROM users WHERE id = ?");
                $stmt->execute([$userId]);
                $user = $stmt->fetch();

                if ($user) {
                    $verificationCode = str_pad(random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
                    $expiryTime = date('Y-m-d H:i:s', strtotime('+24 hours'));
                    $storedVerificationValue = buildStoredVerificationCodeValue($verificationCode);

                    $deleteStmt = $db->prepare("DELETE FROM user_activation_logs WHERE user_id = ? AND action = 'email_sent'");
                    $deleteStmt->execute([$userId]);

                    $deleteStmt2 = $db->prepare("DELETE FROM user_activation_logs WHERE user_id = ? AND notes REGEXP '^(hash:[^|]+|[0-9]{6})\\|'");
                    $deleteStmt2->execute([$userId]);

                    $insertStmt = $db->prepare("INSERT INTO user_activation_logs (user_id, action, notes, created_at) VALUES (?, 'email_sent', ?, NOW())");
                    if ($insertStmt->execute([$userId, $storedVerificationValue . '|' . $expiryTime])) {
                        resetEmailVerificationAttemptLimits(false, null, $userId);
                        if (function_exists('sendEmail')) {
                            $emailSent = sendEmail(
                                $user['email'],
                                'Email Verification - Edu EM Platform',
                                '
                        <html>
                        <head>
                            <style>
                                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                                .header { background: #007bff; color: white; padding: 20px; text-align: center; }
                                .content { padding: 20px; background: #f9f9f9; }
                                .code { font-size: 24px; font-weight: bold; color: #007bff; text-align: center; padding: 20px; background: white; border: 2px dashed #007bff; margin: 20px 0; }
                            </style>
                        </head>
                        <body>
                            <div class="container">
                                <div class="header">
                                    <h1>Email Verification</h1>
                                </div>
                                <div class="content">
                                    <h2>Hello ' . htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) . ',</h2>
                                    <p>Please verify your email address by entering the following code:</p>
                                    <div class="code">' . $verificationCode . '</div>
                                    <p>This verification code will expire in 24 hours.</p>
                                    <p>If you did not create an account, please ignore this email.</p>
                                    <p>Best regards,<br>Edu EM Platform Team</p>
                                </div>
                            </div>
                        </body>
                        </html>',
                                EnvLoader::get('MAIL_FROM_ADDRESS', 'noreply@aamd.sa'),
                                EnvLoader::get('MAIL_FROM_NAME', 'Edu EM Platform')
                            );

                            if ($emailSent) {
                                $success = $success ?: 'Verification code sent to your email.';
                                $_SESSION['verification_auto_sent_for'] = (int) $userId;
                            } else {
                                $error = $error ?: 'Failed to send verification code. Please click Resend Code.';
                            }
                        } else {
                            $error = $error ?: 'Email function not available. Please click Resend Code.';
                        }
                    } else {
                        $error = $error ?: 'Failed to generate verification code. Please click Resend Code.';
                    }
                }
            }
        } catch (Throwable $e) {
            error_log("Auto-send verification code failed: " . $e->getMessage());
        }
    }
}

// Handle verification form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $showVerificationForm && (($_POST['action'] ?? 'verify_code') !== 'resend_verification_code')) {
    // CSRF protection
    if (!isset($_POST['csrf_token']) || !isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $error = 'Security validation failed. Please refresh the page and try again.';
    } else {
        $verificationCode = trim($_POST['verification_code'] ?? '');

        // Validate verification code format (6 digits only)
        if (empty($verificationCode)) {
            $error = 'Please enter the verification code';
        } elseif (!preg_match('/^[0-9]{6}$/', $verificationCode)) {
            $error = 'Verification code must be exactly 6 digits';
        } else {
            $attemptState = consumeEmailVerificationAttempt($pendingMode, $pendingRegistrationId, $userId);
            if (!($attemptState['allowed'] ?? true)) {
                $error = 'Too many verification attempts. Please request a new code or wait '
                    . (int) ($attemptState['retry_after_minutes'] ?? 15)
                    . ' minutes before trying again.';
            } elseif ($pendingMode) {
                if (!$pendingRegistration) {
                    $error = 'Pending registration not found. Please register again.';
                } elseif (!hash_equals(trim((string) $pendingRegistration['verification_code']), $verificationCode)) {
                    $error = buildInvalidVerificationCodeMessage($attemptState['remaining_attempts'] ?? null);
                } elseif (strtotime($pendingRegistration['verification_expires_at']) < time()) {
                    $error = 'Verification code expired. Please register again.';
                } else {
                    try {
                        $db->beginTransaction();
                        $requestedPlanId = !empty($pendingRegistration['plan_id']) ? (int) $pendingRegistration['plan_id'] : null;
                        $planId = $requestedPlanId;
                        $planPrice = 0;
                        $effectivePlanPrice = 0;
                        $planName = 'Basic Access';
                        $promotionRedemption = null;
                        if ($planId) {
                            $dateSql = function_exists('getPlanDateWindowSql') ? getPlanDateWindowSql($db) : '';
                            $stmt = $db->prepare("
                                SELECT price, name, currency
                                FROM subscription_plans
                                WHERE id = ?
                                AND is_active = 1
                                {$dateSql}
                            ");
                            $stmt->execute([$planId]);
                            $planRow = $stmt->fetch(PDO::FETCH_ASSOC);
                            if ($planRow) {
                                $planPrice = (float) ($planRow['price'] ?? 0);
                                $effectivePlanPrice = $planPrice;
                                $planName = $planRow['name'] ?? $planName;
                            } else {
                                throw new Exception('The selected subscription plan is no longer available. Please contact support and try again.');
                            }
                        }

                        if ($pendingRegistrationId && function_exists('getPromotionRedemptionByPendingRegistration')) {
                            $promotionRedemption = getPromotionRedemptionByPendingRegistration($db, (int) $pendingRegistrationId);
                            if ($promotionRedemption) {
                                $redemptionStatus = strtolower(trim((string) ($promotionRedemption['status'] ?? 'reserved')));
                                if ($redemptionStatus === 'released') {
                                    $promotionRedemption = null;
                                } else {
                                    $reservationExpiresAt = $promotionRedemption['reservation_expires_at'] ?? null;
                                    if ($reservationExpiresAt && strtotime((string) $reservationExpiresAt) < time()) {
                                        releasePromotionRedemptionById($db, (int) ($promotionRedemption['id'] ?? 0), 'Promotion reservation expired during verification.');
                                        throw new Exception('Your reserved discount code expired before verification completed. Please register again.');
                                    }

                                    $redemptionPlanId = (int) ($promotionRedemption['plan_id'] ?? 0);
                                    if ($redemptionPlanId > 0 && $redemptionPlanId !== (int) $planId) {
                                        throw new Exception('Your reserved discount code does not match the selected plan anymore.');
                                    }

                                    $effectivePlanPrice = max(0, (float) ($promotionRedemption['final_amount'] ?? $effectivePlanPrice));
                                }
                            }
                        }

                        $autoActivate = getSystemSetting('auto_activation_enabled', '0') === '1';
                        $adminApproval = getSystemSetting('admin_activation_enabled', '1') === '1';
                        $statusIsActive = $autoActivate ? 1 : 0;
                        $statusAdminApproved = $autoActivate ? 1 : ($adminApproval ? 0 : 1);
                        $subscriptionStatus = $planId ? ($effectivePlanPrice > 0 ? 'pending' : 'active') : 'none';
                        if ($effectivePlanPrice > 0) {
                            $statusIsActive = 0;
                            $statusAdminApproved = 0;
                        } elseif ($autoActivate || !$adminApproval) {
                            $statusIsActive = 1;
                        }

                        $sharedColumnAvailable = function_exists('ensureUsersSharedAccountColumn')
                            ? ensureUsersSharedAccountColumn($db)
                            : false;
                        if ($sharedColumnAvailable) {
                            $stmt = $db->prepare("INSERT INTO users (username, email, password, first_name, last_name, role, is_shared_account, is_active, admin_approved, email_verified, subscription_status, current_plan_id) VALUES (?, ?, ?, ?, ?, 'student', 0, ?, ?, 1, ?, ?)");
                            $stmt->execute([
                                $pendingRegistration['username'],
                                $pendingRegistration['email'],
                                $pendingRegistration['password_hash'],
                                $pendingRegistration['first_name'],
                                $pendingRegistration['last_name'],
                                $statusIsActive,
                                $statusAdminApproved,
                                $subscriptionStatus,
                                $planId
                            ]);
                        } else {
                            $stmt = $db->prepare("INSERT INTO users (username, email, password, first_name, last_name, role, is_active, admin_approved, email_verified, subscription_status, current_plan_id) VALUES (?, ?, ?, ?, ?, 'student', ?, ?, 1, ?, ?)");
                            $stmt->execute([
                                $pendingRegistration['username'],
                                $pendingRegistration['email'],
                                $pendingRegistration['password_hash'],
                                $pendingRegistration['first_name'],
                                $pendingRegistration['last_name'],
                                $statusIsActive,
                                $statusAdminApproved,
                                $subscriptionStatus,
                                $planId
                            ]);
                        }

                        $newUserId = (int) $db->lastInsertId();
                        if ($promotionRedemption) {
                            attachPromotionRedemptionToUser($db, (int) ($promotionRedemption['id'] ?? 0), $newUserId);
                        }
                        $db->prepare("DELETE FROM pending_registrations WHERE id = ?")->execute([(int) $pendingRegistrationId]);

                        if ($effectivePlanPrice > 0) {
                            $_SESSION['pending_registration'] = [
                                'user_id' => $newUserId,
                                'plan_id' => $planId,
                                'email' => $pendingRegistration['email'],
                                'username' => $pendingRegistration['username'],
                                'promotion_redemption_id' => $promotionRedemption ? (int) ($promotionRedemption['id'] ?? 0) : 0,
                                'promotion_code' => $promotionRedemption ? (string) (($promotionRedemption['code_snapshot'] ?? '') ?: ($promotionRedemption['code'] ?? '')) : '',
                                'original_amount' => $promotionRedemption ? (float) ($promotionRedemption['original_amount'] ?? $planPrice) : $planPrice,
                                'discount_amount' => $promotionRedemption ? (float) ($promotionRedemption['discount_amount'] ?? 0) : 0,
                                'final_amount' => $promotionRedemption ? (float) ($promotionRedemption['final_amount'] ?? $effectivePlanPrice) : $effectivePlanPrice,
                                'currency' => $promotionRedemption ? (string) ($promotionRedemption['currency'] ?? ($planRow['currency'] ?? 'SAR')) : ($planRow['currency'] ?? 'SAR')
                            ];
                            $db->commit();
                            resetEmailVerificationAttemptLimits(true, $pendingRegistrationId, null);
                            unset($_SESSION['pending_registration_id']);
                            header('Location: payment.php?plan=' . $planId . '&user=' . $newUserId);
                            exit;
                        }

                        if ($planId && function_exists('createUserSubscription')) {
                            $paymentStatus = function_exists('getPaidPaymentStatusValue') ? getPaidPaymentStatusValue($db) : 'paid';
                            if (!createUserSubscription($newUserId, $planId, $paymentStatus)) {
                                throw new Exception('Failed to create the selected subscription for this account.');
                            }
                        }

                        if ($promotionRedemption) {
                            markPromotionRedemptionApplied(
                                $db,
                                (int) ($promotionRedemption['id'] ?? 0),
                                $newUserId,
                                null,
                                'Registration completed without additional payment.'
                            );
                        }

                        $db->commit();
                        resetEmailVerificationAttemptLimits(true, $pendingRegistrationId, null);
                        unset($_SESSION['pending_registration_id']);
                        $_SESSION['login_message'] = buildVerificationLifecycleMessage(
                            $adminApprovalRequired,
                            $statusIsActive,
                            $statusAdminApproved,
                            $subscriptionStatus,
                            true
                        );
                        header('Location: login.php');
                        exit;
                    } catch (Exception $e) {
                        if ($db->inTransaction()) {
                            $db->rollBack();
                        }
                        error_log("Pending verification error: " . $e->getMessage());
                        $error = 'Verification failed. Please try again.';
                    }
                }
            } else {
                try {
                    // Get the latest verification code for the user
                    // First try to find records with the correct action
                    $stmt = $db->prepare("SELECT notes FROM user_activation_logs WHERE user_id = ? AND action = 'email_sent' ORDER BY created_at DESC LIMIT 1");
                    $stmt->execute([$userId]);
                    $result = $stmt->fetch();

                    // If no records found with action, try to find any records with notes that look like verification codes
                    if (!$result) {
                        // Get all records for this user and check which ones have the right format
                        $stmt = $db->prepare("SELECT notes, created_at FROM user_activation_logs WHERE user_id = ? ORDER BY created_at DESC");
                        $stmt->execute([$userId]);
                        $allRecords = $stmt->fetchAll();

                        foreach ($allRecords as $record) {
                            if (preg_match('/^(?:hash:[^|]+|[0-9]{6})\|/', (string) $record['notes'])) {
                                $result = $record;
                                break;
                            }
                        }
                    }

                    if (!$result) {
                        $error = 'No active verification code was found. Please use Resend Code to request a new one.';
                    } else {
                        // Extract verification code and expiry time from notes
                        $notesData = explode('|', (string) $result['notes'], 2);
                        if (count($notesData) < 2) {
                            $error = 'Invalid verification data. Please request a new code.';
                        } else {
                            $storedCode = trim($notesData[0]);
                            $expiryTime = $notesData[1];

                            // Check if the code has expired
                            if (strtotime($expiryTime) < time()) {
                                $error = 'Verification code has expired. Please request a new code.';
                            } else {
                                if (!storedVerificationCodeMatches($storedCode, $verificationCode)) {
                                    $error = buildInvalidVerificationCodeMessage($attemptState['remaining_attempts'] ?? null);
                                } else {
                                    // Mark email as verified
                                    $stmt = $db->prepare("UPDATE users SET email_verified = 1 WHERE id = ?");
                                    $result = $stmt->execute([$userId]);

                                    // Check if the update was successful
                                    // Even if rowCount is 0 (same value), we still consider it successful
                                    if ($result) {
                                        // Log successful verification
                                        $stmt = $db->prepare("INSERT INTO user_activation_logs (user_id, action) VALUES (?, 'email_verified')");
                                        $stmt->execute([$userId]);

                                        // Notify admin of new user registration
                                        if (function_exists('notifyAdminOfNewUser')) {
                                            notifyAdminOfNewUser($userId);
                                        }

                                        $statusStmt = $db->prepare("SELECT admin_approved, is_active, subscription_status FROM users WHERE id = ?");
                                        $statusStmt->execute([$userId]);
                                        $updatedStatus = $statusStmt->fetch(PDO::FETCH_ASSOC) ?: [];

                                        // Set success message in session and redirect to login
                                        $_SESSION['login_message'] = buildVerificationLifecycleMessage(
                                            $adminApprovalRequired,
                                            (int) ($updatedStatus['is_active'] ?? 0),
                                            (int) ($updatedStatus['admin_approved'] ?? 0),
                                            $updatedStatus['subscription_status'] ?? 'none',
                                            true
                                        );

                                        // Update user session data to reflect email verification
                                        if (isset($_SESSION['user_id']) && $_SESSION['user_id'] == $userId) {
                                            $_SESSION['email_verified'] = 1;
                                        }

                                        // Clear verification session to prevent reuse
                                        unset($_SESSION['verification_user_id']);
                                        unset($_SESSION['verification_form_submitted']);
                                        resetEmailVerificationAttemptLimits(false, null, $userId);

                                        // Ensure session data is saved before redirect
                                        session_write_close();
                                        header('Location: login.php');
                                        exit;
                                    } else {
                                        error_log("Failed to update email_verified status for user $userId");
                                        $error = 'Verification failed. Please try again.';
                                    }
                                }
                            }
                        }
                    }
                } catch (Exception $e) {
                    error_log("Error verifying email code: " . $e->getMessage());
                    $error = 'Verification failed. Please try again.';
                }
            }
        }
    }
}

// Handle resend code request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && (($_POST['action'] ?? '') === 'resend_verification_code')) {
    if (!isset($_POST['csrf_token']) || !isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $error = 'Security validation failed. Please refresh the page and try again.';
    } else {
    if ($pendingMode) {
        $resendRateLimitKey = "resend_pending_{$pendingRegistrationId}";
        if (function_exists('checkRateLimit')) {
            require_once __DIR__ . '/../includes/security.php';
            if (!checkRateLimit($resendRateLimitKey, 3, 3600)) {
                $error = 'Too many resend requests. Please wait before requesting another code.';
            }
        }

        if (isset($_SESSION['resend_requested']) && $_SESSION['resend_requested'] === true) {
            header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
            exit;
        }

        if (empty($error) && $pendingRegistration) {
            $_SESSION['resend_requested'] = true;
            $verificationCode = str_pad(random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
            $expiryTime = date('Y-m-d H:i:s', strtotime('+24 hours'));
            $stmt = $db->prepare("UPDATE pending_registrations SET verification_code = ?, verification_expires_at = ? WHERE id = ?");
            $stmt->execute([$verificationCode, $expiryTime, (int) $pendingRegistrationId]);
            resetEmailVerificationAttemptLimits(true, $pendingRegistrationId, null);

            if (function_exists('getPromotionRedemptionByPendingRegistration')) {
                $promotionRedemption = getPromotionRedemptionByPendingRegistration($db, (int) $pendingRegistrationId);
                if ($promotionRedemption && strtolower((string) ($promotionRedemption['status'] ?? 'reserved')) === 'reserved') {
                    $stmt = $db->prepare("
                        UPDATE promotion_code_redemptions
                        SET reservation_expires_at = ?, updated_at = NOW()
                        WHERE id = ?
                    ");
                    $stmt->execute([$expiryTime, (int) ($promotionRedemption['id'] ?? 0)]);
                }
            }

            if (function_exists('sendEmail')) {
                $subject = 'Verify Your Email - Edu EM Platform';
                $body = "<p>Please use this verification code to continue your registration:</p>
                    <div style=\"font-size:24px;font-weight:700;letter-spacing:6px;background:#eef2ff;border-radius:10px;padding:12px 16px;display:inline-block;color:#1e40af;\">" . htmlspecialchars($verificationCode) . "</div>
                    <p>This code expires in 24 hours.</p>";
                $message = function_exists('buildEmailLayout')
                    ? buildEmailLayout('Verify Your Email', "Hello " . htmlspecialchars($pendingRegistration['first_name']) . "", $body, '', '', '#2563eb', 'Email verification code')
                    : $body;
                sendEmail($pendingRegistration['email'], $subject, $message);
            }

            $success = 'Verification code sent to your email.';
            header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
            exit;
        }
    }
    if (!$pendingMode) {
        // Rate limiting: Check if user has requested resend recently (max 3 per hour)
        $resendRateLimitKey = "resend_code_{$userId}";
        if (function_exists('checkRateLimit')) {
            require_once __DIR__ . '/../includes/security.php';
            if (!checkRateLimit($resendRateLimitKey, 3, 3600)) { // 3 resends per hour
                $error = 'Too many resend requests. Please wait before requesting another code.';
            }
        }

        // Prevent multiple resends in same session
        if (isset($_SESSION['resend_requested']) && $_SESSION['resend_requested'] === true) {
            // Resend already requested, redirect to prevent multiple requests
            header('Location: ' . strtok($_SERVER['REQUEST_URI'], '?'));
            exit;
        }

        // Only proceed if rate limit check passed
        if (empty($error)) {
            // Mark resend as requested
            $_SESSION['resend_requested'] = true;
            try {
                // Get user details
                $stmt = $db->prepare("SELECT email, first_name, last_name FROM users WHERE id = ?");
                $stmt->execute([$userId]);
                $user = $stmt->fetch();

                if ($user) {
                    // Generate new verification code
                    $verificationCode = str_pad(random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
                    $expiryTime = date('Y-m-d H:i:s', strtotime('+24 hours'));
                    $storedVerificationValue = buildStoredVerificationCodeValue($verificationCode);

                    // Delete any existing email verification records for this user
                    $deleteStmt = $db->prepare("DELETE FROM user_activation_logs WHERE user_id = ? AND action = 'email_sent'");
                    $deleteStmt->execute([$userId]);

                    // Also delete any records that look like verification codes (fallback for records without action)
                    $deleteStmt2 = $db->prepare("DELETE FROM user_activation_logs WHERE user_id = ? AND notes REGEXP '^(hash:[^|]+|[0-9]{6})\\|'");
                    $deleteStmt2->execute([$userId]);

                    // Store verification code in database
                    $stmt = $db->prepare("INSERT INTO user_activation_logs (user_id, action, notes, created_at) VALUES (?, 'email_sent', ?, NOW())");
                    if ($stmt->execute([$userId, $storedVerificationValue . '|' . $expiryTime])) {
                        resetEmailVerificationAttemptLimits(false, null, $userId);
                        // Send email with verification code
                        if (function_exists('sendEmail')) {
                            $emailSent = sendEmail(
                                $user['email'],
                                'Email Verification - Edu EM Platform',
                                (function () use ($user, $verificationCode) {
                                    $body = "<p>Please verify your email address by entering the code below:</p>
                                    <div style=\"font-size:24px;font-weight:700;letter-spacing:6px;background:#eef2ff;border-radius:10px;padding:12px 16px;display:inline-block;color:#1e40af;\">" . htmlspecialchars($verificationCode) . "</div>
                                    <p>This code expires in 24 hours.</p>";
                                    return function_exists('buildEmailLayout')
                                        ? buildEmailLayout('Email Verification', "Hello " . htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) . "", $body, '', '', '#2563eb', 'Verification code')
                                        : $body;
                                })(),
                                EnvLoader::get('MAIL_FROM_ADDRESS', 'noreply@edu.com'),
                                'Edu EM Platform'
                            );

                            if ($emailSent) {
                                $success = 'New verification code sent to your email.';
                            } else {
                                $error = 'Failed to send verification code. Please try again.';
                            }
                        } else {
                            $error = 'Email function not available. Please contact support.';
                        }
                    } else {
                        error_log("[VERIFY_EMAIL] Failed to store verification code in database for user $userId");
                        error_log("[VERIFY_EMAIL] Database error info: " . print_r($stmt->errorInfo(), true));
                        $error = 'Failed to generate new verification code. Please try again.';
                    }
                } else {
                    $error = 'User not found.';
                }
            } catch (Exception $e) {
                error_log("Error resending verification code: " . $e->getMessage());
                $error = 'Failed to resend verification code. Please try again.';
            }
        }
    }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verification - Edu EM Platform</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: ['class', '[data-theme="dark"]'],
            theme: {
                extend: {
                    colors: {
                        dark: {
                            bg: '#0f172a',    // slate-900
                            surface: '#1e293b', // slate-800
                            border: '#334155',  // slate-700
                        }
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="../assets/css/dark-mode.css">
    <script src="../assets/js/theme-core.js"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f0f4f8 0%, #e2e8f0 100%);
        }

        [data-theme="dark"] body {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
        }

        .verification-card {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.85);
            transition: background-color 0.3s ease, border-color 0.3s ease;
        }

        [data-theme="dark"] .verification-card {
            background: rgba(30, 41, 59, 0.85);
            /* slate-800 opacity 0.85 */
            border: 1px solid rgba(51, 65, 85, 0.5);
            /* slate-700 */
        }
    </style>
</head>

<body
    class="min-h-screen flex items-center justify-center p-4 transition-colors duration-300 dark:bg-slate-900 dark:text-slate-100">
    <!-- Theme Toggle -->
    <div class="absolute top-4 right-4 z-50">
        <button id="theme-toggle"
            class="p-3 rounded-full bg-white/80 dark:bg-slate-800/80 shadow-lg text-gray-800 dark:text-gray-200 hover:scale-105 transition-transform backdrop-blur-sm border border-gray-200 dark:border-slate-700">
            <i class="fas fa-sun hidden dark:block text-amber-500 text-lg"></i>
            <i class="fas fa-moon block dark:hidden text-slate-600 text-lg"></i>
        </button>
    </div>
    <div class="w-full max-w-md flex flex-col gap-4">
        <div data-announcement-slot="auth_banner" data-announcement-limit="2"></div>
        <div class="verification-card rounded-2xl shadow-xl w-full max-w-md p-8">
        <div class="text-center mb-8">
            <div class="mx-auto bg-blue-100 text-blue-600 w-16 h-16 rounded-full flex items-center justify-center mb-4">
                <i class="fas fa-envelope-open-text text-2xl"></i>
            </div>
            <h1 class="text-3xl font-bold text-gray-800 dark:text-white">Email Verification</h1>
            <p class="text-gray-600 dark:text-gray-400 mt-2">Verify your email address</p>
        </div>

        <?php if ($error): ?>
            <div class="bg-red-50 text-red-700 p-3 rounded-lg mb-6 flex items-center">
                <i class="fas fa-exclamation-circle mr-2"></i>
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="bg-green-50 text-green-700 p-3 rounded-lg mb-6 flex items-center">
                <i class="fas fa-check-circle mr-2"></i>
                <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>

        <?php if ($message): ?>
            <div class="bg-blue-50 text-blue-700 p-3 rounded-lg mb-6 flex items-center">
                <i class="fas fa-info-circle mr-2"></i>
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <?php if ($showVerificationForm): ?>
            <form method="POST" autocomplete="off">
                <input type="hidden" name="action" value="verify_code">
                <input type="hidden" name="csrf_token"
                    value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                <div class="mb-6">
                    <label for="verification_code"
                        class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Verification
                        Code</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-key text-gray-400"></i>
                        </div>
                        <input type="text" id="verification_code" name="verification_code"
                            class="w-full pl-10 pr-3 py-3 border border-gray-300 dark:border-slate-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition bg-white dark:bg-slate-700 dark:text-white dark:placeholder-gray-400"
                            placeholder="Enter 6-digit code" maxlength="6" pattern="[0-9]{6}" inputmode="numeric" required>
                    </div>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Check your email for the verification code</p>
                </div>

                <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-lg transition duration-300 flex items-center justify-center">
                    <i class="fas fa-check mr-2"></i>
                    Verify Email
                </button>
            </form>

            <div class="mt-6 text-center">
                <form method="POST" class="inline-flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
                    <input type="hidden" name="action" value="resend_verification_code">
                    <input type="hidden" name="csrf_token"
                        value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                    <span>Didn't receive the code?</span>
                    <button type="submit"
                        class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 font-medium">
                        Resend Code
                    </button>
                </form>
            </div>
        <?php endif; ?>

        <div class="mt-6 text-center space-y-3">
            <p class="text-sm text-gray-600 dark:text-gray-400">
                <a href="login.php"
                    class="text-blue-600 dark:text-blue-400 hover:text-blue-800 dark:hover:text-blue-300 font-medium">
                    <i class="fas fa-sign-in-alt mr-1"></i>Back to Login
                </a>
            </p>
            <div class="pt-2">
                <a href="../index.php"
                    class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-gray-600 to-gray-700 hover:from-gray-700 hover:to-gray-800 text-white font-semibold rounded-lg transition duration-300 shadow-lg hover:shadow-xl transform hover:scale-105">
                    <i class="fas fa-home mr-2"></i>
                    Back to Home
                </a>
            </div>
        </div>
        </div>
    </div>
</body>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Theme Toggle Logic
        const themeBtn = document.getElementById('theme-toggle');
        themeBtn?.addEventListener('click', () => {
            if (window.EduTheme && typeof window.EduTheme.toggle === 'function') {
                window.EduTheme.toggle(true);
            }
        });

        // Initialize theme
        if (window.EduTheme && typeof window.EduTheme.init === 'function') {
            window.EduTheme.init();
        } else if (window.EduTheme && typeof window.EduTheme.ensureBodySync === 'function') {
            window.EduTheme.ensureBodySync();
        }
    });
</script>
<script>
    window.EduAnnouncementsConfig = {
        endpoint: '../public_announcements.php'
    };
</script>
<script src="../assets/js/public-announcements.js"></script>

</html>

</html>
