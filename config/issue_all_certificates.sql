-- Issue certificates for all completed courses
-- This script will create certificate records for all completed enrollments

INSERT INTO certificates_issued (
    certificate_number,
    user_id,
    course_id,
    enrollment_id,
    student_name,
    course_title,
    course_category,
    course_level,
    completion_date,
    verification_code
)
SELECT 
    CONCAT('CERT-', LPAD(e.course_id, 4, '0'), '-', LPAD(e.student_id, 6, '0'), '-', DATE_FORMAT(NOW(), '%Y%m%d'), '-', LPAD(FLOOR(RAND() * 10000), 4, '0')) as certificate_number,
    e.student_id as user_id,
    e.course_id,
    e.id as enrollment_id,
    CONCAT(u.first_name, ' ', u.last_name) as student_name,
    c.title as course_title,
    c.category as course_category,
    c.level as course_level,
    COALESCE(e.completion_date, NOW()) as completion_date,
    MD5(CONCAT(e.id, e.student_id, e.course_id, RAND())) as verification_code
FROM enrollments e
JOIN users u ON e.student_id = u.id
JOIN courses c ON e.course_id = c.id
LEFT JOIN certificates_issued ci ON ci.user_id = e.student_id AND ci.course_id = e.course_id
WHERE e.completion_status = 'completed'
AND ci.id IS NULL;

-- Show results
SELECT 
    COUNT(*) as total_certificates_issued,
    COUNT(DISTINCT user_id) as students_with_certificates
FROM certificates_issued;
