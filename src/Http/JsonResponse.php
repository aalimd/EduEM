<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
declare(strict_types=1);

namespace EduBasic\Http;

/**
 * Small JSON response helper for API endpoints (PHP 8.4+).
 */
final class JsonResponse
{
    /**
     * @param array<string, mixed> $payload
     */
    public static function send(array $payload, int $status = 200, bool $exit = true): void
    {
        if (!headers_sent()) {
            http_response_code($status);
            header('Content-Type: application/json; charset=utf-8');
            header('X-Content-Type-Options: nosniff');
            header('Cache-Control: no-store, no-cache, must-revalidate');
        }

        try {
            $json = json_encode(
                $payload,
                JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE | JSON_THROW_ON_ERROR
            );
        } catch (\JsonException $e) {
            // Fall back to a minimal, always-encodable error payload.
            error_log('JsonResponse::send encoding failed: ' . $e->getMessage());
            $json = json_encode(
                ['success' => false, 'message' => 'JSON encoding failed', 'timestamp' => gmdate('c')],
                JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
            );
        }
        echo $json;

        if ($exit) {
            exit;
        }
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function ok(array $data = [], string $message = 'OK', int $status = 200): void
    {
        self::send([
            'success' => true,
            'message' => $message,
            'data' => $data,
            'timestamp' => gmdate('c'),
        ], $status);
    }

    /**
     * @param array<string, mixed> $extra
     */
    public static function error(string $message, int $status = 400, array $extra = []): void
    {
        self::send(array_merge([
            'success' => false,
            'message' => $message,
            'timestamp' => gmdate('c'),
        ], $extra), $status);
    }
}
