<?php 
include 'config.php'; 
if(!isset($_SESSION['user'])){ header("location: login.php"); exit(); }
$uid = $_SESSION['user']['id'];

// NEW: Calculate the real total from the cart
$cart_query = mysqli_query($conn, "SELECT SUM(products.price * cart.qty) as grand_total 
                                   FROM cart 
                                   JOIN products ON cart.product_id = products.id 
                                   WHERE user_id='$uid'");
$cart_data = mysqli_fetch_assoc($cart_query);
$actual_total = $cart_data['grand_total'] ?? 0;

if(isset($_POST['place_order'])){
    // Using the real total instead of '100'
    mysqli_query($conn, "INSERT INTO orders (user_id, total_amount, status) VALUES ('$uid', '$actual_total', 'Pending')");
    mysqli_query($conn, "DELETE FROM cart WHERE user_id='$uid'");
    echo "<script>alert('Order Placed for $" . number_format($actual_total, 2) . "!'); window.location='index.php';</script>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Checkout - MOUCK</title>
</head>
<body>
<div style="padding:60px; text-align:center; max-width: 500px; margin: 50px auto; background: white; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
    <h2 style="margin-bottom: 10px;">Finalize Your Order</h2>
    <p style="font-size: 1.2rem; color: #2d3436; margin-bottom: 30px;">Total Amount: <strong>$<?= number_format($actual_total, 2) ?></strong></p>
    
    <form method="POST">
        <button type="submit" name="place_order" class="btn" style="width: 100%; padding: 15px; font-size: 1.1rem;">Confirm Purchase</button>
    </form>
    <br>
    <a href="cart.php" style="color: #636e72; text-decoration: none;">← Back to Cart</a>
</div>
</body>
</html>