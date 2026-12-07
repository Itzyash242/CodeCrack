<?php
require_once __DIR__ . '/config/db.php';
$db = pdo();
$nCourses = (int)$db->query('SELECT COUNT(*) FROM courses')->fetchColumn();
$nLessons = (int)$db->query('SELECT COUNT(*) FROM lessons')->fetchColumn();

$pageTitle = 'About';
$pageDesc = 'CodeCrack helps students and career changers become job-ready developers through short, practical, project-based courses.';
require __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="wrap narrow">
    <h1>About CodeCrack</h1>
    <p class="lead">We believe the fastest way to learn programming is to build something real, get feedback and build again.</p>
    <h2>Our approach</h2>
    <p>Courses are short, practical and ordered the way a working developer learns: foundations first, then databases, security and deployment. You are never asked to memorize syntax without using it in a project.</p>
    <h2>Who it is for</h2>
    <p>Students, career changers and junior developers who want a clear path to their first or next developer role.</p>
    <div class="grid3 stats" style="margin:32px 0">
      <div class="panel stat"><strong><?= $nCourses ?></strong><span>Hands-on courses</span></div>
      <div class="panel stat"><strong><?= $nLessons ?></strong><span>Structured lessons</span></div>
      <div class="panel stat"><strong>100%</strong><span>Free to join</span></div>
    </div>
    <h2>How this platform is built</h2>
    <p>CodeCrack itself is a full-stack web application, built to the same standards it teaches:</p>
    <ul class="chips">
      <li>PHP 8</li><li>MySQL</li><li>Prepared statements</li><li>Password hashing</li><li>CSRF protection</li>
      <li>Role-based access</li><li>Responsive CSS</li><li>Accessible markup</li>
    </ul>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
