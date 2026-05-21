<?php
require 'dbconn.php';

$username = "superadmin";
$password = "superadmin123";
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("INSERT INTO users (user_id, user_name, hashed_password, user_role) VALUES (NULL, ?, ?, 'superadmin')");
$stmt->bind_param("ss", $username, $hashed_password);
$stmt->execute();

header("Location: index.php");
