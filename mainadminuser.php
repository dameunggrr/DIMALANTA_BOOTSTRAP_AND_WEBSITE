<?php
session_start();

// Must be logged in AND must be admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: loginadmin.php?error=Access denied");
    exit();
}

// ⛔ Prevent browser from caching the dashboard
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

// ⛔ Block access if not logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: loginadmin.php?error=Please login again");
    exit();
}

$username = $_SESSION['username'];
$role = $_SESSION['role'];
?>


<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>digitalinventory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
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



    <!--container-->
    <section class="hero-section">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <br>
                <br>
                <br>
                <br>
                <br>
                <br>
            </div>
        </div>
    </div>
    </section>

    <!-- List of tools and equipment -->
  <div class="container mt-4">
    <div style="background: linear-gradient(rgb, rgb(194, 194, 255));" class="p-5 mb-4 bg-light rounded-3">
        <h3>Welcome, Administrator!</h3>
        <center><p class="lead">D.I.T.S. (Digital Inventory Tracking System) is our centralized, 
            web-based resource management platform designed specifically for the CSS Laboratory.
            I serve as the authoritative data layer for all equipment transactions, meticulously 
            logging the utilization and return of every tool and resource. My primary objective 
            is to deliver real-time oversight and ensure absolute accountability within the lab
             environment.</p></center>
            <br>
            <h4>
            <Bold><i><center class="text-primary">D.I.T.S.<br>
                Track It, Learn Better.</center></i></Bold>
            </h4>
    </div>
<br>


    <div class="p-5 mb-4 bg-light rounded-3">
        <h2>Please select an action:</h2>
            <div class="d-flex flex-column flex-md-row justify-content-center gap-3">
                <a style="font-size: 25px;" href="view_logs.php" class="btn btn-primary">
                    <i class="fab fa-apple"></i> TRANSACTION RECORDS
                </a>

                <a style="font-size: 25px;" href="mainadmincis.php" class="btn btn-primary">
                    <i class="fab fa-google-play"></i> COMPLETE INVENTORY STATUS
                </a>
            </div>

    </div>
</div>
<!-- Footer -->
<footer class="footer py-4 bg-dark text-light">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-center align-items-center gap-1 pt-3">
            <div class="col-12 col-md-4 mb-2">
                <a class="text-light text-decoration-none d-block mb-2" href="#">Privacy Policy</a>
            </div>
            <div class="col-12 col-md-4 mb-2">
                <a class="text-light text-decoration-none d-block mb-2" href="#">Terms of Service</a>
            </div>
            <div class="col-12 col-md-4 mb-2">
                <a class="text-light text-decoration-none d-block mb-2" href="#">Contact Us</a>
            </div>
        </div>
    </div>
</footer>






    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>

