<?php
session_start();
include("db.php");
include("settings_loader.php");

// Ensure admin is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Handle block/unblock POST action
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['user_id'])) {
    $userId = $_POST['user_id'];
    $newStatus = ($_POST['action'] === "block") ? 1 : 0;
    $sql = "UPDATE users SET is_blocked = $newStatus WHERE id = $userId AND role = 'customer'";
    $conn->query($sql);
}

// Get all customers
$result = $conn->query("SELECT id, first_name, last_name, email, is_blocked FROM users WHERE role='customer'");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Manage Customers</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background-color: #fbe0c3; }
    .container { margin-top: 50px; }
    h2 { margin-bottom: 30px; }
    table th, table td { vertical-align: middle !important; }
  </style>
</head>
<body>
  <div class="container">
    <h2>👥 Manage Customers</h2>

    <?php if ($result->num_rows > 0): ?>
      <table class="table table-bordered table-striped">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Email</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
              <td><?= $row['id'] ?></td>
              <td><?= htmlspecialchars($row['first_name']) ?></td>
              <td><?= htmlspecialchars($row['last_name']) ?></td>
              <td><?= htmlspecialchars($row['email']) ?></td>
              <td>
                <?= $row['is_blocked'] ? '<span class="text-danger">Blocked</span>' : '<span class="text-success">Active</span>' ?>
              </td>
              <td>
                <form method="POST" style="display:inline;">
                  <input type="hidden" name="user_id" value="<?= $row['id'] ?>">
                  <?php if ($row['is_blocked']): ?>
                    <input type="hidden" name="action" value="unblock">
                    <button class="btn btn-success btn-sm">Unblock</button>
                  <?php else: ?>
                    <input type="hidden" name="action" value="block">
                    <button class="btn btn-danger btn-sm">Block</button>
                  <?php endif; ?>
                </form>
              </td>
            </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    <?php else: ?>
      <div class="alert alert-warning">No customers found.</div>
    <?php endif; ?>
    
    <a href="dashboard_admin.php" class="btn btn-secondary mt-4">← Back to Dashboard</a>
  </div>
</body>
</html>
