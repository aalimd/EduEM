<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Course Validation Interface
 * Web-based validation tool for course modules
 */

require_once __DIR__ . '/../bootstrap.php';
checkRole('admin');
requireFullActivation();

$pageTitle = 'Course Validation';
$user = getCurrentUser();

// Load validator library BEFORE any HTML output (must not send CLI-only headers).
if (!defined('COURSE_VALIDATOR_LIB')) {
    define('COURSE_VALIDATOR_LIB', true);
}
require_once __DIR__ . '/../scripts/validate_course_structure.php';

require_once __DIR__ . '/../includes/header.php';

$selectedCourseRaw = trim((string) ($_GET['course'] ?? ''));
$selectedCourse = '';
$validationResults = null;
$error = '';
$coursesRoot = realpath(__DIR__ . '/../courses');

if ($selectedCourseRaw !== '') {
    if (!preg_match('/^[a-zA-Z0-9_-]+$/', $selectedCourseRaw)) {
        $error = 'Invalid course selection.';
    } else {
        $selectedCourse = $selectedCourseRaw;
        if ($coursesRoot) {
            $candidatePath = realpath($coursesRoot . DIRECTORY_SEPARATOR . $selectedCourse);
            $isSafePath = $candidatePath && strncmp($candidatePath, $coursesRoot . DIRECTORY_SEPARATOR, strlen($coursesRoot) + 1) === 0 && is_dir($candidatePath);
            if ($isSafePath) {
                try {
                    $validator = new CourseValidator($candidatePath);
                    $validationResults = $validator->validate();
                } catch (Exception $e) {
                    $error = 'Validation failed for the selected course.';
                    error_log('validate_courses error: ' . $e->getMessage());
                }
            } else {
                $error = 'Selected course directory was not found.';
            }
        } else {
            $error = 'Courses directory is not available.';
        }
    }
}

