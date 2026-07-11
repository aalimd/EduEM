<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
require_once '../includes/auth.php';
checkRole('admin');

$course_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (!$course_id) {
    die('Course ID not provided');
}

$db = getDB();

// Get course details
$stmt = $db->prepare("
    SELECT c.*, u.first_name, u.last_name, u.username,
           COUNT(DISTINCT e.id) as enrollment_count,
           COUNT(DISTINCT CASE WHEN e.completion_status = 'completed' THEN e.id END) as completion_count
    FROM courses c
    LEFT JOIN users u ON c.instructor_id = u.id
    LEFT JOIN enrollments e ON c.id = e.course_id
    WHERE c.id = ?
    GROUP BY c.id
");
$stmt->execute([$course_id]);
$course = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$course) {
    die('Course not found');
}

$pageTitle = 'Preview: ' . htmlspecialchars($course['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
require_once '../includes/header.php';
?>

<div class="max-w-6xl mx-auto px-4 py-8">
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">Course Preview</h1>
                <p class="text-gray-600 mt-2">Viewing course as it appears to students</p>
            </div>
            <div class="flex gap-3">
                <a href="courses.php" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg font-medium">
                    <i class="fas fa-arrow-left mr-2"></i>Back to Courses
                </a>
                <a href="../instructor/course_edit.php?id=<?php echo $course['id']; ?>" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-medium">
                    <i class="fas fa-edit mr-2"></i>Edit Course
                </a>
            </div>
        </div>
    </div>

    <!-- Course Header -->
    <div class="bg-white rounded-lg shadow-lg overflow-hidden mb-8">
        <div class="relative">
            <!-- Course Banner Placeholder -->
            <div class="h-64 bg-gradient-to-r from-blue-600 to-purple-600 flex items-center justify-center">
                <div class="text-center text-white">
                    <i class="fas fa-book text-6xl mb-4 opacity-50"></i>
                    <h2 class="text-3xl font-bold"><?php echo htmlspecialchars($course['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></h2>
                </div>
            </div>
        </div>

        <div class="p-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Course Info -->
                <div class="lg:col-span-2">
                    <div class="mb-6">
                        <h3 class="text-xl font-semibold text-gray-800 mb-3">About This Course</h3>
                        <p class="text-gray-600 leading-relaxed">
                            <?php echo nl2br(htmlspecialchars($course['description'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')); ?>
                        </p>
                    </div>

                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-blue-600"><?php echo number_format($course['enrollment_count']); ?></div>
                            <div class="text-sm text-gray-500">Students</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-green-600"><?php echo number_format($course['completion_count']); ?></div>
                            <div class="text-sm text-gray-500">Completed</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-purple-600"><?php echo $course['level']; ?></div>
                            <div class="text-sm text-gray-500">Level</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-orange-600"><?php echo $course['duration_hours']; ?>h</div>
                            <div class="text-sm text-gray-500">Duration</div>
                        </div>
                    </div>
                </div>

                <!-- Enrollment Card -->
                <div class="lg:col-span-1">
                    <div class="bg-gray-50 rounded-lg p-6 sticky top-6">
                        <div class="text-center mb-6">
                            <div class="text-sm text-gray-500 mb-2">Course Status</div>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium <?php echo $course['is_active'] ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                                <i class="fas fa-<?php echo $course['is_active'] ? 'check-circle' : 'ban'; ?> mr-1"></i>
                                <?php echo $course['is_active'] ? 'Active' : 'Inactive'; ?>
                            </span>
                        </div>

                        <div class="space-y-4">
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">Category:</span>
                                <span class="text-sm font-medium"><?php echo htmlspecialchars($course['category'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></span>
                            </div>

                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">Instructor:</span>
                                <span class="text-sm font-medium">
                                    <?php if ($course['first_name']): ?>
                                        <?php echo htmlspecialchars($course['first_name'] . ' ' . $course['last_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                    <?php else: ?>
                                        Not assigned
                                    <?php endif; ?>
                                </span>
                            </div>

                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">Created:</span>
                                <span class="text-sm font-medium"><?php echo date('M j, Y', strtotime($course['created_at'])); ?></span>
                            </div>
                        </div>

                        <div class="mt-6 pt-6 border-t border-gray-200">
                            <div class="text-center text-gray-500">
                                <i class="fas fa-eye text-2xl mb-2"></i>
                                <div class="text-sm">Preview Mode</div>
                                <div class="text-xs">This is how students see the course</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Course Content Preview -->
    <div class="bg-white rounded-lg shadow-lg p-8">
        <h3 class="text-xl font-semibold text-gray-800 mb-6">Course Content Preview</h3>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Sample Module 1 -->
            <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                <div class="flex items-center mb-3">
                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                        <i class="fas fa-play text-blue-600 text-sm"></i>
                    </div>
                    <div>
                        <h4 class="font-medium text-gray-800">Introduction</h4>
                        <p class="text-sm text-gray-500">Getting Started</p>
                    </div>
                </div>
                <p class="text-sm text-gray-600">Learn the basics and what to expect from this course.</p>
            </div>

            <!-- Sample Module 2 -->
            <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                <div class="flex items-center mb-3">
                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center mr-3">
                        <i class="fas fa-book-open text-green-600 text-sm"></i>
                    </div>
                    <div>
                        <h4 class="font-medium text-gray-800">Core Concepts</h4>
                        <p class="text-sm text-gray-500">Foundational Knowledge</p>
                    </div>
                </div>
                <p class="text-sm text-gray-600">Master the fundamental concepts and principles.</p>
            </div>

            <!-- Sample Module 3 -->
            <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                <div class="flex items-center mb-3">
                    <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center mr-3">
                        <i class="fas fa-tasks text-purple-600 text-sm"></i>
                    </div>
                    <div>
                        <h4 class="font-medium text-gray-800">Practical Exercises</h4>
                        <p class="text-sm text-gray-500">Hands-on Learning</p>
                    </div>
                </div>
                <p class="text-sm text-gray-600">Apply what you've learned with real-world exercises.</p>
            </div>
        </div>

        <div class="mt-8 text-center">
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
                <i class="fas fa-info-circle text-blue-600 text-2xl mb-3"></i>
                <h4 class="text-lg font-semibold text-blue-800 mb-2">Course Directory</h4>
                <p class="text-blue-700 mb-3">This course content is located in:</p>
                <code class="bg-blue-100 px-3 py-1 rounded text-blue-800 font-mono">
                    courses/<?php echo htmlspecialchars($course['directory_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>/index.php
                </code>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
