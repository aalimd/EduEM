<?php
/**
 * Course Data Importer
 * Populates the courses table with default data if empty.
 */

require_once 'config/env.php';
require_once 'config/db.php';

// Simple styling
echo '<div style="font-family: sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; border: 1px solid #ccc; border-radius: 8px; background: #f9f9f9;">';
echo '<h2 style="color: #333;">Course Data Importer</h2>';

try {
    $db = getDB();
    if (!$db) {
        throw new Exception("Could not connect to database.");
    }

    echo '<p>✅ Database connection successful.</p>';

    // 1. Check if table is empty
    $stmt = $db->query("SELECT COUNT(*) FROM courses");
    $count = $stmt->fetchColumn();

    if ($count > 0) {
        echo '<p style="color: orange;">⚠️ The courses table is NOT empty (contains ' . $count . ' rows).</p>';
        echo '<p>To prevent duplicate errors or ID conflicts, this script will <strong>NOT</strong> run.</p>';
        echo '<p>If you intended to reset data, please truncate the table manually first.</p>';
    } else {
        echo '<p>Courses table is empty. Starting import...</p>';

        $sql = "INSERT INTO `courses` (`id`, `title`, `description`, `instructor_id`, `category`, `level`, `duration_hours`, `price`, `currency`, `directory_name`, `subscription_level`, `is_free`, `course_order`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Abdominal Pain Management', 'Comprehensive course on abdominal pain assessment and management in emergency settings', 1, 'Emergency Medicine', 'intermediate', 8, 0.00, 'USD', 'AbdominalPain', 'all', 0, 0, 1, '2025-09-23 21:58:32', '2025-12-06 13:31:49'),
(2, 'Airway Management', 'Advanced airway management techniques for emergency medical personnel', 1, 'Emergency Medicine', 'advanced', 12, 0.00, 'USD', 'Airway', 'all', 0, 0, 1, '2025-09-23 21:58:32', '2025-12-06 13:31:49'),
(3, 'Altered Mental Status', 'Assessment and management of patients with altered mental status', 1, 'Emergency Medicine', 'intermediate', 6, 0.00, 'USD', 'AlteredMentalStatus', 'all', 0, 0, 1, '2025-09-23 21:58:32', '2025-12-06 13:31:49'),
(4, 'Chest Pain Evaluation', 'Systematic approach to chest pain evaluation in emergency department', 1, 'Emergency Medicine', 'intermediate', 10, 0.00, 'USD', 'ChestPain', 'all', 0, 0, 1, '2025-09-23 21:58:32', '2025-12-06 13:31:49'),
(5, 'DKA Management', 'Diabetic ketoacidosis diagnosis and treatment protocols', 1, 'Emergency Medicine', 'advanced', 8, 0.00, 'USD', 'DKA', 'all', 0, 0, 1, '2025-09-23 21:58:32', '2025-12-06 13:31:49'),
(6, 'Female Pelvic Pain', 'Gynecological emergencies and pelvic pain management', 1, 'Emergency Medicine', 'intermediate', 6, 0.00, 'USD', 'FemalePain', 'all', 1, 0, 1, '2025-09-23 21:58:32', '2025-12-06 13:31:49'),
(7, 'Fever in Adults', 'Fever evaluation and management in adult patients', 1, 'Emergency Medicine', 'beginner', 4, 0.00, 'USD', 'feverinadult', 'all', 1, 0, 0, '2025-09-23 21:58:32', '2025-12-06 13:31:49'),
(8, 'Headache Assessment', 'Primary and secondary headache evaluation in emergency settings', 1, 'Emergency Medicine', 'intermediate', 5, 0.00, 'USD', 'Headache', 'all', 1, 0, 1, '2025-09-23 21:58:32', '2025-12-06 13:31:49'),
(9, 'Medical Ventilatory Management', 'Mechanical ventilation principles and management', 1, 'Emergency Medicine', 'advanced', 15, 0.00, 'USD', 'MV', 'all', 1, 0, 1, '2025-09-23 21:58:32', '2025-12-06 13:31:49'),
(10, 'Neuroresuscitation', 'Neurological emergencies and resuscitation protocols', 1, 'Emergency Medicine', 'advanced', 20, 0.00, 'USD', 'Neuroresuscitation', 'all', 1, 0, 1, '2025-09-23 21:58:32', '2025-12-06 13:31:49'),
(11, 'Pain Management', 'Acute pain management strategies in emergency medicine', 1, 'Emergency Medicine', 'intermediate', 7, 0.00, 'USD', 'PainManagement', 'all', 1, 0, 1, '2025-09-23 21:58:32', '2025-12-06 13:31:49'),
(12, 'Comprehensive Resuscitation', 'Comprehensive Resuscitation for different scenarios', 1, 'Emergency Medicine', 'advanced', 8, 0.00, 'USD', 'Resuscitation', 'all', 1, 0, 1, '2025-09-23 21:58:32', '2025-12-12 21:12:47'),
(13, 'Seizure Management', 'Seizure assessment and treatment in emergency department', 1, 'Emergency Medicine', 'intermediate', 6, 0.00, 'USD', 'Seizure', 'all', 1, 0, 0, '2025-09-23 21:58:32', '2025-12-06 13:31:49'),
(14, 'Sepsis Recognition', 'Early sepsis identification and management', 1, 'Emergency Medicine', 'advanced', 10, 0.00, 'USD', 'Sepsis', 'all', 1, 0, 1, '2025-09-23 21:58:32', '2025-12-06 13:31:49'),
(15, 'Shock Management', 'Different types of shock and their management', 1, 'Emergency Medicine', 'advanced', 12, 0.00, 'USD', 'Shock', 'all', 1, 0, 1, '2025-09-23 21:58:32', '2025-12-06 13:31:49'),
(16, 'Shortness of Breath', 'Acute dyspnea assessment and treatment', 1, 'Emergency Medicine', 'intermediate', 8, 0.00, 'USD', 'ShortnessOfBreath', 'all', 1, 0, 1, '2025-09-23 21:58:32', '2025-12-06 13:31:49'),
(17, 'Trauma Resuscitation', 'Initial trauma assessment and resuscitation', 1, 'Emergency Medicine', 'advanced', 18, 0.00, 'USD', 'TraumaResus', 'all', 1, 0, 1, '2025-09-23 21:58:32', '2025-12-06 13:31:49'),
(18, 'Vaginal Bleeding', 'Management of vaginal bleeding in emergency settings', 1, 'Emergency Medicine', 'intermediate', 5, 0.00, 'USD', 'VaginalBleeding', 'all', 1, 0, 1, '2025-09-23 21:58:32', '2025-12-06 13:31:49'),
(19, 'Back Pain', 'Approach toBack Pain in ED', 1, 'Emergency Medicine', 'beginner', 0, 0.00, 'USD', 'BackPain', 'all', 1, 0, 1, '2025-09-24 00:53:55', '2025-12-06 13:31:49'),
(20, 'Fever in Adult', '', 1, 'Emergency Medicine', 'beginner', 0, 0.00, 'USD', 'AdultFever', 'all', 1, 0, 1, '2025-09-24 01:21:02', '2025-12-06 13:31:49'),
(21, 'Back Pain Management Strategies', 'Course content for Back Pain Management Strategies', 1, 'Emergency Medicine', 'intermediate', 8, 0.00, 'USD', 'BackPainManagement', 'all', 1, 0, 1, '2025-11-10 20:09:00', '2025-12-06 13:31:49'),
(22, 'Blood Component Therapy', 'Course content for Blood Component Therapy', 1, 'Emergency Medicine', 'intermediate', 8, 0.00, 'USD', 'BloodComponents', 'all', 1, 0, 1, '2025-11-10 20:09:00', '2025-12-06 13:31:49'),
(23, 'Brain Resuscitation Strategies', 'Course content for Brain Resuscitation Strategies', 1, 'Emergency Medicine', 'intermediate', 8, 0.00, 'USD', 'BrainResuscitation', 'all', 1, 0, 1, '2025-11-10 20:09:00', '2025-12-06 13:31:49'),
(24, 'Cardiac Resuscitation Essentials', 'Course content for Cardiac Resuscitation Essentials', 1, 'Emergency Medicine', 'intermediate', 8, 0.00, 'USD', 'CardiacResuscitation', 'all', 1, 0, 1, '2025-11-10 20:09:00', '2025-12-06 13:31:49'),
(25, 'Confusion Management', 'Course content for Confusion Management', 1, 'Emergency Medicine', 'intermediate', 8, 0.00, 'USD', 'Confusion', 'all', 1, 0, 1, '2025-11-10 20:09:00', '2025-12-06 13:31:49'),
(26, 'Cyanosis Management', 'Course content for Cyanosis Management', 1, 'Emergency Medicine', 'intermediate', 8, 0.00, 'USD', 'Cyanosis', 'all', 1, 0, 1, '2025-11-10 20:09:00', '2025-12-06 13:31:49'),
(27, 'Emergency Altered Mental Status', 'Course content for Emergency Altered Mental Status', 1, 'Emergency Medicine', 'intermediate', 8, 0.00, 'USD', 'DepressedConsciousness', 'all', 1, 0, 1, '2025-11-10 20:09:00', '2025-12-06 13:31:49'),
(28, 'Emergency Diplopia Evaluation', 'Course content for Emergency Diplopia Evaluation', 1, 'Emergency Medicine', 'intermediate', 8, 0.00, 'USD', 'Diplopia', 'all', 1, 0, 1, '2025-11-10 20:09:00', '2025-12-06 13:31:49'),
(29, 'DizzinessVertigo Management', 'Course content for DizzinessVertigo Management', 1, 'Emergency Medicine', 'intermediate', 8, 0.00, 'USD', 'DizzinessVertigo', 'all', 0, 0, 1, '2025-11-10 20:09:00', '2025-12-06 13:31:49'),
(30, 'Dyspnea Management', 'Course content for Dyspnea Management', 1, 'Emergency Medicine', 'intermediate', 8, 0.00, 'USD', 'Dyspnea', 'all', 1, 0, 1, '2025-11-10 20:09:00', '2025-12-06 13:31:49'),
(31, 'Hemoptysis Management', 'Course content for Hemoptysis Management', 1, 'Emergency Medicine', 'intermediate', 8, 0.00, 'USD', 'Hemoptysis', 'all', 1, 0, 1, '2025-11-10 20:09:00', '2025-12-06 13:31:49'),
(32, 'Jaundice Management', 'Course content for Jaundice Management', 1, 'Emergency Medicine', 'intermediate', 8, 0.00, 'USD', 'Jaundice', 'all', 1, 0, 1, '2025-11-10 20:09:00', '2025-12-06 13:31:49'),
(33, 'Patient Monitoring Essentials', 'Guide to continuous monitoring, vital trends, and early warning in emergency patients', 1, 'Emergency Medicine', 'intermediate', 8, 0.00, 'USD', 'MonitoringPatient', 'all', 1, 0, 1, '2025-11-10 20:09:00', '2025-12-06 23:06:45'),
(34, 'Nausea and Vomiting Management', 'Assessment and treatment pathways for nausea and vomiting in emergency care', 1, 'Emergency Medicine', 'intermediate', 8, 0.00, 'USD', 'NauseaVomiting', 'all', 1, 0, 1, '2025-11-10 20:09:00', '2025-12-06 23:06:45'),
(35, 'Neonatal Resuscitation', 'Step-by-step neonatal resuscitation for emergency and delivery settings', 1, 'Emergency Medicine', 'intermediate', 8, 0.00, 'USD', 'NeonatalResuscitation', 'all', 1, 0, 1, '2025-11-10 20:09:00', '2025-12-06 23:06:45'),
(36, 'Pediatric Resuscitation', 'Protocols for stabilizing and resuscitating critically ill children', 1, 'Emergency Medicine', 'intermediate', 8, 0.00, 'USD', 'PediatricResuscitation', 'all', 1, 0, 1, '2025-11-10 20:09:00', '2025-12-06 23:06:45'),
(37, 'Procedural Sedation', 'Safe sedation planning, medication choices, and monitoring for ED procedures', 1, 'Emergency Medicine', 'intermediate', 8, 0.00, 'USD', 'ProceduralSedation', 'all', 1, 0, 1, '2025-11-10 20:09:00', '2025-12-06 23:06:45'),
(38, 'Seizures | Emergency Medicine Evaluation', 'Course content for Seizures | Emergency Medicine Evaluation', 1, 'Emergency Medicine', 'intermediate', 8, 0.00, 'USD', 'Seizures', 'all', 1, 0, 1, '2025-11-10 20:09:00', '2025-12-06 13:31:49'),
(39, 'Sore Throat Evaluation', 'Rapid evaluation of pharyngitis, red flags, and appropriate treatment choices', 1, 'Emergency Medicine', 'intermediate', 8, 0.00, 'USD', 'SoreThroat', 'all', 1, 0, 1, '2025-11-10 20:09:00', '2025-12-06 23:06:45'),
(40, 'Acute Stroke Management', 'Recognition, imaging, and time-critical interventions for stroke patients', 1, 'Emergency Medicine', 'intermediate', 8, 0.00, 'USD', 'StrokeManagement', 'all', 1, 0, 1, '2025-11-10 20:09:00', '2025-12-06 23:06:45'),
(41, 'Syncope Evaluation', 'Risk stratification and ED management of patients presenting with syncope', 1, 'Emergency Medicine', 'intermediate', 8, 0.00, 'USD', 'Syncope', 'all', 1, 0, 1, '2025-11-10 20:09:00', '2025-12-06 23:06:45'),
(42, 'Trauma Assessment', 'Primary and secondary survey techniques for injured patients in the ED', 1, 'Emergency Medicine', 'intermediate', 8, 0.00, 'USD', 'TraumaAssessment', 'all', 1, 0, 1, '2025-11-10 20:09:00', '2025-12-06 23:06:45'),
(43, 'Weakness Evaluation', 'Diagnostic approach to generalized weakness and neurologic deficits in emergency care', 1, 'Emergency Medicine', 'intermediate', 8, 0.00, 'USD', 'Weakness', 'all', 1, 0, 1, '2025-11-10 20:09:00', '2025-12-06 23:06:45'),
(44, 'Back Pain Management', 'Course content for Back Pain Management', 1, 'Emergency Medicine', 'intermediate', 8, 0.00, 'USD', 'mybackhurts', 'all', 1, 0, 0, '2025-11-10 20:09:00', '2025-12-06 13:31:49'),
(45, 'Respiratory Rate & Rhythm', 'Course content for Respiratory Rate & Rhythm', 1, 'Emergency Medicine', 'intermediate', 8, 0.00, 'USD', 'rrr', 'all', 1, 0, 0, '2025-11-10 20:09:00', '2025-12-06 13:31:49'),
(46, 'Medical Education Course', 'Course content for Medical Education Course', 1, 'Emergency Medicine', 'intermediate', 8, 0.00, 'USD', 'testnewname', 'all', 1, 0, 0, '2025-11-10 20:09:00', '2025-12-06 13:31:49'),
(47, 'Standard Lesson Template', 'Baseline standardized lesson template for all future courses.', 1, 'Templates', 'beginner', 1, 0.00, 'USD', 'StandardTemplate', 'all', 0, 0, 0, '2025-12-05 03:30:34', '2025-12-06 13:31:49'),
(48, 'Hypertension Management', 'The \"Silent Killer\": Comprehensive guide to diagnosis and management of hypertension (ACC/AHA Guidelines).', 1, NULL, 'beginner', NULL, 0.00, 'USD', 'Hypertension', 'all', 1, 0, 1, '2025-12-07 13:59:11', '2025-12-07 13:59:11'),
(49, 'Allergy and Anaphylaxis', 'Comprehensive guide to recognizing and managing Anaphylaxis, including Epinephrine administration.', 1, 'Emergency Medicine', 'beginner', 1, 0.00, 'USD', 'AllergyAnaphylaxis', 'free', 1, 0, 1, '2026-03-30 00:00:00', '2026-03-30 00:00:00'),
(50, 'Burn Management', 'Comprehensive management of thermal, chemical, and electrical burns, including Parkland Formula and ABA referral criteria.', 1, 'Emergency Medicine', 'advanced', 3, 0.00, 'USD', 'BurnManagement', 'free', 1, 0, 1, '2026-03-30 00:00:00', '2026-03-30 00:00:00'),
(51, 'Aortic Dissection', 'Critical assessment and rapid management of acute aortic dissection.', 1, 'Emergency Medicine', 'advanced', 2, 0.00, 'USD', 'AorticDissection', 'free', 1, 0, 1, '2026-03-30 00:00:00', '2026-03-30 00:00:00'),
(52, 'Acute Coronary Syndrome', 'Recognition, risk stratification, and early emergency management of acute coronary syndrome.', 1, 'Emergency Medicine', 'advanced', 3, 0.00, 'USD', 'AcuteCoronarySyndrome', 'free', 1, 0, 1, '2026-04-01 00:00:00', '2026-04-01 00:00:00');";

        $db->exec($sql);
        echo '<p style="color: green;">✅ <strong>SUCCESS!</strong> Imported ' . $db->query("SELECT COUNT(*) FROM courses")->fetchColumn() . ' courses.</p>';

        // Fix Auto Increment
        $db->exec("ALTER TABLE courses AUTO_INCREMENT = 53");
        echo '<p>✅ AUTO_INCREMENT reset to 53.</p>';
    }

    echo '<hr>';
    echo '<p style="color: blue;"><strong>Next Step:</strong></p>';
    echo '<ul>';
    echo '<li>Check your dashboard again. Courses should be visible.</li>';
    echo '<li><strong>DELETE this file</strong> (`import_courses.php`) immediately for security.</li>';
    echo '</ul>';

} catch (PDOException $e) {
    echo '<p style="color: red;">❌ Database Error: ' . htmlspecialchars($e->getMessage()) . '</p>';
} catch (Exception $e) {
    echo '<p style="color: red;">❌ Error: ' . htmlspecialchars($e->getMessage()) . '</p>';
}

echo '</div>';
