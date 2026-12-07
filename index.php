<?php
require_once __DIR__ . '/config/db.php';
$user = current_user();
$db = pdo();

$nCourses = (int)$db->query('SELECT COUNT(*) FROM courses')->fetchColumn();
$nLessons = (int)$db->query('SELECT COUNT(*) FROM lessons')->fetchColumn();
$nStudents = (int)$db->query("SELECT COUNT(*) FROM users WHERE role = 'student'")->fetchColumn();

$popularStmt = $db->query('SELECT c.*, COUNT(l.id) AS lesson_count FROM courses c LEFT JOIN lessons l ON l.course_id = c.id GROUP BY c.id ORDER BY c.id ASC LIMIT 3');
$popular = $popularStmt->fetchAll();

$startHref = $user ? 'courses.php' : 'reg.php';
require __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <div class="wrap hero-grid">
    <div>
      <h1>Learn to code by shipping real projects.</h1>
      <p class="lead">CodeCrack teaches web development the way teams actually work: small steps, code reviews and a portfolio you can show on day one of your job search.</p>
      <div class="actions">
        <a class="btn" href="<?= e($startHref) ?>">Start learning</a>
        <a class="btn btn-ghost" href="courses.php">Browse courses</a>
      </div>
    </div>
    <pre class="code" aria-label="Code sample"><span class="c">// your journey, in code</span>
<span class="k">const</span> developer = {
  skills: [<span class="s">"HTML"</span>, <span class="s">"PHP"</span>, <span class="s">"MySQL"</span>],
  projects: <span class="n">12</span>,
  portfolio: <span class="s">"live"</span>,
  status: <span class="s">"ready to be hired"</span><span class="cursor"></span>
};</pre>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="grid3 stats">
      <div class="panel stat"><strong><?= $nCourses ?></strong><span>Courses</span></div>
      <div class="panel stat"><strong><?= $nLessons ?></strong><span>Lessons</span></div>
      <div class="panel stat"><strong><?= $nStudents ?></strong><span>Registered learners</span></div>
    </div>
  </div>
</section>

<section class="section alt">
  <div class="wrap">
    <h2>What you get</h2>
    <div class="grid3">
      <div class="panel"><h3>Project-first lessons</h3><p>Every module ends with something you can deploy: a landing page, a login system, a full CRUD app.</p></div>
      <div class="panel"><h3>Track your progress</h3><p>Mark lessons as complete and watch your progress bar grow on a personal dashboard.</p></div>
      <div class="panel"><h3>Secure by default</h3><p>You learn prepared statements, password hashing and input validation from the first backend lesson.</p></div>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap">
    <div class="row-head"><h2>Popular courses</h2><a href="courses.php">View all courses</a></div>
    <div class="grid3">
      <?php foreach ($popular as $c): ?>
        <article class="panel hover">
          <p class="tag"><?= e($c['level']) ?> &middot; <?= e($c['duration']) ?> &middot; <?= (int)$c['lesson_count'] ?> lessons</p>
          <h3><a href="course.php?id=<?= (int)$c['id'] ?>"><?= e($c['title']) ?></a></h3>
          <p><?= e($c['description']) ?></p>
          <a href="course.php?id=<?= (int)$c['id'] ?>">View course &rarr;</a>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section alt">
  <div class="wrap">
    <h2>How it works</h2>
    <div class="steps">
      <div class="panel"><h3>Create a free account</h3><p>Sign up with your email in under a minute. No payment details needed.</p></div>
      <div class="panel"><h3>Enroll in a course</h3><p>Pick a course that matches your level and add it to your dashboard.</p></div>
      <div class="panel"><h3>Learn and track</h3><p>Complete lessons one by one and keep an eye on your progress.</p></div>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap narrow faq">
    <h2>Frequently asked questions</h2>
    <details><summary>Is CodeCrack really free?</summary><p>Yes. Creating an account and enrolling in any course is free.</p></details>
    <details><summary>Do I need any prior experience?</summary><p>No. Beginner courses start from zero, and intermediate courses state the level clearly.</p></details>
    <details><summary>How is my data protected?</summary><p>Passwords are stored as secure hashes, all database queries use prepared statements and every form is protected against CSRF.</p></details>
    <details><summary>Can I leave a course?</summary><p>Yes. You can unenroll from any course page, and you can re-enroll later.</p></details>
  </div>
</section>

<section class="section alt">
  <div class="wrap cta">
    <h2>Ready to write your first line of code?</h2>
    <p class="muted">Create a free account and enroll in your first course in under a minute.</p>
    <a class="btn" href="<?= e($startHref) ?>"><?= $user ? 'Browse courses' : 'Create free account' ?></a>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
