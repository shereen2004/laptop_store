<?php
session_start();
include("db.php");
include("settings_loader.php");

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Fetch current settings (id = 1)
$settings = $conn->query("SELECT * FROM settings WHERE id = 2")->fetch_assoc();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $primary_color = $_POST['primary_color'];
    $secondary_color = $_POST['secondary_color'];
    $font_family = $_POST['font_family'];
    $logo_path = isset($settings['logo_path']) ? $settings['logo_path'] : '';
 // fallback to old if not uploading new

    // If a new logo is uploaded
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] === 0) {
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) mkdir($upload_dir);
        $logo_path = $upload_dir . basename($_FILES['logo']['name']);
        move_uploaded_file($_FILES['logo']['tmp_name'], $logo_path);
    }

    // Check if row exists
    $exists = $conn->query("SELECT id FROM settings WHERE id = 2")->num_rows;

    if ($exists) {
        // Update
        $stmt = $conn->prepare("UPDATE settings SET primary_color=?, secondary_color=?, font_family=?, logo_path=? WHERE id=1");
        $stmt->bind_param("ssss", $primary_color, $secondary_color, $font_family, $logo_path);
        $stmt->execute();
    } else {
        // Insert
        $stmt = $conn->prepare("INSERT INTO settings (id, primary_color, secondary_color, font_family, logo_path) VALUES (1, ?, ?, ?, ?)");
        $stmt->bind_param("ssss", $primary_color, $secondary_color, $font_family, $logo_path);
        $stmt->execute();
    }

    // Refresh values after save
    $settings = $conn->query("SELECT * FROM settings WHERE id = 2")->fetch_assoc();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title> Settings</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #fbe0c3;
      font-family: 'Segoe UI', sans-serif;
    }
    .settings-card {
      max-width: 700px;
      margin: 50px auto;
      padding: 30px;
      background: white;
      border-radius: 15px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    }
  </style>
</head>
<body>

<div class="settings-card">
  <h3 class="mb-4 text-center">🎨Settings</h3>
  <form method="POST" enctype="multipart/form-data">
    
    <!-- Logo Upload -->
    <div class="mb-3">
      <label class="form-label">Logo Upload:</label>
      <input type="file" name="logo" class="form-control">
      <?php if (!empty($settings['logo_path'])): ?>
        <img src="<?= $settings['logo_path'] ?>" alt="Logo Preview" class="img-thumbnail mt-2" style="max-height: 100px;">
      <?php endif; ?>
    </div>

    <!-- Primary Color -->
    <div class="mb-3">
      <label class="form-label">Primary Color:</label>
      <input type="color" name="primary_color" class="form-control form-control-color" value="<?= $settings['primary_color'] ?? '#FF5733' ?>">
    </div>

    <!-- Secondary Color -->
    <div class="mb-3">
      <label class="form-label">Secondary Color:</label>
      <input type="color" name="secondary_color" class="form-control form-control-color" value="<?= $settings['secondary_color'] ?? '#00AACC' ?>">
    </div>

    <!-- Font Family -->
    <div class="mb-3">
      <label class="form-label">Font Family:</label>
      <select name="font_family" class="form-select">
        <?php
        $fonts = ['Roboto', 'Poppins', 'Arial', 'Verdana', 'Georgia'];
        foreach ($fonts as $font) {
          $selected = ($settings['font_family'] ?? '') === $font ? 'selected' : '';
          echo "<option value='$font' $selected>$font</option>";
        }
        ?>
      </select>
    </div>

    <!-- Save Button -->
    <div class="text-center">
      <button type="submit" class="btn btn-success px-4">💾 Save Settings</button>
    </div>

  </form>
</div>
<a href="dashboard_admin.php" class="btn btn-secondary "style="margin-left: 670px;">← Back to Dashboard</a>

</body>
</html>
