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

// Session variables
$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];   // School ID
$fullname = $_SESSION['fullname'];   // Real full name

// Handle success message after redirect
$success_message = '';
$error_message = '';

if (isset($_SESSION['success_message'])) {
    $success_message = $_SESSION['success_message'];
    unset($_SESSION['success_message']);
}

if (isset($_SESSION['error_message'])) {
    $error_message = $_SESSION['error_message'];
    unset($_SESSION['error_message']);
}


// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['borrow_submit'])) {
    $item_id = intval($_POST['item_id']);
    $quantity = intval($_POST['quantity']);

    // Check item exists and enough quantity
    $stmt = $conn->prepare("SELECT item_name, category, quantity FROM inventory WHERE id = ?");
    $stmt->bind_param("i", $item_id);
    $stmt->execute();
    $item = $stmt->get_result()->fetch_assoc();

    if (!$item) {
        $_SESSION['error_message'] = "Selected item does not exist.";
        header("Location: mainstudentborrow.php");
        exit;
    }

    if ($quantity < 1 || $quantity > $item['quantity']) {
        $_SESSION['error_message'] = "Invalid quantity. Available: {$item['quantity']}.";
        header("Location: mainstudentborrow.php");
        exit;
    }

    // Insert borrow log
    $insert = $conn->prepare("
        INSERT INTO borrow_logs (user_id, item_id, action, quantity) 
        VALUES (?, ?, 'borrowed', ?)
    ");
    $insert->bind_param("iii", $user_id, $item_id, $quantity);

    if ($insert->execute()) {

        // Insert a new 'Borrowed' card for admin
        $borrow_card = $conn->prepare("
            INSERT INTO inventory (item_name, category, status, quantity, created_by, created_at, updated_at)
            SELECT item_name, category, 'Borrowed', ?, ?, NOW(), NOW()
            FROM inventory WHERE id = ?
        ");
        $borrow_card->bind_param("isi", $quantity, $fullname, $item_id);
        $borrow_card->execute();

        // Deduct quantity from inventory
        $update = $conn->prepare("UPDATE inventory SET quantity = quantity - ? WHERE id = ?");
        $update->bind_param("ii", $quantity, $item_id);
        $update->execute();

        // ⭐ PREVENT DUPLICATE SUBMISSION (POST → REDIRECT → GET)
        $_SESSION['success_message'] = "Item '{$item['item_name']}' borrowed successfully!";
        header("Location: mainstudentborrow.php");
        exit;

    } else {
        $_SESSION['error_message'] = "Failed to record borrow. Try again.";
        header("Location: mainstudentborrow.php");
        exit;
    }
}

/* ---------------------------------------------------------
   FETCH INVENTORY FOR DROPDOWN  — ONLY SHOW "WORKING" ITEMS
------------------------------------------------------------ */
$items_result = $conn->query("
    SELECT id, item_name, quantity 
    FROM inventory 
    WHERE status = 'Working' AND quantity > 0 
    ORDER BY item_name ASC
");
?>

<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Borrow Item</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-10 col-md-12 col-sm-12">
            <div class="card shadow-lg">
                <div class="card-body">
                    <h3 class="card-title text-center mb-4">Borrow Form</h3>

                    <?php if ($success_message): ?>
                        <div class="alert alert-success"><?= htmlspecialchars($success_message) ?></div>
                    <?php endif; ?>
                    <?php if ($error_message): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($error_message) ?></div>
                    <?php endif; ?>

                    <form method="POST">
                        <div class="mb-3">
                            <label for="name" class="form-label">Full Name</label>
                            <input 
                                style="box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);"
                                type="text" 
                                class="form-control" 
                                id="name" 
                                name="fullname" 
                                value="<?= htmlspecialchars($fullname) ?>" readonly
                            />
                        </div>

                        <div class="mb-3">
                            <label for="schoolid" class="form-label">School I.D Number</label>
                            <input 
                                style="box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);"
                                type="text" 
                                class="form-control" 
                                id="schoolid" 
                                name="schoolid" 
                                value="<?= htmlspecialchars($username) ?>" readonly
                            />
                        </div>

                        <div class="mb-3">
                            <label for="item" class="form-label">Item</label>
                            <select style="box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);" name="item_id" class="form-control" id="item" required>
                                <option value="">-- Select Item --</option>
                                <?php while ($row = $items_result->fetch_assoc()): ?>
                                    <option value="<?= $row['id'] ?>">
                                        <?= htmlspecialchars($row['item_name']) ?> (Available: <?= $row['quantity'] ?>)
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="quantity" class="form-label">Quantity</label>
                            <input 
                                style="box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);"
                                type="number" 
                                class="form-control" 
                                name="quantity" 
                                id="quantity" 
                                min="1" 
                                value="1" 
                                required
                            />
                        </div>

                        <h5>REMINDER:</h5>
                        <p>(The item must be returned within a one-week duration period. 
                        Failure to return the item on time requires the submission of a report justifying the delay.)</p>

                        <div class="text-center">
                            <button type="submit" name="borrow_submit" class="btn btn-primary btn-lg">Borrow</button>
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
