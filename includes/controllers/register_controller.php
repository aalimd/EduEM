<?php
// includes/controllers/register_controller.php

// Ensure dependencies are loaded - assuming this file is included by auth/register.php which handles loading
// But for robustness, we might want to check
if (!defined('ROOT_DIR')) {
    // Basic definition if not already defined (though auth/register.php defines logic)
    // Actually, register.php relies on relative paths. 
}

// Initialize variables
$error = '';
$success = '';
$allowRegistration = true;
$csrfToken = '';
$plans = [];
$hasPaymentMethods = false;
$subscriptionSystemEnabled = false;

// 1. Load Settings and Configuration
try {
    if (function_exists('getSystemSetting')) {
        $allowRegistration = getSystemSetting('allow_registration', '1') === '1';
    } else {
        error_log("RegisterController: getSystemSetting not available");
    }
} catch (Exception $e) {
    error_log("RegisterController: Error getting settings: " . $e->getMessage());
}

// 2. CSRF Token Generation
try {
    if (function_exists('generateCSRFToken')) {
        if (!isset($_SESSION['csrf_token']) || empty($_SESSION['csrf_token'])) {
            generateCSRFToken();
        }
        $csrfToken = $_SESSION['csrf_token'] ?? '';
    } else {
        // Fallback
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        $csrfToken = $_SESSION['csrf_token'];
    }
} catch (Exception $e) {
    error_log("RegisterController: CSRF error: " . $e->getMessage());
    $csrfToken = $_SESSION['csrf_token'] ?? '';
}

// 3. Check Login Status
if (class_exists('SessionManager') && SessionManager::isLoggedIn()) {
    $role = $_SESSION['role'] ?? '';
    $redirects = [
        'admin' => '../admin/dashboard.php',
        'instructor' => '../instructor/dashboard.php',
        'supervisor' => '../supervisor/dashboard.php',
        'mentor' => '../mentor/dashboard.php',
        'student' => '../student/dashboard.php',
    ];
    header('Location: ' . ($redirects[$role] ?? '../student/dashboard.php'));
    exit;
}

// 4. Subscription System Logic
$subscriptionSystemEnabled = function_exists('isSubscriptionSystemEnabled') ? isSubscriptionSystemEnabled() : false;
if ($subscriptionSystemEnabled) {
    $plans = function_exists('getSubscriptionPlans') ? getSubscriptionPlans() : [];
    $hasPaymentMethods = function_exists('hasActivePaymentMethods') ? hasActivePaymentMethods() : false;
}

// 5. Handle POST Request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$allowRegistration) {
        $error = 'New user registration is currently disabled.';
    } else {
        // Validate CSRF
        if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
            $error = 'Security validation failed. Please try again.';
        } else {
            processRegistration();
        }
    }
}

