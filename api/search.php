<?php
/**
 * Search API
 * AJAX endpoint for search functionality
 */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/search_engine.php';

header('Content-Type: application/json');

// Get action
$action = $_GET['action'] ?? 'search';

$search = new SearchEngine();

try {
    switch ($action) {
        case 'search':
            $query = $_GET['q'] ?? '';
            $filters = [
                'category' => $_GET['category'] ?? null,
                'difficulty' => $_GET['difficulty'] ?? null,
                'instructor_id' => $_GET['instructor_id'] ?? null
            ];
            $limit = isset($_GET['limit']) ? (int) $_GET['limit'] : 20;

            $results = $search->search($query, $filters, $limit);

            echo json_encode([
                'success' => true,
                'results' => $results,
                'count' => count($results),
                'query' => $query
            ]);
            break;

        case 'autocomplete':
            $query = $_GET['q'] ?? '';
            $limit = isset($_GET['limit']) ? (int) $_GET['limit'] : 5;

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
            echo json_encode([
                'success' => false,
                'error' => 'Invalid action'
            ]);
    }
} catch (Exception $e) {
    error_log("Search API error: " . $e->getMessage());
    echo json_encode([
        'success' => false,
        'error' => 'An error occurred while searching'
    ]);
}
