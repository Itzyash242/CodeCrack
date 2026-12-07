<?php
require_once __DIR__ . '/config/db.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verify_csrf()) {
    header('Location: index.php');
    exit;
}
unset($_SESSION['cc_uid'], $_SESSION['cc_old'], $_SESSION['cc_fails'], $_SESSION['cc_lock']);
flash('success', 'You have been logged out.');
header('Location: login.php');
exit;
