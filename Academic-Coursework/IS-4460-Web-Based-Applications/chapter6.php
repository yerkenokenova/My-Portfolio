<?php
$orcFoods = array('Hannah', 'Oriana', 
'Giselle', 'Lola', 'Nurai');

echo "Welcome to the Yerke's party! Today's guests are: <br>";
foreach ($orcFoods as $food) {
    echo "- " . $food . "<br>";
}

echo "<br> Tonight's top guest is: ".$orcFoods[4]; 
// Arrays are zero-indexed, so [3] is the fourth item

$temp = explode(' ', "PHP is a server-side scripting language designed primarily for web development but also used as a general-purpose programming language. Originally created by Rasmus Lerdorf in 1994,[5] the PHP reference implementation is now produced by The PHP Development Team.[6] PHP originally stood for Personal Home Page,[5] but it now stands for the recursive acronym PHP: Hypertext Preprocessor.[7]");

print_r($temp);

echo "<br>";
?>