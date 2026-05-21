<?php
session_start();
require '../../vendor/autoload.php';
require '../../dbconn.php';

use Hashids\Hashids;

$hashids = new Hashids('my_secret_salt', 8);

if (!isset($_GET['token']) || !hash_equals($_SESSION['csrf_token'], $_GET['token'])) {
    die("Security Check Failed: Invalid token.");
}

$decoded_array = $hashids->decode($_GET['user_id']);
if (empty($decoded_array)) {
    die("Error: Invalid User ID.");
}
$real_user_id = $decoded_array[0];

$stmt = $conn->prepare("UPDATE users SET user_status = 'active' WHERE user_id = ?");
$stmt->bind_param("i", $real_user_id);
$stmt->execute();

$_SESSION['flash_message'] = "User account has been reactivated.";
$_SESSION['flash_type'] = "success";
$tab = isset($_GET['tab']) ? $_GET['tab'] : 'users';
$modal = isset($_GET['modal']) ? $_GET['modal'] : '';
header("Location: ../../dashboard/admin.php?tab=" . $tab . ($modal ? "&modal=" . $modal : ""));
exit();


