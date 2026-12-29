<?php
require_once __DIR__ . '/../db_connect.php';
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'restaurant') {
  header('Location: ../login.php');
  exit;
}

$res = $mysqli->query("SELECT id, name FROM restaurant ORDER BY name");
?>
<!doctype html>
<html>
<head><title>Add Food</title></head>
<body>
  <h1>Add New Food</h1>
  <form method="post" action="add_food_process.php">
    <label>Food Name:<br>
      <input type="text" name="name" required>
    </label><br><br>

    <label>Description:<br>
      <textarea name="description" required></textarea>
    </label><br><br>

    <label>Price:<br>
      <input type="number" step="0.01" name="price" required>
    </label><br><br>

    <label>Image URL:<br>
      <input type="url" name="food_url" required>
    </label><br><br>

    <label>Restaurant:<br>
      <select name="restaurant_id" required>
        <option value="">-- Select Restaurant --</option>
        <?php while($row = $res->fetch_assoc()): ?>
          <option value="<?= $row['id'] ?>">
            <?= htmlspecialchars($row['name']) ?>
          </option>
        <?php endwhile; ?>
      </select>
    </label><br><br>

    <button type="submit">Add Food</button>
  </form>
  <p><a href="food_list.php">← Back to Food List</a></p>
</body>
</html>

