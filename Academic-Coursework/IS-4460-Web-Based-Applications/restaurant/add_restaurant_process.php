<?php
require_once __DIR__ . '/../session_check.php';
require_once __DIR__ . '/../db_connect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add New Restaurant</title>
  <!-- this path is from restaurant/add_restaurant.php -> projectRoot/assets/css/style.css -->
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
  <h1>Add New Restaurant</h1>
  <form method="post" action="add_restaurant_process.php">
    <!-- your fields here -->
    <input type="submit" value="Add Restaurant">
  </form>
  <p><a href="restaurant-list.php">&larr; Back to Restaurants</a></p>
</body>
</html>
