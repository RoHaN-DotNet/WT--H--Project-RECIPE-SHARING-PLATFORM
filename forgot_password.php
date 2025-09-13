<?php
include 'config.php';
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

function sendMail($email,$reset_token)
{
    require ('PHPMailer/Exception.php');
    require ('PHPMailer/PHPMailer.php');
    require ('PHPMailer/SMTP.php');
    
    $mail= new PHPMailer(true);

    try {
    //Server settings
                       
    $mail->isSMTP();                                          
    $mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
    $mail->Username   = 'recipedotco@gmail.com';                     //SMTP username
    $mail->Password   = 'henf rspy hmis ueod';                               //SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;            //Enable implicit TLS encryption
    $mail->Port       = 587;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

    //Recipients
    $mail->setFrom('recipedotco@gmail.com', 'Recipe DotCo');
    $mail->addAddress($email);     //Add a recipient
    
    

    
    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = 'Password Reset Link';
    $mail->Body    = "Reset password link!<br>
                     'click the link bellow to change your password'<br>
                        <a href='http://localhost/WEB_TECH_Project/send_code.php?email=$email&reset_token=$reset_token'>Reset Password</a>";
    

    $mail->send();
    return true;
    } catch (Exception $e) {
    return false;
    }

}




    if(isset($_POST['Submit'])){

    $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);

    if(!$email){
        $message[] = '❌ Invalid email address';
    } else {
        $select = $conn->prepare("SELECT * FROM `user` WHERE Email=?");
        $select->execute([$email]);
        $row = $select->fetch(PDO::FETCH_ASSOC);

        if($row) { 
            $reset_token = bin2hex(random_bytes(16));
            date_default_timezone_set('Asia/Dhaka');
            $date = date("Y-m-d");

            $query = $conn->prepare("UPDATE `user` SET `Code`=?, `Code_Expire`=? WHERE `Email`=?");
            $success = $query->execute([$reset_token, $date, $email]);
            


            if($success && sendMail($email, $reset_token)) { 
                $message[] = '✅ Reset link sent to mail';
            } else {
                $message[] = '❌ Failed to send mail';
            }

        } else {
            $message[] = '❌ Email not found';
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
            <title>Forgot Password</title>

            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    
    
            <link rel="stylesheet" href="CSS/style.css">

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
                    <h3>Forgot Password</h3>
        
                    <input type="email" name="email" class="box" placeholder="Enter your email" required>
                    <input type="Submit" value="Send Code" class="btn" name="Submit">

        </body>
</html>