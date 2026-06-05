<?php
@include ('conn.php');

$id = '';
$data = '';

if(isset($_GET["id"])){
    $id = $_GET["id"];
    $res = mysqli_query($conn , "SELECT * FROM patient WHERE patient_id = $id");
    $data = mysqli_fetch_assoc($res);
}



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>form</title>
    <style>
    *{
        margin:0;
        padding:0;
        box-sizing:border-box;
        font-family: Arial, sans-serif;
    }

    body{
        background:#f4f6f9;
        padding:30px 12px;
    }

    h2{
        text-align:center;
        margin-bottom:15px;
        color:#222;
        font-size:28px;
    }

    .form-container{
        width:100%;
        max-width:520px;
        margin:0 auto;
        background:#fff;
        border:1px solid #ddd;
        border-radius:10px;
        padding:20px;
        box-shadow:0 4px 12px rgba(0,0,0,0.08);
    }

    form{
        display:flex;
        flex-direction:column;
        gap:12px;
    }

    input, select{
        width:100%;
        padding:11px 12px;
        border:1px solid #ccc;
        border-radius:7px;
        font-size:14px;
        outline:none;
        background:#fff;
    }

    input:focus, select:focus{
        border-color:#2d89ef;
        box-shadow:0 0 0 2px rgba(45,137,239,0.15);
    }

    button{
        width:100%;
        padding:12px;
        border:none;
        border-radius:7px;
        background:#28a745;
        color:#fff;
        font-size:15px;
        font-weight:600;
        cursor:pointer;
        margin-top:4px;
    }

    button:hover{
        background:#218838;
    }

    @media (max-width:600px){
        h2{
            font-size:23px;
        }
        .form-container{
            padding:15px;
        }
    }
</style>
</head>
<body>
  <h2> <?php echo $id ? "Edit" : "Add Patient"; ?> </h2>

<div class="form-container">

    <form action="patientsubmit.php" method="post">
    <input type="hidden" name="id" value="<?php echo $id; ?>">

        <input type="text" name="name" placeholder="Patient Name" required value= "<?php echo $data['name'] ??  "";  ?>">

        <input type="text" name="disease" placeholder="Disease" required value= " <?php echo $data['disease'] ??  ""; ?>">

        <input type="text" name="phone" placeholder="Phone Number"  value= " <?php echo $data['phone'] ??  "" ; ?>">

        <input type="number" name="age" placeholder="Age" value="<?php echo $data['age'] ?? ''; ?>">

<select name="gender">
    <option value="">Select Gender</option>

    <option value="M" <?php if(($data['gender'] ?? '') == "M") echo 'selected'; ?>>
        Male
    </option>

    <option value="F" <?php if(($data['gender'] ?? '') == "F") echo 'selected'; ?>>
        Female
    </option>
</select>

        <input type="date" name="admission_date" placeholder="Admission Date" value="<?php echo $data['admission_date'] ?? "";?>">

        <input type="text" name="blood_group" placeholder="Blood Group" value="<?php echo $data['blood_group'] ?? "" ;?>">

        <input type="text" name="emergency_contact" placeholder="Emergency Contact" value= " <?php echo $data['emergency_contact'] ??  ""; ?>">

        <input type="date" name="discharge_date" placeholder="Discharge Date" value="<?php echo $data['discharge_date'] ?? ""; ?>">
                                                                                                      
        <input type="number" name="room_number" placeholder="Room Number" value= "<?php echo $data['room_number'] ?? ""; ?>">

        <select name="status">
            <option value="" placeholder="Select Status"></option>
            <option value="1" <?php if(($data['status'] ?? '') == "1") echo 'selected'; ?>>Active</option>
            <option value="0" <?php if(($data['status'] ?? '') == "0") echo 'selected'; ?>>Inactive</option>
        </select>

        <button type="submit" name="submit">Submit</button>

    </form>
</div>

    
</body>
</html>
