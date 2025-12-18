<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("UPDATE users 
    SET firstname=?, lastname=?, email=?, phone=?, bio=? 
    WHERE id=?");

$stmt->bind_param(
    "sssssi",
    $_POST['firstname'],
    $_POST['lastname'],
    $_POST['email'],
    $_POST['phone'],
    $_POST['bio'],
    $user_id
);

$stmt->execute();

// Log action
$log = $conn->prepare("INSERT INTO logs (user_id, action, details) 
                       VALUES (?, 'Updated Profile', '')");
$log->bind_param("i", $user_id);
$log->execute();

header("Location: mainadminuserprofile.php?updated=1");
exit;
?>
