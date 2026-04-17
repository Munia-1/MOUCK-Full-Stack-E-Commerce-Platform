<?php
include 'config.php';

// Security: User must be logged in
if(!isset($_SESSION['user'])){ 
    header("location: login.php"); 
    exit(); 
}

$uid = $_SESSION['user']['id'];

// Handle Adding to Wishlist
if(isset($_GET['add'])){
    $pid = mysqli_real_escape_string($conn, $_GET['add']);
    $check = mysqli_query($conn, "SELECT * FROM wishlist WHERE user_id='$uid' AND product_id='$pid'");
    if(mysqli_num_rows($check) == 0){
        mysqli_query($conn, "INSERT INTO wishlist (user_id, product_id) VALUES ('$uid', '$pid')");
    }
    header("location: wishlist.php");
}

// Handle Removing from Wishlist
if(isset($_GET['remove'])){
    $pid = mysqli_real_escape_string($conn, $_GET['remove']);
    mysqli_query($conn, "DELETE FROM wishlist WHERE user_id='$uid' AND product_id='$pid'");
    header("location: wishlist.php");
}
?>