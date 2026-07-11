<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

use EduBasic\Course\Notes;
use EduBasic\Security\Http;
use PHPUnit\Framework\TestCase;

final class SecurityHttpNotesTest extends TestCase
{
    public function testHttpSecurityHelpers(): void
    {
        $this->assertTrue(Http::isValidIpAddress('127.0.0.1'));
        $this->assertTrue(Http::isValidIpAddress('::1'));
        $this->assertFalse(Http::isValidIpAddress('not-an-ip'));

        $this->assertTrue(Http::isSecureContext('on', 80, ''));
        $this->assertTrue(Http::isSecureContext('', 443, ''));
        $this->assertTrue(Http::isSecureContext('', 80, 'https'));
        $this->assertFalse(Http::isSecureContext('', 80, 'http'));

        $this->assertSame('file.pdf', Http::sanitizeFilename('../../etc/passwd/file.pdf'));
        $this->assertSame('a.b', Http::sanitizeFilename('a...b'));
        $this->assertTrue(Http::isSafeCourseDirectoryName('BackPainManagement'));
        $this->assertFalse(Http::isSafeCourseDirectoryName('../evil'));
        $this->assertFalse(Http::isSafeCourseDirectoryName('has space'));

        $this->assertSame('#1e40af', Http::sanitizeCssColor('javascript:alert(1)'));
        $this->assertSame('#fff', Http::sanitizeCssColor('#fff'));
        $this->assertSame('navy', Http::sanitizeCssColor('Navy'));
        // length is desired hex string length (even)
        $this->assertSame(32, strlen(Http::generateSecureString(32)));
        $this->assertSame(16, strlen(Http::generateSecureString(16)));
        $this->assertTrue(Http::isTruthyFlag('YES'));
        $this->assertFalse(Http::isTruthyFlag('0'));
    }

    public function testResolveSafeCoursePath(): void
    {
        $path = Http::resolveSafeCourseFilePath('StandardTemplate', 'index.php');
        if ($path === null) {
            $this->markTestSkipped('courses root missing');
        }
        $this->assertStringContainsString('StandardTemplate', $path);
        $this->assertStringEndsWith('index.php', $path);
        $this->assertNull(Http::resolveSafeCourseFilePath('../x', 'index.php'));
        $this->assertNull(Http::resolveSafeCourseFilePath('Ok', '../secret.php'));
    }

    public function testNotesNormalizers(): void
    {
        $this->assertSame('slide', Notes::normalizeScopeType('SLIDE'));
        $this->assertSame('course', Notes::normalizeScopeType('course'));
        $this->assertSame('slide', Notes::normalizeScopeType('nope'));
        $this->assertSame('', Notes::normalizeSlideId('course', 'slide_1'));
        $this->assertSame('slide_1', Notes::normalizeSlideId('slide', 'slide_1'));
        $this->assertSame("a\n\nb", Notes::normalizeText("a\n\n\n\nb"));
        $this->assertSame('', Notes::normalizeText('   '));
        $this->assertSame('hello world', Notes::excerpt("hello\nworld", 100));
        $long = str_repeat('x', 200);
        $ex = Notes::excerpt($long, 20);
        $this->assertLessThanOrEqual(20, mb_strlen($ex));
        $this->assertStringEndsWith('…', $ex);
    }

    public function testBcWrappers(): void
    {
        require_once dirname(__DIR__) . '/includes/security.php';
        require_once dirname(__DIR__) . '/includes/student_notes.php';
        $this->assertSame(Http::sanitizeFilename('a/b'), sanitizeFilename('a/b'));
        $this->assertSame(Http::isValidIpAddress('1.1.1.1'), isValidIpAddress('1.1.1.1'));
        $this->assertSame(Notes::normalizeScopeType('course'), studentNoteNormalizeScopeType('course'));
        $this->assertSame(Notes::excerpt('hi', 10), studentNoteExcerpt('hi', 10));
    }
}
