
<?php
include 'config.php';
session_start();

$admin_id= $_SESSION['admin_id'];
if(!isset($admin_id)){
     header('location:Log_In.php');
};

if(isset($_POST['Update_profile'])){
    $name = $_POST['name'];
    $name = filter_var($name, FILTER_SANITIZE_STRING);
    $email = $_POST['email'];
    $email = filter_var($email, FILTER_SANITIZE_STRING);

    $update_profile = $conn->prepare("UPDATE `user` SET Name = ?, Email = ? WHERE Id = ?");
    $update_profile->execute([$name, $email, $admin_id]);

    $old_pass = $_POST['old_pass'];

$update_pass = md5(filter_var($_POST['update_pass'], FILTER_SANITIZE_STRING));

$new_pass = md5(filter_var($_POST['new_pass'], FILTER_SANITIZE_STRING));

$confirm_pass = md5(filter_var($_POST['confirm_pass'], FILTER_SANITIZE_STRING));
    if(!empty($update_pass) AND !empty($new_pass) AND !empty($confirm_pass)){
      if($update_pass != $old_pass){
         $message[] = 'old password not matched!';
        }elseif($new_pass != $confirm_pass){
         $message[] = 'confirm password not matched!';
      }else{
         $update_pass_query = $conn->prepare("UPDATE `user` SET Password = ? WHERE Id = ?");
         $update_pass_query->execute([$confirm_pass, $admin_id]);
         $message[] = 'password updated successfully!';
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Profile Update</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    
    
    <link rel="stylesheet" href="CSS/Component.css">


</head>  
<body>
<?php include 'admin_header.php'; ?>

<section class="update-profile">
    <h1 class="title">Update Profile</h1>
    <form action="" method="POST" enctype="multipart/form-data">
      
      <div class="flex">
         <div class="inputBox">
            <span>Username :</span>
            <input type="text" name="name" value="<?= $fetch_profile['Name']; ?>" placeholder="Update username" required class="box">
            <span>Email :</span>
            <input type="email" name="email" value="<?= $fetch_profile['Email']; ?>" placeholder="Update email" required class="box">
            
            
         </div>
         
         <div class="inputBox">
            <input type="hidden" name="old_pass" value="<?= $fetch_profile['Password']; ?>">
            <span>Old password :</span>
            <input type="password" name="update_pass" placeholder="enter previous password" class="box">
            <span>New password :</span>
            <input type="password" name="new_pass" placeholder="enter new password" class="box">
            <span>Confirm password :</span>
            <input type="password" name="confirm_pass" placeholder="confirm new password" class="box">
         </div>
     </div>
     <div class="flex-btn">
         <input type="submit" class="btn" value="Update profile" name="Update_profile">
         <a href="Admin_home.php" class="option-btn">Go back</a>
      </div>

</section>

<script src="script.js"></script>
</body>
</html>