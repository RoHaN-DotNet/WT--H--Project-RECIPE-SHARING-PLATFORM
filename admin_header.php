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
<header class="header">
    <div class="flex">
        <a href="admin_home.php" class="logo">Recipe.co Admin<span>Panel</span></a>
        <nav class ="navbar">
            <a href="admin_home.php">Home</a>
            <a href="admin_addrecipe.php">Add Recipe</a>
            
            <a href="admin_user.php">Users</a>
            
        </nav>
        <div class="icons">
         <div id="menu-btn" class="fas fa-bars"></div>
         <div id="user-btn" class="fas fa-user"></div>
      </div>   
      <div class="profile">
        <?php
          $select_profile= $conn->prepare("SELECT * FROM `user` WHERE Id=?");
          $select_profile->execute([$admin_id]);
          $fetch_profile=$select_profile->fetch(PDO::FETCH_ASSOC);
        ?>
        <p><?= $fetch_profile['Name']; ?></p>
        <a href="Admin_Update_profile.php" class="btn">Update Profile</a>
        <a href="Logout.php" class="delete-btn">logout</a>
        <div class="flex-btn">
            
        </div>


      </div>  
    </div>
</header>
