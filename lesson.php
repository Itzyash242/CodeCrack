<?php
require_once __DIR__ . '/config/db.php';
$user = require_login();
$uid = (int)$user['uid'];
$lid = (int)($_GET['id'] ?? 0);
$db = pdo();

$lStmt = $db->prepare('SELECT * FROM lessons WHERE id = ?');
$lStmt->execute([$lid]);
$lesson = $lStmt->fetch();
if (!$lesson) {
    require __DIR__ . '/404.php';
    exit;
}

$cid = (int)$lesson['course_id'];
$cStmt = $db->prepare('SELECT * FROM courses WHERE id = ?');
$cStmt->execute([$cid]);
$course = $cStmt->fetch();

$eStmt = $db->prepare('SELECT id FROM enrollments WHERE uid = ? AND course_id = ?');
$eStmt->execute([$uid, $cid]);
$enrolled = (bool)$eStmt->fetch();

if (!$enrolled && $user['role'] !== 'admin') {
    flash('info', 'Enroll in this course to open its lessons.');
    header('Location: course.php?id=' . $cid);
    exit;
}

$allStmt = $db->prepare('SELECT * FROM lessons WHERE course_id = ? ORDER BY position ASC, id ASC');
$allStmt->execute([$cid]);
$all = $allStmt->fetchAll();

$pStmt = $db->prepare('SELECT p.lesson_id FROM progress p INNER JOIN lessons l ON l.id = p.lesson_id WHERE p.uid = ? AND l.course_id = ?');
$pStmt->execute([$uid, $cid]);
$done = [];
foreach ($pStmt->fetchAll() as $row) $done[(int)$row['lesson_id']] = true;

$pct = pct_of(count($done), count($all));
$isDone = !empty($done[$lid]);
$complete = $enrolled && count($all) > 0 && count($done) >= count($all);

$examPassed = false;
if ($enrolled) {
    $exStmt = $db->prepare('SELECT 1 FROM exam_attempts WHERE uid = ? AND course_id = ? AND passed = 1 LIMIT 1');
    $exStmt->execute([$uid, $cid]);
    $examPassed = (bool)$exStmt->fetch();
}

$prev = null;
$next = null;
foreach ($all as $idx => $item) {
    if ((int)$item['id'] === $lid) {
        $prev = $all[$idx - 1] ?? null;
        $next = $all[$idx + 1] ?? null;
        break;
    }
}

$content = json_decode((string)($lesson['content_json'] ?? '{}'), true);
if (!is_array($content)) $content = [];
$objectives = $content['objectives'] ?? [];
$steps = $content['steps'] ?? [];
$practice = $content['practice'] ?? '';
$quiz = $content['quiz'] ?? null;

