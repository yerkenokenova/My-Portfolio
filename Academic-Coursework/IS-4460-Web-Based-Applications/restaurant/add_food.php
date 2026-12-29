<?php
require_once __DIR__ . '/../session_check.php';

require_once __DIR__ . '/../db_connect.php';


$user_id = $_SESSION['user_id'];

// Получаем рестораны, принадлежащие текущему пользователю
// $res = $mysqli->query("SELECT id, name FROM restaurant WHERE id = $user_id");

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $food = trim($_POST['name']);
    $description = $_POST['description'];
    $price = $_POST['price'];
    $imagepath = $_POST['food_url'];
    
    $stmt = $conn->prepare("INSERT INTO food (name, description, price, restaurant_id, food_url) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssis", $food, $description, $price, $imagepath);
    $stmt->execute();
}

$stmt = $conn->prepare("SELECT restaurant_id, name FROM restaurant");
$stmt->execute();
$res = $stmt->get_result();


?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Food Item</title>
  <link rel="stylesheet" href="/FINAL_project_yerke/assets/css/style.css">
</head>
<body>

<div class="container">
  <h1>🍽 Add New Food Item</h1>

  <form method="post" action="add_food_process.php">
    <label>Food Name:<br>
      <input type="text" name="name" required>
    </label><br><br>

    <label>Description:<br>
      <textarea name="description" required></textarea>
    </label><br><br>

    <label>Price ($):<br>
      <input type="number" step="0.01" name="price" required>
    </label><br><br>

    <label>Image URL:<br>
      <input type="url" name="food_url" required>
    </label><br><br>

    <label>Restaurant:<br>
      <select name="restaurant_id" required>
        <option value="">-- Select Your Restaurant --</option>
        <?php while ($row = $res->fetch_assoc()): ?>
          <option value="<?= $row['restaurant_id'] ?>"><?= htmlspecialchars($row['name']) ?></option>
        <?php endwhile; ?>
      </select>
    </label><br><br>

    <button type="submit">➕ Add Food</button>
  </form>

  <p><a href="../restaurant/restaurant_dashboard.php">← Back to Dashboard</a></p>
</div>

</body>
</html>
