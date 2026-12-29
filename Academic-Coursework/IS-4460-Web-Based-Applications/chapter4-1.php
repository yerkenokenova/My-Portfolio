<?php

$chong=FALSE;
if($chong) {
    echo "Hello Chong";
 }else{
    echo "Hello imposter!";
}

$month = "March";
if($month == "March"){
   echo "it is Spring time";
}
echo '<br>';

/////////////////////
//Comparison Operator
/////////////////////
$numberOfCats = 500; // You can change this number to test different outputs

// Using a comparison operator to check if the number of cats is enough
if ($numberOfCats >= 5) {
    echo "It's a cat party! 🐱🎉";
} else {
    echo "Just a few cats here, not a party yet. 🐱";
}

// Additional funny condition
if ($numberOfCats > 10) {
    echo " Oh no, it's a cat-tastrophe!";
}
echo "<br>"; // Line break for clarity in output

/////////////////////
//Logical Operator
/////////////////////

// Declare some boolean variables
$isAdult = true;
$hasPermission = false;

// Check if the user is an adult AND has permission using the AND operator
if ($isAdult && $hasPermission) {
    echo "Access granted: Adult with permission.";
} else {
    echo "Access denied: Must be an adult and have permission.";
}

echo "<br>"; // Line break for clarity in output

/////////////////////
//Else IF
/////////////////////
$chong = FALSE;  // Current value set to FALSE, 
//you can change this to test different outputs

if ($chong === TRUE) {
    echo "Hello Chong";
} elseif (is_null($chong)) {
    echo "Chong doesn't exist!";
} elseif ($chong === FALSE) {
    echo "Hello imposter!!";
} else {
    echo "Unexpected value for Chong";
}
echo "<br>"; // Line break for clarity in output

/////////////////////
//Ternary Operator
/////////////////////
$numberOfCookies = 3;  // Change this number to see different outputs
$message = ($numberOfCookies > 5) ? "I can share! 🍪" : "No sharing, just for me! 🙈";
echo $message;
echo "<br>"; // Line break for clarity in output


$studentScore = 72; // Initialization

if ($studentScore >= 90) {
    echo "The student is highly praised.";
} elseif ($studentScore >= 80 && $studentScore <= 89) {
    echo "Good grade, but caution about potion-making.";
} elseif ($studentScore >= 70 && $studentScore <= 79) {
    echo "Potion didn’t turn out as expected – common in a challenging class.";
} elseif ($studentScore >= 60 && $studentScore <= 69) {
    echo "Mix-up in ingredients – humorous mistake under pressure.";
} else {
    echo "Dreadful. 10 points from Gryffindor for that disaster!";
}
/////////////////////
//While loop
/////////////////////

// Initialize the counter variable
$i = 1;

// Loop to print numbers from 1 to 10
while ($i <= 10) {
    echo "Number: $i<br>";
    $i++;
}
echo '<br>';

/////////////////////
//For loop
/////////////////////

// Loop to print numbers from 1 to 10
for ($i = 1; $i <= 10; $i++) {
    echo "Number: $i<br>";
}
echo '<br>';

/////////////////////
//Continue & Break
/////////////////////
for ($i = 1; $i <= 10; $i++) {
	if($i==5) continue;
    echo "Number: $i<br>";	
	if($i==8) break;
}?>