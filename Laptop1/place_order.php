<?php
session_start();
include("db.php");

if (!isset($_SESSION['user_id']) || $_SERVER["REQUEST_METHOD"] !== "POST") {
    echo "Invalid request.";
    exit();
}

$user_id = $_SESSION['user_id'];
$product_id = intval($_POST['product_id']);
$price = floatval($_POST['price']);
$stock_quantity = intval($_POST['stock_quantity']);
$address = mysqli_real_escape_string($conn, $_POST['address']);
$payment = mysqli_real_escape_string($conn, $_POST['payment']);

// Validate stock
$check = $conn->prepare("SELECT stock_quantity FROM products WHERE product_id = ?");
$check->bind_param("i", $product_id);
$check->execute();
$res = $check->get_result();
$product = $res->fetch_assoc();

if (!$product || $product['stock_quantity'] < $stock_quantity) {
    echo "Insufficient stock or product not found.";
    exit();
}

// Insert order
$total_amount = $price * $stock_quantity;
$order_stmt = $conn->prepare("INSERT INTO orders (user_id, total_amount, address, status, order_date) VALUES (?, ?, ?, 'Pending', NOW())");
$order_stmt->bind_param("ids", $user_id, $total_amount, $address);
$order_stmt->execute();
$order_id = $order_stmt->insert_id;

// Insert order item
$item_stmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, stock_quantity, price) VALUES (?, ?, ?, ?)");
$item_stmt->bind_param("iiid", $order_id, $product_id, $stock_quantity, $price);
$item_stmt->execute();

// Reduce stock
$update = $conn->prepare("UPDATE products SET stock_quantity = stock_quantity - ? WHERE product_id = ?");
$update->bind_param("ii", $stock_quantity, $product_id);
$update->execute();

// Clear cart
unset($_SESSION['cart']);

// Redirect to success
header("Location: order_success.php?order_id=$order_id");
exit();
?>