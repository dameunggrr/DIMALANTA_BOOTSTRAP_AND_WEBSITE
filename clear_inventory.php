<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: loginadmin.php?error=Access denied");
    exit();
}

$host = "localhost";
$user = "root";
$pass = "P@33w0rd01"; 
$db   = "digitalinventory";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->query("DELETE FROM inventory");  // deletes ALL items
$conn->query("TRUNCATE TABLE activity_logs"); // optional: also clear logs

header("Location: mainadmincis.php?msg=Inventory Cleared");
exit();
?>
