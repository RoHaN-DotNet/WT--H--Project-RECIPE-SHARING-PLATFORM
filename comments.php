<?php
include 'config.php';
session_start();

if(!isset($_SESSION['user_id'])){
   header('location:Log_In.php');
   exit;
}

$user_id = $_SESSION['user_id'];
$Recipe_Id = $_GET['Recipe_Id'] ?? null;

if(!$Recipe_Id){
   echo "❌ Recipe not found!";
   exit;
}

// Recipe Name fetch
$select_recipe = $conn->prepare("SELECT Recipe_Name FROM `recipe_table` WHERE Recipe_Id=?");
$select_recipe->execute([$Recipe_Id]);
$recipe = $select_recipe->fetch(PDO::FETCH_ASSOC);

// Fetch all comments for this recipe
$select_comments = $conn->prepare("
   SELECT c.Comment_text, u.Name
   FROM `comment` c
   JOIN `user` u ON c.Id = u.Id
   WHERE c.Recipe_Id=?
   ORDER BY c.Comment_Id DESC
");

$select_comments->execute([$Recipe_Id]);
$comments = $select_comments->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <title>Recipe Comments</title>
   <link rel="stylesheet" href="CSS/Component.css">

</head>
<body>

<?php include 'home_header.php'; ?>

<section class="comments">
   <h2> Comments on <span class="recipe-name"><?= htmlspecialchars($recipe['Recipe_Name']); ?></span></h2>

<p class="toggle-btn"> Show/Hide Comments</p>
<div id="comments-box">
   <?php if($comments): ?>
       <?php foreach($comments as $c): ?>
           <div class="comment-box">
               <p><strong><?= htmlspecialchars($c['Name']); ?></strong></p>
               <p><?= htmlspecialchars($c['Comment_text']); ?></p>
           </div>
       <?php endforeach; ?>
   <?php else: ?>
       <p>No comments yet! Be the first one </p>
   <?php endif; ?>
</div>


<script src="script.js"></script>
</body>
</html>
