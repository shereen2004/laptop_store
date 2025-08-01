<?php
$host = "localhost";
$user = "root";
$password = ""; // Default XAMPP password is empty
$database = "laptop_store"; // Your database name

$conn = new mysqli($host, $user, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
