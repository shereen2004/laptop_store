<?php
session_start();
include("db.php");
include("settings_loader.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Fetch all products
$products = $conn->query("SELECT * FROM products");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Manage Products </title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #fbe0c3; }
    .card { margin-top: 30px; padding: 20px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
    .container { margin-top: 40px; }
    .btn { margin-right: 5px; }
  </style>
</head>
<body>
  <div class="container">
    <h2>Manage Products</h2>
    <a href="add_product.php" class="btn btn-success">Add New Product</a>
    <a href="dashboard_admin.php" class="btn btn-secondary">Back to Dashboard</a>
    <table class="table table-bordered table-striped mt-4">
      <thead>
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Price</th>
          <th>Quantity</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $products->fetch_assoc()): ?>
        <tr>
          <td><?= $row['product_id'] ?></td>
          <td><?= $row['name'] ?></td>
          <td>₹<?= number_format($row['price'], 2) ?></td>
          <td><?= $row['stock_quantity'] ?></td>
          <td>
            <a href="edit_product.php?product_id=<?= $row['product_id'] ?>" class="btn btn-warning btn-sm">Edit</a>
            <a href="delete_product.php?product_id=<?= $row['product_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Delete this product?')">Delete</a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</body>
</html>
