<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

namespace EduBasic\Auth;

/**
 * Beta acknowledgement configuration helpers.
 * Session/DB persistence stays in includes/auth.php for now.
 */
final class BetaAck
{
    public const ACK_KEY = 'beta_notice';

    public const DEFAULT_VERSION = '2026.1';

    public static function key(): string
    {
        return self::ACK_KEY;
    }

    public static function version(): string
    {
        $version = '';
        if (class_exists('EnvLoader')) {
            $version = trim((string) \EnvLoader::get('BETA_ACK_VERSION', self::DEFAULT_VERSION));
        }
        return $version !== '' ? $version : self::DEFAULT_VERSION;
    }

    public static function isRequired(): bool
    {
        if (class_exists('EnvLoader')) {
            $env = \EnvLoader::get('BETA_ACK_REQUIRED', null);
            if ($env !== null && $env !== '') {
                return Redirect::isTruthy($env);
            }
        }

        if (function_exists('getSystemSetting')) {
            $setting = getSystemSetting('beta_ack_required', null);
            if ($setting !== null) {
                return Redirect::isTruthy($setting);
            }
        }

        // Legacy default: required
        return true;
    }

    public static function isBypassPath(?string $scriptFilename = null): bool
    {
        $script = $scriptFilename;
        if ($script === null || $script === '') {
            $script = (string) ($_SERVER['SCRIPT_FILENAME'] ?? ($_SERVER['PHP_SELF'] ?? ''));
        }
        return basename($script) === 'beta_acknowledgement.php';
    }

    public static function relativePath(): string
    {
        return 'auth/beta_acknowledgement.php';
    }

    /**
     * Whether the user has acknowledged the current beta notice.
     * Mirrors hasUserAcknowledgedBetaNotice() behavior.
     */
    public static function hasAcknowledged(int $userId): bool
    {
        if (!self::isRequired()) {
            return true;
        }
        if ($userId <= 0) {
            return false;
        }

        if (function_exists('isSharedAccountUser') && isSharedAccountUser($userId)) {
            return !empty($_SESSION['beta_ack_session_accepted']);
        }

        try {
            if (!function_exists('getDB')) {
                return !empty($_SESSION['beta_ack_session_accepted']);
            }
            $db = getDB();
            if (
                !$db instanceof \PDO
                || !function_exists('ensureUserAcknowledgementsTable')
                || !ensureUserAcknowledgementsTable($db)
            ) {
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
            $stmt->execute([$userId, self::key(), self::version()]);
            return (bool) $stmt->fetchColumn();
        } catch (\Throwable $e) {
            error_log('Error checking beta acknowledgement: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Persist beta acknowledgement (session fallback when table missing).
     * Mirrors recordUserBetaAcknowledgement() behavior.
     */
    public static function record(int $userId): bool
    {
        if ($userId <= 0) {
            return false;
        }

        if (function_exists('isSharedAccountUser') && isSharedAccountUser($userId)) {
            $_SESSION['beta_ack_session_accepted'] = 1;
            return true;
        }

        try {
            if (!function_exists('getDB')) {
                $_SESSION['beta_ack_session_accepted'] = 1;
                return true;
            }
            $db = getDB();
            if (
                !$db instanceof \PDO
                || !function_exists('ensureUserAcknowledgementsTable')
                || !ensureUserAcknowledgementsTable($db)
            ) {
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
                self::key(),
                self::version(),
                (string) ($_SERVER['REMOTE_ADDR'] ?? ''),
                substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255),
            ]);
        } catch (\Throwable $e) {
            error_log('Error recording beta acknowledgement: ' . $e->getMessage());
            return false;
        }
    }
}
