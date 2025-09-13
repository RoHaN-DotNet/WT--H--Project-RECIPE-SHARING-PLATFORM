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
$user_id = $_SESSION['user_id'];

$select_profile= $conn->prepare("SELECT * FROM `user` WHERE Id=?");
$select_profile->execute([$user_id]);
$fetch_profile=$select_profile->fetch(PDO::FETCH_ASSOC);

// Binary to base64 conversion
if(!empty($fetch_profile['ProfilePic'])){
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mimeType = $finfo->buffer($fetch_profile['ProfilePic']); 
    $imgData = base64_encode($fetch_profile['ProfilePic']);
    $profile_img_src = 'data:'.$mimeType.';base64,'.$imgData;
} else {
    $profile_img_src = 'Images/default.png';
}
?>
<link rel="stylesheet" href="CSS/Component.css">
<header class="header">
    <div class="flex">
        <a href="home.php" class="logo">Recipe.<span>Co</span></a>
        <nav class ="navbar">
            <a href="home.php">Home</a>
            <a href="category.php">Category</a>
            <a href="favourite.php">Favourite Recipies</a>
            <a href="share_recipe.php">Share Recipe</a>
        </nav>
        <div class="icons">
            <div id="menu-btn" class="fas fa-bars"></div>
            <div id="user-btn" class="fas fa-user"></div>
        </div>   

        <div class="profile">
            <img src="<?= $profile_img_src; ?>" alt="Profile Picture" class="profile-toggle-img">
            <p><?= htmlspecialchars($fetch_profile['Name']); ?></p>
            <a href="User_Update_profile.php" class="btn">Update Profile</a>
            <a href="Logout.php" class="delete-btn">Logout</a>
        </div>
    </div>
</header>

