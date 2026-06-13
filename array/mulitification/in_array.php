<?php
$roles=["admin","editor","author","subscriber"];
if(in_array("admin",$roles)){
    echo "Admin role is present";
}else{
    echo "Admin role is not present in the array";
}

echo "<hr>";

$users=["pritam","raju","pallav","sagnik"];
if(in_array("pallav",$users)){
    echo "Pallav is present in the users array";
}else{
    echo "Pallav is not present in the users array";
}
echo "<hr>";


$employees=["john","doe","alice","bob"];
if(in_array("alice",$employees)){
    echo "Alice is present in the employees array";
}else{
    echo "Alice is not present in the employees array";
}
?>