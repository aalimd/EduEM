<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Course structure validation tool.
 * - Direct HTTP access to this file is blocked (CLI/library entry only).
 * - Library mode: define COURSE_VALIDATOR_LIB before include (used by admin/validate_courses.php).
 * - CLI mode: php scripts/validate_course_structure.php <course_path>
 */

// Block only when this file is the web entrypoint (not when included).
if (PHP_SAPI !== 'cli' && !defined('CLI_ACCESS') && !defined('COURSE_VALIDATOR_LIB')) {
    $self = realpath(__FILE__);
    $script = isset($_SERVER['SCRIPT_FILENAME']) ? realpath((string) $_SERVER['SCRIPT_FILENAME']) : false;
    if ($self && $script && $self === $script) {
        http_response_code(403);
        header('Content-Type: text/plain; charset=utf-8');
        exit("403 Forbidden: This script is CLI-only.\n");
    }
}

/**
 * Course Structure Validator
 * Comprehensive validation of course modules according to requirements:
 * - Minimum 20 core knowledge slides
 * - Minimum 5 MCQ slides
 * - Summary and closing slides
 * - Proper navigation
 * - Accessibility compliance
 */

// Bootstrap only when not already loaded by the web app.
if (!class_exists('SessionManager', false)) {
    require_once __DIR__ . '/../bootstrap.php';
}

// When used as a web library, caller must already be an authenticated admin.
// When used as CLI entry, allow without session.
if (PHP_SAPI !== 'cli' && !defined('COURSE_VALIDATOR_LIB')) {
    $user = function_exists('getCurrentUser') ? getCurrentUser() : null;
    if (!$user || ($user['role'] ?? '') !== 'admin') {
        http_response_code(403);
        header('Content-Type: text/plain; charset=utf-8');
        exit("Access denied. Admin only.\n");
    }
}

class CourseValidator
{
    /** @var string */
    private $coursePath;

    /** @var string */
    private $courseName;

    /** @var array<string, mixed> */
    private $report = [];

    /** @var string|false */
    private $htmlContent;

    public function __construct($coursePath)
    {
        $this->coursePath = (string) $coursePath;
        $this->courseName = basename($this->coursePath);
        $this->loadCourse();
    }

    private function loadCourse(): void
    {
        $indexFile = $this->coursePath . '/index.php';
        if (!file_exists($indexFile)) {
            throw new Exception("Course index.php not found: $indexFile");
        }
        $this->htmlContent = file_get_contents($indexFile);
    }

    /**
     * Count total slides
     */
    public function countSlides(): int
    {
        // Count slides by id="slideX" pattern
        preg_match_all('/id=["\']slide(\d+)["\']/', $this->htmlContent, $matches);
        $slideNumbers = array_map('intval', $matches[1]);
        $totalSlides = !empty($slideNumbers) ? max($slideNumbers) : 0;

        // Also check for JavaScript totalSlides variable
        preg_match('/totalSlides\s*[=:]\s*(\d+)/', $this->htmlContent, $jsMatch);
        $jsTotalSlides = isset($jsMatch[1]) ? (int) $jsMatch[1] : null;

        // Count actual slide divs
        preg_match_all('/<div[^>]*class=["\'][^"\']*slide[^"\']*["\'][^>]*>/i', $this->htmlContent, $divMatches);
        $divSlideCount = count($divMatches[0]);

        $this->report['slide_count'] = [
            'total_by_id' => $totalSlides,
            'total_by_js' => $jsTotalSlides,
            'total_by_div' => $divSlideCount,
            'consistency' => ($totalSlides === $jsTotalSlides && $totalSlides === $divSlideCount)
        ];

        return $totalSlides;
    }

