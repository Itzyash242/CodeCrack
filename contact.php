<?php
require_once __DIR__ . '/config/db.php';
$err = '';
$old = ['name' => '', 'email' => '', 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf()) {
        flash('error', 'Invalid request token.');
        header('Location: contact.php');
        exit;
    }
    $website = trim((string)($_POST['website'] ?? ''));
    if ($website !== '') {
        header('Location: contact.php');
        exit;
    }
    $name = trim((string)($_POST['name'] ?? ''));
    $email = trim((string)($_POST['email'] ?? ''));
    $message = trim((string)($_POST['message'] ?? ''));
    $old = ['name' => $name, 'email' => $email, 'message' => $message];

    if ($name === '' || $message === '') {
        $err = 'Please fill in your name and message.';
    } elseif (mb_strlen($name) > 100 || mb_strlen($message) > 3000) {
        $err = 'Your name or message is too long.';
    } elseif (!valid_email($email)) {
        $err = 'Enter a valid email address.';
    } else {
        $ins = pdo()->prepare('INSERT INTO contact_messages (name, email, message, is_read) VALUES (?, ?, ?, 0)');
        $ins->execute([$name, $email, $message]);
        flash('success', 'Thanks! Your message was sent. We reply within one business day.');
        header('Location: contact.php');
        exit;
    }
}

$pageTitle = 'Contact';
$pageDesc = 'Questions about courses or your account? Send the CodeCrack team a message.';
require __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="wrap">
    <h1>Contact us</h1>
    <p class="lead">Questions about courses or your account? Send us a message.</p>
    <?php if ($err !== ''): ?>
      <div class="notice error" role="alert"><?= e($err) ?></div>
    <?php endif; ?>
    <div class="grid2" style="margin-top:24px;grid-template-columns:2fr 1fr;align-items:start">
      <form class="card form" method="post" action="contact.php" novalidate>
        <?= csrf_field() ?>
        <div class="hp" aria-hidden="true"><label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
        <label>Full name<input type="text" name="name" value="<?= e($old['name']) ?>" maxlength="100" required></label>
        <label>Email<input type="email" name="email" value="<?= e($old['email']) ?>" required></label>
        <label>Message<textarea name="message" rows="6" maxlength="3000" required><?= e($old['message']) ?></textarea></label>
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
<?php require __DIR__ . '/includes/footer.php'; ?>
