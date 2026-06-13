<?php
$users = [
    "name" => "Pritam",
    "email" => "pritam@example.com",
    
];

if (array_key_exists("name", $users)) {
    echo "Name key exists in the array";
} if (array_key_exists("email", $users)) {
    echo "Email key exists in the array";
} else {
    echo "Email key does not exist in the array";
}

echo "<hr>";

$products = ["laptop", "phone", "tablet"];
if (array_key_exists(0, $products)) {
    echo "Key 0 exists in the products array";
} else {
    echo "Key 0 does not exist in the products array";
}
echo "<hr>";
?>