    /**
     * Identify core knowledge slides (non-MCQ, non-summary)
     */
    public function identifyCoreKnowledgeSlides(): array
    {
        $coreSlides = [];
        preg_match_all('/<div[^>]*class=["\'][^"\']*slide[^"\']*["\'][^>]*id=["\']slide(\d+)["\'][^>]*>/is', $this->htmlContent, $matches, PREG_OFFSET_CAPTURE);
        $count = count($matches[0]);
        for ($i = 0; $i < $count; $i++) {
            $slideNum = (int) $matches[1][$i][0];
            $start = $matches[0][$i][1];
            $end = ($i + 1 < $count) ? $matches[0][$i + 1][1] : strlen($this->htmlContent);
            $slideContent = substr($this->htmlContent, $start, $end - $start);
            $isMCQ = preg_match('/quiz-option|selectQuizAnswer|Quiz\s*Question/i', $slideContent);
            $isSummary = preg_match('/summary|conclusion|references|closing|wrap\s*up/i', $slideContent);
            $isTitle = $slideNum === 1 || preg_match('/welcome|introduction|title|overview/i', $slideContent);
            if (!$isMCQ && !$isSummary && !$isTitle) {
                $coreSlides[] = [
                    'number' => $slideNum,
                    'has_images' => preg_match('/<img[^>]*>/i', $slideContent),
                    'has_diagrams' => preg_match('/diagram|chart|graph|figure/i', $slideContent),
                    'word_count' => str_word_count(strip_tags($slideContent))
                ];
            }
        }
        $this->report['core_knowledge'] = [
            'count' => count($coreSlides),
            'slides' => $coreSlides,
            'meets_minimum' => count($coreSlides) >= 20
        ];
        return $coreSlides;
    }

    /**
     * Identify MCQ slides
     */
    public function identifyMCQSlides(): array
    {
        $mcqSlides = [];

        // Pattern 1: Slides with quiz-option class
        preg_match_all('/id=["\']slide(\d+)["\'][^>]*>.*?quiz-option.*?<\/div>\s*<\/div>/is', $this->htmlContent, $quizMatches, PREG_SET_ORDER);

        foreach ($quizMatches as $match) {
            $slideNum = (int) $match[1];
            $slideContent = $match[0];

            // Count options
            preg_match_all('/quiz-option|option.*onclick/i', $slideContent, $optionMatches);
            $optionCount = count($optionMatches[0]);

            // Check for correct answer indicator
            $hasCorrectAnswer = preg_match('/correct|answer.*=.*\d+|onclick.*\d+.*\d+/', $slideContent);

            // Check for explanation
            $hasExplanation = preg_match('/quiz-explanation|explanation/i', $slideContent);

            $mcqSlides[] = [
                'number' => $slideNum,
                'option_count' => $optionCount,
                'has_correct_answer' => $hasCorrectAnswer,
                'has_explanation' => $hasExplanation,
                'meets_requirements' => $optionCount >= 4 && $hasCorrectAnswer && $hasExplanation
            ];
        }

        // Pattern 2: JavaScript quiz questions array
        preg_match('/questions\s*=\s*\[(.*?)\];/is', $this->htmlContent, $jsQuestions);
        $jsQuestionCount = 0;
        if (isset($jsQuestions[1])) {
            preg_match_all('/\{[^}]*question[^}]*\}/i', $jsQuestions[1], $jsQMatches);
            $jsQuestionCount = count($jsQMatches[0]);
        }

        $this->report['mcq'] = [
            'slide_count' => count($mcqSlides),
            'js_question_count' => $jsQuestionCount,
            'slides' => $mcqSlides,
            'meets_minimum' => count($mcqSlides) >= 5 || $jsQuestionCount >= 5
        ];

        return $mcqSlides;
    }

    /**
     * Check navigation elements
     */
    public function validateNavigation(): array
    {
        $issues = [];

        // Check for next/previous buttons
        $nextButtonCount = preg_match_all('/onclick=["\']nextSlide\(\)["\']|nextSlide\(\)/i', $this->htmlContent);
        $prevButtonCount = preg_match_all('/onclick=["\']prevSlide\(\)["\']|prevSlide\(\)/i', $this->htmlContent);

        // Check for keyboard navigation
        $hasKeyboardNav = preg_match('/keydown|keypress|ArrowLeft|ArrowRight/i', $this->htmlContent);

        // Check for menu system
        $hasMenu = preg_match('/menu|navigation|nav.*menu/i', $this->htmlContent);

        // Check button styling consistency
        $btnClasses = [];
        preg_match_all('/class=["\']([^"\']*btn[^"\']*)["\']/i', $this->htmlContent, $btnMatches);
        foreach ($btnMatches[1] as $btnClass) {
            $btnClasses[] = $btnClass;
        }
        $uniqueBtnClasses = array_unique($btnClasses);

        $this->report['navigation'] = [
            'next_buttons' => $nextButtonCount,
            'prev_buttons' => $prevButtonCount,
            'keyboard_navigation' => $hasKeyboardNav,
            'has_menu' => (bool) $hasMenu,
            'button_class_variations' => count($uniqueBtnClasses),
            'issues' => $issues
        ];

        return $this->report['navigation'];
    }

