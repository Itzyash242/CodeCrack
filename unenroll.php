<?php
include 'dbconfig.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('dashboard.php');
csrf_check();
$cid = (int)($_POST['course_id'] ?? 0);
$uid = (int)$_SESSION['uid'];
$st = mysqli_prepare($con, "DELETE lp FROM lesson_progress lp JOIN lessons l ON l.id=lp.lesson_id WHERE lp.uid=? AND l.course_id=?");
mysqli_stmt_bind_param($st, "ii", $uid, $cid);
mysqli_stmt_execute($st);
$st = mysqli_prepare($con, "DELETE FROM enrollments WHERE uid=? AND course_id=?");
mysqli_stmt_bind_param($st, "ii", $uid, $cid);
mysqli_stmt_execute($st);
flash('success', 'You have left the course.');
redirect('dashboard.php');
