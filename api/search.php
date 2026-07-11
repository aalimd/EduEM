<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Search API
 * AJAX endpoint for search functionality
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/api_response.php';
require_once __DIR__ . '/../includes/search_engine.php';

header('X-Content-Type-Options: nosniff');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    ApiResponse::methodNotAllowed();
}

// Authenticated users only (course catalog is not a public API surface).
requireLogin();

$action = (string) ($_GET['action'] ?? 'search');
$allowedActions = ['search', 'autocomplete', 'categories', 'stats'];
if (!in_array($action, $allowedActions, true)) {
    $action = 'search';
}

$search = new SearchEngine();

try {
    switch ($action) {
        case 'search':
            $query = (string) ($_GET['q'] ?? '');
            if (strlen($query) > 200) {
                $query = substr($query, 0, 200);
            }
            $category = isset($_GET['category']) ? trim((string) $_GET['category']) : '';
            if (strlen($category) > 100) {
                $category = substr($category, 0, 100);
            }
            $filters = [
                'category' => $category !== '' ? $category : null,
                'difficulty' => $_GET['difficulty'] ?? null,
                'instructor_id' => isset($_GET['instructor_id']) ? (int) $_GET['instructor_id'] : null,
            ];
            $limit = isset($_GET['limit']) ? (int) $_GET['limit'] : 20;
            $limit = max(1, min(50, $limit));

            $results = $search->search($query, $filters, $limit);

            ApiResponse::sendSuccess('OK', [
                'results' => $results,
                'count' => count($results),
                'query' => $query,
            ]);

        case 'autocomplete':
            $query = (string) ($_GET['q'] ?? '');
            if (strlen($query) > 100) {
                $query = substr($query, 0, 100);
            }
            $limit = isset($_GET['limit']) ? (int) $_GET['limit'] : 5;
            $limit = max(1, min(20, $limit));

            $suggestions = $search->autocomplete($query, $limit);

            ApiResponse::sendSuccess('OK', [
                'suggestions' => $suggestions,
            ]);

        case 'categories':
            $categories = $search->getCategories();
            ApiResponse::sendSuccess('OK', [
                'categories' => $categories,
            ]);

        case 'stats':
            $stats = $search->getStats();
            ApiResponse::sendSuccess('OK', [
                'stats' => $stats,
            ]);

        default:
            ApiResponse::sendError('Invalid action', 'INVALID_ACTION', [], 400);
    }
} catch (Throwable $e) {
    error_log('Search API error: ' . $e->getMessage());
    ApiResponse::sendError('An error occurred while searching', 'SEARCH_ERROR', [], 500);
}
