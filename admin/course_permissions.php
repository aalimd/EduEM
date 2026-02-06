<?php
require_once '../includes/auth.php';
checkRole('admin');
header('Location: course_plan_assignment.php?tab=plan');
exit;
