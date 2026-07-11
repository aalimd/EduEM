<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
if (PHP_SAPI !== 'cli' && !defined('CLI_ACCESS')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit("403 Forbidden: This script is CLI-only.
");
}

// Script to clean Duplicate Indexes in SQL File
$inputFile = __DIR__ . '/../edu_platform_local_fixed.sql';
$outputFile = __DIR__ . '/../edu_platform_cleaned.sql';

if (!file_exists($inputFile)) {
    die("Input file not found.\n");
}

$lines = file($inputFile);
$output = [];
$buffer = []; /* For ALTER TABLE block */
$inAlter = false;
$currentTable = '';

function cleanBlock($lines)
{
    // Extract keys
    $keys = [];
    $uniqueCols = [];
    $cleanedLines = [];

    // First pass: Parse generic lines vs Keys
    foreach ($lines as $line) {
        $trim = trim($line);
        // Match: ADD (UNIQUE |FULLTEXT )?KEY `name` (cols)
        // Regex: /ADD\s+(?:UNIQUE\s+|FULLTEXT\s+|SPATIAL\s+)?KEY\s+[`"']?(\w+)[`"']?\s+\(([^)]+)\)/i
        if (preg_match('/ADD\s+(?:PRIMARY\s+)?KEY/', $trim)) {
            // It's a key
            if (preg_match('/ADD\s+(PRIMARY\s+KEY)\s+\(([^)]+)\)/i', $trim, $m)) {
                // Primary key - keep always
                $cleanedLines[] = $line;
                $uniqueCols['PRIMARY'] = true;
            } elseif (preg_match('/ADD\s+(?:(UNIQUE|FULLTEXT|SPATIAL)\s+)?KEY\s+(?:[`"\' ]+)?(\w+)(?:[`"\' ]+)?\s+\(([^)]+)\)/i', $trim, $m)) {
                $type = strtoupper($m[1] ?? 'INDEX');
                $name = $m[2];
                $colsRaw = $m[3];
                // Normalize cols: remove backticks, spaces
                $cols = str_replace(['`', ' '], '', $colsRaw);

                // Key Signature: TYPE:COLS
                $sig = $type . ':' . $cols;

                if (isset($uniqueCols[$sig])) {
                    // Duplicate! Skip
                    echo "Skipping key '$name' in table (Duplicate of $cols)\n";
                } else {
                    $uniqueCols[$sig] = true;
                    $cleanedLines[] = $line;
                }
            } else {
                // Complex line or unmatched? Keep it to be safe
                $cleanedLines[] = $line;
            }
        } else {
            // Not a key line (e.g. constraints?) keep
            $cleanedLines[] = $line;
        }
    }

    // Fix commas
    // Ensure all lines except last have comma at end. Last has semicolon.
    // Wait, the input block might end with ;.
    $count = count($cleanedLines);
    $finalLines = [];
    for ($i = 0; $i < $count; $i++) {
        $line = rtrim($cleanedLines[$i]); // Remove existing comma/semicolon/newline
        $line = rtrim($line, ',');
        $line = rtrim($line, ';');

        if ($i < $count - 1) {
            $finalLines[] = $line . ",\n";
        } else {
            $finalLines[] = $line . ";\n";
        }
    }
    return $finalLines;
}

foreach ($lines as $line) {
    // Detect start of ALTER TABLE
    if (preg_match('/^ALTER TABLE\s+[`"\' ]?(\w+)[`"\' ]?/i', $line, $m)) {
        $inAlter = true;
        $currentTable = $m[1];
        $buffer[] = $line;
        continue;
    }

    if ($inAlter) {
        // Detect End of ALTER TABLE
        if (str_contains(trim($line), ';')) {
            $buffer[] = $line;
            // Process Buffer
            $cleaned = cleanBlock($buffer);
            foreach ($cleaned as $cl) {
                $output[] = $cl;
            }
            // Reset
            $buffer = [];
            $inAlter = false;
        } else {
            $buffer[] = $line;
        }
    } else {
        $output[] = $line;
    }
}

file_put_contents($outputFile, implode('', $output));
echo "Cleaned file saved to $outputFile\n";
?>