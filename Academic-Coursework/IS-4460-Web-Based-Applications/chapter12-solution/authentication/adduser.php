<html>
	<head></head>
	
	<body>
		<form method='post' action='adduser.php'>
			Forename: <input type='text' name='forename'><br>
			Surname: <input type='text' name='surname'><br>
			Username: <input type='text' name='username'><br>
			Password: <input type='text' name='password'><br>
			<input type='submit' value='Login'>
		</form>
	</body>

</html>



<?php

require_once 'login.php';
require_once 'sanitize.php';

$conn = new mysqli($hn, $un, $pw, $db);
if($conn->connect_error) die($conn->connect_error);

if(isset($_POST['username'])){

	$forename = sanitize($conn, $_POST['forename']);
	$surname = sanitize($conn, $_POST['surname']);
	$username = sanitize($conn, $_POST['username']);
	$password = sanitize($conn, $_POST['password']);
	
	//password_hash code here
	$token = password_hash($password, PASSWORD_DEFAULT);

	//code to add user here
	$query = "insert into users(forename, surname, username, password) values ('$forename', '$surname', '$username', '$token')";
	$result = $conn->query($query);
	if(!$result) die($conn->error);
	
	echo "User $username is successfully created <br>";
}

$conn->close();


?>


