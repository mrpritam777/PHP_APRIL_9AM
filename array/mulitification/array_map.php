<?php
$users = ["pritam", "raju", "pallav", "sagnik"];
$uppercased_users = array_map('strtoupper', $users);
print_r($uppercased_users);

echo "<hr>";

// transform data

$prices = [100, 200, 300];
$discounted_prices = array_map(function($price) {
    return $price * 0.9; // 10% discount
}, $prices);

print_r($discounted_prices);

echo "<hr>";

$salaries = [50000, 60000, 55000];
$increased_salaries = array_map(function($salary) {
    return $salary + 5000; // increase by 5000
}, $salaries);
print_r($increased_salaries);
?>