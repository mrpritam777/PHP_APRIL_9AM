<?php
$users = ["pritam", "raju", "pallav", "sagnik", "pritam"];
$unique_users = array_unique($users);
print_r($unique_users);


echo "<hr>";
// remove duplicate values from an array

$colors = ["red", "blue", "green", "red", "yellow"];
$unique_colors = array_unique($colors);
print_r($unique_colors);

echo "<hr>";

$citys = ["Kolkata", "Delhi", "Mumbai", "Kolkata", "Chennai"];
$unique_citys = array_unique($citys);
print_r($unique_citys);

?>