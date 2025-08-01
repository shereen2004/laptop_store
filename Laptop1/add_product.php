<?php
session_start();
include("db.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
  header("Location: login.php");
  exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $name = $_POST['name'];
  $price = $_POST['price'];
  $stock_quantity = $_POST['stock_quantity'];

  $sql = "INSERT INTO products (name, price, stock_quantity)
          VALUES ('$name', '$price', '$stock_quantity')";
  if ($conn->query($sql)) {
    header("Location: manage_products.php");
    exit();
  } else {
    echo "Error: " . $conn->error;
  }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Add Product</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
  <div class="container mt-5">
    <h2>Add Product</h2>
    <form method="POST">
      <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" required class="form-control">
      </div>
      <div class="mb-3">
        <label>Price</label>
        <input type="number" step="0.01" name="price" required class="form-control">
      </div>
      <div class="mb-3">
        <label>Quantity</label>
        <input type="number" name="quantity" required class="form-control">
      </div>
      <button type="submit" class="btn btn-success">Add Product</button>
      <a href="manage_products.php" class="btn btn-secondary">Cancel</a>
    </form>
  </div>
</body>
</html>
