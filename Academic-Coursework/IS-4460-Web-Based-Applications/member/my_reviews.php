<?php
session_start(); // THIS MUST BE THE VERY FIRST THING IN THE PHP FILE

// Check if the user is logged in and has the 'member' role AND user_id is set
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'member' || !isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

require '../db_connect.php'; // Correct path to db_connect.php (one level up from 'member' folder)

$member_id = $_SESSION['user_id']; // This is the line that caused the "Undefined array key" warning

// Fetch reviews along with the restaurant name
$sql = "SELECT r.review_text, r.rating, res.name AS restaurant_name 
        FROM review r
        JOIN restaurant res ON r.restaurant_id = res.restaurant_id
        WHERE r.member_id = ?";
$stmt = $conn->prepare($sql);

if ($stmt) {
    $stmt->bind_param("i", $member_id);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    // Handle prepare error, e.g., display an error message or log it
    // For now, we'll just set result to false so the loop doesn't run
    $result = false; 
    // echo "<p style='color: red;'>Error preparing statement: " . htmlspecialchars($conn->error) . "</p>";
}

$conn->close(); // Close the database connection
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Reviews</title>
    <link rel="stylesheet" href="../assets/css/style.css"> <style>
        body {
            background-color: #fff5e6;
            font-family: Arial, sans-serif;
            text-align: center;
            padding: 40px;
        }
        h2 {
            color: #ff6600;
            margin-bottom: 25px;
        }
        .review-item {
            background-color: #ffffff;
            padding: 15px;
            margin: 15px auto;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            max-width: 600px;
            text-align: left;
        }
        .review-item p {
            margin: 5px 0;
        }
        .review-item strong {
            color: #ff6600;
        }
        hr {
            border: none;
            border-top: 1px solid #ffcc99;
            margin: 20px auto;
            width: 50%;
        }
        .back-link {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #ff944d;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.2s;
        }
        .back-link:hover {
            background-color: #ff7f24;
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; // Include the navigation bar HTML ?>

    <h2>⭐ My Reviews</h2>

    <?php if ($result && mysqli_num_rows($result) > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="review-item">
                <p><strong>Restaurant:</strong> <?= htmlspecialchars($row['restaurant_name']) ?></p>
                <p><strong>Rating:</strong> <?= htmlspecialchars($row['rating']) ?>/5</p>
                <p><?= htmlspecialchars($row['review_text']) ?></p>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>You haven't submitted any reviews yet.</p>
    <?php endif; ?>

    <a href="member_dashboard.php" class="back-link">⬅ Back to Dashboard</a>
</body>
</html>