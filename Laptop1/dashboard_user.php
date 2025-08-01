<?php
session_start();
include("db.php");
include("settings_loader.php");
// Fetch logo path from settings
$logo_path = 'images/laptoplogo.png'; // fallback logo
$logo_query = $conn->query("SELECT logo_path FROM settings WHERE id = 2");
if ($logo_query && $logo_query->num_rows > 0) {
    $logo_data = $logo_query->fetch_assoc();
    if (!empty($logo_data['logo_path'])) {
        $logo_path = $logo_data['logo_path'];
    }
}


// Check login status
$loggedIn = isset($_SESSION['user_id']) && isset($_SESSION['role']);
$userName = 'Guest';

if ($loggedIn) {
    $user_id = $_SESSION['user_id'];
    $query = "SELECT first_name FROM users WHERE id = $user_id";
    $result = $conn->query($query);
    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        $userName = $user['first_name'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Laptop Store | Home</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f8f9fa;
    }
    .hero h1 {
      font-size: 3.5rem;
      font-weight: 600;
    }
    .hero p {
      font-size: 1.2rem;
      margin-bottom: 30px;
    }
    .btn-lg {
      padding: 12px 30px;
      font-size: 1.1rem;
      transition: all 0.3s ease-in-out;
    }
    .btn-lg:hover {
      transform: scale(1.05);
    }
    .category-card {
      transition: transform 0.3s, box-shadow 0.3s;
      border: none;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    .category-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 15px rgba(0,0,0,0.15);
    }
    .category-card img {
      height: 180px;
      object-fit: cover;
    }
    .category-card .card-body {
      text-align: center;
    }
    .category-card .btn {
      margin-top: 10px;
    }
    footer {
      background-color: #343a40;
      color: white;
      padding: 20px 0;
      font-size: 0.95rem;
    }
    .profile-img {
      width: 30px;
      height: 30px;
      border-radius: 50%;
      object-fit: cover;
      margin-right: 5px;
    }
    .navbar-brand {
      font-weight: 600;
      font-size: 1.4rem;
    }
  </style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
  <a class="navbar-brand d-flex align-items-center" href="index.php">
  <img src="<?= $logo_path ?>" alt="Logo" height="60" class="me-2">
  <span>Laptop Store</span>
</a>

    <div class="ms-auto d-flex align-items-center">
      <?php if ($loggedIn): ?>
        <!-- Profile Dropdown -->
        <div class="dropdown">
          <button class="btn btn-light dropdown-toggle d-flex align-items-center" type="button" data-bs-toggle="dropdown" aria-expanded="false">
            <img src="https://cdn-icons-png.flaticon.com/512/149/149071.png" class="profile-img" alt="Profile">
            <?php echo htmlspecialchars($userName); ?>
          </button>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="profile.php">My Profile</a></li>
            
            <li><a class="dropdown-item" href="my_orders.php">My Orders</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>
          </ul>
        </div>
      <?php else: ?>
        <!-- Login and Register Buttons -->
        <a href="login.php" class="btn btn-outline-light me-2">Login</a>
        <a href="register.php" class="btn btn-warning">Register</a>
      <?php endif; ?>
    </div>
  </div>
</nav>

<!-- Hero Section -->
<section class="hero-section py-5" style="background: linear-gradient(to right, #fbe0c3 40%, #fff 100%); min-height: 80vh;">
  <div class="container-fluid h-100">
    <div class="row align-items-center h-100">
      <div class="col-md-6 ps-5">
        <h1 class="display-3 fw-bold mb-3">
          <span style="border-left: 5px solid #00bcd4; padding-left: 12px;">Laptops</span>
        </h1>
        <p class="lead text-muted mb-4">Power up your work and entertainment with the latest laptops.</p>
        <a href="products.php" class="btn btn-lg btn-primary">Explore Now</a>
      </div>
      <div class="col-md-6">
        <img src="images/Screenshot 2025-08-01 095018.png" alt="Laptop Banner" class="img-fluid w-100 rounded shadow-sm">
      </div>
    </div>
  </div>
</section>



<!-- Categories Section -->
<div class="container my-5">
  <h2 class="text-center mb-4">Top Categories</h2>
  <div class="row g-4">
  
    <div class="col-md-4">
      <div class="card category-card shadow-lg h-100">
        <img src="images/gaminglaptop.jpeg" class="card-img-top" alt="Gaming Laptop" style="height: 250px; object-fit: cover;">
        <div class="card-body">
          <h5 class="card-title fs-4">Gaming Laptops</h5>
          <p class="card-text fs-6">High-performance machines for gaming and creativity.</p>
          <a href="products.php" class="btn btn-outline-primary btn-sm">Explore</a>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card category-card shadow-lg h-100">
        <img src="images/businesslaptop.jpg" class="card-img-top" alt="Business Laptop" style="height: 250px; object-fit: cover;">
        <div class="card-body">
          <h5 class="card-title fs-4">Business Laptops</h5>
          <p class="card-text fs-6">Reliable and professional laptops for productivity.</p>
          <a href="products.php" class="btn btn-outline-primary btn-sm">Explore</a>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card category-card shadow-lg h-100">
        <img src="images/studentlaptop.jpeg" class="card-img-top" alt="Student Laptop" style="height: 250px; object-fit: cover;">
        <div class="card-body">
          <h5 class="card-title fs-4">Student Laptops</h5>
          <p class="card-text fs-6">Affordable laptops perfect for learning and study.</p>
          <a href="products.php" class="btn btn-outline-primary btn-sm">Explore</a>
        </div>
      </div>
    </div>

  </div>
</div>
<div class="text-center">
  <h2 class="text-center mb-4">About us</h2>
<p>We are dedicated to providing quality laptops for students, professionals, and gamers. Our goal is to make technology accessible and affordable.</p>

      </div>

<!-- Footer -->
<footer class="text-center">
  <div class="container">
    <p class="mb-0">&copy; <?php echo date('Y'); ?> Laptop Store. All rights reserved.</p>
  </div>
</footer>

</body>
</html>
