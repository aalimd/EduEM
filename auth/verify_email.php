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
    __DIR__ . '/../includes/auth.php',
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
$verificationNextTarget = function_exists('getAuthNextTarget') ? getAuthNextTarget(null, false) : null;
$maskedDestinationEmail = '';
$verificationExpiresAt = null;
$resendHint = 'You can request up to 3 new codes per hour. Each new code replaces the previous one.';
$resendAvailabilityMessage = 'Resend is available now if you need a fresh code.';
$loginPageUrl = function_exists('buildAuthUrlWithNext') ? buildAuthUrlWithNext('login.php', $verificationNextTarget) : 'login.php';
$registerPageUrl = function_exists('buildAuthUrlWithNext') ? buildAuthUrlWithNext('register.php', $verificationNextTarget) : 'register.php';
$adminApprovalRequired = function_exists('getSystemSetting')
    ? (getSystemSetting('admin_activation_enabled', '1') === '1')
    : true;
$appBrandName = function_exists('getAppBrandName') ? getAppBrandName() : 'EM Edu Platform';
$appTeamName = function_exists('getAppTeamLabel') ? getAppTeamLabel() : 'EM Edu Platform Team';

if (isset($_SESSION['verification_flash'])) {
    $flashMessage = (string) ($_SESSION['verification_flash'] ?? '');
    $flashType = (string) ($_SESSION['verification_flash_type'] ?? 'info');
    unset($_SESSION['verification_flash'], $_SESSION['verification_flash_type']);

    if ($flashMessage !== '') {
        if ($flashType === 'success') {
            $success = $flashMessage;
        } else {
            $message = $flashMessage;
        }
    }
}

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
    header('Location: ' . (function_exists('buildAuthUrlWithNext') ? buildAuthUrlWithNext('verify_email.php', $verificationNextTarget) : 'verify_email.php'));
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
                $maskedDestinationEmail = function_exists('maskEmailAddress') ? maskEmailAddress($pendingRegistration['email'] ?? '') : '';
                $verificationExpiresAt = $pendingRegistration['verification_expires_at'] ?? null;
            } else {
                $maskedDestinationEmail = function_exists('maskEmailAddress') ? maskEmailAddress($pendingRegistration['email'] ?? '') : '';
                $verificationExpiresAt = $pendingRegistration['verification_expires_at'] ?? null;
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

                $emailLookupStmt = $db->prepare("SELECT email FROM users WHERE id = ?");
                $emailLookupStmt->execute([$userId]);
                $userEmail = $emailLookupStmt->fetchColumn();
                if ($userEmail) {
                    $maskedDestinationEmail = function_exists('maskEmailAddress') ? maskEmailAddress((string) $userEmail) : '';
                }
            }
        }
    } catch (Exception $e) {
        error_log("Error checking user existence: " . $e->getMessage());
        $error = 'Database error. Please try again.';
    }
}

