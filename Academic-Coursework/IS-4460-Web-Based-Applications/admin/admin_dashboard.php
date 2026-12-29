<?php
session_start();
include('../session_check.php');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php"); 
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="../assets-style/stylesheet.css"> <!-- Make sure this path is correct -->
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f9f9f9;
      text-align: center;
      padding: 40px;
    }
    h1 {
      font-size: 32px;
      margin-bottom: 10px;
    }
    ul {
      list-style: none;
      padding: 0;
    }
    ul > li {
      margin: 15px 0;
      font-size: 18px;
    }
    a {
      text-decoration: none;
      color: #0077cc;
    }
    a:hover {
      text-decoration: underline;
    }
    .section-title {
      font-size: 22px;
      margin-top: 30px;
      font-weight: bold;
    }
  </style>
</head>
<body>

<h1>👋 Welcome, Admin!</h1>

<div class="section-title">🔧 Navigation</div>
<ul>
  <li><a href="../user/view_users.php">👤 View Users</a></li>
  <li><a href="../review/review-list.php">⭐ View Reviews</a></li>
</ul>

<div class="section-title">🍽 Restaurants</div>
<ul>
  <li><a href="../restaurant/add_restaurant.php">+ Add Restaurant</a></li>
  <li><a href="../restaurant/restaurant-list.php">📄 Restaurant List</a></li>
</ul>

<div class="section-title">🥣 Foods</div>
<ul>
  <li><a href="../food/add_food.php">+ Add Food</a></li>
  <li><a href="../food/food-list.php">📄 Food List</a></li>
</ul>

<ul>
  <li><a href="../logout.php">🔒 Logout</a></li>
</ul>

</body>
</html>

