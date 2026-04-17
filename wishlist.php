<?php 
include 'config.php'; 
if(!isset($_SESSION['user'])){ header("location: login.php"); exit(); }

$uid = $_SESSION['user']['id'];
$res = mysqli_query($conn, "SELECT products.* FROM wishlist 
                            JOIN products ON wishlist.product_id = products.id 
                            WHERE wishlist.user_id = '$uid'");
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Wishlist - MOUCK</title>
    <link rel="stylesheet" href="style.css">
</head>
<body style="background:#f4f7f6; padding:40px; font-family: sans-serif;">
    <h2 style="color: #2d3436;">❤️ My Wishlist</h2>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px; margin-top: 20px;">
        <?php if(mysqli_num_rows($res) > 0): ?>
            <?php while($p = mysqli_fetch_assoc($res)): ?>
                <div class="card" style="background:white; padding:20px; border-radius:12px; text-align:center; box-shadow: 0 4px 6px rgba(0,0,0,0.05);">
                    <img src="images/<?= $p['image'] ?>" style="width:100%; height:150px; object-fit:contain;">
                    <h3 style="margin: 15px 0 5px;"><?= $p['name'] ?></h3>
                    <p style="color: #2ecc71; font-weight:bold; margin-bottom: 15px;">$<?= $p['price'] ?></p>
                    
                    <a href="product_details.php?id=<?= $p['id'] ?>" class="btn" style="text-decoration:none; display:block; margin-bottom:10px;">View Details</a>
                    <a href="wishlist_action.php?remove=<?= $p['id'] ?>" style="color:#ff7675; text-decoration:none; font-size:13px;">Remove Item</a>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div style="grid-column: 1/-1; text-align:center; padding: 50px;">
                <p style="font-size: 1.2rem; color: #636e72;">Your wishlist is empty.</p>
                <a href="index.php" class="btn" style="text-decoration:none; display:inline-block; margin-top:10px;">Go Shopping</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>