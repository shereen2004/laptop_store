<?php
include("db.php");

$firstErr = $lastErr = $emailErr = $passwordErr = $confirmErr = $success = $error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $first_name = trim($_POST['first_name']);
  $last_name = trim($_POST['last_name']);
  $email = trim($_POST['email']);
  $password = $_POST['password'];
  $confirm_password = $_POST['confirm_password'];

  // Email validation
  if (!preg_match("/^[a-zA-Z0-9._%+-]+@gmail\.com$/", $email)) {
    $emailErr = "Email must be a valid @gmail.com address.";
  }

  // Password validation
  if (strlen($password) < 6) {
    $passwordErr = "Password must be more than 6 characters.";
  }

  // Confirm password
  if ($password !== $confirm_password) {
    $confirmErr = "Passwords do not match.";
  }

  if (empty($emailErr) && empty($passwordErr) && empty($confirmErr)) {
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO users (first_name, last_name, email, password, role) 
            VALUES ('$first_name', '$last_name', '$email', '$hashedPassword', 'customer')";

    if ($conn->query($sql) === TRUE) {
      $success = "Registration successful! <a href='login.php'>Login here</a>.";
    } else {
      $error = "Email already registered or something went wrong.";
    }
  }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Register - Laptop Store</title>
  <style>
    body { font-family: Arial; background-color: #fbe0c3; }
    .register-box {
      width: 450px;
      margin: 80px auto;
      background: white;
      padding: 30px;
      border-radius: 8px;
      box-shadow: 0 0 10px rgba(0,0,0,0.2);
    }
    h2 { text-align: center; }
    .error { color: red; font-size: 14px; margin-bottom: 10px; }
    .success { color: green; font-size: 14px; margin-bottom: 10px; }
    input[type="text"], input[type="email"], input[type="password"] {
      width: 100%; padding: 10px; margin-top: 10px;
      border: 1px solid #ccc; border-radius: 5px;
    }
    input[type="submit"] {
      width: 100%; padding: 10px; background: #28a745;
      color: white; border: none; margin-top: 20px;
      border-radius: 5px; cursor: pointer;
    }
    input[type="submit"]:hover { background: #218838; }
  </style>
  <script>
    function validateForm() {
      let email = document.forms["registerForm"]["email"].value;
      let password = document.forms["registerForm"]["password"].value;
      let confirm = document.forms["registerForm"]["confirm_password"].value;

      const emailPattern = /^[a-zA-Z0-9._%+-]+@gmail\.com$/;

      if (!emailPattern.test(email)) {
        alert("Email must end with @gmail.com");
        return false;
      }

      if (password.length < 6) {
        alert("Password must be more than 6 characters.");
        return false;
      }

      if (password !== confirm) {
        alert("Passwords do not match.");
        return false;
      }

      return true;
    }
  </script>
</head>
<body>
  <div class="register-box">
    <h2>Register</h2>
    <?php
      if (!empty($success)) echo "<p class='success'>$success</p>";
      if (!empty($error)) echo "<p class='error'>$error</p>";
    ?>
    <form method="POST" name="registerForm" onsubmit="return validateForm()">
      <input type="text" name="first_name" placeholder="First Name" required />
      <?php if ($firstErr) echo "<p class='error'>$firstErr</p>"; ?>

      <input type="text" name="last_name" placeholder="Last Name" required />
      <?php if ($lastErr) echo "<p class='error'>$lastErr</p>"; ?>

      <input type="email" name="email" placeholder="Email" required />
      <?php if ($emailErr) echo "<p class='error'>$emailErr</p>"; ?>

      <input type="password" name="password" placeholder="Password" required />
      <?php if ($passwordErr) echo "<p class='error'>$passwordErr</p>"; ?>

      <input type="password" name="confirm_password" placeholder="Confirm Password" required />
      <?php if ($confirmErr) echo "<p class='error'>$confirmErr</p>"; ?>

      <input type="submit" value="Register" />
    </form>
    <p style="text-align:center;margin-top:15px;">
      Already have an account? <a href="login.php">Login here</a>
    </p>
  </div>
</body>
</html>