function processRegistration()
{
    global $error, $success, $subscriptionSystemEnabled, $plans, $hasPaymentMethods;

    if (!function_exists('getClientIP') || !function_exists('hashPassword')) {
        require_once __DIR__ . '/../security.php';
    }

    // Rate Limiting
    $clientIP = function_exists('getClientIP') ? getClientIP() : ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
    $rateKey = 'register_' . md5($clientIP);
    if (function_exists('checkRateLimit') && !checkRateLimit($rateKey, 5, 600)) {
        $error = 'Too many registration attempts. Please try again in 10 minutes.';
        return;
    }

    // Input Sanitization
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $firstName = trim($_POST['first_name'] ?? '');
    $lastName = trim($_POST['last_name'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';
    $subscriptionPlan = (int) ($_POST['subscription_plan'] ?? 0);
    $selectedPlan = null;
    $hasPlans = $subscriptionSystemEnabled && is_array($plans) && count($plans) > 0;

    // Validation
    if (empty($username) || empty($email) || empty($firstName) || empty($lastName) || empty($password) || empty($confirmPassword)) {
        $error = 'All fields are required.';
        return;
    }
    if (strlen($username) < 3) {
        $error = 'Username must be at least 3 characters long.';
        return;
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
        return;
    }
    if (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters long.';
        return;
    }
    if (!preg_match('/[A-Z]/', $password) || !preg_match('/[a-z]/', $password) || !preg_match('/[0-9]/', $password)) {
        $error = 'Password must contain at least one uppercase letter, one lowercase letter, and one number.';
        return;
    }
    if ($password !== $confirmPassword) {
        $error = 'Passwords do not match.';
        return;
    }
    if ($subscriptionSystemEnabled && $hasPlans) {
        if ($subscriptionPlan <= 0) {
            $error = 'Please select a subscription plan.';
            return;
        }
        foreach ($plans as $plan) {
            if ((int) ($plan['id'] ?? 0) === $subscriptionPlan) {
                $selectedPlan = $plan;
                break;
            }
        }
        if (!$selectedPlan) {
            $error = 'Invalid subscription plan selected.';
            return;
        }
        $planPrice = (float) ($selectedPlan['price'] ?? 0);
        if ($planPrice > 0 && !$hasPaymentMethods) {
            $error = 'Payment methods are currently unavailable. Please select a free plan or try again later.';
            return;
        }
    }

    try {
        $db = getDB();
        if (!$db)
            throw new Exception('Database unavailable');

        $db->exec("DELETE FROM pending_registrations WHERE verification_expires_at < NOW()");

        $stmt = $db->prepare("SELECT id FROM users WHERE username = ? OR email = ? LIMIT 1");
        $stmt->execute([$username, $email]);
        if ($stmt->fetch()) {
            $error = 'Username or email already exists.';
            return;
        }

        $stmt = $db->prepare("SELECT id FROM pending_registrations WHERE username = ? OR email = ? LIMIT 1");
        $stmt->execute([$username, $email]);
        if ($stmt->fetch()) {
            $error = 'A pending verification already exists for this email or username.';
            return;
        }

        $hashedPassword = function_exists('hashPassword')
            ? hashPassword($password)
            : password_hash($password, PASSWORD_DEFAULT);

        $planId = $subscriptionSystemEnabled && $hasPlans ? (int) ($selectedPlan['id'] ?? 0) : null;
        if (createPendingRegistration($db, $username, $email, $hashedPassword, $firstName, $lastName, $planId)) {
            $_SESSION['pending_registration_email'] = $email;
            header('Location: verify_email.php');
            exit;
        }
        $error = 'Failed to start verification. Please try again.';

    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            $error = 'Username or email already exists.';
        } else {
            error_log("Registration DB Error: " . $e->getMessage());
            $error = 'System error. Please try again later.';
        }
    } catch (Exception $e) {
        error_log("Registration Error: " . $e->getMessage());
        $error = 'System error. Please try again later.';
    }
}

function determineUserStatus()
{
    $autoActivate = getSystemSetting('auto_activation_enabled', '0') === '1';
    $verifyEmail = getSystemSetting('email_verification_required', '1') === '1';
    $adminApproval = getSystemSetting('admin_activation_enabled', '1') === '1';

    $status = [
        'is_active' => 0,
        'admin_approved' => 0,
        'email_verified' => 0,
        'subscription_status' => 'active' // Default for simple reg
    ];

    if ($autoActivate) {
        $status['is_active'] = 1;
        $status['admin_approved'] = 1;
        $status['email_verified'] = 1;
    } else {
        $status['email_verified'] = ($verifyEmail) ? 0 : 1;
        $status['admin_approved'] = ($adminApproval) ? 0 : 1;

        if ($status['email_verified'] && $status['admin_approved']) {
            $status['is_active'] = 1;
        }
    }
    return $status;
}

function handlePostRegistration($userId, $email, $firstName, $username, $status, $planName = 'Basic Access')
{
    global $success, $error;

    // 1. If Active -> Welcome
    if ($status['is_active']) {
        $success = 'Registration successful! Account activated.';
        sendCustomWelcomeEmail($email, $firstName, $username, $planName);
        $_SESSION['login_message'] = $success;
        header('Location: login.php');
        exit;
    }
    // 2. If Not Verified -> Verify Email
    elseif (!$status['email_verified']) {
        $_SESSION['verification_user_id'] = $userId;
        header('Location: verify_email.php');
        exit;
    }
    // 3. If Pending Approval -> Notify
    elseif (!$status['admin_approved']) {
        $success = 'Registration received. Pending administrator approval.';
        sendPendingEmail($email, $firstName, $username, $planName);
    }
}

function createPendingRegistration($db, $username, $email, $passwordHash, $firstName, $lastName, $planId)
{
    $verificationCode = str_pad(random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
    $expiryTime = date('Y-m-d H:i:s', strtotime('+24 hours'));

    $stmt = $db->prepare("INSERT INTO pending_registrations (username, email, password_hash, first_name, last_name, plan_id, verification_code, verification_expires_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $ok = $stmt->execute([
        $username,
        $email,
        $passwordHash,
        $firstName,
        $lastName,
        $planId,
        $verificationCode,
        $expiryTime
    ]);

    if (!$ok) {
        return false;
    }

    $_SESSION['pending_registration_id'] = (int) $db->lastInsertId();

    if (function_exists('sendEmail')) {
        $subject = 'Verify Your Email - Edu EM Platform';
        $body = "<p>Please use this verification code to continue your registration:</p>
            <div style=\"font-size:24px;font-weight:700;letter-spacing:6px;background:#eef2ff;border-radius:10px;padding:12px 16px;display:inline-block;color:#1e40af;\">" . htmlspecialchars($verificationCode) . "</div>
            <p>This code expires in 24 hours.</p>";
        $message = function_exists('buildEmailLayout')
            ? buildEmailLayout('Verify Your Email', "Hello " . htmlspecialchars($firstName) . "", $body, '', '', '#2563eb', 'Email verification code')
            : $body;
        sendEmail($email, $subject, $message);
    }

    return true;
}

function sendCustomWelcomeEmail($email, $firstName, $username, $planName)
{
    if (!function_exists('sendEmail'))
        return;
    $subject = 'Welcome to Edu EM Platform - Account Activated';
    $body = "<p>Your account is now active.</p>
        <p><strong>Username:</strong> " . htmlspecialchars($username, ENT_QUOTES, 'UTF-8') . "</p>";
    if (!empty($planName)) {
        $body .= "<p><strong>Plan:</strong> " . htmlspecialchars($planName, ENT_QUOTES, 'UTF-8') . "</p>";
    }
    $loginUrl = EnvLoader::get('APP_URL', 'http://localhost/Edu') . "/auth/login.php";
    $message = function_exists('buildEmailLayout')
        ? buildEmailLayout('Account Activated', "Hello {$firstName}", $body, 'Login', $loginUrl, '#16a34a', 'Your account is active')
        : nl2br(strip_tags($body));
    sendEmail($email, $subject, $message);
}

function sendPendingEmail($email, $firstName, $username, $planName)
{
    if (!function_exists('sendEmail'))
        return;
    $subject = 'Registration Received - Pending Approval';
    $body = "<p>Your account is pending administrator approval.</p>
        <p><strong>Username:</strong> " . htmlspecialchars($username, ENT_QUOTES, 'UTF-8') . "</p>";
    if (!empty($planName)) {
        $body .= "<p><strong>Plan:</strong> " . htmlspecialchars($planName, ENT_QUOTES, 'UTF-8') . "</p>";
    }
    $message = function_exists('buildEmailLayout')
        ? buildEmailLayout('Registration Received', "Hello {$firstName}", $body, '', '', '#2563eb', 'Registration received')
        : nl2br(strip_tags($body));
    sendEmail($email, $subject, $message);
}
?>
