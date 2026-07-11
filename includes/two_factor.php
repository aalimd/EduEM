<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Two-Factor Authentication Helper
 * - Email OTP (legacy)
 * - Authenticator app TOTP (Google/Microsoft/Authy) + QR barcode setup
 */

require_once __DIR__ . '/../config/env.php';
require_once __DIR__ . '/email_functions.php';
require_once __DIR__ . '/totp.php';

class TwoFactorAuth
{
    /** Code validity in minutes */
    const CODE_EXPIRY_MINUTES = 10;

    /** Maximum verification attempts before lockout */
    const MAX_ATTEMPTS = 5;

    /** Lockout duration in seconds after max attempts */
    const LOCKOUT_DURATION = 900; // 15 minutes

    /** Global 2FA modes */
    const MODE_PER_USER = 'per_user';
    const MODE_ALL_ON = 'all_on';
    const MODE_ALL_OFF = 'all_off';

    /** Number of one-time backup codes issued with an authenticator */
    const BACKUP_CODE_COUNT = 10;

    /** Length (characters) of each backup code */
    const BACKUP_CODE_LENGTH = 10;

    /** Alphabet for backup codes (no ambiguous 0/O/1/I/L) */
    const BACKUP_CODE_ALPHABET = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

    /**
     * Normalize 2FA mode into a supported value.
     */
    private static function normalizeMode($mode)
    {
        $mode = strtolower(trim((string) $mode));
        $allowed = [self::MODE_PER_USER, self::MODE_ALL_ON, self::MODE_ALL_OFF];
        return in_array($mode, $allowed, true) ? $mode : self::MODE_PER_USER;
    }

    /**
     * Read global 2FA mode.
     *
     * @return string One of: per_user, all_on, all_off
     */
    public static function getGlobalMode()
    {
        if (class_exists('EnvLoader')) {
            $envMode = EnvLoader::get('TWO_FACTOR_MODE', null);
            if ($envMode !== null && $envMode !== '') {
                return self::normalizeMode($envMode);
            }
        }

        if (function_exists('getSystemSetting')) {
            return self::normalizeMode(getSystemSetting('two_factor_mode', self::MODE_PER_USER));
        }
        return self::MODE_PER_USER;
    }