// Get list of courses
$coursesDir = __DIR__ . '/../courses';
$courses = [];
if (is_dir($coursesDir)) {
    $dirs = array_filter(glob($coursesDir . '/*'), 'is_dir');
    foreach ($dirs as $dir) {
        $courseName = basename($dir);
        if (substr($courseName, 0, 1) !== '.' && file_exists($dir . '/index.php')) {
            $courses[] = $courseName;
        }
    }
}
sort($courses);
?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800"><?php echo $pageTitle; ?></h1>
        <p class="text-gray-600 mt-2">Comprehensive validation of course modules</p>
    </div>

    <?php if ($error): ?>
    <div class="bg-red-50 text-red-700 p-4 rounded-lg mb-6">
        <i class="fas fa-exclamation-circle mr-2"></i>
        <?php echo htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
    </div>
    <?php endif; ?>

    <!-- Course Selection -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h2 class="text-lg font-medium text-gray-900 mb-4">Select Course to Validate</h2>
        <form method="GET" class="flex items-center gap-4">
            <select name="course" class="px-4 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500" onchange="this.form.submit()">
                <option value="">-- Select a Course --</option>
                <?php foreach ($courses as $course): ?>
                <option value="<?php echo htmlspecialchars($course, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>" <?php echo $selectedCourse === $course ? 'selected' : ''; ?>>
                    <?php echo htmlspecialchars($course, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                </option>
                <?php endforeach; ?>
            </select>
            <?php if ($selectedCourse): ?>
            <a href="validate_courses.php" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md text-sm hover:bg-gray-300">
                Clear Selection
            </a>
            <?php endif; ?>
        </form>
    </div>

    <?php if ($validationResults): ?>
    <!-- Validation Results -->
    <div class="space-y-6">
        <!-- Compliance Score Card -->
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-semibold text-gray-900">Compliance Score</h2>
                <?php
                $status = $validationResults['compliance']['status'];
                $statusColors = [
                    'COMPLIANT' => 'bg-green-100 text-green-800',
                    'NEEDS_IMPROVEMENT' => 'bg-yellow-100 text-yellow-800',
                    'NON_COMPLIANT' => 'bg-red-100 text-red-800'
                ];
                $statusColor = $statusColors[$status] ?? 'bg-gray-100 text-gray-800';
                ?>
                <span class="px-3 py-1 rounded-full text-sm font-medium <?php echo $statusColor; ?>">
                    <?php echo $status; ?>
                </span>
            </div>
            <div class="mb-4">
                <div class="flex items-center justify-between mb-2">
                    <span class="text-sm text-gray-600">Overall Score</span>
                    <span class="text-lg font-bold"><?php echo $validationResults['compliance']['score']; ?> / <?php echo $validationResults['compliance']['max_score']; ?></span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-4">
                    <div class="bg-blue-600 h-4 rounded-full" style="width: <?php echo $validationResults['compliance']['percentage']; ?>%"></div>
                </div>
                <p class="text-sm text-gray-500 mt-1"><?php echo $validationResults['compliance']['percentage']; ?>% Compliance</p>
            </div>
            
            <?php if (!empty($validationResults['compliance']['issues'])): ?>
            <div class="mt-4 p-4 bg-red-50 rounded-lg">
                <h3 class="font-semibold text-red-800 mb-2">Critical Issues:</h3>
                <ul class="list-disc list-inside space-y-1 text-sm text-red-700">
                    <?php foreach ($validationResults['compliance']['issues'] as $issue): ?>
                    <li><?php echo htmlspecialchars($issue, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>
        </div>

        <!-- Slide Count -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-medium text-gray-900 mb-4">Slide Count</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <p class="text-sm text-gray-600">By ID Pattern</p>
                    <p class="text-2xl font-bold"><?php echo $validationResults['slide_count']['total_by_id']; ?></p>
                </div>
                <?php if ($validationResults['slide_count']['total_by_js']): ?>
                <div>
                    <p class="text-sm text-gray-600">By JavaScript Variable</p>
                    <p class="text-2xl font-bold"><?php echo $validationResults['slide_count']['total_by_js']; ?></p>
                </div>
                <?php endif; ?>
                <div>
                    <p class="text-sm text-gray-600">By Div Elements</p>
                    <p class="text-2xl font-bold"><?php echo $validationResults['slide_count']['total_by_div']; ?></p>
                </div>
            </div>
            <div class="mt-4">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium <?php echo $validationResults['slide_count']['consistency'] ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                    <?php echo $validationResults['slide_count']['consistency'] ? '✓ Consistent' : '✗ Inconsistent'; ?>
                </span>
            </div>
        </div>

        <!-- Core Knowledge Slides -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-medium text-gray-900 mb-4">Core Knowledge Slides</h2>
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-3xl font-bold"><?php echo $validationResults['core_knowledge']['count']; ?></p>
                    <p class="text-sm text-gray-600">Minimum Required: 20</p>
                </div>
                <span class="px-3 py-1 rounded-full text-sm font-medium <?php echo $validationResults['core_knowledge']['meets_minimum'] ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                    <?php echo $validationResults['core_knowledge']['meets_minimum'] ? '✓ PASS' : '✗ FAIL'; ?>
                </span>
            </div>
            <?php if ($validationResults['core_knowledge']['count'] < 20): ?>
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                <p class="text-sm text-yellow-800">
                    <strong>Warning:</strong> Only <?php echo $validationResults['core_knowledge']['count']; ?> core knowledge slides found. 
                    Need <?php echo (20 - $validationResults['core_knowledge']['count']); ?> more slides to meet minimum requirement.
                </p>
            </div>
            <?php endif; ?>
        </div>

        <!-- MCQ Slides -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-medium text-gray-900 mb-4">MCQ Slides</h2>
            <div class="flex items-center justify-between mb-4">
                <div>
                    <p class="text-3xl font-bold"><?php echo $validationResults['mcq']['slide_count']; ?></p>
                    <p class="text-sm text-gray-600">Minimum Required: 5</p>
                    <?php if ($validationResults['mcq']['js_question_count'] > 0): ?>
                    <p class="text-sm text-gray-500">JS Questions: <?php echo $validationResults['mcq']['js_question_count']; ?></p>
                    <?php endif; ?>
                </div>
                <span class="px-3 py-1 rounded-full text-sm font-medium <?php echo $validationResults['mcq']['meets_minimum'] ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                    <?php echo $validationResults['mcq']['meets_minimum'] ? '✓ PASS' : '✗ FAIL'; ?>
                </span>
            </div>
            
            <?php if (!empty($validationResults['mcq']['slides'])): ?>
            <div class="mt-4 space-y-2">
                <h3 class="text-sm font-semibold text-gray-700">MCQ Slide Details:</h3>
                <?php foreach ($validationResults['mcq']['slides'] as $mcq): ?>
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div>
                        <span class="font-medium">Slide <?php echo $mcq['number']; ?></span>
                        <span class="text-sm text-gray-600 ml-2"><?php echo $mcq['option_count']; ?> options</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <?php if ($mcq['has_correct_answer']): ?>
                        <span class="text-green-600" title="Has correct answer">✓</span>
                        <?php else: ?>
                        <span class="text-red-600" title="Missing correct answer">✗</span>
                        <?php endif; ?>
                        <?php if ($mcq['has_explanation']): ?>
                        <span class="text-green-600" title="Has explanation">✓</span>
                        <?php else: ?>
                        <span class="text-red-600" title="Missing explanation">✗</span>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>

        <!-- Navigation -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-medium text-gray-900 mb-4">Navigation</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div>
                    <p class="text-sm text-gray-600">Next Buttons</p>
                    <p class="text-2xl font-bold"><?php echo $validationResults['navigation']['next_buttons']; ?></p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Previous Buttons</p>
                    <p class="text-2xl font-bold"><?php echo $validationResults['navigation']['prev_buttons']; ?></p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Keyboard Nav</p>
                    <p class="text-2xl font-bold"><?php echo $validationResults['navigation']['keyboard_navigation'] ? '✓' : '✗'; ?></p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Button Variations</p>
                    <p class="text-2xl font-bold"><?php echo $validationResults['navigation']['button_class_variations']; ?></p>
                </div>
            </div>
        </div>

        <!-- Accessibility -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-medium text-gray-900 mb-4">Accessibility</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <p class="text-sm text-gray-600">Images without Alt Text</p>
                    <p class="text-2xl font-bold <?php echo $validationResults['accessibility']['images_without_alt'] > 0 ? 'text-red-600' : 'text-green-600'; ?>">
                        <?php echo $validationResults['accessibility']['images_without_alt']; ?>
                    </p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Semantic HTML</p>
                    <p class="text-2xl font-bold"><?php echo $validationResults['accessibility']['has_semantic_html'] ? '✓' : '✗'; ?></p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">ARIA Labels</p>
                    <p class="text-2xl font-bold"><?php echo $validationResults['accessibility']['has_aria_labels'] ? '✓' : '✗'; ?></p>
                </div>
            </div>
        </div>

        <!-- Multimedia -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-medium text-gray-900 mb-4">Multimedia</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <p class="text-sm text-gray-600">Images</p>
                    <p class="text-2xl font-bold"><?php echo $validationResults['multimedia']['image_count']; ?></p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Videos</p>
                    <p class="text-2xl font-bold"><?php echo $validationResults['multimedia']['video_count']; ?></p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Audio</p>
                    <p class="text-2xl font-bold"><?php echo $validationResults['multimedia']['audio_count']; ?></p>
                </div>
            </div>
        </div>

        <!-- Summary & Closing -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-medium text-gray-900 mb-4">Summary & Closing</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-600">Summary Slides</p>
                    <p class="text-lg font-semibold">
                        <?php echo !empty($validationResults['summary_closing']['summary_slides']) ? 
                            implode(', ', $validationResults['summary_closing']['summary_slides']) : 'None'; ?>
                    </p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Closing Slides</p>
                    <p class="text-lg font-semibold">
                        <?php echo !empty($validationResults['summary_closing']['closing_slides']) ? 
                            implode(', ', $validationResults['summary_closing']['closing_slides']) : 'None'; ?>
                    </p>
                </div>
            </div>
        </div>

        <!-- Export Report -->
        <div class="bg-white rounded-lg shadow p-6">
            <h2 class="text-lg font-medium text-gray-900 mb-4">Export Report</h2>
            <div class="flex gap-4">
                <button onclick="downloadJSONReport()" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                    <i class="fas fa-download mr-2"></i>Download JSON Report
                </button>
                <button onclick="printReport()" class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700">
                    <i class="fas fa-print mr-2"></i>Print Report
                </button>
            </div>
        </div>
    </div>

    <script>
        const validationData = <?php echo json_encode($validationResults); ?>;
        
        function downloadJSONReport() {
            const dataStr = JSON.stringify(validationData, null, 2);
            const dataBlob = new Blob([dataStr], {type: 'application/json'});
            const url = URL.createObjectURL(dataBlob);
            const link = document.createElement('a');
            link.href = url;
            link.download = '<?php echo $selectedCourse; ?>_validation_<?php echo date('Y-m-d_His'); ?>.json';
            link.click();
        }
        
        function printReport() {
            window.print();
        }
    </script>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
