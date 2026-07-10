<?php
// Enhanced authentication system with secure session management

require_once __DIR__ . '/../config/env.php';
require_once __DIR__ . '/../includes/hostinger_compatibility.php';
require_once __DIR__ . '/session_manager.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/system_settings.php';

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

if (!function_exists('sanitizeInternalRedirectTarget')) {
    function sanitizeInternalRedirectTarget($redirectUrl)
    {
        if (!is_string($redirectUrl)) {
            return null;
        }

        $redirectUrl = trim($redirectUrl);
        if ($redirectUrl === '' || strlen($redirectUrl) > 2048) {
            return null;
        }

        if (preg_match('/[\x00-\x1F\x7F]/', $redirectUrl)) {
            return null;
        }

        if (filter_var($redirectUrl, FILTER_VALIDATE_URL)) {
            $parts = parse_url($redirectUrl);
            if (!$parts) {
                return null;
            }

            $scheme = strtolower((string) ($parts['scheme'] ?? ''));
            if ($scheme !== 'http' && $scheme !== 'https') {
                return null;
            }

            $requestHost = parse_url('//' . ($_SERVER['HTTP_HOST'] ?? ''), PHP_URL_HOST);
            $targetHost = strtolower((string) ($parts['host'] ?? ''));
            if ($targetHost === '' || strtolower((string) $requestHost) !== $targetHost) {
                return null;
            }

            $path = (string) ($parts['path'] ?? '/');
            $query = isset($parts['query']) ? ('?' . $parts['query']) : '';
            $fragment = isset($parts['fragment']) ? ('#' . $parts['fragment']) : '';
            $redirectUrl = $path . $query . $fragment;
        }

        if (strpos($redirectUrl, '\\') !== false || strpos($redirectUrl, '//') === 0 || preg_match('/^[a-z][a-z0-9+.-]*:/i', $redirectUrl)) {
            return null;
        }

        if ($redirectUrl[0] !== '/') {
            return null;
        }

        $basePrefix = function_exists('getAppBasePathPrefix') ? getAppBasePathPrefix() : '';
        if ($basePrefix !== '') {
            if ($redirectUrl === '/') {
                $redirectUrl = $basePrefix . '/';
            } elseif ($redirectUrl !== $basePrefix && strpos($redirectUrl, $basePrefix . '/') !== 0) {
                $redirectUrl = $basePrefix . $redirectUrl;
            }
        }

        return $redirectUrl;
    }
}

if (!function_exists('resolveInternalRedirectTarget')) {
    function resolveInternalRedirectTarget($candidates, $default = null)
    {
        foreach ((array) $candidates as $candidate) {
            $sanitized = sanitizeInternalRedirectTarget($candidate);
            if ($sanitized !== null) {
                return $sanitized;
            }
        }

        return sanitizeInternalRedirectTarget($default);
    }
}

if (!function_exists('rememberAuthNextTarget')) {
    function rememberAuthNextTarget($candidate = null)
    {
        $sanitized = sanitizeInternalRedirectTarget($candidate);
        if ($sanitized !== null) {
            $_SESSION['auth_next_target'] = $sanitized;
            return $sanitized;
        }

        return isset($_SESSION['auth_next_target'])
            ? sanitizeInternalRedirectTarget($_SESSION['auth_next_target'])
            : null;
    }
}

if (!function_exists('getAuthNextTarget')) {
    function getAuthNextTarget($default = null, $consume = false, array $extraCandidates = [])
    {
        $candidates = $extraCandidates;

        foreach (['next', 'redirect'] as $param) {
            if (isset($_POST[$param])) {
                $candidates[] = (string) $_POST[$param];
            }
            if (isset($_GET[$param])) {
                $candidates[] = (string) $_GET[$param];
            }
        }

        if (isset($_SESSION['auth_next_target'])) {
            $candidates[] = (string) $_SESSION['auth_next_target'];
        }

        $target = resolveInternalRedirectTarget($candidates, $default);
        if ($target !== null) {
            $_SESSION['auth_next_target'] = $target;
        }

        if ($consume) {
            unset($_SESSION['auth_next_target']);
        }

        return $target;
    }
}

if (!function_exists('forgetAuthNextTarget')) {
    function forgetAuthNextTarget()
    {
        unset($_SESSION['auth_next_target']);
    }
}

