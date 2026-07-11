<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
require_once '../includes/auth.php';
checkRole('admin');

$pageTitle = 'Assignments';
require_once '../includes/header.php';

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCSRFToken();
    if (isset($_POST['action'])) {
        try {
            $db = getDB();
            
            switch ($_POST['action']) {
                case 'assign_mentor':
                    $student_id = (int)$_POST['student_id'];
                    $mentor_id = (int)$_POST['mentor_id'];
                    
                    // Validate that both users exist and have correct roles
                    $stmt = $db->prepare("SELECT id FROM users WHERE id = ? AND role = 'student'");
                    $stmt->execute([$student_id]);
                    $student = $stmt->fetch();
                    
                    $stmt = $db->prepare("SELECT id FROM users WHERE id = ? AND role = 'mentor'");
                    $stmt->execute([$mentor_id]);
                    $mentor = $stmt->fetch();
                    
                    if ($student && $mentor) {
                        // Check if assignment already exists
                        $stmt = $db->prepare("SELECT id FROM mentor_assignments WHERE student_id = ? AND mentor_id = ?");
                        $stmt->execute([$student_id, $mentor_id]);
                        $existing = $stmt->fetch();
                        
                        if (!$existing) {
                            // Insert new assignment
                            $stmt = $db->prepare("INSERT INTO mentor_assignments (student_id, mentor_id) VALUES (?, ?)");
                            $stmt->execute([$student_id, $mentor_id]);
                            
                            $success = "Mentor assigned successfully.";
                        } else {
                            $error = "This assignment already exists.";
                        }
                    } else {
                        $error = "Invalid student or mentor selected.";
                    }
                    break;
                    
                case 'remove_assignment':
                    $assignment_id = (int)$_POST['assignment_id'];
                    $stmt = $db->prepare("DELETE FROM mentor_assignments WHERE id = ?");
                    $stmt->execute([$assignment_id]);
                    $success = "Assignment removed successfully.";
                    break;
            }
        } catch (PDOException $e) {
            $error = "Error processing request.";
        }
    }
}

// Get all students and mentors
try {
    $db = getDB();
    
    // Get students
    $stmt = $db->prepare("SELECT id, first_name, last_name FROM users WHERE role = 'student' AND is_active = 1 ORDER BY first_name, last_name");
    $stmt->execute();
    $students = $stmt->fetchAll();
    
    // Get mentors
    $stmt = $db->prepare("SELECT id, first_name, last_name FROM users WHERE role = 'mentor' AND is_active = 1 ORDER BY first_name, last_name");
    $stmt->execute();
    $mentors = $stmt->fetchAll();
    
    // Get current assignments
    $stmt = $db->prepare("SELECT ma.id as assignment_id, s.first_name as student_first, s.last_name as student_last, m.first_name as mentor_first, m.last_name as mentor_last FROM mentor_assignments ma JOIN users s ON ma.student_id = s.id JOIN users m ON ma.mentor_id = m.id ORDER BY s.first_name, s.last_name");
    $stmt->execute();
    $assignments = $stmt->fetchAll();
    
} catch (PDOException $e) {
    $error = "Error loading data.";
}
?>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-medium text-gray-900">Assign Mentor to Student</h2>
        </div>
        
        <?php if (isset($success)): ?>
            <div class="bg-green-50 p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-check-circle text-green-400"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-green-800">
                            <?php echo htmlspecialchars($success, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                        </p>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        
        <?php if (isset($error)): ?>
            <div class="bg-red-50 p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-circle text-red-400"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-red-800">
                            <?php echo htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                        </p>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        
        <form method="POST" class="p-6">
            <?php echo csrfTokenField(); ?>
            <input type="hidden" name="action" value="assign_mentor">
            <div class="space-y-4">
                <div>
                    <label for="student_id" class="block text-sm font-medium text-gray-700">Student</label>
                    <select id="student_id" name="student_id" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select a student</option>
                        <?php foreach ($students as $student): ?>
                            <option value="<?php echo $student['id']; ?>">
                                <?php echo htmlspecialchars($student['first_name'] . ' ' . $student['last_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label for="mentor_id" class="block text-sm font-medium text-gray-700">Mentor</label>
                    <select id="mentor_id" name="mentor_id" required class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500">
                        <option value="">Select a mentor</option>
                        <?php foreach ($mentors as $mentor): ?>
                            <option value="<?php echo $mentor['id']; ?>">
                                <?php echo htmlspecialchars($mentor['first_name'] . ' ' . $mentor['last_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="mt-6">
                <button type="submit" class="w-full inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none">
                    Assign Mentor
                </button>
            </div>
        </form>
    </div>
    
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h2 class="text-lg font-medium text-gray-900">Current Assignments</h2>
        </div>
        <div class="divide-y divide-gray-200">
            <?php if (empty($assignments)): ?>
                <div class="px-6 py-4 text-center text-gray-500">
                    No assignments found.
                </div>
            <?php else: ?>
                <?php foreach ($assignments as $assignment): ?>
                    <div class="px-6 py-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <h3 class="text-sm font-medium text-gray-900">
                                    <?php echo htmlspecialchars($assignment['student_first'] . ' ' . $assignment['student_last'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                </h3>
                                <p class="text-sm text-gray-500">
                                    Mentor: <?php echo htmlspecialchars($assignment['mentor_first'] . ' ' . $assignment['mentor_last'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                </p>
                            </div>
                            <form method="POST" onsubmit="return confirm('Are you sure you want to remove this assignment?');">
                                <?php echo csrfTokenField(); ?>
                                <input type="hidden" name="assignment_id" value="<?php echo $assignment['assignment_id']; ?>">
                                <input type="hidden" name="action" value="remove_assignment">
                                <button type="submit" class="text-sm text-red-600 hover:text-red-900">
                                    Remove
                                </button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php
require_once '../includes/footer.php';
?>
