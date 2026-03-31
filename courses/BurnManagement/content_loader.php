<?php

declare(strict_types=1);

if (!function_exists('loadBurnManagementFallbackHtml')) {
    function loadBurnManagementFallbackHtml(): string
    {
        $localFallback = __DIR__ . '/content_fallback.html';
        if (is_file($localFallback)) {
            $html = (string) file_get_contents($localFallback);
            if (trim($html) !== '') {
                return $html;
            }
        }

        $seedHelper = __DIR__ . '/../../install/insert_burn_course.php';
        if (!is_file($seedHelper)) {
            return '';
        }

        require_once $seedHelper;

        if (!function_exists('getBurnManagementCourseHtml')) {
            return '';
        }

        return (string) getBurnManagementCourseHtml();
    }
}
