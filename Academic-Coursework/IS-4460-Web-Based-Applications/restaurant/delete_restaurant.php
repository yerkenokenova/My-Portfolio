<?php
require_once __DIR__ . '/../db_connect.php';
session_start();
if (!($_SESSION['role'] ?? '')==='admin') {
  header("Location: ../index.php"); exit;
}
$id = intval($_GET['id'] ?? 0);
$mysqli->query("DELETE FROM restaurant WHERE id=$id");
header("Location: restaurant-list.php");
