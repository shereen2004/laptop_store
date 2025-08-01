<?php
session_start();
include("db.php");
include("settings_loader.php");

// ✅ Check admin session
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// ✅ Fetch all orders with user and item details
$sql = "
  SELECT 
    o.id AS order_id,
    u.email,
    u.first_name,
    u.last_name,
    o.address,
    o.status,
    o.total_amount,
    o.order_date,
    oi.product_id,
    oi.stock_quantity,
    oi.price AS item_price,
    p.name AS product_name
  FROM orders o
  JOIN users u ON o.user_id = u.id
  JOIN order_items oi ON o.id = oi.order_id
  JOIN products p ON oi.product_id = p.product_id
  ORDER BY o.order_date DESC
";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
  <title>Manage Orders</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #fbe0c3;
      font-family: 'Segoe UI', sans-serif;
    }
    .card {
      margin-top: 30px;
      padding: 20px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    table th, table td {
      vertical-align: middle !important;
    }
    .table thead th {
      background-color: #343a40;
      color: #fff;
    }
    .container {
      margin-bottom: 50px;
    }
  </style>
</head>
<body>

<div class="container mt-5">
  <h2 class="mb-4">📦 All Orders</h2>

  <?php if ($result->num_rows > 0): ?>
    <div class="table-responsive">
      <table class="table table-bordered table-striped align-middle">
        <thead>
          <tr>
            <th>Order ID</th>
            <th>User Email</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Product</th>
            <th>Quantity</th>
            <th>Item Price</th>
            <th>Total</th>
            <th>Address</th>
            <th>Status</th>
            <th>Date</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= $row['order_id'] ?></td>
              <td><?= htmlspecialchars($row['email']) ?></td>
              <td><?= htmlspecialchars($row['first_name']) ?></td>
              <td><?= htmlspecialchars($row['last_name']) ?></td>
              <td><?= htmlspecialchars($row['product_name']) ?></td>
              <td><?= $row['stock_quantity'] ?></td>
              <td>₹<?= number_format($row['item_price'], 2) ?></td>
              <td>₹<?= number_format($row['item_price'] * $row['stock_quantity'], 2) ?></td>
              <td><?= htmlspecialchars($row['address']) ?></td>
              <td>
  <?= htmlspecialchars($row['status']) ?>
  
  <?php if ($row['status'] === 'Pending'): ?>
    <form method="POST" action="update_status.php" style="display:inline;">
      <input type="hidden" name="order_id" value="<?= $row['order_id'] ?>">
      <input type="hidden" name="status" value="Processing">
      <button type="submit" class="btn btn-sm btn-success mt-1" onclick="return confirm('Mark as Processing?')">Confirm</button>
    </form>
  <?php endif; ?>
</td>

              <td><?= date('M d, Y', strtotime($row['order_date'])) ?></td>
               <td>
    <form method="POST" action="delete_order.php" onsubmit="return confirm('Are you sure you want to delete this order?');">
      <input type="hidden" name="order_id" value="<?= $row['order_id'] ?>">
      <button type="submit" class="btn btn-sm btn-danger">Delete</button>
    </form>
  </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  <?php else: ?>
    <div class="alert alert-warning">No orders found.</div>
  <?php endif; ?>
</div>
 <a href="dashboard_admin.php" class="btn btn-secondary "style="margin-left: 110px;">← Back to Dashboard</a>

</body>
</html>
