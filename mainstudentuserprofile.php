<?php
session_start();
require 'db_connect.php';
require 'roles.php';

// Only allow logged-in students
requireStudent();

// Check login session
if (!isset($_SESSION['user_id'])) {
    header("Location: loginstudent.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* =======================================================
   SAVE CHANGES (UPDATE PROFILE)
======================================================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_profile'])) {

    $firstname = $_POST['firstname'];
    $lastname  = $_POST['lastname'];
    $email     = $_POST['email'];
    $phone     = $_POST['phone'];
    $bio       = $_POST['bio'];

    $update = $conn->prepare("UPDATE users SET firstname=?, lastname=?, email=?, phone=?, bio=? WHERE id=?");
    $update->bind_param("sssssi", $firstname, $lastname, $email, $phone, $bio, $user_id);

    if ($update->execute()) {
        // Log the update
        $log_stmt = $conn->prepare("INSERT INTO logs (user_id, action) VALUES (?, 'Updated Profile')");
        $log_stmt->bind_param("i", $user_id);
        $log_stmt->execute();

        $success_message = "Profile updated successfully!";
    } else {
        $error_message = "Failed to update profile.";
    }
}

/* =======================================================
   FETCH USER DATA
======================================================= */
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

// Fetch activity logs
$logs_stmt = $conn->prepare("SELECT * FROM logs WHERE user_id = ? ORDER BY created_at DESC LIMIT 10");
$logs_stmt->bind_param("i", $user_id);
$logs_stmt->execute();
$logs = $logs_stmt->get_result();
?>


<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>digitalinventory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">

    <style>
        .profile-pic { width:150px; height:150px; object-fit:cover; }
    </style>
</head>

<body>

<!--nav bar-->
<nav style="backdrop-filter: blur(10px);" class="navbar navbar-expand-lg navbar-dark navbar-gradient fixed-top">
    <div class="container">

        <!-- LEFT: Logo -->
        <a class="navbar-brand logo" href="mainadminuser.php">
            <img src="images/logo.png" height="40px" alt="Website Logo">
            D.I.T.S
        </a>

        <!-- BURGER -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav2"
                aria-controls="navbarNav2" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- COLLAPSIBLE CONTENT -->
        <div class="collapse navbar-collapse" id="navbarNav2">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="mainadminuser.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="view_logs.php">History</a>
                </li>
                <li class="nav-item">
                    <a class="btn btn-outline-light ms-2" href="mainadminuserprofile.php">Profile</a>
                </li>
            </ul>
        </div>

    </div>
</nav>

<section class="hero-section">
    <div class="container">
        <br><br><br><br><br><br>
    </div>
</section>

<!--content-->
<div class="bg-light">
    <div class="container py-5">
        <div class="row">

            <!-- SUCCESS / ERROR MESSAGES -->
            <div class="col-12 mb-3">
                <?php if (isset($success_message)): ?>
                    <div class="alert alert-success"><?= $success_message ?></div>
                <?php endif; ?>

                <?php if (isset($error_message)): ?>
                    <div class="alert alert-danger"><?= $error_message ?></div>
                <?php endif; ?>
            </div>

            <!-- Profile Header -->
            <div class="col-12 mb-4">
                <div class="text-center">
                    <div class="position-relative d-inline-block">
                        <img src="images/studentlogo.png" class="rounded-circle profile-pic" alt="Profile Picture">
                        <button class="btn btn-primary btn-sm position-absolute bottom-0 end-0 rounded-circle">
                            <i class="fas fa-camera"></i>
                        </button>
                    </div>
                    <h3 class="mt-3 mb-1"><?= $user['firstname'] . " " . $user['lastname'] ?></h3>
                    <p class="text-muted mb-3"><?= ucfirst($user['role']) ?></p>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        <div class="row g-0">

                            <!-- Sidebar -->
                            <div class="col-lg-3 border-end">
                                <div class="p-4">
                                    <div class="nav flex-column nav-pills">
                                        <a class="nav-link active"><i class="fas fa-user me-2"></i>Personal Info</a>
                                        <a class="nav-link"><i class="fas fa-lock me-2"></i>Security</a>
                                        <a class="nav-link"><i class="fas fa-bell me-2"></i>Notifications</a>
                                        <a class="nav-link"><i class="fas fa-credit-card me-2"></i>Billing</a>
                                        <a class="nav-link"><i class="fas fa-chart-line me-2"></i>Activity</a>
                                    </div>
                                </div>
                            </div>

                            <!-- Content Area -->
                            <div class="col-lg-9">
                                <div class="p-4">

                                    <!-- Personal Information -->
                                    <div class="mb-4">
                                        <h5 class="mb-4">Personal Information</h5>

                                        <form method="POST">
                                            <input type="hidden" name="save_profile" value="1">

                                            <div class="row g-3">

                                                <div class="col-md-6">
                                                    <label class="form-label">First Name</label>
                                                    <input style="box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);"
                                                           placeholder="Enter Your Name"
                                                           type="text" 
                                                           name="firstname" 
                                                           class="form-control" 
                                                           value="<?= $user['firstname'] ?>" required>
                                                </div>

                                                <div class="col-md-6">
                                                    <label class="form-label">Last Name</label>
                                                    <input style="box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);"
                                                           placeholder="Enter Your Name"
                                                           type="text" 
                                                           name="lastname" 
                                                           class="form-control" 
                                                           value="<?= $user['lastname'] ?>" required>
                                                </div>

                                                <div class="col-md-6">
                                                    <label class="form-label">Email</label>
                                                    <input style="box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);"
                                                           placeholder="*****@gmail.com"
                                                           type="email" 
                                                           name="email" 
                                                           class="form-control" 
                                                           value="<?= $user['email'] ?>" required>
                                                </div>

                                                <div class="col-md-6">
                                                    <label class="form-label">Phone Number</label>
                                                    <input style="box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);"
                                                           placeholder="09*********" 
                                                           type="tel" 
                                                           name="phone" 
                                                           class="form-control" 
                                                           value="<?= $user['phone'] ?>">
                                                </div>

                                                <div class="col-12">
                                                    <label class="form-label">Bio</label>
                                                    <textarea style="box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);" name="bio"  placeholder="Write something about yourself." class="form-control" rows="4"><?= $user['bio'] ?></textarea>
                                                </div>

                                            </div>

                                            <button class="btn btn-primary mt-3">Save Changes</button>
                                        </form>
                                    </div>

                                    <!-- Settings Cards (unchanged) -->
                                    <div class="row g-4 mb-4">
                                        <div class="col-md-6">
                                            <div class="settings-card card">
                                                <div class="card-body">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <div>
                                                            <h6 class="mb-1">Two-Factor Authentication</h6>
                                                            <p class="text-muted mb-0 small">Add an extra layer of security</p>
                                                        </div>
                                                        <div class="form-check form-switch">
                                                            <input class="form-check-input" type="checkbox" checked>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="settings-card card">
                                                <div class="card-body">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <div>
                                                            <h6 class="mb-1">Email Notifications</h6>
                                                            <p class="text-muted mb-0 small">Receive activity updates</p>
                                                        </div>
                                                        <div class="form-check form-switch">
                                                            <input class="form-check-input" type="checkbox" checked>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Recent Activity -->
                                    <div>
                                        <h5 class="mb-4">Recent Activity</h5>

                                        <?php if ($logs->num_rows > 0): ?>
                                            <?php while ($log = $logs->fetch_assoc()): ?>
                                                <div class="activity-item mb-3">
                                                    <strong><?= $log['action'] ?></strong>
                                                    <p class="text-muted small"><?= $log['created_at'] ?></p>
                                                </div>
                                            <?php endwhile; ?>
                                        <?php else: ?>
                                            <div class="activity-item mb-3">
                                                <strong>Signed Up</strong>
                                                <p class="text-muted small"><?= $user['created_at'] ?></p>
                                            </div>
                                        <?php endif; ?>

                                    </div>

                                </div>
                            </div>

                        </div> <!-- row -->
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="footer-links">
            <a style="margin: 50px" href="#">Privacy Policy</a>
            <a style="margin: 50px" href="#">Terms of Service</a>
            <a style="margin: 50px" href="#">Contact Us</a>
        </div>
    </div>
</footer>

</body>
</html>
