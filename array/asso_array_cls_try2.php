<?php
$student=[
    "name"=>"pritam kundu",
    "age"=>21,
    "salary"=>1000,
    "city"=>"kolkata",
    "country"=>"india"
];

echo "Student Name is ".$student["name"];
echo "<br>";
echo "Student Age is ".$student["age"];
echo "<br>";
echo "Student Salary is ".$student["salary"];
echo "<br>";
echo "Student City is ".$student["city"];
echo "<br>";
echo "Student Country is ".$student["country"];
echo "<br>";

echo "<hr>";

foreach($student as $key=>$value){
    echo $key. " :".$value;
    echo "<br>";
}

?>