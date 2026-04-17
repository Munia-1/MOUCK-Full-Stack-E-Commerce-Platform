<?php 
include 'config.php'; 

$page = basename($_SERVER['PHP_SELF']);

// Feature: Dynamic Category Fetch
$cat_res = mysqli_query($conn, "SELECT DISTINCT category FROM products WHERE category != ''");

// Feature: Search & Filter Logic
$where_clauses = [];
$cat_filter = isset($_GET['cat']) ? mysqli_real_escape_string($conn, $_GET['cat']) : '';
$search_filter = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';

if($cat_filter) {
    $where_clauses[] = "category = '$cat_filter'";
}
if($search_filter) {
    $where_clauses[] = "name LIKE '%$search_filter%'";
}

$query = "SELECT * FROM products";
if(!empty($where_clauses)) {
    $query .= " WHERE " . implode(" AND ", $where_clauses);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>MOUCK - Premium Shopping</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav>
    <div class="nav-logo">
        <a href="<?= SHOP_URL ?>"><h1>MOUCK</h1></a>
    </div>

    <form action="index.php" method="GET" class="nav-middle">
        <select name="cat" onchange="this.form.submit()" style="width: auto;">
            <option value="">Categories</option>
            <?php while($c = mysqli_fetch_assoc($cat_res)): ?>
                <option value="<?= $c['category'] ?>" <?= ($cat_filter == $c['category']) ? 'selected' : '' ?>>
                    <?= $c['category'] ?>
                </option>
            <?php endwhile; ?>
        </select>
        <input type="text" name="search" placeholder="Search products..." value="<?= htmlspecialchars($search_filter) ?>">
        <button type="submit" class="btn btn-sm btn-secondary" style="margin: 0; padding: 10px;">🔍</button>
    </form>

    <div class="nav-links">
        <a href="<?= SHOP_URL ?>" class="<?= ($page == 'index.php') ? 'active' : '' ?>">Shop</a>
        <a href="cart.php" class="<?= ($page == 'cart.php') ? 'active' : '' ?>">Cart</a>
        <?php if(isset($_SESSION['user'])): ?>
            <a href="profile.php" class="<?= ($page == 'profile.php' || $page == 'orders.php' || $page == 'wishlist.php') ? 'active' : '' ?>">My Account</a>
            <a href="logout.php" style="color:#ff7675;">Logout</a>
        <?php else: ?>
            <a href="login.php" class="<?= ($page == 'login.php') ? 'active' : '' ?>">Login</a>
        <?php endif; ?>
    </div>
</nav>

<div class="container">
    <div style="margin-bottom: 20px;">
        <h2>Shop Collection</h2>
        <?php if($search_filter || $cat_filter): ?>
            <p style="color: #636e72;">
                Showing results for: 
                <strong><?= $cat_filter ?: 'All Categories' ?></strong>
                <?= $search_filter ? " + \"$search_filter\"" : "" ?>
                <a href="index.php" style="color:#e67e22; margin-left:10px;">Clear Filter</a>
            </p>
        <?php endif; ?>
    </div>

    <div class="product-grid">
        <?php
        $res = mysqli_query($conn, $query);
        if(mysqli_num_rows($res) > 0):
            while($p = mysqli_fetch_assoc($res)): ?>
                <div class="card">
                    <div class="card-img-container">
                        <img src="images/<?= $p['image'] ?>" onerror="this.src='https://via.placeholder.com/250x200?text=Product+Image'">
                    </div>
                    <h3><?= $p['name'] ?></h3>
                    <p class="price">$<?= number_format($p['price'], 2) ?></p>
                    
                    <p style="color: <?= ($p['stock'] > 0) ? '#27ae60' : '#e74c3c' ?>; font-size: 0.85rem; margin-bottom: 15px;">
                        <?= ($p['stock'] > 0) ? '● ' . $p['stock'] . ' in stock' : '● Out of Stock' ?>
                    </p>

                    <div class="card-spacer"></div> 
                    <a href="product_details.php?id=<?= $p['id'] ?>" class="btn">View Details</a>
                </div>
            <?php endwhile; 
        else: ?>
            <p style="grid-column: 1/-1; text-align:center; padding: 50px; color:#636e72;">No products found.</p>
        <?php endif; ?>
    </div>
</div>

</body>
</html>