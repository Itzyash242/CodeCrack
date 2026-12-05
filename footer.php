</main>
<footer class="site-footer">
  <div class="wrap foot">
    <div>
      <a class="brand" href="index.php"><span class="mark">&lt;/&gt;</span> <?= SITE_NAME ?></a>
      <p class="muted">Project-based coding courses for people who want to build real things and get hired.</p>
    </div>
    <div>
      <h3>Explore</h3>
      <a href="courses.php">Courses</a><a href="about.php">About us</a><a href="contact.php">Contact</a>
    </div>
    <div>
      <h3>Account</h3>
      <?php if (is_logged_in()): ?>
        <a href="dashboard.php">Dashboard</a><a href="profile.php">My profile</a>
      <?php else: ?>
        <a href="login.php">Log in</a><a href="reg.php">Create account</a><a href="forgotpass.php">Forgot password</a>
      <?php endif; ?>
    </div>
  </div>
  <div class="wrap copy">&copy; <?= date('Y') ?> <?= SITE_NAME ?>. Designed and developed by Rana Yashkumar. All rights reserved.</div>
</footer>
</body>
</html>
