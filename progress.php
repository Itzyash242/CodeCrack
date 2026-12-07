<?php
require_once __DIR__ . '/config/db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: courses.php'); exit; }
$user = require_login();
if (!verify_csrf()) { flash('error', 'Invalid request token.'); header('Location: courses.php'); exit; }

$uid = (int)$user['uid'];
$cid = (int)($_POST['course_id'] ?? 0);
$lid = (int)($_POST['lesson_id'] ?? 0);
$from = (($_POST['from'] ?? '') === 'lesson') ? 'lesson' : 'course';
$mode = (($_POST['mode'] ?? '') === 'next') ? 'next' : 'toggle';

$db = pdo();
$lStmt = $db->prepare('SELECT id, course_id, position FROM lessons WHERE id = ? AND course_id = ?');
$lStmt->execute([$lid, $cid]);
$lesson = $lStmt->fetch();

$eStmt = $db->prepare('SELECT id FROM enrollments WHERE uid = ? AND course_id = ?');
$eStmt->execute([$uid, $cid]);
if (!$lesson || !$eStmt->fetch()) {
    flash('error', 'You can only update lessons of courses you are enrolled in.');
    header('Location: courses.php');
    exit;
}

$pChk = $db->prepare('SELECT id FROM progress WHERE uid = ? AND lesson_id = ?');
$pChk->execute([$uid, $lid]);
$already = (bool)$pChk->fetch();

$addDone = function () use ($db, $uid, $lid): void {
    $ins = $db->prepare('INSERT IGNORE INTO progress (uid, lesson_id) VALUES (?, ?)');
    $ins->execute([$uid, $lid]);
};

$isCourseComplete = function () use ($db, $uid, $cid): bool {
    $tStmt = $db->prepare('SELECT COUNT(*) FROM lessons WHERE course_id = ?');
    $tStmt->execute([$cid]);
    $total = (int)$tStmt->fetchColumn();
    if ($total <= 0) return false;
    $dStmt = $db->prepare('SELECT COUNT(*) FROM progress p INNER JOIN lessons l ON l.id = p.lesson_id WHERE p.uid = ? AND l.course_id = ?');
    $dStmt->execute([$uid, $cid]);
    return (int)$dStmt->fetchColumn() >= $total;
};

if ($mode === 'next') {
    if (!$already) $addDone();
    if ($isCourseComplete()) {
        flash('success', 'Congratulations! You completed the course. Your certificate is ready.');
        header('Location: certificate.php?course=' . $cid);
        exit;
    }
    $nxtStmt = $db->prepare('SELECT id FROM lessons WHERE course_id = ? AND position > ? ORDER BY position ASC, id ASC LIMIT 1');
    $nxtStmt->execute([$cid, (int)$lesson['position']]);
    $nxt = (int)($nxtStmt->fetchColumn() ?: 0);
    if ($nxt <= 0) {
        $remStmt = $db->prepare('SELECT l.id FROM lessons l WHERE l.course_id = ? AND NOT EXISTS (SELECT 1 FROM progress p WHERE p.uid = ? AND p.lesson_id = l.id) ORDER BY l.position ASC, l.id ASC LIMIT 1');
        $remStmt->execute([$cid, $uid]);
        $nxt = (int)($remStmt->fetchColumn() ?: 0);
    }
    header('Location: ' . ($nxt > 0 ? 'lesson.php?id=' . $nxt : 'course.php?id=' . $cid . '#lessons'));
    exit;
}

if ($already) {
    $del = $db->prepare('DELETE FROM progress WHERE uid = ? AND lesson_id = ?');
    $del->execute([$uid, $lid]);
} else {
    $addDone();
}

if (!$already && $isCourseComplete()) {
    flash('success', 'Congratulations! You completed the course. Your certificate is ready.');
    header('Location: certificate.php?course=' . $cid);
    exit;
}

header('Location: ' . ($from === 'lesson' ? 'lesson.php?id=' . $lid : 'course.php?id=' . $cid . '#lessons'));
exit;
