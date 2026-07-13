<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Email Functions
 * Handles email sending and user activation with SMTP support
 */

require_once __DIR__ . '/../config/env.php';
require_once __DIR__ . '/system_settings.php';

/**
 * Last non-secret mail failure reason (for debug UI / CLI). Never includes API keys.
 * @var string
 */
$GLOBALS['edubasic_mail_last_error'] = '';

/**
 * Redact and log mail/API errors without leaking secrets.
 */
function edubasicMailLog(string $message): void
{
    if (class_exists(\EduBasic\Security\Secrets::class)) {
        \EduBasic\Security\Secrets::log($message);
        return;
    }
    error_log($message);
}

/**
 * Whether verbose SMTP/mail debug is allowed (never in production).
 */
function edubasicMailDebugEnabled(): bool
{
    $env = strtolower(trim(edubasicMailEnv('APP_ENV', 'production')));
    if (in_array($env, ['production', 'prod', 'live'], true)) {
        return false;
    }
    $mailDebug = strtolower(trim(edubasicMailEnv('MAIL_DEBUG', '')));
    if ($mailDebug !== '') {
        return in_array($mailDebug, ['1', 'true', 'yes', 'on'], true);
    }
    $appDebug = strtolower(trim(edubasicMailEnv('APP_DEBUG', 'false')));

    return in_array($appDebug, ['1', 'true', 'yes', 'on'], true);
}

/**
 * Record a safe failure reason (no secrets) for operators.
 */
function edubasicMailSetLastError(string $reason): void
{
    $safe = class_exists(\EduBasic\Security\Secrets::class)
        ? \EduBasic\Security\Secrets::redact($reason)
        : $reason;
    $GLOBALS['edubasic_mail_last_error'] = $safe;
    edubasicMailLog($safe);
}

/**
 * @return string Last mail error (redacted); empty if last send succeeded or never ran.
 */
function edubasicMailLastError(): string
{
    return (string) ($GLOBALS['edubasic_mail_last_error'] ?? '');
}

/**
 * Normalize From address for APIs (trim quotes/spaces).
 */
function edubasicMailNormalizeFromAddress(string $email): string
{
    $email = trim($email);
    $email = trim($email, " \t\"'");
    return $email;
}

/**
 * Low-level JSON POST for mail APIs. Never logs Authorization header.
 *
 * @param array<string, string> $headers Extra headers (without Authorization)
 * @return array{ok:bool, http:int, body:string, curl_error:string}
 */
function edubasicMailHttpPostJson(string $url, array $payload, string $authorizationHeader, array $extraHeaders = []): array
{
    if (!function_exists('curl_init')) {
        return ['ok' => false, 'http' => 0, 'body' => '', 'curl_error' => 'curl extension missing'];
    }
    $ch = curl_init($url);
    if ($ch === false) {
        return ['ok' => false, 'http' => 0, 'body' => '', 'curl_error' => 'curl_init failed'];
    }
    $headers = array_merge([
        'Accept: application/json',
        'Content-Type: application/json',
        'Authorization: ' . $authorizationHeader,
    ], $extraHeaders);

    $opts = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        CURLOPT_TIMEOUT => 15,
        CURLOPT_CONNECTTIMEOUT => 8,
        CURLOPT_HTTPHEADER => $headers,
    ];
    if (defined('CURLPROTO_HTTPS')) {
        $opts[CURLOPT_PROTOCOLS] = CURLPROTO_HTTPS;
        $opts[CURLOPT_REDIR_PROTOCOLS] = CURLPROTO_HTTPS;
    }
    curl_setopt_array($ch, $opts);

    $response = curl_exec($ch);
    $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = (string) curl_error($ch);
    curl_close($ch);

    $body = is_string($response) ? $response : '';
    return [
        'ok' => $httpCode >= 200 && $httpCode < 300,
        'http' => $httpCode,
        'body' => $body,
        'curl_error' => $curlError,
    ];
}

/**
 * Classify API error body into a short operator-safe code.
 */
function edubasicMailClassifyApiError(string $provider, int $http, string $body, string $curlError): string
{
    $blob = strtolower($body . ' ' . $curlError);
    if ($curlError !== '' && $http === 0) {
        return "{$provider}: network/curl error (Hostinger may block outbound HTTPS to the mail API)";
    }
    if ($http === 401 || $http === 403 || str_contains($blob, 'unauthenticated') || str_contains($blob, 'invalid api') || str_contains($blob, 'invalid api token') || str_contains($blob, 'access denied')) {
        return "{$provider}: invalid API key (HTTP {$http}) — check RESEND_API_KEY / SNDR_API_KEY / ZEPTOMAIL_API_KEY in .env";
    }
    if (str_contains($blob, 'domain') && (str_contains($blob, 'verif') || str_contains($blob, 'not_verified') || str_contains($blob, 'unverified'))) {
        return "{$provider}: from-domain not verified (HTTP {$http}) — verify domain for MAIL_FROM_ADDRESS in provider dashboard";
    }
    if ($http === 422 || $http === 400) {
        return "{$provider}: bad request (HTTP {$http}) — check MAIL_FROM_ADDRESS matches a verified domain";
    }
    if ($http === 429) {
        return "{$provider}: rate limited (HTTP {$http})";
    }
    if ($http >= 500) {
        return "{$provider}: provider outage (HTTP {$http})";
    }
    return "{$provider}: send failed (HTTP {$http})";
}

/**
 * Send via SNDR HTTP API (https://sndr.sh — POST /v1/send).
 * Auth: Authorization: Bearer <SNDR_API_KEY> only — SNDR does not use SMTP password.
 * From: plain email (docs format); optional display name as "Name <email>" on retry.
 */
