<?php
$numbers = [1, 2, 3, 4, 5];
$sum = array_reduce($numbers, function($carry, $item) {
    return $carry + $item;
}, 0);
echo $sum;

echo "<hr>";
// calculate total
$prices = [100, 200, 300];
$total = array_reduce($prices, function($carry, $price) {
    return $carry + $price;
}, 0);
echo $total;

echo "<hr>";
// calculate product of numbers
$salaries = [50000, 60000, 70000];
$product = array_reduce($salaries, function($carry, $salary) {
    return $carry * $salary;
}, 1);
echo $product;
?>