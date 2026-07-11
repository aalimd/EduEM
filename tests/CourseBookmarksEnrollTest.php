<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

use EduBasic\Course\Bookmarks;
use EduBasic\Course\Enrollment;
use EduBasic\Database\Connection;
use PHPUnit\Framework\TestCase;

final class CourseBookmarksEnrollTest extends TestCase
{
    public function testBookmarkNormalizers(): void
    {
        $this->assertSame('slide_1', Bookmarks::normalizeSlideId('slide_1'));
        $this->assertSame('', Bookmarks::normalizeSlideId('bad id!'));
        $this->assertSame('', Bookmarks::normalizeSlideId(str_repeat('a', 81)));
        $this->assertSame('quiz', Bookmarks::normalizeSlideKind('QUIZ'));
        $this->assertSame('content', Bookmarks::normalizeSlideKind('nope'));
        $this->assertSame('Saved Slide', Bookmarks::normalizeNavLabel('   '));
        $this->assertSame('Airway basics', Bookmarks::normalizeNavLabel('<b>Airway   basics</b>'));
        $this->assertSame(3, Bookmarks::normalizeSlideIndex('3'));
        $this->assertNull(Bookmarks::normalizeSlideIndex(0));
        $this->assertNull(Bookmarks::normalizeSlideIndex('x'));
        $this->assertSame('Knowledge Check', Bookmarks::kindLabel('quiz'));
        $this->assertSame('Start', Bookmarks::kindLabel('intro'));
    }

    public function testEnrollInvalidIds(): void
    {
        $r = Enrollment::enroll(0, 1);
        $this->assertFalse($r['success']);
        $r2 = Enrollment::enroll(1, 0);
        $this->assertFalse($r2['success']);

        require_once dirname(__DIR__) . '/includes/course_functions.php';
        $this->assertFalse(enrollUser(0, 1)['success']);
        $this->assertNull(resolveUserCourseLimit(null, 1));
    }

    public function testEnrollAlreadyEnrolledFixture(): void
    {
        $pdo = Connection::pdo();
        if ($pdo === null) {
            $this->markTestSkipped('DB unavailable');
        }

        $stmt = $pdo->query("
            SELECT e.student_id, e.course_id
            FROM enrollments e
            JOIN users u ON u.id = e.student_id AND u.role = 'student' AND u.is_active = 1
            JOIN courses c ON c.id = e.course_id AND c.is_active = 1
                AND (c.is_free = 1 OR c.subscription_level = 'free')
            ORDER BY e.id DESC
            LIMIT 1
        ");
        $row = $stmt ? $stmt->fetch(PDO::FETCH_ASSOC) : false;
        if (!is_array($row)) {
            $this->markTestSkipped('No enrollment fixture');
        }

        $result = Enrollment::enroll((int) $row['student_id'], (int) $row['course_id']);
        $this->assertFalse($result['success']);
        $this->assertSame('Already enrolled', $result['message'] ?? '');
        $this->assertArrayHasKey('enrollment_id', $result);
    }
}
