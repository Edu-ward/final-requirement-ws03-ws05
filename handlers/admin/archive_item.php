<?php
session_start();
require '../../vendor/autoload.php';
require '../../dbconn.php';

use Hashids\Hashids;

$hashids = new Hashids('my_secret_salt', 8);

if (!isset($_GET['token']) || !hash_equals($_SESSION['csrf_token'], $_GET['token'])) {
    die("Security Check Failed: Invalid token.");
}

$decoded_array = $hashids->decode($_GET['item_id']);
if (empty($decoded_array)) {
    die("Error: Invalid Item ID.");
}
$real_item_id = $decoded_array[0];

$stmt = $conn->prepare("UPDATE items SET item_status = 'archived' WHERE item_id = ?");
$stmt->bind_param("i", $real_item_id);
$stmt->execute();

$_SESSION['flash_message'] = "Item successfully moved to archive.";
$_SESSION['flash_type'] = "success";
$tab = isset($_GET['tab']) ? $_GET['tab'] : 'inventory';
header("Location: ../../dashboard/admin.php?tab=" . $tab);
exit();


