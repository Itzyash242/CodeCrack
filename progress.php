<?php
include 'dbconfig.php';
require_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('dashboard.php');
csrf_check();
$cid = (int)($_POST['course_id'] ?? 0);
$lid = (int)($_POST['lesson_id'] ?? 0);
$uid = (int)$_SESSION['uid'];

// The lesson must belong to the course and the user must be enrolled in it.
$valid = db_value("SELECT 1 FROM lessons l JOIN enrollments e ON e.course_id=l.course_id WHERE l.id=? AND l.course_id=? AND e.uid=?", 'iii', $lid, $cid, $uid);
if (!$valid) { flash('error', 'You can only update lessons of courses you are enrolled in.'); redirect('courses.php'); }

if (db_value("SELECT 1 FROM lesson_progress WHERE uid=? AND lesson_id=?", 'ii', $uid, $lid)) {
    $st = mysqli_prepare($con, "DELETE FROM lesson_progress WHERE uid=? AND lesson_id=?");
} else {
    $st = mysqli_prepare($con, "INSERT INTO lesson_progress (uid, lesson_id) VALUES (?, ?)");
}
mysqli_stmt_bind_param($st, "ii", $uid, $lid);
mysqli_stmt_execute($st);
redirect('course.php?id=' . $cid . '#lessons');
