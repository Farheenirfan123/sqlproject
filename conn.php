<?php

$username = "root";
$password = "";
$host = "localhost";
$dbname = "hospital";

$conn = mysqli_connect($host, $username, $password, $dbname);

if($conn-> connect_error){
    die("Connection failed:". $conn-> connect_error);
}

?>