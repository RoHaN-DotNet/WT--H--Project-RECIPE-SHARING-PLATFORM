<?php
include 'config.php';
session_start();

 $user_id = $_SESSION['user_id'];
if(!isset($user_id)){
     header('location:Log_In.php');


}
if(isset($_POST['add_to_Favourite'])){

   $Recipe_Id = $_POST['Recipe_Id'];
   $Recipe_Id = filter_var($Recipe_Id, FILTER_SANITIZE_STRING);
   $Recipe_Name = $_POST['Recipe_Name'];
   $Recipe_Name = filter_var($Recipe_Name, FILTER_SANITIZE_STRING);
  
   $Recipe_Image = $_POST['Recipe_Image'];
   $Recipe_Image = filter_var($Recipe_Image, FILTER_SANITIZE_STRING);

   $check_favourite_numbers = $conn->prepare("SELECT * FROM `favourite` WHERE Recipe_Id = ? AND Id = ?");
   $check_favourite_numbers->execute([$Recipe_Id, $user_id]);
   

   if($check_favourite_numbers->rowCount() > 0){
      $message[] = 'already added to favourite!';
   }else{
      $insert_wishlist = $conn->prepare("INSERT INTO `favourite`(Id, Recipe_Id) VALUES(?,?)");
      $insert_wishlist->execute([$user_id, $Recipe_Id]);
      $message[] = 'added to favourite!';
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



    <div class ="home-bg">
        <section class="home">
            <div class="content">
                <span>Cook, Share & Enjoy Together</span>
                <h3>Discover Endless Recipes From Around The World</h3>
                <p>We believe that food is more than just fuel—it’s a way to connect. </p>
              
                

            </div>

        <section>

    </div>
    <section class="recipe">

        <h1 class="title">Recipes</h1>

        <div class="box-container">

        <?php
        $select_recipe = $conn->prepare("SELECT * FROM `recipe_table` WHERE Recipe_Status='Approved' LIMIT 12 ");
        $select_recipe->execute();
        if($select_recipe->rowCount() > 0){
        while($fetch_recipe = $select_recipe->fetch(PDO::FETCH_ASSOC)){ 
        ?>
        <form action="" class="box" method="POST">
            
            
            <img src="Images/<?= $fetch_recipe['Recipe_Image']; ?>" alt="">
            <div  class="name"><?= $fetch_recipe['Recipe_Name']; ?></div>
            <input type="hidden" name="Recipe_Id" value="<?= $fetch_recipe['Recipe_Id']; ?>">
            <input type="hidden" name="Recipe_Name" value="<?= $fetch_recipe['Recipe_Name']; ?>">
            <input type="hidden" name="Recipe_Image" value="<?= $fetch_recipe['Recipe_Image']; ?>">
            <a href="recipe_details.php?Recipe_Id=<?= $fetch_recipe['Recipe_Id']; ?>" class="btn">Show Details</a>

            <input type="submit" value="add to Favourite" class="option-btn" name="add_to_Favourite">
        </form>
        
        <?php
        }
        }else{
        echo '<p class="empty">no products added yet!</p>';
        }
        ?>

   </div>

</section>

   <?php include 'footer.php'; ?> 

   <script src="script.js"></script>

</body>
</html>