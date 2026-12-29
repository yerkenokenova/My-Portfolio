<?php
include('../session_check.php');
require_once __DIR__ . '/../db_connect.php';
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'restaurant') {
    header('Location: ../login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

$result = $mysqli->query("SELECT id, name, location FROM restaurant WHERE user_id = $user_id ORDER BY name");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Restaurants</title>
  <link rel="stylesheet" href="/FINAL_project_yerke/assets/css/style.css">
</head>
<body>
  <h2>📋 My Restaurants</h2>

  <?php if ($result && $result->num_rows > 0): ?>
    <table border="1" cellpadding="10">
      <tr>
        <th>Name</th>
        <th>Location</th>
      </tr>
      <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($row['name']) ?></td>
          <td><?= htmlspecialchars($row['location']) ?></td>
        </tr>
      <?php endwhile; ?>
    </table>
  <?php else: ?>
    <p>No restaurants found.</p>
  <?php endif; ?>

  <br>
  <a href="restaurant_dashboard.php">← Back to Dashboard</a>
</body>
</html>
