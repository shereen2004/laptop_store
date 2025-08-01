<?php
session_start();
include("db.php");

// Check if user is logged in and is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
  header("Location: login.php");
  exit();
}

// Get product ID from URL
$product_id = isset($_GET['product_id']) ? intval($_GET['product_id']) : 0;

//  Delete if ID is valid
if ($product_id > 0) {
  $conn->query("DELETE FROM products WHERE product_id = $product_id");
}

// Redirect back to products.php
header("Location: manage_products.php");
exit();
?>
