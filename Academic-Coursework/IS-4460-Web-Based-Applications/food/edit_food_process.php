<?php
<?php include('session_check.php'); ?>

require_once __DIR__ . '/../db_connect.php';
session_start();
if ($_SERVER['REQUEST_METHOD']!=='POST') {
  header('Location: food_list.php');
  exit;
}
$id            = intval($_POST['food_id']);
$name          = $_POST['name'];
$description   = $_POST['description'];
$price         = $_POST['price'];
$food_url      = $_POST['food_url'];
$restaurant_id = $_POST['restaurant_id'];

$stmt = $mysqli->prepare("
  UPDATE food
     SET name=?, description=?, price=?, food_url=?, restaurant_id=?
   WHERE food_id=?
");
$stmt->bind_param('ssdssi',
  $name, $description, $price, $food_url, $restaurant_id, $id
);
$stmt->execute();

header('Location: food_list.php');
