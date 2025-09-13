<?php
include 'config.php';

session_start();



if(isset($_POST['Submit'])){

   $email = $_POST['email'];
   $email = filter_var($email, FILTER_SANITIZE_STRING);
   $pass = $_POST['pass'];
   $pass = md5(filter_var($_POST['pass'], FILTER_SANITIZE_STRING));

   $select = $conn->prepare("SELECT * FROM `user` WHERE Email=? AND Password = ? AND Status = 'Active'");
   $select->execute([$email, $pass]);
   $row = $select->fetch(PDO::FETCH_ASSOC);
   if($select->rowCount() > 0){


    if($row['User_Type'] == 'Admin'){
        $_SESSION['admin_id'] = $row['Id']; 
        header('location:admin_home.php');
        exit;
    }
    elseif ($row['User_Type'] == 'User') {
        $_SESSION['user_id'] = $row['Id'];
        header('location:home.php');
        exit;
    }
    else {
        $message[] = 'no user found!';
    }
} else {
    
    $message[] = "Incorrect email/password or your account is inactive!";
}
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css">

    <link rel="stylesheet" href="CSS/Component.css">

                     
</head>  
<body>
   <?php

if(isset($message)){
   foreach($message as $message){
      echo '
      <div class="message">
         <span>'.$message.'</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>
      ';
   }
}

?>
    <section class="form-container">
        <form action=""  method="POST">
        <h3>Log In</h3>
        
        <input type="email" name="email" class="box" placeholder="Enter your email" required>
        <input type="password" name="pass" class="box" placeholder="Enter your password" required>
        
        <input type="Submit" value="Log In" class="btn" name="Submit">
        
        <p>Don't have an account? <a href="Sign_Up.php">Sign Up</a><p>
        <p> <a href="forgot_password.php">Forgot Password ?</a><p>
    </section>


</body>
</html>  