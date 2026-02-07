<?php
// Database credentials
$host = "localhost";         // Usually localhost
$username = "root";          // Default XAMPP MySQL username
$password = "";              // Default XAMPP MySQL password is empty
$database = "hospital_management"; // Database name

// Create connection
$conn = mysqli_connect($host, $username, $password, $database);

// Check connection
if (!$conn) {
    die("❌ Connection failed: " . mysqli_connect_error());
}

// Optional: set charset to avoid encoding issues
mysqli_set_charset($conn, "utf8");

?>