    /**
     * Check accessibility
     */
    public function validateAccessibility(): array
    {
        $issues = [];

        // Check for alt text on images
        preg_match_all('/<img[^>]*>/i', $this->htmlContent, $images);
        $imagesWithoutAlt = 0;
        foreach ($images[0] as $img) {
            if (!preg_match('/alt=["\'][^"\']+["\']/i', $img)) {
                $imagesWithoutAlt++;
            }
        }

        // Check for semantic HTML
        $hasSemanticHTML = preg_match('/<header|<nav|<main|<section|<article|<footer/i', $this->htmlContent);

        // Check for ARIA labels
        $hasAriaLabels = preg_match('/aria-label|aria-labelledby|aria-describedby/i', $this->htmlContent);

        // Check for heading hierarchy
        $headings = [];
        preg_match_all('/<h([1-6])[^>]*>(.*?)<\/h\1>/i', $this->htmlContent, $headingMatches);
        foreach ($headingMatches[1] as $index => $level) {
            $headings[] = ['level' => (int) $level, 'text' => strip_tags($headingMatches[2][$index])];
        }

        $this->report['accessibility'] = [
            'images_without_alt' => $imagesWithoutAlt,
            'has_semantic_html' => (bool) $hasSemanticHTML,
            'has_aria_labels' => (bool) $hasAriaLabels,
            'heading_count' => count($headings),
            'heading_structure' => $headings
        ];

        return $this->report['accessibility'];
    }

    /**
     * Check multimedia elements
     */
    public function validateMultimedia(): array
    {
        $images = [];

        // Find images
        preg_match_all('/<img[^>]*src=["\']([^"\']+)["\'][^>]*>/i', $this->htmlContent, $imgMatches);
        foreach ($imgMatches[1] as $src) {
            $images[] = $src;
        }

        // Find videos
        preg_match_all('/<video[^>]*>|<iframe[^>]*youtube|<iframe[^>]*vimeo/i', $this->htmlContent, $vidMatches);
        $videoCount = count($vidMatches[0]);

        // Find audio
        preg_match_all('/<audio[^>]*>/i', $this->htmlContent, $audioMatches);
        $audioCount = count($audioMatches[0]);

        $this->report['multimedia'] = [
            'image_count' => count($images),
            'video_count' => $videoCount,
            'audio_count' => $audioCount,
            'images' => $images
        ];

        return $this->report['multimedia'];
    }

    /**
     * Check for summary and closing slides
     */
    public function validateSummaryAndClosing(): array
    {
        $summarySlides = [];
        $closingSlides = [];

        preg_match_all(
            '/id=["\']slide(\d+)["\'][^>]*>.*?(summary|conclusion|references|closing|wrap\s*up|takeaway)[^<]*<\/h[12]>/is',
            $this->htmlContent,
            $summaryMatches,
            PREG_SET_ORDER
        );

        foreach ($summaryMatches as $match) {
            $slideNum = (int) $match[1];
            $type = strtolower($match[2]);

            if (preg_match('/summary|conclusion|takeaway|key.*point/i', $type)) {
                $summarySlides[] = $slideNum;
            } else {
                $closingSlides[] = $slideNum;
            }
        }

        $this->report['summary_closing'] = [
            'summary_slides' => $summarySlides,
            'closing_slides' => $closingSlides,
            'has_summary' => !empty($summarySlides),
            'has_closing' => !empty($closingSlides)
        ];

        return $this->report['summary_closing'];
    }

