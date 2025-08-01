<?php
session_start();
include("db.php");

$emailErr = $passwordErr = $error = $success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $email = trim($_POST['email']);
  $password = $_POST['password'];

  // Fetch user by email
  $sql = "SELECT * FROM users WHERE email='$email'";
  $res = $conn->query($sql);

  if ($res->num_rows == 1) {
    $row = $res->fetch_assoc();

    // Blocked check
    if ($row['is_blocked']) {
      $error = "Your account has been blocked.";
    } else {
      $role = $row['role'];

      // Validation only if customer
      if ($role == 'customer' && !preg_match("/^[a-zA-Z0-9._%+-]+@gmail\.com$/", $email)) {
        $emailErr = "Customers must use a @gmail.com email.";
      }

      // Password check
      if (empty($emailErr)) {
        if (password_verify($password, $row['password'])) {
          $_SESSION['user_id'] = $row['id'];
          $_SESSION['role'] = $row['role'];

          $success = "Login successful! Redirecting...";
          echo "<script>
            setTimeout(function() {
              window.location.href = '" . ($role == 'admin' ? 'dashboard_admin.php' : 'dashboard_user.php') . "';
            }, 2000);
          </script>";
        } else {
          $error = "Incorrect password!";
        }
      }
    }
  } else {
    $error = "User not found!";
  }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Login - Laptop Store</title>
  <style>
    body { font-family: Arial; background-color: #fbe0c3; }
    .login-box {
      width: 360px;
      margin: 80px auto;
      background: white;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.2);
    }
    h2 { text-align: center; }
    .error { color: red; font-size: 14px; margin-bottom: 10px; }
    .success { color: green; font-size: 14px; margin-bottom: 10px; }
    input[type="email"], input[type="password"] {
      width: 100%; padding: 10px; margin-top: 10px;
      border: 1px solid #ccc; border-radius: 5px;
    }
    input[type="submit"] {
      width: 100%; padding: 10px; background: #007BFF;
      color: white; border: none; margin-top: 20px;
      border-radius: 5px; cursor: pointer;
    }
    input[type="submit"]:hover { background: #0056b3; }
  </style>

  <script>
    function validateForm() {
      let email = document.forms["loginForm"]["email"].value;
      let password = document.forms["loginForm"]["password"].value;

      const adminEmail = "admin@example.com";
      const emailPattern = /^[a-zA-Z0-9._%+-]+@gmail\.com$/;

      if (email !== adminEmail && !emailPattern.test(email)) {
        alert("Customer email must end with @gmail.com");
        return false;
      }

      if (password.length < 6) {
        alert("Password must be at least 6 characters.");
        return false;
      }

      return true;
    }
  </script>
</head>
<body>
  <div class="login-box">
    <h2>Login</h2>

    <?php
      if (!empty($success)) echo "<p class='success'>$success</p>";
      if (!empty($error)) echo "<p class='error'>$error</p>";
    ?>

    <form method="POST" name="loginForm" onsubmit="return validateForm()">
      <input type="email" name="email" placeholder="Enter Email" required />
      <?php if ($emailErr) echo "<p class='error'>$emailErr</p>"; ?>

      <input type="password" name="password" placeholder="Enter Password" required />
      <?php if ($passwordErr) echo "<p class='error'>$passwordErr</p>"; ?>

      <input type="submit" value="Login" />
    </form>
    <p style="text-align:center;margin-top:15px;">
      <a href="register.php">Don't have an account? Register</a>
    </p>
  </div>
</body>
</html>
