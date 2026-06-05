<?php
@include ('conn.php');

$id=$_GET["id"];

mysqli_query($conn,"DELETE FROM `patient` WHERE patient_id = $id");

header("location:patientrecord.php");

?>