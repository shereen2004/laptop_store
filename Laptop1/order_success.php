<?php
session_start();
include("db.php");
include("settings_loader.php");

$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;
if ($order_id <= 0) {
    echo "Invalid order.";
    exit();
}

$order = $conn->query("SELECT * FROM orders WHERE id = $order_id")->fetch_assoc();
if (!$order) {
    echo "Order not found.";
    exit();
}

$order_items = $conn->query("
    SELECT oi.stock_quantity, oi.price, p.name 
    FROM order_items oi 
    JOIN products p ON oi.product_id = p.product_id 
    WHERE oi.order_id = $order_id
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Order Success</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    body { background-color: #fbe0c3; }
    .card { margin-top: 30px; padding: 20px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
  </style>
</head>
<body>
<div class="container mt-5">
    <h2 class="text-success">✅ Order Placed Successfully!</h2>
    <p><strong>Order ID:</strong> <?= $order['id'] ?></p>
    <p><strong>Address:</strong> <?= htmlspecialchars($order['address']) ?></p>
    <p><strong>Total:</strong> ₹<?= number_format($order['total_amount'], 2) ?></p>
    <p><strong>Status:</strong> <?= $order['status'] ?></p>
    <hr>
    <h4>Ordered Items</h4>
    <table class="table">
        <thead>
            <tr>
                <th>Product</th><th>Qty</th><th>Price</th><th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
        <?php while ($item = $order_items->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($item['name']) ?></td>
                <td><?= $item['stock_quantity'] ?></td>
                <td>₹<?= number_format($item['price'], 2) ?></td>
                <td>₹<?= number_format($item['stock_quantity'] * $item['price'], 2) ?></td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>

    <a href="products.php" class="btn btn-primary">Continue Shopping</a>
    <a href="dashboard_user.php" class="btn btn-primary">Back to Dashboard</a>
</div>
</body>
</html>
