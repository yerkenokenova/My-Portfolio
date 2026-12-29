<?php
$conn = new mysqli("localhost", "root", "root", "FoodReview");

$id = $_POST['id'];
$food_name = $_POST['food_name'];
$description = $_POST['description'];
$restaurant_id = $_POST['restaurant_id'];

$sql = "UPDATE food 
        SET Food_Name='$food_name', Description='$description', Restaurant_ID='$restaurant_id'
        WHERE Food_ID=$id";

if ($conn->query($sql) === TRUE) {
    header("Location: food_list.php");
    exit();
} else {
    echo "Error: " . $conn->error;
}
$conn->close();
?>
