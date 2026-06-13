<?php
// PHP Data Types Example
// int, float

$int_num  = 10;      // Integer
$float_num = 10.5;  // Float

echo $int_num;
echo "<br>";
echo $float_num;

// String

echo "<br><br>";
$name = "Pritam";
$message = "April 28, 2024 - PHP Class";

echo $name . "<br>";
echo $message;


// boolean
echo "<br><br>";
$isLoggedIn = true;
$isAdmin = false;

if ($isLoggedIn) {
    echo "User is logged in<br>";
}

if (!$isAdmin) {
    echo "User is not an admin";
}


echo "<br><br>";
$a = 10;
$b = 5;

$result = ($a > $b);  // true

var_dump($result);







// array

echo "<br><br>";
$fruits = array("Apple", "Banana", "Mango");

echo $fruits[0]; // Apple
echo "<br>";
echo $fruits[1]; // Banana
echo "<br>";
echo $fruits[2]; // Mango




$name = null;

var_dump($name);




$var = null;

if (is_null($var)) {
    echo "Variable is NULL";
}



echo "<br><br>";
$name = "Pritam";
$name = null;

if (is_null($name)) {
    echo "Name has no value";
}



?>