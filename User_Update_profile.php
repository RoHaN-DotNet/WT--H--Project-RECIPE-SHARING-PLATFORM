<?php
include 'config.php';
session_start();

$user_id = $_SESSION['user_id'];
if(!isset($user_id)){
     header('location:Log_In.php');
     exit;
}

// Fetch current user data
$fetch_profile_stmt = $conn->prepare("SELECT * FROM `user` WHERE Id = ?");
$fetch_profile_stmt->execute([$user_id]);
$fetch_profile = $fetch_profile_stmt->fetch(PDO::FETCH_ASSOC);

if(isset($_POST['Update_profile'])){
    $name = filter_var($_POST['name'], FILTER_SANITIZE_STRING);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);

    // Update name and email
    $update_profile = $conn->prepare("UPDATE `user` SET Name = ?, Email = ? WHERE Id = ?");
    $update_profile->execute([$name, $email, $user_id]);

    // Password update
    $old_pass = $fetch_profile['Password']; 
    $update_pass = md5(filter_var($_POST['update_pass'], FILTER_SANITIZE_STRING));
    $new_pass = md5(filter_var($_POST['new_pass'], FILTER_SANITIZE_STRING));
    $confirm_pass = md5(filter_var($_POST['confirm_pass'], FILTER_SANITIZE_STRING));

    if(!empty($_POST['update_pass']) && !empty($_POST['new_pass']) && !empty($_POST['confirm_pass'])){
        if($update_pass != $old_pass){
            $message[] = 'Old password not matched!';
        } elseif($new_pass != $confirm_pass){
            $message[] = 'Confirm password not matched!';
        } else{
            $update_pass_query = $conn->prepare("UPDATE `user` SET Password = ? WHERE Id = ?");
            $update_pass_query->execute([$confirm_pass, $user_id]);
            $message[] = 'Password updated successfully!';
        }
    }

    // Profile picture upload (binary + folder)
    if(isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == 0){
        $fileTmpName = $_FILES['profile_pic']['tmp_name'];
        $imgData = file_get_contents($fileTmpName); // binary

        // Save binary in DB
        $update_pic = $conn->prepare("UPDATE `user` SET ProfilePic = ? WHERE Id = ?");
        $update_pic->bindParam(1, $imgData, PDO::PARAM_LOB);
        $update_pic->bindParam(2, $user_id);
        if($update_pic->execute()){
            $message[] = 'Profile picture updated successfully!';
        } else {
            $message[] = 'Failed to update profile picture!';
        }

        // Save copy in Images folder
        $fileName = $_FILES['profile_pic']['name'];
        $fileExt = pathinfo($fileName, PATHINFO_EXTENSION);
        $newFileName = uniqid("profile_", true).".".$fileExt;
        $uploadPath = "Images/".$newFileName;
        if(move_uploaded_file($fileTmpName, $uploadPath)){
           
        } else {
           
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
<title>User Profile Update</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
<link rel="stylesheet" href="CSS/Component.css">
</head>
<body>
<?php include 'home_header.php'; ?>
<link rel="stylesheet" href="CSS/Component.css">
<section class="update-profile">
    <h1 class="title">Update Profile</h1>

<?php
if(!empty($message) && is_array($message)){
    foreach($message as $msg){
        echo '<div class="message"><span>'.htmlspecialchars($msg).'</span><i class="fas fa-times" onclick="this.parentElement.remove();"></i></div>';
    }
}
?>

<form action="" method="POST" enctype="multipart/form-data">
    <div class="flex">
        <div class="inputBox">
            <span>Username :</span>
            <input type="text" name="name" value="<?= htmlspecialchars($fetch_profile['Name']); ?>" placeholder="Update username" required class="box">
            <span>Email :</span>
            <input type="email" name="email" value="<?= htmlspecialchars($fetch_profile['Email']); ?>" placeholder="Update email" required class="box">
        </div>

        <div class="inputBox">
            <input type="hidden" name="old_pass" value="<?= $fetch_profile['Password']; ?>">
            <span>Old password :</span>
            <input type="password" name="update_pass" placeholder="Enter previous password" class="box">
            <span>New password :</span>
            <input type="password" name="new_pass" placeholder="Enter new password" class="box">
            <span>Confirm password :</span>
            <input type="password" name="confirm_pass" placeholder="Confirm new password" class="box">
        </div>
    </div>

    <div class="flex-btn">
        <span>Profile Picture :</span>
        <input type="file" name="profile_pic" class="box" accept="image/*">

        <?php
        if(!empty($fetch_profile['ProfilePic'])){
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mimeType = $finfo->buffer($fetch_profile['ProfilePic']);
            $imgData = base64_encode($fetch_profile['ProfilePic']);
            echo '<img src="data:'.$mimeType.';base64,'.$imgData.'" class="profile-img-preview">';
        } else {
            echo '<img src="Images/default.png" class="profile-img-preview">';
        }
        ?>
    </div>

    <div class="flex-btn">
        <input type="submit" class="btn" value="Update profile" name="Update_profile">
        <a href="home.php" class="option-btn">Go back</a>
    </div>
</form>
</section>

<script src="script.js"></script>
</body>
</html>