function sendEmailViaSndr(
    string $to,
    string $subject,
    string $htmlBody,
    string $fromEmail,
    string $fromName,
    string $apiKey
): bool {
    if ($apiKey === '' || !function_exists('curl_init')) {
        edubasicMailSetLastError('SNDR: missing API key or curl extension');
        return false;
    }
    $fromEmail = edubasicMailNormalizeFromAddress($fromEmail);
    if ($fromEmail === '' || !filter_var($fromEmail, FILTER_VALIDATE_EMAIL)) {
        edubasicMailSetLastError('SNDR: MAIL_FROM_ADDRESS missing/invalid');
        return false;
    }

    $text = trim((string) preg_replace('/\s+/', ' ', strip_tags($htmlBody)));
    $base = rtrim((string) EnvLoader::get('SNDR_API_BASE', 'https://api.sndr.sh'), '/');
    $apiUrl = $base . '/v1/send';

    // Prefer plain email (official docs). Retry with RFC "Name <email>" if first attempt is 4xx.
    $fromCandidates = [$fromEmail];
    $fromName = trim(preg_replace('/[\r\n]+/', ' ', strip_tags($fromName)) ?? '');
    if ($fromName !== '' && !str_contains($fromName, '<')) {
        $fromCandidates[] = $fromName . ' <' . $fromEmail . '>';
    }

    try {
        $lastHttp = 0;
        $lastBody = '';
        $lastCurl = '';
        foreach ($fromCandidates as $fromValue) {
            $payload = [
                'from' => $fromValue,
                'to' => [$to],
                'subject' => $subject,
                'html' => $htmlBody,
            ];
            if ($text !== '') {
                $payload['text'] = $text;
            }

            // Unique idempotency per attempt (avoid sticky failures across retries).
            $idem = 'edubasic-' . bin2hex(random_bytes(12));
            $result = edubasicMailHttpPostJson(
                $apiUrl,
                $payload,
                'Bearer ' . $apiKey,
                ['Idempotency-Key: ' . $idem]
            );
            $lastHttp = $result['http'];
            $lastBody = $result['body'];
            $lastCurl = $result['curl_error'];

            if ($result['ok']) {
                $GLOBALS['edubasic_mail_last_error'] = '';
                return true;
            }
            // Only retry alternate from format on client errors
            if ($result['http'] < 400 || $result['http'] >= 500) {
                break;
            }
        }

        $hint = edubasicMailClassifyApiError('SNDR', $lastHttp, $lastBody, $lastCurl);
        // Never append raw API body (can contain internal details).
        edubasicMailSetLastError($hint);
        return false;
    } catch (Throwable $e) {
        edubasicMailSetLastError('SNDR: exception');
        edubasicMailLog('SNDR exception: ' . $e->getMessage());
        return false;
    } finally {
        $apiKey = '';
    }
}

/**
 * Send via Resend HTTP API (https://resend.com — POST /emails).
 * Prefer RESEND_TRANSPORT=smtp (default) for PHP-FPM stability; use http only when needed.
 */
function sendEmailViaResend(
    string $to,
    string $subject,
    string $htmlBody,
    string $fromEmail,
    string $fromName,
    string $apiKey
): bool {
    if ($apiKey === '' || !function_exists('curl_init')) {
        edubasicMailSetLastError('Resend: missing API key or curl extension');
        return false;
    }
    $fromEmail = edubasicMailNormalizeFromAddress($fromEmail);
    if ($fromEmail === '' || !filter_var($fromEmail, FILTER_VALIDATE_EMAIL)) {
        edubasicMailSetLastError('Resend: MAIL_FROM_ADDRESS missing/invalid');
        return false;
    }

    $fromName = trim(preg_replace('/[\r\n]+/', ' ', strip_tags($fromName)) ?? '');
    $from = $fromName !== '' ? ($fromName . ' <' . $fromEmail . '>') : $fromEmail;
    $text = trim((string) preg_replace('/\s+/', ' ', strip_tags($htmlBody)));
    $payload = [
        'from' => $from,
        'to' => [$to],
        'subject' => $subject,
        'html' => $htmlBody,
    ];
    if ($text !== '') {
        $payload['text'] = $text;
    }

    try {
        $result = edubasicMailHttpPostJson(
            'https://api.resend.com/emails',
            $payload,
            'Bearer ' . $apiKey
        );
        if ($result['ok']) {
            $GLOBALS['edubasic_mail_last_error'] = '';
            return true;
        }
        $hint = edubasicMailClassifyApiError('Resend', $result['http'], $result['body'], $result['curl_error']);
        edubasicMailSetLastError($hint);
        return false;
    } catch (Throwable $e) {
        edubasicMailSetLastError('Resend: exception');
        edubasicMailLog('Resend exception: ' . $e->getMessage());
        return false;
    } finally {
        $apiKey = '';
    }
}

/**
 * Send via ZeptoMail HTTP API (Zoho).
 * Auth: Authorization: Zoho-enczapikey <token from ZEPTOMAIL_API_KEY or MAIL_PASSWORD>.
 */
function sendEmailViaZeptoMail(
    string $to,
    string $subject,
    string $htmlBody,
    string $fromEmail,
    string $fromName,
    string $apiKey
): bool {
    if ($apiKey === '' || !function_exists('curl_init')) {
        edubasicMailSetLastError('ZeptoMail: missing API key or curl extension');
        return false;
    }
    $fromEmail = edubasicMailNormalizeFromAddress($fromEmail);
    if ($fromEmail === '' || !filter_var($fromEmail, FILTER_VALIDATE_EMAIL)) {
        edubasicMailSetLastError('ZeptoMail: MAIL_FROM_ADDRESS missing/invalid');
        return false;
    }

    $apiUrl = 'https://api.zeptomail.com/v1.1/email';
    $fromName = trim(preg_replace('/[\r\n]+/', ' ', strip_tags($fromName)) ?? '');
    $payload = [
        'from' => ['address' => $fromEmail, 'name' => $fromName !== '' ? $fromName : 'EM Edu Platform'],
        'to' => [['email_address' => ['address' => $to]]],
        'subject' => $subject,
        'htmlbody' => $htmlBody,
    ];

    try {
        $result = edubasicMailHttpPostJson(
            $apiUrl,
            $payload,
            'Zoho-enczapikey ' . $apiKey
        );
        if ($result['ok']) {
            $GLOBALS['edubasic_mail_last_error'] = '';
            return true;
        }
        $hint = edubasicMailClassifyApiError('ZeptoMail', $result['http'], $result['body'], $result['curl_error']);
        edubasicMailSetLastError($hint);
        return false;
    } catch (Throwable $e) {
        edubasicMailSetLastError('ZeptoMail: exception');
        edubasicMailLog('ZeptoMail exception: ' . $e->getMessage());
        return false;
    } finally {
        $apiKey = '';
    }
}

/**
 * Read a mail-related env value (overridable for tests).
 *
 * @param array<string, string>|null $env
 */
function edubasicMailEnv(string $key, string $default = '', ?array $env = null): string
{
    // When a test/override map is provided, never fall through to process .env
    // (keeps provider-chain unit tests isolated from local RESEND/SNDR keys).
    if (is_array($env)) {
        return array_key_exists($key, $env) ? (string) $env[$key] : $default;
    }
    if (class_exists('EnvLoader')) {
        return (string) EnvLoader::get($key, $default);
    }
    $v = getenv($key);
    return $v === false ? $default : (string) $v;
}

