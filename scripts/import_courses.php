<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
if (PHP_SAPI !== 'cli' && !defined('CLI_ACCESS')) {
    http_response_code(403);
    header('Content-Type: text/plain; charset=utf-8');
    exit("403 Forbidden: This script is CLI-only.
");
}

/**
 * Course Data Importer
 * Populates or updates the courses table with default data.
 * Idempotent: can be run safely multiple times.
 */

require_once __DIR__ . '/../config/env.php';
require_once __DIR__ . '/../config/db.php';

function getCoursesTableColumns(PDO $db): array
{
    static $columns = null;
    if ($columns !== null) {
        return $columns;
    }

    $columns = [];
    $stmt = $db->query("SHOW COLUMNS FROM courses");
    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $column) {
        $columns[$column['Field']] = true;
    }

    return $columns;
}

function loadCourseCategories(PDO $db): array
{
    try {
        $stmt = $db->query("
            SELECT id, name, is_active
            FROM categories
            ORDER BY is_active DESC, display_order ASC, name ASC, id ASC
        ");

        return $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
    } catch (Exception $e) {
        return [];
    }
}

function resolveCourseCategory(array $categories, string $preferredName): array
{
    $firstActive = null;
    $firstAny = null;

    foreach ($categories as $category) {
        if ($firstAny === null) {
            $firstAny = $category;
        }

        if ((int) ($category['is_active'] ?? 0) === 1 && $firstActive === null) {
            $firstActive = $category;
        }

        if (strcasecmp((string) ($category['name'] ?? ''), $preferredName) === 0 && (int) ($category['is_active'] ?? 0) === 1) {
            return $category;
        }
    }

    foreach ($categories as $category) {
        if (strcasecmp((string) ($category['name'] ?? ''), $preferredName) === 0) {
            return $category;
        }
    }

    return $firstActive ?? $firstAny ?? [
        'id' => null,
        'name' => $preferredName,
        'is_active' => 0,
    ];
}

function shouldPreserveManualDeactivation(array $existingCourse): bool
{
    if ((int) ($existingCourse['is_active'] ?? 1) !== 0) {
        return false;
    }

    $createdAt = (string) ($existingCourse['created_at'] ?? '');
    $updatedAt = (string) ($existingCourse['updated_at'] ?? '');

    return $createdAt !== '' && $updatedAt !== '' && $updatedAt > $createdAt;
}

// Simple styling
echo '<div style="font-family: sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; border: 1px solid #ccc; border-radius: 8px; background: #f9f9f9;">';
echo '<h2 style="color: #333;">Course Data Importer</h2>';

try {
    $db = getDB();
    if (!$db) {
        throw new Exception("Could not connect to database.");
    }

    echo '<p>✅ Database connection successful.</p>';

    $systemCoursesPath = __DIR__ . '/../courses/';

    $seeds = [
        ['title' => 'Abdominal Pain Management', 'description' => 'Comprehensive course on abdominal pain assessment and management in emergency settings', 'level' => 'advanced', 'duration_hours' => 8, 'directory_name' => 'AbdominalPain', 'subscription_level' => 'all', 'is_active' => 1, 'category_name' => 'Emergency Medicine'],
        ['title' => 'Airway Management', 'description' => 'Advanced airway management techniques for emergency medical personnel', 'level' => 'advanced', 'duration_hours' => 12, 'directory_name' => 'Airway', 'subscription_level' => 'all', 'is_active' => 1, 'category_name' => 'Emergency Medicine'],
        ['title' => 'Altered Mental Status', 'description' => 'Assessment and management of patients with altered mental status', 'level' => 'intermediate', 'duration_hours' => 6, 'directory_name' => 'AlteredMentalStatus', 'subscription_level' => 'all', 'is_active' => 1, 'category_name' => 'Emergency Medicine'],
        ['title' => 'Chest Pain Evaluation', 'description' => 'Systematic approach to chest pain evaluation in emergency department', 'level' => 'intermediate', 'duration_hours' => 10, 'directory_name' => 'ChestPain', 'subscription_level' => 'all', 'is_active' => 1, 'category_name' => 'Emergency Medicine'],
        ['title' => 'DKA Management', 'description' => 'Diabetic ketoacidosis diagnosis and treatment protocols', 'level' => 'advanced', 'duration_hours' => 8, 'directory_name' => 'DKA', 'subscription_level' => 'all', 'is_active' => 1, 'category_name' => 'Emergency Medicine'],
        ['title' => 'Female Pelvic Pain', 'description' => 'Gynecological emergencies and pelvic pain management', 'level' => 'intermediate', 'duration_hours' => 6, 'directory_name' => 'FemalePain', 'subscription_level' => 'all', 'is_active' => 1, 'category_name' => 'Emergency Medicine'],
        ['title' => 'Headache Assessment', 'description' => 'Primary and secondary headache evaluation in emergency settings', 'level' => 'intermediate', 'duration_hours' => 5, 'directory_name' => 'Headache', 'subscription_level' => 'all', 'is_active' => 1, 'category_name' => 'Emergency Medicine'],
        ['title' => 'Medical Ventilatory Management', 'description' => 'Mechanical ventilation principles and management', 'level' => 'advanced', 'duration_hours' => 15, 'directory_name' => 'MV', 'subscription_level' => 'all', 'is_active' => 1, 'category_name' => 'Emergency Medicine'],
        ['title' => 'Neuroresuscitation', 'description' => 'Neurological emergencies and resuscitation protocols', 'level' => 'advanced', 'duration_hours' => 20, 'directory_name' => 'Neuroresuscitation', 'subscription_level' => 'all', 'is_active' => 1, 'category_name' => 'Emergency Medicine'],
        ['title' => 'Pain Management', 'description' => 'Acute pain management strategies in emergency medicine', 'level' => 'intermediate', 'duration_hours' => 7, 'directory_name' => 'PainManagement', 'subscription_level' => 'all', 'is_active' => 1, 'category_name' => 'Emergency Medicine'],
        ['title' => 'Comprehensive Resuscitation', 'description' => 'Comprehensive Resuscitation for different scenarios', 'level' => 'advanced', 'duration_hours' => 8, 'directory_name' => 'Resuscitation', 'subscription_level' => 'all', 'is_active' => 1, 'category_name' => 'Emergency Medicine'],
        ['title' => 'Sepsis Recognition', 'description' => 'Early sepsis identification and management', 'level' => 'advanced', 'duration_hours' => 10, 'directory_name' => 'Sepsis', 'subscription_level' => 'all', 'is_active' => 1, 'category_name' => 'Emergency Medicine'],
        ['title' => 'Shock Management', 'description' => 'Different types of shock and their management', 'level' => 'advanced', 'duration_hours' => 12, 'directory_name' => 'Shock', 'subscription_level' => 'all', 'is_active' => 1, 'category_name' => 'Emergency Medicine'],
        ['title' => 'Shortness of Breath', 'description' => 'Acute dyspnea assessment and treatment', 'level' => 'intermediate', 'duration_hours' => 8, 'directory_name' => 'ShortnessOfBreath', 'subscription_level' => 'all', 'is_active' => 1, 'category_name' => 'Emergency Medicine'],
        ['title' => 'Trauma Resuscitation', 'description' => 'Initial trauma assessment and resuscitation', 'level' => 'advanced', 'duration_hours' => 18, 'directory_name' => 'TraumaResus', 'subscription_level' => 'all', 'is_active' => 1, 'category_name' => 'Emergency Medicine'],
        ['title' => 'Vaginal Bleeding', 'description' => 'Management of vaginal bleeding in emergency settings', 'level' => 'intermediate', 'duration_hours' => 5, 'directory_name' => 'VaginalBleeding', 'subscription_level' => 'all', 'is_active' => 1, 'category_name' => 'Emergency Medicine'],
        ['title' => 'Back Pain', 'description' => 'Approach to Back Pain in ED', 'level' => 'beginner', 'duration_hours' => 0, 'directory_name' => 'BackPain', 'subscription_level' => 'all', 'is_active' => 1, 'category_name' => 'Emergency Medicine'],
        ['title' => 'Back Pain Management Strategies', 'description' => 'Course content for Back Pain Management Strategies', 'level' => 'intermediate', 'duration_hours' => 8, 'directory_name' => 'BackPainManagement', 'subscription_level' => 'all', 'is_active' => 1, 'category_name' => 'Emergency Medicine'],
        ['title' => 'Blood Component Therapy', 'description' => 'Course content for Blood Component Therapy', 'level' => 'intermediate', 'duration_hours' => 8, 'directory_name' => 'BloodComponents', 'subscription_level' => 'all', 'is_active' => 1, 'category_name' => 'Emergency Medicine'],
        ['title' => 'Brain Resuscitation Strategies', 'description' => 'Course content for Brain Resuscitation Strategies', 'level' => 'intermediate', 'duration_hours' => 8, 'directory_name' => 'BrainResuscitation', 'subscription_level' => 'all', 'is_active' => 1, 'category_name' => 'Emergency Medicine'],
        ['title' => 'Cardiac Resuscitation Essentials', 'description' => 'Course content for Cardiac Resuscitation Essentials', 'level' => 'intermediate', 'duration_hours' => 8, 'directory_name' => 'CardiacResuscitation', 'subscription_level' => 'all', 'is_active' => 1, 'category_name' => 'Emergency Medicine'],
        ['title' => 'Confusion Management', 'description' => 'Course content for Confusion Management', 'level' => 'intermediate', 'duration_hours' => 8, 'directory_name' => 'Confusion', 'subscription_level' => 'all', 'is_active' => 1, 'category_name' => 'Emergency Medicine'],
        ['title' => 'Cyanosis Management', 'description' => 'Course content for Cyanosis Management', 'level' => 'intermediate', 'duration_hours' => 8, 'directory_name' => 'Cyanosis', 'subscription_level' => 'all', 'is_active' => 1, 'category_name' => 'Emergency Medicine'],
        ['title' => 'Emergency Altered Mental Status', 'description' => 'Course content for Emergency Altered Mental Status', 'level' => 'intermediate', 'duration_hours' => 8, 'directory_name' => 'DepressedConsciousness', 'subscription_level' => 'all', 'is_active' => 1, 'category_name' => 'Emergency Medicine'],
        ['title' => 'Emergency Diplopia Evaluation', 'description' => 'Course content for Emergency Diplopia Evaluation', 'level' => 'intermediate', 'duration_hours' => 8, 'directory_name' => 'Diplopia', 'subscription_level' => 'all', 'is_active' => 1, 'category_name' => 'Emergency Medicine'],
        ['title' => 'Dizziness/Vertigo Management', 'description' => 'Course content for Dizziness/Vertigo Management', 'level' => 'intermediate', 'duration_hours' => 8, 'directory_name' => 'DizzinessVertigo', 'subscription_level' => 'all', 'is_active' => 1, 'category_name' => 'Emergency Medicine'],
        ['title' => 'Dyspnea Management', 'description' => 'Course content for Dyspnea Management', 'level' => 'intermediate', 'duration_hours' => 8, 'directory_name' => 'Dyspnea', 'subscription_level' => 'all', 'is_active' => 1, 'category_name' => 'Emergency Medicine'],
        ['title' => 'Hemoptysis Management', 'description' => 'Course content for Hemoptysis Management', 'level' => 'intermediate', 'duration_hours' => 8, 'directory_name' => 'Hemoptysis', 'subscription_level' => 'all', 'is_active' => 1, 'category_name' => 'Emergency Medicine'],
        ['title' => 'Jaundice Management', 'description' => 'Course content for Jaundice Management', 'level' => 'intermediate', 'duration_hours' => 8, 'directory_name' => 'Jaundice', 'subscription_level' => 'all', 'is_active' => 1, 'category_name' => 'Emergency Medicine'],
        ['title' => 'Patient Monitoring Essentials', 'description' => 'Guide to continuous monitoring, vital trends, and early warning in emergency patients', 'level' => 'intermediate', 'duration_hours' => 8, 'directory_name' => 'MonitoringPatient', 'subscription_level' => 'all', 'is_active' => 1, 'category_name' => 'Emergency Medicine'],
        ['title' => 'Nausea and Vomiting Management', 'description' => 'Assessment and treatment pathways for nausea and vomiting in emergency care', 'level' => 'intermediate', 'duration_hours' => 8, 'directory_name' => 'NauseaVomiting', 'subscription_level' => 'all', 'is_active' => 1, 'category_name' => 'Emergency Medicine'],
        ['title' => 'Diarrhea Assessment and Management', 'description' => 'ED evaluation, red flags, and safe disposition for acute diarrhea', 'level' => 'intermediate', 'duration_hours' => 8, 'directory_name' => 'Diarrhea', 'subscription_level' => 'all', 'is_active' => 1, 'category_name' => 'Emergency Medicine'],
        ['title' => 'Neonatal Resuscitation', 'description' => 'Step-by-step neonatal resuscitation for emergency and delivery settings', 'level' => 'intermediate', 'duration_hours' => 8, 'directory_name' => 'NeonatalResuscitation', 'subscription_level' => 'all', 'is_active' => 1, 'category_name' => 'Emergency Medicine'],
        ['title' => 'Pediatric Resuscitation', 'description' => 'Protocols for stabilizing and resuscitating critically ill children', 'level' => 'intermediate', 'duration_hours' => 8, 'directory_name' => 'PediatricResuscitation', 'subscription_level' => 'all', 'is_active' => 1, 'category_name' => 'Emergency Medicine'],
        ['title' => 'Procedural Sedation', 'description' => 'Safe sedation planning, medication choices, and monitoring for ED procedures', 'level' => 'intermediate', 'duration_hours' => 8, 'directory_name' => 'ProceduralSedation', 'subscription_level' => 'all', 'is_active' => 1, 'category_name' => 'Emergency Medicine'],
        ['title' => 'Seizures | Emergency Medicine Evaluation', 'description' => 'Course content for Seizures | Emergency Medicine Evaluation', 'level' => 'intermediate', 'duration_hours' => 8, 'directory_name' => 'Seizures', 'subscription_level' => 'all', 'is_active' => 1, 'category_name' => 'Emergency Medicine'],
        ['title' => 'Sore Throat Evaluation', 'description' => 'Rapid evaluation of pharyngitis, red flags, and appropriate treatment choices', 'level' => 'intermediate', 'duration_hours' => 8, 'directory_name' => 'SoreThroat', 'subscription_level' => 'all', 'is_active' => 1, 'category_name' => 'Emergency Medicine'],
        ['title' => 'Acute Stroke Management', 'description' => 'Recognition, imaging, and time-critical interventions for stroke patients', 'level' => 'intermediate', 'duration_hours' => 8, 'directory_name' => 'StrokeManagement', 'subscription_level' => 'all', 'is_active' => 1, 'category_name' => 'Emergency Medicine'],
        ['title' => 'Syncope Evaluation', 'description' => 'Risk stratification and ED management of patients presenting with syncope', 'level' => 'intermediate', 'duration_hours' => 8, 'directory_name' => 'Syncope', 'subscription_level' => 'all', 'is_active' => 1, 'category_name' => 'Emergency Medicine'],
        ['title' => 'Trauma Assessment', 'description' => 'Primary and secondary survey techniques for injured patients in the ED', 'level' => 'intermediate', 'duration_hours' => 8, 'directory_name' => 'TraumaAssessment', 'subscription_level' => 'all', 'is_active' => 1, 'category_name' => 'Emergency Medicine'],
        ['title' => 'Weakness Evaluation', 'description' => 'Diagnostic approach to generalized weakness and neurologic deficits in emergency care', 'level' => 'intermediate', 'duration_hours' => 8, 'directory_name' => 'Weakness', 'subscription_level' => 'all', 'is_active' => 1, 'category_name' => 'Emergency Medicine'],
        ['title' => 'Standard Lesson Template (Internal)', 'description' => 'Internal standardized lesson template for future course authors. Not for student publication.', 'level' => 'beginner', 'duration_hours' => 1, 'directory_name' => 'StandardTemplate', 'subscription_level' => 'all', 'is_active' => 0, 'category_name' => 'Templates'],
        ['title' => 'Hypertension Management', 'description' => 'The "Silent Killer": Comprehensive guide to diagnosis and management of hypertension (ACC/AHA Guidelines).', 'level' => 'beginner', 'duration_hours' => 4, 'directory_name' => 'Hypertension', 'subscription_level' => 'all', 'is_active' => 1, 'category_name' => 'Emergency Medicine'],
        ['title' => 'Allergy and Anaphylaxis', 'description' => 'Comprehensive guide to recognizing and managing Anaphylaxis, including Epinephrine administration.', 'level' => 'beginner', 'duration_hours' => 1, 'directory_name' => 'AllergyAnaphylaxis', 'subscription_level' => 'free', 'is_active' => 1, 'category_name' => 'Emergency Medicine'],
        ['title' => 'Burn Management', 'description' => 'Comprehensive management of thermal, chemical, and electrical burns, including Parkland Formula and ABA referral criteria.', 'level' => 'advanced', 'duration_hours' => 3, 'directory_name' => 'BurnManagement', 'subscription_level' => 'free', 'is_active' => 1, 'category_name' => 'Emergency Medicine'],
        ['title' => 'Aortic Dissection', 'description' => 'Critical assessment and rapid management of acute aortic dissection.', 'level' => 'advanced', 'duration_hours' => 2, 'directory_name' => 'AorticDissection', 'subscription_level' => 'free', 'is_active' => 1, 'category_name' => 'Emergency Medicine'],
        ['title' => 'Acute Coronary Syndrome', 'description' => 'Recognition, risk stratification, and early emergency management of acute coronary syndrome.', 'level' => 'advanced', 'duration_hours' => 3, 'directory_name' => 'AcuteCoronarySyndrome', 'subscription_level' => 'free', 'is_active' => 1, 'category_name' => 'Emergency Medicine'],
        ['title' => 'Hajj Heat-Related Illnesses', 'description' => 'Heat exhaustion, heatstroke, dehydration, and field response planning for Hajj pilgrims and frontline teams.', 'level' => 'advanced', 'duration_hours' => 2, 'directory_name' => 'HajjHeatIllnesses', 'subscription_level' => 'free', 'is_active' => 1, 'category_name' => 'Mass Gathering Medicine'],
        ['title' => 'Hajj Cardiovascular Emergencies', 'description' => 'Pilgrimage-focused recognition and early management of chest pain, heart failure, syncope, and arrhythmia risk during Hajj.', 'level' => 'advanced', 'duration_hours' => 2, 'directory_name' => 'HajjCardiovascularEmergencies', 'subscription_level' => 'free', 'is_active' => 1, 'category_name' => 'Mass Gathering Medicine'],
        ['title' => 'Hajj Respiratory Infection Control', 'description' => 'Vaccination, masking, asthma optimization, pneumonia recognition, and respiratory triage for Hajj mass-gathering care.', 'level' => 'intermediate', 'duration_hours' => 2, 'directory_name' => 'HajjRespiratoryInfectionControl', 'subscription_level' => 'free', 'is_active' => 1, 'category_name' => 'Mass Gathering Medicine'],
        ['title' => 'Hajj Crowd Trauma and First Response', 'description' => 'First response for falls, sprains, nosebleeds, hypoglycemia, crush risk, and escalation during Hajj movement.', 'level' => 'intermediate', 'duration_hours' => 2, 'directory_name' => 'HajjCrowdTraumaFirstResponse', 'subscription_level' => 'free', 'is_active' => 1, 'category_name' => 'Mass Gathering Medicine'],
        ['title' => 'Fever in Adult', 'description' => 'Fever assessment and treatment in emergency department', 'level' => 'beginner', 'duration_hours' => 4, 'directory_name' => 'AdultFever', 'subscription_level' => 'all', 'is_active' => 1, 'category_name' => 'Emergency Medicine'],
    ];

    echo '<p>Courses table import/upsert started...</p>';

    // Deactivate stale slugs that were wrongly inserted before
    $legacySlugs = ['feverinadult', 'Seizure', 'mybackhurts', 'rrr', 'testnewname'];
    $placeholders = implode(',', array_fill(0, count($legacySlugs), '?'));
    $db->prepare("UPDATE courses SET is_active = 0 WHERE directory_name IN ($placeholders)")->execute($legacySlugs);
    echo '<p>✅ Stale slugs deactivated.</p>';

    $courseColumns = getCoursesTableColumns($db);
    $hasCategoryId = isset($courseColumns['category_id']);

    // Ensure Mass Gathering Medicine category exists
    try {
        $db->prepare("INSERT IGNORE INTO categories (name, slug, description, icon, color, is_active, display_order) VALUES (?, ?, ?, ?, ?, ?, ?)")
           ->execute(['Mass Gathering Medicine', 'mass-gathering-medicine', 'Courses specialized for pilgrims, crowds, and large events.', 'fa-people-group', '#10B981', 1, 10]);
    } catch (Exception $e) {
        // Table might not exist yet, or other issue - ignore as we have fallbacks
    }

    $categories = loadCourseCategories($db);

    $selectExisting = $db->prepare("
        SELECT id, is_active, created_at, updated_at
        FROM courses
        WHERE directory_name = ?
        ORDER BY id ASC
    ");

    if ($hasCategoryId) {
        $insertCourse = $db->prepare("
            INSERT INTO courses (
                title, description, instructor_id, category, category_id, level,
                duration_hours, price, currency, directory_name, subscription_level,
                is_free, course_order, is_active, created_at, updated_at
            ) VALUES (
                ?, ?, 1, ?, ?, ?, ?, 0.00, 'USD', ?, ?, ?, 0, ?, NOW(), NOW()
            )
        ");

        $updateCourse = $db->prepare("
            UPDATE courses
            SET title = ?,
                description = ?,
                category = ?,
                category_id = ?,
                level = ?,
                duration_hours = ?,
                subscription_level = ?,
                is_free = ?,
                is_active = ?,
                updated_at = NOW()
            WHERE id = ?
        ");
    } else {
        $insertCourse = $db->prepare("
            INSERT INTO courses (
                title, description, instructor_id, category, level,
                duration_hours, price, currency, directory_name, subscription_level,
                is_free, course_order, is_active, created_at, updated_at
            ) VALUES (
                ?, ?, 1, ?, ?, ?, 0.00, 'USD', ?, ?, ?, 0, ?, NOW(), NOW()
            )
        ");

        $updateCourse = $db->prepare("
            UPDATE courses
            SET title = ?,
                description = ?,
                category = ?,
                level = ?,
                duration_hours = ?,
                subscription_level = ?,
                is_free = ?,
                is_active = ?,
                updated_at = NOW()
            WHERE id = ?
        ");
    }

    $inserted = 0;
    $updated = 0;
    $skippedMissingDirectories = 0;
    $skippedDuplicateRows = 0;

    $db->beginTransaction();

    foreach ($seeds as $seed) {
        $dirName = $seed['directory_name'];
        if (!is_dir($systemCoursesPath . $dirName)) {
            $skippedMissingDirectories++;
            continue;
        }

        $category = resolveCourseCategory($categories, $seed['category_name']);
        $categoryName = (string) ($category['name'] ?? $seed['category_name']);
        $categoryId = isset($category['id']) ? (int) $category['id'] : null;
        $isFree = $seed['subscription_level'] === 'free' ? 1 : 0;

        $selectExisting->execute([$dirName]);
        $existingRows = $selectExisting->fetchAll(PDO::FETCH_ASSOC);

        if (count($existingRows) > 1) {
            $skippedDuplicateRows++;
            echo '<p style="color: #b45309;">⚠️ Skipped ' . htmlspecialchars($dirName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . ' because duplicate rows already exist in the database. Resolve duplicates before re-running the importer.</p>';
            continue;
        }

        if (count($existingRows) === 1) {
            $existing = $existingRows[0];
            $targetIsActive = shouldPreserveManualDeactivation($existing)
                ? 0
                : (int) $seed['is_active'];

            if ($hasCategoryId) {
                $updateCourse->execute([
                    $seed['title'],
                    $seed['description'],
                    $categoryName,
                    $categoryId,
                    $seed['level'],
                    (int) $seed['duration_hours'],
                    $seed['subscription_level'],
                    $isFree,
                    $targetIsActive,
                    (int) $existing['id'],
                ]);
            } else {
                $updateCourse->execute([
                    $seed['title'],
                    $seed['description'],
                    $categoryName,
                    $seed['level'],
                    (int) $seed['duration_hours'],
                    $seed['subscription_level'],
                    $isFree,
                    $targetIsActive,
                    (int) $existing['id'],
                ]);
            }

            $updated++;
            continue;
        }

        if ($hasCategoryId) {
            $insertCourse->execute([
                $seed['title'],
                $seed['description'],
                $categoryName,
                $categoryId,
                $seed['level'],
                (int) $seed['duration_hours'],
                $dirName,
                $seed['subscription_level'],
                $isFree,
                (int) $seed['is_active'],
            ]);
        } else {
            $insertCourse->execute([
                $seed['title'],
                $seed['description'],
                $categoryName,
                $seed['level'],
                (int) $seed['duration_hours'],
                $dirName,
                $seed['subscription_level'],
                $isFree,
                (int) $seed['is_active'],
            ]);
        }

        $inserted++;
    }

    $db->commit();

    echo '<p style="color: green;">✅ <strong>SUCCESS!</strong> Inserted ' . $inserted . ' and updated ' . $updated . ' course records.</p>';
    echo '<p>Skipped missing directories: ' . $skippedMissingDirectories . '</p>';
    echo '<p>Skipped duplicate slug groups: ' . $skippedDuplicateRows . '</p>';

} catch (Exception $e) {
    if (isset($db) && $db instanceof PDO && $db->inTransaction()) {
        $db->rollBack();
    }
    echo '<p style="color: red;">❌ Error: ' . htmlspecialchars($e->getMessage(), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</p>';
}

echo '</div>';
