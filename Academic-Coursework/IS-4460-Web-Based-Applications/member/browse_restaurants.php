<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'member') {
    header("Location: ../login.php");
    exit;
}

require '../db_connect.php';

$sql = "SELECT name, description FROM restaurant";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Browse Restaurants</title>
</head>
<body>
    <h2>🍽 Browse Restaurants</h2>
    <?php while ($row = $result->fetch_assoc()): ?>
        <p><strong><?= $row['name'] ?></strong><br><?= $row['description'] ?></p>
        <hr>
    <?php endwhile; ?>
    <a href="member_dashboard.php">⬅ Back</a>
</body>
</html>
