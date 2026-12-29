<?php

require_once 'login.php';

$conn = new mysqli($hn, $un, $pw, $db);
if($conn->connect_error) die($conn->connect_error);

if(isset($_GET['isbn'])){
	
$isbn = $_GET['isbn'];

$query = "SELECT * FROM classics2 where isbn = $isbn";

$result = $conn->query($query); 
if(!$result) die($conn->error);

if($result->num_rows > 0){  //there is more than 0 row

	while($row = $result->fetch_array(MYSQLI_ASSOC)){	
	
		$category = $row['category'];
		$A=$B=$C='';
		$A = $category == 'Fiction' ? 'selected' : '';
		$B = $category == 'Non-Fiction' ? 'selected' : '';
		$C = $category == 'Play' ? 'selected' : '';	
		
echo <<<_END

		<form method='post' action='updateRecordSelect.php'>
		<pre>
			Author: <input type='text' value='$row[author]' name='author'>
			Title: <input type='text' value='$row[title]' name='title'>
			Year: <input type='text' value='$row[year]' name='year'>
			ISBN: $row[isbn]
			
			Category: <select name='category'>
				<option value='Fiction' $A >Fiction</option>
				<option value='Non-Fiction' $B >Non-Fiction</option>
				<option value='Play' $C >Play</option>
			</select>

			<input type='submit' value='Update'>
			<input type='hidden' name='isbn' value='$row[isbn]'>
			<input type='hidden' name='update' value='yes'>
		
		</pre>
		</form>
	
_END;
	}
}else{
	echo "No data found <br>";
}

}

if(isset($_POST['update'])){
	
	$isbn = $_POST['isbn'];
	$author = $_POST['author'];
	$category = $_POST['category'];
	$title = $_POST['title'];
	$year = $_POST['year'];
		
	$query = "Update classics2 set author='$author', title='$title', category='$category',
	year='$year' where isbn = $isbn ";
	
	$result = $conn->query($query); 
	if(!$result) die($conn->error);
	
	header("Location: viewRecord.php");
		
}

$conn->close();







?>