    /**
     * Run all validations
     */
    public function validate(): array
    {
        $this->report['course_name'] = $this->courseName;
        $this->report['validation_date'] = date('Y-m-d H:i:s');

        $this->countSlides();
        $this->identifyMCQSlides();
        $this->identifyCoreKnowledgeSlides();
        $this->validateNavigation();
        $this->validateAccessibility();
        $this->validateMultimedia();
        $this->validateSummaryAndClosing();

        // Calculate overall compliance score
        $this->calculateComplianceScore();

        return $this->report;
    }

    /**
     * Calculate overall compliance score
     */
    private function calculateComplianceScore(): void
    {
        $score = 0;
        $maxScore = 0;
        $issues = [];

        // Core knowledge slides (30 points)
        $maxScore += 30;
        if ($this->report['core_knowledge']['meets_minimum']) {
            $score += 30;
        } else {
            $issues[] = "CRITICAL: Only {$this->report['core_knowledge']['count']} core knowledge slides found (minimum 20 required)";
        }

        // MCQ slides (25 points)
        $maxScore += 25;
        if ($this->report['mcq']['meets_minimum']) {
            $score += 25;
        } else {
            $issues[] = "CRITICAL: Only {$this->report['mcq']['slide_count']} MCQ slides found (minimum 5 required)";
        }

        // Navigation (20 points)
        $maxScore += 20;
        $navScore = 0;
        if ($this->report['navigation']['next_buttons'] > 0)
            $navScore += 5;
        if ($this->report['navigation']['prev_buttons'] > 0)
            $navScore += 5;
        if ($this->report['navigation']['keyboard_navigation'])
            $navScore += 5;
        if ($this->report['navigation']['button_class_variations'] <= 3)
            $navScore += 5;
        $score += $navScore;

        // Accessibility (15 points)
        $maxScore += 15;
        $accScore = 0;
        if ($this->report['accessibility']['images_without_alt'] === 0)
            $accScore += 5;
        if ($this->report['accessibility']['has_semantic_html'])
            $accScore += 5;
        if ($this->report['accessibility']['has_aria_labels'])
            $accScore += 5;
        $score += $accScore;

        // Summary/Closing (10 points)
        $maxScore += 10;
        if ($this->report['summary_closing']['has_summary'])
            $score += 5;
        if ($this->report['summary_closing']['has_closing'])
            $score += 5;

        $this->report['compliance'] = [
            'score' => $score,
            'max_score' => $maxScore,
            'percentage' => round(($score / max(1, $maxScore)) * 100, 2),
            'issues' => $issues,
            'status' => $score >= ($maxScore * 0.8) ? 'COMPLIANT' : ($score >= ($maxScore * 0.6) ? 'NEEDS_IMPROVEMENT' : 'NON_COMPLIANT')
        ];
    }

