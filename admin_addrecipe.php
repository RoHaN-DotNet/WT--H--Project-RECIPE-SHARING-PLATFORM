<?php
@include 'config.php';
session_start();

$admin_id = $_SESSION['admin_id'];


if(!isset($admin_id)){
   header('location:login.php');
   exit;
}
if(isset($_POST['approve'])){
   $recipe_id = $_POST['recipe_id'];
   $update = $conn->prepare("UPDATE `recipe_table` SET Recipe_Status = 'Approved' WHERE Recipe_Id = ?");
   $update->execute([$recipe_id]);
   $message[] = '✅ Recipe Approved!';
}

// Recipe Deny
if(isset($_POST['deny'])){
   $recipe_id = $_POST['recipe_id'];
   $update = $conn->prepare("UPDATE `recipe_table` SET Recipe_Status = 'Denied' WHERE Recipe_Id = ?");
   $update->execute([$recipe_id]);
   $message[] = '❌ Recipe Denied!';
}
//image code 




// Fetch Recipes with user details
$select = $conn->prepare("
    SELECT r.*, u.Name
    FROM recipe_table r
    JOIN user u ON r.Id = u.Id
    WHERE r.Recipe_Status = ?
");
$select->execute(['Pending']); // Fixed

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <title>Recipe Approval</title>
   <link rel="stylesheet" href="Css/Component.css">
</head>
<body>

<?php include 'admin_header.php'; ?>

<section class="recipe-approval">
   <h1 class="title">Recipe Approval</h1>

   <?php
   if($select->rowCount() > 0){
      while($fetch = $select->fetch(PDO::FETCH_ASSOC)){
   ?>
      <div class="box">
   <!-- Image  -->
   <?php if(!empty($fetch['Recipe_Image'])){ ?>
      <img src="Images/<?= htmlspecialchars($fetch['Recipe_Image']); ?>" 
           alt="<?= htmlspecialchars($fetch['Recipe_Image']); ?>" class="recipe-img">
   <?php } ?>

  
   <div class="recipe-info">
      <h2><?= htmlspecialchars($fetch['Recipe_Name']); ?></h2>
      <p><b>Submitted By:</b> <?= htmlspecialchars($fetch['Name']); ?></p>
      <p><b>Category:</b> <?= htmlspecialchars($fetch['Recipe_Category']); ?></p>
      <p><b>Ingredients:</b> <?= nl2br(htmlspecialchars($fetch['Recipe_Ingredient'])); ?></p>
      <p><b>Details:</b> <?= nl2br(htmlspecialchars($fetch['Recipe_Details'])); ?></p>

      
      <form action="" method="post" class="flex-btn">
         <input type="hidden" name="recipe_id" value="<?= htmlspecialchars($fetch['Recipe_Id']); ?>">
         <button type="submit" name="approve" class="btn">Accept</button>
         <button type="submit" name="deny" class="btn">Deny</button>
      </form>
   </div>
</div>

   <?php
      }
   }else{
      echo '<p class="empty">No pending recipes found!</p>';
   }
   ?>
</section>
   <script src="script.js"></script>
</body>
</html>
