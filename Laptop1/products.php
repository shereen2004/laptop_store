<?php
session_start();
include("db.php");
include("settings_loader.php");

if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit();
}

$role = $_SESSION['role'];
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$sort = (isset($_GET['sort']) && $_GET['sort'] === 'price_desc') ? 'DESC' : 'ASC';

// Pagination
$limit = 5;
$page = max(1, intval($_GET['page'] ?? 1));
$offset = ($page - 1) * $limit;

// Total rows
$total_sql = "SELECT COUNT(*) AS total FROM products WHERE name LIKE '%$search%'";
$total_result = $conn->query($total_sql);
$total_rows = $total_result->fetch_assoc()['total'];
$total_pages = ceil($total_rows / $limit);

// Fetch products
$sql = "SELECT * FROM products 
        WHERE name LIKE '%$search%' 
        ORDER BY price $sort 
        LIMIT $limit OFFSET $offset";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
  <title><?= $role === 'admin' ? 'Manage Products' : 'Browse Products' ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color:#fbe0c3; }
    .product-card {
      box-shadow: 0 0 8px rgba(0,0,0,0.1);
      border-radius: 8px;
      padding: 15px;
      margin-bottom: 20px;
      background-color: white;
    }
    .product-img {
      width: 100%;
      height: 150px;
      object-fit: contain;
    }
  </style>
</head>
<body>
<div class="container mt-4">
  <h2 class="text-center mb-4"><?= $role === 'admin' ? 'Manage Products' : 'Available Products' ?></h2>

  <!-- Search & Sort -->
  <form method="GET" class="d-flex justify-content-between mb-3">
    <input type="text" name="search" class="form-control me-2" placeholder="Search by name" value="<?= htmlspecialchars($search) ?>">
    <select name="sort" class="form-select w-auto me-2">
      <option value="price_asc" <?= $sort === 'ASC' ? 'selected' : '' ?>>Sort: Price ↑</option>
      <option value="price_desc" <?= $sort === 'DESC' ? 'selected' : '' ?>>Sort: Price ↓</option>
    </select>
  </form>

  <?php if ($result->num_rows > 0): ?>
    <div class="row">
      <?php while ($row = $result->fetch_assoc()): ?>
        <div class="col-md-4">
          <div class="product-card">
            <img src="<?= htmlspecialchars($row['image_url'] ?? 'placeholder.jpg') ?>" alt="<?= htmlspecialchars($row['name']) ?>" class="product-img mb-2">
            <h5><?= htmlspecialchars($row['name']) ?></h5>
            <p>₹<?= number_format($row['price'], 2) ?></p>
            <p>
              <?= $row['stock_quantity'] > 0 
                ? "<span class='text-success'>In Stock ({$row['stock_quantity']})</span>" 
                : "<span class='text-danger'>Out of Stock</span>" ?>
            </p>

            <form action="cart.php" method="POST">
              <input type="hidden" name="product_id" value="<?= $row['product_id'] ?>">
              <input type="hidden" name="name" value="<?= htmlspecialchars($row['name']) ?>">
              <input type="hidden" name="price" value="<?= $row['price'] ?>">
              <input type="hidden" name="quantity" value="1">
              <button type="submit" class="btn btn-sm btn-<?= $row['stock_quantity'] > 0 ? 'success' : 'secondary' ?>" 
                      <?= $row['stock_quantity'] <= 0 ? 'disabled' : '' ?>>
                <?= $row['stock_quantity'] > 0 ? 'Add to Cart' : 'Out of Stock' ?>
              </button>
            </form>
          </div>
        </div>
      <?php endwhile; ?>
    </div>

    <!-- Pagination -->
    <nav class="mt-4">
      <ul class="pagination justify-content-center">
        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
          <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
            <a class="page-link" href="?search=<?= urlencode($search) ?>&sort=<?= $_GET['sort'] ?? 'price_asc' ?>&page=<?= $i ?>"><?= $i ?></a>
          </li>
        <?php endfor; ?>
      </ul>
    </nav>
  <?php else: ?>
    <div class="alert alert-warning">No products found.</div>
  <?php endif; ?>
</div>
<a href="dashboard_user.php" class="btn btn-secondary "style="margin-left: 110px;">← Back to Dashboard</a>
</body>
</html>
