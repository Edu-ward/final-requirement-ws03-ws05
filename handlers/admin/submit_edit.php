<?php
session_start();
require '../../vendor/autoload.php';
require '../../dbconn.php';

use Hashids\Hashids;

$hashids = new Hashids('my_secret_salt', 8);

if (!isset($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
    die("Security Check Failed: Invalid token.");
}

$decoded_array = $hashids->decode($_POST['item_id']);
if (empty($decoded_array)) {
    die("Error: Invalid Item ID.");
}
$real_item_id = $decoded_array[0];

$item_name = trim($_POST['item_name']);
$item_qty = trim($_POST['item_qty']);
$item_category = trim($_POST['item_category']);

$stmt = $conn->prepare("UPDATE items SET item_name = ?, item_qty = ?, item_category = ? WHERE item_id = ?");
$stmt->bind_param("sisi", $item_name, $item_qty, $item_category, $real_item_id); 
$stmt->execute();

$_SESSION['flash_message'] = "Item details updated successfully.";
$_SESSION['flash_type'] = "success";
$tab = isset($_POST['tab']) ? $_POST['tab'] : 'inventory';
header("Location: ../../dashboard/admin.php?tab=" . $tab);
exit();


