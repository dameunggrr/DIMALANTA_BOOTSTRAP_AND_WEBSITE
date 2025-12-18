<?php
// SHOW ALL PHP ERRORS
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// include db.php
require_once 'db.php';

echo "db.php loaded.<br>";

// Test connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "Connected to database successfully!<br>";

// Check tables
$result = $conn->query("SHOW TABLES");
if ($result) {
    echo "Tables in database:<br>";
    while ($row = $result->fetch_array()) {
        echo $row[0] . "<br>";
    }
} else {
    echo "Query error: " . $conn->error;
}
?>
