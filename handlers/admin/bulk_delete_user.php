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
        $stmt = $conn->prepare("DELETE FROM users WHERE user_id = ? AND user_status = 'archived'");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $success_count++;
        }
    }
}

$_SESSION['flash_message'] = "$success_count user accounts permanently deleted.";
$_SESSION['flash_type'] = "success";

$modal = $_GET['modal'] ?? '';
header("Location: ../../dashboard/admin.php?modal=$modal");
exit();
?>


