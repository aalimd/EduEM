<?php
/**
 * Search Engine
 * Full-text search with filters for courses
 */

class SearchEngine
{
    private $db;

    public function __construct()
    {
        require_once __DIR__ . '/db.php';
        $this->db = getDB();
    }

    /**
     * Search courses with filters
     */
    public function search($query, $filters = [], $limit = 20)
    {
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
                    c.difficulty_level,
                    c.thumbnail,
                    c.created_at,
                    u.first_name,
                    u.last_name,
                    u.email as instructor_email,
                    COUNT(DISTINCT e.id) as enrollment_count
                FROM courses c
                LEFT JOIN users u ON c.instructor_id = u.id
                LEFT JOIN enrollments e ON c.id = e.course_id
                WHERE c.status = 'active'
                AND (
                    c.title LIKE ? OR
                    c.description LIKE ? OR
                    c.category LIKE ?
                )";

        $params = ["%$query%", "%$query%", "%$query%"];

        // Add filters
        if (!empty($filters['category'])) {
            $sql .= " AND c.category = ?";
            $params[] = $filters['category'];
        }

        if (!empty($filters['difficulty'])) {
            $sql .= " AND c.difficulty_level = ?";
            $params[] = $filters['difficulty'];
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
        $sql = "SELECT 
                    c.id,
                    c.title,
                    c.description,
                    c.category,
                    c.difficulty_level,
                    c.thumbnail,
                    c.created_at,
                    u.first_name,
                    u.last_name,
                    u.email as instructor_email,
                    COUNT(DISTINCT e.id) as enrollment_count
                FROM courses c
                LEFT JOIN users u ON c.instructor_id = u.id
                LEFT JOIN enrollments e ON c.id = e.course_id
                WHERE c.status = 'active'";

        $params = [];

        // Add filters
        if (!empty($filters['category'])) {
            $sql .= " AND c.category = ?";
            $params[] = $filters['category'];
        }

        if (!empty($filters['difficulty'])) {
            $sql .= " AND c.difficulty_level = ?";
            $params[] = $filters['difficulty'];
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
        $query = trim($query);

        if (strlen($query) < 2) {
            return [];
        }

        $sql = "SELECT DISTINCT title 
                FROM courses 
                WHERE status = 'active'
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
        $sql = "SELECT DISTINCT category 
                FROM courses 
                WHERE status = 'active'
                AND category IS NOT NULL
                AND category != ''
                ORDER BY category";

        try {
            $stmt = $this->db->query($sql);
            return $stmt->fetchAll(PDO::FETCH_COLUMN);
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
        try {
            $stats = [];

            // Total courses
            $stmt = $this->db->query("SELECT COUNT(*) FROM courses WHERE status = 'active'");
            $stats['total_courses'] = $stmt->fetchColumn();

            // Categories count
            $stmt = $this->db->query("SELECT COUNT(DISTINCT category) FROM courses WHERE status = 'active'");
            $stats['total_categories'] = $stmt->fetchColumn();

            // Instructors count
            $stmt = $this->db->query("SELECT COUNT(DISTINCT instructor_id) FROM courses WHERE status = 'active'");
            $stats['total_instructors'] = $stmt->fetchColumn();

            return $stats;
        } catch (PDOException $e) {
            error_log("Stats error: " . $e->getMessage());
            return [];
        }
    }
}
