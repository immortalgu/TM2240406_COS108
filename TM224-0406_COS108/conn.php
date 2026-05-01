<?php
//connecting to mysql
$conn = mysqli_connect("localhost","root","root","WebInfo");

if (!$conn){
    die("connection failed:" . mysqli_connect_error());
}
?>