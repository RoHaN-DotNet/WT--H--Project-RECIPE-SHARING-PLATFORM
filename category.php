<?php
include 'config.php';
session_start();

if(!isset($_SESSION['user_id'])){
   header('location:Log_In.php');
   exit;
}

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category = isset($_GET['category']) ? trim($_GET['category']) : '';

if (!empty($search)) {
    $likeSearch = "%" . $search . "%";

    if (!empty($category) && $category !== "All") {
        // Search by name inside specific category
        $query = $conn->prepare("SELECT * FROM recipe_table 
            WHERE Recipe_Category = ? 
            AND Recipe_Status = 'Approved' 
            AND Recipe_Name LIKE ?");
        $query->execute([$category, $likeSearch]);
    } else {
        // Search by name across ALL categories
        $query = $conn->prepare("SELECT * FROM recipe_table 
            WHERE Recipe_Status = 'Approved' 
            AND Recipe_Name LIKE ?");
        $query->execute([$likeSearch]);
    }
} else {
    if (!empty($category) && $category !== "All") {
        // Show all recipes in selected category
        $query = $conn->prepare("SELECT * FROM recipe_table 
            WHERE Recipe_Category = ? 
            AND Recipe_Status = 'Approved'");
        $query->execute([$category]);
    } else {
        // Show all recipes if no category/search
        $query = $conn->prepare("SELECT * FROM recipe_table 
            WHERE Recipe_Status = 'Approved'");
        $query->execute();
    }
}






$recipes = $query->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <title><?php echo htmlspecialchars($category); ?> Recipes</title>
   <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css">
   <link rel="stylesheet" href="CSS/Component.css">
   <link rel="stylesheet" href="CSS/style.css">
</head>
<body>
<?php include 'home_header.php'; ?>



<div class="categories">
   <a href="category.php?category=Bangladeshi">Bangladeshi</a>
   <a href="category.php?category=Indian">Indian</a>
   <a href="category.php?category=Pakistan">Pakistani</a>
   <a href="category.php?category=Chinese">Chinese</a>
   <a href="category.php?category=Thai">Thai</a>
   <a href="category.php?category=Italian">Italian</a>
   <a href="category.php?category=Mexican">Mexican</a>
   <a href="category.php?category=Turkish">Turkish</a>
   <a href="category.php?category=Middle Eastern">Middle Eastern</a>
   <a href="category.php?category=American">American</a>
   <a href="category.php?category=Other">Other</a>
</div>

<section class="category-recipes">
   <h2><?php echo htmlspecialchars($category); ?> Recipes</h2>

   <!-- Search bar -->
   <form method="get" class="search-bar">
      <input type="hidden" name="category" value="<?php echo htmlspecialchars($category ?: ''); ?>">

      <input type="text" name="search" placeholder="Search in <?php echo htmlspecialchars($category); ?>..." 
         value="<?php echo htmlspecialchars($search); ?>">
      <button type="submit">Search</button>
   </form>

   <div class="recipe-container">
      <?php if($recipes): ?>
         <?php 
            $count = count($recipes);
            for($i = 0; $i < $count; $i++): 
               $recipe = $recipes[$i];
         ?>
            <div class="recipe-card">
               <img src="Images/<?php echo htmlspecialchars($recipe['Recipe_Image']); ?>" alt="">
               <h3><?php echo htmlspecialchars($recipe['Recipe_Name']); ?></h3>
               <p><?php echo htmlspecialchars($recipe['Recipe_Ingredient']); ?></p>
             <a href="recipe_details.php?Recipe_Id=<?= $recipe['Recipe_Id']; ?>" class="btn">Show Details</a>
            </div>
         <?php endfor; ?>
      <?php else: ?>
         <p>No recipes found for this category!</p>
      <?php endif; ?>
   </div>
</section>
</body>
</html>
