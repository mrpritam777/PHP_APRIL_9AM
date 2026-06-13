<?php
$users = ["pritam", "raju", "pallav", "sagnik"];
$search_result = array_search("pallav", $users);
echo $search_result;

echo "<hr>";
// search value and return key
// science kon index ache seta janar jono
$subjects = ["Math", "Science", "History"];
$search_result = array_search("Science", $subjects);
echo $search_result;

echo "<hr>";
// search value and return key
$products = ["laptop", "phone", "tablet"];
$search_result = array_search("phone", $products);
echo $search_result;
?>