<?php
session_start();
include("db.php");
//include("settings.php");
include("settings_loader.php");


// Check admin authentication
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
  header("Location: login.php");
  exit();
}

// Count products
$product_count = $conn->query("SELECT COUNT(*) AS total FROM products")->fetch_assoc()['total'];

// Count customers (not admins)
$customer_count = $conn->query("SELECT COUNT(*) AS total FROM users WHERE role = 'customer'")->fetch_assoc()['total'];
// Count orders
$order_result = $conn->query("SELECT 
  SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END) AS pending,
  SUM(CASE WHEN status = 'Processing' THEN 1 ELSE 0 END) AS processing,
  SUM(CASE WHEN status = 'Shipped' THEN 1 ELSE 0 END) AS shipped
  FROM orders
");

$order_stats = $order_result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard - Laptop Store</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #fbe0c3;
    }
    .container {
      margin-top: 40px;
    }
    .card {
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      border-radius: 10px;
    }
    .dashboard-header {
      text-align: center;
      margin-bottom: 30px;
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="dashboard-header">
      <h2>Welcome, Admin</h2>
      <p>Here's a quick overview of the system</p>
      <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>

    <div class="row g-4">
      <div class="col-md-4">
        <div class="card p-3 text-center bg-light">
          <h4>Total Products</h4>
          <h2><?php echo $product_count; ?></h2>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card p-3 text-center bg-light">
          <h4>Total Customers</h4>
          <h2><?php echo $customer_count; ?></h2>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card p-3 text-center bg-light">
          <h4>Orders by Status</h4>
          <p><strong>Pending:</strong> <?php echo $order_stats['pending']; ?></p>
          <p><strong>Processing:</strong> <?php echo $order_stats['processing']; ?></p>
          <p><strong>Shipped:</strong> <?php echo $order_stats['shipped']; ?></p>
        </div>
      </div>
    </div>

    <div class="mt-5 text-center">
      <a href="manage_products.php" class="btn btn-primary">Manage Products</a>
      <a href="customers.php" class="btn btn-secondary">Manage Customers</a>
      <a href="orders.php" class="btn btn-info">Manage Orders</a>
      <a href="products.php" class="btn btn-info">Make Order</a>
      <a href="settings.php" class="btn btn-info">Settings</a>
    </div>
  </div>
</body>
</html>
