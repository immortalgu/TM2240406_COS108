<?php
//admin login starts by the help of the session start
session_start();
//here we are mentioning conn.php to use it. so we can connect to mysql
include 'conn.php';

if (isset($_POST['login'])) {

    $name = $_POST['name'];
    $password = $_POST['password'];
    //here we are checking wether admin exist in our database or not
    $query = "select * from admin where name='$name' and password='$password'";
    $result = mysqli_query($conn, $query);
    //if admin information is the same as in mysql then login will work
    if (mysqli_num_rows($result) > 0) {

        $admin = mysqli_fetch_assoc($result);

        $_SESSION['admin_id'] = $admin['id'];
        //so after login done we put location as adminpanel so user can enter to admin panel
        header("location: adminpanel.php");
        exit();
        //if login is incorrect it shows invalid login
    } else {
        echo "invalid login";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <!-- so here, css design for logins and registers are linked -->
    <link rel="stylesheet" href="styleoflogreg.css">
</head>

<body>

<div class="styleoflogreg-container">

    <h2>Admin Login</h2>

    <form method="POST">
        <!-- here user enters admin name -->
        name:<br>
        <input type="text" name="name" id="name"><br><br>
        <!-- here the password -->
        password:<br>
        <input type="password" name="password" id="password"><br><br>
        <!-- submit command implemented here -->
        <button type="submit" name="login">Login</button>

    </form>

    <br>
    <!-- link to go back to user login -->
    <a href="login.php">Back to user login</a>

</div>

</body>
</html>