<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

namespace EduBasic\Auth;

/**
 * Account activation / verification gate.
 *
 * Owns the redirect decision tree formerly inline in
 * resolveActivationRedirectTarget(). Legacy BC wrapper in includes/auth.php
 * delegates here so behavior stays identical for all call sites.
 */
final class Activation
{
    public const PATH_LOGIN = '../auth/login.php';
    public const PATH_VERIFY_EMAIL = '../auth/verify_email.php';
    public const PATH_PENDING_APPROVAL = '../auth/pending_approval.php';
    public const PATH_DEACTIVATED = '../auth/account_deactivated.php';
    public const PATH_SUBSCRIPTION_REQUIRED = '../student/subscription.php?error=subscription_required';

    /**
     * Full gate: load user, sync session flags, return redirect path or null.
     *
     * @return string|null Relative redirect path if blocked; null if fully activated
     */
    public static function redirectTarget(int $userId, bool $requireSubscription = true): ?string
    {
        if ($userId <= 0) {
            return self::PATH_LOGIN;
        }

        try {
            $db = self::pdo();
            if ($db === null) {
                self::flagVerificationSession($userId);
                self::debugLog("resolveActivationRedirectTarget: Database connection failed for user $userId");
                return self::PATH_VERIFY_EMAIL;
            }

            $stmt = $db->prepare(
                'SELECT email_verified, admin_approved, is_active, role FROM users WHERE id = ? LIMIT 1'
            );
            $stmt->execute([$userId]);
            $user = $stmt->fetch(\PDO::FETCH_ASSOC) ?: null;

            if (!is_array($user) || $user === []) {
                self::flagVerificationSession($userId);
                self::debugLog("resolveActivationRedirectTarget: User $userId not found");
                return self::PATH_VERIFY_EMAIL;
            }

            self::syncSessionFromUser($user, $userId);

            $subscriptionGate = false;
            $hasActiveSubscription = false;

            // Match legacy: only evaluate subscription after identity/active checks would pass,
            // and only for students when subscription is requested.
            if ($requireSubscription
                && (int) ($user['email_verified'] ?? 0)
                && (int) ($user['admin_approved'] ?? 0)
                && (int) ($user['is_active'] ?? 0)
            ) {
                $role = strtolower((string) ($user['role'] ?? ''));
                if ($role === 'student') {
                    $subscriptionGate = self::isSubscriptionActivationRequired();
                    if ($subscriptionGate) {
                        $hasActiveSubscription = self::userHasActiveSubscription($db, $userId);
                        $_SESSION['has_active_subscription'] = $hasActiveSubscription ? 1 : 0;
                    }
                }
            }

            return self::decideFromUserRow(
                $user,
                $requireSubscription,
                $subscriptionGate,
                $hasActiveSubscription
            );
        } catch (\Throwable $e) {
            self::flagVerificationSession($userId);
            self::debugLog(
                'resolveActivationRedirectTarget: Error for user ' . $userId . ': ' . $e->getMessage()
            );
            return self::PATH_VERIFY_EMAIL;
        }
    }

    /**
     * Pure decision tree from a loaded user row + subscription context.
     * Does not touch the database. Session flag sync is caller's responsibility
     * when using the full redirectTarget() path.
     *
     * @param array<string, mixed> $user
     * @return string|null Redirect path, or null if the account may proceed
     */
    public static function decideFromUserRow(
        array $user,
        bool $requireSubscription,
        bool $subscriptionGateEnabled,
        bool $hasActiveSubscription
    ): ?string {
        if (!(int) ($user['email_verified'] ?? 0)) {
            return self::PATH_VERIFY_EMAIL;
        }

        if (!(int) ($user['admin_approved'] ?? 0)) {
            return self::PATH_PENDING_APPROVAL;
        }

        if (!(int) ($user['is_active'] ?? 0)) {
            return self::PATH_DEACTIVATED;
        }

        if (!$requireSubscription) {
            return null;
        }

        $role = strtolower((string) ($user['role'] ?? ''));
        if ($role !== 'student') {
            return null;
        }

        if (!$subscriptionGateEnabled) {
            return null;
        }

        return $hasActiveSubscription ? null : self::PATH_SUBSCRIPTION_REQUIRED;
    }

    public static function isFullyActivated(int $userId, bool $requireSubscription = false): bool
    {
        return self::redirectTarget($userId, $requireSubscription) === null;
    }

    /**
     * Mirror session flags from a users-table row (same as legacy body).
     *
     * @param array<string, mixed> $user
     * @param int|null $userId User being checked (used for verification_user_id)
     */
    public static function syncSessionFromUser(array $user, ?int $userId = null): void
    {
        $_SESSION['email_verified'] = (int) ($user['email_verified'] ?? 0);
        $_SESSION['admin_approved'] = (int) ($user['admin_approved'] ?? 0);
        $_SESSION['is_active'] = (int) ($user['is_active'] ?? 0);
        if (!empty($user['role'])) {
            $_SESSION['role'] = $user['role'];
        }

        if (!(int) ($user['email_verified'] ?? 0)) {
            $vid = $userId ?? (int) ($_SESSION['user_id'] ?? 0);
            if ($vid > 0) {
                $_SESSION['verification_user_id'] = $vid;
            }
            unset($_SESSION['pending_admin_approval']);
            return;
        }

        unset($_SESSION['verification_user_id']);

        if (!(int) ($user['admin_approved'] ?? 0)) {
            $_SESSION['pending_admin_approval'] = true;
            return;
        }

        unset($_SESSION['pending_admin_approval']);
    }

    /**
     * Whether subscription system + activation-required setting force a plan for students.
     */
    public static function isSubscriptionActivationRequired(): bool
    {
        self::ensureSubscriptionHelpers();

        $subscriptionSystemEnabled = function_exists('isSubscriptionSystemEnabled')
            ? (bool) isSubscriptionSystemEnabled()
            : false;

        $activationRequired = false;
        if (function_exists('getSystemSetting')) {
            $activationRequired = getSystemSetting('subscription_activation_required', 'false') === 'true';
        }

        return $subscriptionSystemEnabled && $activationRequired;
    }

    public static function userHasActiveSubscription(\PDO $db, int $userId): bool
    {
        $stmt = $db->prepare(
            "SELECT COUNT(*) FROM user_subscriptions
             WHERE user_id = ? AND status = 'active' AND end_date >= CURDATE()"
        );
        $stmt->execute([$userId]);
        return (int) $stmt->fetchColumn() > 0;
    }

    /**
     * @param array<string, mixed> $user
     */
    private static function flagVerificationSession(int $userId): void
    {
        $_SESSION['verification_user_id'] = $userId;
    }

    private static function pdo(): ?\PDO
    {
        if (!function_exists('getDB')) {
            return null;
        }
        $db = getDB();
        return $db instanceof \PDO ? $db : null;
    }

    private static function ensureSubscriptionHelpers(): void
    {
        if (function_exists('isSubscriptionSystemEnabled')) {
            return;
        }
        $path = dirname(__DIR__, 2) . '/includes/subscription_functions.php';
        if (is_file($path)) {
            require_once $path;
        }
    }

    private static function debugLog(string $message): void
    {
        if (class_exists('EnvLoader') && \EnvLoader::isDebug()) {
            error_log($message);
        }
    }
}
