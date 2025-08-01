<?php
session_start();
include("db.php");

// Check if admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'])) {
    $order_id = intval($_POST['order_id']);

    // First, delete order items
    $conn->query("DELETE FROM order_items WHERE order_id = $order_id");

    // Then delete the order
    $conn->query("DELETE FROM orders WHERE id = $order_id");

    header("Location: orders.php?deleted=1");
    exit();
} else {
    echo "Invalid request.";
}
?>
