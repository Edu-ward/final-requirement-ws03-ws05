<?php
session_start();
require '../../vendor/autoload.php';
require '../../dbconn.php';

use Hashids\Hashids;

$hashids = new Hashids('my_secret_salt', 8);

if (!isset($_GET['token']) || !hash_equals($_SESSION['csrf_token'], $_GET['token'])) {
    die("Security Check Failed: Invalid token.");
}

$hashed_id = $_GET['item_id'];
$decoded_array = $hashids->decode($hashed_id);

if (empty($decoded_array)) {
    die("Error: Invalid Item ID.");
}

$real_item_id = $decoded_array[0];

// Get details of the item being approved
$get_stmt = $conn->prepare("SELECT item_name, item_qty FROM items WHERE item_id = ?");
$get_stmt->bind_param("i", $real_item_id);
$get_stmt->execute();
$item_to_approve = $get_stmt->get_result()->fetch_assoc();

if ($item_to_approve) {
    $item_name = $item_to_approve['item_name'];
    $item_qty = intval($item_to_approve['item_qty']);

    // Check if an active item with the same name already exists
    $check_stmt = $conn->prepare("SELECT item_id, item_qty FROM items WHERE item_name = ? AND item_status = 'active' LIMIT 1");
    $check_stmt->bind_param("s", $item_name);
    $check_stmt->execute();
    $existing_item = $check_stmt->get_result()->fetch_assoc();

    if ($existing_item) {
        // Add quantity to the existing active item
        $new_qty = intval($existing_item['item_qty']) + $item_qty;
        $update_stmt = $conn->prepare("UPDATE items SET item_qty = ? WHERE item_id = ?");
        $update_stmt->bind_param("ii", $new_qty, $existing_item['item_id']);
        $update_stmt->execute();

        // Delete the pending item since its quantity was merged
        $delete_stmt = $conn->prepare("DELETE FROM items WHERE item_id = ?");
        $delete_stmt->bind_param("i", $real_item_id);
        $delete_stmt->execute();

        $_SESSION['flash_message'] = "Approved '" . htmlspecialchars($item_name) . "' request by adding its quantity (" . $item_qty . ") to the existing active item.";
    } else {
        // Change status to active
        $stmt = $conn->prepare("UPDATE items SET item_status = 'active' WHERE item_id = ?");
        $stmt->bind_param("i", $real_item_id);
        $stmt->execute();
        $_SESSION['flash_message'] = "Item request approved successfully.";
    }
} else {
    $_SESSION['flash_message'] = "Error: Item request not found.";
}

$_SESSION['flash_type'] = "success";
$tab = isset($_GET['tab']) ? $_GET['tab'] : 'inventory';
$modal = isset($_GET['modal']) ? $_GET['modal'] : '';
header("Location: ../../dashboard/admin.php?tab=" . $tab . ($modal ? "&modal=" . $modal : ""));
exit();


