<?php
require_once __DIR__ . '/config/db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: dashboard.php'); exit; }
$user = require_login();
if (!verify_csrf()) { flash('error', 'Invalid request token.'); header('Location: dashboard.php'); exit; }

$cid = (int)($_POST['course_id'] ?? 0);
$uid = (int)$user['uid'];
$db = pdo();

$delProg = $db->prepare('DELETE p FROM progress p INNER JOIN lessons l ON l.id = p.lesson_id WHERE p.uid = ? AND l.course_id = ?');
$delProg->execute([$uid, $cid]);

$delEnr = $db->prepare('DELETE FROM enrollments WHERE uid = ? AND course_id = ?');
$delEnr->execute([$uid, $cid]);

flash('success', 'You have left the course.');
header('Location: dashboard.php');
exit;
