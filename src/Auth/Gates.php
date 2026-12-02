<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

namespace EduBasic\Auth;

/**
 * Auth page gates (login / activation / role).
 *
 * Owns the orchestration formerly inline in includes/auth.php
 * (requireLogin, requireFullActivation, requireVerifiedActiveAccount,
 * requireLoginAndRole). Legacy functions are thin BC wrappers.
 */
final class Gates
{
    /**
     * Detect XMLHttpRequest (legacy X-Requested-With header).
     */
    public static function isAjaxRequest(): bool
    {
        $hdr = $_SERVER['HTTP_X_REQUESTED_WITH'] ?? '';
        return is_string($hdr) && strtolower($hdr) === 'xmlhttprequest';
    }

    /**
     * Relative dashboard path used by requireLoginAndRole redirects.
     * Preserves the legacy `../{role}/dashboard.php` shape.
     */
    public static function roleDashboardPath(string $role): string
    {
        $role = strtolower($role);
        $map = [
            'admin' => '../admin/dashboard.php',
            'supervisor' => '../supervisor/dashboard.php',
            'instructor' => '../instructor/dashboard.php',
            'mentor' => '../mentor/dashboard.php',
            'student' => '../student/dashboard.php',
        ];
        return $map[$role] ?? '../student/dashboard.php';
    }

    public static function requireLogin(): void
    {
        self::ensureDependencies();
        self::runMaintenanceCheck();
        self::debug(
            'requireLogin called. isLoggedIn: ' . (Access::isLoggedIn() ? 'true' : 'false')
            . ' role=' . (string) ($_SESSION['role'] ?? '')
        );

        $isAjax = self::isAjaxRequest();
        if (!Access::isLoggedIn()) {
            self::denyLogin($isAjax);
        }

        self::enforcePostCsrf();
        self::runBetaGate($isAjax);
    }

    /**
     * Login + email/admin/active + (for students) subscription when required.
     */
    public static function requireFullActivation(): void
    {
        self::ensureDependencies();
        self::runMaintenanceCheck();
        self::debug(
            'requireFullActivation called. isLoggedIn: ' . (Access::isLoggedIn() ? 'true' : 'false')
        );

        $isAjax = self::isAjaxRequest();
        if (!Access::isLoggedIn()) {
            self::denyLogin($isAjax);
        }

        self::enforcePostCsrf();

        try {
            $isActivated = class_exists('SessionManager')
                ? (bool) \SessionManager::isFullyActivated()
                : false;

            $userId = (int) ($_SESSION['user_id'] ?? 0);
            self::debug(
                'requireFullActivation: Checking user ' . ($userId > 0 ? (string) $userId : 'not set')
                . ', isActivated: ' . ($isActivated ? 'true' : 'false')
            );

            if (!$isActivated) {
                $_SESSION['redirect_after_activation'] = (string) ($_SERVER['REQUEST_URI'] ?? '');
                $redirectTarget = Activation::redirectTarget($userId, true)
                    ?? Activation::PATH_VERIFY_EMAIL;
                self::denyActivation($isAjax, $redirectTarget);
            }

            self::debug(
                'requireFullActivation: User ' . (string) ($_SESSION['user_id'] ?? '')
                . ' is fully activated - allowing access'
            );
            self::runBetaGate($isAjax);
        } catch (\Throwable $e) {
            self::debug(
                'requireFullActivation: Critical error - forcing verification for user '
                . (string) ($_SESSION['user_id'] ?? '') . ': ' . $e->getMessage()
            );
            if (isset($_SESSION['user_id'])) {
                $_SESSION['verification_user_id'] = $_SESSION['user_id'];
            }
            self::denyActivation($isAjax, Activation::PATH_VERIFY_EMAIL);
        }
    }

