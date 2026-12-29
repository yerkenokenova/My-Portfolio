<?php
echo time ();

echo '<br>';

echo mktime(15, 20, 12, 5, 10, 2023). "<br>";


echo "Today is " . date("Y/m/d") . "<br>";
echo "Today is " . date("Y.m.d") . "<br>";
echo "Today is " . date("Y-m-d") . "<br>";
echo "Today is " . date("l");
echo '<br>';

$timestamp = mktime(15, 20, 12, 5, 10, 2023); // 3:20:12 PM, May 10, 2023
echo date("Y.m.d H:i:s", $timestamp); // Converts the timestamp back to a readable format
echo '<br>';

$today = date("Y.m.d");
echo "Today's date: $today";
echo '<br>';

//$content = file_get_contents("https://www.apple.com/");
//echo $content;

//write to a file
$fh = fopen("testfile.txt","w+") or die("failed to open file");

// Write three lines to the file
fwrite($fh, "test1\n"); // \n is the newline character in PHP
fwrite($fh, "test2\n");
fwrite($fh, "test3\n");

fclose($fh);

echo "write to file successful<br>";

//reading from one file, many lines
$fh = fopen("testfile.txt","r") or die("failed to open file");

while(!feof($fh)){
	$line = fgets($fh);
	echo $line;
	echo '<br>';
}


fclose($fh);

echo "read from file successful<br>";


?>