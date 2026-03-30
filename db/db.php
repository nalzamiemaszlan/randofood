<?php
// db.php - Database connection file

$servername = "localhost";   // XAMPP default
$username   = "root";        // XAMPP default user
$password   = "";            // XAMPP default has no password
$dbname     = "randofood";      // your database name

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Optional: set charset to utf8mb4
mysqli_set_charset($conn, "utf8mb4");
?>