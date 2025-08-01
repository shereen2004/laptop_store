<?php
session_start();
include("db.php");
include("settings_loader.php");

// Redirect to login if not logged in
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'], ['customer', 'admin'])) {
    header("Location: login.php");
    exit();
}


$user_id = $_SESSION['user_id'];
$success = $error = $pwd_error = $pwd_success = "";

// Fetch user data
$user_sql = "SELECT * FROM users WHERE id = $user_id";
$user_result = $conn->query($user_sql);
$user = $user_result->fetch_assoc();

// Update profile info
if (isset($_POST['update_profile'])) {
  $first_name = trim($_POST['first_name']);
  $last_name = trim($_POST['last_name']);

  if ($first_name && $last_name) {
    $update_sql = "UPDATE users SET first_name = ?, last_name = ? WHERE id = ?";
    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param("ssi", $first_name, $last_name, $user_id);

    if ($stmt->execute()) {
      $success = "Profile updated successfully!";
      // Refresh user data
      $user['first_name'] = $first_name;
      $user['last_name'] = $last_name;
    } else {
      $error = "Error updating profile.";
    }
  } else {
    $error = "First name and Last name cannot be empty.";
  }
}

// Change password
if (isset($_POST['change_password'])) {
  $current_password = $_POST['current_password'];
  $new_password = $_POST['new_password'];
  $confirm_password = $_POST['confirm_password'];

  if (password_verify($current_password, $user['password'])) {
    if ($new_password === $confirm_password && strlen($new_password) >= 6) {
      $hashed_new = password_hash($new_password, PASSWORD_DEFAULT);
      $pwd_sql = "UPDATE users SET password = ? WHERE id = ?";
      $stmt = $conn->prepare($pwd_sql);
      $stmt->bind_param("si", $hashed_new, $user_id);

      if ($stmt->execute()) {
        $pwd_success = "Password changed successfully!";
      } else {
        $pwd_error = "Error changing password.";
      }
    } else {
      $pwd_error = "New passwords don't match or too short.";
    }
  } else {
    $pwd_error = "Current password is incorrect.";
  }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>My Profile - Laptop Store</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background: #fbe0c3; }
    .container { max-width: 600px; margin-top: 40px; background: white; padding: 30px; border-radius: 10px; }
    .section { margin-bottom: 30px; }
    .error { color: red; }
    .success { color: green; }
  </style>
</head>
<body>
  <div class="container">
    <h2 class="text-center mb-4">My Profile</h2>

    <?php if ($success) echo "<p class='success'>$success</p>"; ?>
    <?php if ($error) echo "<p class='error'>$error</p>"; ?>

    <form method="POST">
      <div class="section">
        <label>First Name:</label>
        <input type="text" name="first_name" value="<?= htmlspecialchars($user['first_name']) ?>" class="form-control" required>

        <label class="mt-2">Last Name:</label>
        <input type="text" name="last_name" value="<?= htmlspecialchars($user['last_name']) ?>" class="form-control" required>

        <label class="mt-2">Email (read-only):</label>
        <input type="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" readonly>

        <button type="submit" name="update_profile" class="btn btn-primary mt-3">Save Changes</button>
      </div>
    </form>

    <hr>

    <h5>Change Password</h5>
    <?php if ($pwd_error) echo "<p class='error'>$pwd_error</p>"; ?>
    <?php if ($pwd_success) echo "<p class='success'>$pwd_success</p>"; ?>
    <form method="POST">
      <div class="section">
        <label>Current Password:</label>
        <input type="password" name="current_password" class="form-control" required>

        <label class="mt-2">New Password:</label>
        <input type="password" name="new_password" class="form-control" required>

        <label class="mt-2">Confirm New Password:</label>
        <input type="password" name="confirm_password" class="form-control" required>

        <button type="submit" name="change_password" class="btn btn-warning mt-3">Change Password</button>
      </div>
    </form>

    <div class="text-center mt-4">
      <a href="dashboard_user.php" class="btn btn-secondary">Back to Dashboard</a>
      <a href="logout.php" class="btn btn-danger">Logout</a>
    </div>
  </div>
</body>
</html>