if (!function_exists('appendQueryParam')) {
    function appendQueryParam($url, $key, $value)
    {
        $separator = strpos($url, '?') === false ? '?' : '&';
        return $url . $separator . rawurlencode((string) $key) . '=' . rawurlencode((string) $value);
    }
}

if (!function_exists('buildAuthUrlWithNext')) {
    function buildAuthUrlWithNext($path, $nextTarget = null)
    {
        $url = (string) $path;
        $sanitized = sanitizeInternalRedirectTarget($nextTarget);
        if ($sanitized !== null) {
            $url = appendQueryParam($url, 'next', $sanitized);
        }

        return $url;
    }
}

if (!function_exists('maskEmailAddress')) {
    function maskEmailAddress($email)
    {
        $email = trim((string) $email);
        if ($email === '' || strpos($email, '@') === false) {
            return '';
        }

        [$local, $domain] = explode('@', $email, 2);
        $domainParts = explode('.', $domain, 2);
        $domainName = (string) ($domainParts[0] ?? '');
        $domainSuffix = isset($domainParts[1]) ? '.' . $domainParts[1] : '';

        $maskPart = function ($value) {
            $length = strlen($value);
            if ($length <= 1) {
                return str_repeat('*', max(1, $length));
            }
            if ($length === 2) {
                return substr($value, 0, 1) . '*';
            }
            return substr($value, 0, 1) . str_repeat('*', max(1, $length - 2)) . substr($value, -1);
        };

        return $maskPart($local) . '@' . $maskPart($domainName) . $domainSuffix;
    }
}

