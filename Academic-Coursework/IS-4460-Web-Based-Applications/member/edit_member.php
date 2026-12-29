<?php
$mysqli = new mysqli("localhost", "root", "root", "FoodReview");

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $first = $_POST['first_name'];
    $last = $_POST['last_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $role = $_POST['role'];

    $stmt = $mysqli->prepare("UPDATE members SET username=?, first_name=?, last_name=?, email=?, phone_number=?, role=? WHERE member_id=?");
    $stmt->bind_param("ssssssi", $username, $first, $last, $email, $phone, $role, $id);
    $stmt->execute();
    
    header("Location: members_list.php");
    exit();
}

$result = $mysqli->query("SELECT * FROM members WHERE member_id = $id");
$member = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Member</title>
</head>
<body>
    <h1>Edit Member</h1>
    <form method="POST">
        Username: <input type="text" name="username" value="<?= $member['username'] ?>"><br><br>
        First Name: <input type="text" name="first_name" value="<?= $member['first_name'] ?>"><br><br>
        Last Name: <input type="text" name="last_name" value="<?= $member['last_name'] ?>"><br><br>
        Email: <input type="email" name="email" value="<?= $member['email'] ?>"><br><br>
        Phone: <input type="text" name="phone" value="<?= $member['phone_number'] ?>"><br><br>
        Role:
        <select name="role">
            <option value="member" <?= $member['role'] == 'member' ? 'selected' : '' ?>>member</option>
            <option value="restaurant" <?= $member['role'] == 'restaurant' ? 'selected' : '' ?>>restaurant</option>
            <option value="admin" <?= $member['role'] == 'admin' ? 'selected' : '' ?>>admin</option>
        </select><br><br>
        <input type="submit" value="Update">
    </form>
</body>
</html>
