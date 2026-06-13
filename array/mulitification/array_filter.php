<?php
$users = ["pritam", "raju", "pallav", "sagnik"];
$filtered_users = array_filter($users, function($user) {
    return $user !== "pallav";
});
print_r($filtered_users);


echo "<hr>";
// Filter numbers

$numbers = [10, 20, 30, 40, 50];
$filtered_numbers = array_filter($numbers, function($number) {
    return $number > 30;
});
print_r($filtered_numbers);

echo "<hr>";

$numbers = [10,11,12,13,14,15];

$result = array_filter($numbers, function($num){
    return $num % 2 == 0;
});

print_r($result);
?>