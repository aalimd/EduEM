<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * My Profile - Modern Premium Redesign
 * View/Edit mode with secure data display
 */

require_once __DIR__ . '/../bootstrap.php';
require_once __DIR__ . '/../includes/two_factor.php';

$pageTitle = 'My Profile';

$user = getCurrentUser();
if (!$user || ($user['role'] !== 'student' && $user['role'] !== 'admin')) {
    $redirects = [
        'admin' => '../admin/dashboard.php',
        'instructor' => '../instructor/dashboard.php',
        'supervisor' => '../supervisor/dashboard.php',
        'mentor' => '../mentor/dashboard.php'
    ];
    $target = $redirects[$user['role'] ?? 'mentor'] ?? '../mentor/dashboard.php';
    header('Location: ' . $target);
    exit;
}
requireFullActivation();

$db = getDB();
$success = '';
$error = '';
$editMode = isset($_GET['edit']) && $_GET['edit'] === '1';
$passwordMode = isset($_GET['password']) && $_GET['password'] === '1';

// Get full user info with enrollment stats
$userCreatedAt = null; // Store separately to avoid losing it
$canChangeEmail = 1; // Default to allowed
$canChangePassword = 1; // Default to allowed
$twoFactorEnabled = false;
$canChangeTwoFactor = true;
$totpStatus = ['enabled' => false, 'pending' => false, 'confirmed_at' => null, 'backup_codes_remaining' => 0];
$totpSetup = null;
$totpNewBackupCodes = null;
try {
    $stmt = $db->prepare("SELECT id, username, email, first_name, last_name, role, created_at, can_change_email, can_change_password, two_factor_enabled FROM users WHERE id = ?");
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch(); // Original line was causing overwrite with false

    // SAFEGUARD: Only overwrite if fetch succeeded
    // This prevents wiping out session data if DB query fails
    if ($user) {
        // Store created_at separately so it's never lost
        $userCreatedAt = $user['created_at'];
        // Store lock settings
        $canChangeEmail = $user['can_change_email'] ?? 1;
        $canChangePassword = $user['can_change_password'] ?? 1;
        $twoFactorEnabled = (int) ($user['two_factor_enabled'] ?? 0) === 1;
        $canChangeTwoFactor = TwoFactorAuth::canUserChangePreference($db, (int) $_SESSION['user_id']);
        $totpStatus = TwoFactorAuth::getTotpStatus($db, (int) $_SESSION['user_id']);
        $totpSetup = $_SESSION['totp_setup_data'] ?? null;
        // Auto-repair session if email is missing (fix for empty email display)
        if (!isset($_SESSION['email']) && !empty($user['email'])) {
            $_SESSION['email'] = $user['email'];
        }
    } else {
        // Fetch failed (false), so restore $user from session
        $user = getCurrentUser();
        // Try to get created_at directly if session fallback
        $stmt = $db->prepare("SELECT created_at FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        $dateResult = $stmt->fetch();
        if ($dateResult) {
            $userCreatedAt = $dateResult['created_at'];
        }
        error_log("Profile Page: DB Fetch returned false for ID " . $_SESSION['user_id'] . ". Falling back to session data.");
    }

    // Get enrollment stats
    $stmt = $db->prepare("
        SELECT 
            COUNT(DISTINCT e.id) as total_enrolled,
            COUNT(DISTINCT CASE WHEN e.completion_status = 'completed' THEN e.id END) as completed,
            COUNT(DISTINCT ci.id) as certificates
        FROM enrollments e
        LEFT JOIN certificates_issued ci ON e.student_id = ci.user_id AND e.course_id = ci.course_id
        WHERE e.student_id = ?
    ");
    $stmt->execute([$_SESSION['user_id']]);
    $stats = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];

} catch (PDOException $e) {
    $error = "Error loading profile information.";
}

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
        $error = 'Invalid request. Please try again.';
    } elseif (isset($_POST['action'])) {
        try {
            switch ($_POST['action']) {
                case 'update_profile':
                    $first_name = trim($_POST['first_name']);
                    $last_name = trim($_POST['last_name']);
                    $email = trim($_POST['email']);

                    // Check if email change is allowed
                    if ($email !== ($user['email'] ?? '') && !$canChangeEmail) {
                        throw new Exception('You are not allowed to change your email. Contact administrator.');
                    }

                    if (!empty($first_name) && !empty($last_name) && !empty($email)) {
                        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                            $stmt = $db->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
                            $stmt->execute([$email, $_SESSION['user_id']]);
                            if (!$stmt->fetch()) {
                                // Check if email changed and verification is required
                                $emailChanged = ($email !== ($user['email'] ?? ''));
                                $verificationRequired = getSystemSetting('email_verification_required', '1') === '1';

                                if ($emailChanged && $verificationRequired) {
                                    $stmt = $db->prepare("UPDATE users SET first_name = ?, last_name = ?, email = ?, email_verified = 0, is_active = 0 WHERE id = ?");
                                    $stmt->execute([$first_name, $last_name, $email, $_SESSION['user_id']]);

                                    // Update session
                                    $_SESSION['first_name'] = $first_name;
                                    $_SESSION['last_name'] = $last_name;
                                    $_SESSION['email'] = $email;
                                    $_SESSION['email_verified'] = 0;

                                    // Force verification
                                    $_SESSION['verification_user_id'] = $_SESSION['user_id'];
                                    $_SESSION['login_message'] = 'Email changed. Please verify your new email address.';
                                    header('Location: ../auth/verify_email.php');
                                    exit;
                                } else {
                                    $stmt = $db->prepare("UPDATE users SET first_name = ?, last_name = ?, email = ? WHERE id = ?");
                                    $stmt->execute([$first_name, $last_name, $email, $_SESSION['user_id']]);
                                    $success = "Profile updated successfully!";
                                    $_SESSION['first_name'] = $first_name;
                                    $_SESSION['last_name'] = $last_name;
                                }

                                $stmt = $db->prepare("SELECT id, username, email, first_name, last_name, role, created_at FROM users WHERE id = ?");
                                $stmt->execute([$_SESSION['user_id']]);
                                $fetchedUser = $stmt->fetch();
                                if ($fetchedUser) {
                                    $user = $fetchedUser;
                                    // Auto-repair session if email is missing
                                    if (!isset($_SESSION['email']) && !empty($user['email'])) {
                                        $_SESSION['email'] = $user['email'];
                                    }
                                } else {
                                    // Log failure for debugging
                                    error_log("Profile DB Fetch Failed for User ID: " . $_SESSION['user_id']);
                                    if (EnvLoader::isDebug()) {
                                        // In debug mode, show why
                                        $err = $stmt->errorInfo();
                                        error_log("DB Error: " . print_r($err, true));
                                    }
                                }
                                $editMode = false; // Return to view mode after success
                            } else {
                                $error = "Email is already used by another user.";
                                $editMode = true;
                            }
                        } else {
                            $error = "Please enter a valid email address.";
                            $editMode = true;
                        }
                    } else {
                        $error = "All fields are required.";
                        $editMode = true;
                    }
                    break;

                case 'change_password':
                    // Check if password change is allowed
                    if (!$canChangePassword) {
                        throw new Exception('You are not allowed to change your password. Contact administrator.');
                    }

                    $current_password = $_POST['current_password'];
                    $new_password = $_POST['new_password'];
                    $confirm_password = $_POST['confirm_password'];

                    if (!empty($current_password) && !empty($new_password) && !empty($confirm_password)) {
                        if (validatePassword($new_password)) {
                            if ($new_password === $confirm_password) {
                                $stmt = $db->prepare("SELECT password FROM users WHERE id = ?");
                                $stmt->execute([$_SESSION['user_id']]);
                                $user_data = $stmt->fetch();

                                if ($user_data && function_exists('verifyPassword') && verifyPassword($current_password, (string) $user_data['password'])) {
                                    $hashedPassword = function_exists('hashPassword')
                                        ? hashPassword($new_password)
                                        : password_hash($new_password, PASSWORD_DEFAULT);
                                    $stmt = $db->prepare("UPDATE users SET password = ? WHERE id = ?");
                                    $stmt->execute([$hashedPassword, $_SESSION['user_id']]);
                                    $success = "Password changed successfully!";
                                    $passwordMode = false;
                                } else {
                                    $error = "Current password is incorrect.";
                                    $passwordMode = true;
                                }
                            } else {
                                $error = "New passwords do not match.";
                                $passwordMode = true;
                            }
                        } else {
                            $error = "New password must be at least 8 characters and include uppercase, lowercase, and a number.";
                            $passwordMode = true;
                        }
                    } else {
                        $error = "All password fields are required.";
                        $passwordMode = true;
                    }
                    break;

                case 'toggle_2fa':
                    if (!$canChangeTwoFactor) {
                        $error = 'Two-Factor Authentication changes are locked by administrator.';
                    } else {
                        $enable = isset($_POST['two_factor_enabled']) && $_POST['two_factor_enabled'] === '1';
                        if (TwoFactorAuth::setEnabled($db, $_SESSION['user_id'], $enable)) {
                            $twoFactorEnabled = $enable;
                            $success = $enable ? 'Two-Factor Authentication has been enabled.' : 'Two-Factor Authentication has been disabled.';
                        } else {
                            $error = 'Failed to update Two-Factor Authentication setting.';
                        }
                    }
                    break;

                case 'begin_totp_setup':
                    require_once __DIR__ . '/../includes/qr_svg.php';
                    $currentUser = getCurrentUser();
                    $label = $currentUser['email'] ?? $currentUser['username'] ?? 'user';
                    $setupData = TwoFactorAuth::beginTotpSetup($db, $_SESSION['user_id'], $label);
                    if ($setupData) {
                        $_SESSION['totp_setup_data'] = $setupData;
                        $totpSetup = $setupData;
                    } else {
                        $error = 'Failed to start authenticator setup.';
                    }
                    break;

                case 'confirm_totp_setup':
                    $code = trim($_POST['totp_code'] ?? '');
                    if (!preg_match('/^[0-9]{6}$/', $code)) {
                        $error = 'Please enter a valid 6-digit code from your authenticator app.';
                    } else {
                        $result = TwoFactorAuth::confirmTotpSetup($db, $_SESSION['user_id'], $code);
                        if ($result['success']) {
                            unset($_SESSION['totp_setup_data']);
                            $success = 'Authenticator app has been set up successfully!';
                            $totpStatus = TwoFactorAuth::getTotpStatus($db, (int) $_SESSION['user_id']);
                            $totpNewBackupCodes = $_SESSION['totp_new_backup_codes'] = TwoFactorAuth::generateBackupCodes($db, $_SESSION['user_id']);
                        } else {
                            $error = $result['error'];
                        }
                    }
                    break;

                case 'regenerate_backup_codes':
                    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
                        $error = 'Security check failed. Please try again.';
                    } else {
                        $totpNewBackupCodes = $_SESSION['totp_new_backup_codes'] = TwoFactorAuth::generateBackupCodes($db, $_SESSION['user_id']);
                        $success = 'New backup codes generated. Your previous codes no longer work.';
                        $totpStatus = TwoFactorAuth::getTotpStatus($db, (int) $_SESSION['user_id']);
                    }
                    break;

                case 'disable_totp':
                    if (TwoFactorAuth::disableTotp($db, $_SESSION['user_id'])) {
                        unset($_SESSION['totp_setup_data']);
                        $success = 'Authenticator app has been disabled.';
                        $totpStatus = TwoFactorAuth::getTotpStatus($db, (int) $_SESSION['user_id']);
                    } else {
                        $error = 'Failed to disable authenticator.';
                    }
                    break;

                case 'cancel_totp_setup':
                    TwoFactorAuth::disableTotp($db, $_SESSION['user_id']);
                    unset($_SESSION['totp_setup_data']);
                    $totpStatus = ['enabled' => false, 'pending' => false, 'confirmed_at' => null];
                    break;
            }
        } catch (PDOException $e) {
            $error = "Error updating profile.";
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>

<style>
    /* Profile Page Styles */
    .profile-container {
        max-width: 900px;
        margin: 0 auto;
        padding: 1.5rem;
    }

    /* Page Header */
    .page-header {
        background: linear-gradient(135deg, #3B82F6 0%, #1D4ED8 50%, #1E40AF 100%);
        border-radius: 1.5rem;
        padding: 2rem;
        color: white;
        margin-bottom: 2rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(59, 130, 246, 0.3);
    }

    .page-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.15) 0%, transparent 70%);
        animation: float 8s infinite ease-in-out;
    }

    @keyframes float {

        0%,
        100% {
            transform: translateY(0);
        }

        50% {
            transform: translateY(-20px);
        }
    }

    /* Profile Avatar */
    .profile-avatar {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        font-weight: 700;
        border: 4px solid rgba(255, 255, 255, 0.3);
        backdrop-filter: blur(10px);
    }

    /* Profile Stats */
    .profile-stats {
        display: flex;
        gap: 2rem;
        margin-top: 1.5rem;
        flex-wrap: wrap;
    }

    .profile-stat {
        text-align: center;
    }

    .profile-stat-value {
        font-size: 1.5rem;
        font-weight: 700;
    }

    .profile-stat-label {
        font-size: 0.75rem;
        opacity: 0.8;
        text-transform: uppercase;
    }

    /* Info Card */
    .info-card {
        background: white;
        border-radius: 1.25rem;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        overflow: hidden;
        margin-bottom: 1.5rem;
        margin-top: 0.5rem;
        /* Breathing room from banner */
    }

    .info-card:first-of-type {
        margin-top: 2rem;
        /* Extra spacing for first card after alerts */
    }

    .info-card-header {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid #E5E7EB;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .info-card-title {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        font-size: 1.125rem;
        font-weight: 600;
        color: #1F2937;
        margin: 0;
    }

    .info-card-title i {
        font-size: 1.25rem;
        color: #3B82F6;
    }

    .info-card-body {
        padding: 1.5rem;
    }

    /* Info Row - View Mode */
    .info-row {
        display: flex;
        padding: 1rem 0;
        border-bottom: 1px solid #F3F4F6;
    }

    .info-row:last-child {
        border-bottom: none;
    }

    .info-label {
        width: 140px;
        flex-shrink: 0;
        font-size: 0.875rem;
        font-weight: 600;
        color: #6B7280;
    }

    .info-value {
        flex: 1;
        font-size: 0.95rem;
        color: #1F2937;
        word-break: break-word;
    }

    /* Buttons */
    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.625rem 1.25rem;
        border-radius: 0.75rem;
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        border: none;
        gap: 0.5rem;
    }

    .btn-edit {
        background: #F3F4F6;
        color: #374151;
    }

    .btn-edit:hover {
        background: #E5E7EB;
        color: #1F2937;
    }

    .btn-primary {
        background: linear-gradient(135deg, #3B82F6, #1D4ED8);
        color: white;
        box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(59, 130, 246, 0.4);
    }

    .btn-secondary {
        background: white;
        color: #374151;
        border: 2px solid #E5E7EB;
    }

    .btn-secondary:hover {
        background: #F9FAFB;
        border-color: #D1D5DB;
    }

    .btn-password {
        background: linear-gradient(135deg, #F59E0B, #D97706);
        color: white;
        box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
    }

    .btn-password:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(245, 158, 11, 0.4);
    }

    /* Form Elements */
    .form-group {
        margin-bottom: 1.25rem;
    }

    .form-label {
        display: block;
        font-size: 0.875rem;
        font-weight: 600;
        color: #374151;
        margin-bottom: 0.5rem;
    }

    .form-input {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 2px solid #E5E7EB;
        border-radius: 0.75rem;
        font-size: 0.875rem;
        transition: all 0.2s ease;
        background: white;
    }

    .form-input:focus {
        outline: none;
        border-color: #3B82F6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .form-input:disabled {
        background: #F3F4F6;
        color: #6B7280;
        cursor: not-allowed;
    }

    .form-hint {
        font-size: 0.75rem;
        color: #6B7280;
        margin-top: 0.375rem;
    }

    .form-actions {
        display: flex;
        gap: 0.75rem;
        margin-top: 1.5rem;
    }

    /* Alert Messages */
    .alert {
        padding: 1rem 1.25rem;
        border-radius: 0.75rem;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .alert-success {
        background: #D1FAE5;
        color: #065F46;
        border: 1px solid #10B981;
    }

    .alert-error {
        background: #FEE2E2;
        color: #991B1B;
        border: 1px solid #EF4444;
    }

    /* Security Section */
    .security-section {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1rem 0;
    }

    .security-info {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .security-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: linear-gradient(135deg, #F59E0B, #D97706);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.25rem;
    }

    .security-text h4 {
        font-size: 0.95rem;
        font-weight: 600;
        color: #1F2937;
        margin: 0 0 0.25rem 0;
    }

    .security-text p {
        font-size: 0.8rem;
        color: #6B7280;
        margin: 0;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .page-header {
            padding: 1.5rem;
        }

        .profile-avatar {
            width: 80px;
            height: 80px;
            font-size: 2rem;
        }

        .profile-stats {
            gap: 1.5rem;
        }

        .profile-stat-value {
            font-size: 1.25rem;
        }

        .info-row {
            flex-direction: column;
            gap: 0.25rem;
        }

        .info-label {
            width: 100%;
        }

        .form-actions {
            flex-direction: column;
        }

        .security-section {
            flex-direction: column;
            align-items: stretch;
            gap: 1rem;
        }
    }

    /* ========== DARK MODE FIXES ========== */
    [data-theme="dark"] .info-card {
        background: #1e293b;
        border: 1px solid #334155;
    }

    [data-theme="dark"] .info-card-header {
        background: #1e293b;
        border-bottom-color: #334155;
    }

    [data-theme="dark"] .info-card-title {
        color: #f1f5f9;
    }

    [data-theme="dark"] .info-card-title i {
        color: #60a5fa;
    }

    [data-theme="dark"] .info-card-body {
        background: #1e293b;
    }

    [data-theme="dark"] .info-row {
        border-bottom-color: #334155;
    }

    [data-theme="dark"] .info-label {
        color: #94a3b8;
    }

    [data-theme="dark"] .info-value {
        color: #f1f5f9;
    }

    [data-theme="dark"] .form-input {
        background: #0f172a;
        border-color: #475569;
        color: #f1f5f9;
    }

    [data-theme="dark"] .form-input:focus {
        border-color: #3B82F6;
        background: #1e293b;
    }

    [data-theme="dark"] .form-input:disabled {
        background: #334155;
        color: #94a3b8;
    }

    [data-theme="dark"] .form-label {
        color: #e2e8f0;
    }

    [data-theme="dark"] .form-hint {
        color: #64748b;
    }

    [data-theme="dark"] .btn-edit {
        background: #334155;
        color: #e2e8f0;
    }

    [data-theme="dark"] .btn-edit:hover {
        background: #475569;
        color: #f1f5f9;
    }

    [data-theme="dark"] .btn-secondary {
        background: #1e293b;
        color: #e2e8f0;
        border-color: #475569;
    }

    [data-theme="dark"] .btn-secondary:hover {
        background: #334155;
        border-color: #64748b;
    }

    [data-theme="dark"] .security-text h4 {
        color: #f1f5f9;
    }

    [data-theme="dark"] .security-text p {
        color: #94a3b8;
    }

    [data-theme="dark"] .alert-success {
        background: rgba(16, 185, 129, 0.15);
        border-color: #059669;
        color: #34d399;
    }

    [data-theme="dark"] .alert-error {
        background: rgba(239, 68, 68, 0.15);
        border-color: #dc2626;
        color: #f87171;
    }
</style>

<div class="profile-container">
    <!-- Page Header -->
    <div class="page-header">
        <div class="flex flex-col md:flex-row md:items-center gap-6">
            <div class="profile-avatar">
                <?php echo strtoupper(substr($user['first_name'] ?? '', 0, 1) . substr($user['last_name'] ?? '', 0, 1)); ?>
            </div>
            <div class="flex-1">
                <h1 class="text-2xl font-bold">
                    <?php echo htmlspecialchars(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')); ?>
                </h1>
                <p class="opacity-90">@<?php echo htmlspecialchars($user['username'] ?? ''); ?></p>
                <p class="text-sm opacity-75 mt-1">
                    <i class="fas fa-calendar-alt mr-1"></i>
                    Member since
                    <?php echo $userCreatedAt ? date('F Y', strtotime($userCreatedAt)) : 'N/A'; ?>
                </p>
                <div class="profile-stats">
                    <div class="profile-stat">
                        <div class="profile-stat-value"><?php echo $stats['total_enrolled'] ?? 0; ?></div>
                        <div class="profile-stat-label">Courses</div>
                    </div>
                    <div class="profile-stat">
                        <div class="profile-stat-value"><?php echo $stats['completed'] ?? 0; ?></div>
                        <div class="profile-stat-label">Completed</div>
                    </div>
                    <div class="profile-stat">
                        <div class="profile-stat-value"><?php echo $stats['certificates'] ?? 0; ?></div>
                        <div class="profile-stat-label">Certificates</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Alert Messages -->
    <?php if ($success): ?>
        <div class="alert alert-success">
            <i class="fas fa-check-circle text-xl"></i>
            <span><?php echo htmlspecialchars($success); ?></span>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle text-xl"></i>
            <span><?php echo htmlspecialchars($error); ?></span>
        </div>
    <?php endif; ?>

    <!-- Personal Information Card -->
    <div class="info-card">
        <div class="info-card-header">
            <h2 class="info-card-title">
                <i class="fas fa-user"></i>
                <?php echo $editMode ? 'Edit Profile' : 'Personal Information'; ?>
            </h2>
            <?php if (!$editMode): ?>
                <a href="?edit=1" class="btn btn-edit">
                    <i class="fas fa-pen"></i> Edit
                </a>
            <?php endif; ?>
        </div>
        <div class="info-card-body">
            <?php if (!$editMode): ?>
                <!-- View Mode -->
                <div class="info-row">
                    <div class="info-label">Username</div>
                    <div class="info-value">@<?php echo htmlspecialchars($user['username'] ?? ''); ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Email</div>
                    <div class="info-value"><?php echo htmlspecialchars($user['email'] ?? ''); ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">First Name</div>
                    <div class="info-value"><?php echo htmlspecialchars($user['first_name'] ?? ''); ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Last Name</div>
                    <div class="info-value"><?php echo htmlspecialchars($user['last_name'] ?? ''); ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Role</div>
                    <div class="info-value"><?php echo ucfirst($user['role'] ?? 'student'); ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Member Since</div>
                    <div class="info-value">
                        <?php echo $userCreatedAt ? date('F j, Y', strtotime($userCreatedAt)) : 'N/A'; ?>
                    </div>
                </div>
            <?php else: ?>
                <!-- Edit Mode -->
                <form method="POST" action="profile.php">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
                    <input type="hidden" name="action" value="update_profile">

                    <div class="form-group">
                        <label class="form-label">Username</label>
                        <input type="text" class="form-input"
                            value="<?php echo htmlspecialchars($user['username'] ?? ''); ?>" disabled>
                        <div class="form-hint">Username cannot be changed</div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="email">
                            Email Address
                            <?php if (!$canChangeEmail): ?>
                                <span
                                    class="inline-flex items-center ml-2 px-2 py-0.5 rounded text-xs bg-orange-100 text-orange-700">
                                    <i class="fas fa-lock mr-1"></i> Locked
                                </span>
                            <?php endif; ?>
                        </label>
                        <input type="email" id="email" name="email" class="form-input"
                            value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" <?php echo $canChangeEmail ? 'required' : 'disabled'; ?>>
                        <?php if (!$canChangeEmail): ?>
                            <input type="hidden" name="email" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>">
                            <div class="form-hint text-orange-600">
                                <i class="fas fa-info-circle mr-1"></i> Email change has been locked by administrator
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="form-group">
                            <label class="form-label" for="first_name">First Name</label>
                            <input type="text" id="first_name" name="first_name" class="form-input"
                                value="<?php echo htmlspecialchars($user['first_name'] ?? ''); ?>" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="last_name">Last Name</label>
                            <input type="text" id="last_name" name="last_name" class="form-input"
                                value="<?php echo htmlspecialchars($user['last_name'] ?? ''); ?>" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Role</label>
                        <input type="text" class="form-input" value="<?php echo ucfirst($user['role'] ?? 'student'); ?>"
                            disabled>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Save Changes
                        </button>
                        <a href="profile.php" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <!-- Security Card -->
    <div class="info-card">
        <div class="info-card-header">
            <h2 class="info-card-title">
                <i class="fas fa-shield-alt"></i>
                <?php echo $passwordMode ? 'Change Password' : 'Security'; ?>
            </h2>
        </div>
        <div class="info-card-body">
            <?php if (!$passwordMode): ?>
                <!-- Security View -->
                <div class="security-section">
                    <div class="security-info">
                        <div class="security-icon"
                            style="<?php echo $canChangePassword ? '' : 'background: linear-gradient(135deg, #6B7280, #4B5563);'; ?>">
                            <i class="fas fa-lock"></i>
                        </div>
                        <div class="security-text">
                            <h4>Password</h4>
                            <?php if ($canChangePassword): ?>
                                <p>Keep your account secure with a strong password</p>
                            <?php else: ?>
                                <p class="text-orange-600"><i class="fas fa-lock mr-1"></i> Password change has been locked by
                                    administrator</p>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php if ($canChangePassword): ?>
                        <a href="?password=1" class="btn btn-password">
                            <i class="fas fa-key"></i> Change Password
                        </a>
                    <?php endif; ?>
                </div>

                <!-- Two-Factor Authentication -->
                <div class="security-section"
                    style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid #e2e8f0;">
                    <div class="security-info">
                        <div class="security-icon"
                            style="background: linear-gradient(135deg, <?php echo $twoFactorEnabled ? '#059669, #10b981' : '#6366f1, #818cf8'; ?>);">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <div class="security-text">
                            <h4>Two-Factor Authentication</h4>
                            <p><?php echo $twoFactorEnabled
                                ? '<span style="color:#059669;font-weight:600;"><i class="fas fa-check-circle"></i> Enabled</span> — a code will be sent to your email on each login'
                                : 'Add an extra layer of security to your account'; ?></p>
                            <?php if (!$canChangeTwoFactor): ?>
                                <p class="text-orange-600" style="margin-top: 0.35rem;"><i class="fas fa-lock mr-1"></i>2FA changes are locked by administrator</p>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php if ($canChangeTwoFactor): ?>
                        <form method="POST" action="profile.php" style="margin: 0;">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
                            <input type="hidden" name="action" value="toggle_2fa">
                            <input type="hidden" name="two_factor_enabled" value="<?php echo $twoFactorEnabled ? '0' : '1'; ?>">
                            <button type="submit" class="btn <?php echo $twoFactorEnabled ? 'btn-secondary' : 'btn-primary'; ?>"
                                style="min-width: 120px;">
                                <i class="fas <?php echo $twoFactorEnabled ? 'fa-toggle-off' : 'fa-toggle-on'; ?>"></i>
                                <?php echo $twoFactorEnabled ? 'Disable 2FA' : 'Enable 2FA'; ?>
                            </button>
                        </form>
                    <?php else: ?>
                        <span class="btn btn-secondary" style="opacity:0.75;cursor:not-allowed;min-width:120px;">
                            <i class="fas fa-lock"></i> Locked
                        </span>
                    <?php endif; ?>
                </div>

                <!-- Authenticator App (TOTP) -->
                <div class="security-section"
                    style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid #e2e8f0;">
                    <div class="security-info">
                        <div class="security-icon"
                            style="background: linear-gradient(135deg, #7c3aed, #a855f7);">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <div class="security-text">
                            <h4>Authenticator App</h4>
                            <?php if ($totpStatus['enabled']): ?>
                                <p><span style="color:#059669;font-weight:600;"><i class="fas fa-check-circle"></i> Enabled</span> — use your authenticator app code on each login</p>
                            <?php elseif ($totpSetup || $totpStatus['pending']): ?>
                                <p>Scan the QR code below with your authenticator app, then enter the code to confirm</p>
                            <?php else: ?>
                                <p>Use Google Authenticator, Microsoft Authenticator, or Authy for secure codes</p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php if (!empty($totpNewBackupCodes) && is_array($totpNewBackupCodes)): ?>
                        <div style="margin-top: 1rem; padding: 1rem; border: 2px dashed #a855f7; border-radius: 12px; background: #faf5ff;">
                            <div style="display:flex; align-items:center; gap:0.5rem; margin-bottom:0.5rem;">
                                <i class="fas fa-key text-purple-600"></i>
                                <h5 style="margin:0; font-weight:700; color:#6b21a8;">Save your backup codes</h5>
                            </div>
                            <p style="font-size:0.85rem; color:#6b21a8; margin:0 0 0.75rem;">
                                Each code can be used <strong>once</strong> if you lose access to your authenticator. Store them somewhere safe — they won't be shown again.
                            </p>
                            <div style="display:grid; grid-template-columns:repeat(2, 1fr); gap:0.5rem;">
                                <?php foreach ($totpNewBackupCodes as $bc): ?>
                                    <code style="font-size:0.95rem; letter-spacing:0.15em; background:#fff; border:1px solid #e9d5ff; padding:0.4rem 0.6rem; border-radius:6px; text-align:center; color:#581c87;"><?php echo htmlspecialchars($bc); ?></code>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ($totpStatus['enabled']): ?>
                        <form method="POST" action="profile.php" style="margin: 0;">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
                            <input type="hidden" name="action" value="disable_totp">
                            <button type="submit" class="btn <?php echo $totpStatus['enabled'] ? 'btn-secondary' : 'btn-primary'; ?>"
                                style="min-width: 120px;">
                                <i class="fas fa-toggle-off"></i> Disable
                            </button>
                        </form>
                        <div style="margin-top: 1rem; padding-top: 1rem; border-top: 1px solid #e2e8f0;">
                            <p style="font-size:0.875rem; color:#475569; margin-bottom:0.5rem;">
                                <i class="fas fa-shield-alt mr-1 text-purple-500"></i>
                                Backup codes remaining: <strong><?php echo (int) ($totpStatus['backup_codes_remaining'] ?? 0); ?></strong>
                            </p>
                            <form method="POST" action="profile.php" style="margin: 0;">
                                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
                                <input type="hidden" name="action" value="regenerate_backup_codes">
                                <button type="submit" class="btn btn-secondary" style="min-width: 160px; font-size:0.8rem;">
                                    <i class="fas fa-sync-alt"></i> Regenerate backup codes
                                </button>
                            </form>
                        </div>
                    <?php elseif ($totpSetup): ?>
                        <div style="margin-top: 1rem;">
                            <div style="text-align: center; margin-bottom: 1rem;">
                                <img src="<?php echo htmlspecialchars($totpSetup['qr_url']); ?>" alt="Authenticator QR Code"
                                    style="width: 200px; height: 200px; border-radius: 12px; border: 2px solid #e2e8f0; padding: 8px; background: white;">
                                <p style="font-size: 0.85rem; color: #64748b; margin-top: 0.75rem;">
                                    Or enter this key manually:
                                </p>
                                <code style="display: inline-block; margin-top: 0.3rem; font-size: 0.9rem; letter-spacing: 0.2em; background: #f1f5f9; padding: 0.5rem 1rem; border-radius: 8px;">
                                    <?php echo htmlspecialchars($totpSetup['manual_key']); ?>
                                </code>
                            </div>
                            <form method="POST" action="profile.php" style="display: flex; gap: 0.75rem; align-items: flex-end; flex-wrap: wrap;">
                                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
                                <input type="hidden" name="action" value="confirm_totp_setup">
                                <div style="flex: 1; min-width: 160px;">
                                    <label style="font-size: 0.875rem; font-weight: 500; color: #374151; display: block; margin-bottom: 0.35rem;">Confirmation Code</label>
                                    <input type="text" name="totp_code" placeholder="000000" maxlength="6" pattern="[0-9]{6}" inputmode="numeric" autocomplete="off"
                                        style="width: 100%; padding: 0.6rem; border: 1px solid #d1d5db; border-radius: 8px; text-align: center; font-size: 1.25rem; letter-spacing: 0.5rem; font-weight: 700; outline: none;">
                                </div>
                                <button type="submit" class="btn btn-primary" style="min-width: 100px;">
                                    <i class="fas fa-check"></i> Confirm
                                </button>
                            </form>
                            <form method="POST" action="profile.php" style="margin-top: 0.5rem;">
                                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
                                <input type="hidden" name="action" value="cancel_totp_setup">
                                <button type="submit" style="background: none; border: none; color: #ef4444; cursor: pointer; font-size: 0.85rem; text-decoration: underline; padding: 0;">
                                    Cancel setup
                                </button>
                            </form>
                        </div>
                    <?php elseif ($canChangeTwoFactor): ?>
                        <form method="POST" action="profile.php" style="margin: 0;">
                            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
                            <input type="hidden" name="action" value="begin_totp_setup">
                            <button type="submit" class="btn btn-primary" style="min-width: 120px;">
                                <i class="fas fa-qrcode"></i> Set Up
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <!-- Change Password Form -->
                <form method="POST" action="profile.php">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(generateCSRFToken()); ?>">
                    <input type="hidden" name="action" value="change_password">

                    <div class="form-group">
                        <label class="form-label" for="current_password">Current Password</label>
                        <input type="password" id="current_password" name="current_password" class="form-input" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="new_password">New Password</label>
                        <input type="password" id="new_password" name="new_password" class="form-input" required>
                        <div class="form-hint">At least 6 characters long</div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="confirm_password">Confirm New Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" class="form-input" required>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-password">
                            <i class="fas fa-key"></i> Change Password
                        </button>
                        <a href="profile.php" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Cancel
                        </a>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
// One-time display: backup codes should not survive a page refresh.
unset($_SESSION['totp_new_backup_codes']);
require_once __DIR__ . '/../includes/footer.php';
?>
