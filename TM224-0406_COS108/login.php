<?php
session_start();
//connection to conn.php
include "conn.php";
//here sysetm takes input data to login
if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];
    //check if input data  matches data inside the mysql
    $query ="select * from students where email='$email' and password='$password'";
    $result= mysqli_query($conn,$query);
    //if user data the same, user will have access to mainpage
    if(mysqli_num_rows($result)>0){
        $student=mysqli_fetch_assoc($result);
        $_SESSION['student_id'] = $student['id'];

        header("Location: mainpage.php");
        exit();
        //if some of the data incorrect, then error will be displayed
    }else {
        echo "Password and/or Email Incorrect";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <!--design css file linked-->
    <link rel="stylesheet" href="styleoflogreg.css">
</head>

<body>

<div class="styleoflogreg-container">

    <h2>Login Page</h2>

    <form method="POST">
        <!--email input code-->
        email:<br>
        <input type="email" name="email" id="email"><br><br>
        <!--code for password input-->
        password: <br>
        <input type="password" name="password" id="password"><br><br>
        <!-- submit script to submit-->
        <button type="submit" name="login">Login</button>

    </form>

    <br>
<!--this links to go to register or admin login -->
    <a href="register.php">If you do not have an account</a><br>
    <a href="adminlogin.php">Admin Login</a>

</div>

<script language="JavaScript">
    //checking system before submit
function validateLogin() {
    let email = document.getElementById("email").value;
    let password = document.getElementById("password").value;
    //if email or pasword is empty
    if (email === "" || password === "") {
        alert("Please fill all fields");
        return false;
    }
    //check if there is no @ in email
    if (!email.includes("@")) {
        alert("Invalid email format");
        return false;
    }

    return true;
}
</script>

</body>
</html>