if ($db && !$pendingMode && $showVerificationForm && $userId) {
    try {
        $logStmt = $db->prepare("
            SELECT notes
            FROM user_activation_logs
            WHERE user_id = ? AND action = 'email_sent'
            ORDER BY created_at DESC
            LIMIT 1
        ");
        $logStmt->execute([$userId]);
        $notes = (string) ($logStmt->fetchColumn() ?: '');
        if ($notes !== '' && strpos($notes, '|') !== false) {
            $parts = explode('|', $notes, 2);
            $verificationExpiresAt = $parts[1] ?? $verificationExpiresAt;
        }
    } catch (Throwable $e) {
        error_log('Verification expiry lookup failed: ' . $e->getMessage());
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
                                'Email Verification - ' . $appBrandName,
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
                                    <p>Best regards,<br>' . htmlspecialchars($appTeamName, ENT_QUOTES, 'UTF-8') . '</p>
                                </div>
                            </div>
                        </body>
                        </html>',
                                EnvLoader::get('MAIL_FROM_ADDRESS', 'noreply@aamd.sa'),
                                EnvLoader::get('MAIL_FROM_NAME', $appBrandName)
                            );

                            if ($emailSent) {
                                $success = $success ?: 'Verification code sent to your email.';
                                $_SESSION['verification_auto_sent_for'] = (int) $userId;
                                $verificationExpiresAt = $expiryTime;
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

if ($_SERVER['REQUEST_METHOD'] === 'POST' && (($_POST['action'] ?? '') === 'start_over_registration')) {
    if (!isset($_POST['csrf_token']) || !isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $error = 'Security validation failed. Please refresh the page and try again.';
    } elseif (!$pendingMode || !$db || !$pendingRegistrationId) {
        header('Location: ' . $registerPageUrl);
        exit;
    } else {
        try {
            $db->beginTransaction();

            if (function_exists('releasePromotionRedemptionsForPendingRegistration')) {
                releasePromotionRedemptionsForPendingRegistration(
                    $db,
                    (int) $pendingRegistrationId,
                    'Pending registration restarted by student before verification.'
                );
            }

            $stmt = $db->prepare("DELETE FROM pending_registrations WHERE id = ?");
            $stmt->execute([(int) $pendingRegistrationId]);

            $db->commit();
            if (function_exists('clearPendingRegistrationSession')) {
                clearPendingRegistrationSession();
            } else {
                unset($_SESSION['pending_registration_id']);
            }
            header('Location: ' . $registerPageUrl);
            exit;
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            error_log('Restart registration failed: ' . $e->getMessage());
            $error = 'We could not restart your registration right now. Please try again.';
        }
    }
}

// Handle verification form submission
if (
    $_SERVER['REQUEST_METHOD'] === 'POST'
    && $showVerificationForm
    && !in_array(($_POST['action'] ?? 'verify_code'), ['resend_verification_code', 'start_over_registration'], true)
) {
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
                            if (function_exists('clearPendingRegistrationSession')) {
                                clearPendingRegistrationSession();
                            } else {
                                unset($_SESSION['pending_registration_id']);
                            }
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
                        if (function_exists('clearPendingRegistrationSession')) {
                            clearPendingRegistrationSession();
                        } else {
                            unset($_SESSION['pending_registration_id']);
                        }
                        $_SESSION['login_message'] = buildVerificationLifecycleMessage(
                            $adminApprovalRequired,
                            $statusIsActive,
                            $statusAdminApproved,
                            $subscriptionStatus,
                            true
                        );
                        $_SESSION['login_message_type'] = 'success';
                        header('Location: ' . $loginPageUrl);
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
                                        $_SESSION['login_message_type'] = 'success';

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
                                        header('Location: ' . $loginPageUrl);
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
                $resendAvailabilityMessage = 'Resend is temporarily unavailable because you reached the hourly limit.';
            }
        }

        if (isset($_SESSION['resend_requested']) && $_SESSION['resend_requested'] === true) {
            header('Location: ' . (function_exists('buildAuthUrlWithNext') ? buildAuthUrlWithNext('verify_email.php', $verificationNextTarget) : 'verify_email.php'));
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
                $subject = 'Verify Your Email - ' . $appBrandName;
                $body = "<p>Please use this verification code to continue your registration:</p>
                    <div style=\"font-size:24px;font-weight:700;letter-spacing:6px;background:#eef2ff;border-radius:10px;padding:12px 16px;display:inline-block;color:#1e40af;\">" . htmlspecialchars($verificationCode) . "</div>
                    <p>This code expires in 24 hours.</p>";
                $message = function_exists('buildEmailLayout')
                    ? buildEmailLayout('Verify Your Email', "Hello " . htmlspecialchars($pendingRegistration['first_name']) . "", $body, '', '', '#2563eb', 'Email verification code')
                    : $body;
                sendEmail($pendingRegistration['email'], $subject, $message);
            }

            $_SESSION['verification_flash'] = 'Verification code sent to your email.';
            $_SESSION['verification_flash_type'] = 'success';
            $verificationExpiresAt = $expiryTime;
            header('Location: ' . (function_exists('buildAuthUrlWithNext') ? buildAuthUrlWithNext('verify_email.php', $verificationNextTarget) : 'verify_email.php'));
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
                $resendAvailabilityMessage = 'Resend is temporarily unavailable because you reached the hourly limit.';
            }
        }

        // Prevent multiple resends in same session
        if (isset($_SESSION['resend_requested']) && $_SESSION['resend_requested'] === true) {
            // Resend already requested, redirect to prevent multiple requests
            header('Location: ' . (function_exists('buildAuthUrlWithNext') ? buildAuthUrlWithNext('verify_email.php', $verificationNextTarget) : 'verify_email.php'));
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
                                'Email Verification - ' . $appBrandName,
                                (function () use ($user, $verificationCode) {
                                    $body = "<p>Please verify your email address by entering the code below:</p>
                                    <div style=\"font-size:24px;font-weight:700;letter-spacing:6px;background:#eef2ff;border-radius:10px;padding:12px 16px;display:inline-block;color:#1e40af;\">" . htmlspecialchars($verificationCode) . "</div>
                                    <p>This code expires in 24 hours.</p>";
                                    return function_exists('buildEmailLayout')
                                        ? buildEmailLayout('Email Verification', "Hello " . htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) . "", $body, '', '', '#2563eb', 'Verification code')
                                        : $body;
                                })(),
                                EnvLoader::get('MAIL_FROM_ADDRESS', 'noreply@edu.com'),
                                $appBrandName
                            );

                            if ($emailSent) {
                                $success = 'New verification code sent to your email.';
                                $verificationExpiresAt = $expiryTime;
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
    <title><?php echo htmlspecialchars(getAppPageTitle('Email Verification'), ENT_QUOTES); ?></title>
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
    <link rel="stylesheet" href="../assets/css/auth-surfaces.css">
    <script src="../assets/js/theme-core.js"></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background:
                radial-gradient(1100px 520px at 12% -10%, rgba(16, 185, 129, 0.18), transparent 58%),
                radial-gradient(900px 420px at 88% 115%, rgba(59, 130, 246, 0.14), transparent 58%),
                linear-gradient(135deg, #f7faf7 0%, #edf5f0 46%, #eef4fb 100%);
        }

        [data-theme="dark"] body {
            background:
                radial-gradient(950px 480px at 12% -10%, rgba(16, 185, 129, 0.16), transparent 58%),
                radial-gradient(850px 420px at 88% 115%, rgba(59, 130, 246, 0.14), transparent 58%),
                linear-gradient(135deg, #07111e 0%, #0f172a 46%, #13233c 100%);
        }

        .verification-card {
            backdrop-filter: blur(14px);
            background: rgba(255, 255, 255, 0.9);
            border: 1px solid rgba(148, 163, 184, 0.18);
            box-shadow: 0 28px 70px rgba(15, 23, 42, 0.12);
            transition: background-color 0.3s ease, border-color 0.3s ease;
        }

        [data-theme="dark"] .verification-card {
            background: rgba(15, 23, 42, 0.84);
            border: 1px solid rgba(71, 85, 105, 0.38);
            box-shadow: 0 30px 70px rgba(2, 6, 23, 0.45);
        }

        .auth-kicker {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.45rem 0.8rem;
            border-radius: 999px;
            background: rgba(15, 118, 110, 0.08);
            color: #0f766e;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }

        [data-theme="dark"] .auth-kicker {
            background: rgba(16, 185, 129, 0.12);
            color: #6ee7b7;
        }

        .auth-notice {
            border-radius: 1rem;
            padding: 1rem 1rem 1rem 1.1rem;
            margin-bottom: 1rem;
            border: 1px solid transparent;
        }

        .auth-notice.info {
            background: rgba(59, 130, 246, 0.08);
            color: #1d4ed8;
            border-color: rgba(59, 130, 246, 0.14);
        }

        .auth-notice.success {
            background: rgba(16, 185, 129, 0.1);
            color: #047857;
            border-color: rgba(16, 185, 129, 0.18);
        }

        .auth-notice.error {
            background: rgba(239, 68, 68, 0.08);
            color: #b91c1c;
            border-color: rgba(239, 68, 68, 0.14);
        }

        [data-theme="dark"] .auth-notice.info {
            background: rgba(59, 130, 246, 0.12);
            color: #bfdbfe;
            border-color: rgba(59, 130, 246, 0.22);
        }

        [data-theme="dark"] .auth-notice.success {
            background: rgba(16, 185, 129, 0.14);
            color: #a7f3d0;
            border-color: rgba(16, 185, 129, 0.24);
        }

        [data-theme="dark"] .auth-notice.error {
            background: rgba(239, 68, 68, 0.14);
            color: #fecaca;
            border-color: rgba(239, 68, 68, 0.24);
        }

        .destination-chip {
            border-radius: 1rem;
            border: 1px solid rgba(59, 130, 246, 0.18);
            background: rgba(59, 130, 246, 0.08);
            padding: 0.9rem 1rem;
        }

        [data-theme="dark"] .destination-chip {
            border-color: rgba(59, 130, 246, 0.24);
            background: rgba(59, 130, 246, 0.12);
        }

        .field-input:focus {
            box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.12);
            border-color: rgba(5, 150, 105, 0.6);
        }
    </style>
</head>

<body
    class="min-h-screen flex items-center justify-center p-4 transition-colors duration-300 dark:bg-slate-900 dark:text-slate-100">
    <!-- Theme Toggle -->
    <div class="absolute top-4 right-4 z-50">
        <button id="theme-toggle"
            class="auth-theme-toggle p-3 rounded-full shadow-lg text-gray-800 dark:text-gray-200 hover:scale-105 transition-transform">
            <i class="fas fa-sun hidden dark:block text-amber-500 text-lg"></i>
            <i class="fas fa-moon block dark:hidden text-slate-600 text-lg"></i>
        </button>
    </div>
    <div class="w-full max-w-md flex flex-col gap-4">
        <div data-announcement-slot="auth_banner" data-announcement-limit="2"></div>
        <div class="verification-card rounded-2xl shadow-xl w-full max-w-md p-8">
        <div class="text-center mb-8">
            <div class="auth-kicker mx-auto mb-4">
                <i class="fas fa-envelope-circle-check"></i>
                <span>Email verification</span>
            </div>
            <div class="mx-auto bg-emerald-100 text-emerald-700 w-16 h-16 rounded-full flex items-center justify-center mb-4 dark:bg-emerald-500/10 dark:text-emerald-200">
                <i class="fas fa-envelope-open-text text-2xl"></i>
            </div>
            <h1 class="text-3xl font-bold text-gray-800 dark:text-white">Email Verification</h1>
            <p class="text-gray-600 dark:text-gray-400 mt-2">Enter the 6-digit code we sent so we can safely activate your account.</p>
        </div>

        <?php if ($error): ?>
            <div class="auth-notice error flex items-center">
                <i class="fas fa-exclamation-circle mr-2"></i>
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="auth-notice success flex items-center">
                <i class="fas fa-check-circle mr-2"></i>
                <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>

        <?php if ($message): ?>
            <div class="auth-notice info flex items-center">
                <i class="fas fa-info-circle mr-2"></i>
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <?php if ($showVerificationForm): ?>
            <?php if ($maskedDestinationEmail !== ''): ?>
                <div class="destination-chip mb-6 text-sm text-blue-800 dark:text-blue-100">
                    <div class="font-semibold mb-1">Code destination</div>
                    <div>We sent the latest code to <span class="font-semibold"><?php echo htmlspecialchars($maskedDestinationEmail); ?></span>.</div>
                    <?php if ($verificationExpiresAt): ?>
                        <div class="mt-2 text-xs opacity-80">
                            Current code expires at <?php echo htmlspecialchars(date('M j, Y g:i A', strtotime((string) $verificationExpiresAt))); ?>.
                        </div>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <form method="POST" autocomplete="off">
                <input type="hidden" name="action" value="verify_code">
                <input type="hidden" name="next" value="<?php echo htmlspecialchars($verificationNextTarget ?? '', ENT_QUOTES, 'UTF-8'); ?>">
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
                            class="field-input w-full pl-10 pr-3 py-3 border border-gray-300 dark:border-slate-600 rounded-lg outline-none transition bg-white dark:bg-slate-700 dark:text-white dark:placeholder-gray-400"
                            placeholder="Enter 6-digit code" maxlength="6" pattern="[0-9]{6}" inputmode="numeric" required>
                    </div>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Check your inbox for the current verification code and enter it exactly as shown.</p>
                </div>

                <button type="submit"
                    class="auth-primary-btn w-full font-semibold py-3 px-4 rounded-lg transition duration-300 flex items-center justify-center">
                    <i class="fas fa-check mr-2"></i>
                    Verify Email
                </button>
            </form>

            <div class="mt-6 text-center">
                <form method="POST" class="inline-flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
                    <input type="hidden" name="action" value="resend_verification_code">
                    <input type="hidden" name="next" value="<?php echo htmlspecialchars($verificationNextTarget ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                    <input type="hidden" name="csrf_token"
                        value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                    <span>Didn't receive the code?</span>
                    <button type="submit"
                        class="text-emerald-700 dark:text-emerald-300 hover:text-emerald-800 dark:hover:text-emerald-200 font-medium">
                        Resend Code
                    </button>
                </form>
                <p class="mt-2 text-xs text-gray-500 dark:text-gray-400"><?php echo htmlspecialchars($resendAvailabilityMessage); ?></p>
                <p class="mt-2 text-xs text-gray-500 dark:text-gray-400"><?php echo htmlspecialchars($resendHint); ?></p>
                <?php if ($pendingMode): ?>
                    <form method="POST" class="mt-4">
                        <input type="hidden" name="action" value="start_over_registration">
                        <input type="hidden" name="next" value="<?php echo htmlspecialchars($verificationNextTarget ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                        <button type="submit" class="text-sm text-amber-700 dark:text-amber-300 hover:text-amber-800 dark:hover:text-amber-200 font-medium">
                            Wrong email or need to start over?
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if (!$showVerificationForm && $pendingMode): ?>
            <div class="mt-4 text-center">
                <a href="<?php echo htmlspecialchars($registerPageUrl); ?>"
                    class="inline-flex items-center rounded-xl bg-amber-500 px-4 py-2 font-semibold text-white shadow-sm transition hover:bg-amber-600">
                    <i class="fas fa-rotate-left mr-2"></i>
                    Start Over
                </a>
            </div>
        <?php endif; ?>

        <div class="mt-6 text-center space-y-3">
            <p class="text-sm text-gray-600 dark:text-gray-400">
                <a href="<?php echo htmlspecialchars($loginPageUrl); ?>"
                    class="text-emerald-700 dark:text-emerald-300 hover:text-emerald-800 dark:hover:text-emerald-200 font-medium">
                    <i class="fas fa-sign-in-alt mr-1"></i>Back to Login
                </a>
            </p>
            <div class="pt-2">
                <a href="../index.php"
                    class="auth-secondary-btn inline-flex items-center px-6 py-3 font-semibold rounded-lg transition duration-300 shadow-lg hover:shadow-xl transform hover:scale-105">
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
