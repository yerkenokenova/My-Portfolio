<?php
session_start();
require_once 'db_connect.php';

// Optional: Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] === 'admin') {
        header('Location: admin/admin_dashboard.php');
    } else {
        header('Location: user/user_dashboard.php');
    }
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Home - Food Review</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            text-align: center;
            font-family: Arial, sans-serif;
            flex-direction: column;
            background-color: #fdfdfd;
        }

        h1 {
            font-size: 2.5em;
        }

        p {
            font-size: 1.2em;
            margin-bottom: 20px;
        }

        a {
            margin: 10px;
            padding: 10px 20px;
            background-color: #0077cc;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            transition: background-color 0.3s ease;
        }

        a:hover {
            background-color: #005fa3;
        }
    </style>
</head>
<body>
    <h1>Your Japanese Food Guide 🇯🇵🍱</h1>
    <p>Explore delicious dishes and share your thoughts!</p>
    <div>
        <a href="login.php">🔐 Login</a>
        <a href="signup.php">📝 Sign Up</a>
    </div>
</body>
</html>
