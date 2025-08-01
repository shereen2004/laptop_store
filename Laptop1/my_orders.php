<?php
session_start();
include("db.php");
include("settings_loader.php");

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

$user_id = $_SESSION['user_id'];

// Fetch all orders for the user
$sql = "SELECT * FROM orders WHERE user_id = $user_id ORDER BY order_date DESC";
$order_result = $conn->query($sql);

$orders = [];

while ($order = $order_result->fetch_assoc()) {
  $order_id = $order['id'];

  // Fetch items for each order
  $items_sql = "SELECT oi.stock_quantity, oi.price, p.name 
                FROM order_items oi 
                JOIN products p ON oi.product_id = p.product_id 
                WHERE oi.order_id = $order_id";

  $items_result = $conn->query($items_sql);

  $items = [];
  while ($item = $items_result->fetch_assoc()) {
    $items[] = $item;
  }

  $order['items'] = $items;
  $orders[] = $order;
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>My Orders - Laptop Store</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #fbe0c3; }
    .card { margin-top: 30px; padding: 20px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
    .order-box {
      border: 1px solid #ccc;
      border-radius: 10px;
      padding: 15px;
      margin-bottom: 20px;
      background: #f9f9f9;
    }
    .order-header {
      font-weight: bold;
      margin-bottom: 5px;
    }
    .order-items {
      margin-left: 15px;
    }
  </style>
</head>
<body>
<div class="container mt-4">
  <h2>My Orders</h2>
  <p>Track your order history and current status.</p>

  <?php if (empty($orders)): ?>
    <p>No orders placed yet.</p>
  <?php else: ?>
    <?php foreach ($orders as $order): ?>
      <div class="order-box">
        <div class="order-header">
          Order #<?= str_pad($order['id'], 3, '0', STR_PAD_LEFT) ?> |
          Date: <?= date('M d, Y', strtotime($order['order_date'])) ?> |
          Status: <strong><?= htmlspecialchars($order['status']) ?></strong>
        </div>
        <div class="order-items">
          <?php foreach ($order['items'] as $item): ?>
            - <?= htmlspecialchars($item['name']) ?> × <?= $item['stock_quantity'] ?> – ₹<?= number_format($item['price'] * $item['stock_quantity'], 2) ?><br>
          <?php endforeach; ?>
        </div>
        <a href="view_order.php?id=<?= $order['id'] ?>" class="btn btn-sm btn-outline-primary mt-2">View Details</a>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>
 <a href="dashboard_user.php" class="btn btn-secondary mt-3"style="margin-left: 110px;">← Back to Dashboard</a>
</body>
</html>