/**
 * Whether a non-empty secret is configured (not a placeholder).
 */
function edubasicMailSecretPresent(string $value): bool
{
    $value = trim($value);
    if ($value === '') {
        return false;
    }
    if (class_exists(\EduBasic\Security\Secrets::class)
        && \EduBasic\Security\Secrets::isUnsetSecret($value)) {
        return false;
    }
    return true;
}

/**
 * Resolve API key for a provider without mixing credentials.
 *
 * Rules (security):
 * - Resend uses ONLY RESEND_API_KEY (SMTP password may mirror it for smtp.resend.com).
 * - SNDR uses ONLY SNDR_API_KEY (never MAIL_PASSWORD — avoids feeding a Zepto token as Bearer).
 * - Zepto uses ZEPTOMAIL_API_KEY first; legacy MAIL_PASSWORD only when mailer/host is Zepto.
 * - Keys are never logged (callers must use edubasicMailLog / Secrets::redact).
 *
 * @param array<string, string>|null $env
 */
function edubasicMailApiKey(string $provider, ?array $env = null): string
{
    $provider = strtolower(trim($provider));
    if ($provider === 'resend') {
        $key = trim(edubasicMailEnv('RESEND_API_KEY', '', $env));
        if (edubasicMailSecretPresent($key)) {
            return $key;
        }
        // Allow MAIL_PASSWORD when host is Resend SMTP (username resend).
        $host = strtolower(edubasicMailEnv('MAIL_HOST', '', $env));
        $user = strtolower(trim(edubasicMailEnv('MAIL_USERNAME', '', $env)));
        if (str_contains($host, 'resend.com') || $user === 'resend') {
            $legacy = trim(edubasicMailEnv('MAIL_PASSWORD', '', $env));
            return edubasicMailSecretPresent($legacy) ? $legacy : '';
        }
        return '';
    }
    if ($provider === 'sndr') {
        $key = trim(edubasicMailEnv('SNDR_API_KEY', '', $env));
        return edubasicMailSecretPresent($key) ? $key : '';
    }
    if ($provider === 'zeptomail') {
        $key = trim(edubasicMailEnv('ZEPTOMAIL_API_KEY', '', $env));
        if (edubasicMailSecretPresent($key)) {
            return $key;
        }
        // Legacy single-provider Zepto installs used MAIL_PASSWORD as the send token.
        $mailer = strtolower(trim(edubasicMailEnv('MAIL_MAILER', '', $env)));
        $backup = strtolower(trim(edubasicMailEnv('MAIL_BACKUP_MAILER', '', $env)));
        $host = edubasicMailEnv('MAIL_HOST', '', $env);
        $legacyAllowed = $mailer === 'zeptomail'
            || $backup === 'zeptomail'
            || stripos($host, 'zeptomail') !== false;
        if ($legacyAllowed) {
            // ZEPTOMAIL_API_KEY already empty here. Legacy token may live in MAIL_PASSWORD
            // only when this install is explicitly Zepto (mailer/host/backup).
            $legacy = trim(edubasicMailEnv('MAIL_PASSWORD', '', $env));
            if (!edubasicMailSecretPresent($legacy)) {
                $legacy = trim(edubasicMailEnv('MAIL_BACKUP_PASSWORD', '', $env));
            }
            return edubasicMailSecretPresent($legacy) ? $legacy : '';
        }
        return '';
    }
    return '';
}

/**
 * Resend transport preference: smtp (default, FPM-safe) | http
 */
function edubasicMailResendPrefersSmtp(?array $env = null): bool
{
    $mode = strtolower(trim(edubasicMailEnv('RESEND_TRANSPORT', 'smtp', $env)));

    return $mode !== 'http';
}

/**
 * Build ordered mail providers from .env (or test $env map).
 * Supported: resend | sndr | zeptomail | smtp | mail
 *
 * Failover:
 * - Explicit MAIL_BACKUP_MAILER
 * - Auto: try every configured provider (Resend → SNDR → Zepto → SMTP → mail)
 * - Resend defaults to SMTP transport (smtp.resend.com); set RESEND_TRANSPORT=http for API
 *
 * EduBasic-specific: subject lines are prefixed with the app brand inside sendEmail().
 *
 * @param array<string, string>|null $env
 * @return list<string>
 */
function edubasicMailProviderChain(?array $env = null): array
{
    $mailer = strtolower(trim(edubasicMailEnv('MAIL_MAILER', 'mail', $env)));
    $host = edubasicMailEnv('MAIL_HOST', '', $env);
    $backupMailer = strtolower(trim(edubasicMailEnv('MAIL_BACKUP_MAILER', '', $env)));

    $resendReady = edubasicMailApiKey('resend', $env) !== '';
    $sndrReady = edubasicMailApiKey('sndr', $env) !== '';
    $zeptoReady = edubasicMailApiKey('zeptomail', $env) !== ''
        || stripos($host, 'zeptomail') !== false;

    // Prefer configured APIs over bare PHP mail() when keys are present.
    if ($mailer === 'mail' || $mailer === '' || $mailer === 'auto') {
        if ($resendReady) {
            $mailer = 'resend';
        } elseif ($sndrReady) {
            $mailer = 'sndr';
        } elseif ($zeptoReady) {
            $mailer = 'zeptomail';
        } elseif ($host !== '' && edubasicMailEnv('MAIL_USERNAME', '', $env) !== '') {
            $mailer = 'smtp';
        } else {
            $mailer = 'mail';
        }
    }

    // Auto-detect from host when smtp selected but host is an API brand.
    if ($mailer === 'smtp') {
        if (stripos($host, 'resend.com') !== false) {
            $mailer = 'resend';
        } elseif (stripos($host, 'zeptomail') !== false) {
            $mailer = 'zeptomail';
        } elseif (stripos($host, 'sndr') !== false) {
            $mailer = 'sndr';
        }
    }

    $chain = [];
    $push = static function (string $p) use (&$chain): void {
        $p = strtolower(trim($p));
        if ($p === '' || in_array($p, $chain, true)) {
            return;
        }
        $chain[] = $p;
    };

    $push($mailer);
    $push($backupMailer);

    // Automatic multi-provider failover when keys exist.
    if ($resendReady) {
        $push('resend');
    }
    if ($sndrReady) {
        $push('sndr');
    }
    if ($zeptoReady || stripos($host, 'zeptomail') !== false) {
        $push('zeptomail');
    }

    // Real generic SMTP as further fallback (not Zepto/SNDR API hosts).
    // Resend SMTP is handled under provider "resend", not duplicated here.
    $smtpHost = edubasicMailEnv('MAIL_HOST', '', $env);
    $smtpUser = edubasicMailEnv('MAIL_USERNAME', '', $env);
    $smtpPass = edubasicMailEnv('MAIL_PASSWORD', '', $env);
    $smtpLooksReal = $smtpHost !== '' && $smtpUser !== '' && edubasicMailSecretPresent($smtpPass)
        && stripos($smtpHost, 'zeptomail') === false
        && stripos($smtpHost, 'sndr') === false
        && stripos($smtpHost, 'api.sndr') === false
        && stripos($smtpHost, 'resend.com') === false;
    if ($smtpLooksReal) {
        $push('smtp');
    }

    // PHP mail() last only when no real provider is configured.
    if (!$resendReady && !$sndrReady && !$zeptoReady && !$smtpLooksReal) {
        $push('mail');
    }

    return $chain;
}

