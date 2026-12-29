<?php
require_once __DIR__ . '/../db_connect.php';
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role']!=='admin') {
  header('Location: ../login.php');
  exit;
}

$id = intval($_GET['id'] ?? 0);
$row = $mysqli->query("SELECT * FROM food WHERE food_id=$id")
               ->fetch_assoc();
$restaurants = $mysqli->query("SELECT id,name FROM restaurant");
?>
<!doctype html>
<html>
<head><title>Edit “<?=htmlspecialchars($row['name'])?>”</title></head>
<body>
  <h1>Edit “<?= htmlspecialchars($row['name']) ?>”</h1>
  <form method="post" action="edit_food_process.php">
    <input type="hidden" name="food_id" value="<?= $id ?>">
    <label>Name:<br>
      <input type="text" name="name"
             value="<?= htmlspecialchars($row['name']) ?>"
             required>
    </label><br><br>

    <label>Description:<br>
      <textarea name="description" required><?= 
        htmlspecialchars($row['description']) ?></textarea>
    </label><br><br>

    <label>Price:<br>
      <input type="number" step="0.01" name="price"
             value="<?= $row['price'] ?>" required>
    </label><br><br>

    <label>Image URL:<br>
      <input type="url" name="food_url"
             value="<?= htmlspecialchars($row['food_url']) ?>">
    </label><br><br>

    <label>Restaurant:<br>
      <select name="restaurant_id" required>
        <?php while($r = $restaurants->fetch_assoc()): ?>
          <option value="<?= $r['id'] ?>"
            <?= $r['id']==$row['restaurant_id']?'selected':''?>>
            <?= htmlspecialchars($r['name']) ?>
          </option>
        <?php endwhile; ?>
      </select>
    </label><br><br>

    <button>Save Changes</button>
  </form>
  <p><a href="food_list.php">← Back to Food List</a></p>
</body>
</html>

