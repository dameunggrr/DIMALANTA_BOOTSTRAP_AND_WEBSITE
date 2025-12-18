<?php
session_start();
require 'db_connect.php';
require 'roles.php';

requireAdmin(); // Only admin can access

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch user info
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
<title>Admin Profile</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">
<style>.profile-pic {width:150px;height:150px;object-fit:cover;}</style>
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

<br><br><br><br>

<div class="container py-5">
    <!-- PROFILE HEADER -->
    <div class="text-center mb-4">
        <div class="position-relative d-inline-block">
            <img src="<?= $user['profile_image'] ? 'uploads/'.$user['profile_image'] : 'images/adminlogo.png' ?>" class="rounded-circle profile-pic">
            <form action="upload_profile_picture.php" method="POST" enctype="multipart/form-data">
                <input type="file" name="image" id="uploadImg" hidden onchange="this.form.submit()">
                <button type="button" class="btn btn-primary btn-sm position-absolute bottom-0 end-0 rounded-circle"
                        onclick="document.getElementById('uploadImg').click()">
                    <i class="fas fa-camera"></i>
                </button>
            </form>
        </div>
        <h3 class="mt-3"><?= $user['firstname'] . " " . $user['lastname'] ?></h3>
        <p class="text-muted"><?= ucfirst($user['role']) ?></p>
    </div>

    <!-- MAIN CARD -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h4 class="mb-3">Personal Information</h4>
            <form action="update_profile.php" method="POST">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label>First Name</label>
                        <input style="box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);" placeholder="Enter Your Name" type="text" name="firstname" class="form-control" value="<?= $user['firstname'] ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label>Last Name</label>
                        <input style="box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);" placeholder="Enter Your Name" type="text" name="lastname" class="form-control" value="<?= $user['lastname'] ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label>Email</label>
                        <input style="box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);" placeholder="*****@gmail.com Your Name" type="email" name="email" class="form-control" value="<?= $user['email'] ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label>Phone</label>
                        <input style="box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);" placeholder="09*********" type="text" name="phone" class="form-control" value="<?= $user['phone'] ?>">
                    </div>
                    <div class="col-12">
                        <label>Bio</label>
                        <textarea style="box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19);" placeholder="Write something about yourself." class="form-control" name="bio" rows="4"><?= $user['bio'] ?></textarea>
                    </div>
                </div>
                <button class="btn btn-primary mt-3">Save Changes</button>
            </form>
        </div>
    </div>

    <!-- SECURITY & ACTIVITY -->
 <div class="row">
    <div class="col-12">
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h5>Security</h5>
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" checked>
                    <label class="form-check-label">Two-Factor Authentication</label>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" checked>
                    <label class="form-check-label">Email Notifications</label>
                </div>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h5>Recent Activity</h5>
                <?php if ($logs->num_rows > 0): ?>
                    <?php while ($log = $logs->fetch_assoc()): ?>
                        <div class="activity-item mb-3">
                            <strong><?= $log['action'] ?></strong><br>
                            <small class="text-muted"><?= $log['created_at'] ?></small>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div>No recent activity.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
