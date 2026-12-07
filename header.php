<?php
$pageTitle = $pageTitle ?? null;
$pageDesc = $pageDesc ?? DEFAULT_META_DESC;
$curPage = basename($_SERVER['PHP_SELF'] ?? 'index.php');
$user = current_user();
$fl = take_flash();

function nav_link(string $file, string $label, string $cur, array $also = []): string {
    $active = ($cur === $file || in_array($cur, $also, true)) ? ' aria-current="page"' : '';
    return '<a href="' . e($file) . '"' . $active . '>' . e($label) . '</a>';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle ? $pageTitle . ' | ' . SITE_NAME : SITE_NAME . ' | Learn to code, get job-ready') ?></title>
<meta name="description" content="<?= e($pageDesc) ?>">
<meta name="theme-color" content="#3B4CCA">
<meta property="og:title" content="<?= e($pageTitle ? $pageTitle . ' | ' . SITE_NAME : SITE_NAME . ' | Learn to code, get job-ready') ?>">
<meta property="og:description" content="<?= e($pageDesc) ?>">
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
    <a class="brand" href="index.php"><span class="mark">&lt;/&gt;</span> <?= e(SITE_NAME) ?></a>
    <button class="menu-btn" type="button" aria-label="Toggle menu" aria-expanded="false" aria-controls="nav">Menu</button>
    <nav id="nav" aria-label="Main">
      <?= nav_link('index.php', 'Home', $curPage) ?>
      <?= nav_link('courses.php', 'Courses', $curPage, ['course.php', 'lesson.php', 'exam.php', 'certificate.php']) ?>
      <?= nav_link('about.php', 'About', $curPage) ?>
      <?= nav_link('contact.php', 'Contact', $curPage) ?>
      <?php if ($user): ?>
        <?= nav_link('dashboard.php', 'Dashboard', $curPage) ?>
        <?= nav_link('profile.php', 'Profile', $curPage) ?>
        <?php if ($user['role'] === 'admin'): ?>
          <?= nav_link('admin.php', 'Admin', $curPage) ?>
        <?php endif; ?>
        <form class="inline" method="post" action="logout.php">
          <?= csrf_field() ?>
          <button class="btn btn-ghost" type="submit">Log out</button>
        </form>
      <?php else: ?>
        <a href="login.php"<?= $curPage === 'login.php' ? ' aria-current="page"' : '' ?>>Log in</a>
        <a class="btn" href="reg.php">Create account</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<main id="main">
<?php if ($fl): ?>
  <div class="wrap">
    <div class="notice <?= e($fl[0]) ?>" role="<?= $fl[0] === 'error' ? 'alert' : 'status' ?>"><?= e($fl[1]) ?></div>
  </div>
<?php endif; ?>
