<?php
include "conn.php";
//chooses by id
$id = $_GET['id'];
//deletes the student and marks information of that id
mysqli_query($conn, "delete from marks where student_id='$id'");
mysqli_query($conn, "delete from students where id='$id'");
//goes to adminpanel
header("location: adminpanel.php");
exit();


?>