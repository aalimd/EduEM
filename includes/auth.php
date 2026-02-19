<?php
// Enhanced authentication system with secure session management

require_once __DIR__ . '/../config/env.php';
require_once __DIR__ . '/../includes/hostinger_compatibility.php';
require_once __DIR__ . '/session_manager.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/csrf.php';

/**
 * Check maintenance mode and redirect if enabled (admins can bypass)
 */
function checkMaintenanceMode()
{
    // Check environment variable first (doesn't require DB)
    $maintenanceMode = EnvLoader::get('MAINTENANCE_MODE', 'false') === 'true';

    // Only check database if not already enabled via env
    if (!$maintenanceMode) {
        $maintenanceMode = getSystemSetting('maintenance_mode', '0') === '1';
    }

    if ($maintenanceMode) {
        // Allow admins to bypass maintenance mode
        if (SessionManager::isLoggedIn()) {
            $user = SessionManager::getCurrentUser();
            if ($user && $user['role'] === 'admin') {
                return; // Admin can access during maintenance
            }
        }

        // Redirect to maintenance page (except if already on maintenance page or login page)
        $currentPage = $_SERVER['REQUEST_URI'] ?? '';
        $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';

        // Allow access to maintenance page and login page
        // Admin pages are handled separately - admins can access them
        $allowedPages = ['maintenance.php', 'login.php'];
        $isAllowedPage = false;
        foreach ($allowedPages as $allowed) {
            if (strpos($currentPage, $allowed) !== false || strpos($scriptName, $allowed) !== false) {
                $isAllowedPage = true;
                break;
            }
        }

        // Allow admin pages if user is admin (already checked above, but double-check)
        if (!$isAllowedPage && strpos($scriptName, '/admin/') !== false) {
            if (SessionManager::isLoggedIn()) {
                $user = SessionManager::getCurrentUser();
                if ($user && $user['role'] === 'admin') {
                    return; // Admin can access admin pages during maintenance
                }
            }
        }

        if (!$isAllowedPage) {
            // Determine correct path to maintenance page based on current location
            $maintenancePath = '../auth/maintenance.php';
            if (
                strpos($scriptName, '/admin/') !== false || strpos($scriptName, '/student/') !== false ||
                strpos($scriptName, '/instructor/') !== false || strpos($scriptName, '/mentor/') !== false ||
                strpos($scriptName, '/supervisor/') !== false
            ) {
                $maintenancePath = '../auth/maintenance.php';
            } elseif (strpos($scriptName, '/auth/') !== false) {
                $maintenancePath = 'maintenance.php';
            } elseif (strpos($scriptName, '/courses/') !== false) {
                $maintenancePath = '../../auth/maintenance.php';
            }

            header('Location: ' . $maintenancePath);
            exit;
        }
    }
}

/**
 * Beta acknowledgement helpers
 * Server-side, per-user acknowledgement gate shown after login.
 */
if (!function_exists('betaAckIsTruthy')) {
    function betaAckIsTruthy($value)
    {
        $normalized = strtolower(trim((string) $value));
        return in_array($normalized, ['1', 'true', 'yes', 'on'], true);
    }
}

if (!function_exists('getAppBasePathPrefix')) {
    function getAppBasePathPrefix()
    {
        $base = '';
        if (function_exists('getAppBasePath')) {
            $base = (string) getAppBasePath();
        }
        $base = '/' . trim($base, '/');
        return $base === '/' ? '' : $base;
    }
}

if (!function_exists('buildAppPath')) {
    function buildAppPath($path)
    {
        return getAppBasePathPrefix() . '/' . ltrim((string) $path, '/');
    }
}

if (!function_exists('getRoleDashboardPath')) {
    function getRoleDashboardPath($role)
    {
        $role = strtolower((string) $role);
        $dashboards = [
            'admin' => 'admin/dashboard.php',
            'instructor' => 'instructor/dashboard.php',
            'supervisor' => 'supervisor/dashboard.php',
            'mentor' => 'mentor/dashboard.php',
            'student' => 'student/dashboard.php'
        ];
        return buildAppPath($dashboards[$role] ?? 'student/dashboard.php');
    }
}

