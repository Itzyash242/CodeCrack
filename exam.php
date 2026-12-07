<?php
require_once __DIR__ . '/config/db.php';
$user = require_login();
$uid = (int)$user['uid'];
$cid = (int)($_GET['course'] ?? 0);
$db = pdo();

$cStmt = $db->prepare('SELECT * FROM courses WHERE id = ?');
$cStmt->execute([$cid]);
$course = $cStmt->fetch();

$qStmt = $db->prepare('SELECT * FROM final_exams WHERE course_id = ? ORDER BY q_index ASC, id ASC');
$qStmt->execute([$cid]);
$rawQs = $qStmt->fetchAll();

if (!$course || !$rawQs) {
    require __DIR__ . '/404.php';
    exit;
}

$qs = [];
foreach ($rawQs as $rq) {
    $opts = json_decode((string)$rq['options_json'], true);
    $qs[] = [
        'q' => $rq['question'],
        'options' => is_array($opts) ? $opts : [],
        'answer' => (int)$rq['answer_idx'],
    ];
}

$eStmt = $db->prepare('SELECT id FROM enrollments WHERE uid = ? AND course_id = ?');
$eStmt->execute([$uid, $cid]);
$enrolled = (bool)$eStmt->fetch();

$tStmt = $db->prepare('SELECT COUNT(*) FROM lessons WHERE course_id = ?');
$tStmt->execute([$cid]);
$totalLessons = (int)$tStmt->fetchColumn();

$dStmt = $db->prepare('SELECT COUNT(*) FROM progress p INNER JOIN lessons l ON l.id = p.lesson_id WHERE p.uid = ? AND l.course_id = ?');
$dStmt->execute([$uid, $cid]);
$doneLessons = (int)$dStmt->fetchColumn();

if (!$enrolled || $totalLessons <= 0 || $doneLessons < $totalLessons) {
    flash('info', 'Complete all 5 lessons to unlock the final exam.');
    header('Location: course.php?id=' . $cid . '#lessons');
    exit;
}

$result = null;
$missingMsg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        flash('error', 'Invalid request token.');
        header('Location: exam.php?course=' . $cid);
        exit;
    }
    $answers = [];
    $missing = 0;
    $score = 0;
    foreach ($qs as $i => $q) {
        $fieldName = 'q' . $i;
        if (!isset($_POST[$fieldName]) || $_POST[$fieldName] === '') {
            $answers[] = -1;
            $missing++;
        } else {
            $val = (int)$_POST[$fieldName];
            $answers[] = $val;
            if ($val === (int)$q['answer']) $score++;
        }
    }
    if ($missing > 0) {
        $missingMsg = 'Please answer all questions (' . $missing . ' left).';
    } else {
        $passed = ($score >= PASS_MARK) ? 1 : 0;
        $ins = $db->prepare('INSERT INTO exam_attempts (uid, course_id, score, total, passed, answers_json) VALUES (?, ?, ?, ?, ?, ?)');
        $ins->execute([$uid, $cid, $score, count($qs), $passed, json_encode($answers)]);
        $result = [
            'score' => $score,
            'total' => count($qs),
            'passed' => (bool)$passed,
            'answers' => $answers,
        ];
    }
}

$pageTitle = 'Final exam - ' . $course['title'];
require __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="wrap">
    <p class="crumbs"><a href="courses.php">Courses</a> / <a href="course.php?id=<?= $cid ?>"><?= e($course['title']) ?></a> / Final exam</p>
    <h1>Final exam: <?= e($course['title']) ?></h1>

    <?php if ($result): ?>
      <?php $pct = pct_of((int)$result['score'], (int)$result['total']); ?>
      <div class="panel stack">
        <h2><?= $result['passed'] ? 'Passed' : 'Not passed yet' ?>: <?= (int)$result['score'] ?> / <?= (int)$result['total'] ?> (<?= $pct ?>%)</h2>
        <p class="muted" style="margin:0"><?= $result['passed'] ? 'Great work. Your certificate is ready.' : 'You need ' . PASS_MARK . ' correct answers to pass. Review the lessons and try again.' ?></p>
        <div class="actions">
          <?php if ($result['passed']): ?>
            <a class="btn" href="certificate.php?course=<?= $cid ?>">View certificate</a>
          <?php else: ?>
            <a class="btn" href="exam.php?course=<?= $cid ?>">Retake exam</a>
          <?php endif; ?>
          <a class="btn btn-ghost" href="course.php?id=<?= $cid ?>">Back to course</a>
        </div>
      </div>
      <h2>Review</h2>
      <?php foreach ($qs as $i => $q): ?>
        <?php $chosen = $result['answers'][$i] ?? -1; $ok = ($chosen === (int)$q['answer']); $correctText = $q['options'][(int)$q['answer']] ?? ''; $chosenText = $q['options'][$chosen] ?? 'none'; ?>
        <div class="panel" style="margin-bottom:12px">
          <p><strong><?= ($i + 1) ?>. <?= e($q['q']) ?></strong></p>
          <p class="quiz-result <?= $ok ? 'ok' : 'bad' ?>">
            <?= $ok ? 'Correct: ' : 'Your answer: ' . e($chosenText) . '. Correct: ' ?><?= e($correctText) ?>
          </p>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p class="lead">10 multiple-choice questions. Pass mark: <?= PASS_MARK ?> / 10. You can retake it any time.</p>
      <form class="exam" method="post" action="exam.php?course=<?= $cid ?>">
        <?= csrf_field() ?>
        <?php foreach ($qs as $i => $q): ?>
          <fieldset class="panel exam-q">
            <legend><strong><?= ($i + 1) ?>. <?= e($q['q']) ?></strong></legend>
            <?php foreach ($q['options'] as $k => $opt): ?>
              <label class="exam-opt">
                <input type="radio" name="q<?= $i ?>" value="<?= (int)$k ?>">
                <span><?= e($opt) ?></span>
              </label>
            <?php endforeach; ?>
          </fieldset>
        <?php endforeach; ?>
        <p class="quiz-result bad exam-msg" role="status" aria-live="polite"><?= e($missingMsg) ?></p>
        <button class="btn" type="submit">Submit exam</button>
      </form>
    <?php endif; ?>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
