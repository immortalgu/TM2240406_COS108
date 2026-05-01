<?php
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("location: adminlogin.php");
    exit();
}

include 'conn.php';

$search = "";

if (isset($_GET['search'])) {
    $search = $_GET['search'];
    $query = "select * from students
              where name like '%$search%' 
              or email like '%$search%'";
} else {
    $query = "select * from students";
}

$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>admin panel</title>
    <!-- here we are linking style.css to this php file so it will have some design -->
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h2>student management system</h2>
    <!-- here is two links onwe for adding student info one for logout-->
    <a href="stdadd.php">add student info</a> |
    <a href="logout.php">logout</a>

    <!--this is to make possible searching student info-->
    <form method="get">
        <input type="text" name="search" id="search"
               placeholder="search student"
               value="<?= $search ?>"
               onkeyup="searchTable()">

        <button type="submit">search</button>
    </form>
    <!-- here we are creating table to see student info-->
    <table border="1" id="studentTable">
        <tr>
            <th>id</th>
            <th>name</th>
            <th>email</th>
            <th>action</th>
        </tr>
        <!-- here we are using php commands to connect with mysql and take informations and put them to table-->
        <?php while($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td><?= $row['email'] ?></td>
            <td>
                <!-- here we arelinking stdedit to this file so we can edit studentinformation-->
                <a href="stdedit.php?id=<?= $row['id'] ?>">edit</a>

                <!-- stddelete.php delets selected data if button is pressed-->
                <a href="stddelete.php?id=<?= $row['id'] ?>"
                <?php //here we are confirming if user really want to delete data or not ?>
                   onclick="return confirm('Are you sure you want to delete this student?')">
                   delete
                </a>
                <!--here we are putting link to managemarks-->
                <a href="stdmarks.php?id=<?= $row['id'] ?>">manage marks</a>
            </td>
        </tr>
        <?php } ?>

    </table>

</div>

<script language="JavaScript">

function searchTable() {
    let input = document.getElementById("search").value.toLowerCase();
    let rows = document.querySelectorAll("#studentTable tr");

    for (let i = 1; i < rows.length; i++) {
        let text = rows[i].innerText.toLowerCase();

        if (text.includes(input)) {
            rows[i].style.display = "";
        } else {
            rows[i].style.display = "none";
        }
    }
}

</script>

</body>
</html>