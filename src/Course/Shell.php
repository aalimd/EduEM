<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

namespace EduBasic\Course;

/**
 * Course shell helpers for typed call sites.
 * Pure utilities live here; full HTML shell still renders via legacy includes.
 */
final class Shell
{
    public static function ensureLegacyLoaded(): void
    {
        $legacy = dirname(__DIR__, 2) . '/includes/legacy_course_shell.php';
        if (is_file($legacy)) {
            require_once $legacy;
        }
    }

    public static function ensureRendererHelpersLoaded(): void
    {
        // Renderer file also validates $courseConfig — only load helper definitions safely.
        // Prefer calling pure wrappers that reimplement small helpers to avoid include side effects.
    }

    public static function escape(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function plainText(mixed $value): string
    {
        if (is_array($value)) {
            $parts = [];
            foreach ($value as $item) {
                $text = self::plainText($item);
                if ($text !== '') {
                    $parts[] = $text;
                }
            }
            return trim(preg_replace('/\s+/u', ' ', implode(' ', $parts)) ?? '');
        }
        if (!is_scalar($value)) {
            return '';
        }
        $decoded = html_entity_decode(strip_tags((string) $value), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        return trim(preg_replace('/\s+/u', ' ', $decoded) ?? '');
    }

    public static function wordCount(mixed $value): int
    {
        $text = self::plainText($value);
        if ($text === '') {
            return 0;
        }
        if (preg_match_all('/[\p{L}\p{N}]+/u', $text, $matches)) {
            return count($matches[0]);
        }
        return 0;
    }

    /**
     * @return array{border: string, text: string, icon: string}
     */
    public static function tonePalette(string $tone): array
    {
        $palettes = [
            'warning' => [
                'border' => 'var(--warning)',
                'text' => 'var(--primary-dark)',
                'icon' => 'var(--warning)',
            ],
            'success' => [
                'border' => 'var(--success)',
                'text' => 'var(--success-dark)',
                'icon' => 'var(--success)',
            ],
            'danger' => [
                'border' => 'var(--danger)',
                'text' => 'var(--danger-dark)',
                'icon' => 'var(--danger)',
            ],
            'info' => [
                'border' => 'var(--info)',
                'text' => 'var(--primary-dark)',
                'icon' => 'var(--info)',
            ],
            'primary' => [
                'border' => 'var(--primary)',
                'text' => 'var(--primary-dark)',
                'icon' => 'var(--primary)',
            ],
        ];
        return $palettes[$tone] ?? $palettes['primary'];
    }

    /**
     * @return array{enabled: bool, toggleUrl: string, listUrl: string, initialSlideIds: list<mixed>}
     */
    public static function legacyBookmarkConfig(int $courseId, string $logPrefix = 'LegacyCourse'): array
    {
        self::ensureLegacyLoaded();
        if (!function_exists('buildLegacyCourseBookmarkConfig')) {
            return [
                'enabled' => false,
                'toggleUrl' => '../../api/toggle_slide_bookmark.php',
                'listUrl' => '../../api/list_slide_bookmarks.php',
                'initialSlideIds' => [],
            ];
        }
        $cfg = buildLegacyCourseBookmarkConfig($courseId, $logPrefix);
        return is_array($cfg) ? $cfg : [
            'enabled' => false,
            'toggleUrl' => '../../api/toggle_slide_bookmark.php',
            'listUrl' => '../../api/list_slide_bookmarks.php',
            'initialSlideIds' => [],
        ];
    }

    public static function normalizeTone(string $tone): string
    {
        $allowed = ['primary', 'info', 'success', 'warning', 'danger'];
        return in_array($tone, $allowed, true) ? $tone : 'primary';
    }

    /**
     * @param array<string, mixed> $slide
     */
    public static function derivedNavLabel(array $slide, string $fallback): string
    {
        $candidates = [
            $slide['nav_title'] ?? '',
            $slide['title_html'] ?? '',
            $slide['title'] ?? '',
            $slide['heading_html'] ?? '',
            $slide['heading'] ?? '',
        ];
        foreach ($candidates as $candidate) {
            $label = self::plainText($candidate);
            if ($label !== '') {
                return $label;
            }
        }
        return $fallback;
    }

    /**
     * @param array<string, mixed> $courseConfig
     * @param array<mixed> $hero
     * @param array<mixed> $objectiveGroups
     * @param array<mixed> $contentSlides
     * @param array<mixed> $summary
     * @param array<mixed> $quizData
     * @param array<mixed> $references
     * @param array<mixed> $completionCards
     */
    public static function estimateMinutes(
        array $courseConfig,
        array $hero,
        array $objectiveGroups,
        array $contentSlides,
        array $summary,
        array $quizData,
        array $references,
        array $completionCards,
        string $completionMessage
    ): int {
        $override = isset($courseConfig['estimated_minutes']) ? (int) $courseConfig['estimated_minutes'] : 0;
        if ($override > 0) {
            return $override;
        }

        $wordCount = self::wordCount([
            $courseConfig['title'] ?? '',
            $courseConfig['subtitle'] ?? '',
            $hero,
            $objectiveGroups,
            $contentSlides,
            $summary,
            $quizData,
            $references,
            $completionCards,
            $completionMessage,
        ]);

        $estimate = (int) ceil(($wordCount / 220) + (count($contentSlides) * 0.45) + (count($quizData) * 0.5));
        return max(3, $estimate);
    }

    /**
     * @template T
     * @param list<T> $items
     * @return list<list<T>>
     */
    public static function chunkArray(array $items, int $chunkSize): array
    {
        if ($chunkSize < 1) {
            $chunkSize = 1;
        }
        if ($items === []) {
            return [];
        }
        return array_chunk(array_values($items), $chunkSize);
    }

    /**
     * @return list<string>
     */
    public static function quickReviewKeywords(): array
    {
        return [
            'red flag',
            'red flags',
            'algorithm',
            'triage',
            'disposition',
            'takeaway',
            'takeaways',
            'pearl',
            'pearls',
            'review',
            'recognition',
            'treatment',
            'management',
            'first assessment',
            'first minute',
            'imaging',
            'shock',
            'sepsis',
            'resuscitation',
        ];
    }

    /**
     * @param list<mixed> $candidates
     */
    public static function containsQuickReviewKeyword(array $candidates): bool
    {
        $keywords = self::quickReviewKeywords();
        foreach ($candidates as $candidate) {
            $text = strtolower(self::plainText($candidate));
            if ($text === '') {
                continue;
            }
            foreach ($keywords as $keyword) {
                if (str_contains($text, $keyword)) {
                    return true;
                }
            }
        }
        return false;
    }

    /**
     * @param array<string, mixed> $entry
     * @param array<string, mixed> $quickReviewConfig
     */
    public static function shouldIncludeInQuickReview(array $entry, array $quickReviewConfig = []): bool
    {
        $kind = (string) ($entry['kind'] ?? '');
        $includeIntro = !array_key_exists('include_intro', $quickReviewConfig)
            || $quickReviewConfig['include_intro'] !== false;

        if ($kind === 'intro') {
            return $includeIntro;
        }
        if (in_array($kind, ['summary', 'review'], true)) {
            return true;
        }
        if ($kind !== 'content') {
            return false;
        }

        $slide = is_array($entry['slide'] ?? null) ? $entry['slide'] : [];

        if (array_key_exists('quick_review', $slide)) {
            return (bool) $slide['quick_review'];
        }
        if (!empty($slide['flashcards']) || !empty($slide['micro_check']) || !empty($slide['microcheck'])) {
            return true;
        }
        if (self::plainText($slide['pearl'] ?? '') !== '') {
            return true;
        }

        return self::containsQuickReviewKeyword([
            $entry['label'] ?? '',
            $slide['nav_title'] ?? '',
            $slide['title_html'] ?? '',
            $slide['title'] ?? '',
            $slide['heading_html'] ?? '',
            $slide['heading'] ?? '',
            $slide['subtitle'] ?? '',
        ]);
    }

    /**
     * Normalize a quiz item into a stable structure (empty options if invalid).
     *
     * @param array<string, mixed> $quiz
     * @return array{
     *   question: string,
     *   options: array<string, string>,
     *   correct_answer: string,
     *   explanation: string
     * }
     */
    public static function normalizeQuizItem(array $quiz): array
    {
        $question = self::plainText($quiz['q'] ?? $quiz['question'] ?? $quiz['prompt'] ?? '');
        $explanation = self::plainText($quiz['exp'] ?? $quiz['explanation'] ?? '');
        $rawOptions = $quiz['opts'] ?? $quiz['options'] ?? [];
        $normalizedOptions = [];

        if (is_array($rawOptions)) {
            $isSequential = array_keys($rawOptions) === range(0, count($rawOptions) - 1);

            if ($isSequential) {
                $letters = range('A', 'Z');
                foreach (array_values($rawOptions) as $index => $text) {
                    $optionText = self::plainText($text);
                    if ($optionText === '') {
                        continue;
                    }
                    $key = $letters[$index] ?? ('Option ' . ($index + 1));
                    $normalizedOptions[$key] = $optionText;
                }
            } else {
                foreach ($rawOptions as $key => $text) {
                    $optionKey = self::plainText($key);
                    $optionText = self::plainText($text);
                    if ($optionKey === '' || $optionText === '') {
                        continue;
                    }
                    $normalizedOptions[$optionKey] = $optionText;
                }
            }
        }

        $correctAnswer = self::plainText($quiz['ans'] ?? $quiz['answer'] ?? '');
        if ($correctAnswer === '' && array_key_exists('correct', $quiz)) {
            $correctValue = $quiz['correct'];
            if (is_numeric($correctValue)) {
                $optionKeys = array_keys($normalizedOptions);
                $correctIndex = (int) $correctValue;
                if (isset($optionKeys[$correctIndex])) {
                    $correctAnswer = (string) $optionKeys[$correctIndex];
                }
            } else {
                $correctAnswer = self::plainText($correctValue);
            }
        }

        if ($question === '' || count($normalizedOptions) < 2 || $correctAnswer === '' || !array_key_exists($correctAnswer, $normalizedOptions)) {
            return [
                'question' => $question,
                'options' => [],
                'correct_answer' => '',
                'explanation' => $explanation,
            ];
        }

        return [
            'question' => $question,
            'options' => $normalizedOptions,
            'correct_answer' => $correctAnswer,
            'explanation' => $explanation,
        ];
    }

    /**
     * Normalize micro-check config for rendering (no HTML).
     * Returns null when the check is incomplete/invalid.
     *
     * @param array<string, mixed> $microCheck
     * @return array{
     *   prompt: string,
     *   answer: string,
     *   options: array<string, string>,
     *   success_message: string,
     *   failure_message: string,
     *   title: string,
     *   eyebrow: string,
     *   explanation: string,
     *   tone: string
     * }|null
     */
    public static function normalizeMicroCheck(array $microCheck): ?array
    {
        $prompt = self::plainText($microCheck['prompt'] ?? $microCheck['question'] ?? '');
        $answer = self::plainText($microCheck['answer'] ?? $microCheck['ans'] ?? '');
        $options = $microCheck['options'] ?? $microCheck['opts'] ?? [];

        if ($prompt === '' || $answer === '' || !is_array($options) || count($options) < 2) {
            return null;
        }

        $normalizedOptions = [];
        foreach ($options as $key => $value) {
            $optionKey = self::plainText($key);
            $optionText = self::plainText($value);
            if ($optionKey === '' || $optionText === '') {
                continue;
            }
            $normalizedOptions[$optionKey] = $optionText;
        }

        if (count($normalizedOptions) < 2 || !array_key_exists($answer, $normalizedOptions)) {
            return null;
        }

        return [
            'prompt' => $prompt,
            'answer' => $answer,
            'options' => $normalizedOptions,
            'success_message' => self::plainText(
                $microCheck['success_message'] ?? 'Correct. That is the safest next step.'
            ),
            'failure_message' => self::plainText(
                $microCheck['failure_message'] ?? 'Not quite. Review the explanation before moving on.'
            ),
            'title' => self::plainText($microCheck['title'] ?? 'Quick Check'),
            'eyebrow' => self::plainText($microCheck['eyebrow'] ?? 'Knowledge Check'),
            'explanation' => self::plainText($microCheck['explanation'] ?? $microCheck['exp'] ?? ''),
            'tone' => self::normalizeTone((string) ($microCheck['tone'] ?? 'primary')),
        ];
    }

    /**
     * Normalize flashcard config into render-ready card arrays (no HTML).
     *
     * @param list<mixed> $flashcards
     * @return list<array<string, string>>
     */
    public static function normalizeFlashcards(array $flashcards): array
    {
        $normalizedCards = [];
        foreach ($flashcards as $index => $card) {
            if (!is_array($card)) {
                continue;
            }

            $frontEyebrow = self::plainText($card['front_eyebrow'] ?? $card['label'] ?? 'Flashcard');
            $frontTitle = self::plainText($card['front_title'] ?? $card['title'] ?? '');
            $frontBody = self::plainText($card['front_body'] ?? $card['prompt'] ?? 'Tap to reveal the answer.');
            $backEyebrow = self::plainText($card['back_eyebrow'] ?? 'Reveal');
            $backTitle = self::plainText($card['back_title'] ?? $card['answer_title'] ?? '');
            $backBody = self::plainText($card['back_body'] ?? $card['answer'] ?? '');

            if ($frontTitle === '' && $backBody === '') {
                continue;
            }

            $labelBase = $frontTitle !== '' ? $frontTitle : ('Flashcard ' . ($index + 1));
            $normalizedCards[] = [
                'tone' => self::normalizeTone((string) ($card['tone'] ?? 'primary')),
                'front_eyebrow' => $frontEyebrow !== '' ? $frontEyebrow : 'Flashcard',
                'front_title' => $frontTitle !== '' ? $frontTitle : $labelBase,
                'front_body' => $frontBody,
                'back_eyebrow' => $backEyebrow !== '' ? $backEyebrow : 'Reveal',
                'back_title' => $backTitle,
                'back_body' => $backBody,
                'front_label' => 'Reveal flashcard: ' . $labelBase,
                'back_label' => 'Hide flashcard: ' . $labelBase,
            ];
        }
        return $normalizedCards;
    }
}
