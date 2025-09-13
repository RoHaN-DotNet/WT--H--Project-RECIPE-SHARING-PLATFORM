<?php
include 'config.php';
session_start();

$admin_id = $_SESSION['admin_id'];
if(!isset($admin_id)){
    header('location:Log_In.php');
    exit;
}

$Recipe_Id = $_GET['Recipe_Id'] ?? null;

if(!$Recipe_Id){
   echo "❌ Recipe not found!";
   exit;
}

// Fetch recipe
$select_recipe = $conn->prepare("SELECT * FROM `recipe_table` WHERE Recipe_Id=?");
$select_recipe->execute([$Recipe_Id]);
$fetch_recipe = $select_recipe->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <title>Recipe Details</title>
   <link rel="stylesheet" href="CSS/style.css">
</head>
<body>

<?php include 'admin_header.php'; ?>

<section class="recipe-details">
   <div class="box">
      <img src="Images/<?= $fetch_recipe['Recipe_Image']; ?>" alt="">
      <h2><?= $fetch_recipe['Recipe_Name']; ?></h2>
      <p><strong>Details:</strong> <?= $fetch_recipe['Recipe_Details']; ?></p>
      <p><strong>Ingredients:</strong> <?= $fetch_recipe['Recipe_Ingredient']; ?></p>

      <!-- Only View Comments Button -->
      <a href="admin_comments.php?Recipe_Id=<?= $Recipe_Id; ?>" class="btn">View All Comments</a>
   </div>
</section>

</body>
</html>


        