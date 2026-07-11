<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Private upload storage helpers.
 *
 * Uploaded course files should live outside the public web path whenever
 * possible. We keep the database-stored relative path stable so existing rows
 * do not need schema changes, and we support a legacy public-uploads fallback
 * during migration.
 */

require_once __DIR__ . '/../config/env.php';

if (!function_exists('normalizeCourseUploadRelativePath')) {
    function normalizeCourseUploadRelativePath($storedPath)
    {
        if (!is_string($storedPath)) {
            return null;
        }

        $storedPath = trim(str_replace('\\', '/', $storedPath));
        $storedPath = ltrim($storedPath, '/');

        if ($storedPath === '' || str_contains($storedPath, "\0")) {
            return null;
        }

        $segments = array_values(array_filter(explode('/', $storedPath), 'strlen'));
        if (empty($segments)) {
            return null;
        }

        foreach ($segments as $segment) {
            if ($segment === '.' || $segment === '..' || !preg_match('/^[A-Za-z0-9._-]+$/', $segment)) {
                return null;
            }
        }

        return implode('/', $segments);
    }
}

if (!function_exists('getLegacyCourseUploadsRoot')) {
    function getLegacyCourseUploadsRoot()
    {
        static $legacyRoot = null;

        if ($legacyRoot !== null) {
            return $legacyRoot;
        }

        $path = dirname(__DIR__) . '/uploads';
        $legacyRoot = realpath($path) ?: $path;

        return $legacyRoot;
    }
}

if (!function_exists('getPrivateCourseUploadsRoot')) {
    function getPrivateCourseUploadsRoot()
    {
        static $privateRoot = null;

        if ($privateRoot !== null) {
            return $privateRoot;
        }

        $appRoot = dirname(__DIR__);
        $documentRoot = rtrim((string) ($_SERVER['DOCUMENT_ROOT'] ?? ''), '/\\');
        $configured = trim((string) EnvLoader::get('PRIVATE_UPLOADS_DIR', ''));

        $candidates = [];
        if ($configured !== '') {
            $candidates[] = $configured;
        }

        if ($documentRoot !== '') {
            $candidates[] = dirname($documentRoot) . DIRECTORY_SEPARATOR . 'edubasic_private_uploads';
        }

        $candidates[] = dirname(__DIR__, 3) . DIRECTORY_SEPARATOR . 'edubasic_private_uploads';
        $candidates[] = $appRoot . DIRECTORY_SEPARATOR . 'tmp' . DIRECTORY_SEPARATOR . 'private_uploads';
        $candidates[] = sys_get_temp_dir() . DIRECTORY_SEPARATOR . 'edubasic_private_uploads';

        $seen = [];
        foreach ($candidates as $candidate) {
            if (!is_string($candidate) || trim($candidate) === '') {
                continue;
            }

            $candidate = rtrim($candidate, '/\\');
            if ($candidate === '' || isset($seen[$candidate])) {
                continue;
            }
            $seen[$candidate] = true;

            if (!is_dir($candidate) && !@mkdir($candidate, 0700, true)) {
                continue;
            }

            if (!is_dir($candidate) || !is_writable($candidate)) {
                continue;
            }

            @chmod($candidate, 0700);

            $resolved = realpath($candidate) ?: $candidate;
            if ($documentRoot !== '' && strpos($resolved, $documentRoot . DIRECTORY_SEPARATOR) === 0) {
                error_log('Private uploads root fell back inside the document root; ensure .htaccess denies access: ' . $resolved);
            }

            $privateRoot = $resolved;
            return $privateRoot;
        }

        throw new RuntimeException('No writable private upload storage directory is available.');
    }
}

if (!function_exists('ensurePrivateCourseUploadDirectory')) {
    function ensurePrivateCourseUploadDirectory($courseId)
    {
        $courseId = (int) $courseId;
        if ($courseId <= 0) {
            throw new InvalidArgumentException('Course ID must be a positive integer.');
        }

        $directory = getPrivateCourseUploadsRoot() . DIRECTORY_SEPARATOR . 'course_' . $courseId;
        if (!is_dir($directory) && !@mkdir($directory, 0700, true)) {
            throw new RuntimeException('Failed to create private upload directory: ' . $directory);
        }

        @chmod($directory, 0700);

        return $directory;
    }
}

if (!function_exists('buildPrivateCourseUploadTarget')) {
    function buildPrivateCourseUploadTarget($courseId, $filename)
    {
        $courseId = (int) $courseId;
        $filename = basename((string) $filename);

        if ($courseId <= 0 || $filename === '' || !preg_match('/^[A-Za-z0-9._-]+$/', $filename)) {
            throw new InvalidArgumentException('Invalid private upload target.');
        }

        $directory = ensurePrivateCourseUploadDirectory($courseId);
        $relativePath = 'course_' . $courseId . '/' . $filename;

        return [
            'relative_path' => $relativePath,
            'absolute_path' => $directory . DIRECTORY_SEPARATOR . $filename,
        ];
    }
}

if (!function_exists('resolveCourseUploadStoragePath')) {
    function resolveCourseUploadStoragePath($storedPath)
    {
        $relativePath = normalizeCourseUploadRelativePath($storedPath);
        if ($relativePath === null) {
            return [
                'relative_path' => null,
                'path' => null,
                'source' => null,
                'private_path' => null,
                'legacy_path' => null,
            ];
        }

        $privateRoot = realpath(getPrivateCourseUploadsRoot()) ?: getPrivateCourseUploadsRoot();
        $legacyRoot = realpath(getLegacyCourseUploadsRoot()) ?: getLegacyCourseUploadsRoot();
        $privatePath = $privateRoot . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);
        $legacyPath = $legacyRoot . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);

        $pathIsInside = static function ($candidate, $root) {
            $resolved = realpath($candidate);
            $rootResolved = realpath($root) ?: $root;
            if ($resolved === false || $rootResolved === false || $rootResolved === '') {
                return false;
            }
            $rootResolved = rtrim(str_replace('\\', '/', $rootResolved), '/');
            $resolvedNorm = str_replace('\\', '/', $resolved);
            return $resolvedNorm === $rootResolved
                || strpos($resolvedNorm, $rootResolved . '/') === 0;
        };

        if (is_file($privatePath) && $pathIsInside($privatePath, $privateRoot)) {
            $resolvedPrivate = realpath($privatePath) ?: $privatePath;
            return [
                'relative_path' => $relativePath,
                'path' => $resolvedPrivate,
                'source' => 'private',
                'private_path' => $resolvedPrivate,
                'legacy_path' => $legacyPath,
            ];
        }

        if (is_file($legacyPath) && $pathIsInside($legacyPath, $legacyRoot)) {
            $resolvedLegacy = realpath($legacyPath) ?: $legacyPath;
            return [
                'relative_path' => $relativePath,
                'path' => $resolvedLegacy,
                'source' => 'legacy',
                'private_path' => $privatePath,
                'legacy_path' => $resolvedLegacy,
            ];
        }

        return [
            'relative_path' => $relativePath,
            'path' => null,
            'source' => null,
            'private_path' => $privatePath,
            'legacy_path' => $legacyPath,
        ];
    }
}
