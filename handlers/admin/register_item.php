<?php
session_start();
require '../../dbconn.php';

if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    die("Security Check Failed: Invalid token.");
}

$item_name = trim($_POST['item_name']);
$item_qty = trim($_POST['item_qty']);
$item_category = trim($_POST['item_category']);

// Check if an active item with the same name already exists
$check_stmt = $conn->prepare("SELECT item_id, item_qty FROM items WHERE item_name = ? AND item_status = 'active' LIMIT 1");
$check_stmt->bind_param("s", $item_name);
$check_stmt->execute();
$check_result = $check_stmt->get_result();
$existing_item = $check_result->fetch_assoc();

if ($existing_item) {
    // Add quantity to existing item
    $new_qty = intval($existing_item['item_qty']) + intval($item_qty);
    $update_stmt = $conn->prepare("UPDATE items SET item_qty = ? WHERE item_id = ?");
    $update_stmt->bind_param("ii", $new_qty, $existing_item['item_id']);
    $update_stmt->execute();
    $_SESSION['flash_message'] = "Item quantity added to the existing item '" . htmlspecialchars($item_name) . "'.";
} else {
    // Insert new item
    $stmt = $conn->prepare("INSERT INTO items (item_name, item_qty, item_category, item_status) VALUES (?, ?, ?, 'active')");
    $stmt->bind_param("sis", $item_name, $item_qty, $item_category);
    $stmt->execute();
    $_SESSION['flash_message'] = "New item added to inventory.";
}

$_SESSION['flash_type'] = "success";
$tab = isset($_POST['tab']) ? $_POST['tab'] : 'inventory';
header("Location: ../../dashboard/admin.php?tab=" . $tab);
exit();


