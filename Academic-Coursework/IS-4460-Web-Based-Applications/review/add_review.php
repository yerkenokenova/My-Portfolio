<?php
$mysqli = new mysqli("localhost", "root", "root", "FoodReview");

// Get members
$memberResult = $mysqli->query("SELECT member_id, username FROM Members");

// Get foods
$foodResult = $mysqli->query("SELECT food_id, name FROM Food");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $member_id = $_POST['member_id'];
    $food_id = $_POST['food_id'];
    $review_text = $_POST['review_text'];
    $rating = $_POST['rating'];

    $stmt = $mysqli->prepare("INSERT INTO Review (member_id, food_id, review_text, rating) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iisi", $member_id, $food_id, $review_text, $rating);

    if ($stmt->execute()) {
        echo "<p style='color:green;'>Review added successfully!</p>";
    } else {
        echo "<p style='color:red;'>Error: " . $stmt->error . "</p>";
    }
    $stmt->close();
}
?>

<h1>Add Review</h1>
<form method="post">
    <label>Member:</label>
    <select name="member_id" required>
        <option value="">-- Select Member --</option>
        <?php while ($row = $memberResult->fetch_assoc()) {
            echo "<option value='{$row['member_id']}'>{$row['username']}</option>";
        } ?>
    </select><br><br>

    <label>Food:</label>
    <select name="food_id" required>
        <option value="">-- Select Food --</option>
        <?php while ($row = $foodResult->fetch_assoc()) {
            echo "<option value='{$row['food_id']}'>{$row['name']}</option>";
        } ?>
    </select><br><br>

    <label>Review Text:</label><br>
    <textarea name="review_text" rows="5" cols="40" required></textarea><br><br>

    <label>Rating (1–5):</label>
    <input type="number" name="rating" min="1" max="5" required><br><br>

    <button type="submit">Add Review</button>
</form>

