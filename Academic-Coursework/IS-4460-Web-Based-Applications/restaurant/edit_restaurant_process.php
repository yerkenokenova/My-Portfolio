<?php
require_once __DIR__ . 'db_connect.php';
session_start();
if ($_SERVER['REQUEST_METHOD']!=='POST' || ($_SESSION['role'] ?? '')!=='admin') {
  header("Location: restaurant-list.php"); exit;
}
$stmt = $mysqli->prepare("
  UPDATE restaurant
     SET name=?, description=?, address=?, phone=?, email=?
   WHERE id=?
");
$stmt->bind_param(
  'sssssi',
  $_POST['name'],
  $_POST['description'],
  $_POST['address'],
  $_POST['phone'],
  $_POST['email'],
  $_POST['id']
);
$stmt->execute();
header("Location: restaurant-list.php");
