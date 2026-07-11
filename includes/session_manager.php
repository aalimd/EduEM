<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Enhanced Session Management System
 * Provides secure session handling for the Edu platform
 * Compatible with Hostinger shared hosting
 */

require_once __DIR__ . '/../config/env.php';
require_once __DIR__ . '/session_optimizer.php';
require_once __DIR__ . '/security.php';

class SessionManager
{
    private static $initialized = false;
    private static $initializationFailed = false;
    private const DB_TOUCH_INTERVAL_SECONDS = 60;

    private static function shouldLogDebug(): bool
    {
        return EnvLoader::isDebug() && PHP_SAPI !== 'cli';
    }

    /**
     * Normalize an IP address for storage in VARCHAR(45) DB fields.
     * Uses the shared getClientIP() helper so proxy headers are only trusted
     * when TRUST_PROXY_HEADERS is explicitly enabled.
     */
    private static function getClientIpForStorage(): string
    {
        if (function_exists('getClientIP')) {
            $ip = (string) getClientIP();
            if ($ip !== '' && filter_var($ip, FILTER_VALIDATE_IP)) {
                return $ip;
            }
        }

        $remote = trim((string) ($_SERVER['REMOTE_ADDR'] ?? ''));
        return filter_var($remote, FILTER_VALIDATE_IP) ? $remote : 'unknown';
    }

