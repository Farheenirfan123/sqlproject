<?php

@include ('conn.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Doctor List</title>
 <style>
*{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body{
    background: #f4f6fb;
    padding: 25px 12px;
    color: #222;
}

.wrapper{
    max-width: 1000px;
    margin: auto;
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 8px;
    overflow: hidden;
}

.topbar{
    background: #4f46e5;
    color: #fff;
    padding: 16px 18px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

h2{
    font-size: 24px;
    font-weight: bold;
}

.add-btn{
    text-decoration: none;
    background: #fff;
    color: #4f46e5;
    padding: 8px 12px;
    border-radius: 6px;
    font-size: 14px;
    font-weight: bold;
}

.add-btn:hover{
    background: #ecebff;
}

.table-wrap{
    padding: 14px;
    overflow-x: auto;
}

table{
    width: 100%;
    border-collapse: collapse;
    min-width: 650px;
    border: 1px solid #ddd;
}

table th{
    background: #f3f4f6;
    color: #333;
    text-align: left;
    padding: 10px;
    border-bottom: 1px solid #ddd;
    font-size: 14px;
}

table td{
    padding: 10px;
    border-bottom: 1px solid #eee;
    font-size: 14px;
}

table tr:hover{
    background: #fafafa;
}

.action-links a{
    text-decoration: none;
    font-size: 13px;
    font-weight: bold;
    padding: 5px 8px;
    border-radius: 5px;
}

.action-links a:first-child{
    background: #e0e7ff;
    color: #3730a3;
}

.action-links a:last-child{
    background: #fee2e2;
    color: #b91c1c;
}

@media (max-width: 700px){
    .topbar{
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;
    }
}
</style>
</head>
<body>
  <div class="wrapper">
    <div class="topbar">
      <h2>Doctor Add</h2>
      <a href="form.php" class="add-btn">Add Doctor</a>
    </div>

    <div class="table-wrap">
      <table border="1" cellpadding="10">
        <tr>
          <th>ID</th>
          <th>Name</th>
          <th>Specialization</th>
          <th>Action</th>
        </tr>

        <?php
        $res = mysqli_query($conn, "SELECT * FROM doctor");

        while($row = mysqli_fetch_assoc($res)){

        ?>
        <tr>
          <td><?php echo $row["doctor_Id"]; ?></td>
          <td><?php echo $row["name"]; ?></td>
          <td><?php echo $row["specialization"]; ?></td>
          <td class="action-links"><a href="form.php?id=<?php echo $row["doctor_Id"]; ?>">Edit</a> ||
          <a href="delete.php?id=<?php echo $row["doctor_Id"]; ?>">Delete</a>
          </td>
        </tr>
        <?php

        }
        ?>
      </table>
    </div>
  </div>
</body>
</html>