if (!function_exists('getBetaAcknowledgementPath')) {
    function getBetaAcknowledgementPath()
    {
        return buildAppPath('auth/beta_acknowledgement.php');
    }
}

if (!function_exists('getBetaAcknowledgementKey')) {
    function getBetaAcknowledgementKey()
    {
        return 'beta_notice';
    }
}

if (!function_exists('getBetaAcknowledgementVersion')) {
    function getBetaAcknowledgementVersion()
    {
        $version = trim((string) EnvLoader::get('BETA_ACK_VERSION', '2026.1'));
        return $version !== '' ? $version : '2026.1';
    }
}

if (!function_exists('isBetaAcknowledgementRequired')) {
    function isBetaAcknowledgementRequired()
    {
        $env = EnvLoader::get('BETA_ACK_REQUIRED', null);
        if ($env !== null && $env !== '') {
            return betaAckIsTruthy($env);
        }

        if (function_exists('getSystemSetting')) {
            $setting = getSystemSetting('beta_ack_required', null);
            if ($setting !== null) {
                return betaAckIsTruthy($setting);
            }
        }

        return true;
    }
}

if (!function_exists('isBetaAcknowledgementBypassPath')) {
    function isBetaAcknowledgementBypassPath()
    {
        $script = basename((string) ($_SERVER['SCRIPT_FILENAME'] ?? ($_SERVER['PHP_SELF'] ?? '')));
        return $script === 'beta_acknowledgement.php';
    }
}

