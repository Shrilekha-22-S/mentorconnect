<?php
include_once "../config/db.php";  // adjust path based on file location

// Database configuration
$host = "localhost";
$user = "root";       // your MySQL username
$password = "";       // your MySQL password (usually empty for XAMPP)
$dbname = "mentor_db";

// Create connection
$conn = new mysqli("localhost", "root", "", "mentor_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

?>
