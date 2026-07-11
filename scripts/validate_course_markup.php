<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
declare(strict_types=1);

if (PHP_SAPI !== 'cli' && !defined('CLI_ACCESS')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit("403 Forbidden: This script is CLI-only.\n");
}


$baseDir = dirname(__DIR__);
$coursesDir = $baseDir . '/courses';

if (!is_dir($coursesDir)) {
    fwrite(STDERR, "Courses directory not found: {$coursesDir}\n");
    exit(1);
}

$issuesFound = false;

foreach (glob($coursesDir . '/*/index.php') as $file) {
    $content = (string) file_get_contents($file);
    $course = basename(dirname($file));
    $issues = [];
    $isExplicitlyUnpublished = str_contains($content, '$publishable = false;');

    preg_match_all('/id="slide(\d+)"/', $content, $slideMatches);
    $slideCounts = array_count_values($slideMatches[1] ?? []);
    $duplicateSlides = array_keys(array_filter($slideCounts, static fn ($count): bool => $count > 1));
    if ($duplicateSlides !== []) {
        $issues[] = 'duplicate slide IDs: ' . implode(', ', $duplicateSlides);
    }

    preg_match_all('/\[(CUSTOMIZE|CONTENT:|Objective \d+|Slide .* Title|Guideline \d+|Resource \d+)[^\]]*\]/i', $content, $placeholderMatches);
    if (!$isExplicitlyUnpublished && !empty($placeholderMatches[0])) {
        $sample = array_slice(array_unique($placeholderMatches[0]), 0, 3);
        $issues[] = 'placeholder content: ' . implode(' | ', $sample);
    }

    if (preg_match('/< \/|<\/ [a-zA-Z]|<strong>[^<]*< \//', $content)) {
        $issues[] = 'malformed threshold/tag markup';
    }

    $rawThresholdHits = [];
    $lines = preg_split('/\R/', $content) ?: [];
    $inScriptBlock = false;
    foreach ($lines as $lineNo => $line) {
        if (str_contains($line, '<script')) {
            $inScriptBlock = true;
        }

        if ($inScriptBlock || str_contains($line, '<?php')) {
            if (str_contains($line, '</script')) {
                $inScriptBlock = false;
            }
            continue;
        }

        $textOnly = preg_replace('/<\/?[A-Za-z][^>]*>/', ' ', $line) ?? $line;
        if (preg_match('/<\s*\d/', $textOnly) && !str_contains($textOnly, '&lt;')) {
            $normalizedLine = preg_replace('/<(?=\s*\d)/', '&lt;', $textOnly) ?? $textOnly;
            $trimmed = trim(preg_replace('/\s+/', ' ', html_entity_decode($normalizedLine, ENT_QUOTES | ENT_HTML5)) ?? '');
            if ($trimmed !== '') {
                $rawThresholdHits[] = ($lineNo + 1) . ': ' . $trimmed;
            }
        }
    }

    if ($rawThresholdHits !== []) {
        $issues[] = 'raw threshold comparisons: ' . implode(' || ', array_slice($rawThresholdHits, 0, 3));
    }

    if ($issues === []) {
        continue;
    }

    $issuesFound = true;
    echo "[{$course}]\n";
    foreach ($issues as $issue) {
        echo " - {$issue}\n";
    }
    echo "\n";
}

if ($issuesFound) {
    exit(1);
}

echo "No markup issues detected.\n";