if (!function_exists('ensureUserAcknowledgementsTable')) {
    function ensureUserAcknowledgementsTable($db)
    {
        static $initialized = false;
        if ($initialized) {
            return true;
        }
        if (!$db) {
            return false;
        }

        try {
            $db->exec("
                CREATE TABLE IF NOT EXISTS user_acknowledgements (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    user_id INT NOT NULL,
                    ack_key VARCHAR(100) NOT NULL,
                    ack_version VARCHAR(50) NOT NULL,
                    acknowledged_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                    ip_address VARCHAR(45) DEFAULT NULL,
                    user_agent VARCHAR(255) DEFAULT NULL,
                    UNIQUE KEY uniq_user_ack (user_id, ack_key, ack_version),
                    KEY idx_ack_key (ack_key)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
            ");
            $initialized = true;
            return true;
        } catch (Exception $e) {
            error_log('Failed to ensure user_acknowledgements table: ' . $e->getMessage());
            return false;
        }
    }
}

if (!function_exists('usersSharedAccountColumnExists')) {
    function usersSharedAccountColumnExists($db, $forceRefresh = false)
    {
        static $cached = null;
        if (!$forceRefresh && $cached !== null) {
            return $cached;
        }
        if (!$db) {
            return false;
        }
        try {
            $stmt = $db->query("SHOW COLUMNS FROM users LIKE 'is_shared_account'");
            $cached = (bool) $stmt->fetch(PDO::FETCH_ASSOC);
            return $cached;
        } catch (Exception $e) {
            error_log('Error checking is_shared_account column: ' . $e->getMessage());
            return false;
        }
    }
}

if (!function_exists('ensureUsersSharedAccountColumn')) {
    function ensureUsersSharedAccountColumn($db)
    {
        if (usersSharedAccountColumnExists($db)) {
            return true;
        }
        if (!$db) {
            return false;
        }
        try {
            $db->exec("ALTER TABLE users ADD COLUMN is_shared_account TINYINT(1) NOT NULL DEFAULT 0 AFTER role");
            return usersSharedAccountColumnExists($db, true);
        } catch (Exception $e) {
            error_log('Failed to ensure is_shared_account column: ' . $e->getMessage());
            return usersSharedAccountColumnExists($db, true);
        }
    }
}

if (!function_exists('isSharedAccountUser')) {
    function isSharedAccountUser($userId = null)
    {
        $userId = (int) ($userId ?? ($_SESSION['user_id'] ?? 0));
        if ($userId <= 0) {
            return false;
        }

        $sessionUserId = (int) ($_SESSION['user_id'] ?? 0);
        if (
            $sessionUserId > 0
            && $sessionUserId === $userId
            && isset($_SESSION['is_shared_account'])
        ) {
            return (int) $_SESSION['is_shared_account'] === 1;
        }

        try {
            $db = getDB();
            if (!$db || !ensureUsersSharedAccountColumn($db)) {
                return false;
            }
            $stmt = $db->prepare("SELECT is_shared_account FROM users WHERE id = ? LIMIT 1");
            $stmt->execute([$userId]);
            $isShared = (int) $stmt->fetchColumn() === 1;
            if ($sessionUserId === $userId) {
                $_SESSION['is_shared_account'] = $isShared ? 1 : 0;
            }
            return $isShared;
        } catch (Exception $e) {
            error_log('Error checking shared account flag: ' . $e->getMessage());
            return false;
        }
    }
}

if (!function_exists('usersCanChangeTwoFactorColumnExists')) {
    function usersCanChangeTwoFactorColumnExists($db, $forceRefresh = false)
    {
        static $cached = null;
        if (!$forceRefresh && $cached !== null) {
            return $cached;
        }
        if (!$db) {
            return false;
        }

        try {
            $stmt = $db->query("SHOW COLUMNS FROM users LIKE 'can_change_2fa'");
            $cached = (bool) $stmt->fetch(PDO::FETCH_ASSOC);
            return $cached;
        } catch (Exception $e) {
            error_log('Error checking can_change_2fa column: ' . $e->getMessage());
            return false;
        }
    }
}

if (!function_exists('ensureUsersCanChangeTwoFactorColumn')) {
    function ensureUsersCanChangeTwoFactorColumn($db)
    {
        if (usersCanChangeTwoFactorColumnExists($db)) {
            return true;
        }
        if (!$db) {
            return false;
        }

        try {
            $db->exec("ALTER TABLE users ADD COLUMN can_change_2fa TINYINT(1) NOT NULL DEFAULT 1");
            return usersCanChangeTwoFactorColumnExists($db, true);
        } catch (Exception $e) {
            error_log('Failed to ensure can_change_2fa column: ' . $e->getMessage());
            return usersCanChangeTwoFactorColumnExists($db, true);
        }
    }
}

if (!function_exists('hasUserAcknowledgedBetaNotice')) {
    function hasUserAcknowledgedBetaNotice($userId)
    {
        if (!isBetaAcknowledgementRequired()) {
            return true;
        }

        $userId = (int) $userId;
        if ($userId <= 0) {
            return false;
        }

        if (isSharedAccountUser($userId)) {
            return !empty($_SESSION['beta_ack_session_accepted']);
        }

        try {
            $db = getDB();
            if (!$db || !ensureUserAcknowledgementsTable($db)) {
                return false;
            }

            $stmt = $db->prepare("
                SELECT 1
                FROM user_acknowledgements
                WHERE user_id = ?
                AND ack_key = ?
                AND ack_version = ?
                LIMIT 1
            ");
            $stmt->execute([$userId, getBetaAcknowledgementKey(), getBetaAcknowledgementVersion()]);
            return (bool) $stmt->fetchColumn();
        } catch (Exception $e) {
            error_log('Error checking beta acknowledgement: ' . $e->getMessage());
            return false;
        }
    }
}

if (!function_exists('recordUserBetaAcknowledgement')) {
    function recordUserBetaAcknowledgement($userId)
    {
        $userId = (int) $userId;
        if ($userId <= 0) {
            return false;
        }

        if (isSharedAccountUser($userId)) {
            $_SESSION['beta_ack_session_accepted'] = 1;
            return true;
        }

        try {
            $db = getDB();
            if (!$db || !ensureUserAcknowledgementsTable($db)) {
                return false;
            }

            $stmt = $db->prepare("
                INSERT INTO user_acknowledgements (user_id, ack_key, ack_version, ip_address, user_agent)
                VALUES (?, ?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE
                    acknowledged_at = NOW(),
                    ip_address = VALUES(ip_address),
                    user_agent = VALUES(user_agent)
            ");
            return $stmt->execute([
                $userId,
                getBetaAcknowledgementKey(),
                getBetaAcknowledgementVersion(),
                (string) ($_SERVER['REMOTE_ADDR'] ?? ''),
                substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255)
            ]);
        } catch (Exception $e) {
            error_log('Error recording beta acknowledgement: ' . $e->getMessage());
            return false;
        }
    }
}

if (!function_exists('enforceBetaAcknowledgementGate')) {
    function enforceBetaAcknowledgementGate($userId, $isAjax = false, $nextUrl = null)
    {
        if (!isBetaAcknowledgementRequired() || isBetaAcknowledgementBypassPath()) {
            return;
        }

        $userId = (int) $userId;
        if ($userId <= 0 || hasUserAcknowledgedBetaNotice($userId)) {
            return;
        }

        if (is_string($nextUrl) && $nextUrl !== '') {
            $_SESSION['beta_ack_redirect_after'] = $nextUrl;
        } elseif (!empty($_SERVER['REQUEST_URI'])) {
            $_SESSION['beta_ack_redirect_after'] = (string) $_SERVER['REQUEST_URI'];
        }

        $redirectTarget = getBetaAcknowledgementPath();
        if ($isAjax) {
            header('Content-Type: application/json');
            http_response_code(403);
            echo json_encode([
                'success' => false,
                'message' => 'Acknowledgement required.',
                'redirect' => $redirectTarget
            ]);
            exit;
        }

        header('Location: ' . $redirectTarget);
        exit;
    }
}

function requireLogin()
{
    // Check maintenance mode first (before login check)
    checkMaintenanceMode();

    // Debug logging only in development
    if (EnvLoader::isDebug()) {
        error_log("requireLogin called. isLoggedIn: " . (SessionManager::isLoggedIn() ? 'true' : 'false'));
        error_log("Session data: " . print_r($_SESSION, true));
    }

    $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';

    if (!SessionManager::isLoggedIn()) {
        // Handle AJAX requests
        if ($isAjax) {
            header('Content-Type: application/json');
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Session expired. Please login again.', 'redirect' => '../auth/login.php']);
            exit;
        }

        header('Location: ../auth/login.php');
        exit;
    }

    // Enforce CSRF for any authenticated POST request (covers admin/instructor/student actions).
    // Many pages rely on the global header JS injector, but server-side validation must exist.
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && function_exists('requireCSRFToken')) {
        requireCSRFToken();
    }

    enforceBetaAcknowledgementGate((int) ($_SESSION['user_id'] ?? 0), $isAjax, $_SERVER['REQUEST_URI'] ?? null);
}

function requireFullActivation()
{
    // Check maintenance mode first (before login check)
    checkMaintenanceMode();

    // Debug logging only in development
    if (EnvLoader::isDebug()) {
        error_log("requireFullActivation called. isLoggedIn: " . (SessionManager::isLoggedIn() ? 'true' : 'false'));
    }

    // CRITICAL: Check login first - NO EXCEPTIONS
    $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';

    if (!SessionManager::isLoggedIn()) {
        // Handle AJAX requests
        if ($isAjax) {
            header('Content-Type: application/json');
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Session expired. Please login again.', 'redirect' => '../auth/login.php']);
            exit;
        }

        header('Location: ../auth/login.php');
        exit;
    }

    // Enforce CSRF for any authenticated POST request.
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && function_exists('requireCSRFToken')) {
        requireCSRFToken();
    }

    // CRITICAL: Force verification for ANY error or uncertain state
    try {
        // Check if user is fully activated
        $isActivated = SessionManager::isFullyActivated();

        // Debug logging only in development
        if (EnvLoader::isDebug()) {
            $userId = $_SESSION['user_id'] ?? 'not set';
            error_log("requireFullActivation: Checking user $userId, isActivated: " . ($isActivated ? 'true' : 'false'));
        }

        // CRITICAL: If NOT fully activated, ALWAYS redirect to verification
        if (!$isActivated) {
            // Store current URL for redirect after activation
            $_SESSION['redirect_after_activation'] = $_SERVER['REQUEST_URI'];

            // Determine redirect target and perform necessary session updates
            $redirectTarget = '../auth/verify_email.php'; // Default fallback
            $userId = $_SESSION['user_id'];
            $db = getDB();

            if ($db) {
                $stmt = $db->prepare("SELECT email_verified, admin_approved, is_active, role FROM users WHERE id = ?");
                $stmt->execute([$userId]);
                $user = $stmt->fetch();

                if ($user) {
                    if (!$user['email_verified']) {
                        // Email verification required
                        $_SESSION['verification_user_id'] = $userId;
                        if (EnvLoader::isDebug()) {
                            error_log("requireFullActivation: Redirecting user $userId to email verification");
                        }
                        $redirectTarget = '../auth/verify_email.php';
                    } elseif (!$user['admin_approved']) {
                        // Admin approval required
                        $_SESSION['pending_admin_approval'] = true;
                        if (EnvLoader::isDebug()) {
                            error_log("requireFullActivation: Redirecting user $userId to pending approval");
                        }
                        $redirectTarget = '../auth/pending_approval.php';
                    } elseif (!$user['is_active']) {
                        // Account activation required
                        if (EnvLoader::isDebug()) {
                            error_log("requireFullActivation: Redirecting user $userId to account deactivated");
                        }
                        $redirectTarget = '../auth/account_deactivated.php';
                    } else {
                        $role = $user['role'] ?? null;
                        if ($role === 'student') {
                            if (!function_exists('isSubscriptionSystemEnabled')) {
                                $subscriptionFunctions = __DIR__ . '/subscription_functions.php';
                                if (file_exists($subscriptionFunctions)) {
                                    require_once $subscriptionFunctions;
                                }
                            }
                            $subscriptionSystemEnabled = function_exists('isSubscriptionSystemEnabled') ? isSubscriptionSystemEnabled() : false;
                            $activationRequired = getSystemSetting('subscription_activation_required', 'false') === 'true';
                            if ($subscriptionSystemEnabled && $activationRequired) {
                                $stmt = $db->prepare("SELECT COUNT(*) FROM user_subscriptions WHERE user_id = ? AND status = 'active' AND end_date >= CURDATE()");
                                $stmt->execute([$userId]);
                                $hasActiveSubscription = (int) $stmt->fetchColumn() > 0;
                                if (!$hasActiveSubscription) {
                                    $redirectTarget = '../student/subscription.php?error=subscription_required';
                                }
                            }
                        }
                    }
                } else {
                    // User not found - force verification
                    $_SESSION['verification_user_id'] = $userId;
                    if (EnvLoader::isDebug()) {
                        error_log("requireFullActivation: User $userId not found in database - forcing verification");
                    }
                    $redirectTarget = '../auth/verify_email.php';
                }
            } else {
                // Database connection failed - force verification
                $_SESSION['verification_user_id'] = $_SESSION['user_id'];
                if (EnvLoader::isDebug()) {
                    error_log("requireFullActivation: Database connection failed - forcing verification for user " . $_SESSION['user_id']);
                }
                $redirectTarget = '../auth/verify_email.php';
            }

            // Perform redirection or JSON response
            if ($isAjax) {
                header('Content-Type: application/json');
                http_response_code(403);
                echo json_encode([
                    'success' => false,
                    'message' => 'Account verification required.',
                    'redirect' => $redirectTarget
                ]);
                exit;
            }

            header('Location: ' . $redirectTarget);
            exit;
        }

        // CRITICAL: User is fully activated - log success only in development
        if (EnvLoader::isDebug()) {
            error_log("requireFullActivation: User " . $_SESSION['user_id'] . " is fully activated - allowing access");
        }

        enforceBetaAcknowledgementGate((int) ($_SESSION['user_id'] ?? 0), $isAjax, $_SERVER['REQUEST_URI'] ?? null);

    } catch (Exception $e) {
        // CRITICAL: ANY error forces verification
        if (EnvLoader::isDebug()) {
            error_log("requireFullActivation: Critical error - forcing verification for user " . $_SESSION['user_id'] . ": " . $e->getMessage());
        }
        $_SESSION['verification_user_id'] = $_SESSION['user_id'];

        // Handle AJAX requests
        if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
            header('Content-Type: application/json');
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Account verification required.', 'redirect' => '../auth/verify_email.php']);
            exit;
        }

        header('Location: ../auth/verify_email.php');
        exit;
    }
}

// Auto-redirect logged in users from home page to their dashboard
if (SessionManager::isLoggedIn() && isset($_SESSION['role'])) {
    $currentScript = basename($_SERVER['PHP_SELF']);
    $currentDir = dirname($_SERVER['PHP_SELF']);

    // Only redirect if on home page
    if (($currentScript === 'index.php' || $currentScript === 'index.html') && $currentDir === '/') {
        $userId = (int) ($_SESSION['user_id'] ?? 0);
        if ($userId > 0 && isBetaAcknowledgementRequired() && !hasUserAcknowledgedBetaNotice($userId)) {
            $_SESSION['beta_ack_redirect_after'] = getRoleDashboardPath($_SESSION['role'] ?? 'student');
            header('Location: ' . getBetaAcknowledgementPath());
            exit;
        }

        $redirects = [
            'admin' => getRoleDashboardPath('admin'),
            'instructor' => getRoleDashboardPath('instructor'),
            'supervisor' => getRoleDashboardPath('supervisor'),
            'mentor' => getRoleDashboardPath('mentor'),
            'student' => getRoleDashboardPath('student')
        ];

        if (isset($redirects[$_SESSION['role']])) {
            header('Location: ' . $redirects[$_SESSION['role']]);
            exit;
        }
    }
}

function getCurrentUser()
{
    return SessionManager::getCurrentUser();
}

function isLoggedIn()
{
    return SessionManager::isLoggedIn();
}

function requireLoginAndRole($requiredRole)
{
    requireLogin();
    $user = getCurrentUser();
    // Admin can access all roles
    if (!$user || ($user['role'] !== $requiredRole && $user['role'] !== 'admin')) {
        $redirects = [
            'admin' => '../admin/dashboard.php',
            'supervisor' => '../supervisor/dashboard.php',
            'instructor' => '../instructor/dashboard.php',
            'mentor' => '../mentor/dashboard.php',
            'student' => '../student/dashboard.php'
        ];
        $target = $redirects[$user['role'] ?? 'student'] ?? '../student/dashboard.php';
        header('Location: ' . $target);
        exit;
    }
}

// Backward compatibility: older code still calls checkRole()
function checkRole($requiredRole)
{
    requireLoginAndRole($requiredRole);
}

function isUserAdmin()
{
    $user = getCurrentUser();
    return $user && $user['role'] === 'admin';
}

function logout()
{
    SessionManager::logout();
}

// FIXED: Add function to get system settings from environment variables as fallback
// This function prioritizes environment variables over database settings
// Shared cache for system settings (accessible across all functions)
if (!isset($GLOBALS['_system_settings_cache'])) {
    $GLOBALS['_system_settings_cache'] = [];
}

// Enhanced version with caching and automatic table creation
if (!function_exists('getSystemSetting')) {
    // Enhanced version with caching and automatic table creation
    function getSystemSetting($key, $default = null)
    {
        // Use global cache that can be cleared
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
                // Check if system_settings table exists
                try {
                    $stmt = $db->prepare("SELECT setting_value FROM system_settings WHERE setting_key = ?");
                    $stmt->execute([$key]);
                    $result = $stmt->fetch();
                    if ($result) {
                        $value = $result['setting_value'];
                        // Cache the value
                        $GLOBALS['_system_settings_cache'][$key] = $value;
                        return $value;
                    }
                } catch (PDOException $e) {
                    // Table doesn't exist or query failed
                    error_log("System settings table error: " . $e->getMessage());
                    // Fall through to return default
                }

                // Insert default value if setting doesn't exist
                $defaultSettings = [
                    'activation_system_enabled' => 'true',
                    'email_verification_enabled' => 'true',
                    'admin_activation_enabled' => 'true',
                    'auto_activation_enabled' => 'false',
                    'subscription_system_enabled' => 'false'
                ];

                if (isset($defaultSettings[$key])) {
                    $stmt = $db->prepare("INSERT IGNORE INTO system_settings (setting_key, setting_value, setting_description) VALUES (?, ?, ?)");
                    $stmt->execute([$key, $defaultSettings[$key], 'Auto-initialized setting']);

                    $GLOBALS['_system_settings_cache'][$key] = $defaultSettings[$key];
                    return $defaultSettings[$key];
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
 * Clear system settings cache
 * This function must be defined in auth.php since it's loaded first
 */
if (!function_exists('clearSystemSettingsCache')) {
    function clearSystemSettingsCache()
    {
        $GLOBALS['_system_settings_cache'] = [];
    }
}
