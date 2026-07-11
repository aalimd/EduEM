<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

use EduBasic\Course\Progress;
use EduBasic\Database\Connection;
use PHPUnit\Framework\TestCase;

final class CourseProgressTest extends TestCase
{
    public function testInvalidIdsAreSafe(): void
    {
        $pdo = Connection::pdo();
        if ($pdo === null) {
            $this->markTestSkipped('Database unavailable');
        }

        $progress = Progress::make($pdo);
        $this->assertFalse(($progress->updateProgress(0, 1)['success'] ?? true));
        $this->assertFalse(($progress->updateProgress(1, 0)['success'] ?? true));
        $this->assertNull($progress->get(0, 1));
        $this->assertSame([], $progress->allForUser(0));
        $this->assertFalse($progress->isCompleted(0, 1));
        $this->assertFalse($progress->saveCurrentSlide(0, 1, 2));
        $this->assertSame(1, $progress->getCurrentSlide(0, 1));

        $stats = $progress->completionStats(0);
        $this->assertSame(0, (int) $stats['total_enrollments']);
        $this->assertArrayHasKey('average_progress', $stats);
    }

    public function testUnknownUserCourseDoesNotFatal(): void
    {
        $pdo = Connection::pdo();
        if ($pdo === null) {
            $this->markTestSkipped('Database unavailable');
        }

        $progress = Progress::make($pdo);
        $result = $progress->markComplete(999999, 999999);
        $this->assertIsArray($result);
        $this->assertArrayHasKey('success', $result);
        $this->assertFalse((bool) $result['success']);
        $this->assertNull($progress->get(999999, 999999));
        $this->assertFalse($progress->isCompleted(999999, 999999));
        $this->assertSame(1, $progress->getCurrentSlide(999999, 999999));
    }
}
