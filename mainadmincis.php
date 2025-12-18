<?php
session_start();

// Must be logged in AND must be admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: loginadmin.php?error=Access denied");
    exit();
}

// =======================================================
//  DATABASE CONNECTION
// =======================================================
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
    <title>digitalinventory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
    <style>
        #inventoryList {
    display: flex !important;
    flex-wrap: wrap !important;
    flex-direction: row !important;
    justify-content: flex-start !important;
    padding-bottom: 20rem !important; 
    gap: 15px !important;
}

/* Default size for desktop */
.navbar .inventory-title {
    font-size: 22px;
    letter-spacing: 2px;
}

/* Smaller screens */
@media (max-width: 992px) {
    .navbar .inventory-title {
        font-size: 16px;  /* shrink text */
        letter-spacing: 1px;
    }
}

@media (max-width: 768px) {
    .navbar .inventory-title {
        font-size: 14px;  /* shrink further for mobile */
        letter-spacing: 0.5px;
    }
}


.inventory-card {
    width: 250px !important;   /* card width */
    min-height: 140px;
}

/* Arrow next to the card in mobile view */
@media (max-width: 768px) {
    .category-row {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 15px;
    }

    .category-row .arrow {
        cursor: pointer;
        font-size: 30px;
        font-weight: bold;
        transition: transform 0.3s ease;
        user-select: none;
        color: #0d6efd;
        display: none; /* hide initially */
        margin-left: 10px;
        margin-top: 0;
    }

    .category-row .arrow:hover {
        transform: translateX(10px) scale(1.2);
        color: #084298;
    }
}


    </style>
</head>
  <body>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <!--Navbar-->
<nav style="backdrop-filter: blur(10px);" class="navbar navbar-expand-lg navbar-dark navbar-gradient fixed-top">
    <div class="container">

        <!-- LEFT: Logo -->
        <a class="navbar-brand logo" href="mainadminuser.php">
            <img src="images/logo.png" height="40px" alt="Website Logo">
            D.I.T.S
        </a>


<!-- CENTER: INVENTORY -->
<div class="position-absolute start-50 translate-middle-x inventory-title text-white fw-bold">
    INVENTORY
</div>


        <!-- Right side toggler -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav2">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- RIGHT: Menu -->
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

