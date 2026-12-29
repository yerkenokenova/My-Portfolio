<?php
require_once __DIR__ . '/../db_connect.php';
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role']!=='admin') {
  header('Location: ../login.php');
  exit;
}
$id = intval($_GET['id'] ?? 0);
$mysqli->query("DELETE FROM food WHERE food_id=$id");
header('Location: food_list.php');
