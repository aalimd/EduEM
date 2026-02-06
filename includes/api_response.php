<?php
/**
 * API Response Helper
 * Provides standardized response format for all API endpoints
 */

class ApiResponse
{
    /**
     * Create a success response
     * 
     * @param string $message Success message
     * @param array $data Additional data to include
     * @return array Response array
     */
    public static function success($message, $data = [])
    {
        return array_merge([
            'success' => true,
            'message' => $message
        ], $data);
    }

    /**
     * Create an error response
     * 
     * @param string $message Error message
     * @param string|null $errorCode Error code for programmatic handling
     * @param array $details Additional error details
     * @return array Response array
     */
    public static function error($message, $errorCode = null, $details = [])
    {
        $response = [
            'success' => false,
            'message' => $message
        ];

        if ($errorCode) {
            $response['error_code'] = $errorCode;
        }

        if (!empty($details)) {
            $response['details'] = $details;
        }

        return $response;
    }

    /**
     * Send JSON response and exit
     * 
     * @param array $response Response data
     * @param int $statusCode HTTP status code
     */
    public static function json($response, $statusCode = 200)
    {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($response);
        exit;
    }

    /**
     * Send success response as JSON and exit
     * 
     * @param string $message Success message
     * @param array $data Additional data
     * @param int $statusCode HTTP status code
     */
    public static function sendSuccess($message, $data = [], $statusCode = 200)
    {
        self::json(self::success($message, $data), $statusCode);
    }

    /**
     * Send error response as JSON and exit
     * 
     * @param string $message Error message
     * @param string|null $errorCode Error code
     * @param array $details Additional details
     * @param int $statusCode HTTP status code
     */
    public static function sendError($message, $errorCode = null, $details = [], $statusCode = 400)
    {
        self::json(self::error($message, $errorCode, $details), $statusCode);
    }

    /**
     * Send validation error response
     * 
     * @param array $errors Validation errors
     * @param string $message Main error message
     */
    public static function validationError($errors, $message = 'Validation failed')
    {
        self::sendError($message, 'VALIDATION_ERROR', ['errors' => $errors], 422);
    }

    /**
     * Send unauthorized response
     * 
     * @param string $message Error message
     */
    public static function unauthorized($message = 'Authentication required')
    {
        self::sendError($message, 'UNAUTHORIZED', [], 401);
    }

    /**
     * Send forbidden response
     * 
     * @param string $message Error message
     */
    public static function forbidden($message = 'Access denied')
    {
        self::sendError($message, 'FORBIDDEN', [], 403);
    }

    /**
     * Send not found response
     * 
     * @param string $message Error message
     */
    public static function notFound($message = 'Resource not found')
    {
        self::sendError($message, 'NOT_FOUND', [], 404);
    }
}
