<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include 'db.php';

// Redirect if already logged in
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: mainadminuser.php");
        exit();
    } elseif ($_SESSION['role'] === 'student') {
        header("Location: mainstudentuser.php");
        exit();
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $expected_role = $_POST['expected_role']; // admin or student
    
    // Decide which login page to redirect back to
    $redirectPage = ($expected_role === "admin") ? "loginadmin.php" : "loginstudent.php";

    // Get user by username
    $stmt = $conn->prepare("SELECT id, username, password, role, fullname FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if user exists
    if ($result->num_rows !== 1) {
        header("Location: $redirectPage?error=User not found");
        exit();
    }

    $user = $result->fetch_assoc();


    // Check if role matches (admin/student)
    if ($user['role'] !== $expected_role) {
        header("Location: $redirectPage?error=No account found");
        exit();
    }

    // Verify password
    if (!password_verify($password, $user['password'])) {
        header("Location: $redirectPage?error=Incorrect password");
        exit();
    }

    // SUCCESS: Login user
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];
    $_SESSION['fullname'] = $user['fullname'];


    if ($user['role'] === 'admin') {
        header("Location: mainadminuser.php");
    } else {
        header("Location: mainstudentuser.php");
    }
    
    exit();
}

// No POST = show login page HTML
?>
