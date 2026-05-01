<?php
session_start();
include "conn.php";

if (!isset($_SESSION['student_id'])) {
    header("location: login.php");
    exit();
}

$id = $_SESSION['student_id'];
//takes all students information from mysql
$studentquery = "select * from students where id='$id'";
$stdresult = mysqli_query($conn, $studentquery);
$student = mysqli_fetch_assoc($stdresult);
//get marks information based on id
$marks_query = "select * from marks where student_id='$id'";
$resultMarks = mysqli_query($conn, $marks_query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>student page</title>
    <!--css design file linked-->
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <!--name and email of the student wo loggedin displayed-->
    <h2>student information</h2>
    <p>name: <?= $student['name'] ?></p>
    <p>email: <?= $student['email'] ?></p>

    <h3>marks</h3>
<!--table to marks of the student -->
    <table border="1">
        <tr>
            <th>subject</th>
            <th>marks</th>
        </tr>
        <!--checks wether marks of the student exist or no-->
        <?php if (mysqli_num_rows($resultMarks) > 0) { ?>
        <!--shows marks data one by one by using looping concept-->
            <?php while($row = mysqli_fetch_assoc($resultMarks)) { ?>
                <tr>
                    <td><?= $row['subject'] ?></td>
                    <td><?= $row['marks'] ?></td>
                </tr>
            <?php } ?>
            <!--if ther is no marks yet-->
        <?php } else { ?>
            <tr>
                <td colspan="2">no marks yet</td>
            </tr>
        <?php } ?>

    </table>

</div>
<!-- to go out or to go to profile-->
<a href="profile.php">My Profile</a>
<a href="logout.php">Log Out</a>
</body>
</html>