<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if (!isset($_SESSION['role'])) {
    session_destroy();
    header("Location: index.php");
    exit();
}

$role = $_SESSION['role'];

if ($role == "superadmin") {
    header("Location: dashboard/superadmin.php");
    exit();
} else if ($role == "admin") {
    header("Location: dashboard/admin.php");
    exit();
} else if ($role == "regular") {
    header("Location: dashboard/regular.php");
    exit();
} else {
    session_destroy();
    header("Location: index.php");
    exit();
}
