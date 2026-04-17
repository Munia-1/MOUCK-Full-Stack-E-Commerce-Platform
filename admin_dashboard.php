<?php 
include 'config.php'; 

// Security: Kick out anyone who isn't an admin
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
    header("location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>MOUCK Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body style="display: flex; background: #f4f7f6; min-height: 100vh; margin:0;">

<div style="width: 250px; background: #1a1a2e; color: white; padding: 20px; flex-shrink: 0;">
    <h2 style="color: #e67e22;">MOUCK Admin</h2>
    <ul style="list-style: none; padding: 0; margin-top: 30px; line-height: 3;">
        <li><a href="admin_dashboard.php" style="color: #e67e22; text-decoration: none;">📊 Dashboard</a></li>
        <li><a href="admin_products.php" style="color: white; text-decoration: none;">📦 Manage Products</a></li>
        <li><a href="admin_orders.php" style="color: white; text-decoration: none;">🛒 View Orders</a></li>
        <li><a href="index.php" style="color: #00cec9; text-decoration: none;">🌐 View Shop</a></li>
        <li><a href="logout.php" style="color: #ff7675; text-decoration: none;">➡ Logout</a></li>
    </ul>
</div>

<div style="flex: 1; padding: 40px; overflow-y: auto;">
    <h1>Overview</h1>
    
    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-top: 20px;">
        <div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <h3 style="margin:0; color: #888;">Monthly Sales</h3>
            <?php 
            $sales = mysqli_query($conn, "SELECT SUM(total_amount) as total FROM orders WHERE status='Completed'");
            $total_sales = mysqli_fetch_assoc($sales)['total'] ?? 0;
            ?>
            <p style="font-size: 28px; font-weight: bold; color: #2ecc71;">$<?= number_format($total_sales, 2) ?></p>
        </div>

        <div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <h3 style="margin:0; color: #888;">Low Stock Alert</h3>
            <?php
            // Feature 20: Count products with stock < 5
            $low_stock = mysqli_query($conn, "SELECT COUNT(*) as total FROM products WHERE stock < 5");
            $count = mysqli_fetch_assoc($low_stock)['total'];
            ?>
            <p style="font-size: 28px; font-weight: bold; color: <?= $count > 0 ? '#e74c3c' : 'black' ?>;">
                <?= $count ?> Items
            </p>
        </div>

        <div style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <h3 style="margin:0; color: #888;">New Orders</h3>
            <?php 
            $pending = mysqli_query($conn, "SELECT COUNT(*) as total FROM orders WHERE status='Pending'");
            $p_count = mysqli_fetch_assoc($pending)['total'];
            ?>
            <p style="font-size: 28px; font-weight: bold; color: #e67e22;"><?= $p_count ?> Pending</p>
        </div>
    </div>

    <div style="background: white; padding: 30px; border-radius: 10px; margin-top: 30px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
        <h3 style="margin-bottom: 20px;">Revenue Growth</h3>
        <canvas id="salesChart" height="100"></canvas>
    </div>
</div>

<script>
    const ctx = document.getElementById('salesChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'], // Dynamic labels can be added later
            datasets: [{
                label: 'Revenue ($)',
                data: [400, 750, 600, 1100], // Mock data for university project
                borderColor: '#e67e22',
                backgroundColor: 'rgba(230, 126, 34, 0.1)',
                fill: true,
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            scales: { y: { beginAtZero: true } }
        }
    });
</script>

</body>
</html>