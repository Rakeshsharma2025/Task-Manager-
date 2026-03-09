<?php
// config/database.php

$host = 'localhost';
$user = 'root'; // default XAMPP username
$password = ''; // default XAMPP password is empty
$database = 'task_manager_db';

try {
    // We use MySQLi to match the requirements
    $conn = new mysqli($host, $user, $password, $database);

    // Check connection
    if ($conn->connect_error) {
        throw new Exception("Database connection failed: " . $conn->connect_error);
    }
    
    // Set charset to utf8mb4 for universal character support
    $conn->set_charset("utf8mb4");

} catch (Exception $e) {
    // In a real app, log the error rather than displaying it
    die("Connection error: " . $e->getMessage());
}
?>
