<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
/**
 * Edit Assessment / Quiz Builder
 * Comprehensive interface for managing assessment questions and settings
 */

require_once '../bootstrap.php';

// Auth Check
	$user = getCurrentUser();
	if (!$user || ($user['role'] !== 'instructor' && $user['role'] !== 'admin')) {
	    header('Location: ../auth/login.php');
	    exit;
	}

	// Enforce full account activation before rendering anything / serving AJAX
	requireFullActivation();

$assessmentId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if (!$assessmentId) {
    header('Location: courses.php');
    exit;
}

$db = getDB();

// Fetch Assessment & Verify Ownership
try {
    $stmt = $db->prepare("
        SELECT a.*, c.title as course_title, c.instructor_id 
        FROM assessments a 
        JOIN courses c ON a.course_id = c.id 
        WHERE a.id = ?
    ");
    $stmt->execute([$assessmentId]);
    $assessment = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$assessment) {
        die('Access denied');
    }

    if ($user['role'] !== 'admin' && $assessment['instructor_id'] !== $user['id']) {
        die('Access denied');
    }
} catch (Exception $e) {
    error_log("Database error in edit_assessment: " . $e->getMessage());
    die('Access denied');
}

// Handle AJAX Requests
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax_action'])) {
    header('Content-Type: application/json');
    $response = ['success' => false, 'message' => ''];

    // CSRF Validation
    $csrfToken = $_POST['csrf_token'] ?? '';
    if (empty($csrfToken) || !isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $csrfToken)) {
        $response['message'] = 'Security validation failed. Please refresh the page.';
        echo json_encode($response);
        exit;
    }

    try {
        switch ($_POST['ajax_action']) {
            case 'add_question':
                // Logic to add question
                $text = $_POST['question_text'];
                $type = $_POST['question_type'];
                $points = (int) $_POST['points'];
                $options = json_decode($_POST['options'], true);

                $db->beginTransaction();

                $stmt = $db->prepare("INSERT INTO assessment_questions (assessment_id, question_text, question_type, points, created_at) VALUES (?, ?, ?, ?, NOW())");
                $stmt->execute([$assessmentId, $text, $type, $points]);
                $questionId = $db->lastInsertId();

                if (($type === 'single_choice' || $type === 'multi_choice') && !empty($options)) {
                    $optStmt = $db->prepare("INSERT INTO assessment_options (assessment_question_id, option_text, is_correct) VALUES (?, ?, ?)");
                    foreach ($options as $opt) {
                        $optStmt->execute([$questionId, $opt['text'], $opt['is_correct']]);
                    }
                }

                $db->commit();
                $response['success'] = true;
                $response['message'] = 'Question added successfully';
                break;

            case 'delete_question':
                $qId = (int) $_POST['question_id'];
                $stmt = $db->prepare("DELETE FROM assessment_questions WHERE id = ? AND assessment_id = ?");
                $stmt->execute([$qId, $assessmentId]);
                $response['success'] = true;
                break;

            case 'update_settings':
                $title = $_POST['title'];
                $desc = $_POST['description'];
                $score = (int) $_POST['passing_score'];

                $stmt = $db->prepare("UPDATE assessments SET title = ?, description = ?, passing_score = ? WHERE id = ?");
                $stmt->execute([$title, $desc, $score, $assessmentId]);
                $response['success'] = true;
                $response['message'] = 'Settings saved';
                break;
        }
	    } catch (Exception $e) {
	        if ($db->inTransaction()) {
	            $db->rollBack();
	        }
	        $response['message'] = $e->getMessage();
	    }

    echo json_encode($response);
    exit;
}

// Fetch Questions for View
$questions = [];
try {
    $qStmt = $db->prepare("SELECT * FROM assessment_questions WHERE assessment_id = ? ORDER BY created_at ASC");
    $qStmt->execute([$assessmentId]);
    while ($row = $qStmt->fetch(PDO::FETCH_ASSOC)) {
        // Fetch options for each question
        $optStmt = $db->prepare("SELECT * FROM assessment_options WHERE assessment_question_id = ?");
        $optStmt->execute([$row['id']]);
        $row['options'] = $optStmt->fetchAll(PDO::FETCH_ASSOC);
        $questions[] = $row;
    }
} catch (Exception $e) {
    // Handle error
}

