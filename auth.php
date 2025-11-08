<?php
// Start session only once
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Function: require login
function requireLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }
}

// Function: require admin role
function requireAdmin() {
    requireLogin();
    if ($_SESSION['role'] !== 'admin') {
        die("❌ Access denied. Admins only.");
    }
}

// Function: require student role
function requireStudent() {
    requireLogin();
    if ($_SESSION['role'] !== 'student') {
        die("❌ Access denied. Students only.");
    }
}