/**
 * Send email using HTTP APIs (SNDR / ZeptoMail) and/or SMTP.
 * Credentials exclusively from .env — never hardcode secrets.
 */
function sendEmail(string $to, string $subject, string $message, ?string $fromEmail = null, ?string $fromName = null): bool
{
    try {
        // Validate email address
        if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
            $masked = class_exists(\EduBasic\Security\Secrets::class)
                ? \EduBasic\Security\Secrets::maskEmail((string) $to)
                : '[email]';
            error_log('Invalid email address: ' . $masked);
            return false;
        }

        $GLOBALS['edubasic_mail_last_error'] = '';

        // From address/name: only from .env (or app brand for display name). No hardcoded mailboxes.
        if ($fromEmail === null) {
            $fromEmail = EnvLoader::get('MAIL_FROM_ADDRESS', '');
        }
        if ($fromName === null) {
            // Prefer explicit mail sender name, then fall back to the admin-managed app brand.
            $fromName = EnvLoader::get('MAIL_FROM_NAME', function_exists('getAppBrandName') ? getAppBrandName() : 'EM Edu Platform');
        }

        // SMTP settings: credentials exclusively from .env — empty defaults, never hardcode secrets/hosts with accounts.
        $mailHost = EnvLoader::get('MAIL_HOST', '');
        $mailPort = (int) EnvLoader::get('MAIL_PORT', 587);
        $mailUsername = EnvLoader::get('MAIL_USERNAME', '');
        $mailPassword = EnvLoader::get('MAIL_PASSWORD', '');
        $mailEncryption = EnvLoader::get('MAIL_ENCRYPTION', 'tls');
        // Validate (do not use FILTER_SANITIZE_EMAIL — can mangle valid addresses on modern PHP).
        $to = trim((string) $to);
        $subject = trim(preg_replace('/[\r\n]+/', ' ', strip_tags((string) $subject)));
        $fromEmail = edubasicMailNormalizeFromAddress((string) $fromEmail);
        $fromName = trim(preg_replace('/[\r\n]+/', ' ', strip_tags((string) $fromName)) ?? '');

        if ($fromEmail === '' || !filter_var($fromEmail, FILTER_VALIDATE_EMAIL)) {
            edubasicMailSetLastError('MAIL_FROM_ADDRESS missing or invalid in .env — set a verified sender like noreply@mail.aamd.sa');
            return false;
        }

        // Auto-prefix subject to prevent threading collisions with other apps using same email
        $appName = getAppBrandName();

        // Only add prefix if the app name isn't already in the subject
        if (stripos($subject, $appName) === false) {
            $prefix = "[{$appName}]";
            if (stripos($subject, $prefix) === false) {
                $subject = "{$prefix} {$subject}";
            }
        }

        // Prefer Composer-installed PHPMailer (phpmailer/phpmailer ^6.9+).
        // Fall back to legacy includes/PHPMailer only if vendor autoload is missing.
        if (!class_exists(\PHPMailer\PHPMailer\PHPMailer::class)) {
            $composerAutoload = dirname(__DIR__) . '/vendor/autoload.php';
            if (is_file($composerAutoload)) {
                require_once $composerAutoload;
            }
        }
        if (!class_exists(\PHPMailer\PHPMailer\PHPMailer::class)) {
            $phpMailerBase = __DIR__ . '/PHPMailer/src';
            foreach (['Exception.php', 'PHPMailer.php', 'SMTP.php'] as $file) {
                $path = $phpMailerBase . '/' . $file;
                if (is_file($path)) {
                    require_once $path;
                }
            }
        }

        $debugEnabled = edubasicMailDebugEnabled();

        $smtpAttempt = function ($host, $port, $username, $password, $encryption) use ($to, $subject, $message, $fromEmail, $fromName, $debugEnabled) {
            if (!class_exists('\PHPMailer\PHPMailer\PHPMailer')) {
                return false;
            }
            if (empty($host) || empty($port) || empty($username) || empty($password)) {
                return false;
            }

            $mail = new \PHPMailer\PHPMailer\PHPMailer(true);
            $mail->Encoding = 'base64';
            $mail->isSMTP();
            $mail->Host = $host;
            $mail->Port = (int) $port;
            $mail->SMTPAuth = true;
            $mail->Username = $username;
            $mail->Password = $password;
            // 15s is safer for Resend/cloud SMTP; still bounded for web requests.
            $mail->Timeout = 15;

            $enc = strtolower(trim((string) $encryption));
            if ($enc === 'tls' || $enc === 'starttls') {
                $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
            } elseif ($enc === 'ssl' || $enc === 'smtps') {
                $mail->SMTPSecure = \PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_SMTPS;
            } else {
                $mail->SMTPSecure = '';
            }

            $mail->SMTPAutoTLS = true;
            $mail->CharSet = 'UTF-8';
            $mail->isHTML(true);
            $mail->setFrom($fromEmail, $fromName);
            $mail->addReplyTo($fromEmail, $fromName);
            $mail->Sender = $fromEmail;
            $mail->addAddress($to);
            $mail->Subject = $subject;
            $mail->Body = (string) $message;
            $mail->AltBody = trim((string) preg_replace('/\s+/', ' ', strip_tags((string) $message)));

            // Debug to error_log only; always redact secrets (SMTP AUTH can include base64 password).
            if ($debugEnabled) {
                $mail->SMTPDebug = 2;
                $mail->Debugoutput = function ($str, $level) {
                    $safe = class_exists(\EduBasic\Security\Secrets::class)
                        ? \EduBasic\Security\Secrets::redact((string) $str)
                        : '[smtp-debug]';
                    error_log("SMTP Debug [$level]: " . $safe);
                };
            } else {
                $mail->SMTPDebug = 0;
            }
            return $mail->send();
        };

        $providers = edubasicMailProviderChain();
        $toMasked = class_exists(\EduBasic\Security\Secrets::class)
            ? \EduBasic\Security\Secrets::maskEmail($to)
            : '[email]';
        edubasicMailLog('Mail provider chain: ' . implode(' → ', $providers) . ' to=' . $toMasked);

        foreach ($providers as $provider) {
            if ($provider === 'resend') {
                $key = edubasicMailApiKey('resend');
                if ($key === '') {
                    edubasicMailLog('Resend selected but RESEND_API_KEY missing from .env (skipping)');
                    continue;
                }
                // Default: SMTP (reliable under Apache/PHP-FPM). Optional HTTP API.
                if (edubasicMailResendPrefersSmtp()) {
                    try {
                        if ($smtpAttempt('smtp.resend.com', 587, 'resend', $key, 'tls')) {
                            edubasicMailLog('Email sent via Resend SMTP to ' . $toMasked);
                            return true;
                        }
                    } catch (Throwable $e) {
                        edubasicMailLog('Resend SMTP failed: ' . $e->getMessage());
                    }
                    // Fall through to HTTP if SMTP blocked
                }
                if (sendEmailViaResend($to, $subject, (string) $message, (string) $fromEmail, (string) $fromName, $key)) {
                    edubasicMailLog('Email sent via Resend HTTP to ' . $toMasked);
                    return true;
                }
                edubasicMailLog('Resend send failed; trying next provider if configured');
                continue;
            }

            if ($provider === 'sndr') {
                $key = edubasicMailApiKey('sndr');
                if ($key === '') {
                    edubasicMailLog('SNDR selected but SNDR_API_KEY missing from .env (skipping)');
                    continue;
                }
                // Never log the key — only provider name.
                if (sendEmailViaSndr($to, $subject, (string) $message, (string) $fromEmail, (string) $fromName, $key)) {
                    edubasicMailLog('Email sent via SNDR to ' . $toMasked);
                    return true;
                }
                edubasicMailLog('SNDR send failed; trying next provider if configured');
                continue;
            }

            if ($provider === 'zeptomail') {
                $key = edubasicMailApiKey('zeptomail');
                if ($key === '') {
                    edubasicMailLog('ZeptoMail selected but ZEPTOMAIL_API_KEY missing from .env (skipping)');
                    continue;
                }
                if (sendEmailViaZeptoMail($to, $subject, (string) $message, (string) $fromEmail, (string) $fromName, $key)) {
                    edubasicMailLog('Email sent via ZeptoMail to ' . $toMasked);
                    return true;
                }
                edubasicMailLog('ZeptoMail send failed; trying next provider if configured');
                continue;
            }

            if ($provider === 'smtp') {
                if ($mailHost === '' || $mailUsername === '' || $mailPassword === '') {
                    // Backup SMTP credentials
                    $backupHost = EnvLoader::get('MAIL_BACKUP_HOST', '');
                    $backupPort = (int) EnvLoader::get('MAIL_BACKUP_PORT', 587);
                    $backupUsername = EnvLoader::get('MAIL_BACKUP_USERNAME', '');
                    $backupPassword = EnvLoader::get('MAIL_BACKUP_PASSWORD', '');
                    $backupEncryption = EnvLoader::get('MAIL_BACKUP_ENCRYPTION', 'tls');
                    try {
                        if ($smtpAttempt($backupHost, $backupPort, $backupUsername, $backupPassword, $backupEncryption)) {
                            edubasicMailLog('Email sent via backup SMTP to ' . $toMasked);
                            return true;
                        }
                    } catch (Throwable $e) {
                        edubasicMailLog('Backup SMTP send failed: ' . $e->getMessage());
                    }
                    continue;
                }
                try {
                    if ($smtpAttempt($mailHost, $mailPort, $mailUsername, $mailPassword, $mailEncryption)) {
                        edubasicMailLog('Email sent via SMTP to ' . $toMasked);
                        return true;
                    }
                } catch (Throwable $e) {
                    edubasicMailLog('Primary SMTP send failed: ' . $e->getMessage());
                }
                // Try backup SMTP after primary failure
                $backupHost = EnvLoader::get('MAIL_BACKUP_HOST', '');
                $backupPort = (int) EnvLoader::get('MAIL_BACKUP_PORT', 587);
                $backupUsername = EnvLoader::get('MAIL_BACKUP_USERNAME', '');
                $backupPassword = EnvLoader::get('MAIL_BACKUP_PASSWORD', '');
                $backupEncryption = EnvLoader::get('MAIL_BACKUP_ENCRYPTION', 'tls');
                try {
                    if ($smtpAttempt($backupHost, $backupPort, $backupUsername, $backupPassword, $backupEncryption)) {
                        edubasicMailLog('Email sent via backup SMTP to ' . $toMasked);
                        return true;
                    }
                } catch (Throwable $e) {
                    edubasicMailLog('Backup SMTP send failed: ' . $e->getMessage());
                }
                continue;
            }

            if ($provider === 'mail') {
                if ($fromEmail === '' || !filter_var($fromEmail, FILTER_VALIDATE_EMAIL)) {
                    edubasicMailLog('Email send aborted: MAIL_FROM_ADDRESS not set in .env');
                    return false;
                }
                $headers = [
                    'MIME-Version: 1.0',
                    'Content-type: text/html; charset=UTF-8',
                    'From: ' . $fromName . ' <' . $fromEmail . '>',
                    'Reply-To: ' . $fromEmail,
                    'X-Mailer: PHP/' . phpversion()
                ];
                $headerString = implode("\r\n", $headers);
                $additionalParams = '-f' . $fromEmail;
                $ok = mail($to, $subject, $message, $headerString, $additionalParams);
                if ($ok) {
                    edubasicMailLog('Email sent via PHP mail() to ' . $toMasked);
                }
                return $ok;
            }
        }

        if (edubasicMailLastError() === '') {
            edubasicMailSetLastError(
                'All mail providers failed. Check RESEND_API_KEY / SNDR_API_KEY / ZEPTOMAIL_API_KEY and that MAIL_FROM_ADDRESS domain is verified.'
            );
        } else {
            edubasicMailLog('All configured mail providers failed for ' . $toMasked . '; last=' . edubasicMailLastError());
        }
        return false;

    } catch (Exception $e) {
        edubasicMailSetLastError('Email sending failed');
        edubasicMailLog('Email send exception: ' . $e->getMessage());
        return false;
    }
}

