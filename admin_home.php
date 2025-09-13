
<?php
include 'config.php';
session_start();



$admin_id = $_SESSION['admin_id'];
if(!isset($admin_id)){
    header('location:Log_In.php');
    exit;
}

// Fetch all recipes
$select_recipe = $conn->prepare("SELECT * FROM `recipe_table`  LIMIT 12 ");
$select_recipe->execute();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Home</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
    <link rel="stylesheet" href="CSS/admin.css">
</head>  
<body>

<?php include 'admin_header.php'; ?>

<section class="dashboard">
    <h1 class="title">All Recipes</h1>
    <div class="admin_home">

        <?php if($select_recipe->rowCount() > 0): ?>
            <?php while($fetch_recipe = $select_recipe->fetch(PDO::FETCH_ASSOC)): ?>
                <div class="box">
                <img src="Images/<?= $fetch_recipe['Recipe_Image']; ?>" alt="">
                <div class="name"><?= $fetch_recipe['Recipe_Name']; ?></div>
                 <p>Status: <span style="color:<?= $fetch_recipe['Recipe_Status']=='Approved'?'green':'red'; ?>"><?= $fetch_recipe['Recipe_Status']; ?></span></p>

                 


                <form method="post" action="delete_recipe.php" style="margin-top:10px;">
                    
                    <input type="hidden" name="recipe_id" value="<?= $fetch_recipe['Recipe_Id']; ?>">
                    <a href="admin_recipe_details.php?Recipe_Id=<?= $fetch_recipe['Recipe_Id']; ?>" class="btn">Show Details</a>
                    <input type="submit" value="Delete" class="delete-btn" onclick="return confirm('Are you sure you want to delete this recipe?');">
                    </form>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p class="empty">No recipes found!</p>
        <?php endif; ?>

    </div>
</section>

<script src="script.js"></script>
</body>
</html>
