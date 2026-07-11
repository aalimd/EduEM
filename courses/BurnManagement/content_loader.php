<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
declare(strict_types=1);

$sourceHelper = __DIR__ . '/content_source.php';
if (is_file($sourceHelper)) {
    require_once $sourceHelper;
}
