<?php
include 'dbconfig.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('courses.php');
csrf_check();
$cid = (int)($_POST['course_id'] ?? 0);
$st = mysqli_prepare($con, "INSERT IGNORE INTO enrollments (uid, course_id) SELECT ?, id FROM courses WHERE id=?");
mysqli_stmt_bind_param($st, "ii", $_SESSION['uid'], $cid);
mysqli_stmt_execute($st);
if (mysqli_stmt_affected_rows($st) > 0) {
    flash('success', 'You are enrolled. Start with the first lesson below.');
    redirect('course.php?id=' . $cid);
}
flash('info', is_enrolled($_SESSION['uid'], $cid) ? 'You are already enrolled in this course.' : 'That course does not exist.');
redirect($cid ? 'course.php?id=' . $cid : 'courses.php');