    /**
     * Update global 2FA mode.
     *
     * @param string $mode
     * @return bool
     */
    public static function setGlobalMode($mode)
    {
        $mode = self::normalizeMode($mode);

        // Preferred path via shared helper.
        if (function_exists('updateSystemSetting')) {
            $ok = updateSystemSetting(
                'two_factor_mode',
                $mode,
                'Global two-factor authentication mode (per_user|all_on|all_off)'
            );
            if ($ok && function_exists('clearSystemSettingsCache')) {
                clearSystemSettingsCache();
            }
            return (bool) $ok;
        }

        // Fallback direct DB path.
        try {
            if (!function_exists('getDB')) {
                return false;
            }
            $db = getDB();
            if (!$db) {
                return false;
            }
            $stmt = $db->prepare("
                INSERT INTO system_settings (setting_key, setting_value, setting_description, updated_at)
                VALUES ('two_factor_mode', ?, 'Global two-factor authentication mode (per_user|all_on|all_off)', NOW())
                ON DUPLICATE KEY UPDATE
                    setting_value = VALUES(setting_value),
                    setting_description = VALUES(setting_description),
                    updated_at = NOW()
            ");
            $ok = $stmt->execute([$mode]);
            if ($ok && function_exists('clearSystemSettingsCache')) {
                clearSystemSettingsCache();
            }
            return (bool) $ok;
        } catch (Exception $e) {
            error_log("TwoFactorAuth::setGlobalMode failed: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Generate a 6-digit OTP and store it in the database for the given user.
     *
     * @param PDO $db  Database connection
     * @param int $userId
     * @return string|false  The generated code, or false on failure
     */
    public static function generateAndStoreCode($db, $userId)
    {
        try {
            $code = str_pad(random_int(100000, 999999), 6, '0', STR_PAD_LEFT);
            $expiresAt = date('Y-m-d H:i:s', strtotime('+' . self::CODE_EXPIRY_MINUTES . ' minutes'));

            $stmt = $db->prepare("UPDATE users SET two_factor_code = ?, two_factor_expires_at = ? WHERE id = ?");
            $stmt->execute([$code, $expiresAt, $userId]);

            return $code;
        } catch (Exception $e) {
            error_log("TwoFactorAuth::generateAndStoreCode failed: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Send the OTP code to the user's email address.
     *
     * @param string $email     Recipient email
     * @param string $firstName User's first name
     * @param string $code      The 6-digit code
     * @return bool  True if email was sent successfully
     */
    public static function sendCode($email, $firstName, $code)
    {
        $bodyHtml = "
            <p>You are receiving this email because a login attempt was made on your account with Two-Factor Authentication enabled.</p>
            <p>Your verification code is:</p>
            <div style=\"font-size:32px;font-weight:700;letter-spacing:8px;background:#eef2ff;border-radius:12px;padding:16px 24px;display:inline-block;color:#1e40af;margin:16px 0;\">"
            . htmlspecialchars($code, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') .
            "</div>
            <p>This code will expire in <strong>" . self::CODE_EXPIRY_MINUTES . " minutes</strong>.</p>
            <p style=\"color:#64748b;font-size:13px;\">If you did not attempt to log in, please change your password immediately as someone may know your credentials.</p>";

        $message = function_exists('buildEmailLayout')
            ? buildEmailLayout(
                'Two-Factor Authentication',
                'Hello ' . htmlspecialchars($firstName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),
                $bodyHtml,
                '',
                '',
                '#1e40af',
                'Your 2FA verification code'
            )
            : $bodyHtml;

        return sendEmail(
            $email,
            'Your Login Verification Code - ' . getAppBrandName(),
            $message
        );
    }

    /**
     * Verify the submitted OTP code against the stored code.
     *
     * @param PDO    $db     Database connection
     * @param int    $userId
     * @param string $code   The code submitted by the user
     * @return array  ['success' => bool, 'error' => string|null]
     */
    public static function verifyCode($db, $userId, $code)
    {
        try {
            // Check rate limiting for 2FA attempts
            if (function_exists('checkRateLimit')) {
                require_once __DIR__ . '/security.php';
                $rateLimitKey = "2fa_verify_{$userId}";
                if (!checkRateLimit($rateLimitKey, self::MAX_ATTEMPTS, self::LOCKOUT_DURATION)) {
                    return [
                        'success' => false,
                        'error' => 'Too many verification attempts. Please wait 15 minutes and try again.'
                    ];
                }
            }

            $stmt = $db->prepare("SELECT two_factor_code, two_factor_expires_at FROM users WHERE id = ?");
            $stmt->execute([$userId]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$user) {
                return ['success' => false, 'error' => 'User not found.'];
            }

            if (empty($user['two_factor_code'])) {
                return ['success' => false, 'error' => 'No verification code found. Please request a new one.'];
            }

            // Check expiry
            if (strtotime($user['two_factor_expires_at']) < time()) {
                // Clear expired code
                self::clearCode($db, $userId);
                return ['success' => false, 'error' => 'Verification code has expired. Please request a new one.'];
            }

            // Compare codes (timing-safe)
            $cleanStored = trim((string) $user['two_factor_code']);
            $cleanInput = trim((string) $code);

            if (!hash_equals($cleanStored, $cleanInput)) {
                return ['success' => false, 'error' => 'Invalid verification code. Please try again.'];
            }

            // Code is valid — clear it so it cannot be reused
            self::clearCode($db, $userId);

            // Reset rate limit on success
            if (function_exists('resetRateLimit')) {
                resetRateLimit("2fa_verify_{$userId}");
            }

            return ['success' => true, 'error' => null];
        } catch (Exception $e) {
            error_log("TwoFactorAuth::verifyCode failed: " . $e->getMessage());
            return ['success' => false, 'error' => 'Verification failed. Please try again.'];
        }
    }

    /**
     * Clear the stored OTP code for a user.
     */
    public static function clearCode($db, $userId)
    {
        try {
            $stmt = $db->prepare("UPDATE users SET two_factor_code = NULL, two_factor_expires_at = NULL WHERE id = ?");
            $stmt->execute([$userId]);
        } catch (Exception $e) {
            error_log("TwoFactorAuth::clearCode failed: " . $e->getMessage());
        }
    }

    /**
     * Check whether 2FA is enabled for a given user.
     *
     * @param PDO $db
     * @param int $userId
     * @return bool
     */
    public static function isEnabled($db, $userId)
    {
        try {
            $stmt = $db->prepare("SELECT two_factor_enabled FROM users WHERE id = ?");
            $stmt->execute([$userId]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            return $row && (int) $row['two_factor_enabled'] === 1;
        } catch (Exception $e) {
            error_log("TwoFactorAuth::isEnabled failed: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Check whether user is allowed to change their own 2FA preference.
     * Falls back to allowed when legacy schema does not include can_change_2fa.
     *
     * @param PDO $db
     * @param int $userId
     * @return bool
     */
    public static function canUserChangePreference($db, $userId)
    {
        try {
            $userId = (int) $userId;
            if ($userId <= 0) {
                return false;
            }

            $columnExists = false;
            if (function_exists('usersCanChangeTwoFactorColumnExists')) {
                $columnExists = usersCanChangeTwoFactorColumnExists($db);
            } else {
                $columnStmt = $db->query("SHOW COLUMNS FROM users LIKE 'can_change_2fa'");
                $columnExists = (bool) $columnStmt->fetch(PDO::FETCH_ASSOC);
            }

            // Backward compatibility: if column doesn't exist yet, keep current behavior.
            if (!$columnExists) {
                return true;
            }

            $stmt = $db->prepare("SELECT can_change_2fa FROM users WHERE id = ? LIMIT 1");
            $stmt->execute([$userId]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$row) {
                return false;
            }

            return (int) ($row['can_change_2fa'] ?? 1) === 1;
        } catch (Exception $e) {
            error_log("TwoFactorAuth::canUserChangePreference failed: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Toggle 2FA on or off for a user.
     *
     * @param PDO  $db
     * @param int  $userId
     * @param bool $enabled
     * @return bool  True on success
     */
    public static function setEnabled($db, $userId, $enabled)
    {
        try {
            $value = $enabled ? 1 : 0;
            $stmt = $db->prepare("UPDATE users SET two_factor_enabled = ? WHERE id = ?");
            $stmt->execute([$value, $userId]);

            return true;
        } catch (Exception $e) {
            error_log("TwoFactorAuth::setEnabled failed: " . $e->getMessage());
            return false;
        }
    }

    // ═══════════════════════════════════════════════════════════
    // Authenticator app (TOTP) support
    // ═══════════════════════════════════════════════════════════

    /**
     * Ensure TOTP columns exist (idempotent, safe on shared hosting).
     */
    public static function ensureTotpSchema($db): bool
    {
        static $done = false;
        if ($done) {
            return true;
        }
        try {
            $cols = [];
            $stmt = $db->query('SHOW COLUMNS FROM users');
            foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
                $cols[strtolower((string) $row['Field'])] = true;
            }
            if (empty($cols['totp_secret'])) {
                $db->exec("ALTER TABLE users ADD COLUMN totp_secret VARCHAR(64) NULL DEFAULT NULL");
            }
            if (empty($cols['totp_enabled'])) {
                $db->exec("ALTER TABLE users ADD COLUMN totp_enabled TINYINT(1) NOT NULL DEFAULT 0");
            }
            if (empty($cols['totp_confirmed_at'])) {
                $db->exec("ALTER TABLE users ADD COLUMN totp_confirmed_at DATETIME NULL DEFAULT NULL");
            }
            if (empty($cols['totp_backup_codes'])) {
                $db->exec("ALTER TABLE users ADD COLUMN totp_backup_codes TEXT NULL DEFAULT NULL");
            }
            $done = true;
            return true;
        } catch (Exception $e) {
            error_log('TwoFactorAuth::ensureTotpSchema failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Whether authenticator-app TOTP is enabled and confirmed for the user.
     */
    public static function isTotpEnabled($db, int $userId): bool
    {
        try {
            self::ensureTotpSchema($db);
            $stmt = $db->prepare('SELECT totp_enabled, totp_secret FROM users WHERE id = ? LIMIT 1');
            $stmt->execute([$userId]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            return $row
                && (int) ($row['totp_enabled'] ?? 0) === 1
                && !empty($row['totp_secret']);
        } catch (Exception $e) {
            error_log('TwoFactorAuth::isTotpEnabled failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Login requires a second factor (email OTP and/or authenticator).
     */
    public static function isRequiredForUser($db, $userId)
    {
        $userId = (int) $userId;
        $mode = self::getGlobalMode();
        if ($mode === self::MODE_ALL_OFF) {
            // Still honor confirmed authenticator if user enabled it? No — all_off wins.
            return false;
        }
        if (self::isTotpEnabled($db, $userId)) {
            return true;
        }
        if ($mode === self::MODE_ALL_ON) {
            return true; // email OTP path when TOTP not set
        }
        return self::isEnabled($db, $userId);
    }

    /**
     * Which challenge to present after password: totp | email | none
     */
    public static function getChallengeMethod($db, int $userId): string
    {
        if (!self::isRequiredForUser($db, $userId)) {
            return 'none';
        }
        if (self::isTotpEnabled($db, $userId)) {
            return 'totp';
        }
        return 'email';
    }

    /**
     * Start TOTP enrollment: store pending secret (not enabled until confirmed).
     * @return array{secret:string,otpauth:string,qr_url:string,manual_key:string}|false
     */
    public static function beginTotpSetup($db, int $userId, string $accountLabel, string $issuer = ''): array|false
    {
        try {
            self::ensureTotpSchema($db);
            $secret = Totp::generateSecret();
            $issuer = $issuer !== '' ? $issuer : (function_exists('getAppBrandName') ? getAppBrandName() : 'EduBasic');
            $otpauth = Totp::getProvisioningUri($secret, $accountLabel, $issuer);

            // Not enabled yet — only store secret pending confirmation
            $stmt = $db->prepare('UPDATE users SET totp_secret = ?, totp_enabled = 0, totp_confirmed_at = NULL WHERE id = ?');
            $stmt->execute([$secret, $userId]);

            return [
                'secret' => $secret,
                'otpauth' => $otpauth,
                'qr_url' => Totp::getQrImageUrl($otpauth, 220),
                'manual_key' => Totp::formatSecretForDisplay($secret),
            ];
        } catch (Exception $e) {
            error_log('TwoFactorAuth::beginTotpSetup failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Confirm setup with a valid authenticator code → enable TOTP.
     */
    public static function confirmTotpSetup($db, int $userId, string $code): array
    {
        try {
            self::ensureTotpSchema($db);
            $stmt = $db->prepare('SELECT totp_secret FROM users WHERE id = ? LIMIT 1');
            $stmt->execute([$userId]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$row || empty($row['totp_secret'])) {
                return ['success' => false, 'error' => 'No authenticator setup in progress. Start setup again.'];
            }
            if (!Totp::verify((string) $row['totp_secret'], $code)) {
                return ['success' => false, 'error' => 'Invalid authenticator code. Check the app clock and try again.'];
            }
            $stmt = $db->prepare('UPDATE users SET totp_enabled = 1, totp_confirmed_at = NOW() WHERE id = ?');
            $stmt->execute([$userId]);
            return ['success' => true, 'error' => null];
        } catch (Exception $e) {
            error_log('TwoFactorAuth::confirmTotpSetup failed: ' . $e->getMessage());
            return ['success' => false, 'error' => 'Could not confirm authenticator setup.'];
        }
    }

    /**
     * Disable authenticator app 2FA (clears secret).
     */
    public static function disableTotp($db, int $userId): bool
    {
        try {
            self::ensureTotpSchema($db);
            $stmt = $db->prepare('UPDATE users SET totp_secret = NULL, totp_enabled = 0, totp_confirmed_at = NULL WHERE id = ?');
            $stmt->execute([$userId]);
            return true;
        } catch (Exception $e) {
            error_log('TwoFactorAuth::disableTotp failed: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Verify a TOTP code at login.
     */
    public static function verifyTotpCode($db, int $userId, string $code): array
    {
        try {
            self::ensureTotpSchema($db);
            if (function_exists('checkRateLimit')) {
                require_once __DIR__ . '/security.php';
                $rateLimitKey = "2fa_totp_{$userId}";
                if (!checkRateLimit($rateLimitKey, self::MAX_ATTEMPTS, self::LOCKOUT_DURATION)) {
                    return [
                        'success' => false,
                        'error' => 'Too many verification attempts. Please wait 15 minutes and try again.',
                    ];
                }
            }

            $stmt = $db->prepare('SELECT totp_secret, totp_enabled FROM users WHERE id = ? LIMIT 1');
            $stmt->execute([$userId]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$row || (int) ($row['totp_enabled'] ?? 0) !== 1 || empty($row['totp_secret'])) {
                return ['success' => false, 'error' => 'Authenticator is not enabled for this account.'];
            }
            if (!Totp::verify((string) $row['totp_secret'], $code)) {
                return ['success' => false, 'error' => 'Invalid authenticator code. Please try again.'];
            }
            if (function_exists('resetRateLimit')) {
                resetRateLimit("2fa_totp_{$userId}");
            }
            return ['success' => true, 'error' => null];
        } catch (Exception $e) {
            error_log('TwoFactorAuth::verifyTotpCode failed: ' . $e->getMessage());
            return ['success' => false, 'error' => 'Verification failed. Please try again.'];
        }
    }

    /**
     * Status payload for profile UI.
     */
    public static function getTotpStatus($db, int $userId): array
    {
        self::ensureTotpSchema($db);
        try {
            $stmt = $db->prepare('SELECT totp_enabled, totp_secret, totp_confirmed_at, totp_backup_codes FROM users WHERE id = ? LIMIT 1');
            $stmt->execute([$userId]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
            $enabled = (int) ($row['totp_enabled'] ?? 0) === 1 && !empty($row['totp_secret']);
            $pending = !$enabled && !empty($row['totp_secret']);
            $backupCount = 0;
            if (!empty($row['totp_backup_codes'])) {
                $backupCount = count(json_decode($row['totp_backup_codes'], true) ?: []);
            }
            return [
                'enabled' => $enabled,
                'pending' => $pending,
                'confirmed_at' => $row['totp_confirmed_at'] ?? null,
                'backup_codes_remaining' => $backupCount,
            ];
        } catch (Exception $e) {
            return ['enabled' => false, 'pending' => false, 'confirmed_at' => null, 'backup_codes_remaining' => 0];
        }
    }

    /**
     * Generate a fresh set of one-time backup codes.
     * Plaintext codes are returned once for display; only hashes are stored.
     * @return string[] plaintext codes (show exactly once)
     */
    public static function generateBackupCodes($db, int $userId): array
    {
        self::ensureTotpSchema($db);
        $plain = [];
        $hashes = [];
        for ($i = 0; $i < self::BACKUP_CODE_COUNT; $i++) {
            $code = self::randomBackupCode();
            $plain[] = $code;
            $hashes[] = password_hash($code, PASSWORD_DEFAULT);
        }
        $stmt = $db->prepare('UPDATE users SET totp_backup_codes = ? WHERE id = ?');
        $stmt->execute([json_encode($hashes), $userId]);
        return $plain;
    }

    /**
     * Number of unused backup codes remaining.
     */
    public static function getBackupCodeCount($db, int $userId): int
    {
        self::ensureTotpSchema($db);
        try {
            $stmt = $db->prepare('SELECT totp_backup_codes FROM users WHERE id = ? LIMIT 1');
            $stmt->execute([$userId]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$row || empty($row['totp_backup_codes'])) {
                return 0;
            }
            return count(json_decode($row['totp_backup_codes'], true) ?: []);
        } catch (Exception $e) {
            return 0;
        }
    }

    /**
     * Consume a backup code during login. Returns true once and removes it.
     */
    public static function looksLikeBackupCode(string $code): bool
    {
        $code = strtoupper(preg_replace('/\s+/', '', $code));
        return (bool) preg_match('/^[' . preg_quote(self::BACKUP_CODE_ALPHABET, '/') . ']{' . self::BACKUP_CODE_LENGTH . '}$/', $code);
    }

    public static function useBackupCode($db, int $userId, string $code): bool
    {
        self::ensureTotpSchema($db);
        $code = strtoupper(preg_replace('/\s+/', '', $code));
        if (!preg_match('/^[' . preg_quote(self::BACKUP_CODE_ALPHABET, '/') . ']{' . self::BACKUP_CODE_LENGTH . '}$/', $code)) {
            return false;
        }
        try {
            $stmt = $db->prepare('SELECT totp_backup_codes FROM users WHERE id = ? LIMIT 1');
            $stmt->execute([$userId]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$row || empty($row['totp_backup_codes'])) {
                return false;
            }
            $hashes = json_decode($row['totp_backup_codes'], true) ?: [];
            foreach ($hashes as $i => $hash) {
                if (password_verify($code, $hash)) {
                    unset($hashes[$i]);
                    $hashes = array_values($hashes);
                    $stmt = $db->prepare('UPDATE users SET totp_backup_codes = ? WHERE id = ?');
                    $stmt->execute([json_encode($hashes), $userId]);
                    return true;
                }
            }
            return false;
        } catch (Exception $e) {
            error_log('TwoFactorAuth::useBackupCode failed: ' . $e->getMessage());
            return false;
        }
    }

    private static function randomBackupCode(): string
    {
        $alphabet = self::BACKUP_CODE_ALPHABET;
        $max = strlen($alphabet) - 1;
        $out = '';
        for ($i = 0; $i < self::BACKUP_CODE_LENGTH; $i++) {
            $out .= $alphabet[random_int(0, $max)];
        }
        return $out;
    }
}
