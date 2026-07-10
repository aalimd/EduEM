<?php
/**
 * Search API
 * AJAX endpoint for search functionality
 */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/search_engine.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// Authenticated users only (course catalog is not a public API surface).
requireLogin();

// Get action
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
                'instructor_id' => isset($_GET['instructor_id']) ? (int) $_GET['instructor_id'] : null
            ];
            $limit = isset($_GET['limit']) ? (int) $_GET['limit'] : 20;
            $limit = max(1, min(50, $limit));

            $results = $search->search($query, $filters, $limit);

            echo json_encode([
                'success' => true,
                'results' => $results,
                'count' => count($results),
                'query' => $query
            ]);
            break;

        case 'autocomplete':
            $query = (string) ($_GET['q'] ?? '');
            if (strlen($query) > 100) {
                $query = substr($query, 0, 100);
            }
            $limit = isset($_GET['limit']) ? (int) $_GET['limit'] : 5;
            $limit = max(1, min(20, $limit));

            $suggestions = $search->autocomplete($query, $limit);

            echo json_encode([
                'success' => true,
                'suggestions' => $suggestions
            ]);
            break;

        case 'categories':
            $categories = $search->getCategories();

            echo json_encode([
                'success' => true,
                'categories' => $categories
            ]);
            break;

        case 'stats':
            $stats = $search->getStats();

            echo json_encode([
                'success' => true,
                'stats' => $stats
            ]);
            break;

        default:
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
} catch (Exception $e) {
    error_log("Search API error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'An error occurred while searching'
    ]);
}
