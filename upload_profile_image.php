<?php
session_start();
require 'db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: loginstudent.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Ensure folder exists
if (!is_dir("uploads")) {
    mkdir("uploads", 0777, true);
}

if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === 0) {

    $imageName = time() . "_" . basename($_FILES['profile_image']['name']);
    $targetPath = "uploads/" . $imageName;

    $allowed = ["jpg", "jpeg", "png"];
    $ext = strtolower(pathinfo($imageName, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {
        header("Location: mainstudentuserprofile.php?error=invalid_image");
        exit;
    }

    // Move uploaded file
    if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $targetPath)) {

        // Update database
        $stmt = $conn->prepare("UPDATE users SET profile_image=? WHERE id=?");
        $stmt->bind_param("si", $imageName, $user_id);
        $stmt->execute();

        // Log action
        $log = $conn->prepare("INSERT INTO logs (user_id, action) VALUES (?, 'Updated Profile Picture')");
        $log->bind_param("i", $user_id);
        $log->execute();
    }
}

// Redirect back
header("Location: mainstudentuserprofile.php?updated_image=1");
exit;
?>
