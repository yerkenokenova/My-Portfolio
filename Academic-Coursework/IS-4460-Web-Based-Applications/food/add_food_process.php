<?php
require_once '../db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = $_POST['price'];
    $image = $_POST['image_url'];
    $restaurant_id = $_POST['restaurant_id'];

    $stmt = $conn->prepare("INSERT INTO food (name, description, price, image_url, restaurant_id) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssdsi", $name, $desc, $price, $image, $restaurant_id);

    if ($stmt->execute()) {
        header("Location: food_menu.php");
        exit;
    } else {
        echo "❌ Error: " . $stmt->error;
    }
}
?>

