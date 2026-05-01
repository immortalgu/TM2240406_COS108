<?php
include 'conn.php';

if (isset($_POST['submit'])) {
    //input data taken
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    //new data added
    $query = "insert into students (name, email, password)
              values ('$name', '$email', '$password')";

    mysqli_query($conn, $query);
    //code runs and admin panel opens
    header("location: adminpanel.php");
    exit();
}
?>
<!DOCTYPE html>
<html><!--css file connection-->
    <head><link rel="stylesheet" href="style.css"></head>
    <body><!--visualisation of inserting of data in html form-->
<form method="post">
    <!--eamil password name added and submitted-->
    name: <input type="text" name="name"><br>
    email: <input type="email" name="email"><br>
    password: <input type="password" name="password"><br>
    <button type="submit" name="submit">add student info</button>
</form>
</body>
</html>