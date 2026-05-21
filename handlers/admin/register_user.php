<?php
session_start();
require '../../dbconn.php';

if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    die("Security Check Failed: Invalid token.");
}

$username = trim($_POST['username']);
$password = trim($_POST['password']);


$pw_errors = [];
if (strlen($password) < 8)                          $pw_errors[] = "at least 8 characters";
if (!preg_match('/[A-Z]/', $password))              $pw_errors[] = "an uppercase letter";
if (!preg_match('/[a-z]/', $password))              $pw_errors[] = "a lowercase letter";
if (!preg_match('/[0-9]/', $password))              $pw_errors[] = "a number";
if (!preg_match('/[\W_]/', $password))              $pw_errors[] = "a special character";

if (!empty($pw_errors)) {
    $_SESSION['flash_message'] = "Password must contain: " . implode(", ", $pw_errors) . ".";
    $_SESSION['flash_type'] = "error";
    $tab = isset($_POST['tab']) ? $_POST['tab'] : 'users';
    header("Location: ../../dashboard/admin.php?tab=" . $tab);
    exit();
}


$check = $conn->prepare("SELECT user_id FROM users WHERE user_name = ?");
$check->bind_param("s", $username);
$check->execute();
$check->store_result();
if ($check->num_rows > 0) {
    $_SESSION['flash_message'] = "Username '{$username}' is already taken. Please choose a different one.";
    $_SESSION['flash_type'] = "error";
    $tab = isset($_POST['tab']) ? $_POST['tab'] : 'users';
    header("Location: ../../dashboard/admin.php?tab=" . $tab);
    exit();
}

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (user_name, hashed_password, user_role, user_status) VALUES (?, ?, 'regular', 'active')");
$stmt->bind_param("ss", $username, $hashed_password);
$stmt->execute();

$_SESSION['flash_message'] = "New user account created successfully.";
$_SESSION['flash_type'] = "success";
$tab = isset($_POST['tab']) ? $_POST['tab'] : 'users';
header("Location: ../../dashboard/admin.php?tab=" . $tab);
exit();
