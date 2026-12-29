<?php
// members_list.php

$mysqli = new mysqli("localhost", "root", "root", "FoodReview");

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

$result = $mysqli->query("SELECT * FROM members");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Members List</title>
</head>
<body>

    <h1>Members List</h1>
    <table border="1" cellpadding="10">
        <tr>
            <th>Member ID</th>
            <th>Username</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Phone</th>
            <th>Actions</th>
        </tr>

        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['member_id'] ?></td>
            <td><?= $row['username'] ?></td>
            <td><?= $row['first_name'] ?></td>
            <td><?= $row['last_name'] ?></td>
            <td><?= $row['email'] ?></td>
            <td><?= $row['role'] ?></td>
            <td><?= $row['phone_number'] ?></td>
            <td>
                <a href="edit_member.php?id=<?= $row['member_id'] ?>">Edit</a> |
                <a href="delete_member.php?id=<?= $row['member_id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>

    </table>

</body>
</html>
