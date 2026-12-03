<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
declare(strict_types=1);

if (PHP_SAPI !== 'cli' && !defined('CLI_ACCESS')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit("403 Forbidden: This script is CLI-only.\n");
}


function ensureDir(string $path): void
{
    if (!is_dir($path)) {
        if (!mkdir($path, 0755, true) && !is_dir($path)) {
            throw new RuntimeException("Failed to create directory: $path");
        }
    }
}

function shouldExclude(string $relPath): bool
{
    $relPath = str_replace('\\', '/', $relPath);

    $exact = [
        '.env',
        '.git',
        '.github',
        'node_modules',
        'install/.installed',
        'install/.rate_limits',
        'install/install_log.txt',
        'edu_platform.db',
        'release',
        'reports',
    ];
    if (in_array($relPath, $exact, true)) return true;

    $prefixes = [
        '.git/',
        '.github/',
        'node_modules/',
        '.trae/',
        '.cursor/',
        '.qoder/',
        'reports/',
        'release/',
    ];
    foreach ($prefixes as $p) {
        if (str_starts_with($relPath, $p)) return true;
    }

    if (str_starts_with($relPath, 'uploads/')) {
        $allowedUploadFiles = [
            'uploads/.htaccess',
            'uploads/manage.php',
            'uploads/browse.php',
            'uploads/download.php',
        ];
        return !in_array($relPath, $allowedUploadFiles, true);
    }

    if (str_starts_with($relPath, 'tmp/')) {
        return $relPath !== 'tmp/.htaccess';
    }

    if (str_starts_with($relPath, 'logs/')) {
        if ($relPath === 'logs/.htaccess') return false;
        return true;
    }

    if (str_starts_with($relPath, 'backups/')) {
        if ($relPath === 'backups/.htaccess') return false;
        return true;
    }

    // Local-only / non-production artifacts
    $localOnly = [
        '.use-php84-fpm',
        'composer.lock', // optional; regenerate on server if needed
    ];
    if (in_array($relPath, $localOnly, true)) {
        return true;
    }

    // Dev vendor/tests not required on shared hosting (procedural app still works without Composer)
    if (str_starts_with($relPath, 'vendor/') || str_starts_with($relPath, 'tests/')) {
        return true;
    }

    return false;
}

/**
 * Strip local-only Apache PHP-FPM routing before packaging for Hostinger.
 */
function sanitizeHtaccessForRelease(string $contents): string
{
    $pattern = '/# BEGIN EDUBASIC_LOCAL_PHP84.*?# END EDUBASIC_LOCAL_PHP84\s*(?:# -+\s*)?/s';
    $cleaned = preg_replace($pattern, '', $contents);
    return is_string($cleaned) ? $cleaned : $contents;
}

function addFolderToZip(ZipArchive $zip, string $rootDir, string $folder, array &$added): void
{
    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($folder, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    );

    foreach ($iterator as $fileInfo) {
        $absPath = $fileInfo->getPathname();
        $relPath = ltrim(str_replace($rootDir, '', $absPath), DIRECTORY_SEPARATOR);
        $relPath = str_replace(DIRECTORY_SEPARATOR, '/', $relPath);

        if ($relPath === '') continue;
        if (shouldExclude($relPath)) continue;

        if ($fileInfo->isDir()) {
            if (!isset($added[$relPath])) {
                $zip->addEmptyDir($relPath);
                $added[$relPath] = true;
            }
            continue;
        }

        if (!isset($added[$relPath])) {
            if ($relPath === '.htaccess') {
                $raw = file_get_contents($absPath);
                if ($raw === false) {
                    throw new RuntimeException("Unable to read .htaccess for release packaging");
                }
                $zip->addFromString($relPath, sanitizeHtaccessForRelease($raw));
            } else {
                $zip->addFile($absPath, $relPath);
            }
            $added[$relPath] = true;
        }
    }
}

$rootDir = realpath(__DIR__ . '/..');
if (!$rootDir) {
    fwrite(STDERR, "Unable to resolve project root.\n");
    exit(1);
}

// Durability gate: never build a release that omits the tracked bootstrap loader.
// A missing config/env.php produces a blank HTTP 500 on every page (2026-12-02 outage).
$requiredReleaseFiles = [
    'config/env.php',
    'config/db.php',
    'index.php',
    'includes/system_settings.php',
];
$missingReleaseFiles = [];
foreach ($requiredReleaseFiles as $requiredRel) {
    if (!is_file($rootDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $requiredRel))) {
        $missingReleaseFiles[] = $requiredRel;
    }
}
if ($missingReleaseFiles !== []) {
    fwrite(STDERR, "Refusing to build release; required files missing: " . implode(', ', $missingReleaseFiles) . "\n");
    exit(1);
}

$releaseDir = $rootDir . DIRECTORY_SEPARATOR . 'release';
ensureDir($releaseDir);

$stamp = date('Ymd_His');
$zipPath = $releaseDir . DIRECTORY_SEPARATOR . "EduBasic_release_$stamp.zip";

$zip = new ZipArchive();
$res = $zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);
if ($res !== true) {
    fwrite(STDERR, "Failed to create zip: $zipPath\n");
    exit(1);
}

$added = [];
addFolderToZip($zip, $rootDir, $rootDir, $added);

$zip->close();

// Verify the essential bootstrap loader actually landed inside the archive.
$verify = new ZipArchive();
if ($verify->open($zipPath) === true) {
    $missingInZip = [];
    foreach ($requiredReleaseFiles as $requiredRel) {
        if ($verify->locateName($requiredRel) === false) {
            $missingInZip[] = $requiredRel;
        }
    }
    $verify->close();
    if ($missingInZip !== []) {
        @unlink($zipPath);
        fwrite(STDERR, "Release verification failed; missing in zip: " . implode(', ', $missingInZip)
            . " — archive removed.\n");
        exit(1);
    }
}

echo "OK\n";
echo "ZIP=$zipPath\n";
echo "VERIFIED=config/env.php present in archive\n";
echo "NOTE=Upload this zip to hosting, then open /install/\n";
