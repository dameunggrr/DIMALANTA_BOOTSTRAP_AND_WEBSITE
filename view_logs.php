<?php
session_start();

// Must be logged in AND admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: loginadmin.php?error=Access denied");
    exit();
}

// DATABASE CONNECTION
$host = "localhost";
$user = "root";
$pass = "P@33w0rd01"; 
$db   = "digitalinventory";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Activity Logs</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark">

<div class="container mt-5">
    <div class="d-flex justify-content-center mb-4">
    <span class="btn btn-primary rounded-pill px-4 py-2 fs-5">
        Activity Logs
    </span>
</div>


        <div class="card shadow-sm">
            <div class="card-body">

                <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="table-primary">
                <tr>
                    <th>ID</th>
                    <th>Item Name</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Added By</th>
                    <th>Date</th>
                </tr>
            </thead>

            <tbody>
                <?php
                $sql = "SELECT * FROM activity_logs ORDER BY id DESC";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while ($log = $result->fetch_assoc()) {

                        $id         = $log['id'];
                        $item_name  = htmlspecialchars($log['item_name']);
                        $category   = htmlspecialchars($log['category']);
                        $status     = htmlspecialchars($log['status']);
                        $created_by = htmlspecialchars($log['created_by']);
                        $created_at = htmlspecialchars($log['created_at']);

                        echo "
                        <tr>
                            <td>{$id}</td>
                            <td>{$item_name}</td>
                            <td>{$category}</td>
                            <td>{$status}</td>
                            <td>{$created_by}</td>
                            <td>{$created_at}</td>
                        </tr>
                        ";
                    }
                } else {
                    echo "<tr><td colspan='6' class='text-center'>No logs found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>


            <div class="d-flex justify-content-end">
                <a href="mainadmincis.php" class="btn btn-secondary">Back</a>
            </div>

        </div>
    </div>
</div>

</body>
</html>
