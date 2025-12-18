<?php
session_start();
require 'db_connect.php';
require 'roles.php';

// Only students
requireStudent();

// If no login, redirect
if (!isset($_SESSION['user_id'])) {
    header("Location: loginstudent.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch student's borrow/return logs
$stmt = $conn->prepare("
    SELECT 
        b.action,
        b.quantity,
        b.created_at,
        i.item_name,
        i.category
    FROM borrow_logs b
    JOIN inventory i ON b.item_id = i.id
    WHERE b.user_id = ?
    ORDER BY b.created_at DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$logs = $stmt->get_result();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Your Activity History</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="d-flex justify-content-center mb-4">
        <span class="btn btn-primary rounded-pill px-4 py-2 fs-5">
            Borrow & Return History
        </span>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <table class="table table-bordered table-striped">
                <thead class="table-primary">
                    <tr>
                        <th>#</th>
                        <th>Item Name</th>
                        <th>Category</th>
                        <th>Action</th>
                        <th>Qty</th>
                        <th>Date</th>
                    </tr>
                </thead>

                <tbody>
                    <?php
                    if ($logs->num_rows > 0) {
                        $counter = 1;
                        while ($row = $logs->fetch_assoc()) {
                            echo "
                                <tr>
                                    <td>{$counter}</td>
                                    <td>" . htmlspecialchars($row['item_name']) . "</td>
                                    <td>" . htmlspecialchars($row['category']) . "</td>
                                    <td class='".($row['action']=='borrowed'?'text-danger':'text-success')."'>
                                        " . ucfirst($row['action']) . "
                                    </td>
                                    <td>{$row['quantity']}</td>
                                    <td>" . htmlspecialchars($row['created_at']) . "</td>
                                </tr>
                            ";
                            $counter++;
                        }
                    } else {
                        echo "<tr><td colspan='6' class='text-center'>No activity recorded.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>

            <div class="d-flex justify-content-end">
                <a href='mainstudentuserprofile.php' class='btn btn-secondary'>Back</a>
            </div>

        </div>
    </div>
</div>

</body>
</html>
