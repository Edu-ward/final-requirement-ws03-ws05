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

$stmt = $conn->prepare("UPDATE users SET user_status = 'archived' WHERE user_id = ?");
$stmt->bind_param("i", $real_user_id);
$stmt->execute();

$tab = isset($_GET['tab']) ? $_GET['tab'] : 'users';
header("Location: ../../dashboard/admin.php?tab=" . $tab);
exit();


