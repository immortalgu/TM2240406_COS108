<?php
include 'conn.php';
//gets student details by id
$student_id = $_GET['id'];
$student = mysqli_fetch_assoc(
    mysqli_query($conn, "select * from students where id='$student_id'")
);

if (isset($_GET['delete'])) {
    //gets marksid to detele, and selects by id to delete
    $mark_id = $_GET['delete'];
    mysqli_query($conn, "delete from marks where id='$mark_id'");
    //after deleting enters the page again to reload
    header("Location: stdmarks.php?id=$student_id");
    exit();
}

if (isset($_POST['add'])) {
    //subject and marks in input field equals to $subject and $marks
    $subject = $_POST['subject'];
    $marks = $_POST['marks'];
    //marks and subject will be added
    $query = "insert into marks (student_id, subject, marks)
              values ('$student_id', '$subject', '$marks')";

    mysqli_query($conn, $query);
    //once again enters to the page to reload
    header("Location: stdmarks.php?id=$student_id");
    exit();
}

//gets all marks information by id
$result = mysqli_query($conn, "select * from marks where student_id='$student_id'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Marks</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Managing Marks for: <?= $student['name'] ?></h2>

<!--to add data to marks-->
<form method="POST">
    Subject: <input type="text" name="subject" required><br>
    Marks: <input type="number" name="marks" required><br>
    <button type="submit" name="add">Add Marks</button>
</form>

<hr>
<!--shows marks data-->
<table border="1">
    <tr>
        <th>Subject</th>
        <th>Marks</th>
        <th>Action</th>
    </tr>

    <?php while($row = mysqli_fetch_assoc($result)) { ?>
    <!--delets marks data by studentid-->
    <tr>
        <td><?= $row['subject'] ?></td>
        <td><?= $row['marks'] ?></td>
        <td>
            <a href="?id=<?= $student_id ?>&delete=<?= $row['id'] ?>">Delete</a>
        </td>
    </tr>
    <?php } ?>
</table>

<br>
<!-- this one used to go back to adminpanel-->
<a href="adminpanel.php">Back to Admin Panel</a>

</body>
</html>