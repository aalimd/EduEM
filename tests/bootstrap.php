<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
declare(strict_types=1);

$root = dirname(__DIR__);

require_once $root . '/includes/php_requirements.php';

$autoload = $root . '/vendor/autoload.php';
if (!is_file($autoload)) {
    fwrite(STDERR, "Run: composer install\n");
    exit(1);
}
require_once $autoload;
