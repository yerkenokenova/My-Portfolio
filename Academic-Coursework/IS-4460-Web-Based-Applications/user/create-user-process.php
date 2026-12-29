<?php
$host = 'localhost';
$user = 'root';
$password = 'root'; 
$database = 'FoodReview';

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$username = $_POST['username'];
$password = $_POST['password'];
$name = $_POST['name'];
$email = $_POST['email'];
$role = $_POST['role'];

$sql = "INSERT INTO `USER` (username, password, Name, Email, Role)
        VALUES ('$username', '$password', '$name', '$email', '$role')";

if ($conn->query($sql) === TRUE) {
    echo "New user created successfully. <a href='user-list.php'>Back to User List</a>";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
