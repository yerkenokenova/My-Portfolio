<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'restaurant') {
    header("Location: ../login.php");
    exit;
}
$username = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Restaurant Dashboard</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: "Segoe UI", sans-serif;
      background-image: url('https://images.unsplash.com/photo-1601924582971-b4216b6f4c4a?auto=format&fit=crop&w=1470&q=80');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      height: 100vh;
      color: white;
    }

    .overlay {
      background-color: rgba(0, 0, 0, 0.65);
      height: 100%;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      text-align: center;
      padding: 20px;
    }

    h1 {
      font-size: 3em;
      margin: 0.3em 0;
    }

    h2 {
      margin-bottom: 2em;
      font-weight: 400;
    }

    .btn {
      margin: 10px;
      padding: 15px 25px;
      font-size: 1.1em;
      background-color: #fff;
      color: #333;
      border: none;
      border-radius: 10px;
      cursor: pointer;
      transition: 0.3s ease;
      text-decoration: none;
      display: inline-block;
    }

    .btn:hover {
      background-color: #ff6347;
      color: white;
    }
  </style>
</head>
<body>
  <div class="overlay">
    <h1>👨‍🍳 Welcome, <?= htmlspecialchars($username) ?>!</h1>
    <h2>Manage Your Restaurant</h2>

    <a href="add_restaurant.php" class="btn">🏢 Add Restaurant</a><br>
    <a href="my_restaurants.php" class="btn">📋 My Restaurants</a><br>
    <a href="add_food.php" class="btn">➕ Add Food Item</a><br>
    <a href="food_menu.php" class="btn">📖 Food Menu</a><br>
    <a href="view_reviews.php" class="btn">⭐ View Customer Reviews</a>
  </div>
</body>
</html>
