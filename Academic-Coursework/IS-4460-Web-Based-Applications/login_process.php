<?php
session_start();
require_once 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $u = $_POST['username'] ?? '';
    $p = $_POST['password'] ?? '';

    $stmt = $mysqli->prepare("SELECT user_id, role_id, password FROM users WHERE username = ?");
    $stmt->bind_param('s', $u);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($p, $user['password'])) {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['role'] = $user['role_id'];

        // Redirect based on role
        if ($user['role_id'] == 1) {
            header("Location: admin/admin_dashboard.php");
        } elseif ($user['role_id'] == 2) {
            header("Location: restaurant/restaurant_dashboard.php");
        } elseif ($user['role_id'] == 3) {
            header("Location: member/member_dashboard.php");
        } else {
            header("Location: login.php");
        }
        exit;
    }
}

header("Location: login.php");
exit;