$pageTitle = 'Edit Quiz: ' . htmlspecialchars($assessment['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
require_once '../includes/header.php';
?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
        <div>
            <div class="text-sm text-gray-500 mb-1">Course: <?php echo htmlspecialchars($assessment['course_title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
            </div>
            <h1 class="text-3xl font-bold text-gray-900">Quiz Builder</h1>
        </div>
        <div class="flex space-x-3">
            <a href="course_assessments.php?course_id=<?php echo $assessment['course_id']; ?>"
                class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300">
                <i class="fas fa-arrow-left mr-2"></i>Back
            </a>
            <a href="../student/take_assessment.php?id=<?php echo $assessmentId; ?>&preview=1" target="_blank"
                class="bg-purple-100 text-purple-700 px-4 py-2 rounded-lg hover:bg-purple-200">
                <i class="fas fa-eye mr-2"></i>Preview
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content: Questions -->
        <div class="lg:col-span-2 space-y-6">

            <!-- Question List -->
            <div id="questions-container" class="space-y-4">
                <?php if (empty($questions)): ?>
                    <div id="empty-state"
                        class="text-center py-12 bg-white rounded-lg border-2 border-dashed border-gray-300">
                        <i class="fas fa-clipboard-list text-gray-400 text-4xl mb-3"></i>
                        <p class="text-gray-500 font-medium">No questions yet</p>
                        <p class="text-gray-400 text-sm">Add your first question to get started</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($questions as $index => $q): ?>
                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 question-item"
                            data-id="<?php echo $q['id']; ?>">
                            <div class="flex justify-between items-start">
                                <div>
                                    <div class="flex items-center space-x-2 mb-2">
                                        <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2 py-1 rounded">
                                            Q<?php echo $index + 1; ?>
                                        </span>
                                        <span class="text-gray-500 text-xs uppercase font-medium">
                                            <?php echo str_replace('_', ' ', $q['question_type']); ?>
                                        </span>
                                        <span class="text-gray-500 text-xs">• <?php echo $q['points']; ?> pts</span>
                                    </div>
                                    <h3 class="font-medium text-gray-900"><?php echo htmlspecialchars($q['question_text'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                    </h3>

                                    <!-- Options Preview -->
                                    <?php if (!empty($q['options'])): ?>
                                        <ul class="mt-3 space-y-1 text-sm text-gray-600 ml-4">
                                            <?php foreach ($q['options'] as $opt): ?>
                                                <li class="<?php echo $opt['is_correct'] ? 'text-green-700 font-medium' : ''; ?>">
                                                    <i
                                                        class="fas fa-<?php echo $opt['is_correct'] ? 'check' : 'circle'; ?> mr-2 text-xs"></i>
                                                    <?php echo htmlspecialchars($opt['option_text'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    <?php endif; ?>
                                </div>
                                <div class="flex space-x-2">
                                    <button class="text-gray-400 hover:text-red-600 delete-btn"
                                        onclick="deleteQuestion(<?php echo $q['id']; ?>)">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- Add Button -->
            <button onclick="openQuestionModal()"
                class="w-full py-4 border-2 border-dashed border-blue-300 rounded-lg text-blue-600 font-medium hover:bg-blue-50 transition flex items-center justify-center">
                <i class="fas fa-plus-circle mr-2"></i> Add New Question
            </button>
        </div>

        <!-- Sidebar: Settings -->
        <div class="space-y-6">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 sticky top-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Quiz Settings</h2>
                <form id="settings-form" onsubmit="saveSettings(event)">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Title</label>
                            <input type="text" name="title"
                                value="<?php echo htmlspecialchars($assessment['title'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?>"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Description</label>
                            <textarea name="description" rows="3"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"><?php echo htmlspecialchars($assessment['description'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); ?></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Passing Score (%)</label>
                            <input type="number" name="passing_score"
                                value="<?php echo $assessment['passing_score']; ?>" min="0" max="100"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                        </div>
                        <button type="submit"
                            class="w-full bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 font-medium">
                            Save Settings
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Add Question Modal -->
<div id="questionModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-[600px] shadow-lg rounded-md bg-white">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-gray-900">Add Question</h3>
            <button onclick="closeQuestionModal()" class="text-gray-400 hover:text-gray-600">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <form id="question-form" onsubmit="saveQuestion(event)">
            <input type="hidden" name="question_id" id="question_id">

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Question Text</label>
                    <textarea name="question_text" required rows="2"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Type</label>
                        <select name="question_type" id="question_type" onchange="toggleOptions()"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="single_choice">Single Choice</option>
                            <option value="multi_choice">Multiple Choice</option>
                            <option value="text">Text Answer</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Points</label>
                        <input type="number" name="points" value="10" required min="1"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    </div>
                </div>

                <!-- Options Section -->
                <div id="options-section">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Answer Options</label>
                    <div id="options-list" class="space-y-2">
                        <!-- Options injected via JS -->
                    </div>
                    <button type="button" onclick="addOption()"
                        class="mt-2 text-sm text-blue-600 hover:text-blue-800 font-medium">
                        + Add Option
                    </button>
                </div>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
                <button type="button" onclick="closeQuestionModal()"
                    class="px-4 py-2 bg-gray-100 text-gray-700 rounded-md hover:bg-gray-200">Cancel</button>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Save
                    Question</button>
            </div>
        </form>
    </div>
</div>

<script>
    let currentAssessmentId = <?php echo $assessmentId; ?>;
    let csrfToken = '<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES); ?>';

    function openQuestionModal() {
        document.getElementById('question-form').reset();
        document.getElementById('options-list').innerHTML = '';

        // Add default options
        addOption();
        addOption();

        document.getElementById('questionModal').classList.remove('hidden');
        toggleOptions();
    }

    function closeQuestionModal() {
        document.getElementById('questionModal').classList.add('hidden');
    }

    function toggleOptions() {
        const type = document.getElementById('question_type').value;
        const section = document.getElementById('options-section');
        if (type === 'text') {
            section.classList.add('hidden');
        } else {
            section.classList.remove('hidden');
            renderOptionInputs(); // Re-render to switch between radio/checkbox
        }
    }

    function addOption(text = '', isCorrect = false) {
        const container = document.getElementById('options-list');
        const type = document.getElementById('question_type').value;
        const inputType = type === 'multi_choice' ? 'checkbox' : 'radio';

        const div = document.createElement('div');
        div.className = 'flex items-center space-x-2 option-row';
        div.innerHTML = `
        <input type="${inputType}" name="correct_option" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300" ${isCorrect ? 'checked' : ''}>
        <input type="text" placeholder="Option text" value="${text}" class="option-text flex-1 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-sm">
        <button type="button" onclick="this.parentElement.remove()" class="text-gray-400 hover:text-red-500">
            <i class="fas fa-times"></i>
        </button>
    `;
        container.appendChild(div);
    }

    function renderOptionInputs() {
        // Helper to switch input types if needed, preserving values
        const rows = document.querySelectorAll('.option-row');
        const type = document.getElementById('question_type').value;
        const inputType = type === 'multi_choice' ? 'checkbox' : 'radio';

        rows.forEach(row => {
            const input = row.querySelector('input[name="correct_option"]');
            input.type = inputType;
        });
    }

    async function saveQuestion(e) {
        e.preventDefault();
        const form = e.target;

        // Collect options
        const options = [];
        const type = form.question_type.value;

        if (type !== 'text') {
            document.querySelectorAll('.option-row').forEach(row => {
                options.push({
                    text: row.querySelector('.option-text').value,
                    is_correct: row.querySelector('input[name="correct_option"]').checked ? 1 : 0
                });
            });

            // Validate options
            if (options.length < 2) {
                alert('Please add at least 2 options');
                return;
            }
            if (!options.some(o => o.is_correct)) {
                alert('Please select at least one correct answer');
                return;
            }
        }

        const formData = new FormData();
        formData.append('csrf_token', csrfToken);
        formData.append('ajax_action', 'add_question');
        formData.append('assessment_id', currentAssessmentId);
        formData.append('question_text', form.question_text.value);
        formData.append('question_type', type);
        formData.append('points', form.points.value);
        formData.append('options', JSON.stringify(options));

	        try {
	            const res = await fetch(window.location.href, {
	                method: 'POST',
	                headers: {
	                    'X-Requested-With': 'XMLHttpRequest',
	                    'Accept': 'application/json'
	                },
	                body: formData
	            });
            const data = await res.json();

            if (data.success) {
                location.reload(); // Simple reload for now
            } else {
                alert(data.message || 'Error saving question');
            }
        } catch (err) {
            console.error(err);
            alert('System error occurred');
        }
    }

    async function deleteQuestion(id) {
        if (!confirm('Are you sure you want to delete this question?')) return;

        const formData = new FormData();
        formData.append('csrf_token', csrfToken);
        formData.append('ajax_action', 'delete_question');
        formData.append('question_id', id);

	        try {
	            const res = await fetch(window.location.href, {
	                method: 'POST',
	                headers: {
	                    'X-Requested-With': 'XMLHttpRequest',
	                    'Accept': 'application/json'
	                },
	                body: formData
	            });
            const data = await res.json();
            if (data.success) location.reload();
        } catch (err) {
            alert('Error deleting question');
        }
    }

    async function saveSettings(e) {
        e.preventDefault();
        const form = e.target;
        const formData = new FormData(form);
        formData.append('csrf_token', csrfToken);
        formData.append('ajax_action', 'update_settings');

	        try {
	            const res = await fetch(window.location.href, {
	                method: 'POST',
	                headers: {
	                    'X-Requested-With': 'XMLHttpRequest',
	                    'Accept': 'application/json'
	                },
	                body: formData
	            });
            const data = await res.json();
            if (data.success) {
                alert('Settings saved successfully');
            }
        } catch (err) {
            alert('Error saving settings');
        }
    }
</script>

<?php require_once '../includes/footer.php'; ?>
