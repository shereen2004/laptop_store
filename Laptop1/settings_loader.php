<?php
if (!isset($conn)) {
    include("db.php");
}
// Always include db connection before this file
$primary_color = '#fbe0c3';
$secondary_color = '#00AACC';
$font_family = 'Roboto';
$logo_path = 'images/laptoplogo.png';

$result = $conn->query("SELECT * FROM settings WHERE id = 2");
if ($result && $result->num_rows > 0) {
    $settings = $result->fetch_assoc();
    $primary_color = $settings['primary_color'];
    $secondary_color = $settings['secondary_color'];
    $font_family = $settings['font_family'];
    $logo_path = $settings['logo_path'];
}
?>
