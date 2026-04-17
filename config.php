<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Ensure error reporting is clean for academic project
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);

$host = "localhost";
$user = "root";
$pass = "NewPassword123";
$db   = "mouck_db";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Fix: Define the base URL for consistent 'Shop' link redirection
define('SHOP_URL', 'index.php'); // Or '/your_project_folder/index.php' if needed
?>