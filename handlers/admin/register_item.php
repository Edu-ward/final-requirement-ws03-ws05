<?php
session_start();
require '../../dbconn.php';

if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    die("Security Check Failed: Invalid token.");
}

$item_name = trim($_POST['item_name']);
$item_qty = trim($_POST['item_qty']);
$item_category = trim($_POST['item_category']);

$stmt = $conn->prepare("INSERT INTO items (item_name, item_qty, item_category, item_status) VALUES (?, ?, ?, 'active')");
$stmt->bind_param("sis", $item_name, $item_qty, $item_category);
$stmt->execute();

$_SESSION['flash_message'] = "New item added to inventory.";
$_SESSION['flash_type'] = "success";
$tab = isset($_POST['tab']) ? $_POST['tab'] : 'inventory';
header("Location: ../../dashboard/admin.php?tab=" . $tab);
exit();


