<?php
$conn = new mysqli("localhost", "root", "root", "FoodReview");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $member_id = $_POST['member_id'];
    $food_id = $_POST['food_id'];
    $review_text = $_POST['review_text'];
    $rating = $_POST['rating'];

    $sql = "UPDATE review SET member_id=?, food_id=?, review_text=?, rating=? WHERE id=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iisii", $member_id, $food_id, $review_text, $rating, $id);
    $stmt->execute();

    header("Location: review_list.php");
    exit();
}

$sql = "SELECT * FROM review WHERE id=$id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Review</title>
</head>
<body>
    <h1>Edit Review</h1>
    <form method="POST">
        <label>Member ID: <input type="number" name="member_id" value="<?= $row['member_id'] ?>"></label><br><br>
        <label>Food ID: <input type="number" name="food_id" value="<?= $row['food_id'] ?>"></label><br><br>
        <label>Review Text:<br><textarea name="review_text" rows="4" cols="50"><?= $row['review_text'] ?></textarea></label><br><br>
        <label>Rating (1–5): <input type="number" name="rating" value="<?= $row['rating'] ?>"></label><br><br>
        <button type="submit">Update Review</button>
    </form>
</body>
</html>
