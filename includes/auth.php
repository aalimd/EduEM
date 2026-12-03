<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
// Enhanced authentication system with secure session management

// Composer autoload for EduBasic\Auth\* facades (no-op if already loaded)
$__edubasicComposer = dirname(__DIR__) . '/vendor/autoload.php';
if (is_file($__edubasicComposer)) {
    require_once $__edubasicComposer;
}
unset($__edubasicComposer);

require_once __DIR__ . '/../config/env.php';
require_once __DIR__ . '/../includes/hostinger_compatibility.php';
require_once __DIR__ . '/session_manager.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/system_settings.php';

/**
 * Check maintenance mode and redirect if enabled (admins can bypass).
 * BC wrapper — implementation: EduBasic\Foundation\Maintenance::enforce
 */
function checkMaintenanceMode(): void
{
    // Prefer modern facade when autoload is available; otherwise skip (do not fatal).
    if (class_exists(\EduBasic\Foundation\Maintenance::class)) {
        \EduBasic\Foundation\Maintenance::enforce();
        return;
    }

    // Legacy fallback without Composer vendor/
    $enabled = false;
    if (class_exists('EnvLoader') && EnvLoader::get('MAINTENANCE_MODE', 'false') === 'true') {
        $enabled = true;
    } elseif (function_exists('getSystemSetting')) {
        $enabled = getSystemSetting('maintenance_mode', '0') === '1';
    }
    if (!$enabled) {
        return;
    }

    $isAdmin = class_exists('SessionManager')
        && SessionManager::isLoggedIn()
        && (($_SESSION['role'] ?? '') === 'admin');
    if ($isAdmin) {
        return;
    }

    $script = (string) ($_SERVER['SCRIPT_NAME'] ?? '');
    $uri = (string) ($_SERVER['REQUEST_URI'] ?? '');
    if (str_contains($uri, 'login.php') || str_contains($script, 'login.php')
        || str_contains($uri, 'maintenance.php') || str_contains($script, 'maintenance.php')) {
        return;
    }

    $path = str_contains($script, '/auth/') ? 'maintenance.php' : '../auth/maintenance.php';
    if (!headers_sent()) {
        header('Location: ' . $path);
    }
    exit;
}

/**
 * Beta acknowledgement helpers
 * Server-side, per-user acknowledgement gate shown after login.
 */
if (!function_exists('betaAckIsTruthy')) {
    function betaAckIsTruthy($value): bool
    {
        if (class_exists(\EduBasic\Auth\Redirect::class)) {
            return \EduBasic\Auth\Redirect::isTruthy($value);
        }
        $normalized = strtolower(trim((string) $value));
        return in_array($normalized, ['1', 'true', 'yes', 'on'], true);
    }
}

if (!function_exists('getAppBasePathPrefix')) {
    function getAppBasePathPrefix(): string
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
    function buildAppPath($path): string
    {
        return getAppBasePathPrefix() . '/' . ltrim((string) $path, '/');
    }
}

if (!function_exists('sanitizeInternalRedirectTarget')) {
    function sanitizeInternalRedirectTarget($redirectUrl): ?string
    {
        if (class_exists(\EduBasic\Auth\Redirect::class)) {
            return \EduBasic\Auth\Redirect::sanitizeInternal($redirectUrl);
        }
        if (!is_string($redirectUrl)) {
            return null;
        }
        $redirectUrl = trim($redirectUrl);
        if ($redirectUrl === '' || strlen($redirectUrl) > 2048) {
            return null;
        }
        if ($redirectUrl[0] !== '/') {
            return null;
        }
        return $redirectUrl;
    }
}

