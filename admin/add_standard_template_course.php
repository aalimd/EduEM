<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
require_once '../config/env.php';
require_once '../includes/session_manager.php';
SessionManager::initialize();
require_once '../includes/auth.php';
require_once '../includes/csrf.php';
checkRole('admin');

$pageTitle = 'Register Standard Template Course';
$message = '';
$error = '';

try {
    $db = getDB();
    if (!$db) {
        throw new Exception('Database connection unavailable.');
    }

    // Check if course already exists
    $stmt = $db->prepare("SELECT id, title FROM courses WHERE directory_name = ?");
    $stmt->execute(['StandardTemplate']);
    $existing = $stmt->fetch(PDO::FETCH_ASSOC);
    $categoryStmt = $db->query("SELECT id, name FROM categories WHERE is_active = 1 AND name = 'Templates' ORDER BY display_order ASC, name ASC LIMIT 1");
    $category = $categoryStmt ? $categoryStmt->fetch(PDO::FETCH_ASSOC) : null;
    if (!$category) {
        $fallbackCategoryStmt = $db->query("SELECT id, name FROM categories WHERE is_active = 1 ORDER BY display_order ASC, name ASC LIMIT 1");
        $category = $fallbackCategoryStmt ? $fallbackCategoryStmt->fetch(PDO::FETCH_ASSOC) : null;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'create') {
        // Validate CSRF token to prevent forged submissions
        if (!isset($_POST['csrf_token']) || !validateCSRFToken($_POST['csrf_token'])) {
            throw new Exception('Security check failed. Please reload the page and try again.');
        }

        if ($existing) {
            $message = "Template record already exists (ID {$existing['id']}, {$existing['title']}). It should remain inactive and hidden from student listings.";
        } else {
            if (!$category || !isset($category['id'])) {
                throw new Exception('No active category found. Please create a category first.');
            }
            $insert = $db->prepare("
                INSERT INTO courses (
                    title, description, directory_name, category, category_id,
                    instructor_id, level, duration_hours, subscription_level,
                    is_active, created_at, updated_at
                ) VALUES (
                    ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW()
                )
            ");
            $insert->execute([
                'Standard Lesson Template (Internal)',
                'Internal standardized lesson template for future course authors. Not for student publication.',
                'StandardTemplate',
                $category['name'],
                (int) $category['id'],
                $_SESSION['user_id'] ?? 1,
                'beginner',
                1,
                'all',
                0
            ]);
            $newId = $db->lastInsertId();
            $message = "Internal template record created successfully (ID {$newId}) as inactive.";
        }
    }
} catch (Exception $e) {
    $error = ($e instanceof PDOException)
        ? 'Database operation failed. Please try again.'
        : $e->getMessage();
    error_log("add_standard_template_course error: " . $e->getMessage());
}

require_once '../includes/header.php';
?>

<div class="bg-white shadow rounded-lg p-6 max-w-3xl mx-auto">
    <h1 class="text-2xl font-bold text-gray-900 mb-2">Register Standard Template Course</h1>
    <p class="text-gray-600 mb-4">This registers the folder <code>courses/StandardTemplate</code> as an internal inactive template record. It should not appear in student-facing course listings.</p>

    <?php if ($message): ?>
        <div class="mb-4 p-4 rounded bg-green-50 text-green-700 border border-green-200"><?php echo htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="mb-4 p-4 rounded bg-red-50 text-red-700 border border-red-200"><?php echo htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></div>
    <?php endif; ?>

    <form method="POST" class="space-y-3">
        <input type="hidden" name="action" value="create">
        <?php echo csrfTokenField(); ?>
        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
            Create/Register Course
        </button>
    </form>

    <div class="mt-4 text-sm text-gray-600">
        <p>If the course already exists, this will show a confirmation message.</p>
        <p>Category: Templates, Level: beginner, Duration: 1 hour, Active: no.</p>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
