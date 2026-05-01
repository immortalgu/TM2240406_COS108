<?php
//logut php command
session_start();
session_destroy();

header("location: login.php");
exit();
?>