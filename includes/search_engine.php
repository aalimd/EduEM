<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Search Engine
 * Full-text search with filters for courses
 */

class SearchEngine
{
    private $db;
    private $coursesActiveWhere = '1=1';
    private $coursesActiveWhereAlias = '1=1';
    private $coursesDifficultySelect = "'All Levels' AS difficulty_level";
    private $coursesDifficultyColumnAlias = '';
    private $coursesDifficultyColumn = '';
    private $coursesThumbnailSelect = 'NULL AS thumbnail';

    public function __construct()
    {
        require_once __DIR__ . '/../config/db.php';
        $this->db = getDB();

        if (!$this->db) {
            return;
        }

        $hasIsActive = $this->tableHasColumn('courses', 'is_active');
        $hasStatus = $this->tableHasColumn('courses', 'status');
        if ($hasIsActive) {
            $this->coursesActiveWhere = 'is_active = 1';
            $this->coursesActiveWhereAlias = 'c.is_active = 1';
        } elseif ($hasStatus) {
            $this->coursesActiveWhere = "status = 'active'";
            $this->coursesActiveWhereAlias = "c.status = 'active'";
        }

        $hasDifficultyLevel = $this->tableHasColumn('courses', 'difficulty_level');
        $hasLevel = $this->tableHasColumn('courses', 'level');
        if ($hasDifficultyLevel) {
            $this->coursesDifficultySelect = 'c.difficulty_level AS difficulty_level';
            $this->coursesDifficultyColumnAlias = 'c.difficulty_level';
            $this->coursesDifficultyColumn = 'difficulty_level';
        } elseif ($hasLevel) {
            $this->coursesDifficultySelect = "CONCAT(UCASE(LEFT(c.level, 1)), SUBSTRING(c.level, 2)) AS difficulty_level";
            $this->coursesDifficultyColumnAlias = 'c.level';
            $this->coursesDifficultyColumn = 'level';
        }

        $hasThumbnail = $this->tableHasColumn('courses', 'thumbnail');
        if ($hasThumbnail) {
            $this->coursesThumbnailSelect = 'c.thumbnail';
        }
    }

    private function tableHasColumn($table, $column)
    {
        try {
            $stmt = $this->db->prepare("SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND COLUMN_NAME = ?");
            $stmt->execute([$table, $column]);
            return $stmt->fetch(PDO::FETCH_ASSOC) !== false;
        } catch (Exception $e) {
            return false;
        }
    }

    private function normalizeDifficultyFilter($difficulty)
    {
        $difficulty = trim((string) $difficulty);
        if ($difficulty === '') {
            return '';
        }

        if ($this->coursesDifficultyColumn === 'level') {
            $difficulty = strtolower($difficulty);
            $allowed = ['beginner', 'intermediate', 'advanced'];
            if (!in_array($difficulty, $allowed, true)) {
                return '';
            }
        }

        return $difficulty;
    }

