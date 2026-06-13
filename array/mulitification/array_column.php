<?php
$users = [
    ["email" => "pritam@example.com", "name" => "Pritam"],
    ["email" => "raju@example.com", "name" => "Raju"],
    ["email" => "pallav@example.com", "name" => "Pallav"]
];
print_r(array_column($users, "name"));

echo "<hr>";
// very common database query এর result থেকে একটা specific column এর value বের করার জন্য array_column() ব্যবহার করা হয়।
// Product records থেকে সব product name বের করো।
$products = [
    ["name" => "Laptop", "price" => 1000],
    ["name" => "Phone", "price" => 500],
    ["name" => "Tablet", "price" => 300]
];
print_r(array_column($products, "price"));
?>