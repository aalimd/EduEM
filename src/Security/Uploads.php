<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

namespace EduBasic\Security;

/**
 * Upload safety checks for course materials / general document uploads.
 */
final class Uploads
{
    public const MAX_BYTES = 10485760; // 10MB

    /** @var list<string> */
    public const ALLOWED_EXTENSIONS = [
        'pdf', 'doc', 'docx', 'ppt', 'pptx', 'xls', 'xlsx',
        'txt', 'jpg', 'jpeg', 'png', 'gif', 'webp', 'zip',
    ];

    /**
     * @return array<string, list<string>>
     */
    public static function allowedMimesByExtension(): array
    {
        return [
            'pdf' => ['application/pdf'],
            'doc' => ['application/msword', 'application/octet-stream'],
            'docx' => [
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'application/zip',
                'application/octet-stream',
            ],
            'ppt' => ['application/vnd.ms-powerpoint', 'application/octet-stream'],
            'pptx' => [
                'application/vnd.openxmlformats-officedocument.presentationml.presentation',
                'application/zip',
                'application/octet-stream',
            ],
            'xls' => ['application/vnd.ms-excel', 'application/octet-stream'],
            'xlsx' => [
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'application/zip',
                'application/octet-stream',
            ],
            'txt' => ['text/plain'],
            'jpg' => ['image/jpeg'],
            'jpeg' => ['image/jpeg'],
            'png' => ['image/png'],
            'gif' => ['image/gif'],
            'webp' => ['image/webp'],
            'zip' => ['application/zip', 'application/x-zip-compressed', 'application/octet-stream'],
        ];
    }

    /**
     * @param array<string, mixed> $file $_FILES[...] entry
     */
    public static function isSafe(array $file): bool
    {
        if (empty($file['tmp_name']) || !is_uploaded_file((string) $file['tmp_name'])) {
            return false;
        }

        if (($file['size'] ?? 0) > self::MAX_BYTES || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return false;
        }

        $originalName = (string) ($file['name'] ?? '');
        if ($originalName === '' || str_contains($originalName, "\0") || strlen($originalName) > 255) {
            return false;
        }

        $lowerName = strtolower($originalName);
        if (preg_match('/\.(php\d*|phtml|phar|cgi|pl|asp|aspx|jsp|htaccess|htpasswd)(\.|$)/i', $lowerName)) {
            return false;
        }

        $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
        if ($extension === '' || !in_array($extension, self::ALLOWED_EXTENSIONS, true)) {
            return false;
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        if ($finfo === false) {
            return false;
        }
        $mimeType = (string) finfo_file($finfo, (string) $file['tmp_name']);
        finfo_close($finfo);

        $allowedForExt = self::allowedMimesByExtension()[$extension] ?? [];
        if ($allowedForExt === [] || !in_array($mimeType, $allowedForExt, true)) {
            return false;
        }

        if ($extension === 'txt') {
            $sample = (string) @file_get_contents((string) $file['tmp_name'], false, null, 0, 4096);
            if ($sample !== '' && preg_match('/<\?(php|=)|<script/i', $sample)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Pure filename extension checks (no filesystem).
     */
    public static function isAllowedExtension(string $filename): bool
    {
        $filename = (string) $filename;
        if ($filename === '' || str_contains($filename, "\0") || strlen($filename) > 255) {
            return false;
        }
        $lowerName = strtolower($filename);
        if (preg_match('/\.(php\d*|phtml|phar|cgi|pl|asp|aspx|jsp|htaccess|htpasswd)(\.|$)/i', $lowerName)) {
            return false;
        }
        $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        return $extension !== '' && in_array($extension, self::ALLOWED_EXTENSIONS, true);
    }
}