    /**
     * Generate detailed report
     */
    public function generateReport($format = 'text')
    {
        if ($format === 'json') {
            return json_encode($this->report, JSON_PRETTY_PRINT);
        }

        $output = "\n";
        $output .= "=" . str_repeat("=", 70) . "\n";
        $output .= "COURSE VALIDATION REPORT: {$this->courseName}\n";
        $output .= "=" . str_repeat("=", 70) . "\n";
        $output .= "Validation Date: {$this->report['validation_date']}\n\n";

        // Slide Count
        $output .= "SLIDE COUNT:\n";
        $output .= "  Total Slides (by ID): {$this->report['slide_count']['total_by_id']}\n";
        if ($this->report['slide_count']['total_by_js']) {
            $output .= "  Total Slides (by JS): {$this->report['slide_count']['total_by_js']}\n";
        }
        $output .= "  Total Slides (by div): {$this->report['slide_count']['total_by_div']}\n";
        $output .= "  Consistency: " . ($this->report['slide_count']['consistency'] ? 'PASS' : 'FAIL') . "\n\n";

        // Core Knowledge
        $output .= "CORE KNOWLEDGE SLIDES:\n";
        $output .= "  Count: {$this->report['core_knowledge']['count']}\n";
        $output .= "  Minimum Required: 20\n";
        $output .= "  Status: " . ($this->report['core_knowledge']['meets_minimum'] ? 'PASS' : 'FAIL') . "\n\n";

        // MCQ
        $output .= "MCQ SLIDES:\n";
        $output .= "  Slide Count: {$this->report['mcq']['slide_count']}\n";
        $output .= "  JS Question Count: {$this->report['mcq']['js_question_count']}\n";
        $output .= "  Minimum Required: 5\n";
        $output .= "  Status: " . ($this->report['mcq']['meets_minimum'] ? 'PASS' : 'FAIL') . "\n";
        foreach ($this->report['mcq']['slides'] as $mcq) {
            $output .= "    Slide {$mcq['number']}: {$mcq['option_count']} options, " .
                (($mcq['has_correct_answer']) ? 'yes' : 'no') . " correct answer, " .
                (($mcq['has_explanation']) ? 'yes' : 'no') . " explanation\n";
        }
        $output .= "\n";

        // Navigation
        $output .= "NAVIGATION:\n";
        $output .= "  Next Buttons: {$this->report['navigation']['next_buttons']}\n";
        $output .= "  Previous Buttons: {$this->report['navigation']['prev_buttons']}\n";
        $output .= "  Keyboard Navigation: " . ($this->report['navigation']['keyboard_navigation'] ? 'yes' : 'no') . "\n";
        $output .= "  Button Class Variations: {$this->report['navigation']['button_class_variations']}\n\n";

        // Accessibility
        $output .= "ACCESSIBILITY:\n";
        $output .= "  Images without Alt Text: {$this->report['accessibility']['images_without_alt']}\n";
        $output .= "  Semantic HTML: " . ($this->report['accessibility']['has_semantic_html'] ? 'yes' : 'no') . "\n";
        $output .= "  ARIA Labels: " . ($this->report['accessibility']['has_aria_labels'] ? 'yes' : 'no') . "\n\n";

        // Multimedia
        $output .= "MULTIMEDIA:\n";
        $output .= "  Images: {$this->report['multimedia']['image_count']}\n";
        $output .= "  Videos: {$this->report['multimedia']['video_count']}\n";
        $output .= "  Audio: {$this->report['multimedia']['audio_count']}\n\n";

        // Summary/Closing
        $output .= "SUMMARY & CLOSING:\n";
        $output .= "  Summary Slides: " . implode(', ', $this->report['summary_closing']['summary_slides'] ?: ['None']) . "\n";
        $output .= "  Closing Slides: " . implode(', ', $this->report['summary_closing']['closing_slides'] ?: ['None']) . "\n\n";

        // Compliance
        $output .= "COMPLIANCE SCORE:\n";
        $output .= "  Score: {$this->report['compliance']['score']}/{$this->report['compliance']['max_score']}\n";
        $output .= "  Percentage: {$this->report['compliance']['percentage']}%\n";
        $output .= "  Status: {$this->report['compliance']['status']}\n";

        if (!empty($this->report['compliance']['issues'])) {
            $output .= "\n  ISSUES:\n";
            foreach ($this->report['compliance']['issues'] as $issue) {
                $output .= "    - $issue\n";
            }
        }

        $output .= "\n" . str_repeat("=", 72) . "\n\n";

        return $output;
    }
}

// Main execution (CLI entry)
if (PHP_SAPI === 'cli' && realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === realpath(__FILE__)) {
    $coursePath = $argv[1] ?? null;

    if (!$coursePath) {
        echo "Usage: php validate_course_structure.php <course_path>\n";
        echo "Example: php validate_course_structure.php ../courses/AbdominalPain\n";
        exit(1);
    }

    if (!is_dir($coursePath)) {
        echo "Error: Course path not found: $coursePath\n";
        exit(1);
    }

    try {
        $validator = new CourseValidator($coursePath);
        $validator->validate();
        echo $validator->generateReport('text');

        // Save JSON report
        $reportDir = __DIR__ . '/../reports/course_validation';
        if (!is_dir($reportDir)) {
            mkdir($reportDir, 0755, true);
        }
        $jsonReport = $validator->generateReport('json');
        file_put_contents($reportDir . '/' . basename($coursePath) . '_' . date('Y-m-d_His') . '.json', $jsonReport);
        echo "\nJSON report saved to: {$reportDir}/" . basename($coursePath) . "_" . date('Y-m-d_His') . ".json\n";
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage() . "\n";
        exit(1);
    }
}
