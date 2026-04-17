<?php
include 'config.php';

// Fix: Standard security check for cart actions
if(!isset($_SESSION['user'])){ 
    header("location: login.php"); 
    exit(); 
}
$uid = $_SESSION['user']['id'];


// --- 1. HANDLE ADD TO CART ---
if(isset($_POST['add_to_cart'])){
    $pid = mysqli_real_escape_string($conn, $_POST['pid']);
    $qty = isset($_POST['qty']) ? (int)$_POST['qty'] : 1;
    if($qty < 1) $qty = 1;

    // Feature Fix: Check if item already in cart
    $check_res = mysqli_query($conn, "SELECT * FROM cart WHERE user_id='$uid' AND product_id='$pid'");
    
    if(mysqli_num_rows($check_res) > 0){
        // Increment quantity
        $existing = mysqli_fetch_assoc($check_res);
        $new_qty = $existing['qty'] + $qty;
        mysqli_query($conn, "UPDATE cart SET qty='$new_qty' WHERE id='".$existing['id']."'");
    } else {
        // Insert new row
        mysqli_query($conn, "INSERT INTO cart (user_id, product_id, qty) VALUES ('$uid', '$pid', '$qty')");
    }
    
    header("location: cart.php");
    exit();
}


// --- 2. HANDLE UPDATE QUANTITY (from cart page) ---
if(isset($_POST['update_qty'])){
    $cart_id = mysqli_real_escape_string($conn, $_POST['cart_id']);
    $new_qty = (int)$_POST['new_qty'];
    
    if($new_qty > 0){
        // Ensure this user owns the cart item
        mysqli_query($conn, "UPDATE cart SET qty='$new_qty' WHERE id='$cart_id' AND user_id='$uid'");
    } else {
        // Delete if qty set to 0
        mysqli_query($conn, "DELETE FROM cart WHERE id='$cart_id' AND user_id='$uid'");
    }
    
    header("location: cart.php");
    exit();
}


// --- 3. HANDLE REMOVE ITEM ---
if(isset($_GET['remove'])){
    $cart_id = mysqli_real_escape_string($conn, $_GET['remove']);
    
    // Ensure this user owns the cart item
    mysqli_query($conn, "DELETE FROM cart WHERE id='$cart_id' AND user_id='$uid'");
    
    header("location: cart.php");
    exit();
}
?>