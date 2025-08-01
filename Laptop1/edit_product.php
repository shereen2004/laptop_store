<?php
session_start();
include("db.php");

//  Check admin session
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

//  Get product_id from URL
$product_id = isset($_GET['product_id']) ? intval($_GET['product_id']) : 0;
if ($product_id <= 0) {
    echo "Invalid product ID.";
    exit();
}

// Fetch product details
$stmt = $conn->prepare("SELECT * FROM products WHERE product_id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if (!$product) {
    echo "Product not found.";
    exit();
}

//  Handle form submit
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST['name'];
    $price = $_POST['price'];
    $stock_quantity = $_POST['stock_quantity'];

    $update_stmt = $conn->prepare("UPDATE products SET name = ?, price = ?, stock_quantity = ? WHERE product_id = ?");
    $update_stmt->bind_param("sdii", $name, $price, $stock_quantity, $product_id);

    if ($update_stmt->execute()) {
        header("Location: manage_products.php");
        exit();
    } else {
        echo "Error updating product: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h2>Edit Product</h2>
        <form method="POST">
            <div class="mb-3">
                <label>Name</label>
                <input type="text" name="name" required class="form-control" value="<?= htmlspecialchars($product['name']) ?>">
            </div>
            <div class="mb-3">
                <label>Price</label>
                <input type="number" step="0.01" name="price" required class="form-control" value="<?= htmlspecialchars($product['price']) ?>">
            </div>
            <div class="mb-3">
                <label>Stock Quantity</label>
                <input type="number" name="stock_quantity" required class="form-control" value="<?= htmlspecialchars($product['stock_quantity']) ?>">
            </div>
            <button type="submit" class="btn btn-primary">Update Product</button>
            <a href="manage_products.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</body>
</html>
