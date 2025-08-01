<?php
session_start();
include("db.php");

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

$user_id = $_SESSION['user_id'];

// Validate order ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
  echo "Invalid order ID.";
  exit();
}

$order_id = intval($_GET['id']);

// Fetch order details (with shipping and payment method)
$order_sql = "SELECT * FROM orders WHERE id = $order_id AND user_id = $user_id";
$order_result = $conn->query($order_sql);

if ($order_result->num_rows === 0) {
  echo "Order not found or you do not have permission to view it.";
  exit();
}

$order = $order_result->fetch_assoc();

// Fetch ordered items
$items_sql = "SELECT p.name, oi.stock_quantity, oi.price 
              FROM order_items oi 
              JOIN products p ON oi.product_id = p.product_id 
              WHERE oi.order_id = $order_id";
$items_result = $conn->query($items_sql);

$total_amount = 0;
?>

<!DOCTYPE html>
<html>
<head>
  <title>Order Details - Laptop Store</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #fbe0c3; }
    .card { margin-top: 30px; padding: 20px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
    .container { max-width: 800px; margin-top: 40px; }
    .order-summary { border: 1px solid #ccc; padding: 20px; border-radius: 10px; background: #f9f9f9; }
    .order-summary h4 { margin-bottom: 20px; }
    .table th, .table td { vertical-align: middle; }
    .section-title { font-weight: 600; margin-top: 20px; }
  </style>
</head>
<body>
<div class="container">
  <h2 class="mb-4">Order Details</h2>
  <div class="order-summary">
    <h4>Order #<?= str_pad($order['id'], 3, '0', STR_PAD_LEFT) ?></h4>
    <p><strong>Date:</strong> <?= date('M d, Y', strtotime($order['order_date'])) ?></p>
    <p><strong>Status:</strong> <?= htmlspecialchars($order['status']) ?></p>

    <?php if (!empty($order['address'])): ?>
      <p class="section-title">Shipping Address:</p>
      <p><?= nl2br(htmlspecialchars($order['address'])) ?></p>
    <?php endif; ?>

    <p class="section-title">Ordered Items:</p>
    <table class="table table-bordered">
      <thead class="table-light">
        <tr>
          <th>Product</th>
          <th>Qty</th>
          <th>Price (₹)</th>
          <th>Total (₹)</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($item = $items_result->fetch_assoc()): 
          $item_total = $item['price'] * $item['stock_quantity'];
          $total_amount += $item_total;
        ?>
        <tr>
          <td><?= htmlspecialchars($item['name']) ?></td>
          <td><?= $item['stock_quantity'] ?></td>
          <td><?= number_format($item['price'], 2) ?></td>
          <td><?= number_format($item_total, 2) ?></td>
        </tr>
        <?php endwhile; ?>
        <tr class="table-secondary">
          <td colspan="3" class="text-end"><strong>Grand Total:</strong></td>
          <td><strong>₹<?= number_format($total_amount, 2) ?></strong></td>
        </tr>
      </tbody>
    </table>

    <a href="my_orders.php" class="btn btn-secondary mt-3">← Back to Orders</a>
     <a href="dashboard_user.php" class="btn btn-secondary mt-3">← Back to dasboard</a>
  </div>
</div>
</body>
</html>
