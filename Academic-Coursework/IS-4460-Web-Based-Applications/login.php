<?php
session_start(); // Ensure session is started at the very beginning
require 'db_connect.php'; // Include your database connection file (db_connect.php)

$msg = ""; // Initialize message variable

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    // CRITICAL FIX: SELECT 'member_id' as it's the primary key in the Members table
    $stmt = $conn->prepare("SELECT member_id, username, password, role FROM Members WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user["password"])) {
            $_SESSION["username"] = $user["username"];
            $_SESSION["role"] = $user["role"];
            // CRITICAL FIX: Store the 'member_id' from the fetched user data into 'user_id' session variable
            $_SESSION["user_id"] = $user["member_id"]; // This will now correctly populate with the PK 'member_id'

            if ($user["role"] === "admin") {
                header("Location: admin/admin_dashboard.php");
            } elseif ($user["role"] === "restaurant") {
                header("Location: restaurant/restaurant_dashboard.php");
            } else { // Default to member if no specific role is matched
                header("Location: member/member_dashboard.php");
            }
            exit; // Always exit after a header redirect
        } else {
            $msg = "❌ Incorrect password!";
        }
    } else {
        $msg = "❌ Username not found!";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
        body {
            background: #f4f4f4;
            font-family: Arial, sans-serif;
        }
        .login-box {
            background: white;
            padding: 30px;
            max-width: 400px;
            margin: 100px auto;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.2);
            border-radius: 10px;
            text-align: center;
        }
        .login-box h2 {
            margin-bottom: 20px;
        }
        input[type="text"],
        input[type="password"] {
            width: 90%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        button {
            padding: 10px 20px;
            background: royalblue;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background: #0b59d9;
        }
        .msg {
            color: red;
            margin-top: 10px;
        }
        .signup-link {
            margin-top: 10px;
            display: block;
        }
    </style>
</head>
<body>

<div class="login-box">
    <h2>🍜 FoodReview Login</h2>
    <form method="POST">
        <input type="text" name="username" placeholder="👤 Username" required><br>
        <input type="password" name="password" placeholder="🔒 Password" required><br>
        <button type="submit">Log In</button>
    </form>
    <div class="msg"><?= $msg ?></div>
    <a class="signup-link" href="signup.php">Don’t have an account? Sign up here</a>
</div>
</body>
</html>