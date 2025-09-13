<?php
include 'config.php';
session_start();
$user_id = $_SESSION['user_id'];
if(!isset($_SESSION['user_id'])){
   header('location:Log_In.php');
   exit;
}

if(isset($_POST['share_recipe'])){

   // Form input sanitize
   $recipe_name = filter_var($_POST['recipe_name'], FILTER_SANITIZE_STRING);
   $recipe_details = filter_var($_POST['recipe_details'], FILTER_SANITIZE_STRING);
   $recipe_ingredient = filter_var($_POST['recipe_ingredient'], FILTER_SANITIZE_STRING);
   $recipe_category = filter_var($_POST['recipe_category'], FILTER_SANITIZE_STRING);
   $recipe_status = "Pending"; 

   // Image upload handling
   $recipe_image = $_FILES['recipe_image']['name'];
   $recipe_tmp_name = $_FILES['recipe_image']['tmp_name'];
   $recipe_folder = 'Images/' . $recipe_image;

   // Correct table name and columns
   $insert = $conn->prepare("INSERT INTO `recipe_table`
      (Recipe_Name, Recipe_Category, Recipe_Ingredient, Recipe_Details, Recipe_Status, Recipe_Image,Id) 
      VALUES (?, ?, ?, ?, ?, ?,$user_id)");

   $success = $insert->execute([
      $recipe_name,
      $recipe_category,
      $recipe_ingredient,
      $recipe_details,
      $recipe_status,
      $recipe_image,
   ]);
if ($success && !empty($recipe_image)) {
    if (move_uploaded_file($recipe_tmp_name, $recipe_folder)) {
        $message[]= "✅ Recipe and image uploaded successfully!";
    } else {
       $message[]="⚠️ Recipe saved but failed to upload image!";
    }
} else {
    $message[]= "❌ Failed to save recipe!";
}
   
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <title>Share Recipe</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css">
   <link rel="stylesheet" href="Css/Component.css">
</head>
<body>
  

<?php include 'home_header.php'; ?> 
<script src="script.js"></script>

<section class="share-recipe">

   <form action="" method="POST" enctype="multipart/form-data">

      <h3>Share Your Recipe</h3>

      <div class="flex">
         <div class="inputBox">
            <span>Recipe Name :</span>
            <input type="text" name="recipe_name" placeholder="Enter recipe name" class="box" required>
         </div>

         <div class="inputBox">
            <span>Category :</span>
           <select name="recipe_category" class="box" required>
          <option value="">-- Select Cuisine --</option>
          <option value="Bangladeshi">Bangladeshi</option>
          <option value="Indian">Indian</option>
          <option value="Pakistani">Pakistani</option>
          <option value="Chinese">Chinese</option>
          <option value="Thai">Thai</option>
          <option value="Italian">Italian</option>
          <option value="Mexican">Mexican</option>
          <option value="Turkish">Turkish</option>
          <option value="Middle Eastern">Middle Eastern</option>
         <option value="American">American</option>
         <option value="Other">Other</option>
         </select>

         </div>

         <div class="inputBox">
            <span>Ingredients :</span>
            <textarea name="recipe_ingredient" placeholder="Enter ingredients" class="box" required></textarea>
         </div>

         <div class="inputBox">
            <span>Details :</span>
            <textarea name="recipe_details" placeholder="Write recipe details" class="box" required></textarea>
         </div>

         <div class="inputBox">
            <span>Status :</span>
            <input type="text" value="Pending" class="box" readonly>
            <input type="hidden" name="recipe_status" value="Pending">
         </div>

         <div class="inputBox">
            <span>Upload Image :</span>
            <input type="file" name="recipe_image" accept="Images/*" class="box">
         </div>
      </div>

      <input type="submit" name="share_recipe" class="btn" value="Share Recipe">
      <a href="home.php" class="option-btn">Go back</a>

   </form>

</section>
</body>
</html>