    /**
     * Login + verified/active account (subscription NOT required).
     */
    public static function requireVerifiedActiveAccount(): void
    {
        self::ensureDependencies();
        self::runMaintenanceCheck();

        $isAjax = self::isAjaxRequest();
        if (!Access::isLoggedIn()) {
            self::denyLogin($isAjax);
        }

        self::enforcePostCsrf();

        $redirectTarget = Activation::redirectTarget((int) ($_SESSION['user_id'] ?? 0), false);
        if ($redirectTarget === null) {
            return;
        }

        self::denyActivation($isAjax, $redirectTarget);
    }

    public static function requireRole(string $role): void
    {
        self::requireLogin();

        // Re-verify the user is still active/verified/approved and re-read role from
        // the database; do not trust only $_SESSION. A deactivated/demoted admin loses
        // access. `isFullyActivated` re-syncs session from `users`.
        try {
            if (class_exists(\SessionManager::class) && \SessionManager::isLoggedIn()) {
                $stillActive = \SessionManager::isFullyActivated();
                if (!$stillActive) {
                    self::denyActivation(self::isAjaxRequest(), \EduBasic\Auth\Activation::PATH_VERIFY_EMAIL);
                }
            }
        } catch (\Throwable $e) {
            self::denyLogin(self::isAjaxRequest());
        }

        $user = Access::currentUser();
        $userRole = is_array($user) ? (string) ($user['role'] ?? '') : '';
        if ($user === null || ($userRole !== $role && $userRole !== 'admin')) {
            $target = self::roleDashboardPath($userRole !== '' ? $userRole : 'student');
            if (!headers_sent()) {
                header('Location: ' . $target);
            }
            exit;
        }
    }

    public static function requireAdmin(): void
    {
        self::requireRole('admin');
    }

    public static function requireStudent(): void
    {
        self::requireRole('student');
    }

    /**
     * @return never
     */
    public static function denyLogin(bool $isAjax): void
    {
        self::deny(
            $isAjax,
            401,
            'Session expired. Please login again.',
            Activation::PATH_LOGIN
        );
    }

    /**
     * @return never
     */
    public static function denyActivation(bool $isAjax, string $redirectTarget): void
    {
        self::deny(
            $isAjax,
            403,
            'Account verification required.',
            $redirectTarget
        );
    }

    /**
     * Shared JSON/HTML deny used by login and activation gates.
     *
     * @return never
     */
    public static function deny(bool $isAjax, int $status, string $message, string $redirect): void
    {
        if ($isAjax) {
            if (!headers_sent()) {
                header('Content-Type: application/json; charset=utf-8');
                http_response_code($status);
            }
            echo json_encode([
                'success' => false,
                'message' => $message,
                'redirect' => $redirect,
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            exit;
        }

        if (!headers_sent()) {
            header('Location: ' . $redirect);
        }
        exit;
    }

    public static function enforcePostCsrf(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && function_exists('requireCSRFToken')) {
            requireCSRFToken();
        }
    }

    private static function runMaintenanceCheck(): void
    {
        if (class_exists(\EduBasic\Foundation\Maintenance::class)) {
            \EduBasic\Foundation\Maintenance::enforce();
            return;
        }
        if (function_exists('checkMaintenanceMode')) {
            checkMaintenanceMode();
        }
    }

    private static function runBetaGate(bool $isAjax): void
    {
        if (function_exists('enforceBetaAcknowledgementGate')) {
            enforceBetaAcknowledgementGate(
                (int) ($_SESSION['user_id'] ?? 0),
                $isAjax,
                $_SERVER['REQUEST_URI'] ?? null
            );
        }
    }

    private static function debug(string $message): void
    {
        if (class_exists('EnvLoader') && \EnvLoader::isDebug()) {
            error_log($message);
        }
    }

    /**
     * Load auth.php for SessionManager / beta helpers only.
     * Does not re-enter requireLogin (wrappers call into this class).
     */
    private static function ensureDependencies(): void
    {
        if (class_exists('SessionManager') && function_exists('enforceBetaAcknowledgementGate')) {
            return;
        }
        $auth = dirname(__DIR__, 2) . '/includes/auth.php';
        if (is_file($auth)) {
            require_once $auth;
        }
    }
}
