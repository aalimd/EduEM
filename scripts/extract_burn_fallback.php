<?php

declare(strict_types=1);

$root = dirname(__DIR__);
$sourcePath = $root . '/install/insert_burn_course.php';
$targetPath = $root . '/courses/BurnManagement/content_fallback.html';

$source = file_get_contents($sourcePath);
if ($source === false) {
    fwrite(STDERR, "Unable to read installer source: {$sourcePath}\n");
    exit(1);
}

$startMarker = "return <<<'HTML'\n";
$endMarker = "\nHTML;";

$start = strpos($source, $startMarker);
if ($start === false) {
    fwrite(STDERR, "Unable to locate Burn fallback start marker.\n");
    exit(1);
}

$start += strlen($startMarker);
$end = strpos($source, $endMarker, $start);
if ($end === false) {
    fwrite(STDERR, "Unable to locate Burn fallback end marker.\n");
    exit(1);
}

$html = substr($source, $start, $end - $start) . PHP_EOL;
if (file_put_contents($targetPath, $html) === false) {
    fwrite(STDERR, "Unable to write Burn fallback HTML: {$targetPath}\n");
    exit(1);
}

fwrite(STDOUT, "Wrote Burn fallback HTML to {$targetPath} (" . strlen($html) . " bytes)\n");
