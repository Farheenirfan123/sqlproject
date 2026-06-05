<?php

@include 'conn.php';


if (isset($_POST['submit'])){
    $doctor_Id = $_POST['doctor_Id'];
    $name = $_POST['name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $phone = $_POST['phone'];
    $disease = $_POST['disease'];
    $admission_date = $_POST['admission_date'];
    $status = $_POST['status'];
    $blood_group = $_POST['blood_group'];
    $emergency_contact = $_POST['emergency_contact'];
    $discharge_date = $_POST['discharge_date'];
    $room_number = $_POST['room_number'];

    // insert data into database
    $sql = "INSERT INTO `patient`(`doctor_Id`, `name`, `age`, `gender`, `phone`, `disease`, `admission_date`, `status`, `blood_group`, `emergency_contact`, `discharge_date`, `room_number`) VALUES ('$doctor_Id','$name','$age','$gender','$phone','$disease','$admission_date','$status','$blood_group','$emergency_contact','$discharge_date','$room_number')";

     // doctor ka name fetch karo
    $doctor_query = mysqli_query($conn,
    "SELECT name FROM doctor WHERE doctor_Id = '$doctor_Id'");

    $doctor_data = mysqli_fetch_assoc($doctor_query);

    $doctor_name = $doctor_data['name'];

    // execute the query
    if (mysqli_query($conn, $sql)) {
         echo "Patient <b>$name</b> is assigned to Dr. <b>$doctor_name</b>";
        
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
}



?>