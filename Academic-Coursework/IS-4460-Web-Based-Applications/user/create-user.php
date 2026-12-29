<?php
require_once '../db_connect.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $forename = $_POST['forename'];
    $surname = $_POST['surname'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $role_id = $_POST['role_id'];

    // Secure password hashing
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $mysqli->prepare("INSERT INTO users (forename, surname, username, password, role_id) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssi", $forename, $surname, $username, $hashedPassword, $role_id);

    if ($stmt->execute()) {
        header("Location: ../user/view_users.php");
        exit;
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Create User</title>
</head>
<body>
    <h2>Create New User</h2>
    <form method="POST">
        <label>Forename: <input type="text" name="forename" required></label><br><br>
        <label>Surname: <input type="text" name="surname" required></label><br><br>
        <label>Username: <input type="text" name="username" required></label><br><br>
        <label>Password: <input type="password" name="password" required></label><br><br>
        <label>Role:
            <select name="role_id" required>
                <option value="1">Admin</option>
                <option value="2">Restaurant</option>
                <option value="3">Member</option>
            </select>
        </label><br><br>
        <button type="submit">Create</button>
    </form>
</body>
</html>
