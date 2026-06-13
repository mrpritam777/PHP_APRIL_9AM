
<?php
$students = [
    [
        "name"=>"Pritam Kundu",
        "age"=>21,
        "phone"=>"1234567890",
        "email"=>"pritam@example.com",
        "salary"=>1000,
        "city"=>"Kolkata",
        "address"=>"123 Main St",
        "pin_code"=>"700001",
        "occupation"=>"Engineer",
        "qualification"=>"B.Tech"
    ],
    [
        "name"=>"Raju Kayal",
        "age"=>22,
        "phone"=>"9876543210",
        "email"=>"raju@example.com",
        "salary"=>2000,
        "city"=>"Delhi",
        "address"=>"ABC Road",
        "pin_code"=>"110001",
        "occupation"=>"Designer",
        "qualification"=>"M.A"
    ],
    [
        "name"=>"Pallav Das",
        "age"=>23,
        "phone"=>"5555555555",
        "email"=>"pallav@example.com",
        "salary"=>3000,
        "city"=>"Mumbai",
        "address"=>"789 Pine Rd",
        "pin_code"=>"400001",
        "occupation"=>"Developer",
        "qualification"=>"M.C.S"
    ],
    [
        "name"=>"Sagnik Roy",
        "age"=>24,
        "phone"=>"4444444444",
        "email"=>"sagnik@example.com",
        "salary"=>4000,
        "city"=>"Chennai",
        "address"=>"321 Elm St",
        "pin_code"=>"600001",
        "occupation"=>"Manager",
        "qualification"=>"MBA"
    ],
    [
        "name"=>"Trisha Sen",
        "age"=>25,
        "phone"=>"3333333333",
        "email"=>"trisha@example.com",
        "salary"=>5000,
        "city"=>"Bangalore",
        "address"=>"456 Oak Ave",
        "pin_code"=>"560001",
        "occupation"=>"Analyst",
        "qualification"=>"M.Com"
    ]
];

foreach($students as $key=>$value){
    echo $key. " :".$value ['name'];
    echo "<br>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Class Work</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" rel="script">
</head>
<body>
    <table class="table table-bordered border-primary">
        <thead>
            <tr>
                <th>Name</th>
                <th>Age</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Salary</th>
                <th>City</th>
                <th>Address</th>
                <th>Pin Code</th>
                <th>Occupation</th>
                <th>Qualification</th>
            </tr>
        </thead>
        <?php
            foreach($students as $key => $value){
        ?>
        <tbody>
            <tr>
                <td><?php echo $value['name']; ?></td>
                <td><?php echo $value['age']; ?></td>
                <td><?php echo $value['phone']; ?></td>
                <td><?php echo $value['email']; ?></td>
                <td><?php echo $value['salary']; ?></td>
                <td><?php echo $value['city']; ?></td>
                <td><?php echo $value['address']; ?></td>
                <td><?php echo $value['pin_code']; ?></td>
                <td><?php echo $value['occupation']; ?></td>
                <td><?php echo $value['qualification']; ?></td>
            </tr>
            <?php
            } 
            ?>
        </tbody>
    </table>
</body>
</html>
