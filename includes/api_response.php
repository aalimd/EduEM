<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */

declare(strict_types=1);

/**
 * API Response Helper — standardized JSON for all API endpoints.
 * Backed by EduBasic\Http\JsonResponse when Composer autoload is present.
 */
class ApiResponse
{
    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    public static function success(string $message, array $data = []): array
    {
        return array_merge([
            'success' => true,
            'message' => $message,
            'timestamp' => gmdate('c'),
        ], $data);
    }

    /**
     * @param array<string, mixed> $details
     * @return array<string, mixed>
     */
    public static function error(string $message, ?string $errorCode = null, array $details = []): array
    {
        $response = [
            'success' => false,
            'message' => $message,
            'timestamp' => gmdate('c'),
        ];

        if ($errorCode !== null && $errorCode !== '') {
            $response['error_code'] = $errorCode;
        }

        if ($details !== []) {
            $response['details'] = $details;
        }

        return $response;
    }

    /**
     * @param array<string, mixed> $response
     */
    public static function json(array $response, int $statusCode = 200): never
    {
        if (class_exists(\EduBasic\Http\JsonResponse::class)) {
            \EduBasic\Http\JsonResponse::send($response, $statusCode, true);
        }

        if (!headers_sent()) {
            http_response_code($statusCode);
            header('Content-Type: application/json; charset=utf-8');
            header('X-Content-Type-Options: nosniff');
            header('Cache-Control: no-store, no-cache, must-revalidate');
        }

        try {
            echo json_encode($response, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
        } catch (JsonException $e) {
            echo '{"success":false,"message":"JSON encoding failed"}';
        }
        exit;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function sendSuccess(string $message, array $data = [], int $statusCode = 200): never
    {
        self::json(self::success($message, $data), $statusCode);
    }

    /**
     * @param array<string, mixed> $details
     */
    public static function sendError(string $message, ?string $errorCode = null, array $details = [], int $statusCode = 400): never
    {
        self::json(self::error($message, $errorCode, $details), $statusCode);
    }

    /**
     * @param array<string, mixed> $errors
     */
    public static function validationError(array $errors, string $message = 'Validation failed'): never
    {
        self::sendError($message, 'VALIDATION_ERROR', ['errors' => $errors], 422);
    }

    public static function unauthorized(string $message = 'Authentication required'): never
    {
        self::sendError($message, 'UNAUTHORIZED', [], 401);
    }

    public static function forbidden(string $message = 'Access denied'): never
    {
        self::sendError($message, 'FORBIDDEN', [], 403);
    }

    public static function notFound(string $message = 'Resource not found'): never
    {
        self::sendError($message, 'NOT_FOUND', [], 404);
    }

    public static function methodNotAllowed(string $message = 'Method not allowed'): never
    {
        self::sendError($message, 'METHOD_NOT_ALLOWED', [], 405);
    }
}
