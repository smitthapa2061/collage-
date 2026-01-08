<?php
$servername = "localhost";
$username   = "root";   // XAMPP default
$password   = "";       // empty password
$database   = "esports"; // <-- FROM esports.sql

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
