<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action=" " method="post">
        <input type="text" name="name" placeholder="Enter your name"><br> <br>
        <input type="email" name="email" placeholder="Enter your email"><br> <br>
        <input type="password" name="password" placeholder="Enter password"><br> <br>
        <input type="password" name="confirm_password" placeholder="Confirm password"><br> <br>
        <input type="text" name="number" placeholder="Enter your number"><br> <br>
        <input type="number" name="age" placeholder="Enter your age"><br> <br>
        <input type="file" name="file"><br> <br>
        <button type="submit">Submit</button>
    </form>
</body>
</html>

<?php


$email = $_POST['email'];

if(filter_var($email, FILTER_VALIDATE_EMAIL)){
    echo "Valid Email";
}else{
    echo "Invalid Email";
}


$password = $_POST['password'];

if(strlen($password) < 6){
    echo "Password must be minimum 6 characters";
}else{
    echo "Valid Password";
}


$password = $_POST['password'];
$confirm = $_POST['confirm_password'];

if($password == $confirm){
    echo "Password Match";
}else{
    echo "Password Not Match";
}



$phone = $_POST['phone'];

if(preg_match('/^[0-9]{10}$/', $phone)){
    echo "Valid Phone Number";
}else{
    echo "Invalid Phone Number";
}



$name = $_POST['name'];

if(preg_match('/^[a-zA-Z ]+$/', $name)){
    echo "Valid Name";
}else{
    echo "Only letters allowed";
}
?>
<?php

$name = "Raju";
$email = "raju@gmail.com";
$password = "123456";
$phone = "9876543210";

if(empty($name)){
    echo "Name required";
}
elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
    echo "Invalid Email";
}
elseif(strlen($password) < 6){
    echo "Password too short";
}
elseif(!preg_match('/^[0-9]{10}$/', $phone)){
    echo "Invalid Phone Number";
}
else{
    echo "Registration Successful";
}

?>