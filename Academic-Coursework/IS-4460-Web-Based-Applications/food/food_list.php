<?php
<?php include('session_check.php'); ?>

require_once __DIR__ . 'db_connect.php';
session_start();
if (!isset($_SESSION['username']) || $_SESSION['role'] !== 'restaurant') {
    header("Location: ../login.php");
    exit;
}

$username = $_SESSION['username'];

// Получаем restaurant_id по username
$stmt = $conn->prepare("SELECT id FROM restaurant WHERE email = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$restaurant = $result->fetch_assoc();
$restaurant_id = $restaurant['id'] ?? 0;

$stmt = $conn->prepare("SELECT name, description, price, food_url FROM food WHERE restaurant_id = ?");
$stmt->bind_param("i", $restaurant_id);
$stmt->execute();
$foods = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Food Menu</title>
</head>
<body>
    <h1>📋 Food Menu</h1>
    <table border="1" cellpadding="10">
        <tr>
            <th>Name</th>
            <th>Description</th>
            <th>Price</th>
            <th>Image</th>
        </tr>
        <?php while ($row = $foods->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['description']) ?></td>
                <td>$<?= number_format($row['price'], 2) ?></td>
                <td><img src="<?= $row['food_url'] ?>" width="100"></td>
            </tr>
        <?php endwhile; ?>
    </table>
    <p><a href="../restaurant/restaurant_dashboard.php">← Back to Dashboard</a></p>
</body>
</html>
