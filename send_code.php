<?php
include 'config.php';

if(isset($_GET['email']) && isset($_GET['reset_token'])){
    $email = $_GET['email'];
    $reset_token = $_GET['reset_token'];
    
    // Verify the reset token from the database
    $query = $conn->prepare("SELECT * FROM `user` WHERE `Email`=? AND `Code`=?");
    $query->execute([$email, $reset_token]);
    $user = $query->fetch(PDO::FETCH_ASSOC);

    

    if(isset($_POST['update_password'])){
        $new_password = md5($_POST['new_password']);
        $confirm_password = md5($_POST['confirm_password']);

        if($new_password !== $confirm_password){
            $message[] = '❌ Passwords do not match';
        } else {
            // No hashing, store the plain text password directly
            $update_query = $conn->prepare("UPDATE `user` SET `Password`=? WHERE `Email`=?");
            if($update_query->execute([$new_password, $email])){
                $message[] = '✅ Password successfully updated';
            } else {
                $message[] = '❌ Failed to update password';
            }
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
    <title>Reset Password</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    <link rel="stylesheet" href="CSS/style.css">
</head>
<body>
    <?php
        if(isset($message)){
            foreach($message as $msg){
                echo '
                <div class="message">
                    <span>'.$msg.'</span>
                    <i class="fas fa-times" onclick="this.parentElement.remove();"></i>
                </div>';
            }
        }
    ?>
    
    <section class="form-container">
        <form action="" method="POST">
            <h3>Reset Your Password</h3>
            
            <input type="password" name="new_password" class="box" placeholder="Enter new password" required>
            <input type="password" name="confirm_password" class="box" placeholder="Confirm password" required>
            
            <input type="submit" value="Update Password" class="btn" name="update_password">
        </form>
    </section>
</body>
</html>