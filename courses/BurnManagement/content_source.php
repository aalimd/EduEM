<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
declare(strict_types=1);

if (!function_exists('getBurnManagementCourseHtml')) {
    function getBurnManagementCourseHtml(): string
    {
        $sourceFile = __DIR__ . '/content_fallback.html';
        if (!is_file($sourceFile)) {
            return '';
        }

        $html = file_get_contents($sourceFile);
        if ($html === false || trim($html) === '') {
            return '';
        }

        return $html;
    }
}

if (!function_exists('loadBurnManagementFallbackHtml')) {
    function loadBurnManagementFallbackHtml(): string
    {
        return getBurnManagementCourseHtml();
    }
}
