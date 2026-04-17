<?php 
include 'config.php'; 
// Security Check
if(!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'admin'){ header("location: login.php"); exit(); }

if(isset($_POST['add_p'])){
    $name = mysqli_real_escape_string($conn, $_POST['name']); 
    $price = $_POST['price']; 
    $img = mysqli_real_escape_string($conn, $_POST['img']);
    $cat = mysqli_real_escape_string($conn, $_POST['category']);
    $stock = (int)$_POST['stock']; // New Stock Capture
    
    // Updated Query to include stock
    mysqli_query($conn, "INSERT INTO products (name, price, image, category, stock) VALUES ('$name', '$price', '$img', '$cat', '$stock')");
    echo "<script>alert('Product Added with $stock items in stock!');</script>";
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Manage Products - Admin</title>
</head>
<body style="padding:20px;">
    <h2>Add New Product</h2>
    <form method="POST" style="max-width: 500px; background:white; padding:20px; border-radius:10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
        <label>Product Name</label>
        <input type="text" name="name" placeholder="Enter name" required>
        
        <label>Price ($)</label>
        <input type="number" name="price" placeholder="Enter price" required>
        
        <label>Image Filename</label>
        <input type="text" name="img" placeholder="e.g. shoe.jpg" required>

        <label>Stock Quantity</label>
        <input type="number" name="stock" placeholder="How many in stock?" required>
        
        <label>Category</label>
        <select name="category" required>
            <option value="Electronics">Electronics</option>
            <option value="Fashion">Fashion</option>
            <option value="Home">Home</option>
            <option value="General">General</option>
        </select>
        
        <button type="submit" name="add_p" class="btn" style="width:100%; margin-top:10px;">Upload Product</button>
    </form>
    <br><a href="admin_dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
</body>
</html>