    /**
     * Search courses with filters
     */
    public function search($query, $filters = [], $limit = 20)
    {
        if (!$this->db) {
            return [];
        }

        $query = trim($query);

        // If no query, return recent courses
        if (empty($query)) {
            return $this->getRecentCourses($filters, $limit);
        }

        // Build SQL query
        $sql = "SELECT 
                    c.id,
                    c.title,
                    c.description,
                    c.category,
                    {$this->coursesDifficultySelect},
                    {$this->coursesThumbnailSelect},
                    c.created_at,
                    u.first_name,
                    u.last_name,
                    COUNT(DISTINCT e.id) as enrollment_count
                FROM courses c
                LEFT JOIN users u ON c.instructor_id = u.id
                LEFT JOIN enrollments e ON c.id = e.course_id
                WHERE {$this->coursesActiveWhereAlias}
                AND (
                    c.title LIKE ? OR
                    c.description LIKE ? OR
                    c.category LIKE ?
                )";

        $params = ["%$query%", "%$query%", "%$query%"];

        // Add filters
        if (!empty($filters['category'])) {
            if (is_numeric($filters['category'])) {
                $sql .= " AND c.category_id = ?";
                $params[] = (int) $filters['category'];
            } else {
                $sql .= " AND c.category = ?";
                $params[] = $filters['category'];
            }
        }

        if (!empty($filters['difficulty']) && $this->coursesDifficultyColumnAlias !== '') {
            $difficulty = $this->normalizeDifficultyFilter($filters['difficulty']);
            if ($difficulty !== '') {
                $sql .= " AND {$this->coursesDifficultyColumnAlias} = ?";
                $params[] = $difficulty;
            }
        }

        if (!empty($filters['instructor_id'])) {
            $sql .= " AND c.instructor_id = ?";
            $params[] = $filters['instructor_id'];
        }

        $sql .= " GROUP BY c.id
                  ORDER BY 
                    CASE 
                        WHEN c.title LIKE ? THEN 1
                        WHEN c.description LIKE ? THEN 2
                        ELSE 3
                    END,
                    c.created_at DESC
                  LIMIT ?";

        $params[] = "%$query%";
        $params[] = "%$query%";
        $params[] = $limit;

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Search error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get recent courses (when no search query)
     */
    private function getRecentCourses($filters = [], $limit = 20)
    {
        if (!$this->db) {
            return [];
        }

        $sql = "SELECT 
                    c.id,
                    c.title,
                    c.description,
                    c.category,
                    {$this->coursesDifficultySelect},
                    {$this->coursesThumbnailSelect},
                    c.created_at,
                    u.first_name,
                    u.last_name,
                    COUNT(DISTINCT e.id) as enrollment_count
                FROM courses c
                LEFT JOIN users u ON c.instructor_id = u.id
                LEFT JOIN enrollments e ON c.id = e.course_id
                WHERE {$this->coursesActiveWhereAlias}";

        $params = [];

        // Add filters
        if (!empty($filters['category'])) {
            if (is_numeric($filters['category'])) {
                $sql .= " AND c.category_id = ?";
                $params[] = (int) $filters['category'];
            } else {
                $sql .= " AND c.category = ?";
                $params[] = $filters['category'];
            }
        }

        if (!empty($filters['difficulty']) && $this->coursesDifficultyColumnAlias !== '') {
            $difficulty = $this->normalizeDifficultyFilter($filters['difficulty']);
            if ($difficulty !== '') {
                $sql .= " AND {$this->coursesDifficultyColumnAlias} = ?";
                $params[] = $difficulty;
            }
        }

        $sql .= " GROUP BY c.id
                  ORDER BY c.created_at DESC
                  LIMIT ?";

        $params[] = $limit;

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Recent courses error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Autocomplete suggestions
     */
    public function autocomplete($query, $limit = 5)
    {
        if (!$this->db) {
            return [];
        }

        $query = trim($query);

        if (strlen($query) < 2) {
            return [];
        }

        $sql = "SELECT DISTINCT title 
                FROM courses 
                WHERE {$this->coursesActiveWhere}
                AND title LIKE ? 
                ORDER BY title
                LIMIT ?";

        try {
            $stmt = $this->db->prepare($sql);
            $stmt->execute(["%$query%", $limit]);
            return $stmt->fetchAll(PDO::FETCH_COLUMN);
        } catch (PDOException $e) {
            error_log("Autocomplete error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get available categories
     */
    public function getCategories()
    {
        if (!$this->db) {
            return [];
        }

        $sql = "SELECT DISTINCT cat.id, cat.name
                FROM categories cat
                INNER JOIN courses c ON c.category_id = cat.id
                WHERE {$this->coursesActiveWhereAlias}
                AND cat.is_active = 1
                ORDER BY cat.display_order ASC, cat.name ASC";

        try {
            $stmt = $this->db->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Categories error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get difficulty levels
     */
    public function getDifficultyLevels()
    {
        return ['Beginner', 'Intermediate', 'Advanced'];
    }

    /**
     * Get search statistics
     */
    public function getStats()
    {
        if (!$this->db) {
            return [];
        }

        try {
            $stats = [];

            // Total courses
            $stmt = $this->db->query("SELECT COUNT(*) FROM courses WHERE {$this->coursesActiveWhere}");
            $stats['total_courses'] = $stmt->fetchColumn();

            // Categories count
            $stmt = $this->db->query("SELECT COUNT(DISTINCT category) FROM courses WHERE {$this->coursesActiveWhere}");
            $stats['total_categories'] = $stmt->fetchColumn();

            // Instructors count
            $stmt = $this->db->query("SELECT COUNT(DISTINCT instructor_id) FROM courses WHERE {$this->coursesActiveWhere}");
            $stats['total_instructors'] = $stmt->fetchColumn();

            return $stats;
        } catch (PDOException $e) {
            error_log("Stats error: " . $e->getMessage());
            return [];
        }
    }
}
