<?php

//session check
session_start();

if($_SESSION['username']){
	
	$username = $_SESSION['username'];
	echo "Hello welcome $username <br>";
	
}else{ //not in session
	header("Location: authenticate2.php");
}

?>