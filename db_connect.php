<?php
$host = "localhost";
$user = "root";
$pass = "P@33w0rd01"; 
$db   = "digitalinventory";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
