<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'member') {
    header("Location: ../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Member Dashboard</title>
  <link rel="stylesheet" href="../assets-style/stylesheet.css"> <!-- если есть -->
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #fff8f0;
      text-align: center;
      padding: 40px;
    }

    h1 {
      font-size: 32px;
      color: #fff;
      background-color: #ffa94d;
      padding: 20px;
      margin: 0 auto 20px auto;
    }

    h2 {
      font-size: 24px;
      margin-bottom: 30px;
    }

    .button {
      display: inline-block;
      background-color: #ff944d;
      color: white;
      padding: 15px 30px;
      margin: 10px;
      font-size: 18px;
      border-radius: 12px;
      text-decoration: none;
      transition: background-color 0.2s;
    }

    .button:hover {
      background-color: #ff7f24;
    }

    .logout {
      display: inline-block;
      margin-top: 30px;
      color: #444;
      text-decoration: none;
      font-size: 16px;
    }
  </style>
</head>
<body>

  <h1>🍜 Welcome, <?= htmlspecialchars($_SESSION['username']) ?>!</h1>

  <h2>What would you like to do today?</h2>

  <a class="button" href="browse_restaurants.php">🍽 Browse Restaurants</a>
  <a class="button" href="leave_review.php">⭐ Leave a Review</a>
  <a class="button" href="my_reviews.php">📄 My Reviews</a>

  <br><br>
  <a class="logout" href="../logout.php">🔒 Log Out</a>

</body>
</html>
