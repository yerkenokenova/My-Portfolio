<?php

$days = 2592000;

//set cookie
setcookie('username','Hannah', time() + $days, '/');

//destroy cookie
//setcookie('username','Hannah', time() - $days, '/');

if(isset($_COOKIE['username'])){
	
	$username = $_COOKIE['username'];
	echo 'username: '.$username.'<br>';
}


?>