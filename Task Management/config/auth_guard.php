<?php
// config/auth_guard.php

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    // Determine path depth to redirect to auth/login.php
    // In a simple setup, we assume auth_guard is included from a subfolder like tasks/ or categories/
    // We'll use absolute path based on DOCUMENT_ROOT or relative paths
    header("Location: /Task Management/auth/login.php");
    exit();
}
?>
