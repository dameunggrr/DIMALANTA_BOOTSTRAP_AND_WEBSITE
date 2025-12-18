<?php
session_start();

include 'db.php';
$error = "";

if (isset($_GET['error'])) {
    $error = $_GET['error'];
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>digitalinventory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
  </head>
  
  <body class="bg-black d-flex align-items-center justify-content-center"> 
    
    <div class="bg-image2-wrapper">
      
      <div class="col-lg-4 col-md-6 col-sm-8" style="max-width: 450px;">
        <div class="card shadow-lg">
          <div class="card-body">
            <h3 class="card-title text-center mb-4">LOG-IN</h3>

            <?php if (!empty($error)) { ?>
                <div class="alert alert-danger text-center"><?php echo $error; ?></div>
            <?php } ?>

            <form action="login.php" method="POST">
              <input type="hidden" name="expected_role" value="admin">
              <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <input 
                  type="text" 
                  name="username"
                  class="form-control" 
                  id="username" 
                  placeholder="Enter your username" 
                  required
                />
              </div>
              
              <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input 
                  type="password" 
                  name="password"
                  class="form-control" 
                  id="password" 
                  placeholder="Enter your password" 
                  required minlength="6"
                />
              </div>
              
              <div class="text-center">
                <button type="submit" class="btn btn-primary btn-lg w-100">Login</button>
              </div>
            </form>

          </div>
        </div>
      </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
