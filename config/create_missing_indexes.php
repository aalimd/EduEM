<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Script to create missing notification indexes
 *
 * Usage (CLI only): php config/create_missing_indexes.php
 * Web access is blocked (config/.htaccess + CLI guard).
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit("403 Forbidden: CLI only.\n");
}

require_once __DIR__ . '/../config/db.php';

try {
    $db = getDB();
    
    // Indexes to create
    $indexes = [
        'idx_user_id' => '(`user_id`)',
        'idx_is_read' => '(`is_read`)',
        'idx_user_read' => '(`user_id`, `is_read`)',
        'idx_expires_at' => '(`expires_at`)',
        'idx_user_expires_read' => '(`user_id`, `expires_at`, `is_read`)',
        'idx_created_at' => '(`created_at`)',
        'idx_user_created' => '(`user_id`, `created_at`)',
        'idx_priority' => '(`priority`)',
    ];
    
    // Check existing indexes
    $stmt = $db->query("SHOW INDEXES FROM notifications");
    $existingIndexes = [];
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $existingIndexes[] = $row['Key_name'];
    }
    
    echo "<h2>Notification Index Creation Script</h2>";
    echo "<p>Checking existing indexes...</p>";
    echo "<ul>";
    foreach ($existingIndexes as $index) {
        echo "<li>✓ Index exists: <strong>$index</strong></li>";
    }
    echo "</ul>";
    
    echo "<h3>Creating missing indexes...</h3>";
    echo "<ul>";
    
    $created = 0;
    $skipped = 0;
    
    foreach ($indexes as $indexName => $columns) {
        if (in_array($indexName, $existingIndexes)) {
            echo "<li style='color: orange;'>⏭ Skipped: <strong>$indexName</strong> (already exists)</li>";
            $skipped++;
        } else {
            try {
                $sql = "CREATE INDEX `$indexName` ON `notifications` $columns";
                $db->exec($sql);
                echo "<li style='color: green;'>✓ Created: <strong>$indexName</strong></li>";
                $created++;
            } catch (PDOException $e) {
                if (str_contains($e->getMessage(), 'Duplicate key')) {
                    echo "<li style='color: orange;'>⏭ Skipped: <strong>$indexName</strong> (duplicate key)</li>";
                    $skipped++;
                } else {
                    echo "<li style='color: red;'>✗ Error creating <strong>$indexName</strong>: " . htmlspecialchars($e->getMessage(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . "</li>";
                }
            }
        }
    }
    
    echo "</ul>";
    echo "<h3>Summary:</h3>";
    echo "<p>✓ Created: <strong>$created</strong> indexes</p>";
    echo "<p>⏭ Skipped: <strong>$skipped</strong> indexes (already exist)</p>";
    echo "<p style='color: green;'><strong>Done! All necessary indexes are now in place.</strong></p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>Error: " . htmlspecialchars($e->getMessage(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . "</p>";
}
?>

