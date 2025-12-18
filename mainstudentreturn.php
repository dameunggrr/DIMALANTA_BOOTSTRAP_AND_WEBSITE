<?php
session_start();
require 'db_connect.php';
require 'roles.php';

// Only allow logged-in students
requireStudent();

if (!isset($_SESSION['user_id'])) {
    header("Location: loginstudent.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];
$fullname = $_SESSION['fullname'];

// Read redirected session messages
$success_message = '';
$error_message  = '';

if (isset($_SESSION['success_message'])) {
    $success_message = $_SESSION['success_message'];
    unset($_SESSION['success_message']);
}

if (isset($_SESSION['error_message'])) {
    $error_message = $_SESSION['error_message'];
    unset($_SESSION['error_message']);
}


// ⭐ HANDLE RETURN SUBMISSION
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['return_submit'])) {

    $item_id  = intval($_POST['item_id']);
    $quantity = intval($_POST['quantity']);

    // Fetch remaining borrowed quantity (borrowed - returned)
    $stmt = $conn->prepare("
        SELECT 
            i.item_name,
            (
                SUM(CASE WHEN b.action = 'borrowed' THEN b.quantity ELSE 0 END) -
                SUM(CASE WHEN b.action = 'returned' THEN b.quantity ELSE 0 END)
            ) AS remaining_borrowed
        FROM borrow_logs b
        JOIN inventory i ON b.item_id = i.id
        WHERE b.user_id = ? AND b.item_id = ?
        GROUP BY b.item_id
    ");
    $stmt->bind_param("ii", $user_id, $item_id);
    $stmt->execute();
    $borrow = $stmt->get_result()->fetch_assoc();

    if (!$borrow || $borrow['remaining_borrowed'] <= 0) {
        $_SESSION['error_message'] = "You have no remaining borrowed items to return.";
        header("Location: mainstudentreturn.php");
        exit;
    }

    if ($quantity < 1 || $quantity > $borrow['remaining_borrowed']) {
        $_SESSION['error_message'] = "Invalid return quantity. You still have {$borrow['remaining_borrowed']} remaining.";
        header("Location: mainstudentreturn.php");
        exit;
    }

    // Insert return log
    $insert = $conn->prepare("
        INSERT INTO borrow_logs (user_id, item_id, action, quantity)
        VALUES (?, ?, 'returned', ?)
    ");
    $insert->bind_param("iii", $user_id, $item_id, $quantity);

    if ($insert->execute()) {

        // Return items to inventory
        $update = $conn->prepare("UPDATE inventory SET quantity = quantity + ? WHERE id = ?");
        $update->bind_param("ii", $quantity, $item_id);
        $update->execute();

        // ⭐ CREATE A NEW 'Returned' CARD FOR ADMIN
        $return_card = $conn->prepare("
            INSERT INTO inventory (item_name, category, status, quantity, created_by, created_at, updated_at)
            SELECT item_name, category, 'Returned', ?, ?, NOW(), NOW()
            FROM inventory WHERE id = ?
        ");
        $return_card->bind_param("isi", $quantity, $fullname, $item_id);
        $return_card->execute();

        $_SESSION['success_message'] = "Item '{$borrow['item_name']}' returned successfully!";
        header("Location: mainstudentreturn.php");
        exit;
    }

}



// ⭐ FETCH ITEMS THAT STILL HAVE REMAINING BORROWED QUANTITY
$items = $conn->prepare("
    SELECT 
        i.id,
        i.item_name,
        (
            SUM(CASE WHEN b.action = 'borrowed' THEN b.quantity ELSE 0 END) -
            SUM(CASE WHEN b.action = 'returned' THEN b.quantity ELSE 0 END)
        ) AS remaining_borrowed
    FROM borrow_logs b
    JOIN inventory i ON b.item_id = i.id
    WHERE b.user_id = ?
    GROUP BY b.item_id
    HAVING remaining_borrowed > 0
");
$items->bind_param("i", $user_id);
$items->execute();
$items_result = $items->get_result();

?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Return Item</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-10 col-md-12 col-sm-12">
            <div class="card shadow-lg">
                <div class="card-body">

                    <h3 class="card-title text-center mb-4">RETURN FORM</h3>

                    <?php if ($success_message): ?>
                        <div class="alert alert-success"><?= htmlspecialchars($success_message) ?></div>
                    <?php endif; ?>

                    <?php if ($error_message): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($error_message) ?></div>
                    <?php endif; ?>

                    <form method="POST">

                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($fullname) ?>" readonly
                                style="box-shadow:0 4px 8px rgba(0,0,0,0.2);">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">School I.D Number</label>
                            <input type="text" class="form-control" value="<?= htmlspecialchars($username) ?>" readonly
                                style="box-shadow:0 4px 8px rgba(0,0,0,0.2);">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Select Borrowed Item</label>
                            <select name="item_id" class="form-control" required
                                style="box-shadow:0 4px 8px rgba(0,0,0,0.2);">
                                <option value="">-- Select Item --</option>

                                <?php while ($row = $items_result->fetch_assoc()): ?>
                                    <option value="<?= $row['id'] ?>">
                                        <?= htmlspecialchars($row['item_name']) ?> 
                                        (Remaining: <?= $row['remaining_borrowed'] ?>)
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Quantity to Return</label>
                            <input type="number" name="quantity" class="form-control" min="1" value="1" required
                                style="box-shadow:0 4px 8px rgba(0,0,0,0.2);">
                        </div>

                        <center><h4>YEYYY!!!</h4></center>
                        <center><p>(Good job, you returned the item!)</p></center>

                        <div class="text-center">
                            <button type="submit" name="return_submit" class="btn btn-primary btn-lg"
                                style="box-shadow:0 4px 8px rgba(0,0,0,0.2);">
                                Return Item
                            </button>
                        </div>

                    </form>

                    <div class="mt-3 text-center">
                        <a href="mainstudentuserprofile.php" class="btn btn-secondary">Back to Profile</a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
