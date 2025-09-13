<?php
include 'config.php';
session_start();

$admin_id = $_SESSION['admin_id'];
if(!isset($admin_id)){
    header('location:Log_In.php');
    exit;
}

if(isset($_POST['recipe_id'])){
    $recipe_id = $_POST['recipe_id'];
    
    // Delete recipe
    $delete = $conn->prepare("DELETE FROM `recipe_table` WHERE Recipe_Id=?");
    $delete->execute([$recipe_id]);
    
    // Optionally: delete related comments and ratings
    $delete_comments = $conn->prepare("DELETE FROM `comment` WHERE Recipe_Id=?");
    $delete_comments->execute([$recipe_id]);

    $delete_ratings = $conn->prepare("DELETE FROM `rating` WHERE Recipe_Id=?");
    $delete_ratings->execute([$recipe_id]);
}

header('location:admin_home.php');
