<?php
session_start();
require '../../vendor/autoload.php';
require '../../dbconn.php';

use Hashids\Hashids;

$hashids = new Hashids('my_secret_salt', 8);

if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    die("Security Check Failed: Invalid token.");
}

if (isset($_POST['user_id']) && !empty($_POST['password'])) {
    $decoded_array = $hashids->decode($_POST['user_id']);
    if (empty($decoded_array)) {
        die("Error: Invalid User ID.");
    }
    $real_user_id = $decoded_array[0];

    $password = trim($_POST['password']);

    
    $pw_errors = [];
    if (strlen($password) < 8)             $pw_errors[] = "at least 8 characters";
    if (!preg_match('/[A-Z]/', $password)) $pw_errors[] = "an uppercase letter";
    if (!preg_match('/[a-z]/', $password)) $pw_errors[] = "a lowercase letter";
    if (!preg_match('/[0-9]/', $password)) $pw_errors[] = "a number";
    if (!preg_match('/[\W_]/', $password)) $pw_errors[] = "a special character";

    if (!empty($pw_errors)) {
        $_SESSION['flash_message'] = "Password must contain: " . implode(", ", $pw_errors) . ".";
        $_SESSION['flash_type'] = "error";
        $tab = isset($_POST['tab']) ? $_POST['tab'] : 'users';
        header("Location: ../../dashboard/admin.php?tab=" . $tab);
        exit();
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("UPDATE users SET hashed_password = ? WHERE user_id = ?");
    $stmt->bind_param("si", $hashed_password, $real_user_id);
    $stmt->execute();

    $_SESSION['flash_message'] = "Password has been reset successfully.";
    $_SESSION['flash_type'] = "success";
    $tab = isset($_POST['tab']) ? $_POST['tab'] : 'users';
    header("Location: ../../dashboard/admin.php?tab=" . $tab);
    exit();
} else {
    $_SESSION['flash_message'] = "Error: Missing user ID or password.";
    $_SESSION['flash_type'] = "error";
    header("Location: ../../dashboard/admin.php");
    exit();
}
