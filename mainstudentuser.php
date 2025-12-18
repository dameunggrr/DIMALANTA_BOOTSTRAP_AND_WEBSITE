<?php
session_start();

// Must be logged in AND must be admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'student') {
    header("Location: loginadmin.php?error=Access denied");
    exit();
}

// ⛔ Prevent browser from caching the dashboard
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
header("Expires: 0");

// ⛔ Block access if not logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'student') {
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
                    <a class="navbar-brand logo" href="mainstudentuser.php">
                        <i class="fas fa-gem"></i>
                        <img src="images/logo.png" height="50px" alt="Website Logo">
                        D.I.T.S 
                    </a>
                    
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav2">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    
                    <div class="collapse navbar-collapse" id="navbarNav2">
                        <ul class="navbar-nav ms-auto">
                            <li class="nav-item">
                                <a class="nav-link active" href="mainstudentuser.php">Home</a>
                            </li>
                             <li class="nav-item">
                                <a class="nav-link" href="student_logs.php">History</a>
                            </li>
                            <li class="nav-item">
                                <a class="btn btn-outline-light ms-2" href="mainstudentuserprofile.php">Profile</a>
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
        <h3>Welcome!</h3>
        <center><p class="lead">D.I.T.S., also known as your Digital Inventory Tracking System, 
            your friendly web-based tracker for our designated CSS Laboratory. 
            I am here to diligently record all tools and equipment you borrow and return.
             My purpose is to ensure a well-organized laboratory environment,
             preventing the loss of any resources, keeping track of the tools and equipment
              you utilize, and ultimately fostering effective and efficient learning.
               Please don't hesitate to use me!</p></center>
            <br>
            <h4>
            <Bold><i><center class="text-primary">D.I.T.S.<br>
                Track It, Learn Better.</center></i></Bold>
            </h4>
    </div>
<br>


    <div class="p-5 mb-4 bg-light rounded-3">
        <h2>Please select an action:</h2>
                <center><a style="font-size: 25px;" href="mainstudentborrow.php" class="btn btn-primary">
                    <i class="fab fa-apple"></i>BORROW
                </a>
                <a style="font-size: 25px;" href="mainstudentreturn.php" class="btn btn-primary">
                    <i class="fab fa-google-play"></i>RETURN
                </a></center>
    </div>
</div>
<!-- Footer -->
<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="footer-links">
                    <a style="margin: 50px" href="#">Privacy Policy </a>
                    <a style="margin: 50px" href="#">Terms of Service</a>
                    <a style="margin: 50px" href="#">Contact Us</a>
                </div>
            </div>
        </div>
    </div>
</footer>





    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>

