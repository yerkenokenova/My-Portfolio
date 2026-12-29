<?php
$host = "localhost";
$user = "root";
$password = "root";
$database = "FoodReview";

$mysqli = new mysqli($host, $user, $password, $database);
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

$success = false;
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $first_name = $_POST["first_name"];
    $last_name = $_POST["last_name"];
    $email = $_POST["email"];
    $password = $_POST["password"];
    $phone = $_POST["phone_number"];
    $role = "member";

    // Check for duplicates
    $check = $mysqli->prepare("SELECT * FROM Members WHERE username = ? OR email = ?");
    $check->bind_param("ss", $username, $email);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        $error = "Username or email already exists!";
    } else {
        $stmt = $mysqli->prepare("INSERT INTO Members (username, first_name, last_name, email, password, phone_number, role) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssss", $username, $first_name, $last_name, $email, $password, $phone, $role);

        if ($stmt->execute()) {
            echo "<p>New member added successfully!</p>";
            $success = true;
        } else {
            $error = "Error: " . $stmt->error;
        }
    }
}
?>

<?php if ($error): ?>
    <p style="color: red;"><?php echo $error; ?></p>
<?php endif; ?>

<?php if (!$success): ?>
<h1>Add New Member</h1>
<form method="post">
    Username: <input type="text" name="username" required><br><br>
    First name: <input type="text" name="first_name"><br><br>
    Last name: <input type="text" name="last_name"><br><br>
    Email: <input type="email" name="email" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    Phone: <input type="text" name="phone_number"><br><br>
    <input type="submit" value="Add Member">
</form>
<?php endif; ?>
