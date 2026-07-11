<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Input Validation and Sanitization Helpers
 * Provides secure input handling as required by security rules
 */

/**
 * Sanitize string input (PHP 8.4+ safe strip_tags / control-char cleanup).
 */
function sanitizeString(mixed $input, int $maxLength = 255): string
{
    if (!is_string($input)) {
        return '';
    }

    $input = trim($input);

    // Strip HTML tags and control characters
    $input = strip_tags($input);

    // Remove any remaining null bytes and control characters
    $input = str_replace(["\0", "\r"], '', $input);
    if ($maxLength > 0) {
        $input = substr($input, 0, $maxLength);
    }
    return $input;
}

/**
 * Validate email address
 */
function validateEmail(mixed $email): bool
{
    return filter_var((string) $email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Validate username (alphanumeric, underscore, dash only)
 */
function validateUsername(mixed $username): bool
{
    return (bool) preg_match('/^[a-zA-Z0-9_-]{3,50}$/', (string) $username);
}

/**
 * Validate password strength
 */
function validatePassword(mixed $password): bool
{
    $password = (string) $password;
    // At least 8 characters, 1 uppercase, 1 lowercase, 1 number
    return strlen($password) >= 8 &&
        preg_match('/[A-Z]/', $password) &&
        preg_match('/[a-z]/', $password) &&
        preg_match('/[0-9]/', $password);
}

/**
 * Validate course directory name
 */
function validateDirectoryName(mixed $name): bool
{
    $name = (string) $name;
    // Only allow letters, numbers, hyphens, underscores
    return preg_match('/^[a-zA-Z0-9_-]{1,100}$/', $name) === 1 && $name !== '';
}

/**
 * Sanitize HTML content (basic)
 */
function sanitizeHtml($html)
{
    // Allow only basic HTML tags
    $allowed_tags = '<p><br><strong><em><u><h1><h2><h3><h4><h5><h6><ul><ol><li><a><img>';
    $html = strip_tags($html, $allowed_tags);

    // Remove dangerous attributes (event handlers like onclick, onload, etc.)
    $html = preg_replace('/\s+on\w+\s*=\s*(["\']).*?\1/isu', '', $html);
    $html = preg_replace('/\s+on\w+\s*=\s*[^>\s]+/iu', '', $html);

    // Remove dangerous protocols in href/src (quoted and unquoted)
    $html = preg_replace('/\s+href\s*=\s*(["\'])\s*(?:javascript|data|vbscript):[^"\']*\1/iu', ' href="#"', $html);
    $html = preg_replace('/\s+href\s*=\s*(?:javascript|data|vbscript):[^>\s]+/iu', ' href="#"', $html);
    $html = preg_replace('/\s+src\s*=\s*(["\'])\s*(?:javascript|data|vbscript):[^"\']*\1/iu', ' src=""', $html);
    $html = preg_replace('/\s+src\s*=\s*(?:javascript|data|vbscript):[^>\s]+/iu', ' src=""', $html);

    return $html;
}

/**
 * Validate numeric input
 */
function validateNumeric($input, $min = null, $max = null)
{
    if (!is_numeric($input)) {
        return false;
    }

    $num = (float) $input;

    if ($min !== null && $num < $min) {
        return false;
    }

    if ($max !== null && $num > $max) {
        return false;
    }

    return true;
}

/**
 * Validate required fields
 */
function validateRequired($fields)
{
    $errors = [];

    foreach ($fields as $field => $value) {
        if (empty(trim($value))) {
            $errors[] = ucfirst(str_replace('_', ' ', $field)) . ' is required';
        }
    }

    return $errors;
}

/**
 * Clean array input (for multiple selections)
 */
function cleanArrayInput($input)
{
    if (!is_array($input)) {
        return [];
    }

    return array_map(function ($item) {
        return sanitizeString($item);
    }, array_filter($input));
}

/**
 * Validate file upload
 */
function validateFileUpload($file, $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'pdf'], $maxSize = null)
{
    // Auto-detect upload limit if not specified
    if ($maxSize === null) {
        $uploadMax = ini_get('upload_max_filesize');
        $postMax = ini_get('post_max_size');

        // Helper to convert size string to bytes
        $convertToBytes = function ($val) {
            $val = trim((string) $val);
            if ($val === '') {
                return 0;
            }

            if (!preg_match('/^(\d+)\s*([gmk])?$/i', $val, $matches)) {
                return (int) $val;
            }

            $size = (int) $matches[1];
            $unit = strtolower($matches[2] ?? '');
            $multipliers = [
                '' => 1,
                'k' => 1024,
                'm' => 1024 * 1024,
                'g' => 1024 * 1024 * 1024
            ];

            return $size * ($multipliers[$unit] ?? 1);
        };

        $maxSize = min(
            $convertToBytes($uploadMax),
            $convertToBytes($postMax),
            5242880 // 5MB fallback
        );
    }

    $errors = [];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'File upload failed';
        return $errors;
    }

    // Check file size
    if ($file['size'] > $maxSize) {
        $errors[] = 'File size exceeds limit (' . round($maxSize / 1024 / 1024, 1) . 'MB)';
    }

    // Check file type
    $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($fileExt, $allowedTypes)) {
        $errors[] = 'File type not allowed. Allowed types: ' . implode(', ', $allowedTypes);
    }

    // Check if file is actually uploaded
    if (!is_uploaded_file($file['tmp_name'])) {
        $errors[] = 'Invalid file upload';
    }

    return $errors;
}

