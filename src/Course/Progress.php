<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

namespace EduBasic\Course;

use EduBasic\Database\Connection;
use PDO;
use ProgressService;

/**
 * Typed facade over legacy ProgressService.
 */
final class Progress
{
    private ProgressService $service;

    public function __construct(?PDO $pdo = null)
    {
        self::ensureServiceLoaded();
        $pdo ??= Connection::requirePdo();
        $this->service = new ProgressService($pdo);
    }

    public static function make(?PDO $pdo = null): self
    {
        return new self($pdo);
    }

    /**
     * @return array<string, mixed>
     */
    public function updateProgress(int $userId, int $courseId, string $status = 'completed'): array
    {
        if ($userId <= 0 || $courseId <= 0) {
            return ['success' => false, 'message' => 'Invalid user ID or course ID'];
        }
        $result = $this->service->updateProgress($userId, $courseId, $status);
        return is_array($result) ? $result : ['success' => false, 'message' => 'Unexpected progress result'];
    }

    /**
     * @return array<string, mixed>
     */
    public function markComplete(int $userId, int $courseId): array
    {
        return $this->updateProgress($userId, $courseId, 'completed');
    }

    /**
     * @return array<string, mixed>|null
     */
    public function get(int $userId, int $courseId): ?array
    {
        if ($userId <= 0 || $courseId <= 0) {
            return null;
        }
        $row = $this->service->getProgress($userId, $courseId);
        return is_array($row) ? $row : null;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function allForUser(int $userId): array
    {
        if ($userId <= 0) {
            return [];
        }
        $rows = $this->service->getAllProgress($userId);
        return is_array($rows) ? array_values($rows) : [];
    }

    public function isCompleted(int $userId, int $courseId): bool
    {
        if ($userId <= 0 || $courseId <= 0) {
            return false;
        }
        return (bool) $this->service->isCompleted($userId, $courseId);
    }

    /**
     * @return array{
     *   total_enrollments: int|float|string,
     *   completed_courses: int|float|string,
     *   in_progress_courses: int|float|string,
     *   not_started_courses: int|float|string,
     *   average_progress: int|float|string
     * }
     */
    public function completionStats(int $userId): array
    {
        $empty = [
            'total_enrollments' => 0,
            'completed_courses' => 0,
            'in_progress_courses' => 0,
            'not_started_courses' => 0,
            'average_progress' => 0,
        ];
        if ($userId <= 0) {
            return $empty;
        }
        $stats = $this->service->getCompletionStats($userId);
        return is_array($stats) ? array_merge($empty, $stats) : $empty;
    }

    public function saveCurrentSlide(int $userId, int $courseId, int $slideNumber): bool
    {
        if ($userId <= 0 || $courseId <= 0) {
            return false;
        }
        return (bool) $this->service->saveCurrentSlide($userId, $courseId, $slideNumber);
    }

    public function getCurrentSlide(int $userId, int $courseId): int
    {
        if ($userId <= 0 || $courseId <= 0) {
            return 1;
        }
        return (int) $this->service->getCurrentSlide($userId, $courseId);
    }

    public function legacy(): ProgressService
    {
        return $this->service;
    }

    private static function ensureServiceLoaded(): void
    {
        if (class_exists(ProgressService::class, false)) {
            return;
        }
        $path = dirname(__DIR__, 2) . '/includes/progress_service.php';
        if (is_file($path)) {
            require_once $path;
        }
    }
}
