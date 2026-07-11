<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
// Include-only: must be loaded via subscription control center / API dispatcher.
if (!defined('SUBSCRIPTION_CONTROL_CONTEXT')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    header('X-Robots-Tag: noindex, nofollow');
    exit("403 Forbidden\n");
}

if (!function_exists('ccApiRespond')) {
    function ccApiRespond($payload, $statusCode = 200)
    {
        http_response_code((int) $statusCode);
        echo json_encode($payload);
        exit;
    }
}

if (!function_exists('ccApiSuccess')) {
    function ccApiSuccess(array $data = [], $statusCode = 200)
    {
        ccApiRespond([
            'success' => true,
            'data' => $data
        ], $statusCode);
    }
}

if (!function_exists('ccApiError')) {
    function ccApiError($message, $statusCode = 400, array $extra = [])
    {
        ccApiRespond(array_merge([
            'success' => false,
            'error' => (string) $message
        ], $extra), $statusCode);
    }
}

if (!function_exists('ccApiReadInt')) {
    function ccApiReadInt($name, $default = 0, $min = null, $max = null)
    {
        $raw = $_GET[$name] ?? $default;
        $value = (int) $raw;
        if ($min !== null && $value < (int) $min) {
            $value = (int) $min;
        }
        if ($max !== null && $value > (int) $max) {
            $value = (int) $max;
        }
        return $value;
    }
}

if (!function_exists('ccApiReadString')) {
    function ccApiReadString($name, $default = '', $fromPost = false)
    {
        $source = $fromPost ? $_POST : $_GET;
        $value = isset($source[$name]) ? (string) $source[$name] : (string) $default;
        return trim($value);
    }
}

if (!function_exists('ccApiReadBool')) {
    function ccApiReadBool($name, $default = false, $fromPost = false)
    {
        $source = $fromPost ? $_POST : $_GET;
        if (!array_key_exists($name, $source)) {
            return (bool) $default;
        }
        $raw = strtolower(trim((string) $source[$name]));
        return in_array($raw, ['1', 'true', 'yes', 'on'], true);
    }
}

if (!function_exists('ccApiIdempotencyKey')) {
    function ccApiIdempotencyKey($fromPost = true)
    {
        $header = trim((string) ($_SERVER['HTTP_X_IDEMPOTENCY_KEY'] ?? ''));
        if ($header !== '') {
            return substr($header, 0, 128);
        }
        if ($fromPost && isset($_POST['idempotency_key'])) {
            return substr(trim((string) $_POST['idempotency_key']), 0, 128);
        }
        if (!$fromPost && isset($_GET['idempotency_key'])) {
            return substr(trim((string) $_GET['idempotency_key']), 0, 128);
        }
        return '';
    }
}
