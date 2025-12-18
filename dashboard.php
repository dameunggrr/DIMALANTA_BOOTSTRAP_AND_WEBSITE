<?php
session_start();
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
?>

<h1>Welcome, <?php echo $_SESSION["username"]; ?>!</h1>
<a href="inventory.php">Inventory</a><br>
<a href="logs.php">Logs</a><br>
<a href="users.php">Users</a><br>
<a href="logout.php">Logout</a>
