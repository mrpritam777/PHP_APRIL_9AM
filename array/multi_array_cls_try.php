<?php
$user=array(
    array("pritam 1","raju 2","pallav 3","sagnik 4","trisha 5"),
    array("pritam 6","raju 7","pallav 8","sagnik 9","trisha 10"),
    array("pritam 11","raju 12","pallav 13","sagnik 14","trisha 15")
);

echo $user[1][2];

echo "<hr>";

echo "<pre>";
print_r($user);
echo "</pre>";

echo "<hr>";

foreach($user as $key=>$value){
    echo "<pre>";
    print_r($value);
    echo "</pre>";
}


$user=[
    ["pritam 1","raju 2","pallav 3","sagnik 4","trisha 5"],
    ["pritam 6","raju 7","pallav 8","sagnik 9","trisha 10"],
    ["pritam 11","raju 12","pallav 13","sagnik 14","trisha 15"]
];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<table border="1">
    <tr>
        <th>name</th>
        <th>email</th>
        <th>phone</th>
        <th>password</th>
        <th>Age</th>
    </tr>
    <?php foreach($user as $key=>$value){ ?>
    <tbody>
    <tr>
        <td><?php echo $value[0]?></td>
        <td><?php echo $value[1]?></td>
        <td><?php echo $value[2]?></td>
        <td><?php echo $value[3]?></td>
        <td><?php echo $value[4]?></td>
    </tr>
    </tbody>
    <?php } ?>
</table>
</body>
</html>
