<?php
include 'config.php';
if(!isset($_SESSION['user'])){ header("location: login.php"); exit(); }

$uid = $_SESSION['user']['id'];
$res = mysqli_query($conn, "SELECT * FROM orders WHERE user_id='$uid' ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Order History - MOUCK</title>
    <link rel="stylesheet" href="style.css">
</head>
<body style="background:#f4f7f6; padding:40px; font-family: sans-serif;">
    <h2>📦 My Orders & Tracking</h2>
    <table border="0" style="width:100%; border-collapse:collapse; background:white; border-radius:10px; overflow:hidden; box-shadow:0 4px 10px rgba(0,0,0,0.05);">
        <tr style="background:#2d3436; color:white; text-align:left;">
            <th style="padding:15px;">Order ID</th>
            <th style="padding:15px;">Total</th>
            <th style="padding:15px;">Status</th>
            <th style="padding:15px;">Track ID</th>
        </tr>
        <?php if(mysqli_num_rows($res) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($res)){ ?>
                <tr style="border-bottom: 1px solid #eee;">
                    <td style="padding:15px;">#<?= $row['id'] ?></td>
                    <td style="padding:15px;">$<?= number_format($row['total_amount'], 2) ?></td>
                    <td style="padding:15px;">
                        <span style="padding:5px 12px; border-radius:20px; font-size:12px; background:<?= $row['status']=='Pending'?'#ffeaa7':'#55efc4' ?>;">
                            <?= $row['status'] ?>
                        </span>
                    </td>
                    <td style="padding:15px; font-family: monospace; color: #0984e3;">
                        <?= $row['status']=='Shipped' ? "MOUCK-".(1000+$row['id']) : "Awaiting Shipment" ?>
                    </td>
                </tr>
            <?php } ?>
        <?php else: ?>
            <tr><td colspan="4" style="padding:30px; text-align:center; color:#636e72;">No orders found yet.</td></tr>
        <?php endif; ?>
    </table>
    <br><a href="index.php" style="color:#e67e22; text-decoration:none;">← Back to Shopping</a>
</body>
</html>