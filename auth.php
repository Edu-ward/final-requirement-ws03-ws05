<?php
session_start();
require 'dbconn.php';

const MAX_ATTEMPTS  = 5;
const LOCKOUT_SECS  = 15 * 60;

if (!isset($_SESSION['login_attempts'])) $_SESSION['login_attempts'] = 0;
if (!isset($_SESSION['lockout_until']))  $_SESSION['lockout_until']  = 0;

if (time() < $_SESSION['lockout_until']) {
    $remaining = $_SESSION['lockout_until'] - time();
    $mins = ceil($remaining / 60);
    $_SESSION['error'] = "Too many failed attempts. Please try again in {$mins} minute(s).";
    header("Location: index.php");
    exit();
}

if ($_SESSION['login_attempts'] >= MAX_ATTEMPTS && time() >= $_SESSION['lockout_until']) {
    $_SESSION['login_attempts'] = 0;
    $_SESSION['lockout_until']  = 0;
}

if (!empty($_POST['username']) && !empty($_POST['password'])) {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM users WHERE user_name = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user   = $result->fetch_assoc();

    if ($user && password_verify($password, $user['hashed_password'])) {

        if ($user['user_status'] === 'archived') {
            $_SESSION['error'] = "Account is deactivated. Please contact admin/superadmin.";
            header("Location: index.php");
            exit();
        }

        $_SESSION['login_attempts'] = 0;
        $_SESSION['lockout_until']  = 0;

        $_SESSION['user_id']  = $user['user_id'];
        $_SESSION['username'] = $user['user_name'];
        $_SESSION['role']     = $user['user_role'];

        if ($user['user_role'] === 'superadmin') {
            header("Location: dashboard/superadmin.php");
            exit();
        } elseif ($user['user_role'] === 'admin') {
            header("Location: dashboard/admin.php");
            exit();
        } elseif ($user['user_role'] === 'regular') {
            header("Location: dashboard/regular.php");
            exit();
        } else {
            session_destroy();
            $_SESSION['error'] = "Account role is undefined.";
            header("Location: index.php");
            exit();
        }

    } else {
        $_SESSION['login_attempts']++;

        $attemptsLeft = MAX_ATTEMPTS - $_SESSION['login_attempts'];

        if ($_SESSION['login_attempts'] >= MAX_ATTEMPTS) {
            $_SESSION['lockout_until'] = time() + LOCKOUT_SECS;
            $mins = ceil(LOCKOUT_SECS / 60);
            $_SESSION['error'] = "Too many failed attempts. Your account is temporarily locked for {$mins} minutes.";
        } else {
            $_SESSION['error'] = "Invalid username or password. " . $attemptsLeft . " attempt(s) remaining.";
        }

        header("Location: index.php");
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}
