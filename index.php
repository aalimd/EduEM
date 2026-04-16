<?php
/**
 * Dynamic landing page renderer.
 * Keeps the landing design in index.html, but injects the current admin-controlled brand.
 */

require_once __DIR__ . '/includes/system_settings.php';

$landingTemplatePath = __DIR__ . '/index.html';
if (!is_file($landingTemplatePath)) {
    http_response_code(500);
    echo 'Landing page template not found.';
    exit;
}

$template = file_get_contents($landingTemplatePath);
if ($template === false) {
    http_response_code(500);
    echo 'Unable to load landing page template.';
    exit;
}

$appName = htmlspecialchars(getAppBrandName(), ENT_QUOTES, 'UTF-8');
$learningName = htmlspecialchars(getAppLearningName(), ENT_QUOTES, 'UTF-8');

header('Content-Type: text/html; charset=UTF-8');
echo str_replace(
    ['EM Edu Platform', 'EM Edu Learning'],
    [$appName, $learningName],
    $template
);
