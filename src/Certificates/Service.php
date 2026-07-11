<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

namespace EduBasic\Certificates;

/**
 * Certificate settings, issuance, lookup, and tracking.
 * Owns logic formerly in includes/certificate_functions.php.
 */
final class Service
{
    /** @var array<string, mixed>|null */
    private static ?array $settingsCache = null;

    /** @var string|null */
    private static ?string $userColumnCache = null;

    /**
     * @return array<string, mixed>
     */
    public static function defaultSettings(): array
    {
        return [
            'primary_color' => '#1e40af',
            'secondary_color' => '#3b82f6',
            'accent_color' => '#60a5fa',
            'background_color' => '#ffffff',
            'text_color' => '#374151',
            'title_font' => 'Playfair Display',
            'body_font' => 'Inter',
            'title_size' => 48,
            'body_size' => 18,
            'certificate_title' => 'Certificate of Completion',
            'certificate_subtitle' => 'Awarded for Successful Course Completion',
            'body_text' => 'has successfully completed the course requirements and demonstrated proficiency in',
            'footer_text' => 'Through dedication, perseverance, and commitment to excellence in medical education.',
            'organization_name' => function_exists('getAppBrandName') ? getAppBrandName() : 'EM Edu Platform',
            'show_qr_code' => 1,
            'show_certificate_number' => 1,
            'show_completion_date' => 1,
            'show_course_details' => 1,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function settings(): array
    {
        if (self::$settingsCache !== null) {
            return self::$settingsCache;
        }

        $cacheKey = 'certificate_settings';
        if (function_exists('getCachedData')) {
            $cached = getCachedData($cacheKey, 3600);
            if (is_array($cached)) {
                self::$settingsCache = $cached;
                return self::$settingsCache;
            }
        }

        try {
            $db = self::pdo();
            if ($db === null) {
                self::$settingsCache = self::defaultSettings();
                return self::$settingsCache;
            }
            $stmt = $db->query('SELECT * FROM certificate_settings WHERE id = 1');
            $row = $stmt ? $stmt->fetch(\PDO::FETCH_ASSOC) : false;
            if (is_array($row)) {
                self::$settingsCache = $row;
                if (function_exists('setCachedData')) {
                    setCachedData($cacheKey, $row);
                }
                return self::$settingsCache;
            }
        } catch (\Throwable $e) {
            error_log('Error loading certificate settings: ' . $e->getMessage());
        }

        self::$settingsCache = self::defaultSettings();
        return self::$settingsCache;
    }

    public static function clearSettingsCache(): void
    {
        self::$settingsCache = null;
        if (function_exists('clearCache')) {
            clearCache('certificate_settings');
        }
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function signatures(): array
    {
        try {
            $db = self::pdo();
            if ($db === null) {
                return [];
            }
            $stmt = $db->query("
                SELECT * FROM certificate_signatures
                WHERE is_active = 1
                ORDER BY sort_order, id
            ");
            $rows = $stmt ? $stmt->fetchAll(\PDO::FETCH_ASSOC) : false;
            return is_array($rows) ? array_values($rows) : [];
        } catch (\Throwable $e) {
            error_log('Error loading certificate signatures: ' . $e->getMessage());
            return [];
        }
    }

    public static function generateNumber(int $userId, int $courseId): string
    {
        $timestamp = time();
        $random = str_pad((string) mt_rand(0, 9999), 4, '0', STR_PAD_LEFT);
        return sprintf(
            'CERT-%04d-%06d-%s-%s',
            $courseId,
            $userId,
            date('Ymd', $timestamp),
            $random
        );
    }

    public static function generateVerificationCode(): string
    {
        return bin2hex(random_bytes(16));
    }

    /**
     * @throws \RuntimeException if course not completed
     */
    public static function issue(int $userId, int $courseId, int $enrollmentId): int
    {
        $db = self::pdo();
        if ($db === null) {
            throw new \RuntimeException('Database connection failed');
        }

        $certUserColumn = self::userColumn($db);

        $stmt = $db->prepare("
            SELECT id FROM certificates_issued
            WHERE {$certUserColumn} = ? AND course_id = ? AND enrollment_id = ?
        ");
        $stmt->execute([$userId, $courseId, $enrollmentId]);
        $existing = $stmt->fetch(\PDO::FETCH_ASSOC) ?: null;
        if (is_array($existing)) {
            return (int) $existing['id'];
        }

        $stmt = $db->prepare("
            SELECT
                u.first_name, u.last_name,
                c.title, c.category, c.level,
                e.completion_date
            FROM enrollments e
            JOIN users u ON e.student_id = u.id
            JOIN courses c ON e.course_id = c.id
            WHERE e.id = ? AND e.completion_status = 'completed'
        ");
        $stmt->execute([$enrollmentId]);
        $data = $stmt->fetch(\PDO::FETCH_ASSOC) ?: null;

        if (!is_array($data)) {
            throw new \RuntimeException('Course not completed');
        }

        $certNumber = self::generateNumber($userId, $courseId);
        $verificationCode = self::generateVerificationCode();

        $stmt = $db->prepare("
            INSERT INTO certificates_issued
            (certificate_number, {$certUserColumn}, course_id, enrollment_id,
             student_name, course_title, course_category, course_level,
             completion_date, verification_code)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $certNumber,
            $userId,
            $courseId,
            $enrollmentId,
            trim(($data['first_name'] ?? '') . ' ' . ($data['last_name'] ?? '')),
            $data['title'],
            $data['category'],
            $data['level'],
            $data['completion_date'],
            $verificationCode,
        ]);

        return (int) $db->lastInsertId();
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function forUser(int $userId): array
    {
        if ($userId <= 0) {
            return [];
        }
        try {
            $db = self::pdo();
            if ($db === null) {
                return [];
            }
            $certUserColumn = self::userColumn($db);
            $stmt = $db->prepare("
                SELECT
                    ci.*,
                    c.title as course_title,
                    c.category
                FROM certificates_issued ci
                JOIN courses c ON ci.course_id = c.id
                WHERE ci.{$certUserColumn} = ? AND ci.is_valid = 1
                ORDER BY ci.issue_date DESC
            ");
            $stmt->execute([$userId]);
            $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            return is_array($rows) ? array_values($rows) : [];
        } catch (\Throwable $e) {
            error_log('Error getting user certificates: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * @return array<string, mixed>|false
     */
    public static function byId(int $certificateId): array|false
    {
        if ($certificateId <= 0) {
            return false;
        }
        try {
            $db = self::pdo();
            if ($db === null) {
                return false;
            }
            $stmt = $db->prepare('SELECT * FROM certificates_issued WHERE id = ? AND is_valid = 1');
            $stmt->execute([$certificateId]);
            $row = $stmt->fetch(\PDO::FETCH_ASSOC);
            return is_array($row) ? $row : false;
        } catch (\Throwable $e) {
            error_log('Error getting certificate: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * @return array<string, mixed>|false
     */
    public static function verify(string $certificateNumber, ?string $verificationCode = null): array|false
    {
        $certificateNumber = trim($certificateNumber);
        if ($certificateNumber === '') {
            return false;
        }
        try {
            $db = self::pdo();
            if ($db === null) {
                return false;
            }
            if ($verificationCode !== null && $verificationCode !== '') {
                $stmt = $db->prepare("
                    SELECT * FROM certificates_issued
                    WHERE certificate_number = ? AND verification_code = ? AND is_valid = 1
                ");
                $stmt->execute([$certificateNumber, $verificationCode]);
            } else {
                $stmt = $db->prepare("
                    SELECT * FROM certificates_issued
                    WHERE certificate_number = ? AND is_valid = 1
                ");
                $stmt->execute([$certificateNumber]);
            }
            $row = $stmt->fetch(\PDO::FETCH_ASSOC);
            return is_array($row) ? $row : false;
        } catch (\Throwable $e) {
            error_log('Error verifying certificate: ' . $e->getMessage());
            return false;
        }
    }

    public static function trackDownload(int $certificateId): bool
    {
        if ($certificateId <= 0) {
            return false;
        }
        try {
            $db = self::pdo();
            if ($db === null) {
                return false;
            }
            $stmt = $db->prepare("
                UPDATE certificates_issued
                SET download_count = download_count + 1,
                    last_downloaded = NOW()
                WHERE id = ?
            ");
            $stmt->execute([$certificateId]);
            return true;
        } catch (\Throwable $e) {
            error_log('Error tracking certificate download: ' . $e->getMessage());
            return false;
        }
    }

    public static function trackEmail(int $certificateId): bool
    {
        if ($certificateId <= 0) {
            return false;
        }
        try {
            $db = self::pdo();
            if ($db === null) {
                return false;
            }
            $stmt = $db->prepare("
                UPDATE certificates_issued
                SET emailed_count = emailed_count + 1,
                    last_emailed = NOW()
                WHERE id = ?
            ");
            $stmt->execute([$certificateId]);
            return true;
        } catch (\Throwable $e) {
            error_log('Error tracking certificate email: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * @return array<string, mixed>|false
     */
    public static function forUserCourse(int $userId, int $courseId): array|false
    {
        if ($userId <= 0 || $courseId <= 0) {
            return false;
        }
        try {
            $db = self::pdo();
            if ($db === null) {
                return false;
            }
            $certUserColumn = self::userColumn($db);
            $stmt = $db->prepare("
                SELECT * FROM certificates_issued
                WHERE {$certUserColumn} = ? AND course_id = ? AND is_valid = 1
                ORDER BY issue_date DESC
                LIMIT 1
            ");
            $stmt->execute([$userId, $courseId]);
            $row = $stmt->fetch(\PDO::FETCH_ASSOC);
            return is_array($row) ? $row : false;
        } catch (\Throwable $e) {
            error_log('Error getting certificate for user/course: ' . $e->getMessage());
            return false;
        }
    }

    private static function userColumn(\PDO $db): string
    {
        if (self::$userColumnCache !== null) {
            return self::$userColumnCache;
        }
        $certUserColumn = 'student_id';
        try {
            $colStmt = $db->query("SHOW COLUMNS FROM certificates_issued LIKE 'user_id'");
            if ($colStmt && $colStmt->fetch()) {
                $certUserColumn = 'user_id';
            }
        } catch (\Throwable $e) {
            error_log('certificate user column probe: ' . $e->getMessage());
        }
        self::$userColumnCache = $certUserColumn;
        return $certUserColumn;
    }

    private static function pdo(): ?\PDO
    {
        if (!function_exists('getDB')) {
            $path = dirname(__DIR__, 2) . '/config/db.php';
            if (is_file($path)) {
                require_once $path;
            }
        }
        if (!function_exists('getDB')) {
            return null;
        }
        $db = getDB();
        return $db instanceof \PDO ? $db : null;
    }
}
