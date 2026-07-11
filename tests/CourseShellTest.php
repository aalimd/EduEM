<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

use EduBasic\Course\Shell;
use PHPUnit\Framework\TestCase;

final class CourseShellTest extends TestCase
{
    public function testEscapeAndPlainText(): void
    {
        $this->assertSame('&lt;b&gt;', Shell::escape('<b>'));
        $this->assertSame('Hello world', Shell::plainText('<p>Hello <strong>world</strong></p>'));
        $this->assertSame(2, Shell::wordCount('<p>Hello world</p>'));
    }

    public function testTonePaletteDefaults(): void
    {
        $primary = Shell::tonePalette('primary');
        $this->assertArrayHasKey('border', $primary);
        $this->assertArrayHasKey('text', $primary);
        $this->assertArrayHasKey('icon', $primary);

        $unknown = Shell::tonePalette('not-a-real-tone');
        $this->assertSame($primary['border'], $unknown['border']);
    }

    public function testLegacyBookmarkConfigShape(): void
    {
        // No student session → disabled bookmarks, still structured
        $cfg = Shell::legacyBookmarkConfig(0);
        $this->assertIsArray($cfg);
        $this->assertArrayHasKey('enabled', $cfg);
        $this->assertArrayHasKey('toggleUrl', $cfg);
        $this->assertArrayHasKey('listUrl', $cfg);
        $this->assertArrayHasKey('initialSlideIds', $cfg);
        $this->assertFalse((bool) $cfg['enabled']);
    }

    public function testNormalizeToneDerivedLabelAndEstimate(): void
    {
        $this->assertSame('warning', Shell::normalizeTone('warning'));
        $this->assertSame('primary', Shell::normalizeTone('nope'));
        $this->assertSame(
            'Airway',
            Shell::derivedNavLabel(['title_html' => '<b>Airway</b>'], 'Fallback')
        );
        $this->assertSame('Fallback', Shell::derivedNavLabel([], 'Fallback'));
        $mins = Shell::estimateMinutes(
            ['title' => 'Course', 'subtitle' => 'Intro'],
            [],
            [],
            [['body' => 'word ']],
            [],
            [],
            [],
            [],
            ''
        );
        $this->assertGreaterThanOrEqual(3, $mins);
        $this->assertCount(2, Shell::chunkArray([1, 2, 3, 4], 2));
        $this->assertSame([], Shell::chunkArray([], 2));
    }

    public function testQuickReviewAndQuizNormalization(): void
    {
        $this->assertTrue(Shell::containsQuickReviewKeyword(['Sepsis recognition pathway']));
        $this->assertFalse(Shell::containsQuickReviewKeyword(['Hello world']));

        $this->assertTrue(Shell::shouldIncludeInQuickReview([
            'kind' => 'summary',
        ]));
        $this->assertTrue(Shell::shouldIncludeInQuickReview([
            'kind' => 'content',
            'slide' => ['quick_review' => true],
        ]));
        $this->assertFalse(Shell::shouldIncludeInQuickReview([
            'kind' => 'content',
            'slide' => ['title' => 'Boring intro'],
        ]));
        $this->assertFalse(Shell::shouldIncludeInQuickReview([
            'kind' => 'intro',
        ], ['include_intro' => false]));

        $quiz = Shell::normalizeQuizItem([
            'q' => 'Best first step?',
            'opts' => ['Oxygen', 'CT first', 'Discharge'],
            'ans' => 'A',
            'exp' => 'Airway/breathing first.',
        ]);
        $this->assertSame('Best first step?', $quiz['question']);
        $this->assertArrayHasKey('A', $quiz['options']);
        $this->assertSame('A', $quiz['correct_answer']);

        $bad = Shell::normalizeQuizItem(['q' => 'Only one?', 'opts' => ['A only'], 'ans' => 'A']);
        $this->assertSame([], $bad['options']);

        $cards = Shell::normalizeFlashcards([
            ['title' => 'Pearl', 'answer' => 'Give oxygen'],
            ['not' => 'a card'],
        ]);
        $this->assertCount(1, $cards);
        $this->assertSame('Pearl', $cards[0]['front_title']);
        $this->assertSame('Give oxygen', $cards[0]['back_body']);
    }

    public function testNormalizeMicroCheck(): void
    {
        $ok = Shell::normalizeMicroCheck([
            'prompt' => 'Next step?',
            'answer' => 'A',
            'options' => ['A' => 'Airway', 'B' => 'CT'],
            'tone' => 'warning',
        ]);
        $this->assertIsArray($ok);
        $this->assertSame('Next step?', $ok['prompt']);
        $this->assertSame('A', $ok['answer']);
        $this->assertSame('warning', $ok['tone']);
        $this->assertCount(2, $ok['options']);

        $this->assertNull(Shell::normalizeMicroCheck(['prompt' => 'x']));
        $this->assertNull(Shell::normalizeMicroCheck([
            'prompt' => 'q',
            'answer' => 'Z',
            'options' => ['A' => 'one', 'B' => 'two'],
        ]));
    }

    public function testMicroCheckValidRenderShape(): void
    {
        $mc = Shell::normalizeMicroCheck([
            'question' => 'Best first action?',
            'ans' => 'B',
            'opts' => ['A' => 'CT scan', 'B' => 'Oxygen'],
            'exp' => 'Support ABCs first.',
        ]);
        $this->assertNotNull($mc);
        $this->assertSame('Best first action?', $mc['prompt']);
        $this->assertSame('B', $mc['answer']);
        $this->assertSame('Support ABCs first.', $mc['explanation']);
        $this->assertArrayHasKey('B', $mc['options']);
    }
}