$pageTitle = $lesson['title'] . ' - ' . $course['title'];
$pageDesc = $lesson['summary'] ?: $lesson['title'];
require __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="wrap">
    <p class="crumbs"><a href="courses.php">Courses</a> / <a href="course.php?id=<?= $cid ?>"><?= e($course['title']) ?></a> / Lesson <?= (int)$lesson['position'] ?></p>
    <div class="lesson-layout">
      <article class="lesson-body">
        <p class="tag">Lesson <?= (int)$lesson['position'] ?> of <?= count($all) ?> &middot; <?= (int)$lesson['minutes'] ?> min<?= $isDone ? ' &middot; <span class="badge">Completed</span>' : '' ?></p>
        <h1><?= e($lesson['title']) ?></h1>
        <?php if (!empty($lesson['summary'])): ?>
          <p class="lead"><?= e($lesson['summary']) ?></p>
        <?php endif; ?>

        <?php if (!empty($objectives)): ?>
          <div class="panel objectives">
            <h2>What you will learn</h2>
            <ul>
              <?php foreach ($objectives as $o): ?>
                <li><?= e($o) ?></li>
              <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <?php foreach ($steps as $idx => $s): ?>
          <section class="step">
            <h2><span class="step-no"><?= $idx + 1 ?></span><?= e($s['title'] ?? '') ?></h2>
            <p><?= nl2br(e($s['text'] ?? '')) ?></p>
            <?php if (!empty($s['code'])): ?>
              <pre class="code" tabindex="0"><code><?= e($s['code']) ?></code></pre>
            <?php endif; ?>
          </section>
        <?php endforeach; ?>

        <?php if ($practice !== ''): ?>
          <div class="panel practice">
            <h2>Practice task</h2>
            <p style="margin:0"><?= e($practice) ?></p>
          </div>
        <?php endif; ?>

        <?php if (is_array($quiz) && !empty($quiz['options'])): ?>
          <div class="panel quiz" data-answer="<?= (int)($quiz['answer'] ?? 0) ?>">
            <h2>Quick check</h2>
            <p><strong><?= e($quiz['q'] ?? '') ?></strong></p>
            <div class="quiz-opts">
              <?php foreach ($quiz['options'] as $k => $opt): ?>
                <button type="button" class="btn btn-ghost" data-opt="<?= (int)$k ?>"><?= e($opt) ?></button>
              <?php endforeach; ?>
            </div>
            <p class="quiz-result" role="status" aria-live="polite"></p>
          </div>
        <?php endif; ?>

        <div class="lesson-nav">
          <?php if ($prev): ?>
            <a class="btn btn-ghost" href="lesson.php?id=<?= (int)$prev['id'] ?>">&larr; Previous</a>
          <?php else: ?>
            <a class="btn btn-ghost" href="course.php?id=<?= $cid ?>#lessons">&larr; Course overview</a>
          <?php endif; ?>

          <?php if ($enrolled): ?>
            <form method="post" action="progress.php">
              <?= csrf_field() ?>
              <input type="hidden" name="course_id" value="<?= $cid ?>">
              <input type="hidden" name="lesson_id" value="<?= $lid ?>">
              <input type="hidden" name="from" value="lesson">
              <?php if ($isDone): ?>
                <button class="btn btn-ghost" type="submit" name="mode" value="toggle">Mark as not complete</button>
                <?php if ($next): ?>
                  <a class="btn" href="lesson.php?id=<?= (int)$next['id'] ?>">Next lesson &rarr;</a>
                <?php else: ?>
                  <a class="btn" href="course.php?id=<?= $cid ?>">Back to course</a>
                <?php endif; ?>
              <?php else: ?>
                <button class="btn" type="submit" name="mode" value="next"><?= $next ? 'Mark complete &amp; continue &rarr;' : 'Mark complete &amp; finish course' ?></button>
              <?php endif; ?>
            </form>
          <?php endif; ?>
        </div>
      </article>

      <aside class="panel stack lesson-side">
        <h3><a href="course.php?id=<?= $cid ?>"><?= e($course['title']) ?></a></h3>
        <div><strong><?= $pct ?>% complete</strong><?= progress_bar($pct) ?></div>
        <ol class="lessons side-list">
          <?php foreach ($all as $item): ?>
            <?php $iid = (int)$item['id']; $d = !empty($done[$iid]); $cur = ($iid === $lid); ?>
            <li class="<?= $d ? 'done' : '' ?> <?= $cur ? 'current' : '' ?>">
              <a href="lesson.php?id=<?= $iid ?>"<?= $cur ? ' aria-current="page"' : '' ?>>
                <span class="num"><?= $d ? '&#10003;' : ((int)$item['position'] . '.') ?></span>
                <span class="ltitle"><?= e($item['title']) ?></span>
              </a>
            </li>
          <?php endforeach; ?>
        </ol>
        <?php if ($complete): ?>
          <?php if ($examPassed): ?>
            <a class="btn" href="certificate.php?course=<?= $cid ?>">View certificate</a>
          <?php else: ?>
            <a class="btn" href="exam.php?course=<?= $cid ?>">Take final exam (10 MCQ)</a>
          <?php endif; ?>
        <?php endif; ?>
      </aside>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
