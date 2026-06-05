<?php

@include 'conn.php';


if (isset($_POST['submit'])){
    $name = $_POST['name'];
    $specialization = $_POST['specialization'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $gender = $_POST['gender'];
    $experience = $_POST['experience'];
    $qualification = $_POST['qualification'];
    $department = $_POST['department'];
    $consultation_fee = $_POST['consultation_fee'];
    $joining_date = $_POST['joining_date'];
    $status = $_POST['status'];

    // insert data into database
    $sql = "INSERT INTO `doctor`(`name`, `specialization`, `phone`, `email`, `gender`, `experience`, `qualification`, `department`, `consultation_fee`, `joining_date`, `status`) VALUES ('$name','$specialization','$phone','$email','$gender','$experience','$qualification','$department','$consultation_fee','$joining_date','$status')";

    // execute the query
    if (mysqli_query($conn, $sql)) {
        echo "New record created successfully";
    } else {
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }
}



?>