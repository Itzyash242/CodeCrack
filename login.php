<?php
include_once 'dbconfig.php';
guest_only();
$page_title = 'Log in';
include 'header.php';
?>
<section class="section">
  <div class="wrap auth">
    <form class="card form" action="login_process.php" method="POST">
      <h1>Log in</h1>
      <?= csrf_field() ?>
      <label>Email<input type="email" name="email" value="<?= old('email') ?>" required autocomplete="email"></label>
      <label>Password
        <span class="pw"><input id="pw" type="password" name="password" required autocomplete="current-password"><button class="btn btn-ghost btn-sm" type="button" data-toggle-pw="pw">Show</button></span>
      </label>
      <button class="btn" type="submit">Log in</button>
      <p class="muted" style="margin:0"><a href="forgotpass.php">Forgot your password?</a></p>
      <p class="muted" style="margin:0">New here? <a href="reg.php">Create an account</a></p>
    </form>
  </div>
</section>
<?php clear_old(); include 'footer.php'; ?>
