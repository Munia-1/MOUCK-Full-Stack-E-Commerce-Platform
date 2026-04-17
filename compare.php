<?php 
include 'config.php'; 

// Initialize comparison session if not exists
if(!isset($_SESSION['compare'])) {
    $_SESSION['compare'] = [];
}

// Add product to comparison (max 2 for side-by-side)
if(isset($_GET['add'])) {
    $pid = mysqli_real_escape_string($conn, $_GET['add']);
    if(!in_array($pid, $_SESSION['compare'])) {
        if(count($_SESSION['compare']) >= 2) {
            array_shift($_SESSION['compare']); // Remove oldest if we have 2 already
        }
        $_SESSION['compare'][] = $pid;
    }
    header("Location: compare.php");
    exit();
}

// Clear comparison
if(isset($_GET['clear'])) {
    $_SESSION['compare'] = [];
    header("Location: compare.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Compare Products - MOUCK</title>
    <link rel="stylesheet" href="style.css">
</head>
<body style="background: #f4f7f6; padding: 40px;">

    <div style="max-width: 1000px; margin: 0 auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
            <h2 style="margin: 0;">🔄 Product Comparison</h2>
            <div>
                <a href="index.php" style="text-decoration: none; color: #636e72; margin-right: 20px;">← Back to Shop</a>
                <a href="compare.php?clear=1" style="color: #d63031; text-decoration: none; font-weight: bold;">Clear All</a>
            </div>
        </div>

        <?php if(count($_SESSION['compare']) > 0): ?>
            <div style="display: grid; grid-template-columns: repeat(<?= count($_SESSION['compare']) ?>, 1fr); gap: 20px;">
                <?php 
                foreach($_SESSION['compare'] as $id): 
                    $res = mysqli_query($conn, "SELECT * FROM products WHERE id = '$id'");
                    $p = mysqli_fetch_assoc($res);
                ?>
                    <div class="card" style="background: white; padding: 30px;">
                        <img src="images/<?= $p['image'] ?>" style="width: 200px; height: 200px; object-fit: contain; margin-bottom: 20px;" onerror="this.src='https://via.placeholder.com/200'">
                        <h3 style="color: #2d3436;"><?= $p['name'] ?></h3>
                        <p style="font-size: 1.5rem; color: #2ecc71; font-weight: bold;">$<?= $p['price'] ?></p>
                        
                        <div style="text-align: left; margin-top: 20px; border-top: 1px solid #eee; padding-top: 20px;">
                            <p><strong>Category:</strong> <?= $p['category'] ?? 'General' ?></p>
                            <p><strong>Stock Status:</strong> <?= ($p['stock'] > 0) ? '✅ In Stock' : '❌ Out of Stock' ?></p>
                            <p style="color: #636e72; font-size: 0.9rem; line-height: 1.6;">
                                Premium quality product from the MOUCK collection. Designed for those who value durability and modern aesthetics.
                            </p>
                        </div>

                        <div style="margin-top: 20px;">
                            <form action="cart_action.php" method="POST">
                                <input type="hidden" name="pid" value="<?= $p['id'] ?>">
                                <button type="submit" name="add_to_cart" class="btn" style="width: 100%;">Add to Cart</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div style="text-align: center; background: white; padding: 60px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
                <p style="font-size: 1.2rem; color: #b2bec3;">No products selected for comparison.</p>
                <a href="index.php" class="btn" style="margin-top: 15px;">Go pick some products</a>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>