    /**
     * Initialize secure session configuration
     */
    public static function initialize(): bool
    {
        // Prevent multiple initializations
        if (self::$initialized) {
            return true;
        }

        try {
            // Check if headers have already been sent (HTML output occurred)
            if (headers_sent($file, $line)) {
                $errorMsg = "Session initialization failed: Headers already sent at {$file}:{$line}. Session configuration must happen before any HTML output.";
                error_log($errorMsg);

                if (self::shouldLogDebug()) {
                    throw new RuntimeException($errorMsg);
                }

                // In production, set a flag to prevent session-dependent operations
                self::$initialized = false;
                self::$initializationFailed = true;
                return false;
            }

            // Optimization: Check if session is already active before doing anything else
            if (session_status() === PHP_SESSION_ACTIVE) {
                self::$initialized = true;
                return true;
            }

            if (session_status() !== PHP_SESSION_ACTIVE) {
                // Configure session settings only once
                $sessionPath = ini_get('session.save_path');

                // Determine if we need custom session path
                $isLocal = EnvLoader::isLocal();
                $isHostinger = EnvLoader::isHostinger();

                if (empty($sessionPath) || !is_writable($sessionPath)) {
                    if ($isLocal) {
                        // Local: Use project-specific session directory
                        $possiblePaths = [
                            __DIR__ . '/../tmp/sessions',
                            sys_get_temp_dir() . '/edu_sessions',
                            sys_get_temp_dir()
                        ];
                    } else {
                        // Hostinger: Try multiple paths
                        $possiblePaths = [
                            $_SERVER['DOCUMENT_ROOT'] . '/../tmp/sessions',
                            sys_get_temp_dir() . '/sessions',
                            '/tmp/sessions',
                            ini_get('upload_tmp_dir') . '/sessions',
                            __DIR__ . '/../tmp/sessions',
                            sys_get_temp_dir() // Fallback to system temp
                        ];

                        // Try to get user home directory for Hostinger
                        if (function_exists('get_current_user')) {
                            $currentUser = get_current_user();
                            if ($currentUser) {
                                array_unshift($possiblePaths, "/home/$currentUser/tmp/sessions");
                            }
                        }
                    }

                    foreach ($possiblePaths as $path) {
                        if (is_dir($path) && is_writable($path)) {
                            $sessionPath = $path;
                            break;
                        } elseif (@mkdir($path, 0755, true) && is_writable($path)) {
                            $sessionPath = $path;
                            break;
                        }
                    }

                    // Fallback to default if no writable path found
                    if (empty($sessionPath) || !is_writable($sessionPath)) {
                        $sessionPath = sys_get_temp_dir();
                    }
                }

                // Only set session path if it's writable
                if (is_writable($sessionPath) || @mkdir($sessionPath, 0755, true)) {
                    session_save_path($sessionPath);
                }

                // Session security settings
                @ini_set('session.use_strict_mode', 1);
                ini_set('session.cookie_httponly', 1);
                ini_set('session.use_only_cookies', 1);

                // Use Secure cookies whenever the current request is HTTPS (works behind proxies too).
                $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ||
                    (!empty($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https') ||
                    (!empty($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443);
                ini_set('session.cookie_secure', $isHttps ? 1 : 0);

                // Lax is compatible with payment/email redirect flows; CSRF is enforced server-side for POST.
                ini_set('session.cookie_samesite', 'Lax');
                ini_set('session.gc_maxlifetime', 1800);
                ini_set('session.cookie_lifetime', 0);
                ini_set('session.gc_probability', 1);
                ini_set('session.gc_divisor', 100);

                // PHP 7.1+ uses CSPRNG for session IDs natively.
                // Do not set removed options (session.hash_function / session.entropy_length).

                session_start();

                // Regenerate session ID on first visit
                if (!isset($_SESSION['initiated'])) {
                    @session_regenerate_id(true);
                    $_SESSION['initiated'] = true;
                    $_SESSION['created'] = time();
                    $_SESSION['last_regeneration'] = time();
                }
            }

            // Regenerate session ID every 15 minutes, but skip if an operation is in progress
            if (
                isset($_SESSION['last_regeneration']) &&
                time() - $_SESSION['last_regeneration'] > 900 &&
                !isset($_SESSION['operation_in_progress'])
            ) {
                @session_regenerate_id(true);
                $_SESSION['last_regeneration'] = time();
            }

            // Try persistent token if no active session user
            if (!isset($_SESSION['user_id'])) {
                self::tryPersistentLogin();
            }

            // Session timeout check
            self::checkSessionTimeout();

            self::$initialized = true;
            if (self::shouldLogDebug()) {
                error_log("Session initialized successfully");
            }
            return true;
        } catch (Exception $e) {
            if (self::shouldLogDebug()) {
                error_log("Session initialization error: " . $e->getMessage());
            }
            // Don't throw the exception, allow the application to continue
            return false;
        }
    }

    /**
     * Attempt to restore a session from a "Remember Me" persistent token cookie.
     * Must enforce the same activation gates as password login (no disabled-account bypass).
     */
    private static function tryPersistentLogin()
    {
        $token = $_COOKIE['persistent_token'] ?? '';
        if ($token === '' || !function_exists('getDB')) {
            return;
        }

        // Reject obviously invalid token shapes early.
        if (!preg_match('/^[a-f0-9]{64}$/i', $token)) {
            if (function_exists('setSecureCookie')) {
                setSecureCookie('persistent_token', '', time() - 3600, '/', true);
            }
            return;
        }

        $tokenHash = hash('sha256', $token);
        try {
            $db = getDB();
            if (!$db) {
                return;
            }

            $stmt = $db->prepare("
                SELECT
                    u.id, u.username, u.email, u.role, u.first_name, u.last_name,
                    u.is_active, u.email_verified, u.admin_approved, u.password
                FROM persistent_tokens pt
                JOIN users u ON u.id = pt.user_id
                WHERE pt.token_hash = ? AND pt.expires_at > NOW()
                LIMIT 1
            ");
            $stmt->execute([$tokenHash]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            // Always consume the presented token (one-time) to reduce replay window.
            $db->prepare("DELETE FROM persistent_tokens WHERE token_hash = ?")->execute([$tokenHash]);

            if (!$row) {
                if (function_exists('setSecureCookie')) {
                    setSecureCookie('persistent_token', '', time() - 3600, '/', true);
                }
                return;
            }

            // Same gates as interactive login — do not restore banned/unverified accounts.
            if (
                (int) ($row['is_active'] ?? 0) !== 1
                || (int) ($row['email_verified'] ?? 0) !== 1
                || (int) ($row['admin_approved'] ?? 0) !== 1
            ) {
                // Wipe any remaining tokens for this user.
                $db->prepare("DELETE FROM persistent_tokens WHERE user_id = ?")->execute([(int) $row['id']]);
                if (function_exists('setSecureCookie')) {
                    setSecureCookie('persistent_token', '', time() - 3600, '/', true);
                }
                error_log('Persistent login blocked for inactive/unverified user_id=' . (int) $row['id']);
                return;
            }

            // Rotate remember-me token after successful validation.
            $newToken = bin2hex(random_bytes(32));
            $newHash = hash('sha256', $newToken);
            $expiresAt = date('Y-m-d H:i:s', time() + 86400 * 30);
            $db->prepare("INSERT INTO persistent_tokens (user_id, token_hash, expires_at, created_at) VALUES (?, ?, ?, NOW())")
                ->execute([(int) $row['id'], $newHash, $expiresAt]);
            if (function_exists('setSecureCookie')) {
                setSecureCookie('persistent_token', $newToken, time() + 86400 * 30, '/', true);
            } else {
                setcookie('persistent_token', $newToken, time() + 86400 * 30, '/', '', !empty($_SERVER['HTTPS']), true);
            }

            // Full login path (session regenerate + session row + consistent session keys).
            unset($row['password']);
            self::login($row);
        } catch (Exception $e) {
            error_log('Persistent token login failed: ' . $e->getMessage());
        }
    }

    /**
     * Check for session timeout
     */
    private static function checkSessionTimeout()
    {
        $timeout = 1800; // 30 minutes

        if (isset($_SESSION['last_activity'])) {
            if (time() - $_SESSION['last_activity'] > $timeout) {
                // Set cookie to show timeout message on login page
                if (function_exists('setSecureCookie')) {
                    setSecureCookie('session_timeout', '1', time() + 60, '/', false);
                } else {
                    setcookie('session_timeout', '1', time() + 60, '/');
                }
                self::destroy();
                return false;
            }
        }

        $_SESSION['last_activity'] = time();
        return true;
    }

    /**
     * Keep the "sessions" database table in sync with the active PHP session.
     * This enables admin session monitoring + server-side invalidation.
     *
     * Returns false if the DB session was invalidated (e.g., admin revoked it).
     */
    private static function touchDbSession($force = false)
    {
        // Some entrypoints include SessionManager before db.php is loaded.
        if (!function_exists('getDB')) {
            return true;
        }

        if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
            return true;
        }

        $now = time();
        $lastTouch = (int) ($_SESSION['db_session_last_touch'] ?? 0);
        if (!$force && $lastTouch > 0 && ($now - $lastTouch) < self::DB_TOUCH_INTERVAL_SECONDS) {
            return true;
        }

        $userId = (int) $_SESSION['user_id'];
        $sessionRowId = (int) ($_SESSION['session_id'] ?? 0);
        $sessionToken = session_id();
        $ipAddress = self::getClientIpForStorage();
        $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';

        try {
            $db = getDB();
            if (!$db) {
                return true;
            }

            // If we have a DB session id, ensure it's still active.
            if ($sessionRowId > 0) {
                $stmt = $db->prepare("SELECT is_active FROM sessions WHERE id = ? AND user_id = ? LIMIT 1");
                $stmt->execute([$sessionRowId, $userId]);
                $row = $stmt->fetch(PDO::FETCH_ASSOC);
                $isActive = $row ? (int) ($row['is_active'] ?? 0) : 0;

                if ($isActive !== 1) {
                    // Admin invalidated this session (or row was deleted).
                    self::destroy();
                    return false;
                }

                // Update heartbeat and keep token/ip/ua in sync.
                $stmt = $db->prepare("
                    UPDATE sessions
                    SET session_token = ?, ip_address = ?, user_agent = ?, last_activity = NOW(), is_active = 1
                    WHERE id = ? AND user_id = ?
                ");
                $stmt->execute([$sessionToken, $ipAddress, $userAgent, $sessionRowId, $userId]);
            } else {
                // Older sessions might not have a DB row yet. Create one.
                $stmt = $db->prepare("
                    INSERT INTO sessions (user_id, session_token, ip_address, user_agent, login_time, last_activity, is_active)
                    VALUES (?, ?, ?, ?, NOW(), NOW(), 1)
                ");
                $stmt->execute([$userId, $sessionToken, $ipAddress, $userAgent]);
                $_SESSION['session_id'] = (int) $db->lastInsertId();
            }

            $_SESSION['db_session_last_touch'] = $now;
        } catch (Exception $e) {
            // Never break auth if session tracking fails.
            error_log("Session DB sync error: " . $e->getMessage());
        }

        return true;
    }

    /**
     * Safely destroy session
     */
    public static function destroy(): void
    {
        if (self::shouldLogDebug()) {
            error_log("Destroying session");
        }

        // Best-effort: mark DB session inactive (if session tracking is enabled).
        try {
            if (function_exists('getDB') && session_status() == PHP_SESSION_ACTIVE) {
                $sessionRowId = (int) ($_SESSION['session_id'] ?? 0);
                $userId = (int) ($_SESSION['user_id'] ?? 0);
                if ($sessionRowId > 0 && $userId > 0) {
                    $db = getDB();
                    if ($db) {
                        $stmt = $db->prepare("UPDATE sessions SET is_active = 0, last_activity = NOW() WHERE id = ? AND user_id = ?");
                        $stmt->execute([$sessionRowId, $userId]);
                    }
                }
            }
        } catch (Exception $e) {
            error_log("Failed to mark DB session inactive: " . $e->getMessage());
        }

        // Clean up persistent token cookie
        if (isset($_COOKIE['persistent_token'])) {
            $oldToken = $_COOKIE['persistent_token'];
            $oldHash = hash('sha256', $oldToken);
            try {
                if (function_exists('getDB')) {
                    $db = getDB();
                    if ($db) {
                        $db->prepare("DELETE FROM persistent_tokens WHERE token_hash = ?")->execute([$oldHash]);
                    }
                }
            } catch (Exception $e) {
                error_log("Failed to delete persistent token: " . $e->getMessage());
            }
            if (function_exists('setSecureCookie')) {
                setSecureCookie('persistent_token', '', time() - 3600, '/', true);
            } else {
                setcookie('persistent_token', '', time() - 3600, '/');
            }
            unset($_COOKIE['persistent_token']);
        }

        if (session_status() == PHP_SESSION_ACTIVE) {
            $_SESSION = array();

            // Delete session cookie
            if (ini_get("session.use_cookies")) {
                $params = session_get_cookie_params();
                if (function_exists('setSecureCookie')) {
                    setSecureCookie(session_name(), '', time() - 42000, $params['path'] ?? '/', true);
                } else {
                    setcookie(
                        session_name(),
                        '',
                        time() - 42000,
                        $params["path"],
                        $params["domain"],
                        $params["secure"],
                        $params["httponly"]
                    );
                }
            }

            session_destroy();
        }

        // Reset initialized flag
        self::$initialized = false;
    }

    /**
     * Regenerate session ID securely
     */
    public static function regenerateId(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
            $_SESSION['last_regeneration'] = time();
        }
    }

    /**
     * Set secure session variable
     */
    public static function set(string $key, mixed $value): void
    {
        self::initialize();
        $_SESSION[$key] = $value;
    }

    /**
     * Get session variable safely
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        self::initialize();
        return array_key_exists($key, $_SESSION) ? $_SESSION[$key] : $default;
    }

    /**
     * Check if user is logged in
     */
    public static function isLoggedIn(): bool
    {
        if (self::$initializationFailed) {
            error_log("Session check failed: Session was not initialized due to headers already sent");
            return false;
        }
        self::initialize();
        $isLoggedIn = isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
        if ($isLoggedIn) {
            $isLoggedIn = self::touchDbSession() === true;
        }
        if (self::shouldLogDebug()) {
            error_log("isLoggedIn check: " . ($isLoggedIn ? 'true' : 'false'));
        }
        return $isLoggedIn;
    }

    /**
     * Check if user is fully activated (email verified and account active)
     * CRITICAL: This function MUST return false for ANY unverified user
     * @param int|null $userId User ID to check (optional, uses session if not provided)
     * @return bool True if user is fully activated
     */
    public static function isFullyActivated($userId = null): bool
    {
        // CRITICAL: If not logged in, definitely not activated
        if ($userId === null) {
            if (!self::isLoggedIn()) {
                if (self::shouldLogDebug()) {
                    error_log("isFullyActivated: User not logged in");
                }
                return false;
            }
            $userId = $_SESSION['user_id'];
        }

        // Validate user ID
        if (!is_numeric($userId) || $userId <= 0) {
            if (self::shouldLogDebug()) {
                error_log("Invalid user ID in isFullyActivated: " . $userId);
            }
            return false;
        }

        try {
            $db = getDB();
            if (!$db) {
                // CRITICAL: Database connection failed - force verification
                if (self::shouldLogDebug()) {
                    error_log("Database connection failed in isFullyActivated for user $userId - forcing verification");
                }
                return false;
            }

            $activationFields = 'email_verified, admin_approved, is_active, role';
            $sharedColumnAvailable = function_exists('ensureUsersSharedAccountColumn')
                ? ensureUsersSharedAccountColumn($db)
                : false;
            if ($sharedColumnAvailable) {
                $activationFields .= ', is_shared_account';
            }
            $stmt = $db->prepare("SELECT {$activationFields} FROM users WHERE id = ?");
            $stmt->execute([$userId]);
            $user = $stmt->fetch();

            if (!$user) {
                if (self::shouldLogDebug()) {
                    error_log("User $userId not found in database");
                }
                return false;
            }

            $_SESSION['email_verified'] = (int) $user['email_verified'];
            $_SESSION['admin_approved'] = (int) $user['admin_approved'];
            $_SESSION['is_active'] = (int) $user['is_active'];
            if ($sharedColumnAvailable) {
                $_SESSION['is_shared_account'] = (int) ($user['is_shared_account'] ?? 0);
            }
            if (!empty($user['role'])) {
                $_SESSION['role'] = $user['role'];
            }

            // CRITICAL: Check if user is fully activated
            if (!$user['email_verified']) {
                if (self::shouldLogDebug()) {
                    error_log("isFullyActivated: Email verification required for user $userId");
                }
                return false;
            }

            if (!$user['admin_approved']) {
                if (self::shouldLogDebug()) {
                    error_log("isFullyActivated: Admin approval required for user $userId");
                }
                return false;
            }

            if (!$user['is_active']) {
                if (self::shouldLogDebug()) {
                    error_log("isFullyActivated: Account activation required for user $userId");
                }
                return false;
            }

            $role = $user['role'] ?? ($_SESSION['role'] ?? null);
            if ($role === 'student') {
                if (!function_exists('isSubscriptionSystemEnabled')) {
                    $subscriptionFunctions = __DIR__ . '/subscription_functions.php';
                    if (file_exists($subscriptionFunctions)) {
                        require_once $subscriptionFunctions;
                    }
                }

                $subscriptionSystemEnabled = function_exists('isSubscriptionSystemEnabled') ? isSubscriptionSystemEnabled() : false;
                $activationRequired = function_exists('getSystemSetting') ? (getSystemSetting('subscription_activation_required', 'false') === 'true') : false;
                if ($subscriptionSystemEnabled && $activationRequired) {
                    $stmt = $db->prepare("SELECT COUNT(*) FROM user_subscriptions WHERE user_id = ? AND status = 'active' AND end_date >= CURDATE()");
                    $stmt->execute([$userId]);
                    $hasActiveSubscription = (int) $stmt->fetchColumn() > 0;
                    $_SESSION['has_active_subscription'] = $hasActiveSubscription ? 1 : 0;
                    if (!$hasActiveSubscription) {
                        if (self::shouldLogDebug()) {
                            error_log("isFullyActivated: Active subscription required for user $userId");
                        }
                        return false;
                    }
                }
            }

            // CRITICAL: All checks passed - user is fully activated
            if (self::shouldLogDebug()) {
                error_log("isFullyActivated: User $userId is fully activated");
            }
            return true;

        } catch (Exception $e) {
            // CRITICAL: ANY error forces verification
            if (self::shouldLogDebug()) {
                error_log("Critical error in isFullyActivated for user $userId: " . $e->getMessage());
            }
            return false;
        }
    }

    /**
     * Get current user data
     * @return array<string, mixed>|null
     */
    public static function getCurrentUser(): ?array
    {
        if (!self::isLoggedIn()) {
            return null;
        }

        $user = [
            'id' => $_SESSION['user_id'] ?? null,
            'username' => $_SESSION['username'] ?? null,
            'email' => $_SESSION['email'] ?? null,
            'first_name' => $_SESSION['first_name'] ?? null,
            'last_name' => $_SESSION['last_name'] ?? null,
            'role' => $_SESSION['role'] ?? null,
            'is_active' => $_SESSION['is_active'] ?? null,
            'is_shared_account' => $_SESSION['is_shared_account'] ?? 0
        ];

        if (self::shouldLogDebug()) {
            error_log('getCurrentUser: id=' . (int) ($user['id'] ?? 0) . ' role=' . (string) ($user['role'] ?? ''));
        }
        return $user;
    }

    /**
     * Login user securely
     * @param array<string, mixed> $user
     */
    public static function login($user): void
    {
        self::initialize();

        $previousSessionRowId = (int) ($_SESSION['session_id'] ?? 0);
        $previousUserId = (int) ($_SESSION['user_id'] ?? 0);

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }

        unset($_SESSION['session_id']);

        // Set user session data - ensure all required fields are present
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['email'] = $user['email'] ?? null;
        $_SESSION['first_name'] = $user['first_name'];
        $_SESSION['last_name'] = $user['last_name'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['is_active'] = $user['is_active'] ?? 1;
        $_SESSION['email_verified'] = $user['email_verified'] ?? 0;
        $_SESSION['admin_approved'] = $user['admin_approved'] ?? 0;
        $_SESSION['is_shared_account'] = (int) ($user['is_shared_account'] ?? 0);
        $_SESSION['beta_ack_session_accepted'] = 0;
        $_SESSION['login_time'] = time();
        $_SESSION['last_activity'] = time();

        // Update last_login in database
        try {
            $db = getDB();
            if ($db) {
                if ($previousSessionRowId > 0 && $previousUserId > 0) {
                    $stmt = $db->prepare("UPDATE sessions SET is_active = 0, last_activity = NOW() WHERE id = ? AND user_id = ?");
                    $stmt->execute([$previousSessionRowId, $previousUserId]);
                }

                $stmt = $db->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
                $stmt->execute([$user['id']]);

                // Record session in sessions table for admin monitoring
                $sessionToken = session_id();
                $ipAddress = self::getClientIpForStorage();
                $userAgent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';

                $stmt = $db->prepare("INSERT INTO sessions (user_id, session_token, ip_address, user_agent, login_time, last_activity, is_active) VALUES (?, ?, ?, ?, NOW(), NOW(), 1)");
                $stmt->execute([$user['id'], $sessionToken, $ipAddress, $userAgent]);

                $_SESSION['session_id'] = $db->lastInsertId();
            }
        } catch (Exception $e) {
            error_log("Failed to update last_login for user " . $user['id'] . ": " . $e->getMessage());
        }

        // Log login for security and audit (use trusted IP helper, not raw proxy headers)
        require_once 'audit_log.php';
        $auditIp = function_exists('getClientIP') ? getClientIP() : (string) ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
        AuditLog::logAuth('login_success', $user['id'], [
            'username' => $user['username'],
            'role' => $user['role'],
            'ip_address' => $auditIp
        ]);

        if (self::shouldLogDebug()) {
            error_log("User login: " . $user['username'] . " (ID: " . $user['id'] . ") from IP: " . $auditIp
                . " - email_verified: " . ($user['email_verified'] ?? 'not set')
                . ", admin_approved: " . ($user['admin_approved'] ?? 'not set')
                . ", is_active: " . ($user['is_active'] ?? 'not set'));
        }
    }

    /**
     * Logout user securely
     */
    public static function logout(): void
    {
        if (self::isLoggedIn()) {
            $userId = $_SESSION['user_id'] ?? null;
            $username = $_SESSION['username'] ?? 'unknown';

            // Log logout for audit
            if ($userId) {
                require_once 'audit_log.php';
                $auditIp = function_exists('getClientIP') ? getClientIP() : (string) ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
                AuditLog::logAuth('logout', $userId, [
                    'username' => $username,
                    'ip_address' => $auditIp
                ]);
            }

            if (self::shouldLogDebug()) {
                error_log("User logout: " . $username . " from IP: " . ($_SERVER['REMOTE_ADDR'] ?? 'unknown'));
            }
        }

        self::destroy();
    }
}

// Note: Session initialization is handled in auth.php to prevent conflicts
// Do not auto-initialize here as it can cause issues with include order
?>
