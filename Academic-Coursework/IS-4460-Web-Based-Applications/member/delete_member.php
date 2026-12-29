<?php
$conn = new mysqli("localhost", "root", "root", "FoodReview");

$id = $_GET['id'];

$sql = "DELETE FROM members WHERE member_id = $id";
$conn->query($sql);

header("Location: members_list.php");
exit();
?>
