<?php
// Define constant to prevent direct access
define('IN_EDU_PLATFORM', true);

require_once '../includes/auth.php';
checkRole('admin');

// Include course functions
require_once 'includes/course_functions.php';
require_once '../includes/subscription_functions.php';

$pageTitle = 'Create New Course';
require_once '../includes/header.php';

// Get all categories for dropdown
$categories = getCourseCategories();
$plans = getSubscriptionPlans(true);

// Handle form submission
$message = '';
$error = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF protection
    if (!isset($_POST['csrf_token']) || !isset($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $error = 'Security validation failed. Please try again.';
    } else {
        try {
        // Get and sanitize input
        $course_data = [
            'title' => trim($_POST['title'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'directory_name' => trim($_POST['directory_name'] ?? ''),
            'category' => trim($_POST['category'] ?? ''),
            'subscription_level' => $_POST['subscription_level'] ?? 'all',
            'is_free' => ($_POST['is_free'] ?? '1') === '1' ? 1 : 0,
            'level' => $_POST['level'] ?? 'beginner',
            'duration_hours' => (int)($_POST['duration_hours'] ?? 0),
            'price' => (float)($_POST['price'] ?? 0.00),
            'html_content' => trim($_POST['html_content'] ?? '')
        ];
        $selectedPlanIds = array_filter(array_map('intval', $_POST['plan_ids'] ?? []));

        // Handle new category
        if ($course_data['category'] === 'new' && !empty(trim($_POST['new_category'] ?? ''))) {
            $course_data['category'] = trim($_POST['new_category']);
        }

        // Create course
        $result = createCourse($course_data);

        if ($result['success']) {
            $success = true;
            $message = 'Course created successfully!';

            // Update permissions if needed
            if ($course_data['subscription_level'] !== 'all') {
                updateCoursePermissions($result['course_id'], $course_data['subscription_level']);
            }
            if (!$course_data['is_free'] && !empty($selectedPlanIds)) {
                foreach ($selectedPlanIds as $planId) {
                    setCoursePlanPermission($result['course_id'], $planId, 'allow');
                }
            }

            // Redirect after 3 seconds
            header("refresh:3;url=courses.php");
        } else {
            $error = implode('<br>', $result['errors']);
        }

    } catch (Exception $e) {
        error_log("Create course error: " . $e->getMessage());
        $error = "An unexpected error occurred. Please try again.";
    }
    }
}
?>

<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-lg shadow-md p-6">
            <div class="flex items-center justify-between mb-6">
                <h1 class="text-3xl font-bold text-gray-900">Create New Course</h1>
                <a href="courses.php" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition duration-200">
                    <i class="fas fa-arrow-left mr-2"></i>Back to Course Management
                </a>
            </div>

            <?php if ($success && $message): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4 flex items-center">
                    <i class="fas fa-check-circle mr-3 text-green-500"></i>
                    <div>
                        <p class="font-medium"><?php echo $message; ?></p>
                        <p class="text-sm mt-1">You will be redirected to the course management page in 3 seconds...</p>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($error): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 flex items-center">
                    <i class="fas fa-exclamation-triangle mr-3 text-red-500"></i>
                    <div><?php echo $error; ?></div>
                </div>
            <?php endif; ?>

            <form method="POST" action="" class="space-y-6" id="createCourseForm">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                <!-- Basic Information -->
                <div class="bg-gray-50 p-6 rounded-lg">
                    <h2 class="text-xl font-semibold mb-4 text-gray-800 flex items-center">
                        <i class="fas fa-info-circle mr-2 text-blue-600"></i>
                        Basic Information
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                                Course Title <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="title" name="title" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                                placeholder="Enter course title">
                            <p class="text-xs text-gray-500 mt-1">Clear and distinctive course name</p>
                        </div>

                        <div>
                            <label for="directory_name" class="block text-sm font-medium text-gray-700 mb-2">
                                Directory Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="directory_name" name="directory_name" required
                                pattern="[a-zA-Z0-9_-]+"
                                title="Only letters, numbers, hyphens, and underscores allowed"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                                placeholder="course-directory-name">
                            <p class="text-xs text-gray-500 mt-1">A folder with this name will be created automatically</p>
                        </div>
                    </div>

                    <div class="mt-6">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                            Course Description
                        </label>
                        <textarea id="description" name="description" rows="4"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                            placeholder="Detailed description of course content and objectives"></textarea>
                        <p class="text-xs text-gray-500 mt-1">Clear description to help students understand course content</p>
                    </div>
                </div>

                <!-- Course Content -->
                <div class="bg-gray-50 p-6 rounded-lg">
                    <h2 class="text-xl font-semibold mb-4 text-gray-800 flex items-center">
                        <i class="fas fa-code mr-2 text-green-600"></i>
                        Course Content
                    </h2>

                    <div class="mb-4">
                        <label for="html_content" class="block text-sm font-medium text-gray-700 mb-2">
                            HTML Content
                        </label>
                        <textarea id="html_content" name="html_content" rows="25"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 font-mono text-sm"
                            placeholder="Paste your complete HTML content here... You can include text, images, videos, and any HTML elements."><?php echo htmlspecialchars($course_data['html_content'] ?? ''); ?></textarea>
                        <p class="text-xs text-gray-500 mt-2">
                            <strong>Tips:</strong> You can paste complete HTML content including CSS classes, images, videos, and interactive elements.
                            The content will be displayed exactly as entered. Leave empty to use a default template.
                        </p>
                        <div class="mt-3 p-3 bg-blue-50 border border-blue-200 rounded-md">
                            <h4 class="text-sm font-medium text-blue-800 mb-2">Supported Features:</h4>
                            <ul class="text-xs text-blue-700 space-y-1">
                                <li>• Full HTML5 support</li>
                                <li>• CSS styling and Tailwind classes</li>
                                <li>• Images and media content</li>
                                <li>• Interactive elements (buttons, forms, etc.)</li>
                                <li>• Progress tracking and completion system</li>
                                <li>• JavaScript for educational interactions</li>
                                <li>• Event handlers (onclick, onload, etc.)</li>
                            </ul>
                        </div>

                        <div class="mt-3 p-3 bg-yellow-50 border border-yellow-200 rounded-md">
                            <h4 class="text-sm font-medium text-yellow-800 mb-2">Security Notes:</h4>
                            <ul class="text-xs text-yellow-700 space-y-1">
                                <li>• JavaScript and event handlers are allowed for trusted admins</li>
                                <li>• Extremely dangerous code (VBScript, data URLs) is blocked</li>
                                <li>• All content is logged for security monitoring</li>
                                <li>• Maximum content size: 500KB</li>
                            </ul>
                        </div>

                        <div class="mt-3 flex space-x-2">
                            <button type="button" id="previewBtn" class="inline-flex items-center px-3 py-1 border border-blue-300 text-sm font-medium rounded-md text-blue-700 bg-blue-50 hover:bg-blue-100 transition duration-200">
                                <i class="fas fa-eye mr-1"></i> Preview
                            </button>
                            <button type="button" id="clearBtn" class="inline-flex items-center px-3 py-1 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-gray-50 hover:bg-gray-100 transition duration-200">
                                <i class="fas fa-trash mr-1"></i> Clear
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Category & Level -->
                <div class="bg-gray-50 p-6 rounded-lg">
                    <h2 class="text-xl font-semibold mb-4 text-gray-800 flex items-center">
                        <i class="fas fa-tags mr-2 text-green-600"></i>
                        Category & Level
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="category" class="block text-sm font-medium text-gray-700 mb-2">
                                Category <span class="text-red-500">*</span>
                            </label>
                            <select id="category" name="category" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200">
                                <option value="">Select Category</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo htmlspecialchars($cat); ?>">
                                        <?php echo htmlspecialchars($cat); ?>
                                    </option>
                                <?php endforeach; ?>
                                <option value="new">+ Add New Category</option>
                            </select>
                        </div>

                        <div>
                            <label for="level" class="block text-sm font-medium text-gray-700 mb-2">
                                Difficulty Level
                            </label>
                            <select id="level" name="level"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200">
                                <option value="beginner">Beginner</option>
                                <option value="intermediate">Intermediate</option>
                                <option value="advanced">Advanced</option>
                            </select>
                        </div>
                    </div>

                    <!-- New Category Input (Hidden by default) -->
                    <div id="new_category_container" class="mt-4 hidden">
                        <label for="new_category" class="block text-sm font-medium text-gray-700 mb-2">
                            New Category Name <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="new_category" name="new_category"
                            class="w-full max-w-md px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                            placeholder="Enter new category name">
                    </div>
                </div>

                <!-- Subscription Settings -->
                <div class="bg-gray-50 p-6 rounded-lg">
                    <h2 class="text-xl font-semibold mb-4 text-gray-800 flex items-center">
                        <i class="fas fa-lock mr-2 text-purple-600"></i>
                        Subscription Settings
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="subscription_level" class="block text-sm font-medium text-gray-700 mb-2">
                                Required Subscription Level
                            </label>
                            <select id="subscription_level" name="subscription_level"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200">
                                <option value="all">All Users (Free)</option>
                                <option value="free">Free Users Only</option>
                                <option value="premium">Premium Users</option>
                                <option value="vip">VIP Users Only</option>
                            </select>
                            <p class="text-xs text-gray-500 mt-1">Who can access this course</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-3">
                                Course Type
                            </label>
                            <div class="space-y-2">
                                <label class="flex items-center">
                                    <input type="radio" name="is_free" value="1" checked
                                        class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300">
                                    <span class="mr-2 text-sm text-gray-700">Free Course</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="radio" name="is_free" value="0"
                                        class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300">
                                    <span class="mr-2 text-sm text-gray-700">Paid Course</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Allowed Plans
                        </label>
                        <?php if (!empty($plans)): ?>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3" id="plan_selector_grid">
                                <?php foreach ($plans as $plan): ?>
                                    <label class="flex items-center bg-white border border-gray-200 rounded-md px-3 py-2">
                                        <input type="checkbox" name="plan_ids[]" value="<?php echo (int)$plan['id']; ?>"
                                            class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 plan-checkbox">
                                        <span class="mr-2 text-sm text-gray-700">
                                            <?php echo htmlspecialchars($plan['name']); ?>
                                            (<?php echo $plan['price'] == 0 ? 'Free' : '$' . number_format($plan['price'], 2); ?>)
                                        </span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                            <p class="text-xs text-gray-500 mt-2">If no plan is selected, access follows the level setting above</p>
                        <?php else: ?>
                            <p class="text-sm text-gray-500">No active plans found</p>
                        <?php endif; ?>
                    </div>

                    <!-- Price Section (Hidden for free courses) -->
                    <div id="price_section" class="mt-6 hidden">
                        <label for="price" class="block text-sm font-medium text-gray-700 mb-2">
                            Course Price (USD)
                        </label>
                        <input type="number" id="price" name="price" step="0.01" min="0"
                            class="w-full max-w-xs px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                            placeholder="0.00">
                        <p class="text-xs text-gray-500 mt-1">Leave empty if course is free</p>
                    </div>
                </div>

                <!-- Course Duration -->
                <div class="bg-gray-50 p-6 rounded-lg">
                    <h2 class="text-xl font-semibold mb-4 text-gray-800 flex items-center">
                        <i class="fas fa-clock mr-2 text-orange-600"></i>
                        Course Duration
                    </h2>

                    <div>
                        <label for="duration_hours" class="block text-sm font-medium text-gray-700 mb-2">
                            Duration (Hours)
                        </label>
                        <input type="number" id="duration_hours" name="duration_hours" min="0"
                            class="w-full max-w-xs px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                            placeholder="0">
                        <p class="text-xs text-gray-500 mt-1">Leave empty if not specified</p>
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="flex justify-end space-x-4 pt-6 border-t">
                    <a href="courses.php" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg transition duration-200">
                        Cancel
                    </a>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition duration-200 flex items-center">
                        <i class="fas fa-plus mr-2"></i>
                        Create Course
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Handle new category input
document.getElementById('category').addEventListener('change', function() {
    const newCategoryContainer = document.getElementById('new_category_container');
    const newCategoryInput = document.getElementById('new_category');

    if (this.value === 'new') {
        newCategoryContainer.classList.remove('hidden');
        newCategoryInput.required = true;
        newCategoryInput.focus();
    } else {
        newCategoryContainer.classList.add('hidden');
        newCategoryInput.required = false;
        newCategoryInput.value = '';
    }
});

// Handle course type change
document.querySelectorAll('input[name="is_free"]').forEach(radio => {
    radio.addEventListener('change', function() {
        const priceSection = document.getElementById('price_section');
        const priceInput = document.getElementById('price');
        const planCheckboxes = document.querySelectorAll('.plan-checkbox');

        if (this.value === '0') {
            priceSection.classList.remove('hidden');
            priceInput.required = true;
            planCheckboxes.forEach(cb => cb.disabled = false);
        } else {
            priceSection.classList.add('hidden');
            priceInput.required = false;
            priceInput.value = '';
            planCheckboxes.forEach(cb => {
                cb.checked = false;
                cb.disabled = true;
            });
        }
    });
});

document.querySelectorAll('.plan-checkbox').forEach(cb => cb.disabled = true);

// Auto-generate directory name from title
document.getElementById('title').addEventListener('input', function() {
    const title = this.value.trim();
    const directoryInput = document.getElementById('directory_name');

    if (title && !directoryInput.value) {
        // Convert to slug format
        const slug = title
            .toLowerCase()
            .replace(/[^a-z0-9\s-]/g, '') // Remove special characters
            .replace(/\s+/g, '-') // Replace spaces with hyphens
            .replace(/-+/g, '-') // Replace multiple hyphens with single
            .replace(/^-|-$/g, ''); // Remove leading/trailing hyphens

        directoryInput.value = slug;
    }
});

// Form validation
document.getElementById('createCourseForm').addEventListener('submit', function(e) {
    const title = document.getElementById('title').value.trim();
    const directoryName = document.getElementById('directory_name').value.trim();
    const category = document.getElementById('category').value;
    const newCategory = document.getElementById('new_category').value.trim();

    let errors = [];

    if (!title) {
        errors.push('Course title is required');
        e.preventDefault();
    } else if (title.length < 3) {
        errors.push('Course title must be at least 3 characters');
        e.preventDefault();
    }

    if (!directoryName) {
        errors.push('Directory name is required');
        e.preventDefault();
    } else if (!/^[a-zA-Z0-9_-]+$/.test(directoryName)) {
        errors.push('Directory name can only contain letters, numbers, hyphens, and underscores');
        e.preventDefault();
    }

    if (!category) {
        errors.push('Category is required');
        e.preventDefault();
    } else if (category === 'new' && !newCategory) {
        errors.push('New category name is required');
        e.preventDefault();
    }

    // Check price for paid courses
    const isFree = document.querySelector('input[name="is_free"]:checked').value;
    const price = document.getElementById('price').value;

    if (isFree === '0' && (!price || parseFloat(price) <= 0)) {
        errors.push('Course price is required for paid courses');
        e.preventDefault();
    }

    if (errors.length > 0) {
        alert('Please correct the following errors:\n\n' + errors.join('\n'));
        return false;
    }

    // Show loading state
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Creating...';
    submitBtn.disabled = true;

    // Re-enable after 10 seconds as fallback
    setTimeout(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    }, 10000);
});

// Real-time validation feedback
function validateField(field, validator, errorMessage) {
    field.addEventListener('blur', function() {
        const value = this.value.trim();
        const isValid = validator(value);

        this.classList.remove('border-red-500', 'border-green-500');

        if (value && !isValid) {
            this.classList.add('border-red-500');
            showFieldError(this, errorMessage);
        } else if (value && isValid) {
            this.classList.add('border-green-500');
        }
    });
}

function showFieldError(field, message) {
    // Remove existing error
    const existingError = field.parentNode.querySelector('.field-error');
    if (existingError) {
        existingError.remove();
    }

    // Add new error
    const errorDiv = document.createElement('div');
    errorDiv.className = 'field-error text-red-600 text-xs mt-1';
    errorDiv.textContent = message;
    field.parentNode.appendChild(errorDiv);
}

// Validate directory name
validateField(
    document.getElementById('directory_name'),
    (value) => /^[a-zA-Z0-9_-]+$/.test(value),
    'Directory name must contain only English letters, numbers, hyphens, and underscores'
);

// Validate title length
validateField(
    document.getElementById('title'),
    (value) => value.length >= 3,
    'Course title must be at least 3 characters'
);

// HTML Content Preview and Clear functionality
document.getElementById('previewBtn').addEventListener('click', function() {
    const htmlContent = document.getElementById('html_content').value.trim();

    if (!htmlContent) {
        alert('Please enter some HTML content to preview.');
        return;
    }

    // Create a modal for preview
    const modal = document.createElement('div');
    modal.className = 'fixed inset-0 bg-gray-600 bg-opacity-50 flex items-center justify-center z-50';
    modal.innerHTML = `
        <div class="bg-white rounded-lg shadow-xl w-full max-w-4xl mx-4 max-h-screen overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-lg font-medium text-gray-900">HTML Content Preview</h3>
                <button id="closePreview" class="text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="p-6 max-h-96 overflow-auto">
                <div class="border rounded-lg p-4 bg-gray-50 prose max-w-none">
                    ${htmlContent}
                </div>
            </div>
            <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                <p class="text-sm text-gray-600">
                    <strong>Note:</strong> This is a basic preview. The actual appearance may vary when displayed in the course.
                </p>
            </div>
        </div>
    `;

    document.body.appendChild(modal);

    // Close modal functionality
    document.getElementById('closePreview').addEventListener('click', function() {
        document.body.removeChild(modal);
    });

    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            document.body.removeChild(modal);
        }
    });
});

