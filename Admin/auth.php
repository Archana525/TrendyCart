<?php
// admin/auth.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Security Check:
// 1. Is the user logged in?
// 2. Is their role set to 'admin'?
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    // If not, redirect them to the public login page
    header("Location: ../login.php");
    exit();
}
?>