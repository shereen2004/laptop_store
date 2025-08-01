<?php
session_start();
include("db.php");
include("settings_loader.php");

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

// From products.php via POST
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['product_id'])) {
    $_SESSION['cart'] = [
        'product_id' => $_POST['product_id'],
        'name'       => $_POST['name'],
        'price'      => $_POST['price'],
        'stock_quantity'   => $_POST['quantity']
    ];
} elseif (!isset($_SESSION['cart'])) {
    echo "<h3>Your cart is empty.</h3>";
    exit();
}

$cart = $_SESSION['cart'];
?>

<!DOCTYPE html>
<html>
<head>
  <title>Cart</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #fbe0c3; }
    .card { margin-top: 30px; padding: 20px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
  </style>
  <script>
    function updateTotal() {
      const price = parseFloat(document.getElementById('price').value);
      const qty = parseInt(document.getElementById('stock_quantity').value);
      const total = price * qty;
      document.getElementById('totalDisplay').innerText = "₹" + total.toFixed(2);
      document.getElementById('total').value = total;
    }
  </script>
</head>
<body>
<div class="container">
  <div class="card">
    <h3>Order Summary</h3>
    <p><strong>Product:</strong> <?= htmlspecialchars($cart['name']) ?></p>
    <p><strong>Price:</strong> ₹<?= number_format($cart['price'], 2) ?></p>

    <form action="place_order.php" method="POST">
      <input type="hidden" name="product_id" value="<?= $cart['product_id'] ?>">
      <input type="hidden" id="price" name="price" value="<?= $cart['price'] ?>">

      <div class="mb-3">
        <label for="stock_quantity" class="form-label">Quantity:</label>
        <input type="number" id="stock_quantity" name="stock_quantity" value="<?= $cart['stock_quantity'] ?>" min="1" class="form-control" oninput="updateTotal()" required>
      </div>

      <p><strong>Total:</strong> <span id="totalDisplay">₹<?= number_format($cart['price'] * $cart['stock_quantity'], 2) ?></span></p>
      <input type="hidden" id="total" name="total" value="<?= $cart['price'] * $cart['stock_quantity'] ?>">

      <div class="mb-3">
        <label for="address" class="form-label">Delivery Address:</label>
        <textarea name="address" id="address" class="form-control" required></textarea>
      </div>

      <div class="mb-3">
        <label for="payment" class="form-label">Payment Method:</label>
        <select name="payment" id="payment" class="form-select" required>
          <option value="">-- Select Payment Method --</option>
          <option value="COD">Cash on Delivery</option>
        </select>
      </div>

      <button type="submit" class="btn btn-success">Place Order</button>
    </form>
  </div>
</div>

<script>
  // Initialize total on load
  updateTotal();
</script>
<a href="products.php" class="btn btn-secondary "style="margin-left: 110px;">← Back to products</a>
</body>
</html>
