<?php
session_start();

// Must be admin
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

// DELETE ALL LOGS
$sql = "DELETE FROM activity_logs";

if ($conn->query($sql)) {
    // Optional: reset auto-increment for cleaner IDs
    $conn->query("ALTER TABLE activity_logs AUTO_INCREMENT = 1");

    echo "<script>
            alert('All activity logs have been cleared.');
            window.location='mainadmincis.php';
          </script>";
} else {
    echo "<script>
            alert('Error clearing logs.');
            window.location='mainadmincis.php';
          </script>";
}

$conn->close();
?>
