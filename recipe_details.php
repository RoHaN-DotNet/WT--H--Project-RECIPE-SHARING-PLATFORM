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

// Fetch recipe
$select_recipe = $conn->prepare("SELECT * FROM `recipe_table` WHERE Recipe_Id=?");
$select_recipe->execute([$Recipe_Id]);
$fetch_recipe = $select_recipe->fetch(PDO::FETCH_ASSOC);

// Handle comment submit
if(isset($_POST['submit_comment'])){
   $comment = filter_var($_POST['comment'], FILTER_SANITIZE_STRING);
   if(!empty($comment)){
      $insert_comment = $conn->prepare("INSERT INTO `comment` (Recipe_Id, Id, Comment_text) VALUES (?, ?, ?)");
      $insert_comment->execute([$Recipe_Id, $user_id, $comment]);
   }
}

// Handle rating submit
if(isset($_POST['submit_rating'])){
   $rating = (int)$_POST['rating'];
   if($rating >= 1 && $rating <= 5){
      // Insert or update rating for this user
      $check_rating = $conn->prepare("SELECT * FROM `rating` WHERE Recipe_Id=? AND Id=?");
      $check_rating->execute([$Recipe_Id, $user_id]);

      if($check_rating->rowCount() > 0){
         $update_rating = $conn->prepare("UPDATE `rating` SET Rating=? WHERE Recipe_Id=? AND Id=?");
         $update_rating->execute([$rating, $Recipe_Id, $user_id]);
      } else {
         $insert_rating = $conn->prepare("INSERT INTO `rating` (Recipe_Id, Id, Rating) VALUES (?, ?, ?)");
         $insert_rating->execute([$Recipe_Id, $user_id, $rating]);
      }
   }
}

// Fetch average rating
$avg_stmt = $conn->prepare("SELECT AVG(Rating) as Avg_Rating FROM `rating` WHERE Recipe_Id=?");
$avg_stmt->execute([$Recipe_Id]);
$avg_rating = $avg_stmt->fetch(PDO::FETCH_ASSOC)['Avg_Rating'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <title>Recipe Details</title>
   <link rel="stylesheet" href="CSS/style.css">
</head>
<body>

<?php include 'home_header.php'; ?>

<section class="recipe-details">
   <div class="box">
      <img src="Images/<?= $fetch_recipe['Recipe_Image']; ?>" alt="">
      <h2><?= $fetch_recipe['Recipe_Name']; ?></h2>
      <p><strong>Details:</strong> <?= $fetch_recipe['Recipe_Details']; ?></p>
      <p><strong>Ingredients:</strong> <?= $fetch_recipe['Recipe_Ingredient']; ?></p>
      <p><strong>Average Rating:</strong> <?= $avg_rating ? round($avg_rating,1) . "/5" : "Not rated yet"; ?></p>

      <!-- Comment form -->
      <form action="" method="POST">
         <textarea name="comment" placeholder="Write your comment..." required></textarea>
         <a href="comments.php?Recipe_Id=<?= $Recipe_Id; ?>" class="btn">View All Comments</a>
         <input type="submit" name="submit_comment" value="Post Comment" class="btn">
      </form>

      <!-- Rating form -->
      <form action="" method="POST">
         <label for="rating">Give Rating (1-5):</label>
         <select name="rating" required>
            <option value="">--Select--</option>
            <option value="1">⭐ 1</option>
            <option value="2">⭐⭐ 2</option>
            <option value="3">⭐⭐⭐ 3</option>
            <option value="4">⭐⭐⭐⭐ 4</option>
            <option value="5">⭐⭐⭐⭐⭐ 5</option>
         </select>
         <input type="submit" name="submit_rating" value="Submit Rating" class="btn">
      </form>
   </div>
</section>

</body>
</html>

        