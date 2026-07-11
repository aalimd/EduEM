<?php
require_once __DIR__ . '/course_auth.php';
require_once __DIR__ . '/course_bookmarks.php';
require_once __DIR__ . '/student_notes.php';
require_once __DIR__ . '/asset_helpers.php';

if (!isset($courseConfig) || !is_array($courseConfig)) {
    http_response_code(500);
    exit('Course configuration is missing.');
}

if (!function_exists('courseShellEscape')) {
    function courseShellEscape($value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('courseShellTonePalette')) {
    function courseShellTonePalette(string $tone): array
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
}

if (!function_exists('courseShellPlainText')) {
    function courseShellPlainText($value): string
    {
        if (is_array($value)) {
            $parts = [];
            foreach ($value as $item) {
                $text = courseShellPlainText($item);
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
}

if (!function_exists('courseShellWordCount')) {
    function courseShellWordCount($value): int
    {
        $text = courseShellPlainText($value);
        if ($text === '') {
            return 0;
        }

        if (preg_match_all('/[\p{L}\p{N}]+/u', $text, $matches)) {
            return count($matches[0]);
        }

        return 0;
    }
}

if (!function_exists('courseShellDerivedNavLabel')) {
    function courseShellDerivedNavLabel(array $slide, string $fallback): string
    {
        $candidates = [
            $slide['nav_title'] ?? '',
            $slide['title_html'] ?? '',
            $slide['title'] ?? '',
            $slide['heading_html'] ?? '',
            $slide['heading'] ?? '',
        ];

        foreach ($candidates as $candidate) {
            $label = courseShellPlainText($candidate);
            if ($label !== '') {
                return $label;
            }
        }

        return $fallback;
    }
}

if (!function_exists('courseShellEstimateMinutes')) {
    function courseShellEstimateMinutes(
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

        $wordCount = courseShellWordCount([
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
}

if (!function_exists('courseShellNormalizeTone')) {
    function courseShellNormalizeTone(string $tone): string
    {
        $allowed = ['primary', 'info', 'success', 'warning', 'danger'];
        return in_array($tone, $allowed, true) ? $tone : 'primary';
    }
}

if (!function_exists('courseShellContainsQuickReviewKeyword')) {
    function courseShellContainsQuickReviewKeyword(array $candidates): bool
    {
        $keywords = [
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

        foreach ($candidates as $candidate) {
            $text = strtolower(courseShellPlainText($candidate));
            if ($text === '') {
                continue;
            }

            foreach ($keywords as $keyword) {
                if (strpos($text, $keyword) !== false) {
                    return true;
                }
            }
        }

        return false;
    }
}

if (!function_exists('courseShellShouldIncludeInQuickReview')) {
    function courseShellShouldIncludeInQuickReview(array $entry, array $quickReviewConfig = []): bool
    {
        $kind = (string) ($entry['kind'] ?? '');
        $includeIntro = !array_key_exists('include_intro', $quickReviewConfig) || $quickReviewConfig['include_intro'] !== false;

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

        if (courseShellPlainText($slide['pearl'] ?? '') !== '') {
            return true;
        }

        return courseShellContainsQuickReviewKeyword([
            $entry['label'] ?? '',
            $slide['nav_title'] ?? '',
            $slide['title_html'] ?? '',
            $slide['title'] ?? '',
            $slide['heading_html'] ?? '',
            $slide['heading'] ?? '',
            $slide['subtitle'] ?? '',
        ]);
    }
}

if (!function_exists('courseShellChunkArray')) {
    function courseShellChunkArray(array $items, int $chunkSize): array
    {
        if ($chunkSize < 1) {
            $chunkSize = 1;
        }

        if (empty($items)) {
            return [];
        }

        return array_chunk(array_values($items), $chunkSize);
    }
}

if (!function_exists('courseShellRenderFlashcards')) {
    function courseShellRenderFlashcards(array $flashcards): string
    {
        $normalizedCards = [];

        foreach ($flashcards as $index => $card) {
            if (!is_array($card)) {
                continue;
            }

            $frontEyebrow = courseShellPlainText($card['front_eyebrow'] ?? $card['label'] ?? 'Flashcard');
            $frontTitle = courseShellPlainText($card['front_title'] ?? $card['title'] ?? '');
            $frontBody = courseShellPlainText($card['front_body'] ?? $card['prompt'] ?? 'Tap to reveal the answer.');
            $backEyebrow = courseShellPlainText($card['back_eyebrow'] ?? 'Reveal');
            $backTitle = courseShellPlainText($card['back_title'] ?? $card['answer_title'] ?? '');
            $backBody = courseShellPlainText($card['back_body'] ?? $card['answer'] ?? '');

            if ($frontTitle === '' && $backBody === '') {
                continue;
            }

            $labelBase = $frontTitle !== '' ? $frontTitle : ('Flashcard ' . ($index + 1));
            $normalizedCards[] = [
                'tone' => courseShellNormalizeTone((string) ($card['tone'] ?? 'primary')),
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

        if (empty($normalizedCards)) {
            return '';
        }

        ob_start();
        ?>
        <section class="course-shell-flashcards mt-6" aria-label="Interactive flashcards">
            <?php foreach ($normalizedCards as $card): ?>
                <button
                    type="button"
                    class="course-shell-flashcard course-shell-flashcard--<?php echo courseShellEscape($card['tone']); ?>"
                    data-flashcard
                    data-flashcard-front-label="<?php echo courseShellEscape($card['front_label']); ?>"
                    data-flashcard-back-label="<?php echo courseShellEscape($card['back_label']); ?>"
                    aria-pressed="false"
                    aria-expanded="false"
                    aria-label="<?php echo courseShellEscape($card['front_label']); ?>"
                >
                    <span class="course-shell-flashcard__inner">
                        <span class="course-shell-flashcard__face course-shell-flashcard__face--front">
                            <span class="course-shell-flashcard__eyebrow"><?php echo courseShellEscape($card['front_eyebrow']); ?></span>
                            <span class="course-shell-flashcard__title"><?php echo courseShellEscape($card['front_title']); ?></span>
                            <?php if ($card['front_body'] !== ''): ?>
                                <span class="course-shell-flashcard__body"><?php echo courseShellEscape($card['front_body']); ?></span>
                            <?php endif; ?>
                            <span class="course-shell-flashcard__action">
                                <i class="fas fa-rotate"></i>
                                Tap to reveal
                            </span>
                        </span>
                        <span class="course-shell-flashcard__face course-shell-flashcard__face--back">
                            <span class="course-shell-flashcard__eyebrow"><?php echo courseShellEscape($card['back_eyebrow']); ?></span>
                            <?php if ($card['back_title'] !== ''): ?>
                                <span class="course-shell-flashcard__title"><?php echo courseShellEscape($card['back_title']); ?></span>
                            <?php endif; ?>
                            <?php if ($card['back_body'] !== ''): ?>
                                <span class="course-shell-flashcard__body"><?php echo courseShellEscape($card['back_body']); ?></span>
                            <?php endif; ?>
                            <span class="course-shell-flashcard__action">
                                <i class="fas fa-rotate-left"></i>
                                Tap to hide
                            </span>
                        </span>
                    </span>
                </button>
            <?php endforeach; ?>
        </section>
        <?php

        return (string) ob_get_clean();
    }
}

if (!function_exists('courseShellRenderMicroCheck')) {
    function courseShellRenderMicroCheck(array $microCheck): string
    {
        $prompt = courseShellPlainText($microCheck['prompt'] ?? $microCheck['question'] ?? '');
        $answer = courseShellPlainText($microCheck['answer'] ?? $microCheck['ans'] ?? '');
        $options = $microCheck['options'] ?? $microCheck['opts'] ?? [];

        if ($prompt === '' || $answer === '' || !is_array($options) || count($options) < 2) {
            return '';
        }

        $normalizedOptions = [];
        foreach ($options as $key => $value) {
            $optionKey = courseShellPlainText($key);
            $optionText = courseShellPlainText($value);
            if ($optionKey === '' || $optionText === '') {
                continue;
            }

            $normalizedOptions[$optionKey] = $optionText;
        }

        if (count($normalizedOptions) < 2 || !array_key_exists($answer, $normalizedOptions)) {
            return '';
        }

        $successMessage = courseShellPlainText($microCheck['success_message'] ?? 'Correct. That is the safest next step.');
        $failureMessage = courseShellPlainText($microCheck['failure_message'] ?? 'Not quite. Review the explanation before moving on.');
        $title = courseShellPlainText($microCheck['title'] ?? 'Quick Check');
        $eyebrow = courseShellPlainText($microCheck['eyebrow'] ?? 'Knowledge Check');
        $explanation = courseShellPlainText($microCheck['explanation'] ?? $microCheck['exp'] ?? '');
        $tone = courseShellNormalizeTone((string) ($microCheck['tone'] ?? 'primary'));

        ob_start();
        ?>
        <section
            class="course-shell-microcheck course-shell-microcheck--<?php echo courseShellEscape($tone); ?> mt-6"
            data-microcheck
            data-correct-answer="<?php echo courseShellEscape($answer); ?>"
            data-success-message="<?php echo courseShellEscape($successMessage); ?>"
            data-failure-message="<?php echo courseShellEscape($failureMessage); ?>"
            aria-label="<?php echo courseShellEscape($title); ?>"
        >
            <div class="course-shell-microcheck__header">
                <span class="course-shell-microcheck__eyebrow"><?php echo courseShellEscape($eyebrow); ?></span>
                <h3 class="course-shell-microcheck__title"><?php echo courseShellEscape($title); ?></h3>
            </div>
            <p class="course-shell-microcheck__prompt"><?php echo courseShellEscape($prompt); ?></p>
            <div class="course-shell-microcheck__options" role="group" aria-label="<?php echo courseShellEscape($title . ' options'); ?>">
                <?php foreach ($normalizedOptions as $optionKey => $optionText): ?>
                    <button
                        type="button"
                        class="course-shell-microcheck__option"
                        data-microcheck-option="<?php echo courseShellEscape($optionKey); ?>"
                        aria-pressed="false"
                    >
                        <span class="course-shell-microcheck__option-key"><?php echo courseShellEscape($optionKey); ?></span>
                        <span class="course-shell-microcheck__option-text"><?php echo courseShellEscape($optionText); ?></span>
                    </button>
                <?php endforeach; ?>
            </div>
            <div class="course-shell-microcheck__feedback" data-microcheck-feedback hidden></div>
            <?php if ($explanation !== ''): ?>
                <div class="course-shell-microcheck__explanation" data-microcheck-explanation hidden>
                    <h4><i class="fas fa-info-circle"></i> Why</h4>
                    <p><?php echo courseShellEscape($explanation); ?></p>
                </div>
            <?php endif; ?>
        </section>
        <?php

        return (string) ob_get_clean();
    }
}

if (!function_exists('courseShellNormalizeQuizItem')) {
    function courseShellNormalizeQuizItem(array $quiz): array
    {
        $question = courseShellPlainText($quiz['q'] ?? $quiz['question'] ?? $quiz['prompt'] ?? '');
        $explanation = courseShellPlainText($quiz['exp'] ?? $quiz['explanation'] ?? '');
        $rawOptions = $quiz['opts'] ?? $quiz['options'] ?? [];
        $normalizedOptions = [];

        if (is_array($rawOptions)) {
            $isSequential = array_keys($rawOptions) === range(0, count($rawOptions) - 1);

            if ($isSequential) {
                $letters = range('A', 'Z');
                foreach (array_values($rawOptions) as $index => $text) {
                    $optionText = courseShellPlainText($text);
                    if ($optionText === '') {
                        continue;
                    }

                    $key = $letters[$index] ?? ('Option ' . ($index + 1));
                    $normalizedOptions[$key] = $optionText;
                }
            } else {
                foreach ($rawOptions as $key => $text) {
                    $optionKey = courseShellPlainText($key);
                    $optionText = courseShellPlainText($text);
                    if ($optionKey === '' || $optionText === '') {
                        continue;
                    }

                    $normalizedOptions[$optionKey] = $optionText;
                }
            }
        }

        $correctAnswer = courseShellPlainText($quiz['ans'] ?? $quiz['answer'] ?? '');
        if ($correctAnswer === '' && array_key_exists('correct', $quiz)) {
            $correctValue = $quiz['correct'];
            if (is_numeric($correctValue)) {
                $optionKeys = array_keys($normalizedOptions);
                $correctIndex = (int) $correctValue;
                if (isset($optionKeys[$correctIndex])) {
                    $correctAnswer = (string) $optionKeys[$correctIndex];
                }
            } else {
                $correctAnswer = courseShellPlainText($correctValue);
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
}

header('Content-Type: text/html; charset=utf-8');
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: no-referrer');

$cspNonce = base64_encode(random_bytes(16));
$noJs = isset($_GET['no_js']) && $_GET['no_js'] === '1';
if ($noJs) {
    header("Content-Security-Policy: default-src 'self'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'; script-src 'none'; object-src 'none'; img-src 'self' data: https:; style-src 'self' 'unsafe-inline'; font-src 'self'; connect-src 'self'");
} else {
    $cspHeader = "default-src 'self'; base-uri 'self'; form-action 'self'; frame-ancestors 'none'; script-src 'self' 'nonce-{$cspNonce}'; object-src 'none'; img-src 'self' data: https:; style-src 'self' 'unsafe-inline'; font-src 'self'; connect-src 'self'";
    header('Content-Security-Policy: ' . $cspHeader);
}

$themeFile = basename((string) ($courseConfig['theme'] ?? 'theme-standard.css'));
if (!preg_match('/^[A-Za-z0-9._-]+\.css$/', $themeFile)) {
    $themeFile = 'theme-standard.css';
}

$bodyClass = trim('course-shell ' . preg_replace('/[^A-Za-z0-9 _-]/', '', (string) ($courseConfig['body_class'] ?? '')));
$courseTitle = (string) ($courseConfig['title'] ?? 'Course');
$courseSubtitle = (string) ($courseConfig['subtitle'] ?? 'Clinical Learning Module');
$courseId = (int) ($course_id ?? 0);
$authorName = (string) ($courseConfig['author'] ?? 'AAliMD');
$courseYear = (string) ($courseConfig['year'] ?? date('Y'));
$publishable = !array_key_exists('publishable', $courseConfig) || $courseConfig['publishable'] === true;

if ($publishable !== true) {
    http_response_code(404);
    exit('Course unavailable.');
}

$hero = $courseConfig['hero'] ?? [];
$objectiveGroups = $courseConfig['objectives'] ?? [];
$contentSlides = $courseConfig['slides'] ?? [];
$summary = $courseConfig['summary'] ?? [];
$quizData = $courseConfig['quiz'] ?? [];
$references = $courseConfig['references'] ?? [];
$completionCards = $courseConfig['completion_cards'] ?? [];
$completionTitle = (string) ($courseConfig['completion_title'] ?? 'Course Completed!');
$completionSubtitle = (string) ($courseConfig['completion_subtitle'] ?? ($courseTitle . ' - Final Reflection & Course Completion'));
$completionHeading = (string) ($courseConfig['completion_heading'] ?? 'Wrap-Up and Next Step');
$completionMessage = (string) ($courseConfig['completion_message'] ?? ('You have successfully completed the ' . $courseTitle . ' course.'));
$inlineStyle = is_string($courseConfig['inline_style'] ?? null) ? trim((string) ($courseConfig['inline_style'] ?? '')) : '';
$inlineScript = is_string($courseConfig['inline_script'] ?? null) ? trim((string) ($courseConfig['inline_script'] ?? '')) : '';
$heroHeadline = (string) ($hero['headline'] ?? $hero['title'] ?? 'Welcome');
$heroBodyHtml = (string) ($hero['body_html'] ?? $hero['description'] ?? '');
$heroStats = [];
if (!empty($hero['stats']) && is_array($hero['stats'])) {
    $heroStats = $hero['stats'];
} elseif (!empty($hero['highlights']) && is_array($hero['highlights'])) {
    $heroStats = $hero['highlights'];
}
$heroCalloutHtml = (string) ($hero['callout_body_html'] ?? $hero['callout_html'] ?? '');
$heroCalloutTone = (string) ($hero['callout_tone'] ?? 'success');
$estimatedMinutes = courseShellEstimateMinutes(
    $courseConfig,
    $hero,
    $objectiveGroups,
    $contentSlides,
    $summary,
    $quizData,
    $references,
    $completionCards,
    $completionMessage
);

$minimumSlides = max(0, (int) ($courseConfig['minimum_slides'] ?? 0));
$quizTitles = ['Question 1 of 5', 'Question 2 of 5', 'Question 3 of 5', 'Question 4 of 5', 'Final Question'];
$normalizedObjectiveGroups = array_values(array_filter($objectiveGroups, static function ($group) {
    return is_array($group);
}));
if (empty($normalizedObjectiveGroups)) {
    $normalizedObjectiveGroups[] = [
        'title' => 'Learning Goals',
        'icon' => 'fas fa-bullseye',
        'tone' => 'primary',
        'items' => [],
    ];
}

$objectiveSlideEntries = [];
foreach ($normalizedObjectiveGroups as $idx => $group) {
    $objectiveSlideEntries[] = [
        'id' => 'objectives-' . ($idx + 1),
        'kind' => 'objectives',
        'label' => courseShellPlainText($group['short_title'] ?? $group['title'] ?? ('Goal Set ' . ($idx + 1))),
        'group' => $group,
    ];
}

$contentSlideEntries = [];
foreach ($contentSlides as $contentIndex => $slide) {
    $contentSlideEntries[] = [
        'id' => 'content-' . ($contentIndex + 1),
        'kind' => 'content',
        'label' => courseShellDerivedNavLabel($slide, 'Section ' . ($contentIndex + 1)),
        'slide' => $slide,
    ];
}

$summaryHasCore = !empty($summary['core_points']);
$summaryHasPearls = !empty($summary['pearl_points']);
$summaryHasCallout = !empty($summary['callout_html']);
$summarySlideEntries = [];

if ($summaryHasCore || (!$summaryHasCore && !$summaryHasPearls && !$summaryHasCallout)) {
    $summarySlideEntries[] = [
        'id' => 'summary-core',
        'kind' => 'summary',
        'label' => 'Key Takeaways',
        'summary_type' => 'core',
    ];
}

if ($summaryHasPearls || $summaryHasCallout) {
    $summarySlideEntries[] = [
        'id' => 'summary-pearls',
        'kind' => 'summary',
        'label' => 'Clinical Pearls',
        'summary_type' => 'pearls',
    ];
}

$normalizedReferenceSections = array_values(array_filter($references, static function ($section) {
    return is_array($section);
}));
$referenceSlideEntries = [];
foreach ($normalizedReferenceSections as $idx => $referenceSection) {
    $referenceSlideEntries[] = [
        'id' => 'reference-' . ($idx + 1),
        'kind' => 'reference',
        'label' => courseShellPlainText($referenceSection['nav_title'] ?? $referenceSection['title'] ?? ('Reference ' . ($idx + 1))),
        'section' => $referenceSection,
    ];
}

$reviewItems = [];

foreach ($contentSlideEntries as $entry) {
    $slide = $entry['slide'];
    $pearl = courseShellPlainText($slide['pearl'] ?? '');
    if ($pearl === '') {
        continue;
    }

    $reviewItems[] = [
        'label' => $entry['label'],
        'text' => $pearl,
        'tone' => courseShellNormalizeTone((string) ($slide['pearl_tone'] ?? 'primary')),
    ];
}

foreach (($summary['core_points'] ?? []) as $point) {
    $text = courseShellPlainText($point);
    if ($text === '') {
        continue;
    }

    $reviewItems[] = [
        'label' => 'Core Concept',
        'text' => $text,
        'tone' => 'success',
    ];
}

foreach (($summary['pearl_points'] ?? []) as $point) {
    $text = courseShellPlainText($point);
    if ($text === '') {
        continue;
    }

    $reviewItems[] = [
        'label' => 'Operational Pearl',
        'text' => $text,
        'tone' => 'warning',
    ];
}

foreach ($normalizedObjectiveGroups as $group) {
    $groupLabel = courseShellPlainText($group['title'] ?? 'Learning Goal');
    foreach (($group['items'] ?? []) as $item) {
        $text = courseShellPlainText($item);
        if ($text === '') {
            continue;
        }

        $reviewItems[] = [
            'label' => $groupLabel !== '' ? $groupLabel : 'Learning Goal',
            'text' => $text,
            'tone' => courseShellNormalizeTone((string) ($group['tone'] ?? 'info')),
        ];
    }
}

$reviewSlideEntries = [];
if (!empty($reviewItems)) {
    $reviewChunks = courseShellChunkArray($reviewItems, max(1, (int) ceil(count($reviewItems) / 4)));
    foreach ($reviewChunks as $idx => $chunk) {
        $reviewSlideEntries[] = [
            'id' => 'review-' . ($idx + 1),
            'kind' => 'review',
            'label' => count($reviewChunks) > 1 ? ('Rapid Review ' . ($idx + 1)) : 'Rapid Review',
            'items' => $chunk,
        ];
    }
}

$quizSlideEntries = [];
foreach ($quizData as $idx => $quiz) {
    $quizSlideEntries[] = [
        'id' => 'quiz-' . ($idx + 1),
        'kind' => 'quiz',
        'label' => 'Knowledge Check ' . ($idx + 1),
        'quiz' => $quiz,
        'quiz_index' => $idx + 1,
    ];
}

$completionSlideEntry = [
    'id' => 'completion',
    'kind' => 'completion',
    'label' => 'Course Completion',
];

$quickReviewConfig = is_array($courseConfig['quick_review'] ?? null) ? $courseConfig['quick_review'] : [];

$slideBlueprints = array_merge(
    [[
        'id' => 'intro',
        'kind' => 'intro',
        'label' => 'Start Here',
    ]],
    $objectiveSlideEntries,
    $contentSlideEntries,
    $summarySlideEntries,
    $reviewSlideEntries,
    $quizSlideEntries,
    $referenceSlideEntries,
    [$completionSlideEntry]
);

$quickReviewSlideIds = [];
foreach ($slideBlueprints as $entry) {
    if (courseShellShouldIncludeInQuickReview($entry, $quickReviewConfig)) {
        $quickReviewSlideIds[] = (string) ($entry['id'] ?? '');
    }
}
$quickReviewSlideIds = array_values(array_filter(array_unique($quickReviewSlideIds)));

$quickReviewAvailable = (!array_key_exists('enabled', $quickReviewConfig) || $quickReviewConfig['enabled'] !== false)
    && count($quickReviewSlideIds) >= 3
    && count($quickReviewSlideIds) < count($slideBlueprints);
$quickReviewDefaultEnabled = $quickReviewAvailable
    && isset($_GET['review'])
    && in_array(strtolower(trim((string) $_GET['review'])), ['1', 'true', 'yes', 'review'], true);

$quickReviewWordCount = 0;
foreach ($slideBlueprints as $entry) {
    if (!in_array((string) ($entry['id'] ?? ''), $quickReviewSlideIds, true)) {
        continue;
    }

    switch ((string) ($entry['kind'] ?? '')) {
        case 'intro':
            $quickReviewWordCount += courseShellWordCount([$heroHeadline, $heroBodyHtml, $heroCalloutHtml, $heroStats]);
            break;
        case 'content':
            $quickReviewWordCount += courseShellWordCount($entry['slide'] ?? []);
            break;
        case 'summary':
            $quickReviewWordCount += courseShellWordCount($summary);
            break;
        case 'review':
            $quickReviewWordCount += courseShellWordCount($entry['items'] ?? []);
            break;
    }
}

$quickReviewMinutes = $quickReviewAvailable
    ? max(3, min($estimatedMinutes, (int) ceil(($quickReviewWordCount / 240) + (count($quickReviewSlideIds) * 0.35))))
    : 0;
$quickReviewLabel = courseShellPlainText($quickReviewConfig['label'] ?? 'Quick Review');
if ($quickReviewLabel === '') {
    $quickReviewLabel = 'Quick Review';
}

$slideRegistry = [];
$slideNumberMap = [];
foreach ($slideBlueprints as $idx => &$entry) {
    $entry['number'] = $idx + 1;
    $slideNumberMap[$entry['id']] = $entry['number'];
    $slideRegistry[] = [
        'number' => $entry['number'],
        'id' => $entry['id'],
        'kind' => $entry['kind'],
        'label' => $entry['label'],
    ];
}
unset($entry);

foreach ($objectiveSlideEntries as &$entry) {
    $entry['number'] = $slideNumberMap[$entry['id']] ?? 0;
}
unset($entry);
foreach ($contentSlideEntries as &$entry) {
    $entry['number'] = $slideNumberMap[$entry['id']] ?? 0;
}
unset($entry);
foreach ($summarySlideEntries as &$entry) {
    $entry['number'] = $slideNumberMap[$entry['id']] ?? 0;
}
unset($entry);
foreach ($reviewSlideEntries as &$entry) {
    $entry['number'] = $slideNumberMap[$entry['id']] ?? 0;
}
unset($entry);
foreach ($quizSlideEntries as &$entry) {
    $entry['number'] = $slideNumberMap[$entry['id']] ?? 0;
}
unset($entry);
foreach ($referenceSlideEntries as &$entry) {
    $entry['number'] = $slideNumberMap[$entry['id']] ?? 0;
}
unset($entry);
$completionSlideEntry['number'] = $slideNumberMap[$completionSlideEntry['id']] ?? 0;

$completionSlideNum = $completionSlideEntry['number'];
$totalSlides = count($slideRegistry);
$initialNavLabel = $slideRegistry[0]['label'] ?? 'Start Here';
$backToCoursesUrl = '../../student/courses.php';
$kindLabels = [
    'intro' => 'Start',
    'objectives' => 'Goals',
    'content' => 'Module',
    'summary' => 'Summary',
    'review' => 'Review',
    'quiz' => 'Quiz',
    'reference' => 'Source',
    'completion' => 'Finish',
];

$bookmarkConfig = [
    'enabled' => false,
    'toggleUrl' => '../../api/toggle_slide_bookmark.php',
    'listUrl' => '../../api/list_slide_bookmarks.php',
    'initialSlideIds' => [],
];

$notesConfig = [
    'enabled' => false,
    'featureAvailable' => false,
    'listUrl' => '../../api/list_student_notes.php',
    'saveUrl' => '../../api/save_student_note.php',
    'deleteUrl' => '../../api/delete_student_note.php',
    'maxLength' => 2000,
];

$initialSlide = 1;
try {
    $currentUser = class_exists('SessionManager') ? SessionManager::getCurrentUser() : null;
    $isStudent = $currentUser && strtolower((string) ($currentUser['role'] ?? '')) === 'student';
    if ($isStudent) {
        $db = function_exists('getDB') ? getDB() : null;
        if ($db instanceof PDO && courseBookmarksTableExists($db) && $courseId > 0) {
            $bookmarkConfig['enabled'] = true;
            $bookmarkConfig['initialSlideIds'] = getCourseBookmarkIdsForCourse($db, (int) $currentUser['id'], $courseId);
        }
        if ($db instanceof PDO && studentNotesTableExists($db) && $courseId > 0) {
            $notesConfig['enabled'] = true;
            $notesConfig['featureAvailable'] = true;
        }
        if ($db instanceof PDO && $courseId > 0) {
            require_once __DIR__ . '/progress_service.php';
            $progressService = new ProgressService($db);
            $initialSlide = $progressService->getCurrentSlide((int) $currentUser['id'], $courseId);
        }
    }
} catch (Exception $e) {
    error_log('Course shell init failed: ' . $e->getMessage());
}
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo function_exists('generateCSRFToken') ? courseShellEscape(generateCSRFToken()) : (isset($_SESSION['csrf_token']) ? courseShellEscape($_SESSION['csrf_token']) : ''); ?>">
    <meta name="course-id" content="<?php echo (int) $courseId; ?>">
    <meta name="course-title" content="<?php echo courseShellEscape($courseTitle); ?>">
    <meta name="course-author" content="<?php echo courseShellEscape($authorName); ?>">
    <meta name="course-year" content="<?php echo courseShellEscape($courseYear); ?>">
    <meta name="course-estimated-minutes" content="<?php echo (int) $estimatedMinutes; ?>">
    <meta name="course-total-slides" content="<?php echo (int) $totalSlides; ?>">
    <title><?php echo courseShellEscape($courseTitle); ?></title>

    <link rel="stylesheet" href="<?php echo courseShellEscape(asset_relative_url('assets/vendor/fontawesome/css/all.min.css', '../../')); ?>">
    <link rel="stylesheet" href="<?php echo courseShellEscape(asset_relative_url('assets/css/site-fonts.css', '../../')); ?>">
    <link rel="stylesheet" href="<?php echo courseShellEscape(asset_relative_url('css/tailwind.min.css', '../../')); ?>">
    <?php if (!$noJs): ?>
        <script nonce="<?php echo $cspNonce; ?>">
            window.DISABLE_FLOATING_BUTTONS = true;
            window.COURSE_ID = <?php echo (int) $courseId; ?>;
            window.EDU_SHELL_COURSE = true;
            window.EDU_SHELL_BOOKMARKS = <?php echo json_encode($bookmarkConfig, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES); ?>;
            window.EDU_SHELL_NOTES = <?php echo json_encode($notesConfig, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES); ?>;
            window.EDU_INITIAL_SLIDE = <?php echo (int) $initialSlide; ?>;
            window.EDU_SHELL_REVIEW = <?php echo json_encode([
                'enabled' => $quickReviewAvailable,
                'defaultEnabled' => $quickReviewDefaultEnabled,
                'label' => $quickReviewLabel,
                'slideIds' => $quickReviewSlideIds,
                'reviewMinutes' => $quickReviewMinutes,
                'fullMinutes' => $estimatedMinutes,
            ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES); ?>;
        </script>
        <script nonce="<?php echo $cspNonce; ?>" src="<?php echo courseShellEscape(asset_relative_url('assets/script.js', '../../')); ?>"></script>
        <script nonce="<?php echo $cspNonce; ?>" src="<?php echo courseShellEscape(asset_relative_url('assets/js/course_shell.js', '../../')); ?>"></script>
    <?php endif; ?>

    <link rel="stylesheet" href="<?php echo courseShellEscape(asset_relative_url('assets/css/course-variables.css', '../../')); ?>">
    <link rel="stylesheet" href="<?php echo courseShellEscape(asset_relative_url('assets/css/themes/' . $themeFile, '../../')); ?>">
    <link rel="stylesheet" href="<?php echo courseShellEscape(asset_relative_url('assets/css/course-base.css', '../../')); ?>">
    <link rel="stylesheet" href="<?php echo courseShellEscape(asset_relative_url('assets/css/course-components.css', '../../')); ?>">
    <link rel="stylesheet" href="<?php echo courseShellEscape(asset_relative_url('assets/css/course-animations.css', '../../')); ?>">
    <link rel="stylesheet" href="<?php echo courseShellEscape(asset_relative_url('assets/css/course-dark-mode.css', '../../')); ?>">
    <link rel="stylesheet" href="<?php echo courseShellEscape(asset_relative_url('assets/css/course-theme-compat.css', '../../')); ?>">
    <link rel="stylesheet" href="<?php echo courseShellEscape(asset_relative_url('assets/css/course-shell-ui.css', '../../')); ?>">
    <?php if ($inlineStyle !== ''): ?>
        <style>
<?php echo $inlineStyle . "\n"; ?>
        </style>
    <?php endif; ?>
    <?php /* Dual-mode overrides MUST load after per-course inline styles so night/light text & surfaces win. */ ?>
    <link rel="stylesheet" href="<?php echo courseShellEscape(asset_relative_url('assets/css/course-dual-mode-fix.css', '../../')); ?>" data-edu-dual-mode="1">
    <link rel="stylesheet" href="<?php echo courseShellEscape(asset_relative_url('assets/css/course-ux-polish.css', '../../')); ?>" data-edu-ux-polish="1">
    <script nonce="<?php echo $cspNonce; ?>" src="<?php echo courseShellEscape(asset_relative_url('assets/course_event_runtime.js', '../../')); ?>" defer></script>
    <?php /* inline_script is deferred to end of body so interactive labs can bind after panel HTML exists */ ?>
</head>
<body class="<?php echo courseShellEscape($bodyClass); ?>" data-course-shell="1">
    <div class="course-shell-app" data-course-shell-app data-total-slides="<?php echo (int) $totalSlides; ?>">
        <div class="progress-bar">
            <div class="progress-fill" id="progress-fill"></div>
        </div>

        <aside class="course-shell-drawer" id="course-shell-drawer" aria-label="Course map" aria-hidden="true">
            <div class="course-shell-drawer__header">
                <p class="course-shell-drawer__eyebrow">Course Map</p>
                <h2 class="course-shell-drawer__title"><?php echo courseShellEscape($courseTitle); ?></h2>
                <p class="course-shell-drawer__subtitle"><?php echo courseShellEscape($courseSubtitle); ?></p>
                <div class="course-shell-drawer__meta">
                    <span class="course-shell-chip" data-shell-meta="time">
                        <i class="far fa-clock"></i>
                        <span id="course-shell-drawer-time-label">Estimated <?php echo (int) $estimatedMinutes; ?> min</span>
                    </span>
                    <span class="course-shell-chip course-shell-chip--accent" data-shell-meta="progress">
                        <i class="fas fa-route"></i>
                        <span id="course-shell-drawer-stop-label"><?php echo (int) $totalSlides; ?> stops</span>
                    </span>
                </div>
            </div>

            <nav class="course-shell-drawer__nav" id="course-shell-drawer-nav" aria-label="Course sections">
                <?php foreach ($slideRegistry as $entry): ?>
                    <button
                        type="button"
                        class="course-shell-drawer__item"
                        data-slide-target="<?php echo (int) $entry['number']; ?>"
                        data-shell-nav-item="<?php echo courseShellEscape($entry['id']); ?>"
                    >
                        <span class="course-shell-drawer__item-index"><?php echo str_pad((string) $entry['number'], 2, '0', STR_PAD_LEFT); ?></span>
                        <span class="course-shell-drawer__item-copy">
                            <span class="course-shell-drawer__item-kind"><?php echo courseShellEscape($kindLabels[$entry['kind']] ?? ucfirst($entry['kind'])); ?></span>
                            <span class="course-shell-drawer__item-label"><?php echo courseShellEscape($entry['label']); ?></span>
                        </span>
                    </button>
                <?php endforeach; ?>
            </nav>
        </aside>

        <button type="button" class="course-shell-backdrop" id="course-shell-backdrop" aria-hidden="true" hidden tabindex="-1"></button>

        <div class="course-shell-main">
            <header class="course-shell-topbar" id="course-shell-topbar">
                <div class="course-shell-topbar__cluster">
                    <button
                        type="button"
                        class="course-shell-icon-btn"
                        id="course-shell-drawer-toggle"
                        aria-label="Open course map"
                        aria-controls="course-shell-drawer"
                        aria-expanded="false"
                    >
                        <i class="fas fa-bars"></i>
                    </button>
                    <a href="<?php echo courseShellEscape($backToCoursesUrl); ?>" class="course-shell-back-link">
                        <i class="fas fa-arrow-left"></i>
                        <span>Back to Courses</span>
                    </a>
                </div>

                <div class="course-shell-topbar__center">
                    <p class="course-shell-topbar__eyebrow"><?php echo courseShellEscape(function_exists('getAppLearningName') ? getAppLearningName() : 'EM Edu Learning'); ?></p>
                    <h1 class="course-shell-topbar__title"><?php echo courseShellEscape($courseTitle); ?></h1>
                    <p class="course-shell-topbar__section" id="course-shell-current-label" aria-live="polite" aria-atomic="true"><?php echo courseShellEscape($initialNavLabel); ?></p>
                </div>

                <div class="course-shell-topbar__cluster course-shell-topbar__cluster--meta">
                    <span class="course-shell-chip" data-shell-meta="time">
                        <i class="far fa-clock"></i>
                        <span id="course-shell-time-label">Estimated <?php echo (int) $estimatedMinutes; ?> min</span>
                    </span>
                    <span class="course-shell-chip course-shell-chip--accent" data-shell-meta="progress">
                        <i class="fas fa-signal"></i>
                        <span id="course-shell-progress-label">1 / <?php echo (int) $totalSlides; ?></span>
                    </span>
                    <?php if ($bookmarkConfig['enabled']): ?>
                        <button
                            type="button"
                            class="course-shell-bookmark-btn"
                            id="course-shell-bookmark-toggle"
                            aria-pressed="false"
                            aria-label="Save current slide"
                        >
                            <i class="far fa-bookmark"></i>
                            <span>Save Slide</span>
                        </button>
                    <?php endif; ?>
                    <?php if ($quickReviewAvailable): ?>
                        <button
                            type="button"
                            class="course-shell-review-btn"
                            id="course-shell-review-toggle"
                            aria-pressed="<?php echo $quickReviewDefaultEnabled ? 'true' : 'false'; ?>"
                            aria-label="<?php echo courseShellEscape($quickReviewDefaultEnabled ? 'Exit quick review mode' : 'Enter quick review mode'); ?>"
                        >
                            <i class="fas fa-bolt"></i>
                            <span><?php echo courseShellEscape($quickReviewDefaultEnabled ? 'Full Course' : $quickReviewLabel); ?></span>
                        </button>
                    <?php endif; ?>
                    <button type="button" class="course-shell-focus-btn" id="course-shell-focus-toggle" aria-pressed="false">
                        <i class="fas fa-expand"></i>
                        <span>Focus</span>
                    </button>
                    <button
                        type="button"
                        class="theme-toggle-btn course-shell-theme-btn course-shell-icon-btn"
                        id="course-shell-theme-toggle"
                        aria-label="Switch to dark mode"
                        title="Switch to dark mode"
                    >
                        <i class="fas fa-moon" aria-hidden="true"></i>
                    </button>
                </div>
            </header>

            <p class="course-shell-sr-only" id="course-shell-announcer" aria-live="polite" aria-atomic="true"></p>

            <main class="course-shell-stage" id="course-shell-stage">
                <div
                    class="slide active"
                    id="slide1"
                    data-slide-id="intro"
                    data-slide-kind="intro"
                    data-nav-label="Start Here"
                    data-slide-index="1"
                    aria-hidden="false"
                >
                    <div class="container">
                        <div class="header">
                            <h1>
                                <i class="<?php echo courseShellEscape((string) ($hero['icon'] ?? 'fas fa-book-medical')); ?> pulse"></i>
                                <?php echo courseShellEscape($courseTitle); ?>
                            </h1>
                            <p><?php echo courseShellEscape($courseSubtitle); ?> | <?php echo courseShellEscape($courseYear); ?> Edition</p>
                        </div>
                        <div class="content">
                            <h2 class="section-title">
                                <i class="<?php echo courseShellEscape((string) ($hero['section_icon'] ?? 'fas fa-door-open')); ?>"></i>
                                <?php echo courseShellEscape($heroHeadline); ?>
                            </h2>
                            <p class="mb-6" style="font-size: 1.1rem; color: var(--text-secondary); line-height: 1.75;">
                                <?php echo $heroBodyHtml; ?>
                            </p>

                            <?php if (!empty($heroStats) && is_array($heroStats)): ?>
                                <div class="grid-3 mt-6">
                                    <?php foreach ($heroStats as $stat): ?>
                                        <div class="icon-card">
                                            <i class="<?php echo courseShellEscape((string) ($stat['icon'] ?? 'fas fa-circle')); ?>"></i>
                                            <h3><?php echo courseShellEscape((string) ($stat['title'] ?? '')); ?></h3>
                                            <p><?php echo courseShellEscape((string) ($stat['text'] ?? '')); ?></p>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>

                            <?php if ($heroCalloutHtml !== ''): ?>
                                <div class="highlight-box <?php echo courseShellEscape($heroCalloutTone); ?> mt-6">
                                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                                        <i class="<?php echo courseShellEscape((string) ($hero['callout_icon'] ?? 'fas fa-star')); ?>"></i>
                                        <?php echo courseShellEscape((string) ($hero['callout_title'] ?? 'Key Theme')); ?>
                                    </h4>
                                    <p style="margin: 0;"><?php echo $heroCalloutHtml; ?></p>
                                </div>
                            <?php endif; ?>

                            <div class="nav-buttons">
                                <div></div>
                                <button class="btn btn-primary" data-nav="next" type="button">
                                    Start Learning <i class="fas fa-arrow-right"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <?php foreach ($objectiveSlideEntries as $objectiveEntry): ?>
                    <?php $group = $objectiveEntry['group']; ?>
                    <?php $palette = courseShellTonePalette((string) ($group['tone'] ?? 'primary')); ?>
                    <div
                        class="slide"
                        id="slide<?php echo (int) $objectiveEntry['number']; ?>"
                        data-slide-id="<?php echo courseShellEscape($objectiveEntry['id']); ?>"
                        data-slide-kind="objectives"
                        data-nav-label="<?php echo courseShellEscape($objectiveEntry['label']); ?>"
                        data-slide-index="<?php echo (int) $objectiveEntry['number']; ?>"
                        aria-hidden="true"
                    >
                        <div class="container">
                            <div class="header">
                                <h1><i class="<?php echo courseShellEscape((string) ($group['icon'] ?? 'fas fa-bullseye')); ?>" style="color: #fef3c7;"></i> <?php echo courseShellEscape((string) ($group['title'] ?? 'Learning Objectives')); ?></h1>
                                <p><?php echo courseShellEscape((string) ($group['subtitle'] ?? 'What This Module Builds')); ?></p>
                            </div>
                            <div class="content">
                                <div class="card hover-lift" style="border-top: 4px solid <?php echo courseShellEscape($palette['border']); ?>; background: rgba(255, 255, 255, 0.68); backdrop-filter: blur(10px);">
                                    <h3 style="font-weight: 700; color: <?php echo courseShellEscape($palette['text']); ?>; margin-bottom: 1rem;">
                                        <i class="<?php echo courseShellEscape((string) ($group['icon'] ?? 'fas fa-check-circle')); ?>" style="color: <?php echo courseShellEscape($palette['icon']); ?>;"></i>
                                        <?php echo courseShellEscape((string) ($group['title'] ?? 'Learning Objectives')); ?>
                                    </h3>
                                    <ul class="space-y-3" style="list-style: none; padding: 0;">
                                        <?php foreach (($group['items'] ?? []) as $item): ?>
                                            <li><i class="fas fa-check-circle mr-2" style="color: <?php echo courseShellEscape($palette['icon']); ?>;"></i> <?php echo courseShellEscape((string) $item); ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>

                                <div class="nav-buttons">
                                    <button class="btn btn-secondary" data-nav="prev" type="button">
                                        <i class="fas fa-arrow-left"></i> Previous
                                    </button>
                                    <button class="btn btn-primary" data-nav="next" type="button">
                                        Continue <i class="fas fa-arrow-right"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

                <?php foreach ($contentSlideEntries as $contentIndex => $contentEntry): ?>
                    <?php $slide = $contentEntry['slide']; ?>
                    <div
                        class="slide"
                        id="slide<?php echo (int) $contentEntry['number']; ?>"
                        data-slide-id="<?php echo courseShellEscape($contentEntry['id']); ?>"
                        data-slide-kind="content"
                        data-nav-label="<?php echo courseShellEscape($contentEntry['label']); ?>"
                        data-slide-index="<?php echo (int) $contentEntry['number']; ?>"
                        aria-hidden="true"
                    >
                        <div class="container">
                            <div class="header">
                                <h1><?php echo (string) ($slide['title_html'] ?? ''); ?></h1>
                                <p><?php echo courseShellEscape((string) ($slide['subtitle'] ?? '')); ?></p>
                            </div>
                            <div class="content">
                                <h2 class="section-title"><?php echo (string) ($slide['heading_html'] ?? ''); ?></h2>

                                <p class="mb-6" style="font-size: 1.05rem; color: var(--text-secondary); line-height: 1.8;">
                                    <?php echo (string) ($slide['content_html'] ?? ''); ?>
                                </p>

                                <?php if (!empty($slide['extra_html'])): ?>
                                    <?php echo (string) $slide['extra_html']; ?>
                                <?php endif; ?>

                                <?php if (!empty($slide['flashcards']) && is_array($slide['flashcards'])): ?>
                                    <?php echo courseShellRenderFlashcards($slide['flashcards']); ?>
                                <?php endif; ?>

                                <?php if (!empty($slide['micro_check']) && is_array($slide['micro_check'])): ?>
                                    <?php echo courseShellRenderMicroCheck($slide['micro_check']); ?>
                                <?php endif; ?>

                                <div class="highlight-box <?php echo courseShellEscape((string) ($slide['pearl_tone'] ?? '')); ?> mt-6">
                                    <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                                        <i class="<?php echo courseShellEscape((string) ($slide['pearl_icon'] ?? 'fas fa-star')); ?>" style="color: var(--warning);"></i>
                                        <?php echo courseShellEscape((string) ($slide['pearl_label'] ?? 'Clinical Pearl')); ?>
                                    </h4>
                                    <p style="margin: 0;"><?php echo courseShellEscape((string) ($slide['pearl'] ?? '')); ?></p>
                                </div>

                                <div class="nav-buttons">
                                    <button class="btn btn-secondary" data-nav="prev" type="button">
                                        <i class="fas fa-arrow-left"></i> Previous
                                    </button>
                                    <button class="btn btn-primary" data-nav="next" type="button">
                                        Next <i class="fas fa-arrow-right"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

                <?php foreach ($summarySlideEntries as $summaryEntry): ?>
                    <?php $isCoreSummary = ($summaryEntry['summary_type'] ?? '') === 'core'; ?>
                    <div
                        class="slide"
                        id="slide<?php echo (int) $summaryEntry['number']; ?>"
                        data-slide-id="<?php echo courseShellEscape($summaryEntry['id']); ?>"
                        data-slide-kind="summary"
                        data-nav-label="<?php echo courseShellEscape($summaryEntry['label']); ?>"
                        data-slide-index="<?php echo (int) $summaryEntry['number']; ?>"
                        aria-hidden="true"
                    >
                        <div class="container">
                            <div class="header">
                                <h1><i class="fas fa-clipboard-list" style="color: #dcfce7;"></i> <?php echo $isCoreSummary ? 'Course Summary' : 'Clinical Pearls'; ?></h1>
                                <p><?php echo $isCoreSummary ? 'Key Takeaways for Practice' : 'High-Yield Compression Before the Assessment'; ?></p>
                            </div>
                            <div class="content">
                                <?php if ($isCoreSummary): ?>
                                    <div class="card" style="border-left: 4px solid var(--success);">
                                        <h3 style="font-weight: 700; color: var(--success-dark); margin-bottom: 1rem;">
                                            <i class="fas fa-check-double"></i> Core Concepts
                                        </h3>
                                        <ul class="space-y-3" style="list-style: none; padding: 0;">
                                            <?php foreach (($summary['core_points'] ?? []) as $point): ?>
                                                <li>• <?php echo courseShellEscape((string) $point); ?></li>
                                            <?php endforeach; ?>
                                            <?php if (empty($summary['core_points'])): ?>
                                                <li>• Rehearse the core sequence from the earlier slides before moving into the assessment.</li>
                                            <?php endif; ?>
                                        </ul>
                                    </div>
                                <?php else: ?>
                                    <div class="grid-2">
                                        <div class="card" style="border-left: 4px solid var(--primary);">
                                            <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                                                <i class="fas fa-gem"></i> Operational Pearls
                                            </h3>
                                            <ul class="space-y-3" style="list-style: none; padding: 0;">
                                                <?php foreach (($summary['pearl_points'] ?? []) as $point): ?>
                                                    <li>• <?php echo courseShellEscape((string) $point); ?></li>
                                                <?php endforeach; ?>
                                                <?php if (empty($summary['pearl_points'])): ?>
                                                    <li>• Use this slide as a final pause before the quiz and replay the highest-risk bedside decisions.</li>
                                                <?php endif; ?>
                                            </ul>
                                        </div>
                                        <div class="card" style="border-left: 4px solid var(--warning);">
                                            <h3 style="font-weight: 700; color: var(--primary-dark); margin-bottom: 1rem;">
                                                <i class="fas fa-route"></i> Before You Advance
                                            </h3>
                                            <p style="margin: 0; color: var(--text-secondary);">
                                                Use this checkpoint to rehearse the first critical branch, the dangerous misses, and the safest next step in the common scenarios from this module.
                                            </p>
                                        </div>
                                    </div>

                                    <?php if (!empty($summary['callout_html'])): ?>
                                        <div class="highlight-box success mt-6">
                                            <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                                                <i class="fas fa-trophy"></i> Ready for the Quiz!
                                            </h4>
                                            <p style="margin: 0;"><?php echo (string) $summary['callout_html']; ?></p>
                                        </div>
                                    <?php endif; ?>
                                <?php endif; ?>

                                <div class="nav-buttons">
                                    <button class="btn btn-secondary" data-nav="prev" type="button">
                                        <i class="fas fa-arrow-left"></i> Previous
                                    </button>
                                    <button class="btn btn-primary" data-nav="next" type="button">
                                        Continue <i class="fas fa-arrow-right"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

                <?php foreach ($reviewSlideEntries as $reviewEntry): ?>
                    <div
                        class="slide"
                        id="slide<?php echo (int) $reviewEntry['number']; ?>"
                        data-slide-id="<?php echo courseShellEscape($reviewEntry['id']); ?>"
                        data-slide-kind="review"
                        data-nav-label="<?php echo courseShellEscape($reviewEntry['label']); ?>"
                        data-slide-index="<?php echo (int) $reviewEntry['number']; ?>"
                        aria-hidden="true"
                    >
                        <div class="container">
                            <div class="header">
                                <h1><i class="fas fa-layer-group text-sky-300"></i> <?php echo courseShellEscape($reviewEntry['label']); ?></h1>
                                <p>Compressed rehearsal before the assessment</p>
                            </div>
                            <div class="content">
                                <div class="grid-2">
                                    <?php foreach (($reviewEntry['items'] ?? []) as $item): ?>
                                        <?php $palette = courseShellTonePalette((string) ($item['tone'] ?? 'primary')); ?>
                                        <div class="card" style="border-top: 4px solid <?php echo courseShellEscape($palette['border']); ?>;">
                                            <h3 style="font-weight: 700; color: <?php echo courseShellEscape($palette['text']); ?>; margin-bottom: 0.75rem;">
                                                <i class="fas fa-bookmark" style="color: <?php echo courseShellEscape($palette['icon']); ?>;"></i>
                                                <?php echo courseShellEscape((string) ($item['label'] ?? 'Rapid Review')); ?>
                                            </h3>
                                            <p style="margin: 0; color: var(--text-secondary);"><?php echo courseShellEscape((string) ($item['text'] ?? '')); ?></p>
                                        </div>
                                    <?php endforeach; ?>
                                </div>

                                <div class="nav-buttons">
                                    <button class="btn btn-secondary" data-nav="prev" type="button">
                                        <i class="fas fa-arrow-left"></i> Previous
                                    </button>
                                    <button class="btn btn-primary" data-nav="next" type="button">
                                        Continue <i class="fas fa-arrow-right"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

                <?php foreach ($quizSlideEntries as $quizEntry): ?>
                    <?php $q = (int) $quizEntry['quiz_index']; ?>
                    <?php $quiz = $quizEntry['quiz']; ?>
                    <?php $normalizedQuiz = courseShellNormalizeQuizItem(is_array($quiz) ? $quiz : []); ?>
                    <div
                        class="slide"
                        id="slide<?php echo (int) $quizEntry['number']; ?>"
                        data-slide-id="<?php echo courseShellEscape($quizEntry['id']); ?>"
                        data-slide-kind="quiz"
                        data-nav-label="<?php echo courseShellEscape($quizEntry['label']); ?>"
                        data-slide-index="<?php echo (int) $quizEntry['number']; ?>"
                        aria-hidden="true"
                    >
                        <div class="container">
                            <div class="header">
                                <h1><i class="fas fa-question-circle text-purple-300"></i> <?php echo courseShellEscape($quizTitles[$q - 1] ?? ('Question ' . $q)); ?></h1>
                                <p>Test Your Knowledge</p>
                            </div>
                            <div class="content">
                                <h2 class="section-title"><i class="fas fa-clipboard-question" style="color: var(--accent);"></i> Question <?php echo $q; ?></h2>
                                <p class="mb-6" style="font-size: 1.1rem; color: var(--text-primary); font-weight: 500;">
                                    <?php echo courseShellEscape($normalizedQuiz['question']); ?>
                                </p>

                                <div
                                    id="quiz<?php echo $q; ?>-options"
                                    class="space-y-3"
                                    data-correct-answer="<?php echo courseShellEscape($normalizedQuiz['correct_answer']); ?>"
                                    data-question-key="<?php echo courseShellEscape((string) ($quizEntry['id'] ?? ('quiz-' . $q))); ?>"
                                    data-question-prompt="<?php echo courseShellEscape($normalizedQuiz['question']); ?>"
                                    data-question-explanation="<?php echo courseShellEscape($normalizedQuiz['explanation']); ?>"
                                    role="group"
                                    aria-label="Answer choices"
                                >
                                    <?php foreach ($normalizedQuiz['options'] as $letter => $text): ?>
                                        <div
                                            class="quiz-option"
                                            data-q="<?php echo $q; ?>"
                                            data-answer="<?php echo courseShellEscape((string) $letter); ?>"
                                            role="button"
                                            tabindex="0"
                                            aria-disabled="false"
                                            aria-pressed="false"
                                            aria-label="<?php echo courseShellEscape('Option ' . (string) $letter . ': ' . (string) $text); ?>"
                                        >
                                            <span class="option-letter"><?php echo courseShellEscape((string) $letter); ?></span>
                                            <span class="option-text"><?php echo courseShellEscape((string) $text); ?></span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>

                                <div id="quizFeedback<?php echo $q; ?>" class="quiz-feedback mt-4 mb-4" style="display: none;"></div>
                                <div id="quiz<?php echo $q; ?>-explanation" class="quiz-explanation" style="display: none;">
                                    <h4><i class="fas fa-info-circle"></i> Explanation</h4>
                                    <p><?php echo courseShellEscape($normalizedQuiz['explanation']); ?></p>
                                </div>

                                <?php if ($q === count($quizSlideEntries)): ?>
                                    <div class="highlight-box success mt-6" id="completion-message" style="display: none;">
                                        <h4 style="font-weight: 700; margin-bottom: 0.5rem;">
                                            <i class="fas fa-medal"></i> Quiz Complete
                                        </h4>
                                        <p style="margin: 0;">You have finished the knowledge check. Continue to the final slide to save course completion.</p>
                                    </div>
                                <?php endif; ?>

                                <div class="nav-buttons">
                                    <button class="btn btn-secondary" data-nav="prev" type="button">
                                        <i class="fas fa-arrow-left"></i> Previous
                                    </button>
                                    <?php if ($q < count($quizSlideEntries)): ?>
                                        <button class="btn btn-primary" data-nav="next" type="button">
                                            Next Question <i class="fas fa-arrow-right"></i>
                                        </button>
                                    <?php else: ?>
                                        <button class="btn btn-success" data-nav="next" type="button">
                                            Continue <i class="fas fa-arrow-right"></i>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

                <?php foreach ($referenceSlideEntries as $referenceEntry): ?>
                    <?php $referenceSection = $referenceEntry['section']; ?>
                    <?php $palette = courseShellTonePalette((string) ($referenceSection['tone'] ?? 'primary')); ?>
                    <div
                        class="slide"
                        id="slide<?php echo (int) $referenceEntry['number']; ?>"
                        data-slide-id="<?php echo courseShellEscape($referenceEntry['id']); ?>"
                        data-slide-kind="reference"
                        data-nav-label="<?php echo courseShellEscape($referenceEntry['label']); ?>"
                        data-slide-index="<?php echo (int) $referenceEntry['number']; ?>"
                        aria-hidden="true"
                    >
                        <div class="container">
                            <div class="header">
                                <h1><i class="<?php echo courseShellEscape((string) ($referenceSection['icon'] ?? 'fas fa-link')); ?>" style="color: #fde68a;"></i> <?php echo courseShellEscape((string) ($referenceSection['title'] ?? 'References')); ?></h1>
                                <p>Key guidelines and supporting sources</p>
                            </div>
                            <div class="content">
                                <div class="card" style="border-top: 4px solid <?php echo courseShellEscape($palette['border']); ?>;">
                                    <h3 style="font-weight: 700; color: <?php echo courseShellEscape($palette['text']); ?>; margin-bottom: 1rem;">
                                        <i class="<?php echo courseShellEscape((string) ($referenceSection['icon'] ?? 'fas fa-link')); ?>" style="color: <?php echo courseShellEscape($palette['icon']); ?>;"></i>
                                        <?php echo courseShellEscape((string) ($referenceSection['title'] ?? 'References')); ?>
                                    </h3>
                                    <ul class="space-y-3 text-sm" style="color: var(--text-secondary);">
                                        <?php foreach (($referenceSection['items'] ?? []) as $item): ?>
                                            <li>
                                                <i class="fas fa-angle-right" style="color: <?php echo courseShellEscape($palette['icon']); ?>;"></i>
                                                <?php if (is_array($item) && !empty($item['url'])): ?>
                                                    <a href="<?php echo courseShellEscape((string) $item['url']); ?>" target="_blank" rel="noreferrer noopener" style="text-decoration: underline;">
                                                        <?php echo courseShellEscape((string) ($item['text'] ?? $item['url'])); ?>
                                                    </a>
                                                <?php else: ?>
                                                    <?php echo courseShellEscape((string) (is_array($item) ? ($item['text'] ?? '') : $item)); ?>
                                                <?php endif; ?>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>

                                <div class="nav-buttons">
                                    <button class="btn btn-secondary" data-nav="prev" type="button">
                                        <i class="fas fa-arrow-left"></i> Previous
                                    </button>
                                    <button class="btn btn-primary" data-nav="next" type="button">
                                        Continue <i class="fas fa-arrow-right"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>

                <div
                    class="slide"
                    id="slide<?php echo $completionSlideNum; ?>"
                    data-slide-id="completion"
                    data-slide-kind="completion"
                    data-nav-label="Course Completion"
                    data-slide-index="<?php echo $completionSlideNum; ?>"
                    aria-hidden="true"
                >
                    <div class="container">
                        <div class="header">
                            <h1><i class="fas fa-graduation-cap text-yellow-300"></i> <?php echo courseShellEscape($completionTitle); ?></h1>
                            <p><?php echo courseShellEscape($completionSubtitle); ?></p>
                        </div>
                        <div class="content">
                            <h2 class="section-title"><i class="fas fa-book-medical text-primary"></i> <?php echo courseShellEscape($completionHeading); ?></h2>

                            <?php if (!empty($completionCards)): ?>
                                <div class="icon-container mb-8">
                                    <?php foreach ($completionCards as $card): ?>
                                        <div class="icon-card">
                                            <i class="<?php echo courseShellEscape((string) ($card['icon'] ?? 'fas fa-award')); ?>"></i>
                                            <h3 class="font-bold text-xl mb-2"><?php echo courseShellEscape((string) ($card['title'] ?? '')); ?></h3>
                                            <p><?php echo courseShellEscape((string) ($card['text'] ?? '')); ?></p>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>

                            <div class="text-center">
                                <?php if (!empty($quizData)): ?>
                                <div class="course-shell-completion-requirements" style="background: color-mix(in srgb, var(--primary) 6%, transparent); border-radius: 1rem; padding: 1.25rem; margin-bottom: 1.5rem; text-align: left;">
                                    <h4 style="font-weight: 700; font-size: 0.9rem; margin: 0 0 0.75rem; color: var(--text-primary);">Requirements to complete</h4>
                                    <ul style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 0.5rem;">
                                        <li style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.85rem; color: var(--text-secondary);">
                                            <i class="fas fa-check-circle" style="color: var(--success); width: 1rem;"></i>
                                            <span>View all slides</span>
                                        </li>
                                        <li style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.85rem; color: var(--text-secondary);">
                                            <i class="fas fa-pen-to-square" style="color: var(--primary); width: 1rem;"></i>
                                            <span>Pass the Knowledge Check (<?php echo courseShellEscape($quizData[0]['passing_score'] ?? '80'); ?>% or higher)</span>
                                        </li>
                                    </ul>
                                </div>
                                <?php endif; ?>
                                <div class="course-shell-completion-panel">
                                    <div class="course-shell-completion-panel__hero">
                                        <span class="course-shell-completion-panel__eyebrow">Final step</span>
                                        <div class="course-shell-completion-panel__icon">
                                            <i class="fas fa-award"></i>
                                        </div>
                                        <h3>Record your completion</h3>
                                        <p><?php echo courseShellEscape($completionMessage); ?></p>
                                    </div>
                                    <div class="course-shell-completion-panel__benefits">
                                        <div class="course-shell-completion-panel__benefit">
                                            <i class="fas fa-chart-line"></i>
                                            <span>Dashboard updated</span>
                                        </div>
                                        <div class="course-shell-completion-panel__benefit">
                                            <i class="fas fa-bolt"></i>
                                            <span>Quick Review ready</span>
                                        </div>
                                        <div class="course-shell-completion-panel__benefit">
                                            <i class="fas fa-certificate"></i>
                                            <span>Certificate when available</span>
                                        </div>
                                    </div>
                                    <button class="btn js-complete-btn course-shell-complete-btn" type="button">
                                        <i class="fas fa-check-circle"></i>
                                        <span>Record Completion</span>
                                    </button>
                                    <p class="course-shell-completion-panel__hint">
                                        We will save your completion, update your learning record, and make your certificate available when this course supports it.
                                    </p>
                                    <div class="course-shell-completion-inline-status" id="course-shell-completion-inline-status" hidden aria-live="polite" aria-atomic="true"></div>
                                </div>
                            </div>
                            <div class="text-center mt-8 text-sm" style="color: var(--text-tertiary);">
                                <p>This educational module is intended to support safe, evidence-informed clinical care pathways.</p>
                            </div>
                            <div class="nav-buttons">
                                <button class="btn btn-secondary" data-nav="prev" type="button"><i class="fas fa-arrow-left"></i> Previous</button>
                                <button class="btn" data-slide-target="1" type="button">Restart Course <i class="fas fa-redo"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
    <?php if ($inlineScript !== ''): ?>
        <?php
        // Place after all slide HTML. Normalize scripts that nest
        // document.addEventListener('DOMContentLoaded', ...) so they still run
        // if the document is already interactive when this tag executes.
        $runnableScript = $inlineScript;
        if (preg_match(
            "/^\\s*document\\.addEventListener\\(\\s*['\"]DOMContentLoaded['\"]\\s*,\\s*function\\s*\\(\\s*\\)\\s*\\{([\\s\\S]*)\\}\\s*\\)\\s*;\\s*$/",
            trim($inlineScript),
            $domWrapped
        )) {
            $runnableScript = $domWrapped[1];
        }
        ?>
        <script nonce="<?php echo $cspNonce; ?>">
(function () {
    function eduRunCourseInlineScript() {
<?php echo $runnableScript . "\n"; ?>
    }
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', eduRunCourseInlineScript, { once: true });
    } else {
        eduRunCourseInlineScript();
    }
})();
        </script>
    <?php endif; ?>
</body>
</html>
