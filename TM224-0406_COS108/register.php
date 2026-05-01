<?php
include "conn.php";
//takes teh data from input
if(isset($_POST['register'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    //new information about student name,email,passwrod will be stored
    $query="insert into students (name,email,password) values ('$name','$email','$password')";
    //if everything done correct, user enters to login.php
    if(mysqli_query($conn,$query)){
        header("Location: login.php");
        exit();
    }else{
        echo "error occured";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <!--style linked-->
    <link rel="stylesheet" href="styleoflogreg.css">
</head>

<body>

<div class="styleoflogreg-container">

    <h2>Register</h2>
    <!--visual form creation-->
    <form method="post" onsubmit="return validateRegister()">
        <!--input for name,email,password and their submit button designed-->
        name:<br>
        <input type="text" name="name" id="name"><br><br>

        email:<br>
        <input type="email" name="email" id="email"><br><br>

        password:<br>
        <input type="password" name="password" id="password"><br><br>

        <button type="submit" name="register">Register</button>

    </form>

    <br>
    <!--go to loginpage-->
    <a href="login.php">If you have an account</a>

</div>

<script language="JavaScript">
function validateRegister() {
    let name = document.getElementById("name").value;
    let email = document.getElementById("email").value;
    let password = document.getElementById("password").value;
    //name length checked here
    if (name.length < 3) {
        alert("Name too short");
        return false;
    }
    //if email has @ or not
    if (!email.includes("@")) {
        alert("Invalid email");
        return false;
    }
    //password lenght checked too
    if (password.length < 4) {
        alert("Password too weak");
        return false;
    }

    return true;
}
</script>

</body>
</html>