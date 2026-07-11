<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * RFC 6238 TOTP (Google Authenticator / Authy / Microsoft Authenticator compatible)
 * Pure PHP — no Composer required.
 */

declare(strict_types=1);

class Totp
{
    public const PERIOD = 30;
    public const DIGITS = 6;
    public const ALGORITHM = 'sha1';
    public const SECRET_BYTES = 20; // 160-bit

    private const BASE32_ALPHABET = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';

    /**
     * Generate a new random Base32 secret for authenticator apps.
     */
    public static function generateSecret(int $bytes = self::SECRET_BYTES): string
    {
        return self::base32Encode(random_bytes(max(10, $bytes)));
    }

    /**
     * Current TOTP code for a secret (or for a specific time).
     */
    public static function getCode(string $secret, ?int $timestamp = null): string
    {
        $timestamp = $timestamp ?? time();
        $counter = intdiv($timestamp, self::PERIOD);
        return self::hotp(self::base32Decode($secret), $counter, self::DIGITS);
    }

    /**
     * Verify a user-submitted code with ±1 window (90s total).
     */
    public static function verify(string $secret, string $code, int $window = 1): bool
    {
        $code = preg_replace('/\s+/', '', trim($code)) ?? '';
        if (!preg_match('/^\d{6}$/', $code)) {
            return false;
        }

        $now = time();
        for ($i = -$window; $i <= $window; $i++) {
            $candidate = self::getCode($secret, $now + ($i * self::PERIOD));
            if (hash_equals($candidate, $code)) {
                return true;
            }
        }
        return false;
    }

    /**
     * otpauth:// URI for authenticator apps and QR barcodes.
     */
    public static function getProvisioningUri(string $secret, string $accountName, string $issuer): string
    {
        $issuer = trim($issuer) !== '' ? $issuer : 'EduBasic';
        $label = rawurlencode($issuer . ':' . $accountName);
        $query = http_build_query([
            'secret' => preg_replace('/\s+/', '', strtoupper($secret)),
            'issuer' => $issuer,
            'algorithm' => strtoupper(self::ALGORITHM),
            'digits' => self::DIGITS,
            'period' => self::PERIOD,
        ], '', '&', PHP_QUERY_RFC3986);

        return 'otpauth://totp/' . $label . '?' . $query;
    }

    /**
     * Build a QR image URL (HTTPS API) for the otpauth URI.
     * Manual secret entry always remains available offline.
     */
    public static function getQrImageUrl(string $otpauthUri, int $size = 220): string
    {
        $size = max(120, min(400, $size));
        return 'https://api.qrserver.com/v1/create-qr-code/?size='
            . $size . 'x' . $size
            . '&ecc=M&margin=8&data='
            . rawurlencode($otpauthUri);
    }

    /**
     * Local SVG QR barcode (no external network). Uses a compact pure-PHP encoder.
     */
    public static function getQrSvg(string $otpauthUri, int $moduleSize = 4): string
    {
        if (!class_exists('SimpleQrSvg', false)) {
            require_once __DIR__ . '/qr_svg.php';
        }
        return SimpleQrSvg::generate($otpauthUri, $moduleSize);
    }

    // ─── Internals ───────────────────────────────────────────────

    private static function hotp(string $key, int $counter, int $digits): string
    {
        $binCounter = pack('N*', 0, $counter); // 8-byte big-endian
        $hash = hash_hmac(self::ALGORITHM, $binCounter, $key, true);
        $offset = ord($hash[strlen($hash) - 1]) & 0x0f;
        $truncated = (
            ((ord($hash[$offset]) & 0x7f) << 24)
            | ((ord($hash[$offset + 1]) & 0xff) << 16)
            | ((ord($hash[$offset + 2]) & 0xff) << 8)
            | (ord($hash[$offset + 3]) & 0xff)
        );
        $otp = $truncated % (10 ** $digits);
        return str_pad((string) $otp, $digits, '0', STR_PAD_LEFT);
    }

    public static function base32Encode(string $data): string
    {
        $alphabet = self::BASE32_ALPHABET;
        $binary = '';
        foreach (str_split($data) as $char) {
            $binary .= str_pad(decbin(ord($char)), 8, '0', STR_PAD_LEFT);
        }
        $fiveBit = str_split($binary, 5);
        $out = '';
        foreach ($fiveBit as $chunk) {
            if (strlen($chunk) < 5) {
                $chunk = str_pad($chunk, 5, '0', STR_PAD_RIGHT);
            }
            $out .= $alphabet[bindec($chunk)];
        }
        return $out;
    }

    public static function base32Decode(string $b32): string
    {
        $b32 = strtoupper(preg_replace('/[^A-Z2-7]/', '', $b32) ?? '');
        $alphabet = self::BASE32_ALPHABET;
        $map = array_flip(str_split($alphabet));
        $binary = '';
        foreach (str_split($b32) as $char) {
            if (!isset($map[$char])) {
                continue;
            }
            $binary .= str_pad(decbin($map[$char]), 5, '0', STR_PAD_LEFT);
        }
        $bytes = str_split($binary, 8);
        $out = '';
        foreach ($bytes as $byte) {
            if (strlen($byte) === 8) {
                $out .= chr(bindec($byte));
            }
        }
        return $out;
    }

    /**
     * Group secret for readable manual entry (ABCD EFGH ...).
     */
    public static function formatSecretForDisplay(string $secret): string
    {
        $secret = strtoupper(preg_replace('/\s+/', '', $secret) ?? '');
        return trim(chunk_split($secret, 4, ' '));
    }
}
