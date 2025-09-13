<?php
include 'config.php';
session_start();

if(isset($_POST['Submit'])){
    $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $pass = $_POST['pass'];
    $cpass = $_POST['cpass'];

    // Name validation (letters & space, 3+ chars)
    if(!preg_match("/^[A-Za-z\s]{3,}$/", $name)){
        $message[] = "Name must be at least 3 letters and contain only letters & spaces.";
    }
    // Email format validation
    elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        $message[] = "Invalid email format!";
    }
    // Email domain validation (example: gmail.com, yahoo.com)
    elseif(!preg_match("/@(gmail\.com|yahoo\.com)$/", $email)){
        $message[] = "Email domain must be gmail.com or yahoo.com";
    }
    // Password validation (min 2 chars)
    elseif(strlen($pass) < 2){
        $message[] = "Password must be at least 2 characters long!";
    }
    elseif($pass !== $cpass){
        $message[] = "Passwords do not match!";
    }
    else{
        // Duplicate email check
        $select = $conn->prepare("SELECT * FROM `user` WHERE Email=?");
        $select->execute([$email]);
        if($select->rowCount() > 0){
            $message[] = "User email already exists!";
        } else {
            // Insert into DB (without ProfilePic)
            $insert = $conn->prepare("INSERT INTO `user` (Name, Email, Password) VALUES (?, ?, ?)");
            $insert->execute([$name, $email, md5($pass)]);

            $message[] = "Account created successfully";
            $_SESSION['user_id'] = $conn->lastInsertId();
            header('location:Log_In.php');
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sign Up</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
<link rel="stylesheet" href="CSS/Component.css">
</head>
<body>

<?php 
if(isset($message)){
   foreach($message as $message){
      echo '<div class="message">
         <span>'.$message.'</span>
         <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
      </div>';
   }
}
?>

<!-- Signup Form -->
<section class="form-container">
    <form action="" method="POST">
        <h3>Create New Account</h3>
        <input type="text" name="name" class="box" placeholder="Enter your name" required>
        <input type="email" name="email" class="box" placeholder="Enter your email" required>
        <input type="password" name="pass" class="box" placeholder="Enter your password" required>
        <input type="password" name="cpass" class="box" placeholder="Confirm your password" required>      
        <input type="submit" value="Create Account" class="btn" name="Submit">
        <p>Already have an account? <a href="Log_In.php">Log In</a></p>
    </form>
</section>

<!-- External JS -->
<script src="JS/script.js"></script>

</body>
</html>
