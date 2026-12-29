<?php
require_once '../db_connect.php';
include('../session_check.php');

if (!isset($_GET['username'])) {
    echo "❌ No user selected!";
    exit;
}

$username = $_GET['username'];

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $newRole = $_POST['role'];

    $stmt = $conn->prepare("UPDATE user SET role = ? WHERE username = ?");
    $stmt->bind_param("ss", $newRole, $username);

    if ($stmt->execute()) {
        echo "✅ Role updated successfully!";
    } else {
        echo "❌ Error: " . $stmt->error;
    }

    $stmt->close();
}

// Get current user info
$stmt = $conn->prepare("SELECT * FROM user WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User Role</title>
</head>
<body>
    <h1>Edit Role for <?= htmlspecialchars($user['username']) ?></h1>
    <form method="post">
        <label>Role:</label>
        <select name="role">
            <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
            <option value="restaurant" <?= $user['role'] == 'restaurant' ? 'selected' : '' ?>>Restaurant</option>
            <option value="member" <?= $user['role'] == 'member' ? 'selected' : '' ?>>Member</option>
        </select><br><br>
        <button type="submit">Update Role</button>
    </form>

    <p><a href="view_users.php">← Back to User List</a></p>
</body>
</html>
