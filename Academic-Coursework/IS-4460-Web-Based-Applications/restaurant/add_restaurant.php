<?php
include('../session_check.php');
require_once __DIR__ . '/../db_connect.php';


// Only allow restaurant role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'restaurant') {
    header("Location: ../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Restaurant</title>
  <link rel="stylesheet" href="/FINAL_project_yerke/assets/css/style.css">
</head>
<body>
  <h2>🏢 Add New Restaurant</h2>
  
  <form method="post" action="add_restaurant_process.php">
    <label>Name:<br>
      <input type="text" name="name" required>
    </label><br><br>

    <label>Location:<br>
      <input type="text" name="location" required>
    </label><br><br>

    <button type="submit">➕ Add Restaurant</button>
  </form>

  <br>
  <a href="restaurant_dashboard.php">← Back to Dashboard</a>
</body>
</html>
