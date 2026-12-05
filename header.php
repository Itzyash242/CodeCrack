<?php
include_once 'dbconfig.php';
$title = isset($page_title) ? $page_title . ' | ' . SITE_NAME : SITE_NAME . ' | Learn to code, get job-ready';
$desc  = $page_desc ?? 'CodeCrack is a practical coding school. Learn web development with project-based courses, track your progress and build a portfolio.';
$cur   = basename($_SERVER['PHP_SELF']);
$flash = flash();
function nav_link($file, $label, $cur, $also = []) {
    $active = ($cur === $file || in_array($cur, $also, true)) ? ' aria-current="page"' : '';
    echo '<a href="' . $file . '"' . $active . '>' . $label . '</a>';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<meta name="theme-color" content="#3B4CCA">
<meta property="og:title" content="<?= e($title) ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<meta property="og:type" content="website">
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%233B4CCA'/%3E%3Ctext x='32' y='42' font-family='monospace' font-size='28' font-weight='700' fill='white' text-anchor='middle'%3E%26lt;/%26gt;%3C/text%3E%3C/svg%3E">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Sora:wght@600;700&display=swap" rel="stylesheet">
<link href="assets/style.css" rel="stylesheet">
<script src="assets/app.js" defer></script>
</head>
<body>
<a class="skip" href="#main">Skip to content</a>
<header class="site-header">
  <div class="wrap bar">
    <a class="brand" href="index.php"><span class="mark">&lt;/&gt;</span> <?= SITE_NAME ?></a>
    <button class="menu-btn" type="button" aria-label="Toggle menu" aria-expanded="false" aria-controls="nav">Menu</button>
    <nav id="nav" aria-label="Main">
      <?php
        nav_link('index.php', 'Home', $cur);
        nav_link('courses.php', 'Courses', $cur, ['course.php']);
        nav_link('about.php', 'About', $cur);
        nav_link('contact.php', 'Contact', $cur);
      ?>
      <?php if (is_logged_in()): ?>
        <?php nav_link('dashboard.php', 'Dashboard', $cur); ?>
        <?php nav_link('profile.php', 'Profile', $cur); ?>
        <?php if (is_admin()) nav_link('admin.php', 'Admin', $cur); ?>
        <form class="inline" method="POST" action="logout.php">
          <?= csrf_field() ?>
          <button class="btn btn-ghost" type="submit">Log out</button>
        </form>
      <?php else: ?>
        <a href="login.php"<?= $cur === 'login.php' ? ' aria-current="page"' : '' ?>>Log in</a>
        <a class="btn" href="reg.php">Create account</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<main id="main">
<?php if ($flash): ?>
  <div class="wrap"><div class="notice <?= e($flash[0]) ?>" role="<?= $flash[0] === 'error' ? 'alert' : 'status' ?>"><?= e($flash[1]) ?></div></div>
<?php endif; ?>