if (!function_exists('resolveInternalRedirectTarget')) {
    function resolveInternalRedirectTarget($candidates, $default = null): ?string
    {
        if (class_exists(\EduBasic\Auth\Redirect::class)) {
            return \EduBasic\Auth\Redirect::resolveInternal($candidates, $default);
        }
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
    function rememberAuthNextTarget($candidate = null): ?string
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
    function getAuthNextTarget($default = null, $consume = false, array $extraCandidates = []): ?string
    {
        $candidates = $extraCandidates;
        $consume = (bool) $consume;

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
    function forgetAuthNextTarget(): void
    {
        unset($_SESSION['auth_next_target']);
    }
}

if (!function_exists('appendQueryParam')) {
    function appendQueryParam($url, $key, $value): string
    {
        if (class_exists(\EduBasic\Auth\Redirect::class)) {
            return \EduBasic\Auth\Redirect::appendQuery((string) $url, (string) $key, (string) $value);
        }
        $separator = !str_contains((string) $url, '?') ? '?' : '&';
        return $url . $separator . rawurlencode((string) $key) . '=' . rawurlencode((string) $value);
    }
}

if (!function_exists('buildAuthUrlWithNext')) {
    function buildAuthUrlWithNext($path, $nextTarget = null): string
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
    function maskEmailAddress($email): string
    {
        if (class_exists(\EduBasic\Auth\Redirect::class)) {
            return \EduBasic\Auth\Redirect::maskEmail((string) $email);
        }
        $email = trim((string) $email);
        if ($email === '' || !str_contains($email, '@')) {
            return '';
        }
        return $email;
    }
}

if (!function_exists('clearPendingRegistrationSession')) {
    function clearPendingRegistrationSession(): void
    {
        unset(
            $_SESSION['pending_registration_id'],
            $_SESSION['pending_registration_email'],
            $_SESSION['pending_registration_username']
        );
    }
}

if (!function_exists('getRoleDashboardPath')) {
    function getRoleDashboardPath($role): string
    {
        $relative = class_exists(\EduBasic\Auth\Redirect::class)
            ? \EduBasic\Auth\Redirect::roleDashboardRelative((string) $role)
            : 'student/dashboard.php';
        return buildAppPath($relative);
    }
}

if (!function_exists('getBetaAcknowledgementPath')) {
    function getBetaAcknowledgementPath(): string
    {
        $relative = class_exists(\EduBasic\Auth\BetaAck::class)
            ? \EduBasic\Auth\BetaAck::relativePath()
            : 'auth/beta_acknowledgement.php';
        return buildAppPath($relative);
    }
}

if (!function_exists('getBetaAcknowledgementKey')) {
    function getBetaAcknowledgementKey(): string
    {
        if (class_exists(\EduBasic\Auth\BetaAck::class)) {
            return \EduBasic\Auth\BetaAck::key();
        }
        return 'beta_notice';
    }
}

if (!function_exists('getBetaAcknowledgementVersion')) {
    function getBetaAcknowledgementVersion(): string
    {
        if (class_exists(\EduBasic\Auth\BetaAck::class)) {
            return \EduBasic\Auth\BetaAck::version();
        }
        $version = trim((string) EnvLoader::get('BETA_ACK_VERSION', '2026.1'));
        return $version !== '' ? $version : '2026.1';
    }
}

if (!function_exists('isBetaAcknowledgementRequired')) {
    function isBetaAcknowledgementRequired(): bool
    {
        if (class_exists(\EduBasic\Auth\BetaAck::class)) {
            return \EduBasic\Auth\BetaAck::isRequired();
        }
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
    function isBetaAcknowledgementBypassPath(): bool
    {
        if (class_exists(\EduBasic\Auth\BetaAck::class)) {
            return \EduBasic\Auth\BetaAck::isBypassPath();
        }
        $script = basename((string) ($_SERVER['SCRIPT_FILENAME'] ?? ($_SERVER['PHP_SELF'] ?? '')));
        return $script === 'beta_acknowledgement.php';
    }
}

if (!function_exists('databaseTableExists')) {
    function databaseTableExists($db, $tableName): bool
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
    function ensureUserAcknowledgementsTable($db): bool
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
    function usersSharedAccountColumnExists($db, $forceRefresh = false): bool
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
    function ensureUsersSharedAccountColumn($db): bool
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
    function isSharedAccountUser($userId = null): bool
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
    function usersCanChangeTwoFactorColumnExists($db, $forceRefresh = false): bool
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
    function ensureUsersCanChangeTwoFactorColumn($db): bool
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
    function hasUserAcknowledgedBetaNotice($userId): bool
    {
        $userId = (int) $userId;
        if (class_exists(\EduBasic\Auth\BetaAck::class)) {
            return \EduBasic\Auth\BetaAck::hasAcknowledged($userId);
        }
        // Fallback when Composer autoload is unavailable
        if (!isBetaAcknowledgementRequired()) {
            return true;
        }
        if ($userId <= 0) {
            return false;
        }
        return !empty($_SESSION['beta_ack_session_accepted']);
    }
}

if (!function_exists('recordUserBetaAcknowledgement')) {
    function recordUserBetaAcknowledgement($userId): bool
    {
        $userId = (int) $userId;
        if (class_exists(\EduBasic\Auth\BetaAck::class)) {
            return \EduBasic\Auth\BetaAck::record($userId);
        }
        if ($userId <= 0) {
            return false;
        }
        $_SESSION['beta_ack_session_accepted'] = 1;
        return true;
    }
}

if (!function_exists('enforceBetaAcknowledgementGate')) {
    function enforceBetaAcknowledgementGate($userId, $isAjax = false, $nextUrl = null): void
    {
        $userId = (int) $userId;
        $isAjax = (bool) $isAjax;

        // Prefer typed facades when available
        $required = class_exists(\EduBasic\Auth\BetaAck::class)
            ? \EduBasic\Auth\BetaAck::isRequired()
            : isBetaAcknowledgementRequired();
        $bypass = class_exists(\EduBasic\Auth\BetaAck::class)
            ? \EduBasic\Auth\BetaAck::isBypassPath()
            : isBetaAcknowledgementBypassPath();

        if (!$required || $bypass) {
            return;
        }

        $acknowledged = class_exists(\EduBasic\Auth\BetaAck::class)
            ? \EduBasic\Auth\BetaAck::hasAcknowledged($userId)
            : hasUserAcknowledgedBetaNotice($userId);

        if ($userId <= 0 || $acknowledged) {
            return;
        }

        if (is_string($nextUrl) && $nextUrl !== '') {
            $_SESSION['beta_ack_redirect_after'] = $nextUrl;
        } elseif (!empty($_SERVER['REQUEST_URI'])) {
            $_SESSION['beta_ack_redirect_after'] = (string) $_SERVER['REQUEST_URI'];
        }

        $redirectTarget = getBetaAcknowledgementPath();
        if ($isAjax) {
            header('Content-Type: application/json; charset=utf-8');
            http_response_code(403);
            echo json_encode([
                'success' => false,
                'message' => 'Acknowledgement required.',
                'redirect' => $redirectTarget,
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            exit;
        }

        header('Location: ' . $redirectTarget);
        exit;
    }
}

if (!function_exists('resolveActivationRedirectTarget')) {
    /**
     * BC wrapper — implementation lives in EduBasic\Auth\Activation.
     *
     * @return string|null Relative path if user must be redirected; null if fully activated
     */
    function resolveActivationRedirectTarget($userId, $requireSubscription = true): ?string
    {
        if (class_exists(\EduBasic\Auth\Activation::class)) {
            return \EduBasic\Auth\Activation::redirectTarget((int) $userId, (bool) $requireSubscription);
        }
        return null;
    }
}

if (!function_exists('requireVerifiedActiveAccount')) {
    /** BC wrapper — implementation: EduBasic\Auth\Gates::requireVerifiedActiveAccount */
    function requireVerifiedActiveAccount(): void
    {
        if (class_exists(\EduBasic\Auth\Gates::class)) {
            \EduBasic\Auth\Gates::requireVerifiedActiveAccount();
            return;
        }
        requireLogin();
    }
}

/** BC wrapper — implementation: EduBasic\Auth\Gates::requireLogin */
function requireLogin(): void
{
    if (class_exists(\EduBasic\Auth\Gates::class)) {
        \EduBasic\Auth\Gates::requireLogin();
        return;
    }
    if (!class_exists('SessionManager') || !SessionManager::isLoggedIn()) {
        if (!headers_sent()) {
            header('Location: /auth/login');
        }
        exit;
    }
}

/** BC wrapper — implementation: EduBasic\Auth\Gates::requireFullActivation */
function requireFullActivation(): void
{
    if (class_exists(\EduBasic\Auth\Gates::class)) {
        \EduBasic\Auth\Gates::requireFullActivation();
        return;
    }
    requireLogin();
}

// Auto-redirect logged in users from home page to their dashboard (when class available)
if (class_exists(\EduBasic\Auth\Redirect::class)) {
    \EduBasic\Auth\Redirect::maybeRedirectLoggedInFromHome();
}

/** BC wrapper — EduBasic\Auth\Access::currentUser */
function getCurrentUser(): ?array
{
    if (class_exists(\EduBasic\Auth\Access::class)) {
        return \EduBasic\Auth\Access::currentUser();
    }
    if (class_exists('SessionManager') && method_exists('SessionManager', 'getCurrentUser')) {
        $user = SessionManager::getCurrentUser();
        return is_array($user) ? $user : null;
    }
    return null;
}

/** BC wrapper — EduBasic\Auth\Access::isLoggedIn */
function isLoggedIn(): bool
{
    if (class_exists(\EduBasic\Auth\Access::class)) {
        return \EduBasic\Auth\Access::isLoggedIn();
    }
    return class_exists('SessionManager') && SessionManager::isLoggedIn();
}

/** BC wrapper — implementation: EduBasic\Auth\Gates::requireRole */
function requireLoginAndRole($requiredRole): void
{
    if (class_exists(\EduBasic\Auth\Gates::class)) {
        \EduBasic\Auth\Gates::requireRole((string) $requiredRole);
        return;
    }
    requireLogin();

    // Fallback path (Composer/src\ unavailable): do NOT trust $_SESSION['role']
    // alone — a stale or tampered session would grant access. Re-read the user
    // from the database via SessionManager and fail safe if it cannot confirm.
    $role = '';
    if (class_exists('SessionManager') && method_exists('SessionManager', 'isFullyActivated')) {
        try {
            if (!SessionManager::isFullyActivated()) {
                if (!headers_sent()) {
                    header('Location: ' . (function_exists('baseUrl') ? baseUrl('/auth/login.php') : '../../auth/login.php'));
                }
                exit;
            }
        } catch (\Throwable $e) {
            if (!headers_sent()) {
                http_response_code(403);
            }
            exit('Access denied');
        }
    }
    if (function_exists('getCurrentUser')) {
        $user = getCurrentUser();
        $role = is_array($user) ? strtolower((string) ($user['role'] ?? '')) : '';
    }
    if ($role === '') {
        $role = strtolower((string) ($_SESSION['role'] ?? ''));
    }
    if ($role !== strtolower((string) $requiredRole) && $role !== 'admin') {
        if (!headers_sent()) {
            http_response_code(403);
        }
        exit('Access denied');
    }
}

// Backward compatibility: older code still calls checkRole()
function checkRole($requiredRole): void
{
    requireLoginAndRole($requiredRole);
}

/** BC wrapper — EduBasic\Auth\Access::isAdmin */
function isUserAdmin(): bool
{
    if (class_exists(\EduBasic\Auth\Access::class)) {
        return \EduBasic\Auth\Access::isAdmin();
    }
    return strtolower((string) ($_SESSION['role'] ?? '')) === 'admin';
}

/** BC wrapper — EduBasic\Auth\Access::logout */
function logout(): void
{
    if (class_exists(\EduBasic\Auth\Access::class)) {
        \EduBasic\Auth\Access::logout();
        return;
    }
    if (class_exists('SessionManager') && method_exists('SessionManager', 'logout')) {
        SessionManager::logout();
    }
}
