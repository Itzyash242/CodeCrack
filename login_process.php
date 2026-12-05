<?php
include 'dbconfig.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('login.php');
csrf_check();

// Simple brute-force protection: 5 failed attempts lock the session for 5 minutes.
$now = time();
if (($_SESSION['lock_until'] ?? 0) > $now) {
    $mins = (int)ceil(($_SESSION['lock_until'] - $now) / 60);
    flash('error', "Too many failed attempts. Try again in $mins minute(s).");
    redirect('login.php');
}

$email = strtolower(trim($_POST['email'] ?? ''));
$password = $_POST['password'] ?? '';

$st = mysqli_prepare($con, "SELECT uid, uname, uemail, upwd, role FROM `user` WHERE uemail=? LIMIT 1");
mysqli_stmt_bind_param($st, "s", $email);
mysqli_stmt_execute($st);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($st));

// Always run a hash comparison so response time does not reveal whether the email exists.
$hash = $user['upwd'] ?? '$2y$10$RAPSyafmiSnmO3HRWbYqq.AH9MIkNxHyfdU6npzoT2/BMGGtM.6km';
$ok = password_verify($password, $hash) && $user;

if ($ok) {
    if (password_needs_rehash($user['upwd'], PASSWORD_DEFAULT)) {
        $new = password_hash($password, PASSWORD_DEFAULT);
        $up = mysqli_prepare($con, "UPDATE `user` SET upwd=? WHERE uid=?");
        mysqli_stmt_bind_param($up, "si", $new, $user['uid']);
        mysqli_stmt_execute($up);
    }
    session_regenerate_id(true);
    unset($_SESSION['fails'], $_SESSION['lock_until']);
    $_SESSION['uid'] = (int)$user['uid'];
    $_SESSION['uname'] = $user['uname'];
    $_SESSION['uemail'] = $user['uemail'];
    $_SESSION['role'] = $user['role'];
    clear_old();
    flash('success', 'Welcome back, ' . $user['uname'] . '.');
    redirect($user['role'] === 'admin' ? 'admin.php' : 'dashboard.php');
}

$_SESSION['fails'] = ($_SESSION['fails'] ?? 0) + 1;
if ($_SESSION['fails'] >= 5) { $_SESSION['lock_until'] = $now + 300; $_SESSION['fails'] = 0; }
keep_old(['email' => $email]);
flash('error', 'Incorrect email or password.');
redirect('login.php');
