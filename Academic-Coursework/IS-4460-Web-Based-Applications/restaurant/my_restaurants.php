<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: ../login.php");
    exit;
}

require_once "../db_connect.php";

$username = $_SESSION['username'];

$sql = "SELECT * FROM restaurant WHERE user_username = ?";


$stmt = $conn->prepare($sql);  // ✅ Correct usage
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();?>

<!DOCTYPE html>
<html>
<head>
    <title>My Restaurants</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h1>🍽 My Restaurants</h1>

    <?php 
