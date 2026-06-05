<?php
@include ('conn.php');

$id=$_GET["id"];

mysqli_query($conn,"DELETE FROM `doctor` WHERE doctor_id = $id");

header("location:show.php");

?>