/**
 * Generate secure filename
 */
function generateSecureFilename($originalName)
{
    $originalName = basename((string) $originalName);
    $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    $basename = pathinfo($originalName, PATHINFO_FILENAME);

    $allowedExtensions = [
        'pdf', 'doc', 'docx', 'ppt', 'pptx', 'xls', 'xlsx',
        'txt', 'jpg', 'jpeg', 'png', 'gif', 'webp', 'zip',
    ];
    if ($ext === '' || !in_array($ext, $allowedExtensions, true)) {
        $ext = 'bin';
    }

    // Clean basename
    $basename = preg_replace('/[^a-zA-Z0-9_-]/', '', (string) $basename);
    $basename = substr((string) $basename, 0, 50); // Limit length
    if ($basename === '') {
        $basename = 'file';
    }

    // Add timestamp for uniqueness
    $timestamp = date('YmdHis');
    $random = bin2hex(random_bytes(4));

    return $basename . '_' . $timestamp . '_' . $random . '.' . $ext;
}

/**
 * Validate external URL for file links
 * Supports Google Drive, OneDrive, and general HTTPS URLs
 */
function validateExternalUrl($url)
{
    if (empty($url)) {
        return ['valid' => false, 'error' => 'URL is required'];
    }

    // Basic URL format validation
    if (!filter_var($url, FILTER_VALIDATE_URL)) {
        return ['valid' => false, 'error' => 'Invalid URL format'];
    }

    // Only allow HTTPS URLs for security
    $parsedUrl = parse_url($url);
    if (!isset($parsedUrl['scheme']) || strtolower($parsedUrl['scheme']) !== 'https') {
        return ['valid' => false, 'error' => 'Only HTTPS URLs are allowed for security'];
    }

    // Check for common file sharing services
    $host = strtolower($parsedUrl['host'] ?? '');
    
    // Google Drive links
    if (str_contains($host, 'drive.google.com') || str_contains($host, 'docs.google.com')) {
        // Check if it's a sharing link (contains /file/d/ or /open?id=)
        if (str_contains($url, '/file/d/') || str_contains($url, '/open?id=') || str_contains($url, '/uc?export=download')) {
            return ['valid' => true, 'type' => 'google_drive'];
        }
        return ['valid' => true, 'type' => 'google_drive', 'warning' => 'Make sure the Google Drive link is set to "Anyone with the link can view"'];
    }

    // OneDrive links
    if (str_contains($host, 'onedrive.live.com') || str_contains($host, '1drv.ms') || str_contains($host, 'sharepoint.com')) {
        return ['valid' => true, 'type' => 'onedrive', 'warning' => 'Make sure the OneDrive link is set to "Anyone with the link can view"'];
    }

    // Dropbox links
    if (str_contains($host, 'dropbox.com')) {
        return ['valid' => true, 'type' => 'dropbox', 'warning' => 'Make sure the Dropbox link is set to "Anyone with the link can view"'];
    }

    // General HTTPS URL (allow any secure URL)
    return ['valid' => true, 'type' => 'general'];
}

/**
 * Normalize Google Drive URL to direct download format (if possible)
 */
function normalizeGoogleDriveUrl($url)
{
    // Convert Google Drive view link to download link if possible
    // Format: https://drive.google.com/file/d/FILE_ID/view -> https://drive.google.com/uc?export=download&id=FILE_ID
    if (preg_match('/drive\.google\.com\/file\/d\/([a-zA-Z0-9_-]+)/', $url, $matches)) {
        return 'https://drive.google.com/uc?export=download&id=' . $matches[1];
    }
    
    // Already in download format or open format
    return $url;
}
?>
