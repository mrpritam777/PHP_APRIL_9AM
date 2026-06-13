<?php
$student=["pritam","papu", "prathik", "manoj"];

echo "Student Name is ".$student[0];
echo "<br>";
echo "Student Name is ".$student[1];
echo "<br>";
echo "Student Name is ".$student[2];
echo "<br>";
echo "Student Name is ".$student[3];
echo "<br>";


echo "<hr>";

for($i=0;$i<count($student);$i++){
    echo "Student Name is ".$student[$i];
    echo "<br>";
}

echo "<hr>";

$user=array("pritam","prathik","papu","manoj");
echo "<pre>";
print_r($user);
echo "</pre>";

?>