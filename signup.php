<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include 'db.php'; 

// When form is submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $fullname = trim($_POST['fullname']);
    $schoolid = trim($_POST['schoolid']);
    $password = trim($_POST['password']);
    $role = strtolower(trim($_POST['role']));

    // Basic validation
    if (empty($fullname) || empty($schoolid) || empty($password) || empty($role)) {
        $error = "All fields are required.";
    } else {

        // Check if username already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $schoolid);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "School ID Number is already registered.";
        } else {

            // Hash the password
            $hashed_pass = password_hash($password, PASSWORD_BCRYPT);

            // Insert into users table
            $insert = $conn->prepare("INSERT INTO users (username, password, role, fullname) VALUES (?, ?, ?, ?)");
            $insert->bind_param("ssss", $schoolid, $hashed_pass, $role, $fullname);

            if ($insert->execute()) {
                $success = "Account created successfully! Redirecting...";

                if ($role === "student") {
                    header("Refresh: 1; URL=loginstudent.php");
                } else if ($role === "admin") {
                    header("Refresh: 1; URL=loginadmin.php");
                }
                exit();
            } else {
                $error = "Registration failed. Please try again.";
            }
        }
    }
}
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>digitalinventory - Sign Up</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="bg-image2-wrapper">

        <div class="card shadow-lg w-100" style="max-width: 480px;">
            <div class="card-body">

                <div class="text-center">
                    <h1 class="card-title h3">SIGN-UP</h1>
                    <p class="card-text text-muted">Create your account below</p>
                </div>

                <!-- SUCCESS / ERROR MESSAGES -->
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>

                <?php if (!empty($success)): ?>
                    <div class="alert alert-success"><?= $success ?></div>
                <?php endif; ?>

                <div class="mt-4">
                    <form action="signup.php" method="POST">

                        <div class="mb-4">
                            <label class="form-label text-muted">Full Name</label>
                            <input type="text" name="fullname" class="form-control" placeholder="(First Name, Last Name, MI)" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-muted">School ID Number</label>
                            <input type="text" name="schoolid" class="form-control" placeholder="24-SHS-QC..." required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-muted">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Password" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label text-muted">User Type</label>
                            <select class="form-control" name="role" required>
                                <option value="">Select Role</option>
                                <option value="admin">ADMIN</option>
                                <option value="student">STUDENT</option>
                            </select>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">SIGN-UP</button>
                        </div>

                    </form>
                </div>

            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
