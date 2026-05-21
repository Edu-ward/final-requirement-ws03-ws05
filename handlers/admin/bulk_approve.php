<?php
session_start();
require '../../vendor/autoload.php';
require '../../dbconn.php';

use Hashids\Hashids;
$hashids = new Hashids('my_secret_salt', 8);

if (!isset($_GET['ids']) || !isset($_GET['token']) || $_GET['token'] !== $_SESSION['csrf_token']) {
    header("Location: ../../dashboard/admin.php");
    exit();
}

$ids = explode(',', $_GET['ids']);
$success_count = 0;

foreach ($ids as $hashed_id) {
    $id = $hashids->decode($hashed_id)[0] ?? null;
    if ($id) {
        // Get details of the item being approved
        $get_stmt = $conn->prepare("SELECT item_name, item_qty FROM items WHERE item_id = ?");
        $get_stmt->bind_param("i", $id);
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
                if ($update_stmt->execute()) {
                    // Delete the pending item since its quantity was merged
                    $delete_stmt = $conn->prepare("DELETE FROM items WHERE item_id = ?");
                    $delete_stmt->bind_param("i", $id);
                    $delete_stmt->execute();
                    $success_count++;
                }
            } else {
                // Change status to active
                $stmt = $conn->prepare("UPDATE items SET item_status = 'active' WHERE item_id = ?");
                $stmt->bind_param("i", $id);
                if ($stmt->execute()) {
                    $success_count++;
                }
            }
        }
    }
}

$_SESSION['flash_message'] = "$success_count items approved successfully.";
$_SESSION['flash_type'] = "success";

$modal = $_GET['modal'] ?? '';
header("Location: ../../dashboard/admin.php?modal=$modal");
exit();
?>


