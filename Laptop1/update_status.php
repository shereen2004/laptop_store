<?php
session_start();
include("db.php");

// ✅ Check if user is admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// ✅ Validate POST data
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'], $_POST['status'])) {
    $order_id = intval($_POST['order_id']);
    $new_status = $conn->real_escape_string($_POST['status']);

    // ✅ Update the order status
    $update = $conn->query("UPDATE orders SET status = '$new_status' WHERE id = $order_id");

    if ($update) {
        $_SESSION['success_message'] = "Order status updated successfully.";
    } else {
        $_SESSION['error_message'] = "Failed to update order status.";
    }
} else {
    $_SESSION['error_message'] = "Invalid request.";
}

// ✅ Redirect back to the orders page
header("Location: orders.php");
exit();
