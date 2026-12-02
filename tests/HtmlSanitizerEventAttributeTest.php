<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class HtmlSanitizerEventAttributeTest extends TestCase
{
    public static function setUpBeforeClass(): void
    {
        require_once dirname(__DIR__) . '/includes/html_sanitizer.php';
    }

    #[DataProvider('eventPayloads')]
    public function testEventHandlersAreStripped(string $in, string $needle): void
    {
        $out = sanitizeCourseHtmlContent($in);
        $this->assertStringNotContainsStringIgnoringCase($needle, $out, $out);
        $this->assertStringNotContainsStringIgnoringCase('alert(1)', $out, $out);
    }

    public static function eventPayloads(): array
    {
        return [
            // No whitespace between quoted value and next attribute name (HTML5).
            ['<img src="x"onerror="alert(1)">', 'onerror'],
            ["<img src='x'onerror='alert(1)'>", 'onerror'],
            ['<a href="x"onclick="alert(1)">x</a>', 'onclick'],
            ['<a href="x"onmouseover="alert(1)">x</a>', 'onmouseover'],
            ['<img src="x" onerror="alert(1)">', 'onerror'],
            ['<img src=x onerror=alert(1)>', 'onerror'],
            ['<img src=x/onerror=alert(1)>', 'onerror'],
            ['<img/onerror=alert(1) src=x>', 'onerror'],
            ['<td background="javascript:alert(1)">x</td>', 'background'],
            ['<img srcset="x 1x, javascript:alert(1) 2x">', 'srcset'],
            ['<img srcset="x"onerror="alert(1)">', 'onerror'],
            ['<img srcset="x"onerror="alert(1)">', 'srcset'],
            ['<div data-on-click="eval(1)">x</div>', 'data-on-click'],
            ['<div data-on-click="eval(1)" data-on-mouseover="x">x</div>', 'data-on'],
            ['<img src="x"onerror="alert(1)"onclick="alert(1)">', 'onerror'],
            ['<img src="x"onerror="alert(1)"onclick="alert(1)">', 'onclick'],
            ['<p style="x"onmouseover="alert(1)">x</p>', 'onmouseover'],
            ['<p style="x"onmouseover="alert(1)">x</p>', 'style'],
            ['<a href="x"action="javascript:alert(1)">x</a>', 'action'],
            ['<a href="x"formaction="javascript:alert(1)">x</a>', 'formaction'],
            ['<img src="x"srcdoc="<script>alert(1)</script>">', 'srcdoc'],
            ['<div xmlns="x"onx="alert(1)">x</div>', 'onx'],
            ['<img src="javascript:alert(1)">', 'javascript:'],
            ['<img srcset="x 1x, https://evil/x 2x">', 'srcset'],
        ];
    }

    public function testSafeContentRemains(): void
    {
        $in = '<p class="lead"><strong>Hello</strong> <a href="https://example.com" title="t">x</a>'
            . '<img src="https://example.com/a.png" alt="a"></p>';
        $out = sanitizeCourseHtmlContent($in);
        $this->assertStringContainsString('<strong>Hello</strong>', $out);
        $this->assertStringContainsString('href="https://example.com"', $out);
        $this->assertStringContainsString('src="https://example.com/a.png"', $out);
        $this->assertStringContainsString('alt="a"', $out);
    }

    public function testSafeImageDataUriStillAllowed(): void
    {
        $out = sanitizeCourseHtmlContent('<img src="data:image/png;base64,iVBORw0KGgo=">');
        $this->assertStringContainsString('data:image/png;base64,', $out);
    }

    public function testSafeRelativeAndAbsoluteLinks(): void
    {
        $out = sanitizeCourseHtmlContent('<a href="/x">a</a><a href="https://e.com">b</a><a href="#">c</a>');
        $this->assertStringContainsString('href="/x"', $out);
        $this->assertStringContainsString('href="https://e.com"', $out);
        $this->assertStringContainsString('href="#"', $out);
    }
}
