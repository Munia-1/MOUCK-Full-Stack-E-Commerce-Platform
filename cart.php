<?php 
include 'config.php'; 
if(!isset($_SESSION['user'])){ header("location: login.php"); exit(); }
$uid = $_SESSION['user']['id'];
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Your Cart</title>
</head>
<body style="background:#f4f7f6;">

<nav>
    <div class="nav-logo">
        <a href="<?= SHOP_URL ?>"><h1>MOUCK</h1></a>
    </div>
    <div class="nav-links">
        <a href="<?= SHOP_URL ?>">Shop</a>
        <a href="cart.php" class="active">Cart</a>
        <?php if(isset($_SESSION['user'])): ?>
            <a href="profile.php">My Account</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="login.php">Login</a>
        <?php endif; ?>
    </div>
</nav>

<div class="container" style="max-width: 900px; padding: 40px 0;">
    <h2>🛒 Your Shopping Cart</h2>
    
    <?php
    $res = mysqli_query($conn, "SELECT cart.id as cart_id, cart.qty, products.id as product_id, products.name, products.price, products.image 
                                 FROM cart 
                                 JOIN products ON cart.product_id = products.id 
                                 WHERE user_id='$uid'
                                 ORDER BY cart.id ASC");
    $total = 0;
    
    if(mysqli_num_rows($res) > 0): ?>
        <table class="cart-table" border="0" style="width:100%; border-collapse:collapse;">
            <thead>
                <tr style="background:#2d3436; color:white; text-align:left;">
                    <th style="padding:15px;" colspan="2">Product</th>
                    <th style="padding:15px;">Price</th>
                    <th style="padding:15px;">Quantity</th>
                    <th style="padding:15px;">Subtotal</th>
                    <th style="padding:15px;">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                while($item = mysqli_fetch_assoc($res)): 
                    $subtotal = ($item['price'] * $item['qty']);
                    $total += $subtotal;
                ?>
                <tr style="border-bottom: 1px solid #eee;" class="cart-item">
                    <td style="padding:15px; width: 60px;">
                        <img src="images/<?= $item['image'] ?>" onerror="this.src='https://via.placeholder.com/60?text=Product'">
                    </td>
                    <td style="padding:15px;">
                        <strong><?= htmlspecialchars($item['name']) ?></strong>
                    </td>
                    <td style="padding:15px;">$<?= number_format($item['price'], 2) ?></td>
                    <td style="padding:15px;">
                        <form action="cart_action.php" method="POST" style="display:flex; gap: 5px; margin:0; width: auto;">
                            <input type="hidden" name="cart_id" value="<?= $item['cart_id'] ?>">
                            <input type="number" name="new_qty" value="<?= $item['qty'] ?>" min="1" max="99" style="padding:5px; width: 60px; text-align:center; margin:0;">
                            <button type="submit" name="update_qty" class="btn btn-sm btn-secondary" style="margin:0; padding: 7px;">Update</button>
                        </form>
                    </td>
                    <td style="padding:15px;">$<?= number_format($subtotal, 2) ?></td>
                    <td style="padding:15px;">
                        <a href="cart_action.php?remove=<?= $item['cart_id'] ?>" onclick="return confirm('Remove this item?')" style="color:#ff7675; text-decoration:none; font-size:13px;">Remove</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <div style="margin-top: 30px; text-align: right; background:white; padding: 20px; border-radius:10px; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
            <h3 style="margin-bottom:20px;">Cart Total: <span style="color:#2ecc71;">$<?= number_format($total, 2) ?></span></h3>
            <div style="display:flex; gap:10px; justify-content:flex-end;">
                <a href="<?= SHOP_URL ?>" class="btn btn-secondary">← Continue Shopping</a>
                <a href="checkout.php" class="btn">Proceed to Checkout</a>
            </div>
        </div>

    <?php else: ?>
        <div style="text-align:center; padding: 50px; background:white; border-radius:10px;">
            <p style="font-size: 1.2rem; color: #636e72; margin-bottom:20px;">Your cart is empty.</p>
            <a href="<?= SHOP_URL ?>" class="btn">Go pick some products</a>
        </div>
    <?php endif; ?>
</div>

</body>
</html>