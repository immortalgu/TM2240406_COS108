<?php
include 'conn.php';
//selects by id
$id = $_GET['id'];
$result = mysqli_query($conn, "select * from students where id=$id");
$row = mysqli_fetch_assoc($result);

if (isset($_POST['update'])) {
    //input name and email equals to variable of mysql
    $name = $_POST['name'];
    $email = $_POST['email'];
    //name,email update happens
    $query = "update students 
              set name='$name', email='$email'
              where id=$id";

    mysqli_query($conn, $query);
    //goes back to adminpanel
    header("location: adminpanel.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
    <head><link rel="stylesheet" href="style.css"></head>
    <body>
        <!--visualisation with html form-->
<form method="post">
    <!--name and email put and updated-->
    name: <input type="text" name="name" value="<?= $row['name'] ?>"><br>
    email: <input type="email" name="email" value="<?= $row['email'] ?>"><br>
    <button type="submit" name="update">update</button>
</form>
</body>
</html>