<!-- MAIN LAYOUT -->
<div class="container-fluid mt-5 pt-5">
    <div class="row g-4">

        <!-- LEFT SIDE (9 columns) -->
        <div class="col-lg-9">

            <!-- ADD ITEM SECTION -->
            <div class="white-box p-3 shadow-sm mb-3 bg-white rounded">

                <!-- Center small form -->
                <form method="POST" action="">
                    <div class="d-flex justify-content-center">
                        <div class="d-flex flex-column align-items-center" style="width: 200px;">

                            <div class="mb-2 w-100">
                                <label class="form-label fw-bold mb-1" style="font-size: 13px;">Your Name</label>
                                <input 
                                    type="text" 
                                    name="created_by" 
                                    class="border border-black form-control form-control-sm" 
                                    value="<?php echo $_SESSION['username']; ?>" 
                                    readonly
                                >

                            </div>

                            <div class="mb-2 w-100">
                                <label class="form-label fw-bold mb-1" style="font-size: 13px;">Item Name</label>
                                <input type="text" name="item_name" class="border border-black form-control form-control-sm" placeholder="Enter Item Name" required>
                            </div>

                            <div class="mb-2 w-100">
                                <label class="form-label fw-bold mb-1" style="font-size: 13px;">Category</label>
                                <select name="category" class="border border-black form-select form-select-sm" required>
                                    <option value="" disabled selected>Select Category</option>
                                    <option>CPU</option><option>GPU</option><option>Motherboard</option>
                                    <option>RAM</option><option>Storage</option><option>Power Supply</option>
                                    <option>Monitor</option><option>Keyboard</option><option>Mouse</option>
                                    <option>Cables</option><option>Other</option>
                                </select>
                            </div>

                            <div class="mb-2 w-100">
                                    <label class="form-label fw-bold mb-1" style="font-size: 13px;">Quantity</label>
                                    <input type="number" name="quantity" class="border border-black form-control form-control-sm" min="1" value="1" required>
                            </div>


                            <div class="mb-2 w-100">
                                <label class="form-label fw-bold mb-1" style="font-size: 13px;">Status</label>
                                <select name="status" class="border border-black form-select form-select-sm" required>
                                    <option value="" disabled selected>Select Status</option>
                                    <option>Working</option>
                                    <option>Defective</option>
                                    <option>Borrowed</option>
                                    <option>Returned</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary btn-sm fw-bold mt-2 w-100" style="font-size: 13px;">Add Item</button>

                        </div>
                    </div>
                </form>



    <?php
        // ========== HANDLE ADD FORM ==========

                if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $item_name  = $conn->real_escape_string($_POST['item_name']);
            $category   = $conn->real_escape_string($_POST['category']);
            $status     = $conn->real_escape_string($_POST['status']);
            $created_by = $conn->real_escape_string($_POST['created_by']);
            $quantity   = intval($_POST['quantity']); // <-- FIX ADDED

            // FIXED INSERT QUERY (quantity added)
            $sql_inventory = "INSERT INTO inventory (item_name, category, status, quantity, created_by, created_at, updated_at)
                            VALUES ('$item_name', '$category', '$status', $quantity, '$created_by', NOW(), NOW())";

            $sql_log = "INSERT INTO activity_logs (item_name, category, status, created_by, created_at)
                        VALUES ('$item_name', '$category', '$status', '$created_by', NOW())";

            if ($conn->query($sql_inventory) && $conn->query($sql_log)) {
                echo "<script>alert('Item added successfully'); window.location='mainadmincis.php';</script>";
            } else {
                echo "<script>alert('Error adding item');</script>";
            }
        }

        ?>

            </div>

            <!-- FILTER SECTION -->
            <div class="mb-2">
                <label class="form-label fw-bold">Filter by Status</label>
                <select id="statusFilter" class="form-select form-select-sm w-auto bg-transparent text-white border-light">
                    <option value="All" selected>All</option>
                    <option value="Working">Working</option>
                    <option value="Defective">Defective</option>
                    <option value="Borrowed">Borrowed</option>
                    <option value="Returned">Returned</option>
                </select>
            </div>

        <!-- INVENTORY LIST -->
        <div id="inventoryList">

        <style>
            /* FIXED: make each category label take full width */
            #inventoryList h4 {
                width: 100%;
                display: block;
            }

            /* Row that contains the cards + arrow */
            .category-row {
                display: flex;
                flex-wrap: nowrap;
                align-items: center;
                gap: 15px;
                margin-bottom: 20px;
            }

            /* Arrow styling and animation */
            .category-row .arrow {
                cursor: pointer;
                font-size: 60px;
                font-weight: bold;
                margin-left: 10px;
                transition: transform 0.3s ease;
                user-select: none;
                color: #0d6efd;
            }
            .category-row .arrow:hover {
                transform: translateX(10px) scale(1.2);
                color: #084298; /* slightly darker blue on hover */
            }
        </style>

        <?php
        $sql = "SELECT * FROM inventory ORDER BY category ASC, id DESC";
        $result = $conn->query($sql);

        if ($result->num_rows == 0) {
            echo "<p>No inventory items found.</p>";
        } else {

            $categories = [];

            while ($row = $result->fetch_assoc()) {
                $categories[$row['category']][] = $row;
            }

            foreach ($categories as $catName => $items) {

                $safeCatID = preg_replace('/[^a-zA-Z0-9]/', '', $catName);

                // CATEGORY LABEL (now forced into new line)
                echo "<h4 class='fw-bold mt-4 mb-2'>$catName</h4>";

                // FIXED — cards are in their own flex row
                echo "<div class='category-row'>";

                foreach ($items as $index => $row) {


                    $item_name  = htmlspecialchars($row['item_name']);
                    $category   = htmlspecialchars($row['category']);
                    $status     = htmlspecialchars($row['status']);
                    $created_by = htmlspecialchars($row['created_by']);
                    $created_at = htmlspecialchars($row['created_at']);
                    $updated_at = htmlspecialchars($row['updated_at']);
                    $quantity   = htmlspecialchars($row['quantity']);

                    echo "
                    <div class='inventory-card border rounded p-2 shadow-sm'
                        style='background:white; border-left:6px solid #0d6efd;'
                        data-status='{$status}'>
                        
                        <h6 class='fw-bold mb-1'>{$item_name}</h6>
                        <small><strong>Category:</strong> {$category}</small><br>
                        <small><strong>Status:</strong> {$status}</small><br>
                        <small><strong>Quantity:</strong> {$quantity}</small><br>
                        <small><strong>Added by:</strong> {$created_by}</small><br>
                        <small><strong>Created on:</strong> {$created_at}</small><br>
                        <small><strong>Updated on:</strong> {$updated_at}</small>
                    </div>";
                }

                // ➤ SHOW MORE ARROW WITH ANIMATION CLASS
                if (count($items) > 1) {
                    echo "
                        <div data-bs-toggle='modal' 
                            data-bs-target='#modal$safeCatID' 
                            class='arrow' 
                            title='Show more'>
                            ➤
                        </div>";
                }


                echo "</div>"; // end category-row flex container

                // ---------- MODAL ----------
                echo "
                <div class='modal fade custom-modal' id='modal$safeCatID' tabindex='-1'>
                    <div class='modal-dialog modal-lg modal-dialog-centered'>
                        <div class='modal-content modal-animate'>

                            <div class='modal-header'>
                                <h5 class='modal-title fw-bold'>$catName — All Items</h5>
                                <button type='button' class='btn-close' data-bs-dismiss='modal'></button>
                            </div>

                            <div class='modal-body'>
                                <div class='d-flex flex-wrap gap-3'>";
                
                foreach ($items as $row) {
                    echo "
                    <div class='inventory-card border rounded p-2 shadow-sm'
                        style='background:white; border-left:6px solid #0d6efd; width:230px;'>

                        <h6 class='fw-bold mb-1'>{$row['item_name']}</h6>

                        <small><strong>Category:</strong> {$row['category']}</small><br>
                        <small><strong>Status:</strong> {$row['status']}</small><br>
                        <small><strong>Quantity:</strong> {$row['quantity']}</small><br>
                        <small><strong>Added by:</strong> {$row['created_by']}</small><br>
                        <small><strong>Created on:</strong> {$row['created_at']}</small><br>
                        <small><strong>Updated on:</strong> {$row['updated_at']}</small>
                    </div>";
                }

                echo "
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                ";
            }
        }
        ?>

        </div>

        </div> <!-- END LEFT COL -->

        <!-- RIGHT SIDE (3 columns) -->
        <div class="col-lg-3">
            <div class="white-box p-4 h-100 shadow-sm bg-white rounded">
                <h4 class="fw-bold mb-3 text-center">ACTIVITY LOGS</h4>

                <?php
                // Clean corrupted entries
                $conn->query("DELETE FROM activity_logs 
                              WHERE item_name = '' OR category = '' 
                              OR status = '' OR created_by = ''");

                $log_sql = "SELECT * FROM activity_logs ORDER BY id DESC LIMIT 20";
                $log_result = $conn->query($log_sql);

                if ($log_result->num_rows > 0) {
                    while ($log = $log_result->fetch_assoc()) {
                        echo "
                        <div class='border-bottom pb-2 mb-2'>
                            <strong>| {$log['item_name']}</strong><br>
                            | Category: {$log['category']}<br>
                            | Status: {$log['status']}<br>
                            | Added by: {$log['created_by']}<br>
                            | Added on: {$log['created_at']}<br>
                        </div>";
                    }
                } else {
                    echo "<p>No activity logs found.</p>";
                }
                ?>

                <div class="d-flex mt-3">
                    <a href='view_logs.php' class="btn btn-primary w-50 me-2">View Logs</a>
                    <a href='clear_logs.php' class="btn btn-primary w-50">Clear Logs</a>
                </div>

            </div>
        </div>

    </div> <!-- END ROW -->
</div> <!-- END CONTAINER -->


<!-- Footer -->
<footer class="footer p-1">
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

<script>
document.addEventListener('DOMContentLoaded', function() {
    const filter = document.getElementById('statusFilter');
    const inventoryList = document.getElementById('inventoryList');

    filter.addEventListener('change', function() {
        const selectedStatus = this.value;

        // Loop through each category-row to filter cards inside it
        const categoryRows = inventoryList.querySelectorAll('.category-row');

        categoryRows.forEach(row => {
            const cards = row.querySelectorAll('.inventory-card');
            let visibleCount = 0;

            cards.forEach(card => {
                const cardStatus = card.getAttribute('data-status');

                if (selectedStatus === 'All' || cardStatus === selectedStatus) {
                    card.style.display = 'block';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            // Also hide the arrow if no visible cards or less than max visible
            const arrow = row.querySelector('.arrow');
            if (arrow) {
                arrow.style.display = (visibleCount > 3) ? 'block' : 'none';
            }
        });
    });
});

function applyMobileLayout() {
    const isMobile = window.innerWidth <= 768;
    const rows = document.querySelectorAll('.category-row');

    rows.forEach(row => {
        const cards = row.querySelectorAll('.inventory-card');
        const arrow = row.querySelector('.arrow');

        // Reset visibility
        cards.forEach(card => card.style.display = 'block');
        if (arrow) arrow.style.display = 'block';

        if (isMobile) {
            // Show ONLY first 1 card
            cards.forEach((card, index) => {
                if (index > 0) card.style.display = 'none';
            });

            // Hide arrow if only 1 item exists
            if (cards.length <= 1 && arrow) arrow.style.display = 'none';

            // Move arrow next to the first card
            if (arrow) {
                row.appendChild(arrow);
            }

        } else {
            // DESKTOP MODE: show first 3 cards
            cards.forEach((card, index) => {
                if (index > 2) card.style.display = 'none';
            });

            // DESKTOP: Show arrow only if more than 3 items
            if (arrow) {
                if (cards.length > 3) arrow.style.display = 'block';
                else arrow.style.display = 'none';
            }
        }
    });
}

document.addEventListener('DOMContentLoaded', applyMobileLayout);
window.addEventListener('resize', applyMobileLayout);

</script>

</html>