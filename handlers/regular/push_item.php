<?php
session_start();
require '../../dbconn.php';

if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    die("Security Check Failed: Invalid token.");
}

$item_name = trim($_POST['item_name']);
$item_qty = trim($_POST['item_qty']);
$item_category = trim($_POST['item_category']);

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("INSERT INTO items (item_name, item_qty, item_category, item_status, created_by) VALUES (?, ?, ?, 'pending', ?)");
$stmt->bind_param("sisi", $item_name, $item_qty, $item_category, $user_id);
$stmt->execute();
$_SESSION['flash_message'] = "Item request submitted successfully! Awaiting admin approval.";
$_SESSION['flash_type'] = "success";

header("Location: ../../dashboard/regular.php");
exit();


