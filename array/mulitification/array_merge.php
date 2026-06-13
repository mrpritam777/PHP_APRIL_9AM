<?php
$users1 = ["pritam", "raju"];
$users2 = ["pallav", "sagnik"];
$all_users = array_merge($users1, $users2);
print_r($all_users);

echo "<hr>";
// marge multiple arrays

$frontend = ["html", "css"];
$backend = ["php", "laravel"];
$full_stack = array_merge($frontend, $backend);
print_r($full_stack);

echo "<hr>";

$science = ["physics", "chemistry"];
$arts = ["history", "literature"];
$all_subjects = array_merge($science, $arts);
print_r($all_subjects);

?>