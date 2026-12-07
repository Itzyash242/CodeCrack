<?php
require_once __DIR__ . '/config/db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: courses.php'); exit; }
$user = require_login();
if (!verify_csrf()) { flash('error', 'Invalid request token.'); header('Location: courses.php'); exit; }

$cid = (int)($_POST['course_id'] ?? 0);
$db = pdo();

$cStmt = $db->prepare('SELECT id FROM courses WHERE id = ?');
$cStmt->execute([$cid]);
if (!$cStmt->fetch()) {
    flash('info', 'That course does not exist.');
    header('Location: courses.php');
    exit;
}

$chk = $db->prepare('SELECT id FROM enrollments WHERE uid = ? AND course_id = ?');
$chk->execute([(int)$user['uid'], $cid]);
if ($chk->fetch()) {
    flash('info', 'You are already enrolled in this course.');
    header('Location: course.php?id=' . $cid);
    exit;
}

$ins = $db->prepare('INSERT INTO enrollments (uid, course_id) VALUES (?, ?)');
$ins->execute([(int)$user['uid'], $cid]);

$firstStmt = $db->prepare('SELECT id FROM lessons WHERE course_id = ? ORDER BY position ASC, id ASC LIMIT 1');
$firstStmt->execute([$cid]);
$firstId = (int)($firstStmt->fetchColumn() ?: 0);

flash('success', 'You are enrolled. Lesson 1 is ready.');
header('Location: ' . ($firstId > 0 ? 'lesson.php?id=' . $firstId : 'course.php?id=' . $cid));
exit;
