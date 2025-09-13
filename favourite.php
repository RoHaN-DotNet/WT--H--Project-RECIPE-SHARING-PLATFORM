<?php
include 'config.php';
session_start();

 $user_id = $_SESSION['user_id'];
if(!isset($user_id)){
     header('location:Log_In.php');
}
if(isset($_POST['Remove_from_Favourite'])){
    $Recipe_Id = $_POST['Recipe_Id'];
    $Recipe_Id = filter_var($Recipe_Id, FILTER_SANITIZE_STRING);

    $remove_favourite = $conn->prepare("DELETE FROM `favourite` WHERE Id = ? AND Recipe_Id = ?");
    $remove_favourite->execute([$user_id, $Recipe_Id]);

    if($remove_favourite->rowCount() > 0){
        $message[] = 'Removed from favourite!';
        // reload the page to hide removed recipe
        header('location:favourite.php');
    } else {
        $message[] = 'Recipe not found in favourite!';
    }
}


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    
    
    <link rel="stylesheet" href="CSS/style.css">
</head>  
<body>
   <?php include 'home_header.php'; ?> 
<section class="recipe">

        <h1 class="title">Favourite Recipes</h1>

        <div class="box-container">

        <?php
        $select_recipe = $conn->prepare("SELECT r.* FROM favourite f JOIN recipe_table r ON f.Recipe_Id = r.Recipe_Id WHERE f.Id = ?");
        $select_recipe->execute([$user_id]);
        if($select_recipe->rowCount() > 0){
        while($fetch_recipe = $select_recipe->fetch(PDO::FETCH_ASSOC)){ 
        ?>
        <form action="" class="box" method="POST">
            
         
            <img src="Images/<?= $fetch_recipe['Recipe_Image']; ?>" alt="">
            <div  class="name"><?= $fetch_recipe['Recipe_Name']; ?></div>
            <input type="hidden" name="Recipe_Id" value="<?= $fetch_recipe['Recipe_Id']; ?>">
            <input type="hidden" name="Recipe_Name" value="<?= $fetch_recipe['Recipe_Name']; ?>">
            <input type="hidden" name="Recipe_Image" value="<?= $fetch_recipe['Recipe_Image']; ?>">
             <a href="recipe_details.php?Recipe_Id=<?= $fetch_recipe['Recipe_Id']; ?>" class="btn">Show Details</a>
            <input type="submit" value="Remove from Favourite" class="option-btn" name="Remove_from_Favourite">
        </form>
        
        <?php
        }
        }else{
        echo'<p class="empty">No favourite Recipe!</p>';
       
        }
        ?>

   </div>

</section>