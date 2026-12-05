<?php
include 'dbconfig.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect('reg.php');
csrf_check();

$name = trim($_POST['name'] ?? '');
$email = strtolower(trim($_POST['email'] ?? ''));
$mobile = trim($_POST['mobile'] ?? '');
$password = $_POST['password'] ?? '';

$error = '';
if ($name === '' || str_len($name) > 100) $error = 'Enter your full name.';
elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) $error = 'Enter a valid email address.';
elseif (!preg_match('/^[0-9]{10}$/', $mobile)) $error = 'Mobile number must be exactly 10 digits.';
else $error = password_error($password);

if (!$error && db_value("SELECT 1 FROM `user` WHERE uemail=?", 's', $email)) {
    $error = 'An account with this email already exists. Try logging in.';
}
if ($error) {
    keep_old(['name' => $name, 'email' => $email, 'mobile' => $mobile]);
    flash('error', $error);
    redirect('reg.php');
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$st = mysqli_prepare($con, "INSERT INTO `user` (uname, uemail, upwd, mob) VALUES (?,?,?,?)");
mysqli_stmt_bind_param($st, "ssss", $name, $email, $hash, $mobile);
if (mysqli_stmt_execute($st)) {
    clear_old();
    keep_old(['email' => $email]);
    flash('success', 'Account created. Please log in.');
    redirect('login.php');
}
keep_old(['name' => $name, 'email' => $email, 'mobile' => $mobile]);
flash('error', 'Could not create your account. Please try again.');
redirect('reg.php');
