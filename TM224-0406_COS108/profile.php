<?php
session_start();
include "conn.php";

// checking the login
if (!isset($_SESSION['student_id'])) {
    header("location: login.php");
    exit();
}

$id = $_SESSION['student_id'];

// code gets the existing profile
$result = mysqli_query($conn, "select * from profile where student_id='$id'");
$profile = mysqli_fetch_assoc($result);

if(isset($_POST['save'])){

    $phone = $_POST['phone'];
    $address = $_POST['address'];

    if($profile){
        // if profile exists, it updates
        mysqli_query($conn, "
            update profile 
            set phone='$phone', address='$address' 
            where student_id='$id'
        ");
    } else {
        mysqli_query($conn, "
            insert into profile (student_id, phone, address) 
            values ('$id', '$phone', '$address')
        ");
    }

    header("location: profile.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <!-- in this file additional info about student can be added and read-->
    <title>My Profile</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h2>My Profile</h2>

<form method="POST">
    <!--here is input for phone number -->
    Phone:<br>
    <input type="text" name="phone" value="<?php echo $profile['phone'] ?? '' ?>"><br><br>
    <!-- here it is for address-->
    Address:<br>
    <input type="text" name="address" value="<?php echo $profile['address'] ?? '' ?>"><br><br>
    <!-- submit command is used here-->
    <button type="submit" name="save">Save</button>

</form>

<hr>

<h3>Saved Information</h3>
<!--here is submitted information can be seen-->
<p>
Phone: 
<?php 
if($profile && $profile['phone']){
    echo $profile['phone'];
} else {
    echo "not set";
}
?>
</p>

<p>
Address: 
<?php 
if($profile && $profile['address']){
    echo $profile['address'];
} else {
    echo "not set";
}
?>
</p>

<br>
<!--back to mainpage-->
<a href="mainpage.php">Back</a>

</div>

</body>
</html>