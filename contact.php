<?php
include_once 'dbconfig.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');
    if (($_POST['website'] ?? '') !== '') redirect('contact.php');   // honeypot: bots fill hidden fields
    if ($name === '' || $message === '') $err = 'Please fill in your name and message.';
    elseif (str_len($name) > 100 || str_len($message) > 3000) $err = 'Your name or message is too long.';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $err = 'Enter a valid email address.';
    if ($err) {
        keep_old(['name' => $name, 'email' => $email, 'message' => $message]);
    } else {
        $st = mysqli_prepare($con, "INSERT INTO messages (name, email, message) VALUES (?,?,?)");
        mysqli_stmt_bind_param($st, "sss", $name, $email, $message);
        mysqli_stmt_execute($st);
        clear_old();
        flash('success', 'Thanks! Your message was sent. We reply within one business day.');
        redirect('contact.php');
    }
}
$page_title = 'Contact';
$page_desc = 'Questions about courses or your account? Send the CodeCrack team a message.';
include 'header.php';
?>
<section class="section">
  <div class="wrap">
    <h1>Contact us</h1>
    <p class="lead">Questions about courses or your account? Send us a message.</p>
    <?php if ($err): ?><div class="notice error" role="alert"><?= e($err) ?></div><?php endif; ?>
    <div class="grid2" style="margin-top:24px;grid-template-columns:2fr 1fr;align-items:start">
      <form class="card form" method="POST" novalidate>
        <?= csrf_field() ?>
        <div class="hp" aria-hidden="true"><label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
        <label>Full name<input type="text" name="name" value="<?= old('name') ?>" maxlength="100" required></label>
        <label>Email<input type="email" name="email" value="<?= old('email') ?>" required></label>
        <label>Message<textarea name="message" rows="6" maxlength="3000" required><?= old('message') ?></textarea></label>
        <button class="btn" type="submit">Send message</button>
      </form>
      <aside class="panel stack">
        <h3>Get in touch</h3>
        <p style="margin:0"><strong>Email</strong><br><span class="muted">support@codecrack.example</span></p>
        <p style="margin:0"><strong>Location</strong><br><span class="muted">Vadodara, Gujarat, India</span></p>
        <p style="margin:0"><strong>Response time</strong><br><span class="muted">Within one business day</span></p>
      </aside>
    </div>
  </div>
</section>
<?php clear_old(); include 'footer.php'; ?>
