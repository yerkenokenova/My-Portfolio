<?php

require_once 'dibby.php';

/////////////////////
//Function to return a value
/////////////////////
function formatOrcName($first, $middle, $last) {
    // Convert each part of the name to lowercase 
    $formattedFirst = strtolower($first);
	$formattedMiddle = strtolower($middle);
    $formattedLast = strtolower($last);
		
	//capitalize the first letter
	$formattedFirst = ucfirst($formattedFirst);
    $formattedMiddle = ucfirst($formattedMiddle);
    $formattedLast = ucfirst($formattedLast);

    // Combine the parts into a full name and return it
    return $formattedFirst . ' ' . $formattedMiddle . ' ' . $formattedLast;	
}

// Example usage:
echo "<br> running formatOrcName: ";
$orcFullName = formatOrcName("uGLuK", "thE", "deStROyeR");
echo $orcFullName; 

function formatOrcName2($first, $middle, $last) {
    // Convert each part of the name to lowercase 
    $formattedFirst = strtolower($first);
	$formattedMiddle = strtolower($middle);
    $formattedLast = strtolower($last);
		
	//capitalize the first letter
	$formattedFirst = ucfirst($formattedFirst);
    $formattedMiddle = ucfirst($formattedMiddle);
    $formattedLast = ucfirst($formattedLast);

    // Combine the parts into a full name and return it
    return array($formattedFirst,$formattedMiddle,$formattedLast);	
}

// Example usage:
echo "<br> running formatOrcName: ";
$orcFullName = formatOrcName2("uGLuK", "thE", "deStROyeR");
echo "$orcFullName[0] $orcFullName[1] $orcFullName[2] "; 

/////////////////////
//Declare the Car class
/////////////////////
echo "<br> Car Object: ";

class Car {
    public $color;
    public $model;

    public function __construct($color, $model) {
        $this->color = $color;
        $this->model = $model;
    }

    public function getCarInfo() {
        return $this->color . ' ' . $this->model;
    }
}

$myCar = new Car("red", "Toyota");
echo $myCar->getCarInfo(); // Outputs: red Toyota

/////////////////////
//Inheritance
/////////////////////
echo "<br> Sports Car Object: ";

// The SportsCar class inherits from the Car class
class SportsCar extends Car {
    public $topSpeed;

    public function __construct($color, $model, $topSpeed) {
        parent::__construct($color, $model); // Call the parent class constructor
        $this->topSpeed = $topSpeed;
    }

    public function getCarInfo() {
        // Override the getCarInfo method to include topSpeed
        return parent::getCarInfo() . ', with a top speed of ' . $this->topSpeed . ' mph.';
    }
}

// Create an instance of SportsCar
$mySportsCar = new SportsCar("blue", "Porsche", 180);
echo $mySportsCar->getCarInfo(); // Outputs: blue Porsche, with a top speed of 180 mph.

?>