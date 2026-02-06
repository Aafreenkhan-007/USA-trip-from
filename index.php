<?php
$insert= false;
// set connection variable

if(isset($_POST['name'])){
    $submit="true";
    $server = "localhost";
    $username = "root";
    $password = "";

// create a database connection
$con = mysqli_connect($server, $username, $password);

// check for connection success
if(!$con){
    die("Connection to this database failed due to" . mysqli_connect_error());
}
echo "success connecting to the db";

// collect post variable
    $name   = $_POST['name'];
    $age    = $_POST['age'];
    $gender = $_POST['gender'];
    $email  = $_POST['email'];
    $phone  = $_POST['phone'];
    $desc   = $_POST['desc'];

   

$sql = "INSERT INTO `usa`.'usa'(`name`, `age`, `gender`, `email`, `phone`, `desc`) VALUES ('$name','$age',
    '$gender', '$email', '$phone', '$desc')";

echo $sql;
// execute the query
   if($con->query($sql) == true){
    // echo "Successfully inserted";

    // flag for successful insertion
     $insert="true";
   }
   else{
    echo "ERROR: $sql <br> $con->error";
    // $not_insert = true;
       }

    //    close the database connection
    $con->close();
}

//     ?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to travel Form</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <img class="bg" src="usa.jpg" alt="usa trip">
    <div class="container">
        <h1>Welcome to USA Trip form</h1>
        <p>Enter your details and submit this form to confirm your participation in the trip</p>
        <!-- <p class="submitMsg">Thanks for submitting your form. we are happy to see you joining for the U.S trip</p> -->
        <form action="index.php" method="post">
            <input type="text" name="name" id="name" placeholder="Enter your name">
            <input type="text" name="age" id="age" placeholder="Enter your age">
            <input type="text" name="gender" id="gender" placeholder="Enter your gender">
            <input type="email" name="email" id="email" placeholder="Enter your @gmail.com">
            <input type="tel" name="phone" id="phone" placeholder="Enter your Phone number">
            <textarea name="desc" id="desc" cols="30" rows="10"
                placeholder="Enter any other information here"></textarea>
            <button class="btn">submit</button>
            <!-- <button class="btn">Reset</button> -->


        </form>
    </div>

    <script src="index.js"></script>
   
    <!-- INSERT INTO `usa` (`sno`, `name`, `age`, `gender`, `email`, `phone`, `other`) VALUES ('1', 'Aafreen', '23',
    'female', 'this@this.com', '9999999999', 'hello this is my First U.S.A trip iam so happy'); -->
</body>

</html>


