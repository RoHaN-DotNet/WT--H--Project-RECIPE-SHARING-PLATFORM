<?php
include 'config.php';
session_start();

// Check admin login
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

// ===== Delete Comment =====
if(isset($_GET['delete_comment'])){
   $comment_id = $_GET['delete_comment'];
   $delete_stmt = $conn->prepare("DELETE FROM `comment` WHERE Comment_Id=?");
   $delete_stmt->execute([$comment_id]);
   header("Location:admin_comments.php?Recipe_Id=".$Recipe_Id);
   exit;
}

// ===== Fetch All Comments =====
$select_comments = $conn->prepare("
   SELECT c.Comment_Id, c.Comment_text, u.Name AS Username
   FROM comment c
   LEFT JOIN user u ON c.Id = u.Id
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
   <link rel="stylesheet" href="CSS/admin.css">
 
</head>
<body>

<?php include 'admin_header.php'; ?>

<section class="admin-comments-section">
   <h2> Admin – Manage Recipe Comments</h2>

   <?php if(count($comments) > 0): ?>
      <?php foreach($comments as $comment): ?>
         <div class="comment-box">
            <div class="comment-header">
               <?= htmlspecialchars($comment['Username'] ?? 'Unknown User'); ?>
            </div>
            <p><?= htmlspecialchars($comment['Comment_text']); ?></p>
            <a href="admin_comments.php?Recipe_Id=<?= $Recipe_Id; ?>&delete_comment=<?= $comment['Comment_Id']; ?>" 
               onclick="return confirm('Are you sure you want to delete this comment?');" 
               class="delete-btn">🗑  Delete</a>
         </div>
      <?php endforeach; ?>
   <?php else: ?>
      <p>No comments yet.</p>
   <?php endif; ?>

   <br>
   <a href="admin_recipe_details.php?Recipe_Id=<?= $Recipe_Id; ?>" class="btn">⬅ Back to Admin Recipe</a>
</section>

</body>
</html>
