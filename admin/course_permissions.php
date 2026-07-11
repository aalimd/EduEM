<?php
/** @note PHP 8.4+ runtime target (EduBasic modernization) */
require_once '../includes/auth.php';
checkRole('admin');
header('Location: course_plan_assignment.php?tab=plan');
exit;