if (!function_exists('clearPendingRegistrationSession')) {
    function clearPendingRegistrationSession()
    {
        unset(
            $_SESSION['pending_registration_id'],
            $_SESSION['pending_registration_email'],
            $_SESSION['pending_registration_username']
        );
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

if (!function_exists('databaseTableExists')) {
    function databaseTableExists($db, $tableName)
    {
        if (!$db || $tableName === '') {
            return false;
        }

        try {
            $stmt = $db->prepare("
                SELECT 1
                FROM information_schema.tables
                WHERE table_schema = DATABASE()
                AND table_name = ?
                LIMIT 1
            ");
            $stmt->execute([$tableName]);
            return (bool) $stmt->fetchColumn();
        } catch (Exception $e) {
            error_log('Error checking table existence for ' . $tableName . ': ' . $e->getMessage());
            return false;
        }
    }
}

if (!function_exists('ensureUserAcknowledgementsTable')) {
    function ensureUserAcknowledgementsTable($db)
    {
        static $loggedMissing = false;

        $exists = databaseTableExists($db, 'user_acknowledgements');
        if (!$exists && !$loggedMissing) {
            error_log('Missing user_acknowledgements table. Apply config/schema_alignment.sql to enable beta acknowledgement persistence.');
            $loggedMissing = true;
        }
        return $exists;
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
        static $loggedMissing = false;

        $exists = usersSharedAccountColumnExists($db, true);
        if (!$exists && !$loggedMissing) {
            error_log('Missing users.is_shared_account column. Apply config/schema_alignment.sql to enable shared-account support.');
            $loggedMissing = true;
        }
        return $exists;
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
        static $loggedMissing = false;

        $exists = usersCanChangeTwoFactorColumnExists($db, true);
        if (!$exists && !$loggedMissing) {
            error_log('Missing users.can_change_2fa column. Apply config/schema_alignment.sql to enable per-user 2FA preference controls.');
            $loggedMissing = true;
        }
        return $exists;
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
                return !empty($_SESSION['beta_ack_session_accepted']);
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
                $_SESSION['beta_ack_session_accepted'] = 1;
                return true;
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

if (!function_exists('resolveActivationRedirectTarget')) {
    function resolveActivationRedirectTarget($userId, $requireSubscription = true)
    {
        $userId = (int) $userId;
        if ($userId <= 0) {
            return '../auth/login.php';
        }

        try {
            $db = getDB();
            if (!$db) {
                $_SESSION['verification_user_id'] = $userId;
                if (EnvLoader::isDebug()) {
                    error_log("resolveActivationRedirectTarget: Database connection failed for user $userId");
                }
                return '../auth/verify_email.php';
            }

            $stmt = $db->prepare("SELECT email_verified, admin_approved, is_active, role FROM users WHERE id = ? LIMIT 1");
            $stmt->execute([$userId]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$user) {
                $_SESSION['verification_user_id'] = $userId;
                if (EnvLoader::isDebug()) {
                    error_log("resolveActivationRedirectTarget: User $userId not found");
                }
                return '../auth/verify_email.php';
            }

            $_SESSION['email_verified'] = (int) ($user['email_verified'] ?? 0);
            $_SESSION['admin_approved'] = (int) ($user['admin_approved'] ?? 0);
            $_SESSION['is_active'] = (int) ($user['is_active'] ?? 0);
            if (!empty($user['role'])) {
                $_SESSION['role'] = $user['role'];
            }

            if (!(int) ($user['email_verified'] ?? 0)) {
                $_SESSION['verification_user_id'] = $userId;
                unset($_SESSION['pending_admin_approval']);
                return '../auth/verify_email.php';
            }

            unset($_SESSION['verification_user_id']);

            if (!(int) ($user['admin_approved'] ?? 0)) {
                $_SESSION['pending_admin_approval'] = true;
                return '../auth/pending_approval.php';
            }

            unset($_SESSION['pending_admin_approval']);

            if (!(int) ($user['is_active'] ?? 0)) {
                return '../auth/account_deactivated.php';
            }

            if (!$requireSubscription) {
                return null;
            }

            $role = strtolower((string) ($user['role'] ?? ''));
            if ($role !== 'student') {
                return null;
            }

            if (!function_exists('isSubscriptionSystemEnabled')) {
                $subscriptionFunctions = __DIR__ . '/subscription_functions.php';
                if (file_exists($subscriptionFunctions)) {
                    require_once $subscriptionFunctions;
                }
            }

            $subscriptionSystemEnabled = function_exists('isSubscriptionSystemEnabled') ? isSubscriptionSystemEnabled() : false;
            $activationRequired = getSystemSetting('subscription_activation_required', 'false') === 'true';
            if (!$subscriptionSystemEnabled || !$activationRequired) {
                return null;
            }

            $stmt = $db->prepare("SELECT COUNT(*) FROM user_subscriptions WHERE user_id = ? AND status = 'active' AND end_date >= CURDATE()");
            $stmt->execute([$userId]);
            $hasActiveSubscription = (int) $stmt->fetchColumn() > 0;
            $_SESSION['has_active_subscription'] = $hasActiveSubscription ? 1 : 0;

            return $hasActiveSubscription ? null : '../student/subscription.php?error=subscription_required';
        } catch (Exception $e) {
            $_SESSION['verification_user_id'] = $userId;
            if (EnvLoader::isDebug()) {
                error_log("resolveActivationRedirectTarget: Error for user $userId: " . $e->getMessage());
            }
            return '../auth/verify_email.php';
        }
    }
}

if (!function_exists('requireVerifiedActiveAccount')) {
    function requireVerifiedActiveAccount()
    {
        checkMaintenanceMode();

        $isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest';

        if (!SessionManager::isLoggedIn()) {
            if ($isAjax) {
                header('Content-Type: application/json');
                http_response_code(401);
                echo json_encode(['success' => false, 'message' => 'Session expired. Please login again.', 'redirect' => '../auth/login.php']);
                exit;
            }

            header('Location: ../auth/login.php');
            exit;
        }

        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && function_exists('requireCSRFToken')) {
            requireCSRFToken();
        }

        $redirectTarget = resolveActivationRedirectTarget($_SESSION['user_id'] ?? 0, false);
        if ($redirectTarget === null) {
            return;
        }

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
}

function requireLogin()
{
    // Check maintenance mode first (before login check)
    checkMaintenanceMode();

    // Debug logging only in development — never dump full session (tokens/PII).
    if (EnvLoader::isDebug()) {
        error_log('requireLogin called. isLoggedIn: ' . (SessionManager::isLoggedIn() ? 'true' : 'false')
            . ' role=' . (string) ($_SESSION['role'] ?? ''));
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
            $_SESSION['redirect_after_activation'] = $_SERVER['REQUEST_URI'] ?? '';

            $userId = $_SESSION['user_id'] ?? 0;
            $redirectTarget = resolveActivationRedirectTarget($userId, true);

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
    $currentPath = (string) ($_SERVER['PHP_SELF'] ?? ($_SERVER['SCRIPT_NAME'] ?? ''));
    $currentScript = basename($currentPath);
    $currentDir = dirname($currentPath !== '' ? $currentPath : '/');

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
