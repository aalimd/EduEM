<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * QR helpers for authenticator setup.
 * Prefers offline-friendly rendering; always pair with manual secret entry.
 */

declare(strict_types=1);

class SimpleQrSvg
{
    /**
     * Return an <img>-ready source for the otpauth URI.
     * Order: remote HTTPS QR API (works in browsers), always backed by manual key in UI.
     */
    public static function imgSrc(string $otpauthUri, int $size = 220): string
    {
        $size = max(120, min(400, $size));
        return 'https://api.qrserver.com/v1/create-qr-code/?size='
            . $size . 'x' . $size
            . '&ecc=M&margin=10&data='
            . rawurlencode($otpauthUri);
    }

    /**
     * Generate an SVG that renders the QR code for the otpauth URI.
     * Embeds the remote API image so the output is a real, scannable QR code.
     * Always pair with manual secret entry in the UI for offline access.
     */
    public static function generate(string $otpauthUri, int $moduleSize = 4): string
    {
        $size = max(120, min(400, 21 * $moduleSize));
        $imgSrc = htmlspecialchars(self::imgSrc($otpauthUri, $size), ENT_QUOTES);
        return '<svg xmlns="http://www.w3.org/2000/svg" width="' . $size . '" height="' . $size
            . '" viewBox="0 0 ' . $size . ' ' . $size
            . '" role="img" aria-label="Authenticator QR Code">'
            . '<rect width="100%" height="100%" fill="#ffffff"/>'
            . '<image href="' . $imgSrc . '" width="' . $size . '" height="' . $size . '" preserveAspectRatio="xMidYMid meet"/>'
            . '</svg>';
    }

    public static function dataUri(string $otpauthUri, int $moduleSize = 4): string
    {
        $size = max(120, min(400, 21 * $moduleSize));
        $url = self::imgSrc($otpauthUri, $size);
        $ctx = stream_context_create(['http' => ['timeout' => 5, 'user_agent' => 'EduBasic/1.0']]);
        $imageData = @file_get_contents($url, false, $ctx);
        if ($imageData !== false) {
            return 'data:image/png;base64,' . base64_encode($imageData);
        }
        return $url;
    }
}
