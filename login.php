<?php

@include("conn.php");

 session_start();
if(isset($_POST['login'])){
$username = $_POST['username'];
$password =$_POST['password'];


   
   $res = mysqli_query($conn, "SELECT * FROM doctor WHERE username='$username' AND password='$password'");
   if(mysqli_num_rows($res)){
    $_SESSION['login'] = true ; 
    header("location:show.php");
    exit();
   }
  


else{
     echo("invalid username and password");
}

}

?>

<form method="POST" action="">
    <input type="text" name="username" placeholder="Enter Username" required>
    <input type="password" name="password" placeholder="Enter Password" required>
    <button type="submit" name="login">Login</button>
</form>
