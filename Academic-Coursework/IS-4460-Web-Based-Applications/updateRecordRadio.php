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
	
		//set the genre
		$genre = $row['genre'];
		$D=$E=$F='';
		if($genre=='action') $D = 'checked';
		if($genre=='classics') $E = 'checked';
		if($genre=='memoir') $F = 'checked';
		
echo <<<_END

		<form method='post' action='updateRecordRadio.php'>
		<pre>
			Author: <input type='text' value='$row[author]' name='author'>
			Title: <input type='text' value='$row[title]' name='title'>
			Category: <input type='text' value='$row[category]' name='category'>
			Year: <input type='text' value='$row[year]' name='year'>
			ISBN: $row[isbn]
			
			Genre:
			<input type="radio" id="action" name="genre" value="action" $D>Action
			<input type="radio" id="classics" name="genre" value="classics" $E>Classics
			<input type="radio" id="memoir" name="genre" value="memoir" $F>Memoir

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
	$genre = $_POST['genre'];
			
	$query = "Update classics2 set author='$author', title='$title', category='$category', genre='$genre',
	year='$year' where isbn = $isbn ";
	
	$result = $conn->query($query); 
	if(!$result) die($conn->error);
	
	header("Location: viewRecord.php");
		
}

$conn->close();







?>