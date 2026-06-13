<?php
$users = 
["email" => "pritam@example.com",
"name" => "Pritam",];
print_r(array_values($users));

echo "<hr>";
// gets the values of the array 

$products = ["laptop", "phone", "tablet"];
print_r(array_values($products));

echo "<hr>";
$subjects = [
    "math" => 90,
    "science" => 85,
    "english" => 95
];
print_r(array_values($subjects));

?>