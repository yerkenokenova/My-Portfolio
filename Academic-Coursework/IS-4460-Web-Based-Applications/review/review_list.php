<?php
include('../session_check.php');
require_once __DIR__ . '/../db_connect.php';
session_start();

// Optional: check for restaurant role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'restaurant') {
    header('Location: ../login.php');
    exit;
}

$user_id = $_SESSION['user_id'];

$query = "
SELECT f.name AS food_name, r.name AS restaurant_name, rv.rating, rv.comment
FROM review rv
JOIN food f ON rv.food_id = f.id
JOIN restaurant r ON f.restaurant_id = r.id
WHERE r.user_id = $user_id
ORDER BY rv.created_at DESC
";

$result = $mysqli->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Customer Reviews</title>
  <link rel="stylesheet" href="/FINAL_project_yerke/assets/css/style.css">
</head>
<body>
  <h2>⭐ Customer Reviews</h2>

  <?php if ($result && $result->num_rows > 0): ?>
    <table border="1" cellpadding="8" cellspacing="0">
      <tr>
        <th>Restaurant</th>
        <th>Food Item</th>
        <th>Rating</th>
        <th>Comment</th>
      </tr>
      <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= htmlspecialchars($row['restaurant_name']) ?></td>
          <td><?= htmlspecialchars($row['food_name']) ?></td>
          <td><?= $row['rating'] ?>/5</td>
          <td><?= htmlspecialchars($row['comment']) ?></td>
        </tr>
      <?php endwhile; ?>
    </table>
  <?php else: ?>
    <p>No reviews found.</p>
  <?php endif; ?>

  <br>
  <a href="../restaurant/restaurant_dashboard.php">← Back to Dashboard</a>
</body>
</html>
