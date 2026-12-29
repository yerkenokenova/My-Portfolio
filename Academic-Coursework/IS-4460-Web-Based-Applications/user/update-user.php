<?php
$conn = new mysqli("localhost", "root", "root", "FoodReview");

$id = $_POST['id'];
$username = $_POST['username'];
$email = $_POST['email'];
$role = $_POST['role'];

$sql = "UPDATE USER SET username='$username', Email='$email', Role='$role' WHERE User_ID=$id";
$conn->query($sql);

echo "User updated! <a href='user-list.php'>Back</a>";
?>