document.getElementById('clearBtn').addEventListener('click', function() {
    if (confirm('Are you sure you want to clear all HTML content?')) {
        document.getElementById('html_content').value = '';
    }
});

// Enhanced auto-save with better error handling
function saveDraft() {
    const draft = {
        title: document.getElementById('title').value,
        description: document.getElementById('description').value,
        directory_name: document.getElementById('directory_name').value,
        category: document.getElementById('category').value,
        level: document.getElementById('level').value,
        duration_hours: document.getElementById('duration_hours').value,
        html_content: document.getElementById('html_content').value,
        timestamp: Date.now()
    };

    try {
        localStorage.setItem('course_creation_draft', JSON.stringify(draft));

        // Show save indicator
        showSaveIndicator('Draft saved');
    } catch (e) {
        console.error('Failed to save draft:', e);
    }
}

function showSaveIndicator(message) {
    const indicator = document.createElement('div');
    indicator.className = 'fixed bottom-4 right-4 bg-green-500 text-white px-4 py-2 rounded-lg shadow-lg z-50';
    indicator.textContent = message;
    document.body.appendChild(indicator);

    setTimeout(() => {
        if (indicator.parentNode) {
            indicator.remove();
        }
    }, 2000);
}

// Load draft on page load
window.addEventListener('load', function() {
    const draft = localStorage.getItem('course_creation_draft');
    if (draft) {
        try {
            const draftData = JSON.parse(draft);
            // Only load if draft is less than 24 hours old
            if (Date.now() - draftData.timestamp < 24 * 60 * 60 * 1000) {
                if (confirm('Found unsaved course creation draft. Would you like to restore it?')) {
                    document.getElementById('title').value = draftData.title || '';
                    document.getElementById('description').value = draftData.description || '';
                    document.getElementById('directory_name').value = draftData.directory_name || '';
                    document.getElementById('category').value = draftData.category || '';
                    document.getElementById('level').value = draftData.level || 'beginner';
                    document.getElementById('duration_hours').value = draftData.duration_hours || '';
                    document.getElementById('html_content').value = draftData.html_content || '';

                    // Update new category if needed
                    if (draftData.category === 'new') {
                        const newCategoryInput = document.getElementById('new_category');
                        if (newCategoryInput) {
                            newCategoryInput.value = draftData.new_category || '';
                            newCategoryInput.style.display = 'block';
                        }
                    }
                } else {
                    localStorage.removeItem('course_creation_draft');
                }
            } else {
                localStorage.removeItem('course_creation_draft');
            }
        } catch (e) {
            console.error('Failed to load draft:', e);
            localStorage.removeItem('course_creation_draft');
        }
    }
});

// Auto-save on content changes with debouncing
let saveTimeout;
function debounceSave() {
    clearTimeout(saveTimeout);
    saveTimeout = setTimeout(saveDraft, 2000); // Save after 2 seconds of inactivity
}

// Add auto-save listeners
['title', 'description', 'directory_name', 'category', 'level', 'duration_hours'].forEach(id => {
    const element = document.getElementById(id);
    if (element) {
        element.addEventListener('input', debounceSave);
    }
});

document.getElementById('html_content').addEventListener('input', debounceSave);

// Clear draft on successful submission
document.getElementById('createCourseForm').addEventListener('submit', function() {
    localStorage.removeItem('course_creation_draft');
});
</script>

<style>
/* Custom styles for better UX */
.field-error {
    animation: fadeIn 0.3s ease-in;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Loading spinner animation */
.fa-spinner {
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Form transitions */
form input, form select, form textarea {
    transition: all 0.2s ease;
}

form input:focus, form select:focus, form textarea:focus {
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}
</style>

<?php require_once '../includes/footer.php'; ?>
