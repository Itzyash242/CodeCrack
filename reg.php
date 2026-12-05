<?php
include_once 'dbconfig.php';
guest_only();
$page_title = 'Create account';
include 'header.php';
?>
<section class="section">
  <div class="wrap auth">
    <form class="card form" action="reg_process.php" method="POST">
      <h1>Create account</h1>
      <?= csrf_field() ?>
      <label>Full name<input type="text" name="name" value="<?= old('name') ?>" maxlength="100" required autocomplete="name"></label>
      <label>Email<input type="email" name="email" value="<?= old('email') ?>" required autocomplete="email"></label>
      <label>Mobile number<input type="tel" name="mobile" value="<?= old('mobile') ?>" pattern="[0-9]{10}" title="Enter 10 digits" required autocomplete="tel"></label>
      <label>Password
        <span class="pw"><input id="pw" type="password" name="password" minlength="8" required autocomplete="new-password"><button class="btn btn-ghost btn-sm" type="button" data-toggle-pw="pw">Show</button></span>
        <small>At least 8 characters, with a letter and a number.</small>
      </label>
      <button class="btn" type="submit">Create account</button>
      <p class="muted" style="margin:0">Already registered? <a href="login.php">Log in</a></p>
    </form>
  </div>
</section>
<?php clear_old(); include 'footer.php'; ?>
