<?php
@include ('conn.php');

$id = '';
$data = '';

if(isset($_GET["id"])){
    $id = $_GET["id"];
    $res = mysqli_query($conn , "SELECT * FROM doctor WHERE doctor_Id = $id");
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
  <h2> <?php echo $id ? "Edit" : "Add Doctor"; ?> </h2>

<div class="form-container">

    <form action="submit.php" method="post">
    <input type="hidden" name="id" value="<?php echo $id; ?>">

        <input type="text" name="name" placeholder="Doctor Name" required value= "<?php echo $data['name'] ??  "";  ?>">

        <input type="text" name="specialization" placeholder="Specialization" required value= " <?php echo $data['specialization'] ??  ""; ?>">

        <input type="text" name="phone" placeholder="Phone Number"  value= " <?php echo $data['phone'] ??  "" ; ?>">

        <input type="email" name="email" placeholder="Email"value= " <?php echo $data['email'] ?? "";  ?>" >

<select name="gender">
    <option value="">Select Gender</option>

    <option value="M" <?php if(($data['gender'] ?? '') == "M") echo 'selected'; ?>>
        Male
    </option>

    <option value="F" <?php if(($data['gender'] ?? '') == "F") echo 'selected'; ?>>
        Female
    </option>
</select>

        <input type="number" name="experience" placeholder="Experience (years)" value="<?php echo $data['experience'] ?? "";?>">

        <input type="text" name="qualification" placeholder="Qualification" value="<?php echo $data['qualification'] ?? "" ;?>">

        <input type="text" name="department" placeholder="Department" value= " <?php echo $data['department'] ??  ""; ?>">

        <input type="number" step="0.01" name="consultation_fee" placeholder="Consultation Fee" value="<?php echo $data['consultation_fee'] ?? ""; ?>">
                                                                                                      
        <input type="date" name="joining_date" value= "<?php echo $data['joining_date'] ?? ""; ?>">

        <select name="status">
            <option value="" placeholder="Select Status"></option>
            <option value="1" if(($data['status' ?? ''] ==  '1' echo 'selected' ))>Active</option>
            <option value="0" if(($data['status' ?? ''] ==  '0' echo 'selected'))>Inactive</option>
        </select>

        <button type="submit" name="submit">Submit</button>

    </form>
</div>

    
</body>
</html>