function buildEmailLayout($title, $greeting, $bodyHtml, $ctaLabel = '', $ctaUrl = '', $accentColor = '#2563eb', $preheader = '')
{
    $safeTitle = htmlspecialchars((string) $title, ENT_QUOTES, 'UTF-8');
    $safeGreeting = htmlspecialchars((string) $greeting, ENT_QUOTES, 'UTF-8');
    $safePreheader = htmlspecialchars((string) $preheader, ENT_QUOTES, 'UTF-8');
    $buttonHtml = '';
    if (!empty($ctaLabel) && !empty($ctaUrl)) {
        $safeLabel = htmlspecialchars((string) $ctaLabel, ENT_QUOTES, 'UTF-8');
        $safeUrl = htmlspecialchars((string) $ctaUrl, ENT_QUOTES, 'UTF-8');
        $buttonHtml = "
            <div style=\"margin: 24px 0;\">
                <a href=\"{$safeUrl}\" style=\"display:inline-block;background:{$accentColor};color:#ffffff;text-decoration:none;padding:12px 20px;border-radius:10px;font-weight:600;\">{$safeLabel}</a>
            </div>
            <div style=\"font-size:12px;color:#64748b;word-break:break-word;\">
                {$safeUrl}
            </div>
        ";
    }

    return "
    <html>
    <head>
        <meta charset=\"UTF-8\">
        <meta name=\"viewport\" content=\"width=device-width, initial-scale=1.0\">
        <title>{$safeTitle}</title>
    </head>
    <body style=\"margin:0;background:#f1f5f9;font-family:Arial,Helvetica,sans-serif;color:#0f172a;\">
        <div style=\"display:none;max-height:0;overflow:hidden;font-size:1px;color:#f1f5f9;line-height:1px;opacity:0;\">{$safePreheader}</div>
        <table role=\"presentation\" width=\"100%\" cellpadding=\"0\" cellspacing=\"0\" style=\"background:#f1f5f9;padding:24px 0;\">
            <tr>
                <td align=\"center\">
                    <table role=\"presentation\" width=\"600\" cellpadding=\"0\" cellspacing=\"0\" style=\"max-width:600px;width:100%;background:#ffffff;border-radius:16px;box-shadow:0 12px 30px rgba(15,23,42,0.08);overflow:hidden;\">
                        <tr>
                            <td style=\"padding:24px 28px;background:{$accentColor};color:#ffffff;\">
                                <div style=\"font-size:18px;font-weight:700;\">{$safeTitle}</div>
                                <div style=\"font-size:13px;opacity:0.9;margin-top:6px;\">{$safeGreeting}</div>
                            </td>
                        </tr>
                        <tr>
                            <td style=\"padding:28px;line-height:1.7;font-size:15px;color:#0f172a;\">
                                {$bodyHtml}
                                {$buttonHtml}
                            </td>
                        </tr>
                        <tr>
                            <td style=\"padding:18px 28px;background:#f8fafc;font-size:12px;color:#64748b;\">
                                <div>" . htmlspecialchars(getAppBrandName(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . "</div>
                                <div style=\"margin-top:6px;\">If you did not request this email, you can safely ignore it.</div>
                            </td>
                        </tr>
                    </table>
                    <div style=\"font-size:11px;color:#94a3b8;margin-top:12px;\">© " . date('Y') . " " . htmlspecialchars(getAppBrandName(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . "</div>
                </td>
            </tr>
        </table>
    </body>
    </html>
    ";
}

/**
 * Send welcome email to new user
 */
function sendWelcomeEmail($userEmail, $userName, $verificationToken = null)
{
    $appName = getAppBrandName();
    $subject = 'Welcome to ' . $appName . '!';

    $ctaUrl = '';
    $ctaLabel = '';
    $body = "<p>Welcome to " . htmlspecialchars($appName, ENT_QUOTES, 'UTF-8') . ". We’re glad to have you on board.</p>
        <p>You can now access your dashboard and start exploring courses.</p>";
    if ($verificationToken) {
        $ctaUrl = EnvLoader::get('APP_URL', 'http://localhost/Edu') . "/auth/verify_email.php?token={$verificationToken}";
        $ctaLabel = 'Verify Email';
        $body .= "<p>To activate your account, please verify your email address.</p>";
    }

    $message = buildEmailLayout(
        'Welcome to ' . $appName,
        "Hello {$userName}",
        $body,
        $ctaLabel,
        $ctaUrl,
        '#2563eb',
        'Welcome to ' . $appName
    );

    return sendEmail($userEmail, $subject, $message);
}

/**
 * Send email verification
 */
function sendVerificationEmail($userEmail, $userName, $verificationToken)
{
    $appName = getAppBrandName();
    $subject = 'Verify Your Email - ' . $appName;

    $verificationUrl = EnvLoader::get('APP_URL', 'http://localhost/Edu') . "/auth/verify_email.php?token={$verificationToken}";

    $body = "<p>Use the button below to verify your email address.</p>
        <p>This link expires in 24 hours.</p>";
    $message = buildEmailLayout(
        'Verify Your Email',
        "Hello {$userName}",
        $body,
        'Verify Email',
        $verificationUrl,
        '#2563eb',
        'Verify your email to activate your account'
    );

    return sendEmail($userEmail, $subject, $message);
}

/**
 * Send password reset email
 */
function sendPasswordResetEmail($userEmail, $userName, $resetToken)
{
    $appName = getAppBrandName();
    $subject = 'Reset Your Password - ' . $appName;

    $resetUrl = EnvLoader::get('APP_URL', 'http://localhost/Edu') . "/auth/reset_password.php?token={$resetToken}";

    $body = "<p>You requested a password reset. Use the button below to set a new password.</p>
        <p>This link expires in 1 hour.</p>";
    $message = buildEmailLayout(
        'Password Reset',
        "Hello {$userName}",
        $body,
        'Reset Password',
        $resetUrl,
        '#dc2626',
        'Reset your password'
    );

    return sendEmail($userEmail, $subject, $message);
}

/**
 * Send account activation notification
 */
function sendAccountActivatedEmail($userEmail, $userName)
{
    $appName = getAppBrandName();
    $subject = 'Account Activated - ' . $appName;

    $loginUrl = EnvLoader::get('APP_URL', 'http://localhost/Edu') . "/auth/login.php";
    $body = "<p>Your account has been activated and is ready to use.</p>
        <p>Log in to access your courses and dashboard.</p>";
    $message = buildEmailLayout(
        'Account Activated',
        "Hello {$userName}",
        $body,
        'Login',
        $loginUrl,
        '#16a34a',
        'Your account is now active'
    );

    return sendEmail($userEmail, $subject, $message);
}

/**
 * Send account rejection notification
 */
function sendAccountRejectedEmail($userEmail, $userName, $reason = '')
{
    $appName = getAppBrandName();
    $subject = 'Account Registration Update - ' . $appName;

    $reasonHtml = $reason ? "<p><strong>Reason:</strong> " . htmlspecialchars($reason, ENT_QUOTES, 'UTF-8') . "</p>" : '';
    $body = "<p>Your registration request could not be approved at this time.</p>{$reasonHtml}<p>If you believe this is an error, please contact support.</p>";
    $message = buildEmailLayout(
        'Registration Update',
        "Hello {$userName}",
        $body,
        '',
        '',
        '#dc2626',
        'Registration update'
    );

    return sendEmail($userEmail, $subject, $message);
}

/**
 * Send admin notification
 */
function sendAdminNotification($adminEmail, $subject, $message)
{
    $fromEmail = EnvLoader::get('MAIL_FROM_ADDRESS', '');
    $fromName = EnvLoader::get('MAIL_FROM_NAME', getAppBrandName());
    return sendEmail($adminEmail, 'ADMIN: ' . $subject, $message, $fromEmail, $fromName);
}

/**
 * Send course completion notification
 */
function sendCourseCompletionEmail($userEmail, $userName, $courseName)
{
    $appName = getAppBrandName();
    $subject = 'Course Completed - ' . $appName;

    $dashboardUrl = EnvLoader::get('APP_URL', 'http://localhost/Edu') . "/student/dashboard.php";
    $body = "<p>You have successfully completed <strong>" . htmlspecialchars((string) $courseName, ENT_QUOTES, 'UTF-8') . "</strong>.</p>
        <p>Your certificate is available in your dashboard.</p>";
    $message = buildEmailLayout(
        'Course Completed',
        "Congratulations {$userName}",
        $body,
        'View Dashboard',
        $dashboardUrl,
        '#16a34a',
        'Course completion'
    );

    return sendEmail($userEmail, $subject, $message);
}

/**
 * Approve user account and assign default subscription
 * @param int $userId User ID to approve
 * @param int $adminId Admin ID performing the approval
 * @param string $notes Optional approval notes
 * @return bool Success status
 */
if (!function_exists('resolveActiveDefaultSubscriptionPlanId')) {
    function resolveActiveDefaultSubscriptionPlanId()
    {
        require_once __DIR__ . '/subscription_functions.php';

        $defaultPlanId = (int) getSystemSetting('default_subscription_plan', '0');
        if ($defaultPlanId <= 0) {
            return 0;
        }

        $plan = function_exists('getSubscriptionPlan') ? getSubscriptionPlan($defaultPlanId, true) : null;
        return $plan ? (int) ($plan['id'] ?? 0) : 0;
    }
}

if (!function_exists('requiresSubscriptionActivationPlan')) {
    function requiresSubscriptionActivationPlan()
    {
        $subscriptionSystemEnabled = getSystemSetting('subscription_system_enabled', 'true') === 'true';
        $activationRequired = getSystemSetting('subscription_activation_required', 'false') === 'true';
        return $subscriptionSystemEnabled && $activationRequired;
    }
}

function approveUserAccount($userId, $adminId, $notes = '')
{
    try {
        $db = getDB();
        if (!$db instanceof PDO) {
            throw new Exception('Database connection unavailable');
        }
        $db->beginTransaction();

        // Check if user has a pending subscription from registration
        $stmt = $db->prepare("SELECT subscription_status, current_plan_id FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $userData = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];

        $hasPendingSubscription = (($userData['subscription_status'] ?? '') === 'pending' && !empty($userData['current_plan_id']));

        if ($hasPendingSubscription) {
            // User registered with subscription but no payment methods - activate their chosen plan
            require_once __DIR__ . '/subscription_functions.php';

            $userPlan = getSubscriptionPlan((int) $userData['current_plan_id'], true);
            if (!$userPlan) {
                throw new Exception('The selected subscription plan is no longer active. Update the user plan before approval.');
            }

            if ($userPlan && $userPlan['price'] == 0) {
                $currentSubscription = function_exists('getUserSubscription') ? getUserSubscription($userId) : null;
                $currentPlanId = (int) ($currentSubscription['plan_id'] ?? 0);
                if ($currentPlanId !== (int) $userData['current_plan_id'] && !createUserSubscription($userId, $userData['current_plan_id'], 'paid')) {
                    throw new Exception('Failed to create subscription record for free plan.');
                }

                $stmt = $db->prepare("UPDATE users SET admin_approved = 1, is_active = 1, subscription_status = 'active' WHERE id = ?");
                $stmt->execute([$userId]);
            } else {
                $planPrice = (float) ($userPlan['price'] ?? 0);
                $planName = $userPlan['name'] ?? '';
                $planCurrency = $userPlan['currency'] ?? '';

                $stmt = $db->prepare("
                    SELECT id
                    FROM payment_transactions
                    WHERE user_id = ? AND status = 'completed'
                    AND (plan_id = ? OR ((plan_id IS NULL OR plan_id = 0) AND (subscription_id IS NOT NULL OR description LIKE ?)))
                    AND amount >= ?
                    AND (currency = ? OR ? = '')
                    ORDER BY created_at DESC
                    LIMIT 1
                ");
                $stmt->execute([$userId, (int) $userData['current_plan_id'], '%' . $planName . '%', $planPrice, $planCurrency, $planCurrency]);
                $transactionId = $stmt->fetchColumn();

                if (!$transactionId) {
                    throw new Exception('Cannot activate paid plan without a completed payment.');
                }

                $currentSubscription = function_exists('getUserSubscription') ? getUserSubscription($userId) : null;
                $currentPlanId = (int) ($currentSubscription['plan_id'] ?? 0);
                if ($currentPlanId !== (int) $userData['current_plan_id'] && !createUserSubscription($userId, $userData['current_plan_id'], 'paid')) {
                    throw new Exception('Failed to create subscription record for paid plan.');
                }

                $stmt = $db->prepare("UPDATE users SET admin_approved = 1, is_active = 1, subscription_status = 'active' WHERE id = ?");
                $stmt->execute([$userId]);
            }

        } else {
            $defaultPlanId = resolveActiveDefaultSubscriptionPlanId();
            if ($defaultPlanId <= 0 && requiresSubscriptionActivationPlan()) {
                throw new Exception('Configure an active default subscription plan before approving accounts.');
            }

            // Standard user approval without subscription
            $stmt = $db->prepare("UPDATE users SET admin_approved = 1, is_active = 1 WHERE id = ?");
            $stmt->execute([$userId]);

            if ($defaultPlanId > 0) {
                if (!assignUserSubscription($userId, $defaultPlanId, 'admin_approval')) {
                    throw new Exception('Failed to assign the default subscription plan during approval.');
                }
            }
        }

        // Log the approval
        $stmt = $db->prepare("INSERT INTO user_activation_logs (user_id, action, performed_by, notes) VALUES (?, 'admin_approved', ?, ?)");
        $stmt->execute([$userId, $adminId, $notes]);

        $db->commit();

        // Send approval email to user
        $stmt = $db->prepare("SELECT email, first_name, last_name FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch();

        if ($user) {
            sendAccountActivatedEmail($user['email'], $user['first_name'] . ' ' . $user['last_name']);
        }

        return true;

    } catch (Exception $e) {
        if (isset($db)) {
            $db->rollBack();
        }
        error_log("Error approving user account: " . $e->getMessage());
        return false;
    }
}

/**
 * Force activate user account (bypass email verification) and assign default subscription
 * @param int $userId User ID to activate
 * @param int $adminId Admin ID performing the activation
 * @param string $notes Optional activation notes
 * @return bool Success status
 */
function forceActivateUserAccount($userId, $adminId, $notes = '')
{
    try {
        $db = getDB();
        if (!$db instanceof PDO) {
            throw new Exception('Database connection unavailable');
        }
        $db->beginTransaction();

        $defaultPlanId = resolveActiveDefaultSubscriptionPlanId();
        if ($defaultPlanId <= 0 && requiresSubscriptionActivationPlan()) {
            throw new Exception('Configure an active default subscription plan before force activation.');
        }

        // Force activate user account
        $stmt = $db->prepare("UPDATE users SET email_verified = 1, admin_approved = 1, is_active = 1 WHERE id = ?");
        $stmt->execute([$userId]);

        // Log the force activation
        $stmt = $db->prepare("INSERT INTO user_activation_logs (user_id, action, performed_by, notes) VALUES (?, 'auto_activated', ?, ?)");
        $stmt->execute([$userId, $adminId, $notes]);

        if ($defaultPlanId > 0 && function_exists('assignUserSubscription')) {
            if (!assignUserSubscription($userId, $defaultPlanId, 'admin_force_activation')) {
                throw new Exception('Failed to assign the default subscription plan during force activation.');
            }
        }

        $db->commit();

        // Send activation email to user
        $stmt = $db->prepare("SELECT email, first_name, last_name FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch();

        if ($user) {
            sendAccountActivatedEmail($user['email'], $user['first_name'] . ' ' . $user['last_name']);
        }

        return true;

    } catch (Exception $e) {
        if (isset($db)) {
            $db->rollBack();
        }
        error_log("Error force activating user account: " . $e->getMessage());
        return false;
    }
}

/**
 * Reject user account
 * @param int $userId User ID to reject
 * @param int $adminId Admin ID performing the rejection
 * @param string $notes Optional rejection notes
 * @return bool Success status
 */

function rejectUserAccount($userId, $adminId, $notes = '')
{
    try {
        $db = getDB();
        if (!$db instanceof PDO) {
            throw new Exception('Database connection unavailable');
        }
        $db->beginTransaction();

        // Update user rejection status
        $stmt = $db->prepare("UPDATE users SET admin_approved = 0, is_active = 0 WHERE id = ?");
        $stmt->execute([$userId]);

        // Log the rejection
        $stmt = $db->prepare("INSERT INTO user_activation_logs (user_id, action, performed_by, notes) VALUES (?, 'admin_rejected', ?, ?)");
        $stmt->execute([$userId, $adminId, $notes]);

        $db->commit();

        // Send rejection email to user
        $stmt = $db->prepare("SELECT email, first_name, last_name FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch();

        if ($user) {
            sendAccountRejectedEmail($user['email'], $user['first_name'] . ' ' . $user['last_name'], $notes);
        }

        return true;

    } catch (Exception $e) {
        if (isset($db)) {
            $db->rollBack();
        }
        error_log("Error rejecting user account: " . $e->getMessage());
        return false;
    }
}

/**
 * Notify admin of new user registration
 * @param int $userId User ID that just verified their email
 * @return bool True on success, false on failure
 */
function notifyAdminOfNewUser($userId)
{
    try {
        $db = getDB();

        // Get user details
        $stmt = $db->prepare("SELECT username, email, first_name, last_name, created_at FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch();

        if (!$user) {
            return false;
        }

        // Get admin emails
        $stmt = $db->prepare("SELECT email FROM users WHERE role = 'admin' AND is_active = 1");
        $stmt->execute();
        $admins = $stmt->fetchAll();

        if (empty($admins)) {
            return false;
        }

        $subject = 'New User Registration - Admin Approval Required';
        $userName = $user['first_name'] . ' ' . $user['last_name'];

        $systemTeamLabel = htmlspecialchars(getAppTeamLabel('System'), ENT_QUOTES, 'UTF-8');
        $message = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>New User Registration</title>
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: #28a745; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background: #f9f9f9; }
                .user-info { background: white; padding: 15px; border-left: 4px solid #28a745; margin: 15px 0; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h1>New User Registration</h1>
                </div>
                <div class="content">
                    <h2>New User Requires Approval</h2>
                    <p>A new user has registered and requires admin approval:</p>
                    <div class="user-info">
                        <strong>Name:</strong> ' . htmlspecialchars($userName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '<br>
                        <strong>Username:</strong> ' . htmlspecialchars($user['username'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '<br>
                        <strong>Email:</strong> ' . htmlspecialchars($user['email'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '<br>
                        <strong>Registration Date:</strong> ' . $user['created_at'] . '
                    </div>
                    <p>Please log in to the admin panel to approve or reject this user.</p>
                    <p>Best regards,<br>' . $systemTeamLabel . '</p>
                </div>
            </div>
        </body>
        </html>';

        $success = true;
        foreach ($admins as $admin) {
            if (!sendEmail($admin['email'], $subject, $message)) {
                $success = false;
            }
        }

        return $success;

    } catch (Exception $e) {
        error_log("Error notifying admin of new user: " . $e->getMessage());
        return false;
    }
}
?>
