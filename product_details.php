<?php 
include 'config.php'; 

// Fetch product details
$pid = mysqli_real_escape_string($conn, $_GET['id']);
$res = mysqli_query($conn, "SELECT * FROM products WHERE id = '$pid'");
$p = mysqli_fetch_assoc($res);

// Redirect if product not found
if(!$p) { header("location: index.php"); exit(); }

// Feature 10: Handle Review Submission
if(isset($_POST['submit_review']) && isset($_SESSION['user'])){
    $uid = $_SESSION['user']['id'];
    $rating = $_POST['rating'];
    $comment = mysqli_real_escape_string($conn, $_POST['comment']);
    mysqli_query($conn, "INSERT INTO reviews (product_id, user_id, rating, comment) VALUES ('$pid', '$uid', '$rating', '$comment')");
    echo "<script>alert('Review submitted successfully!');</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title><?= $p['name'] ?> - MOUCK</title>
</head>
<body style="background: #f4f7f6; margin: 0; font-family: sans-serif;">

<nav style="background: #1a1a2e; padding: 15px 50px; display: flex; justify-content: space-between; align-items: center; color: white;">
    <h1 style="margin: 0; color: #e67e22;">MOUCK</h1>
    <div>
        <a href="index.php" style="color: white; text-decoration: none; margin-right: 20px;">🏠 Shop</a>
        <a href="wishlist.php" style="color: white; text-decoration: none;">❤️ Wishlist</a>
    </div>
</nav>

<div class="container" style="max-width: 1100px; margin: 40px auto; display: flex; gap: 50px; background: white; padding: 40px; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05);">
    
    <div style="flex: 1;">
        <img src="images/<?= $p['image'] ?>" style="width: 100%; border-radius: 10px; border: 1px solid #eee;">
    </div>

    <div style="flex: 1;">
        <span style="color: #e67e22; font-weight: bold; text-transform: uppercase; letter-spacing: 1px;"><?= $p['category'] ?></span>
        <h1 style="font-size: 2.5rem; margin: 10px 0; color: #2d3436;"><?= $p['name'] ?></h1>
        
        <p style="font-size: 1.8rem; color: #2ecc71; font-weight: bold; margin: 10px 0;">$<?= $p['price'] ?></p>

        <p style="color: #0984e3; font-size: 0.9rem; font-weight: bold;">
            🎁 Buy this and earn <?= floor($p['price'] / 10) ?> MOUCK Points!
        </p>

        <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">

        <?php if($p['stock'] > 0 && $p['stock'] < 5): ?>
            <div style="background: #fff5f5; color: #e74c3c; padding: 10px; border-radius: 5px; margin-bottom: 20px; border: 1px solid #ffcdd2;">
                🔥 <strong>Hurry!</strong> Only <?= $p['stock'] ?> left in stock.
            </div>
        <?php elseif($p['stock'] <= 0): ?>
            <div style="background: #f1f2f6; color: #636e72; padding: 10px; border-radius: 5px; margin-bottom: 20px;">
                🚫 Out of Stock
            </div>
        <?php endif; ?>

        <p style="color: #636e72; line-height: 1.8; font-size: 1.05rem;">
            Experience premium quality with the <?= $p['name'] ?>. Designed for durability and style, available exclusively at MOUCK. 
        </p>
        
        <div style="display: flex; gap: 15px; margin-top: 30px;">
            <form action="cart_action.php" method="POST">
                <input type="hidden" name="pid" value="<?= $p['id'] ?>">
                <button type="submit" name="add_to_cart" class="btn" style="padding: 15px 40px; font-size: 1.1rem; cursor: pointer; background: #e67e22; border: none; color: white; border-radius: 5px;">Add to Cart</button>
            </form>

            <a href="wishlist_action.php?add=<?= $p['id'] ?>" style="padding: 15px; border: 1px solid #dfe6e9; border-radius: 5px; text-decoration: none; color: #ff7675;">❤️</a>
            
            <a href="compare.php?add=<?= $p['id'] ?>" style="padding: 15px; border: 1px solid #dfe6e9; border-radius: 5px; text-decoration: none; color: #0984e3;">🔄 Compare</a>
        </div>
    </div>
</div>

<div style="max-width: 1100px; margin: 40px auto; background: white; padding: 40px; border-radius: 15px;">
    <h3>Customer Reviews</h3>
    
    <?php if(isset($_SESSION['user'])): ?>
    <form method="POST" style="margin-bottom: 40px; background: #f9f9f9; padding: 20px; border-radius: 10px;">
        <h4 style="margin-top:0;">Write a Review</h4>
        <div style="margin-bottom: 15px;">
            <label>Rating:</label>
            <select name="rating" style="padding: 5px;">
                <option value="5">5 - Excellent</option>
                <option value="4">4 - Very Good</option>
                <option value="3">3 - Good</option>
                <option value="2">2 - Fair</option>
                <option value="1">1 - Poor</option>
            </select>
        </div>
        <textarea name="comment" required placeholder="Tell us what you think..." style="width: 100%; height: 80px; padding: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box;"></textarea>
        <button type="submit" name="submit_review" style="margin-top: 10px; padding: 10px 20px; background: #2d3436; color: white; border: none; border-radius: 5px; cursor: pointer;">Post Review</button>
    </form>
    <?php else: ?>
        <p style="color: #636e72;">Please <a href="login.php" style="color: #e67e22;">login</a> to leave a review.</p>
    <?php endif; ?>

    <div class="review-list">
        <?php
        $reviews = mysqli_query($conn, "SELECT reviews.*, users.name FROM reviews JOIN users ON reviews.user_id = users.id WHERE product_id = '$pid' ORDER BY created_at DESC");
        if(mysqli_num_rows($reviews) > 0){
            while($rev = mysqli_fetch_assoc($reviews)){
                echo "<div style='border-bottom: 1px solid #eee; padding: 15px 0;'>";
                echo "<strong>".htmlspecialchars($rev['name'])."</strong> ";
                echo "<span style='color: #f1c40f;'>".str_repeat("★", $rev['rating'])."</span>";
                echo "<p style='margin: 5px 0; color: #2d3436;'>".htmlspecialchars($rev['comment'])."</p>";
                echo "<small style='color: #b2bec3;'>".$rev['created_at']."</small>";
                echo "</div>";
            }
        } else {
            echo "<p style='color: #b2bec3;'>No reviews yet. Be the first to review!</p>";
        }
        ?>
    </div>
</div>

</body>
</html>