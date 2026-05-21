<?php
session_start();
require '../../vendor/autoload.php';
require '../../dbconn.php';

use Hashids\Hashids;
$hashids = new Hashids('my_secret_salt', 8);

if (!isset($_GET['ids']) || !isset($_GET['token']) || $_GET['token'] !== $_SESSION['csrf_token']) {
    header("Location: ../../dashboard/superadmin.php");
    exit();
}

$ids = explode(',', $_GET['ids']);
$success_count = 0;

foreach ($ids as $hashed_id) {
    $id = $hashids->decode($hashed_id)[0] ?? null;
    if ($id) {
        $stmt = $conn->prepare("UPDATE users SET user_status = 'active' WHERE user_id = ? AND user_role = 'admin'");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $success_count++;
        }
    }
}

$_SESSION['flash_message'] = "$success_count administrator accounts restored.";
$_SESSION['flash_type'] = "success";

$modal = $_GET['modal'] ?? '';
header("Location: ../../dashboard/superadmin.php?modal=$modal");
exit();
?>


